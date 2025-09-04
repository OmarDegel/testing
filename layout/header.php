    <header>
        <nav>
            <?php if (!isset($_SESSION['name']) ): ?>
                <div></div>
                <div></div>
                <div></div>
                <div class="auth">
                    <a href="./login.php">login</a>
                    <a href="./register.php">Register</a>
                </div>
            <?php else: ?>
                <a href="./update.php">update</a>
                <a href="./delete.php">delete</a>
                <div class="auth">
                    <a href="./logout.php">logout</a>
                    <a href="./profile.php">profile</a>
                </div>
            <?php endif; ?>
        </nav>
    </header>