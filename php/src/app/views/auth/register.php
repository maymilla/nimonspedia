<!-- placeholder -->
<?php
?>

<div class="auth-container">
    <div class="auth-card">
        <h1>Register to Nimonspedia</h1>
        <p>regiter dulu bang</p>

        <?php var_dump($_SERVER['REQUEST_METHOD']); ?> <br>


        <pre><?php var_dump($users); ?></pre>

        <form action="/register" method="POST" class="auth-form">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
           <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="">--Pilih Role--</option>
                    <option value="BUYER">Buyer</option>
                    <option value="SELLER">Seller</option>
                </select>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" required>
            </div>
            
            
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
        
        <p class="auth-link">
            Already have an account? <a href="/login">Login here</a>
        </p>
    </div>
</div>