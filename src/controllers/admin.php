<?php

class AdminController
{
    private ProductModel $product;
    private UserModel $users;
    private cartsModel $carts;
    private cartItemsModel $cartItems;
    private orderModel $order;

    public function __construct()
    {
        Session::requireAdmin();
        $this->product = new ProductModel();
        $this->users = new UserModel();
        $this->order = new orderModel();
        $this->carts = new cartsModel();
        $this->cartItems = new cartItemsModel();
    }

    public function get_index()
    {
        Session::requireAdmin();

        header('Location: ' . BASE_URL . '/admin/dashboard');
    }

    public function get_dashboard()
    {
        $filter = [
            'status' => '',
            'payment_status' =>  '',
        ];

        $filteredOrder = $this->order->getAllPaginated(0, 5, $filter);
        $order_counter = $this->order->getCountOfStatus();

        view('admin/dashboard', [
            'pageTitle' => 'Dashboard Admin - KOMP JAYA',
            'orders' => $filteredOrder['data'],
            'pagination' => $filteredOrder,
            'count' => $order_counter
        ]);
    }

    public function get_catalog($subAction = 'index', $id = null)
    {
        if ($subAction === 'form') {
            $catalogData = null;
            if ($id) $catalogData = $this->product->getCatalog($id);
            view('admin/catalog/form', ['pageTitle' => 'Form Katalog - KOMP JAYA', 'id' => $id, 'catalogData' => $catalogData]);
        } else {
            $allCatalogs = $this->product->getAllCatalogsAdmin();
            view('admin/catalog/index', ['pageTitle' => 'Kelola Katalog - KOMP JAYA', 'catalogs' => $allCatalogs]);
        }
    }

    public function get_product($subAction = 'index', $id = null)
    {
        if ($subAction === 'form') {
            $productData = null;
            if ($id) $productData = $this->product->findByIdAdmin($id);
            $allCatalogs = $this->product->getAllCatalogsAdmin();
            view('admin/product/form', ['pageTitle' => 'Form Produk - KOMP JAYA', 'id' => $id, 'catalogs' => $allCatalogs, 'productData' => $productData]);
        } else {
            // Pagination & filters from query string
            $page       = max(1, (int) ($_GET['page'] ?? 1));
            $perPage    = 5;
            $filters    = [
                'search'     => trim($_GET['search'] ?? ''),
                'catalog_id' => $_GET['catalog_id'] ?? '',
                'status'     => $_GET['status'] ?? '',
            ];

            $result      = $this->product->getAllPaginated($page, $perPage, $filters, true);
            $allCatalogs = $this->product->getAllCatalogsAdmin();

            view('admin/product/index', [
                'pageTitle'  => 'Kelola Produk - KOMP JAYA',
                'products'   => $result['data'],
                'pagination' => $result,
                'filters'    => $filters,
                'catalogs'   => $allCatalogs,
            ]);
        }
    }

    public function get_order($subAction = 'index', $id = null)
    {
        if ($subAction === 'show') {
            if (!filter_var($id, FILTER_VALIDATE_INT)) notFound();

            $id = (int) $id;
            $order = $this->order->getOrderById($id);
            if (!$order) notFound();

            $userData = $this->users->findById($order['user_id']);
            $cart = $this->carts->getCartById($order['cart_id']);

            // show all product even its ont active.  
            $cartList = $this->cartItems->getItemsByCartId($order['cart_id'], false);

            view('admin/order/show', [
                'pageTitle' => 'Rincian Pesanan - KOMP JAYA',
                'id' => $id,
                'cart' => $cart,
                'order' => $order,
                'cartList' => $cartList,
                'userData' => $userData
            ]);
        } else {
            $page = (int) ($_GET['page'] ?? 0);
            $filter = [
                'status' => trim($_GET['status_filter'] ?? ''),
                'payment_status' => $_GET['payment_status'] ?? '',
            ];

            $filteredOrder = $this->order->getAllPaginated($page, 5, $filter);

            view('admin/order/index', [
                'pageTitle' => 'Kelola Pesanan - KOMP JAYA',
                'orders' => $filteredOrder['data'],
                'pagination' => $filteredOrder,
                'filters'    => $filter,
            ]);
        }
    }

    public function post_order($subAction = 'index', $id = null)
    {
        if ($subAction === 'update-status') {

            $status = $_POST['status'] ?? '';

            if (empty($status) || !in_array($status, ['processed', 'finished', 'ended'])) notAllowed();
            if (!filter_var($id, FILTER_VALIDATE_INT)) notFound();

            $id = (int) $id;

            $order = $this->order->getOrderById($id);
            if (!$order) notFound();

            $this->order->updateStatus($id, $status);

            Session::flash('success', 'Berhasil mengubah status pesanan!');
            header('Location: ' . BASE_URL . '/admin/order/show/' . $id);
        } else {
            notFound();
        }
    }

    public function get_user($subAction = 'index')
    {
        $allUsers = $this->users->getAll();
        view('admin/user/index', ['pageTitle' => 'Kelola User - KOMP JAYA', 'users' => $allUsers]);
    }

