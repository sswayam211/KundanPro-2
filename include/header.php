<?php
$currentPage = basename($_SERVER['PHP_SELF']);
function navActive($page)
{
    global $currentPage;
    return $currentPage === $page ? 'active' : '';
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KundanPro</title>

    <!-- <link rel="icon" type="image/png" href="images/fav.png"> -->

    <meta name="description"
        content="kundanpro is a leading IT and Digital Marketing company offering high-performance website development, custom web applications, and data-driven marketing strategies to help businesses grow in the digital era.">

    <link rel="icon" href="images/fav.jpg">


    <!-- bootstrap cdn  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">


    <!-- font awsome cdn  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- google fonts  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


    <!-- Google tag (gtag.js) for google analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4W80QPYQJF"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-4W80QPYQJF');
    </script>


    <!-- my css  -->
    <link rel="stylesheet" href="index.css">

</head>

<body class="Designed By Swayam Singh">

    <header class="p-4 py-2 shadow-lg bg-white sticky-top">
        <div class="nav-bar">
            <div class="logo-part">
                <div class="logo">
                    <a href="index.php">
                        <img src="images/kundanPro-logo-2.jpeg" alt="img">
                    </a>
                </div>
                <div class="nav-button">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </div>
            <div class="link-part">
                <ul class="">
                    <li class="hide-nav-button">
                        <i class="fa-solid fa-close"></i>
                    </li>
                    <li>
                        <a href="index.php" class="nav-links <?php echo navActive('index.php'); ?>">
                            HOME
                            <span class="nav-border"></span>
                        </a>
                    </li>
                    <li>
                        <a href="about.php" class="nav-links <?php echo navActive('about.php'); ?>">
                            ABOUT
                            <span class="nav-border"></span>
                        </a>
                    </li>
                    <li class="drop-link position-relative">
                        <a href="#" class="nav-links <?php echo navActive('services.php'); ?>">
                            SERVICES
                            <i class="fa-solid fa-chevron-down dropdown-icon"></i>
                            <span class="nav-border"></span>
                        </a>
                        <div class="drop-menu">
                            <ul>
                                <li>
                                    <a href="services.php" class="drop-nav-links nav-links">
                                        Social Media Growth
                                        <span class="nav-border"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="services.php" class="drop-nav-links nav-links">
                                        Lead Generation System
                                        <span class="nav-border"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="services.php" class="drop-nav-links nav-links">
                                        Paid Ads Management
                                        <span class="nav-border"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="services.php" class="drop-nav-links nav-links">
                                        Automation & Funnel Setup
                                        <span class="nav-border"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="contact.php" class="nav-links <?php echo navActive('contact.php'); ?>">
                            CONTACT
                            <span class="nav-border"></span>
                        </a>
                    </li>
                    <li class="ms-auto">
                        <button class="header-button">
                            <a class="" href="tel:+918181822555">
                                <i class="fa-solid fa-phone icon me-3"></i>
                                +91 81818 22555
                            </a>
                        </button>
                    </li>
                    <li class="link-logo">
                        <a href="index.php">
                            <img src="images/kundanPro-logo-2.jpeg" height="70px" alt="img">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>