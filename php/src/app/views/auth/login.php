
<div class="auth-container">
    <a href="/" class="auth-logo">
        <span>Nimonspedia</span>
    </a>
        <?php if (!empty($error)) : ?>
        <script>
            alert("<?= addslashes($error) ?>");
        </script>
        <?php endif; ?>

        
        <form action="/login" method="POST" class="auth-card">
            <p class="auth-subtitle">Masuk ke Nimonspedia</p>
            <p class="auth-link">
                Belum punya akun? <a href="/register">Daftar di sini</a>
            </p>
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
            </ul>
            
            <button type="submit" class="btn btn-primary">Login</button>


        </form>
        
</div>