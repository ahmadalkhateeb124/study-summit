<?php
// تنظيف وصف "نبذة عن الموقع"
$rawDescription = "About - description content goes here";
$metaDescription = "About - description content goes here";
$escapedDescription = "About - description content goes here";

// العنوان النهائي
$pageTitle = "study-summit";
$siteLogo = $base_url . 'uploads/' . ($web_info[0]['Logo'] ?? 'logo.png');
$siteURL = $base_url;
?>

<!DOCTYPE html>
<html lang="<?=($lang == 'Ar') ? 'ar' : 'en'?>" dir="<?=($lang == 'Ar')?'rtl':'ltr'?>">

<head>
<title><?= $pageTitle ?></title>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<?php if (!empty($web_info) && isset($web_info[0])): ?>
    <!-- Meta Tags for SEO -->
    <meta name="description" content="<?= $escapedDescription ?>">
    <meta name="keywords" content="سينوفو, استيراد ادوية, توزيع ادوية, ادوية اردنية, مستحضرات طبية, ادوية جودة عالية, شركة ادوية الاردن, استيراد مستحضرات طبية, توزيع منتجات صحية, ادوية معتمدة دوليا, GMP, ISO, FDA, WHO, Scinuvo, pharmaceutical import, medicine distribution, Jordan pharmaceuticals, medical products, high quality medicines, pharmaceutical company Jordan, medical supplies import, health products distribution, internationally certified medicines">
    <meta name="author" content="Scinuvo - شركة سينوفو للأدوية">
    <meta name="robots" content="index, follow">
    <meta name="revisit-after" content="7 days">
    <meta name="language" content="<?= $lang === 'Ar' ? 'Arabic' : 'English' ?>">
    <link rel="canonical" href="<?= $siteURL ?>" />
    <!-- Open Graph Tags (for Facebook, LinkedIn, etc.) -->
    <meta property="og:title" content="<?= $pageTitle ?>" />
    <meta property="og:description" content="<?= $escapedDescription ?>" />
    <meta property="og:url" content="<?= $siteURL ?>" />
    <meta property="og:image" content="<?= $siteLogo ?>" />
    <meta property="og:logo" content="<?= $siteLogo ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="<?= htmlspecialchars($web_info[0]['Name'] ?? 'study-summit') ?>" />
    <meta property="og:locale" content="<?= $lang === 'Ar' ? 'ar_AR' : 'en_US' ?>" />
    <meta property="og:locale:alternate" content="<?= $lang === 'Ar' ? 'en_US' : 'ar_AR' ?>" />
    <meta property="business:contact_data:street_address" content="<?= htmlspecialchars($web_info[0]['Address'] ?? 'Jordan') ?>" />
    <meta property="business:contact_data:locality" content="Amman" />
    <meta property="business:contact_data:country_name" content="Jordan" />
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= $pageTitle ?>" />
    <meta name="twitter:description" content="<?= $escapedDescription ?>" />
    <meta name="twitter:image" content="<?= $siteLogo ?>" />
    <!-- Favicons -->
    <link rel="icon" href="<?= $siteLogo ?>" type="image/x-icon">
    <link rel="apple-touch-icon" href="<?= $siteLogo ?>">
<?php endif; ?>

    <!-- Bootstrap CSS -->
    <link href="<?= $base_url ?>assets/css/<?=CheckLang('bootstrap.rtl.min.css','bootstrap.min.css')?>?time=<?=time()?>" rel="stylesheet">

    <!-- Main CSS العام -->
    <link href="<?= $base_url ?>assets/css/main.css?time=<?=time()?>" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://resources.ky4n.com/assets/fontawesome/js/all.js"></script>
    <script src="<?= $base_url ?>assets/js/jquery.min.js"></script>

    <meta name="apple-mobile-web-app-title" content="study-summit">
    <meta name="application-name" content="study-summit">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="theme-color" content="#ffffff">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">

    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@500&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,500;1,400&display=swap"
        rel="stylesheet">

    <?php
    if ($lang == 'Ar') {
        echo " <style>

    h1,h2,h3,h4,h5,h6,p,li,a,button,input,textarea{
font-family: 'Tajawal', sans-serif;
}
.rtl{
direction:rtl;
}
</style>";
    } else {
        echo " <style>

    h1,h2,h3,h4,h5,h6,p,a,li,button,input,textarea{
font-family: 'Poppins', sans-serif !important;
}
.ltr{
  direction:ltr;
  }
</style>";
    }
    ?>

    <!-- CSS الخاص بالصفحة - يُحمّل في head لتجنب FOUC -->
    <?php if (isset($pageCss) && file_exists($pageCss)): ?>
    <link href="<?= $base_url . $pageCss ?>?time=<?= time() ?>" rel="stylesheet">
    <?php endif; ?>
</head>
<body class="page-<?= $page ?? 'home' ?> <?= strtolower($lang) === 'ar' ? 'rtl' : 'ltr' ?>">