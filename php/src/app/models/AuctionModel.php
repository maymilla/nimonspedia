<?php
class AuctionModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function createAuction($productId, $startingPrice, $minIncrement, $quantity, $startTime) {
        $stmt = $this->db->query(
            'INSERT INTO Auctions (product_id, starting_price, current_price, min_increment, quantity, start_time, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$productId, $startingPrice, $startingPrice, $minIncrement, $quantity, $startTime, 'scheduled']
        );
        return $this->db->lastInsertId();
    }

    public function getAuctionByProductId($productId) {
        $stmt = $this->db->query(
            'SELECT * FROM Auctions WHERE product_id = ? ORDER BY created_at DESC LIMIT 1',
            [$productId]
        );
        return $stmt->fetch();
    }

    public function getAuctionById($auctionId) {
        $stmt = $this->db->query(
            'SELECT * FROM Auctions WHERE auction_id = ?',
            [$auctionId]
        );
        return $stmt->fetch();
    }

    public function getAuctionsByStoreId($storeId, $offset = 0, $orderBy = 'start_time DESC', $statusFilter = 'All', $keyword = '') {
        $query = 'SELECT 
                    a.auction_id,
                    a.starting_price,
                    a.current_price,
                    a.start_time,
                    a.status,
                    p.product_name,
                    p.main_image_path,
                    u.name as winner_name
                  FROM Auctions a
                  INNER JOIN Product p ON a.product_id = p.product_id
                  INNER JOIN Store s ON p.store_id = s.store_id
                  LEFT JOIN "User" u ON a.winner_id = u.user_id
                  WHERE s.store_id = ?';
        
        $params = [$storeId];

        // Filter by status
        if ($statusFilter !== 'All') {
            $query .= ' AND a.status = ?';
            $params[] = strtolower($statusFilter);
        }

        // Filter by keyword (product name)
        if (!empty($keyword)) {
            $query .= ' AND LOWER(p.product_name) LIKE ?';
            $params[] = '%' . strtolower($keyword) . '%';
        }

        // Add ordering
        $query .= ' ORDER BY ' . $orderBy;
        
        // Add limit and offset
        $query .= ' LIMIT 5 OFFSET ?';
        $params[] = $offset;

        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll();
    }

    public function countAuctionsByStoreId($storeId, $statusFilter = 'All', $keyword = '') {
        $query = 'SELECT COUNT(*) as total
                  FROM Auctions a
                  INNER JOIN Product p ON a.product_id = p.product_id
                  INNER JOIN Store s ON p.store_id = s.store_id
                  WHERE s.store_id = ?';
        
        $params = [$storeId];

        // Filter by status
        if ($statusFilter !== 'All') {
            $query .= ' AND a.status = ?';
            $params[] = strtolower($statusFilter);
        }

        // Filter by keyword
        if (!empty($keyword)) {
            $query .= ' AND LOWER(p.product_name) LIKE ?';
            $params[] = '%' . strtolower($keyword) . '%';
        }

        $stmt = $this->db->query($query, $params);
        $result = $stmt->fetch();
        return $result['total'];
    }

    public function getActiveOrScheduledAuctionByStoreId($storeId) {
        $query = 'SELECT 
                    a.auction_id,
                    a.starting_price,
                    a.current_price,
                    a.start_time,
                    a.status,
                    p.product_name,
                    p.main_image_path,
                    u.name as winner_name
                  FROM Auctions a
                  INNER JOIN Product p ON a.product_id = p.product_id
                  INNER JOIN Store s ON p.store_id = s.store_id
                  LEFT JOIN "User" u ON a.winner_id = u.user_id
                  WHERE s.store_id = ? AND (a.status = \'scheduled\' OR a.status = \'active\')
                  ORDER BY a.start_time DESC
                  LIMIT 1';
        
        $stmt = $this->db->query($query, [$storeId]);
        return $stmt->fetch();
    }

    public function getActiveOrScheduledAuctionByProductId($productId) {
        $query = 'SELECT 
                    a.auction_id,
                    a.product_id,
                    a.status
                  FROM Auctions a
                  WHERE a.product_id = ? AND (a.status = \'scheduled\' OR a.status = \'active\')
                  LIMIT 1';
        
        $stmt = $this->db->query($query, [$productId]);
        return $stmt->fetch();
    }
}
?>
