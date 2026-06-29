<?php

class BrowseController
{
    private ProductModel $product;
    private cartsModel $carts;
    private cartItemsModel $cartItems;
    public function __construct()
    {
        $this->product = new ProductModel();
        $this->carts = new cartsModel();
        $this->cartItems = new cartItemsModel();
    }
    public function get_index()
    {
        $page       = max(1, (int) ($_GET['page'] ?? 1));
        $perPage    = 10;
        $filters    = [
            'search'     => trim($_GET['search'] ?? ''),
            'catalog_id' => $_GET['catalog_id'] ?? '',
        ];

        $result      = $this->product->getAllPaginated($page, $perPage, $filters);
        $allCatalogs = $this->product->getAllCatalogs();
        view('browse', [
            'pageTitle' => 'cari di ' . APP_NAME,
            'catalogs' => $allCatalogs,
            'products'   => $result['data'],
            'pagination' => $result,
            'filters'    => $filters,
        ]);
    }

    public function get_view($slug = '')
    {
        if (!$slug) notFound();
        
        $product = $this->product->findBySKU($slug);
        if (!$product) notFound();
        $filters    = ['catalog_id' => $product['catalog_id']];
        $moreProduct      = $this->product->getAllPaginated(0, 4, $filters);

        $productOnCart = null;
        if (Session::isLogged()){
            $productOnCart = $this->cartItems->getItemOnActiveCart($product['id'], Session::get('user_id'));
        }
        view('view-product', [
            'pageTitle' => $product['name'] . ' di ' . APP_NAME,
            'productData' => $product,
            'moreProduct' => $moreProduct['data'],
            'productOnCart' => $productOnCart
        ]);
    }
}
