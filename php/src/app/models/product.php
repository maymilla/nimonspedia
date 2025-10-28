class ProductModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM products")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function add($data) {
        $stmt = $this->db->prepare("INSERT INTO products (store_id, product_name, description, price, stock, main_image_path)
                                    VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['store_id'],
            $data['product_name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['main_image_path']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE products 
                                    SET store_id = ?, product_name = ?, description = ?, price = ?, stock = ?, main_image_path = ?
                                    WHERE id=?");
        return $stmt->execute([
            $data['store_id'],
            $data['product_name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['main_image_path'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id=?");
        return $stmt->execute([$id]);
    }
}

