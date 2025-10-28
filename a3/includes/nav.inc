<header class="header-expand-sm">
    <nav class="navbar navbar-expand-sm justify-content-left">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="assets/images/SkillSwap_logo.png" alt="SkillSwap Logo" id="logo" class="logo">
            </a>
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_title === 'Home' ? 'active' : '')?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_title === 'All Skills' ? 'active' : '')?>" href="skills.php">All Skills</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_title === 'Gallery' ? 'active' : '')?>" href="gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_title === 'Add New Skill' ? 'active' : '')?>" href="add.php">Add Skill</a>
                </li>
            </ul>

                <div class="d-flex align-items-center ms-auto">
                    <ul class="navbar-nav flex-row align-items-center mb-0">
                        <?php if (!empty($_SESSION['username'])): ?>
                            <li class="nav-item me-3">
                                <span class="p-0">Hello, <?= htmlspecialchars($_SESSION['username']) ?></span>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="logout.php">Logout</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item me-3">
                                <a class="nav-link <?= ($page_title === 'Login' ? 'active' : '') ?>" href="login.php">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= ($page_title === 'Register' ? 'active' : '') ?>" href="register.php">Register</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                    <form class="d-flex" method="get" action="search.php">        
                        <div class="input-group ms-3">
                            <button class="btn btn-light d-flex align-items-center justify-content-center" type="submit" aria-label="Search">
                                <span class="material-icons">search</span>
                            </button>
                            <input class="form-control" type="text" name="q" placeholder="Search skills...">
                        </div>
                    </form>
                </div>
            </form>
        </div>
    </nav>
</header>