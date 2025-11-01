<?php

class DashboardController extends BaseController {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    public function index() {

        // ambil data session
        $userid = $_SESSION['user_id'] ?? null;
        

        // ambil data dari database
        $storename = $this->userModel->getStoreNameByUserId($userid);
        $storedesc = $this->userModel->getStoreDescriptionByUserId($userid);
        $storelogopath = $this->userModel->getStoreLogoPathByUserId($userid);

        $this->render('components/dashboard', [
            'title' => 'Dashboard - Nimonspedia',
            'hideNavbar' => false,
            'storename' => $storename,
            'storedesc' => $storedesc,
            'storeavatar' => $storelogopath
        ]);
    }

    public function edit() {
        // ambil data session
        $userid = $_SESSION['user_id'] ?? null;
        $username = $_SESSION['username'] ?? null;

        // ambil data dari form
        $newStoreName = !empty($_POST['new_username']) ? $_POST['new_username'] : null;
        $newStoreDesc = !empty($_POST['text']) ? $_POST['text'] : null;
        $newStoreAvatar = !empty($_FILES['new_avatar']['name']) ? $_FILES['new_avatar'] : null;


        // echo 'New Store Name: ' . $newStoreName;
        // echo 'New Store Description: ' . $newStoreDesc;
        print_r($newStoreAvatar);


        // cek apakah nama toko lebih dari 100 karakter
        if ($newStoreName !== null && !isStoreNameValid($newStoreName)) {
            $this->render('components/dashboard', [
                'title' => 'Dashboard - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Store name must be 100 characters or less',
                'notification_type' => 'error',
            ]);
            exit();
        }

        // update data di database
        if ($newStoreName !== null) {
            $this->userModel->updateStoreName($userid, $newStoreName);
            $_SESSION['store_name'] = $newStoreName;
        }
        if ($newStoreDesc !== null) {
            $this->userModel->updateStoreDescription($userid, $newStoreDesc);
            $_SESSION['store_description'] = $newStoreDesc;
        }
        if ($newStoreAvatar !== null && isset($newStoreAvatar['error']) && $newStoreAvatar['error'] === UPLOAD_ERR_OK) {
            $targetDir = "public/upload/";
            $fileTmpPath = $newStoreAvatar['tmp_name'];
            $fileName = $newStoreAvatar['name'];
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = $username . '_avatar_' . uniqid() . '.' . $fileExtension;

            $destPath = $targetDir . $newFileName;

            if (!move_uploaded_file($fileTmpPath, $destPath)) {
                // echo "Error moving the uploaded file.";
                $this->render('components/dashboard', [
                    'notification' => 'Error uploading avatar file',
                    'notification_type' => 'error',
                    'title' => 'Register - Nimonspedia',
                    'hideNavbar' => true
                ]);
                exit();
            }

            $this->userModel->updateStoreLogoPath($userid, $destPath);
            $_SESSION['avatar_path'] = $destPath;
            // echo "Avatar updated to: " . $destPath;
        }



        // redirect ke dashboard
        // $this->render('components/dashboard', [
        //     'title' => 'Dashboard - Nimonspedia',
        //     'hideNavbar' => false,
        //     'notification' => 'Store profile updated successfully',
        //     'notification_type' => 'success'
        // ]);
        header("Location: /dashboard");
        exit();
    }
}
?>