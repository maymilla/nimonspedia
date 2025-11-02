<?php

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM product")->fetchAll();
    }

    public function getAllWithStoreAndCategory() {
        $sql = "SELECT p.*, s.store_name, c.name AS category_name, c.category_id
                FROM product p
                JOIN store s ON p.store_id = s.store_id
                JOIN category_item ci ON p.product_id = ci.product_id
                JOIN category c ON ci.category_id = c.category_id
                ";
        return $this->db->query($sql)->fetchAll();
    }


    public function getById($id) {
        if (empty($id)) return false;
        $stmt = $this->db->query("SELECT * FROM product WHERE product_id = ?", [$id]);
        return $stmt->fetch();
    }

    public function getProductDetailById($id) {
        $sql = "SELECT 
                    p.*,
                    s.store_name,
                    s.store_description,
                    s.store_logo_path,
                    c.name AS category_name
                FROM product p
                JOIN store s ON p.store_id = s.store_id
                LEFT JOIN category_item ci ON p.product_id = ci.product_id
                LEFT JOIN category c ON ci.category_id = c.category_id
                WHERE p.product_id = ? AND p.deleted_at IS NULL
                LIMIT 1";
        $stmt = $this->db->query($sql, [$id]);
        return $stmt->fetch();
    }

    public function getByStoreId($storeId) {
        if (empty($storeId)) return false;
        $stmt = $this->db->query("SELECT p.*, c.name As category_name, c.category_id FROM product p JOIN category_item ci ON p.product_id = ci.product_id JOIN category c ON ci.category_id = c.category_id WHERE store_id = ?", [$storeId]);
        return $stmt->fetchAll();
    }

    public function getByAllData($data) {
        $stmt = $this->db->query("SELECT * FROM product 
                                WHERE store_id = ? 
                                AND product_name = ? 
                                AND description = ? 
                                AND price = ? 
                                AND stock = ?", 
        [$data['store_id'], $data['product_name'], $data['description'], $data['price'], $data['stock']]);
        return $stmt->fetch();
    }

    public function add($data) {
        if (empty($data)) return null;

        $stmt = $this->db->query(
            "INSERT INTO product (store_id, product_name, description, price, stock, main_image_path)
            VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['store_id'],
                $data['product_name'],
                $data['description'],
                $data['price'],
                $data['stock'],
                $data['main_image_path']
            ]
        );

        try {
            $lastId = $this->db->lastInsertId();
            return $lastId ? (int)$lastId : null;
        } catch (Exception $e) {
            return null;
        }
    }


    public function update($id, $data) {
        if (empty($id) || empty($data)) return false;
        return $this->db->query(
            "UPDATE product 
            SET store_id = ?, product_name = ?, description = ?, price = ?, stock = ?, main_image_path = ?
            WHERE product_id = ?",
            [
                $data['store_id'],
                $data['product_name'],
                $data['description'],
                $data['price'],
                $data['stock'],
                $data['main_image_path'],
                $id
            ]
        );
    }

    public function delete($id) {
        if (empty($id)) return false;
    
        $stmt = $this->db->query(
            "UPDATE product SET deleted_at = NOW() WHERE product_id = ?",
            [$id]
        );
        
        return $stmt;
    }

    public function updateStock($productId, $newStock) {
        $stmt = $this->db->query(
            "UPDATE product SET stock = ? WHERE product_id = ?",
            [$newStock, $productId]
        );
        return $stmt;
    }

    // untuk page Product Management
    public function getProductsByStoreIdWithSortAndFilter($storeId, $offset, $sortby, $filterby) {
        if (empty($storeId)) return false;

        // $validSortColumns = ['product_id', 'name', 'price', 'stock'];
        // if (!in_array($sortby, $validSortColumns)) {
        //     $sortby = 'product_id';
        // }
        if ($sortby === 'Default') {
            $sortby = 'product_id';
        }

        $stmt = $this->db->query("SELECT p.product_id, p.main_image_path, p.product_name, p.price, p.stock, c.name As category_name FROM product p JOIN category_item ci ON p.product_id = ci.product_id JOIN category c ON ci.category_id = c.category_id WHERE store_id = ? AND (c.name = ? OR ? = 'Default') AND (p.deleted_at IS NULL) ORDER BY $sortby LIMIT 5 OFFSET ?", [$storeId, $filterby, $filterby, $offset]);
        return $stmt->fetchAll();
    }

    public function countProductsByStoreIdWithFilter($storeId, $filterby) {
        if (empty($storeId)) return 0;

        $stmt = $this->db->query("SELECT COUNT(*) as total FROM product p JOIN category_item ci ON p.product_id = ci.product_id JOIN category c ON ci.category_id = c.category_id WHERE p.store_id = ? AND (c.name = ? OR ? = 'Default') AND (p.deleted_at IS NULL)", [$storeId, $filterby, $filterby]);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }

    public function getProductsByStoreIdWithSortAndFilterAndKeyword($storeId, $offset, $sortby, $filterby, $keyword) {
        if (empty($storeId)) return false;

        if ($sortby === 'Default') {
            $sortby = 'product_id';
        }

        $likeKeyword = '%' . $keyword . '%';

        $stmt = $this->db->query("
        SELECT p.product_id, p.main_image_path, p.product_name, p.price, p.stock, c.name As category_name 
        FROM product p 
        JOIN category_item ci ON p.product_id = ci.product_id 
        JOIN category c ON ci.category_id = c.category_id 
        WHERE p.store_id = ? 
        AND (c.name = ? OR ? = 'Default') 
        AND (p.product_name ILIKE ? OR ? = '') 
        AND (p.deleted_at IS NULL)
        ORDER BY $sortby 
        LIMIT 5 
        OFFSET ?", 
        [$storeId, $filterby, $filterby, $likeKeyword, $keyword, $offset]);
        return $stmt->fetchAll();
    }

    public function getFilteredProductsWithPagination($filters, $page = 1, $perPage = 15) {
        error_log("=== getFilteredProductsWithPagination CALLED ===");
        error_log("FILTERS RECEIVED: " . print_r($filters, true));
        error_log("Query search: " . ($filters['q'] ?? 'EMPTY'));
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT p.*, s.store_name, c.name AS category_name, c.category_id
                FROM product p
                JOIN store s ON p.store_id = s.store_id
                JOIN category_item ci ON p.product_id = ci.product_id
                JOIN category c ON ci.category_id = c.category_id
                WHERE p.deleted_at IS NULL";
        
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= " AND (LOWER(p.product_name) LIKE LOWER(?))";
            $searchTerm = '%' . $filters['q'] . '%';
            $params[] = $searchTerm;
            error_log("SEARCH QUERY APPLIED: " . $searchTerm);
        }

        if (!empty($filters['category'])) {
            $sql .= " AND c.category_id = ?";
            $params[] = $filters['category'];
        }
        
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $sql .= " AND p.price >= ?";
            $params[] = (float) $filters['min_price'];
        }
        
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $sql .= " AND p.price <= ?";
            $params[] = (float) $filters['max_price'];
        }
        
        $orderBy = " ORDER BY p.product_id DESC"; 
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':
                    $orderBy = " ORDER BY p.price ASC";
                    break;
                case 'price_desc':
                    $orderBy = " ORDER BY p.price DESC";
                    break;
            }
        }
        
        $sql .= $orderBy;
        
        // pagination
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = (int) $perPage;
        $params[] = (int) $offset;
        

        error_log("FINAL SQL: " . $sql);
        error_log("PARAMS: " . print_r($params, true));
        
        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function getFilteredProductsCount($filters) {
        $sql = "SELECT COUNT(DISTINCT p.product_id) as total
                FROM product p
                JOIN store s ON p.store_id = s.store_id
                JOIN category_item ci ON p.product_id = ci.product_id
                JOIN category c ON ci.category_id = c.category_id
                WHERE p.deleted_at IS NULL";
        
        $params = [];
        
        if (!empty($filters['q'])) {
            $sql .= " AND (LOWER(p.product_name) LIKE LOWER(?))";
            $searchTerm = '%' . $filters['q'] . '%';
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['category'])) {
            $sql .= " AND c.category_id = ?";
            $params[] = $filters['category'];
        }
        
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $sql .= " AND p.price >= ?";
            $params[] = (float) $filters['min_price'];
        }
        
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $sql .= " AND p.price <= ?";
            $params[] = (float) $filters['max_price'];
        }

        $stmt = $this->db->query($sql, $params);
        $result = $stmt->fetch();
        return (int) $result['total'];

    }

    public function getFilteredStoreProductsWithPagination($filters, $store_id, $page = 1, $perPage = 15) {
        error_log("=== getFilteredStoreProductsWithPagination CALLED ===");
        error_log("STORE ID: " . print_r($store_id, true));
        error_log("FILTERS RECEIVED: " . print_r($filters, true));
        $offset = ($page - 1) * $perPage;

        $baseSql = "SELECT p.*, s.store_name, c.name AS category_name, c.category_id
                    FROM product p
                    JOIN store s ON p.store_id = s.store_id
                    LEFT JOIN category_item ci ON p.product_id = ci.product_id
                    LEFT JOIN category c ON ci.category_id = c.category_id
                    WHERE p.deleted_at IS NULL";

        $whereParts = [];
        $params = [];

        $whereParts[] = "p.store_id = ?";
        $params[] = $store_id;

        if (!empty($filters['q'])) {
            $whereParts[] = "LOWER(p.product_name) LIKE LOWER(?)";
            $params[] = '%' . $filters['q'] . '%';
            error_log("SEARCH QUERY APPLIED: " . $params[count($params)-1]);
        }

        if (!empty($filters['category'])) {
            $whereParts[] = "c.category_id = ?";
            $params[] = $filters['category'];
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $whereParts[] = "p.price >= ?";
            $params[] = (float) $filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $whereParts[] = "p.price <= ?";
            $params[] = (float) $filters['max_price'];
        }

        if (!empty($whereParts)) {
            $baseSql .= ' AND ' . implode(' AND ', $whereParts);
        }

        $orderBy = " ORDER BY p.product_id DESC";
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':  $orderBy = " ORDER BY p.price ASC"; break;
                case 'price_desc': $orderBy = " ORDER BY p.price DESC"; break;
            }
        }
        $baseSql .= $orderBy;

        $baseSql .= " LIMIT ? OFFSET ?";
        $params[] = (int) $perPage;
        $params[] = (int) $offset;

        // debug / validation
        error_log("FINAL SQL (store pagination): " . $baseSql);
        error_log("PARAMS (store pagination): " . print_r($params, true));
        $placeholderCount = preg_match_all('/\?/', $baseSql, $m);
        error_log("PLACEHOLDERS: $placeholderCount, PARAMS COUNT: " . count($params));
        if ($placeholderCount !== count($params)) {
            error_log("PLACEHOLDER MISMATCH (store pagination)! SQL: {$baseSql} PARAMS: " . json_encode($params));
            throw new Exception("Placeholder count mismatch in getFilteredStoreProductsWithPagination()");
        }

        $stmt = $this->db->query($baseSql, $params);
        $rows = $stmt->fetchAll();
        error_log("RESULT COUNT (store pagination): " . count($rows));
        return $rows;
    }

    public function getFilteredStoreProductsCount($filters, $store_id) {
        $baseSql = "SELECT COUNT(DISTINCT p.product_id) as total
                    FROM product p
                    JOIN store s ON p.store_id = s.store_id
                    LEFT JOIN category_item ci ON p.product_id = ci.product_id
                    LEFT JOIN category c ON ci.category_id = c.category_id
                    WHERE p.deleted_at IS NULL";

        $whereParts = [];
        $params = [];

        $whereParts[] = "p.store_id = ?";
        $params[] = $store_id;

        if (!empty($filters['q'])) {
            $whereParts[] = "LOWER(p.product_name) LIKE LOWER(?)";
            $params[] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['category'])) {
            $whereParts[] = "c.category_id = ?";
            $params[] = $filters['category'];
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $whereParts[] = "p.price >= ?";
            $params[] = (float) $filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $whereParts[] = "p.price <= ?";
            $params[] = (float) $filters['max_price'];
        }

        if (!empty($whereParts)) {
            $baseSql .= ' AND ' . implode(' AND ', $whereParts);
        }

        error_log("COUNT FINAL SQL (store): " . $baseSql);
        error_log("COUNT PARAMS (store): " . print_r($params, true));
        $placeholderCount = preg_match_all('/\?/', $baseSql, $m);
        error_log("PLACEHOLDERS: $placeholderCount, PARAMS COUNT: " . count($params));
        if ($placeholderCount !== count($params)) {
            error_log("PLACEHOLDER MISMATCH (store count)! SQL: {$baseSql} PARAMS: " . json_encode($params));
            throw new Exception("Placeholder count mismatch in getFilteredStoreProductsCount()");
        }

        $stmt = $this->db->query($baseSql, $params);
        $result = $stmt->fetch();
        return (int)($result['total'] ?? 0);
    }

    public function softDeleteProductById($productId) {
        if (empty($productId)) return false;

        $stmt = $this->db->query(
            "UPDATE product 
            SET deleted_at = CURRENT_TIMESTAMP 
            WHERE product_id = ?",
            [$productId]
        );
        return $stmt;
    }
}


