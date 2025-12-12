<?php

class ProductManagementController extends BaseController {
    private $productModel;
    private $auctionModel;

    public function __construct() {
        parent::__construct();
        $this->productModel = new ProductModel();
        $this->auctionModel = new AuctionModel();
    }
    
    public function index() {

        $page = $_GET['page'] ?? 1;  // dimulai dari 1
        $sortby = $_GET['sortby'] ?? 'Default';
        $filterby = $_GET['filterby'] ?? 'Default';
        $keyword = $_GET['keyword'] ?? '';
        $limit = 5;
        $offset = ($page - 1) * $limit;

        // menyesuaikan sort by 
        $sortOptions = [
            'Default' => 'product_id',
            'Nama A-Z' => 'product_name ASC',
            'Nama Z-A' => 'product_name DESC',
            'Harga Termurah' => 'price ASC',
            'Harga Termahal' => 'price DESC',
            'Stok Terendah' => 'stock ASC',
            'Stok Tertinggi' => 'stock DESC'
        ];
        $orderBy = $sortOptions[$sortby] ?? 'Default';


        // ambil store id dari session
        $store_id = $_SESSION['store_id'];

        // ambil data produk dari model berdasarkan store id
        $count = $this->productModel->countProductsByStoreIdWithFilter($store_id, $filterby);
        // $products = $this->productModel->getProductsByStoreIdWithSortAndFilter($store_id, $offset, $orderBy, $filterby);
        $products = $this->productModel->getProductsByStoreIdWithSortAndFilterAndKeyword($store_id, $offset, $orderBy, $filterby, $keyword);

        // Check which products are in active/scheduled auctions
        foreach ($products as &$product) {
            $auction = $this->auctionModel->getActiveOrScheduledAuctionByProductId($product['product_id']);
            $product['in_auction'] = !empty($auction);
        }

        // Fetch active/scheduled auction (only one)
        $currentAuction = $this->auctionModel->getActiveOrScheduledAuctionByStoreId($store_id);

        $this->render('components/productManagement', [
            'title' => 'Product Management - Nimonspedia',
            'hideNavbar' => false,
            'products' => $products,
            'productCount' => $count,
            'page' => $page,
            'sortby' => $sortby,
            'filterby' => $filterby,
            'keyword' => $keyword,
            'currentAuction' => $currentAuction
        ]);
    }

    public function delete() {
        $productid = $_POST['product_id'] ?? null;

        // echo "<pre>";
        // echo "Deleting product with ID: " . $productid . "\n";
        // echo "</pre>";

        if ($productid !== null && is_numeric($productid)) {
            // Check if product is in an active/scheduled auction
            $auction = $this->auctionModel->getActiveOrScheduledAuctionByProductId($productid);
            if ($auction) {
                $_SESSION['notification'] = 'Tidak dapat menghapus produk yang sedang dilelang!';
                $_SESSION['notification_type'] = 'error';
                $this->redirect('/productmanagement');
                exit();
            }

            $this->productModel->softDeleteProductById($productid);
        }

        // redirect kembali ke halaman product management
        $this->redirect('/productmanagement');
        exit();
    }

