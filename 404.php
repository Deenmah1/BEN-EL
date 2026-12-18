<?php
http_response_code(404);

// Base URL so relative asset paths work at any URL depth (e.g. on the 404 page)
$projectRoot = str_replace('\\', '/', dirname(__DIR__));
$docRoot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$baseHref = rtrim(substr($projectRoot, strlen($docRoot)), '/') . '/';

print_r(dirname(__DIR__))
?>
<!DOCTYPE html>
<html lang="en">
<head>
	
	<base href="<?= htmlspecialchars(str_replace("$docRoot/", '', dir(__DIR__)->path)) ?>">
	<!-- Meta -->
	<meta charset='utf-8'>
	<meta http-equiv='X-UA-Compatible' content='IE=edge'>
	<meta name='viewport' content='width=device-width, initial-scale=1.0, maximum-scale=1'>
	<meta name='description' content=''>
	<meta name='keywords' content=''>
	<meta name='author' content='Awaiken'>
	<!-- Page Title -->
	<title>BEN-EL ETISON NIGERIA LIMITED</title>
	<!-- Favicon Icon -->
	<link rel='shortcut icon' type='image/x-icon' href='assets/images/favicon.png'>
	<!-- Google Fonts Css-->
	<link rel='preconnect' href='https://fonts.googleapis.com'>
	<link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
	<link href='https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap' rel='stylesheet'>
	<!-- Bootstrap Css -->
	<link href='assets/css/bootstrap.min.css' rel='stylesheet' media='screen'>
	<!-- SlickNav Css -->
	<link href='assets/css/slicknav.min.css' rel='stylesheet'>
	<!-- Swiper Css -->
	<link rel='stylesheet' href='assets/css/swiper-bundle.min.css'>
	<!-- Font Awesome Icon Css-->
	<link href='assets/css/all.min.css' rel='stylesheet' media='screen'>
	<!-- Animated Css -->
	<link href='assets/css/animate.css' rel='stylesheet'>
	<!-- Magnific Popup Core Css File -->
	<link rel='stylesheet' href='assets/css/magnific-popup.css'>
	<!-- Mouse Cursor Css File -->
	<link rel='stylesheet' href='assets/css/mousecursor.css'>
	<!-- Main Custom Css -->
	<link href='assets/css/custom.css' rel='stylesheet' media='screen'>
</head>

<body>
	<?php include __DIR__ . '/components/preloader.php'; ?>
	
    <!-- Error Page Start -->
    <div class="error-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="error-page-image wow fadeInUp">
                        <img src="assets/images/404-error-img.png" alt="404 - Page not found">
                    </div>
                    <div class="error-page-content">
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Oops! This page doesn't exist</h2>
                            <p class="wow fadeInUp">The page you're looking for may have been moved, renamed, or never existed.</p>
                        </div>
                        <div class="error-page-content-btn wow fadeInUp" data-wow-delay="0.2s">
                            <a href="./" class="btn-default">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Error Page End -->
    
    <!-- Jquery Library File -->
	<script src='assets/js/jquery-3.7.1.min.js'></script>
    <!-- Bootstrap js file -->
	<script src='assets/js/bootstrap.min.js'></script>
    <!-- Validator js file -->
	<script src='assets/js/validator.min.js'></script>
    <!-- SlickNav js file -->
	<script src='assets/js/jquery.slicknav.js'></script>
    <!-- Swiper js file -->
	<script src='assets/js/swiper-bundle.min.js'></script>
    <!-- Counter js file -->
	<script src='assets/js/jquery.waypoints.min.js'></script>
	<script src='assets/js/jquery.counterup.min.js'></script>
    <!-- Magnific js file -->
	<script src='assets/js/jquery.magnific-popup.min.js'></script>
    <!-- SmoothScroll -->
	<script src='assets/js/SmoothScroll.js'></script>
    <!-- Parallax js -->
	<script src='assets/js/parallaxie.js'></script>
    <!-- MagicCursor js file -->
	<script src='assets/js/gsap.min.js'></script>
	<script src='assets/js/magiccursor.js'></script>
    <!-- Text Effect js file -->
	<script src='assets/js/SplitText.min.js'></script>
	<script src='assets/js/ScrollTrigger.min.js'></script>
    <!-- YTPlayer js File -->
	<script src='assets/js/jquery.mb.YTPlayer.min.js'></script>
    <!-- Wow js file -->
	<script src='assets/js/wow.min.js'></script>
    <!-- Main Custom js file -->
	<script src='assets/js/function.js'></script>
</body>
</html>
