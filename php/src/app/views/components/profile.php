<?php
    // harus login dulu le
    requireAuth();
?>

<div class="profile-container">
    <div class="profile-container-info">
        <?php
        // memastikan data user dari controller
        if (!isset($name)) {
            $name = "Default Name";
        }
        if (!isset($email)) {
            $email = "default@email.com";
        }
        if (!isset($address)) {
            $address = "Default Address";
        }
        // print_r($_SESSION);
        ?>
        <div class="avatar-container">
            <div class="avatar-container-2">
                <!-- <script>
                    console.log("Avatar Path: <?php echo isset($avatarpath) ? $avatarpath : 'not set'; ?>");
                </script> -->
                 <?php if (isset($avatarpath)): ?>
                    <img src="<?php echo $avatarpath; ?>"/>
                <?php endif; ?>
            </div>
            <a href="#edit-avatar-form" class="profile-change-container">change avatar</a>
        </div>
        <div class="profile-details">
            <span class="profile-details-title">Profile Details</span>
            <div class="profile-details-2">
                <div class="profile-detail-labels">
                    <div class="profile-label-item">Name</div>
                    <div class="profile-label-item">Email</div>
                    <div class="profile-label-item">Password</div>
                    <div class="profile-label-item">Address</div>
                </div>
                <div class="profile-detail-values">
                    <div class="profile-value-item"> 
                        <?php echo htmlspecialchars($name); ?>
                        <a href="#edit-username-form">
                            <img src="/public/assets/images/icons/edit-icon.png" alt="Edit" class="edit-icon" />
                        </a>
                    </div>
                    <div class="profile-value-item"> 
                        <?php echo htmlspecialchars($email); ?>
                        <!-- Email tidak bisa di edit -->
                    </div>
                    <div class="profile-value-item"> 
                        *******
                        <a href="#edit-password-form">
                            <img src="/public/assets/images/icons/edit-icon.png" alt="Edit" class="edit-icon" />
                        </a>
                    </div>    
                    <div class="profile-value-item"> 
                        <?php echo htmlspecialchars($address); ?>
                        <a href="#edit-address-form">
                            <img src="/public/assets/images/icons/edit-icon.png" alt="Edit" class="edit-icon" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="profile-container-edit">
        <div class="profile-edit-username"> 
            <div id="edit-username-title" class="profile-edit-title">Edit Username</div>
            <form action="/profile/edit-username" method="POST" class="profile-edit-box" id="edit-username-form">
                <input type="text" name="new_username" class="profile-edit-input" placeholder="New Username" required/>
                <button type="submit" class="profile-edit-button">Edit</button>
            </form>
            <div class="profile-edit-title">Edit Address</div>
            <form action="/profile/edit-address" method="POST" class="profile-edit-box" id="edit-address-form">
                <input type="text" name="new_address" class="profile-edit-input" placeholder="New Address" required/>
                <button type="submit" class="profile-edit-button">Edit</button>
            </form>
            <div class="profile-edit-title">Edit Avatar</div>
            <form action="/profile/edit-avatar" method="POST" class="profile-edit-box" id="edit-avatar-form" enctype="multipart/form-data">
                <input type="file" name="new_avatar" class="profile-edit-input" accept=".png, .jpg, .jpeg, .webp" required/>
                <button type="submit" class="profile-edit-button">Edit</button>
            </form>
        </div>
        <div class="profile-edit-password"> 
            <div id="edit-password-title" class="profile-edit-title">Edit Password</div>
            <form action="/profile/edit-password" method="POST" id="edit-password-form" class="profile-edit-box-password">
                <input type="password" name="old_password" class="profile-edit-input" placeholder="Old Password" required/>
                <input type="password" name="new_password" class="profile-edit-input" placeholder="New Password" required/>
                <input type="password" name="new_password_confirm" class="profile-edit-input" placeholder="Confirm New Password" required/>
                <button type="submit" class="profile-edit-button">Edit</button>
            </form>
        </div>
    </div>
</div>

<script>
  const modal = document.getElementById('formModal');

  function openModal() {
    modal.style.display = 'flex';
  }

  function closeModal() {
    modal.style.display = 'none';
  }

  document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault(); // mencegah reload page
    alert('Form submitted: ' + this.name.value + ', ' + this.email.value);
    closeModal(); // menutup modal setelah submit
  });
</script>