    public function searchProducts() {
        header('Content-Type: application/json');
        
        $page = $_GET['page'] ?? 1;
        $sortby = $_GET['sortby'] ?? 'Default';
        $filterby = $_GET['filterby'] ?? 'Default';
        $keyword = $_GET['keyword'] ?? '';
        $limit = 5;
        $offset = ($page - 1) * $limit;

        // Sort options
        $sortOptions = [
            'Default' => 'product_id',
            'Nama A-Z' => 'product_name ASC',
            'Nama Z-A' => 'product_name DESC',
            'Harga Termurah' => 'price ASC',
            'Harga Termahal' => 'price DESC',
            'Stok Terendah' => 'stock ASC',
            'Stok Tertinggi' => 'stock DESC'
        ];
        $orderBy = $sortOptions[$sortby] ?? 'Default';

        $store_id = $_SESSION['store_id'];
        $count = $this->productModel->countProductsByStoreIdWithFilter($store_id, $filterby);
        $products = $this->productModel->getProductsByStoreIdWithSortAndFilterAndKeyword($store_id, $offset, $orderBy, $filterby, $keyword);

        // Check which products are in active/scheduled auctions
        foreach ($products as &$product) {
            $auction = $this->auctionModel->getActiveOrScheduledAuctionByProductId($product['product_id']);
            $product['in_auction'] = !empty($auction);
        }

        // Generate HTML for table rows
        $html = '';
        if (empty($products)) {
            $html = "<tr><td colspan='7' style='text-align:center; padding: 40px;'>Produk tidak ditemukan</td></tr>";
        } else {
            foreach ($products as $item) {
                $priceFormatted = "Rp" . number_format($item['price'], 0, ',', '.');
                $productId = $item['product_id'];
                $inAuction = $item['in_auction'] ?? false;
                
                $status = '';
                switch ($item['stock']) {
                    case ($item['stock'] > 10):
                        $status = "<span class='pm-status-in-stock'>Tersedia</span>";
                        break;
                    case ($item['stock'] > 0):
                        $status = "<span class='pm-status-low-stock'>Stok Menipis</span>";
                        break;
                    default:
                        $status = "<span class='pm-status-out-of-stock'>Stok Habis</span>";
                        break;
                }
                
                // Add product name with auction badge if in auction
                $productNameDisplay = $item['product_name'];
                if ($inAuction) {
                    $productNameDisplay .= " <span class='pm-status-in-auction'>DALAM LELANG</span>";
                }
                
                $editDisabled = $inAuction ? "disabled style='opacity: 0.5; cursor: not-allowed;'" : "";
                $deleteDisabled = $inAuction ? "disabled style='opacity: 0.5; cursor: not-allowed;'" : "";
                $auctionDisabled = $inAuction ? "disabled style='opacity: 0.5; cursor: not-allowed;'" : "";
                
                $html .= "<tr>";
                $html .= "<td><img src='/public/assets/images/products/{$item['main_image_path']}' alt='thumb' width='60' height='60'></td>";
                $html .= "<td>{$productNameDisplay}</td>";
                $html .= "<td>{$item['category_name']}</td>";
                $html .= "<td>{$priceFormatted}</td>";
                $html .= "<td>{$item['stock']}</td>";
                $html .= "<td>{$status}</td>";
                $html .= "<td class='pm-actions'>";
                
                if ($inAuction) {
                    $html .= "<button type='button' class='pm-action-btn pm-action-edit' {$editDisabled}>Ubah</button>";
                    $html .= "<button type='button' class='pm-action-btn pm-action-auction' {$auctionDisabled}>Lelang</button>";
                    $html .= "<button type='button' class='pm-action-btn pm-action-delete' {$deleteDisabled}>Hapus</button>";
                } else {
                    $html .= "<form action='/seller/products/{$productId}/edit' method='GET' class='pm-button-edit'>
                                <button type='submit' class='pm-action-btn pm-action-edit'>Ubah</button>
                              </form>";
                    $html .= "<button type='button' class='pm-action-btn pm-action-auction' onclick='openAuctionModal({$productId}, &quot;{$item['product_name']}&quot;, {$item['price']})'>Lelang</button>";
                    $html .= "<form action='/productmanagement/delete' method='POST' class='pm-button-delete pm-delete-form'>
                                <input type='hidden' name='product_id' value='{$productId}'/>
                                <button type='button' class='pm-action-btn pm-action-delete pm-delete-trigger'>Hapus</button>
                              </form>";
                }
                
                $html .= "</td>";
                $html .= "</tr>";
            }
        }

        echo json_encode([
            'success' => true,
            'html' => $html,
            'total' => $count,
            'currentPage' => (int)$page
        ]);
        exit();
    }

