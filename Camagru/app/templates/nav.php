<ul class="navbar-nav ml-auto">
    <li class="nav-item">
        <a class="nav-link text-nav" data-nav="home" id="home" href="/home">Home</a>
    </li>
    <?php if (isset($_SESSION['user_id'])): ?>
        <li class="nav-item">
            <a class="nav-link text-nav" data-nav="profile" id="profile" href="/profile">Profile</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nav" data-nav="editor" id="editor" href="/editor">Editing</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nav" data-nav="logout" id="logout" href="/logout">Logout</a>
        </li>
    <?php else: ?>
        <li class="nav-item">
            <a class="nav-link text-nav" data-nav="login" id="login" href="/login">Login</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-nav" data-nav="register" id="register" href="/register">Register</a>
        </li>
    <?php endif; ?>
</ul>