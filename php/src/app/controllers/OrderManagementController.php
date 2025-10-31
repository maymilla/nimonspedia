<?php

class OrderManagementController extends BaseController {
    
    public function index() {
        $this->render('components/orderManagement', [
            'title' => 'Order Management - Nimonspedia',
            'hideNavbar' => false
        ]);
    }
}