    public function searchAuctions() {
        header('Content-Type: application/json');
        
        $page = $_GET['page'] ?? 1;
        $sortby = $_GET['sortby'] ?? 'Start Time Terbaru';
        $filterby = $_GET['filterby'] ?? 'All';
        $keyword = $_GET['keyword'] ?? '';
        $limit = 5;
        $offset = ($page - 1) * $limit;

        // Auction sort options
        $auctionSortOptions = [
            'Start Time Terbaru' => 'a.start_time DESC',
            'Start Time Terlama' => 'a.start_time ASC',
            'Starting Price Terendah' => 'a.starting_price ASC',
            'Starting Price Tertinggi' => 'a.starting_price DESC',
            'Current Price Terendah' => 'a.current_price ASC',
            'Current Price Tertinggi' => 'a.current_price DESC'
        ];
        $orderBy = $auctionSortOptions[$sortby] ?? 'a.start_time DESC';

        $store_id = $_SESSION['store_id'];
        $count = $this->auctionModel->countAuctionsByStoreId($store_id, $filterby, $keyword);
        $auctions = $this->auctionModel->getAuctionsByStoreId($store_id, $offset, $orderBy, $filterby, $keyword);

        // Generate HTML for table rows
        $html = '';
        if (empty($auctions)) {
            $html = "<tr><td colspan='7' style='text-align:center; padding: 40px;'>Lelang tidak ditemukan</td></tr>";
        } else {
            foreach ($auctions as $auction) {
                $startingPriceFormatted = "Rp " . number_format($auction['starting_price'], 0, ',', '.');
                $currentPriceFormatted = "Rp " . number_format($auction['current_price'], 0, ',', '.');
                $startTimeFormatted = date('d M Y H:i', strtotime($auction['start_time']));
                $winnerName = $auction['winner_name'] ?? '-';
                
                // Status badge styling
                $statusBadgeClass = '';
                $statusLabel = ucfirst($auction['status']);
                switch ($auction['status']) {
                    case 'scheduled':
                        $statusBadgeClass = 'al-status-scheduled';
                        $statusLabel = 'Dijadwalkan';
                        break;
                    case 'active':
                        $statusBadgeClass = 'al-status-active';
                        $statusLabel = 'Aktif';
                        break;
                    case 'ended':
                        $statusBadgeClass = 'al-status-ended';
                        $statusLabel = 'Selesai';
                        break;
                    case 'cancelled':
                        $statusBadgeClass = 'al-status-cancelled';
                        $statusLabel = 'Dibatalkan';
                        break;
                }
                
                $html .= "<tr>";
                $html .= "<td><img src='/public/assets/images/products/{$auction['main_image_path']}' alt='thumb' width='60' height='60'></td>";
                $html .= "<td>{$auction['product_name']}</td>";
                $html .= "<td>{$startingPriceFormatted}</td>";
                $html .= "<td>{$currentPriceFormatted}</td>";
                $html .= "<td>{$startTimeFormatted}</td>";
                $html .= "<td><span class='{$statusBadgeClass}'>{$statusLabel}</span></td>";
                $html .= "<td>{$winnerName}</td>";
                $html .= "</tr>";
            }
        }

        echo json_encode([
            'success' => true,
            'html' => $html,
            'total' => $count,
            'currentPage' => (int)$page
        ]);
        exit();
    }

    public function createAuction() {
        $productId = $_POST['product_id'] ?? null;
        $startingPrice = $_POST['starting_price'] ?? null;
        $minIncrement = $_POST['min_increment'] ?? null;
        $quantity = $_POST['quantity'] ?? null;
        $startTimeInput = $_POST['start_time'] ?? null;

        if (!$productId || !$startingPrice || !$minIncrement || !$quantity || !$startTimeInput) {
            $_SESSION['notification'] = 'Semua field harus diisi!';
            $_SESSION['notification_type'] = 'error';
            $this->redirect('/productmanagement');
            exit();
        }

        // Validate numeric fields
        if (!is_numeric($startingPrice) || !is_numeric($minIncrement) || !is_numeric($quantity)) {
            $_SESSION['notification'] = 'Harga dan kuantitas harus angka!';
            $_SESSION['notification_type'] = 'error';
            $this->redirect('/productmanagement');
            exit();
        }

        // Check if seller already has an active/scheduled auction
        $store_id = $_SESSION['store_id'];
        $existingAuction = $this->auctionModel->getActiveOrScheduledAuctionByStoreId($store_id);
        if ($existingAuction) {
            $_SESSION['notification'] = 'Anda sudah memiliki lelang aktif/dijadwalkan. Tunggu hingga selesai untuk membuat lelang baru.';
            $_SESSION['notification_type'] = 'error';
            $this->redirect('/productmanagement');
            exit();
        }

        // Convert datetime-local to ISO 8601 format
        $startTime = date('Y-m-d H:i:s', strtotime($startTimeInput));

        $auctionModel = new AuctionModel();
        $auctionModel->createAuction($productId, (int) $startingPrice, (int) $minIncrement, (int) $quantity, $startTime);

        // Redirect dengan success message
        $_SESSION['notification'] = 'Lelang berhasil dibuat!';
        $_SESSION['notification_type'] = 'success';
        $this->redirect('/productmanagement');
        exit();
    }
}