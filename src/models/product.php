<?php
class ProductModel extends BaseModel
{

    public function getAll(?int $catalogId = null): array
    {
        if ($catalogId) {
            return $this->query(
                'SELECT p.*, c.name AS catalog_name FROM products p
                 JOIN catalogs c ON c.id = p.catalog_id
                 WHERE p.is_active = 1 AND p.catalog_id = :cid ORDER BY p.created_at DESC',
                [':cid' => $catalogId]
            )->fetchAll();
        }
        return $this->query(
            'SELECT p.*, c.name AS catalog_name FROM products p
             JOIN catalogs c ON c.id = p.catalog_id
             WHERE p.is_active = 1 ORDER BY p.created_at DESC'
        )->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $row = $this->query(
            'SELECT p.*, c.name AS catalog_name FROM products p
             JOIN catalogs c ON c.id = p.catalog_id
             WHERE p.id = :id AND p.is_active = 1',
            [':id' => $id]
        )->fetch();
        return $row ?: null;
    }
    public function findByIdAdmin(int $id): ?array
    {
        $row = $this->query(
            'SELECT p.*, c.name AS catalog_name FROM products p
             JOIN catalogs c ON c.id = p.catalog_id
             WHERE p.id = :id',
            [':id' => $id]
        )->fetch();
        return $row ?: null;
    }

    public function getAllCatalogs(): array
    {
        return $this->query('SELECT * FROM catalogs WHERE is_active = 1')->fetchAll();
    }

