
<?php
    // harus logout dulu
    requireGuest();
?>
<div class="auth-container">
    <a href="/" class="auth-logo">
        <span>Nimonspedia</span>
    </a>    
    <form action="/register" method="POST" class="auth-card" enctype="multipart/form-data" id="auth-card">

        <p class="auth-subtitle">Daftar</p>

        <!-- Pilih role -->
        <div class="auth-role-selection">
            <label class="auth-role-label">
                <input class="auth-role-label" type="radio" name="role" value="BUYER" checked> Buyer
            </label>
            <label class="auth-role-label">
                <input class="auth-role-label" type="radio" name="role" value="SELLER"> Seller
            </label>
        </div>

         <ul class="auth-input-list">
            <li class="auth-input-item">
                <input class="auth-input" type="text" id="username" name="username" placeholder="Username" required>
            </li>
            
            <li class="auth-input-item">
                <input class="auth-input" type="email" id="email" name="email" placeholder="Email" required>
            </li>
            <li class="auth-input-item">
                <input class="auth-input" type="password" id="password" name="password" placeholder="Password" required>
            </li>
            <li class="auth-input-item">
                <input class="auth-input" type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm Password" required>
            </li>
            <li class="auth-input-item">
                <input class="auth-input" type="text" id="address" name="address" placeholder="Address" required>
            </li>

            <!-- Fields khusus Seller -->
            <li class="seller-only">
                <input class="auth-input" type="text" id="store_name" name="store_name" placeholder="Nama Toko" required>
            </li>
            <li class="seller-only">
                <!-- <textarea class="auth-input" name="store_description" id="store_description" rows="6" cols="50" placeholder="Deskripsi Toko" required></textarea> -->
                <div id="registerQuillEditor"></div>
                <textarea name="store_description"
                id="registerHiddenArea"
                style="position:absolute; left:-9999px; top:-9999px;"></textarea>            </li>
            <li class="seller-only">
                <input class="auth-input" type="file" id="avatar" name="avatar" accept=".png, .jpg, .jpeg, .webp" >
            </li>

        </ul>
        
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
    
    <p class="auth-link">
        Sudah punya akun? <a href="/login">Login di sini</a>
    </p>
</div>


<script>
// console.log('Register page script loaded');
const roleRadios = document.querySelectorAll('input[name="role"]');
// console.log(roleRadios);
const sellerFields = document.querySelectorAll('.seller-only');
// console.log(sellerFields);

function toggleSellerFields() {
    const isSeller = document.querySelector('input[name="role"]:checked').value === 'SELLER';
    console.log('Is Seller:', isSeller);
    sellerFields.forEach(field => {
        field.style.display = isSeller ? 'block' : 'none';
        // Required hanya kalau Seller
        const input = field.querySelector('input, textarea' );
        if(input && !input.hasAttribute('data-video')){
            input.required = isSeller;
        }
        console.log('input:', input);
    });
}

toggleSellerFields();

roleRadios.forEach(radio => {
    radio.addEventListener('change', toggleSellerFields);
});

// quill editor 
const options = {
  placeholder: 'Deskripsikan Tokomu...',
  theme: 'snow'
};


const registerQuill = new Quill('#registerQuillEditor', options);
const registerForm = document.getElementById("auth-card");
const registerTextarea = document.getElementById('registerHiddenArea');

registerForm.addEventListener("submit", function(e) {
  const isSeller = document.querySelector('input[name="role"]:checked').value === 'SELLER';
  
  if (isSeller) {
    registerTextarea.value = registerQuill.root.innerHTML;
    if (registerTextarea.value.replace(/<[^>]*>?/gm, '').trim() === "") {
      e.preventDefault();
      alert("Deskripsi tidak boleh kosong!");
      return;
    }
    console.log(registerQuill.root.innerHTML);
  }
})

</script>
