<?php

class DashboardController extends BaseController {
    public function index() {
        $this->render('components/dashboard', [
            'title' => 'Dashboard - Nimonspedia',
            'hideNavbar' => false
        ]);
    }
}
?>