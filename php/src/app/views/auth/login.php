<!-- placeholder -->
<?php
?>

<div class="auth-container">
    <div class="auth-card">
        <h1>Login to Nimonspedia</h1>
        <p>Welcome back! Please sign in to your account.</p>
        
        <form action="/login" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        
        <p class="auth-link">
            Don't have an account? <a href="/register">Register here</a>
        </p>
    </div>
</div>