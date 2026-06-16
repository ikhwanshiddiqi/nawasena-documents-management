<!DOCTYPE html>

<html lang="en-us">

<head>
    <meta charset="utf-8">
    <title><?= isset($pageTitle) ? $pageTitle : 'New page title' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>">
    <?= $this->renderSection('page_meta') ?>
    <link rel="icon" href="/images/blog/<?= get_settings()->blog_favicon ?>" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700,700i,900,900i&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/frontend/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="/frontend/css/animate.css">
    <link rel="stylesheet" href="/frontend/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/frontend/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="/frontend/css/magnific-popup.css">
    <!-- <link rel="stylesheet" href="/frontend/css/aos.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/aos@next/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="/frontend/css/ionicons.min.css">
    <link rel="stylesheet" href="/frontend/css/flaticon.css">
    <link rel="stylesheet" href="/frontend/css/icomoon.css">
    <link rel="stylesheet" href="/frontend/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <?= $this->renderSection('stylesheets') ?>
</head>

<body>
    <?php include('inc/header.php') ?>
    <?= $this->renderSection('content') ?>
    <?php include('inc/loader.php') ?>
    <?php include('inc/footer.php') ?>


    <script src="/frontend/js/jquery.min.js"></script>
    <script src="/frontend/js/jquery-migrate-3.0.1.min.js"></script>
    <script src="/frontend/js/popper.min.js"></script>
    <script src="/frontend/js/bootstrap.min.js"></script>
    <script src="/frontend/js/jquery.easing.1.3.js"></script>
    <script src="/frontend/js/jquery.waypoints.min.js"></script>
    <script src="/frontend/js/jquery.stellar.min.js"></script>
    <script src="/frontend/js/owl.carousel.min.js"></script>
    <script src="/frontend/js/jquery.magnific-popup.min.js"></script>
    <!-- <script src="/frontend/js/aos.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/aos@next/dist/aos.js"></script>
    <script src="/frontend/js/jquery.animateNumber.min.js"></script>
    <script src="/frontend/js/scrollax.min.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="/frontend/js/main.js"></script>

    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
    <?= $this->renderSection('scripts') ?>

</body>

</html>