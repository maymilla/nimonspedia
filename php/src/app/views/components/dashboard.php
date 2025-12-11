<?php
    // halaman khusus seller
    requireSeller();
?>

<div class="dashboard">
    <div class="store-info">
        <div class="dashboard-avatar">
            <?php if (isset($_SESSION['avatar_path'])): ?>
                <img src="<?php echo $_SESSION['avatar_path']; ?>"/>
            <?php else: ?>
                <img src="/public/assets/images/profiles/default-avatar.webp"/>
            <?php endif; ?>
        </div> 
        <div class="store-name"><?php echo $_SESSION['store_name']; ?></div> 
        <div class="store-description"><?php echo $_SESSION['store_description']; ?></div> 
    </div>
    <div class="stats-info">
        <p class="stats-info-title">Another Pages</p>
        <div class="anchors" >
            <a href="/productmanagement" class="anchor-item" >Product Management  ></a> 
            <a href="/ordermanagement" class="anchor-item" >Order Management  ></a> 
            <a href="/seller/products/create" class="anchor-item" >Add Product  ></a> 
            <a href="/chat" class="anchor-item">Chat ></a>
        </div>
        <p class="stats-info-title">Quick Stats</p>
        <div class="quick-stats" >
            <div class="stats-item" >
                <span class="stats-item-label">Product Total</span>
                <span class="stats-item-value"><?= $_SESSION['product_count'] ?></span>
            </div> 
            <div class="stats-item" >
                <span class="stats-item-label">Pending Orders Total</span>
                <span class="stats-item-value"><?= $_SESSION['pending_orders_count'] ?></span>
            </div> 
            <div class="stats-item" >
                <span class="stats-item-label">Low Stock Product</span>
                <span class="stats-item-value"><?= $_SESSION['low_stock_count'] ?></span>
            </div> 
            <div class="stats-item" >
                <span class="stats-item-label">Store Balance</span>
                <span class="stats-item-value">Rp.<?= $_SESSION['store_balance'] ?></span>
            </div> 
        </div>
        <p class="stats-info-title">Edit Store Profile</p>
        <form action="/dashboard/edit" class="edit-store" method="POST" enctype="multipart/form-data" id="dashboard-edit-form">
            <!-- <p class="edit-store-title" >title</p>  -->
            <div class="edit-store-labels">
                <label for="new_username">Change Store Name </label>
                <label for="new_avatar">Change Store Avatar </label>
                <label for="new_description">Change Store Description </label>
                <button type="submit" class="store-edit-button">Edit</button>
            </div>
            <div class="edit-store-inputs">
                <input type="text" id="new_username" name="new_username" class="profile-edit-input" placeholder="max 100 characters"/>
                <input type="file" id="new_avatar" name="new_avatar" class="profile-edit-input" placeholder="New Avatar"/>
                <div class="edit-store-description">
                    <div id="dashboardQuillEditor"></div>
                    <textarea name="new_description" style="display:none" id="dashboardHiddenArea"></textarea>
                </div> 
            </div>
        </form>
    </div>
</div>

<script>
const options = {
  placeholder: 'Deskripsikan Tokomu...',
  theme: 'snow'
};

const dashboardQuill = new Quill('#dashboardQuillEditor', options);
const dashboardForm = document.getElementById("dashboard-edit-form");
const dashboardTextarea = document.getElementById('dashboardHiddenArea');

dashboardForm.addEventListener("submit", function(e) {
  dashboardTextarea.value = dashboardQuill.root.innerHTML;

  console.log(dashboardQuill.root.innerHTML);
})

</script>