    public function skuExists(string $sku, ?int $id): bool
    {
        $product = $this->query('SELECT * FROM products WHERE sku = :sku', [':sku' => $sku])->fetch();

        if (!$product) return false;
        if ($product['id'] == $id) return false;
        return true;
    }
    public function findBySKU(string $sku)
    {
        $product = $this->query('SELECT p.*, c.name AS catalog_name FROM products p
        LEFT JOIN catalogs c ON p.catalog_id = c.id
        WHERE p.sku = :sku AND p.is_active = 1', [':sku' => $sku])->fetch();
        return $product ?: null;
    }

    public function slugExists(string $slug, ?int $id): bool
    {
        $catalog = $this->query('SELECT * FROM catalogs WHERE slug = :slug', [':slug' => $slug])->fetch();

        if (!$catalog) return false;
        if ($catalog['id'] == $id) return false;
        return true;
    }

    public function getCatalog(int $id)
    {
        return $this->query('SELECT * FROM catalogs WHERE id = :id ORDER BY name', [':id' => $id])->fetch();
    }

    // --- Admin ---
    public function getAllCatalogsAdmin(): array
    {
        return $this->query('SELECT c.*, count(p.id) as product_count FROM catalogs c
        LEFT JOIN products p
            ON p.catalog_id = c.id
        GROUP BY
            c.id,
            c.name,
            c.slug,
            c.description,
            c.is_active
        ORDER BY name')->fetchAll();
    }
    public function getAllAdmin(): array
    {
        return $this->query(
            'SELECT p.*, c.name AS catalog_name FROM products p
            LEFT JOIN catalogs c ON c.id = p.catalog_id ORDER BY p.created_at DESC'
        )->fetchAll();
    }

    /**
     * Get paginated products with optional filters.
     * @param int $page Current page (1-indexed)
     * @param int $perPage Items per page
     * @param array $filters Associative array with optional keys: search, catalog_id, status
     * @return array ['data' => [...], 'total' => int, 'page' => int, 'perPage' => int, 'totalPages' => int]
     */
    public function getAllPaginated(int $page = 1, int $perPage = 10, array $filters = [], bool $isAdmin = false): array
    {
        $where = [];
        $params = [];

        // Search filter (name or SKU)
        if (!empty($filters['search'])) {
            $where[] = '(p.name LIKE :search_name OR p.sku LIKE :search_sku OR p.description LIKE :search_desc )';
            $searchTerm = '%' . $filters['search'] . '%';
            $params[':search_name'] = $searchTerm;
            $params[':search_sku'] = $searchTerm;
            $params[':search_desc'] = $searchTerm;
        }

        // Catalog filter
        if (!empty($filters['catalog_id'])) {
            $where[] = 'p.catalog_id = :catalog_id';
            $params[':catalog_id'] = (int) $filters['catalog_id'];
        }

        // Status filter (active / archived)
        if ($isAdmin) {
            if (isset($filters['status']) && $filters['status'] !== '') {
                $where[] = 'p.is_active = :is_active';
                $params[':is_active'] = (int) $filters['status'];
            }
        } else {
            $where[] = 'p.is_active = :is_active';
            $params[':is_active'] = 1;
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Count total
        $countSql = "SELECT COUNT(*) FROM products p LEFT JOIN catalogs c ON c.id = p.catalog_id {$whereSql}";
        $total = (int) $this->query($countSql, $params)->fetchColumn();

        // Calculate pagination
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        // Fetch data
        $dataSql = "SELECT p.*, c.name AS catalog_name FROM products p
            LEFT JOIN catalogs c ON c.id = p.catalog_id
            {$whereSql}
            ORDER BY p.created_at DESC
            LIMIT {$perPage} OFFSET {$offset}";

        $data = $this->query($dataSql, $params)->fetchAll();

        return [
            'data'       => $data,
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => $totalPages,
        ];
    }

    public function create(string $name, string $description, int $price, int $stock_qty, string $sku, string $image_url, int|null $catalog_id = null, int $is_active): int
    {
        $this->query(
            'INSERT INTO products (catalog_id, name, description, price, stock_qty, sku, image_url, is_active)
            VALUES (:catalog_id, :name, :description, :price, :stock_qty, :sku, :image_url, :is_active)',
            [
                ':name' => $name,
                ':description' => $description,
                ':price' => $price,
                ':stock_qty' => $stock_qty,
                ':sku' => $sku,
                ':image_url' => $image_url,
                ':catalog_id' => $catalog_id,
                ':is_active' => $is_active,
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function createCatalog(string $name, string $description, string $slug, int $is_active): int
    {
        $this->query(
            'INSERT INTO catalogs (name, description, slug, is_active)
            VALUES (:name, :description, :slug, :is_active)',
            [
                ':name' => $name,
                ':description' => $description,
                ':slug' => $slug,
                ':is_active' => $is_active,
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name, string $description, int $price, int $stock_qty, string $sku, string $image_url, int|null $catalog_id = null, int $is_active): void
    {
        $this->query(
            'UPDATE products SET catalog_id=:catalog_id, name=:name, description=:description,
             price=:price, stock_qty=:stock_qty, sku=:sku, image_url=:image_url, is_active=:is_active WHERE id=:id',
            [
                ':id' => $id,
                ':name' => $name,
                ':description' => $description,
                ':price' => $price,
                ':stock_qty' => $stock_qty,
                ':sku' => $sku,
                ':image_url' => $image_url,
                ':catalog_id' => $catalog_id,
                ':is_active' => $is_active,
            ]
        );
    }

    public function updateStock(int $id, int $stock_qty): void
    {

        $this->query(
            'UPDATE products SET stock_qty=:stock_qty WHERE id=:id',
            [
                ':id' => $id,
                ':stock_qty' => $stock_qty
            ]
        );
    }

    public function catalogUpdate(int $id, string $name, string $description, string $slug, int $is_active): void
    {
        $this->query(
            'UPDATE catalogs SET name=:name, description=:description,
             slug=:slug, is_active=:is_active WHERE id=:id',
            [
                ':id' => $id,
                ':name' => $name,
                ':description' => $description,
                ':slug' => $slug,
                ':is_active' => $is_active,
            ]
        );
    }

    public function delete(int $id): void
    {
        $this->query('DELETE FROM products WHERE id = :id', [':id' => $id]);
    }

    public function catalogDelete(int $id): void
    {
        $this->query('DELETE FROM catalogs WHERE id = :id', [':id' => $id]);
    }
}
