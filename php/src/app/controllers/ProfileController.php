<?php

class ProfileController extends BaseController {
    public function index() {
        $this->render('components/profile', [
            'title' => 'Profile - Nimonspedia',
            'hideNavbar' => false
        ]);
    }
}
?>