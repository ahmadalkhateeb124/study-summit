<?php
// 404.php
?>

<section class="ms-404">
    <div class="ms-hero-rule ms-hero-rule-top"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">

                <div class="ms-404-num" aria-hidden="true">
                    <span>4</span><span>0</span><span>4</span>
                </div>

                <span class="ms-eyebrow ms-404-eyebrow">
                    <?= CheckLang('فهرس المخطوطة', 'The Manuscript Index') ?>
                </span>

                <h1 class="ms-title ms-404-title">
                    <?= CheckLang('هذه الصفحة', 'This page') ?>
                    <span class="ms-title-accent"><?= CheckLang('غير موجودة في الفهرس', "isn't in the index") ?></span>
                </h1>

                <p class="ms-lede ms-404-lede">
                    <?= CheckLang('قد يكون الرابط قديماً، أو الصفحة انتقلت إلى فصل آخر. تحقق من العنوان أو عُد إلى الصفحة الرئيسية لتستكمل القراءة من هناك.', 'The link may be outdated, or the page has moved to another chapter. Check the address, or return to the homepage to keep reading from there.') ?>
                </p>

            

                <div class="d-flex flex-wrap justify-content-center gap-3 ms-404-actions">
                    <a href="home" class="ms-btn ms-btn-fill">
                        <?= CheckLang('العودة إلى الرئيسية', 'Back to the Homepage') ?>
                        <i class="fas fa-arrow-left ms-rtl-flip"></i>
                    </a>
                    <a href="home#contact" class="ms-btn ms-btn-line">
                        <?= CheckLang('تواصل معنا', 'Contact Us') ?>
                    </a>
                </div>

                <div class="ms-404-links">
                    <a href="home#services"><?= CheckLang('الخدمات', 'Services') ?></a>
                    <span class="ms-404-links-sep">/</span>
                    <a href="home#about"><?= CheckLang('من نحن', 'About') ?></a>
                    <span class="ms-404-links-sep">/</span>
                    <a href="home#contact"><?= CheckLang('اتصل بنا', 'Contact') ?></a>
                </div>

            </div>
        </div>
    </div>
    <div class="ms-hero-rule ms-hero-rule-bottom"></div>
</section>