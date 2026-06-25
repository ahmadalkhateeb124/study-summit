<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="home"><?php echo $projectName ?? 'مشروعي'; ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page ?? '') === 'home' ? 'active' : ''; ?>" href="home">الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page ?? '') === 'about' ? 'active' : ''; ?>" href="about">حول</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact">اتصل بنا</a>
                </li>
            </ul>
        </div>
    </div>
</nav>