    // POST Handlers for Mock Actions (Redirect with status/feedback query params)
    public function post_catalog($subAction = 'index', $id = null)
    {
        switch ($subAction) {
            case 'save':
                $name           = trim($_POST['name']           ?? '');
                $slug           = trim($_POST['slug']           ?? '');
                $description    = trim($_POST['description']    ?? '');
                $is_active      = (int) ($_POST['is_active']     ?? 0);
                // $id             = (int) $_POST['id']     ?? null;

                $errors = [];

                if (!$name)                                         $errors[] = 'Nama katalog wajib diisi';
                if (strlen($name) > 100)                            $errors[] = 'Nama katalog maksimal 100 karakter';
                if (strlen($description) > 65535)                   $errors[] = 'Deskripsi terlalu panjang';
                if (!$slug)                                         $errors[] = 'Slug wajib diisi';
                if (!preg_match('/^[a-z0-9-]+$/', $slug))           $errors[] = 'Slug hanya boleh huruf kecil, angka, dan strip';
                if (strlen($slug) > 120)                            $errors[] = 'Slug maksimal 120 karakter';
                if (!in_array($is_active, [0, 1], true))            $errors[] = 'Status katalog tidak valid';
                if ($this->product->slugExists($slug, $id))         $errors[] = 'Slug sudah digunakan';

                if ($errors) {
                    Session::flash('error', implode(', ', $errors));
                    Session::flash('form', $_POST);
                    header('Location: ' . BASE_URL . '/admin/catalog/form');
                    exit;
                }

                // update if id exist, create if not.
                if ($id) {
                    $this->product->catalogUpdate($id, $name, $description, $slug, $is_active);
                    Session::flash('success', 'Berhasil mengubah katalog!');
                } else {
                    $this->product->createCatalog($name, $description, $slug, $is_active);
                    Session::flash('success', 'Berhasil menambahkan katalog baru!');
                }
                header('Location: ' . BASE_URL . '/admin/catalog');
                break;
            case 'delete':
                if (!$id) {
                    Session::flash('error', 'tidak dapat menghapus item. item tak dikenal');
                    header('Location: ' . BASE_URL . '/admin/catalog');
                    exit;
                }
                $this->product->catalogDelete($id);
                Session::flash('success', 'Berhasil menghapus katalog!');
                header('Location: ' . BASE_URL . '/admin/catalog');

                break;
            default:
                header('Location: ' . BASE_URL . '/admin/catalog');
                break;
        }
    }

    public function post_product($subAction = 'index', $id = null)
    {

        switch ($subAction) {
            case 'save':
                $name           = trim($_POST['name']           ?? '');
                $sku            = trim($_POST['sku']            ?? '');
                $description    = trim($_POST['description']    ?? '');
                $image_url      = trim($_POST['image_url']      ?? '');
                $catalog_id     = (int) ($_POST['catalog_id']     ?? null);
                $price          = (int) ($_POST['price']          ?? 0);
                $stock_qty      = (int) ($_POST['stock_qty']      ?? 0);
                $is_active      = (int) ($_POST['is_active']      ?? 0);

                $errors = [];

                if (!$name)                                                         $errors[] = 'Nama produk wajib diisi';
                if (strlen($name) > 200)                                            $errors[] = 'Nama produk maksimal 200 karakter';
                if ($price === '' || !is_numeric($price))                           $errors[] = 'Harga harus berupa angka';
                if ($price < 0)                                                     $errors[] = 'Harga tidak boleh negatif';
                if (!filter_var($stock_qty, FILTER_VALIDATE_INT) &&                 $stock_qty != 0) $errors[] = 'Stok tidak valid';
                if ($stock_qty < 0)                                                 $errors[] = 'Stok tidak boleh negatif';
                if ($sku && strlen($sku) > 80)                                      $errors[] = 'SKU maksimal 80 karakter';
                if ($sku && $this->product->skuExists($sku, $id))                        $errors[] = 'SKU sudah digunakan';
                if ($image_url && !filter_var($image_url, FILTER_VALIDATE_URL))     $errors[] = 'URL gambar tidak valid';
                if (!in_array($is_active, [0, 1], true))                            $errors[] = 'Status produk tidak valid';
                // if (!$this->catalogs->exists($catalog_id))                          $errors[] = 'Kategori tidak ditemukan';

                if ($errors) {
                    Session::flash('error', implode(', ', $errors));
                    Session::flash('form', $_POST);
                    header('Location: ' . BASE_URL . '/admin/product/form');
                    exit;
                }

                if ($id) {
                    $this->product->update($id, $name, $description, $price, $stock_qty, $sku, $image_url, $catalog_id, $is_active);
                    Session::flash('success', 'Berhasil mengpudate produk!');
                } else {
                    $this->product->create($name, $description, $price, $stock_qty, $sku, $image_url, $catalog_id, $is_active);
                    Session::flash('success', 'Berhasil menambahkan produk!');
                }
                header('Location: ' . BASE_URL . '/admin/product');
                break;
            case 'delete':
                if (!$id) {
                    Session::flash('error', 'tidak dapat menghapus produk. produk tak dikenal');
                    header('Location: ' . BASE_URL . '/admin/product');
                    exit;
                }
                $this->product->delete($id);
                Session::flash('success', 'Berhasil menghapus produk!');
                header('Location: ' . BASE_URL . '/admin/product');
                break;
            // case '':
            //     break;
            default:
                header('Location: ' . BASE_URL . '/admin/product');
                break;
        }
        //     redirect('/admin/product?status=deleted');
        // if ($subAction === 'delete') {
        // }

    }

    // public function post_order($subAction = 'update-status', $id = null)
    // {
    //     $status = $_POST['status'] ?? 'processed';
    //     redirect('/admin/order/show/' . ($id ?? 1) . '?status=updated&state=' . $status);
    // }

    // public function post_user($subAction = 'change-role')
    // {
    //     $role = $_POST['role'] ?? 'customer';
    //     $userId = $_POST['user_id'] ?? 1;
    //     redirect('/admin/user?status=role_updated&user=' . $userId . '&role=' . $role);
    // }
}
