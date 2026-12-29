<header class="header">
    <nav class="nav">
        <h1 class="logo">LearnIT</h1>

        <ul class="navbar">
            <li><a href="#resources">Resources</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#modules">Modules</a></li>
            <li><a href="#tutorials">Tutorials</a></li>
            <li><a href="add.php">Add Learning Resource</a></li>

            @if ($username)
                <li>Welcome, {{ $username }}</li>
                <li><a href="logout.php">Logout</a></li>
            @else
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            @endif
        </ul>
    </nav>
</header>
