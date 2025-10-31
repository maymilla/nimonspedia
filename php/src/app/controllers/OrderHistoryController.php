<?php

class OrderHistoryController extends BaseController {
    public function index() {
        $this->render('components/orderHistory', [
            'title' => 'Order History - Nimonspedia',
            'hideNavbar' => false
        ]);
    }
}
?>