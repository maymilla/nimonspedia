<!-- placeholder -->
<?php
?>

<div class="auth-container">
    <div class="auth-card">
        <h1>Register to Nimonspedia</h1>

        <!-- <pre><?php var_dump($users); ?></pre> -->

        
        <form action="/register" method="POST" class="auth-form">
            <!-- Pilih role -->
            <label>
                <input type="radio" name="role" value="BUYER" checked> Buyer
            </label>
            <label>
                <input type="radio" name="role" value="SELLER"> Seller
            </label>

            <ul>
                <li>
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </li>
                
                <li>
                    <label for="email">Email: </label>
                    <input type="email" id="email" name="email" required>
                </li>
                <li>
                    <label for="password">Password: </label>
                    <input type="password" id="password" name="password" required>
                </li>
                <li>
                    <label for="address">Address: </label>
                    <input type="text" id="address" name="address" required>
                </li>

                <!-- Fields khusus Seller -->
                <!-- <li class="seller-only">
                    <label for="store_name">Nama Toko: </label>
                    <input type="text" id="store_name" name="store_name" required>
                </li>
                <li class="seller-only">
                    <label for="store_description">Deskripsi Toko:</label>
                    <textarea name="store_description" id="store_description" rows="6" cols="50" required></textarea>
                </li> -->
                <!-- <li class="seller-only">
                    <label for="logo">Logo: </label>
                    <input type="file" id="logo" name="logo" accept=".png, .jpg, .jpeg" required>
                </li> -->

            </ul>
            
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
        
        <p class="auth-link">
            Already have an account? <a href="/login">Login here</a>
        </p>
    </div>
</div>


<script>
console.log('Register page script loaded');
const roleRadios = document.querySelectorAll('input[name="role"]');
console.log(roleRadios);
const sellerFields = document.querySelectorAll('.seller-only');
console.log(sellerFields);

function toggleSellerFields() {
    const isSeller = document.querySelector('input[name="role"]:checked').value === 'SELLER';
    console.log('Is Seller:', isSeller);
    sellerFields.forEach(field => {
        field.style.display = isSeller ? 'block' : 'none';
        // Required hanya kalau Seller
        const input = field.querySelector('input, textarea' );
        if(input){
            input.required = isSeller;
        }
    });
}

toggleSellerFields();

roleRadios.forEach(radio => {
    radio.addEventListener('change', toggleSellerFields);
});



</script>
