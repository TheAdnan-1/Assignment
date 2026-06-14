<nav class="navbar">

    <div class="logo">
        MyCompany
    </div>

    <ul>

        <li>
            <a href="index.php">
                Home
            </a>
        </li>

        <li>
            <a href="activities.php">
                Activities
            </a>
        </li>

        <li>
            <a href="achievements.php">
                Achievements
            </a>
        </li>

        <?php if(isset($_SESSION['user_id'])): ?>

        <li>
            <a href="dashboard.php">
                Dashboard
            </a>
        </li>

        <li>
            <a href="auth/logout.php">
                Logout
            </a>
        </li>

        <?php else: ?>

        <li>
            <a href="auth/login.php">
                Login
            </a>
        </li>

        <li>
            <a href="auth/register.php">
                Register
            </a>
        </li>

        <?php endif; ?>

    </ul>

</nav>