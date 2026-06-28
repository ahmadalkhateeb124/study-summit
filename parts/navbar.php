<nav class="navbar navbar-expand-lg custom-navbar fixed-top container ">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand" href="home">

            <div class="brand-text-wrap">
                <span class="brand-name">study-summit</span>
                <span class="brand-sub d-none d-lg-block">
                    <?= CheckLang('خدمات أكاديمية', 'Academic Services') ?>
                </span>
            </div>
        </a>

        <!-- Mobile: Lang + Toggler -->
        <div class="d-flex d-lg-none align-items-center gap-2 ms-auto">
            <button onclick="change_language('<?= strtolower(getLang()) === 'ar' ? 'En' : 'Ar' ?>')"
                class="btn-lang-sm">
                <?= strtolower(getLang()) === 'ar' ? 'EN' : 'ع' ?>
            </button>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon">
                    <span class="ms-burger-bar"></span>
                    <span class="ms-burger-bar"></span>
                    <span class="ms-burger-bar"></span>
                </span>
            </button>
        </div>



    </div>
    <!-- Links -->
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto gap-1 mt-2 mt-lg-0">
            <li class="nav-item">
                <a class="nav-link <?= isActive('home', $page) ?>" href="home">
                    <i class="fas fa-home d-lg-none"></i>
                    <?= CheckLang('الرئيسية', 'Home') ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="home#services">
                    <i class="fas fa-th-large d-lg-none"></i>
                    <?= CheckLang('الخدمات', 'Services') ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="home#about">
                    <i class="fas fa-info-circle d-lg-none"></i>
                    <?= CheckLang('من نحن', 'About') ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="home#contact">
                    <i class="fas fa-envelope d-lg-none"></i>
                    <?= CheckLang('اتصل بنا', 'Contact') ?>
                </a>
            </li>
        </ul>

        <!-- Desktop Buttons -->
        <div class="d-none d-lg-flex align-items-center gap-2">
            <button onclick="change_language('<?= strtolower(getLang()) === 'ar' ? 'En' : 'Ar' ?>')" class="btn-lang">

                <?= strtolower(getLang()) === 'ar' ? 'English' : 'العربية' ?>
            </button>
            <a href="home#contact" class="btn-cta">
                <?= CheckLang('احصل على عرض', 'Get a Quote') ?>
                <i class="fas fa-arrow-left"></i>
            </a>
        </div>

        <!-- Mobile Bottom Actions -->
        <div class="d-flex d-lg-none gap-2 mt-3 pt-3 border-top">
            <button onclick="change_language('<?= strtolower(getLang()) === 'ar' ? 'En' : 'Ar' ?>')"
                class="btn-lang w-50">

                <?= strtolower(getLang()) === 'ar' ? 'English' : 'العربية' ?>
            </button>
            <a href="home#contact" class="btn-cta w-50 text-center justify-content-center">
                <?= CheckLang('احصل على عرض', 'Get a Quote') ?>
            </a>
        </div>
    </div>
</nav>