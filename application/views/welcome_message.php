<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description"
        content="Lunar9 partners with premium brands to launch, manage, and scale franchise outlets through operational excellence and market-driven strategy." />
    <?php
    $titles = [
        'home' => 'Lunar9 | Premium Franchise Management',
        'about' => 'About Lunar9 | Franchise Growth & Management',
        'baskin-robbins' => 'Baskin Robbins Franchise India | Lunar9',
        'gallery' => 'Lunar9 Gallery | Franchise Projects & Success',
        'contact' => 'Contact Lunar9 | Franchise Enquiry & Support',
        'privacy-policy' => 'Privacy Policy | Lunar9 Franchise Management'
    ];

    $title = isset($titles[$viewpage]) ? $titles[$viewpage] : 'Lunar9 | Franchise Management';
    ?>

    <title><?= $title; ?></title>

    <meta name="keywords"
        content="Lunar9, Franchise Management, Business Solutions, Retail Excellence, Operational Excellence, Market-Driven Strategy, Franchise Development, Business Growth, Retail Management, Franchise Operations, Business Strategy" />
    <link rel="canonical" href="<?= base_url(); ?>" />
    <meta name="robots" content="index, follow" />
    <meta name="author" content="Lunar9" />
    <meta name="publisher" content="Lunar9" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?= base_url(); ?>" />
    <meta property="og:title" content="<?= $title; ?>" />
    <meta property="og:description"
        content="Lunar9 partners with premium brands to launch, manage, and scale franchise outlets through operational excellence and market-driven strategy." />
    <meta property="og:image" content="<?= base_url('assets/images/logos/logo.png'); ?>" />
    <meta property="twitter:card" content="summary_large_image" />
    <meta property="twitter:url" content="<?= base_url(); ?>" />
    <meta property="twitter:title" content="<?= $title; ?>" />
    <meta property="twitter:description"
        content="Lunar9 partners with premium brands to launch, manage, and scale franchise outlets through operational excellence and market-driven strategy." />
    <meta property="twitter:image" content="<?= base_url('assets/images/logos/logo.png'); ?>" />


    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('assets/images/logos/favicon.ico'); ?>" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/font-awesome-pro.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/animate.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/solvior-icons.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/swiper.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/odometer-theme-default.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/nice-select.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/venobox.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/meanmenu.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/main.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/about-section.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/baskin.css" />
</head>

<div id="cookie-banner" class="cookie-banner">
    <div class="cookie-banner-content">
        <p>
            We use cookies to improve your browsing experience and analyze site traffic.
            By clicking Accept, you consent to our use of cookies.
        </p>
        <div class="cookie-actions">
            <button id="accept-cookies" class="cookie-btn accept-btn">Accept</button>
            <button id="reject-cookies" class="cookie-btn reject-btn">Reject</button>
        </div>
    </div>
</div>

<body>
    <div class="body-overlay"></div>
    <div class="hamburger-area" data-lenis-prevent>
        <div class="hamburger_bg"></div>
        <div class="hamburger_wrapper">
            <div class="hamburger_top d-flex align-items-center justify-content-between">
                <div class="hamburger_logo">
                    <a href="<?= base_url(); ?>" title="Lunar9" class="mobile_logo">
                        <img src="<?= base_url('assets/images/logos/logo-light.png'); ?>" alt="Lunar9 Logo"
                            title="Lunar9 Logo" />
                    </a>
                </div>
                <div class="hamburger_close">
                    <button class="hamburger_close_btn hamburgerCloseBtn"><i class="fa-thin fa-times"></i></button>
                </div>
            </div>
            <div class="hamburger_menu">
                <div class="mobile_menu"></div>
            </div>
            <div class="hamburger-infos">
                <h4 class="hamburger-title">Contact info</h4>
                <div class="contact-info">
                    <div class="contact_item">
                        <span class="subtitle">Email</span>
                        <div class="text"><a class="link" href="mailto:support@lunarnine.com"
                                title="Email Us">support@lunarnine.com</a>
                        </div>
                        <div class="text"><a class="link" href="mailto:projects@lunarnine.com"
                                title="Email Us">projects@lunarnine.com</a>
                        </div>
                        <div class="text"><a class="link" href="mailto:lunar9.bspl@gmail.com"
                                title="Email Us">lunar9.bspl@gmail.com</a>
                        </div>

                    </div>
                    <div class="contact_item">
                        <span class="subtitle">Phone</span>
                        <div class="text">
                            <a class="link" href="tel:+91 73588 16999" title="Call Us">+91 73588 16999</a>
                        </div>
                        <div class="text">
                            <a class="link" href="tel:+91 72000 66999" title="Call Us">+91 72000 66999</a>
                        </div>
                        <div class="text">
                            <a class="link" href="tel:+91 97909 16999" title="Call Us">+91 97909 16999</a>
                        </div>
                        <div class="text">
                            <a class="link" href="tel:+91 73585 26999" title="Call Us">+91 73585 26999</a>
                        </div>


                    </div>
                    <div class="contact_item">
                        <span class="subtitle">Location</span>
                        <div class="text" style="line-height: 1.5;">Building No:2/153,
                            1st floor, ECR Main Road Paniyur, Chennai
                            Pincode– 600119</div>
                    </div>
                </div>
            </div>
            <div class=" hamburger-socials">
                <h4 class="hamburger-title">Follow us</h4>
                <ul>
                    <li>
                        <a href="https://www.instagram.com/lunar__nine/" title="Follow us on Instagram"
                            target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    </li>
                    <li>
                        <a href="https://www.linkedin.com/in/lunar9/" title="Follow us on LinkedIn" target="_blank"><i
                                class="fa-brands fa-linkedin-in"></i></a>
                    </li>
                    <li>
                        <a href="https://www.facebook.com/profile.php?id=61575453156392" title="Follow us on Facebook" target="_blank"><i
                                class="fa-brands fa-facebook-f"></i></a>
                    </li>
                    <li>
                        <a href="https://www.youtube.com/channel/UC5Ur6_bSrmSDcqRbwSWOdcA" title="Follow us on YouTube" target="_blank"><i
                                class="fa-brands fa-youtube"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <header class="tj-header-area header-2 header-7 header-10 header-absolute">
        <div class="header-topbar header-10-topbar">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="header-topbar_wrap">
                            <div class="topbar_note">
                                <i class="tji-check"></i>
                                Trusted partner in business excellence
                                <a href="<?= base_url('contact'); ?>" title="Call us now"><span>Call us now</span><i
                                        class="tji-angle-right"></i></a>
                            </div>
                            <div class="topbar_infos">
                                <div class="info_item">
                                    <span><i class="tji-email"></i></span>
                                    <a href="mailto:support@lunarnine.com" title="Email Us">support@lunarnine.com</a>
                                </div>
                                <div class="info_item">
                                    <span><i class="tji-phone"></i></span>
                                    <a href="tel:+91 73588 16999" title="Call us">+91 73588 16999</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="header-wrapper">
                            <div class="site-logo">
                                <a class="logo" href="<?= base_url(); ?>" title="Lunar9">
                                    <img src="<?= base_url('assets/images/logos/logo.png'); ?>" alt="Lunar9 Logo"
                                        title="Lunar9 Logo" class="p-2">
                                </a>
                            </div>
                            <div class="mainmenu d-md-block d-none">
                                <?php
                                $current_page = $this->uri->segment(1);
                                ?>
                                <ul>
                                    <li class="<?= ($current_page == '') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="<?= base_url(); ?>" title="Home">Home</a>
                                    </li>
                                    <li class="<?= ($current_page == 'about') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="<?= base_url(); ?>about" title="About Us">About</a>
                                    </li>
                                    <li
                                        class="has-dropdown <?= ($current_page == 'baskin-robbins') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="javascript:void(0)" title="Our Business">Our Business</a>
                                        <ul class="sub-menu">
                                            <li class="<?= ($current_page == 'baskin-robbins') ? 'active' : ''; ?>">
                                                <a href="<?= base_url(); ?>baskin-robbins" title="Baskin Robbins">Baskin
                                                    Robbins</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="<?= ($current_page == 'gallery') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="<?= base_url(); ?>gallery" title="Gallery">Gallery</a>
                                    </li>
                                    <li class="<?= ($current_page == 'contact') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="<?= base_url(); ?>contact" title="Contact Us">Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="header_right_info d-none d-lg-inline-flex">
                                <a href="<?= base_url(); ?>contact" class="tj-primary-btn header_btn d-none d-xl-flex"
                                    title="Contact Us">
                                    <div class="btn_inner">
                                        <div class="btn_icon">
                                            <span>
                                                <i class="tji-arrow-right"></i>
                                                <i class="tji-arrow-right"></i>
                                            </span>
                                        </div>
                                        <div class="btn_text">
                                            <span>Contact us</span>
                                        </div>
                                    </div>
                                </a>
                                <button class="menu_btn">
                                    <span class="line">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </span>
                                </button>
                            </div>
                            <button class="menu_btn d-lg-none hamburgerBtn" aria-label="Open navigation menu">
                                <span class="line">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <header class="tj-header-area header-2 header-7 header-10 header-duplicate header-sticky">
        <div class="header-bottom">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="header-wrapper">
                            <div class="site-logo">
                                <a class="logo" href="<?= base_url(); ?>" title="Lunar9">
                                    <img src="<?= base_url(); ?>assets/images/logos/logo.png" alt="Lunar9 Logo"
                                        title="Lunar9 Logo" class="p-2">
                                </a>
                            </div>
                            <div class=" mainmenu d-md-block d-none" id="main-menu">
                                <?php
                                $current_page = $this->uri->segment(1);
                                ?>
                                <ul>
                                    <li class="<?= ($current_page == '') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="<?= base_url(); ?>" title="Home">Home</a>
                                    </li>
                                    <li class="<?= ($current_page == 'about') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="<?= base_url(); ?>about" title="About Us">About</a>
                                    </li>
                                    <li
                                        class="has-dropdown <?= ($current_page == 'baskin-robbins') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="javascript:void(0)" title="Our Business">Our Business</a>
                                        <ul class="sub-menu">
                                            <li class="<?= ($current_page == 'baskin-robbins') ? 'active' : ''; ?>">
                                                <a href="<?= base_url(); ?>baskin-robbins" title="Baskin Robbins">Baskin
                                                    Robbins</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="<?= ($current_page == 'gallery') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="<?= base_url(); ?>gallery" title="Gallery">Gallery</a>
                                    </li>
                                    <li class="<?= ($current_page == 'contact') ? 'current-menu-ancestor' : ''; ?>">
                                        <a href="<?= base_url(); ?>contact" title="Contact Us">Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="header_right_info d-none d-lg-inline-flex">
                                <a href="<?= base_url(); ?>contact" class="tj-primary-btn header_btn d-none d-xl-flex"
                                    title="Contact Us">
                                    <div class="btn_inner">
                                        <div class="btn_icon">
                                            <span>
                                                <i class="tji-arrow-right"></i>
                                                <i class="tji-arrow-right"></i>
                                            </span>
                                        </div>
                                        <div class="btn_text">
                                            <span>Contact us</span>
                                        </div>
                                    </div>
                                </a>
                                <button class="menu_btn">
                                    <span class="line">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </span>
                                </button>
                            </div>
                            <button class="menu_btn d-lg-none hamburgerBtn" aria-label="Open navigation menu">
                                <span class="line">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main id="primary" class="site-main">
        <?php $this->load->view($viewpage); ?>
    </main>

    <footer class="tj-footer-area h6-footer"
        style="background: linear-gradient(135deg, #3FA8F4 0%, #006FB8 35%, #003E92 100%) !important;">
        <div class="h6-footer-top fix pt-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-lg-3 col-md-6 mb-4 p-3">
                        <div class="footer-widget">
                            <div class="footer-logo mb-3">
                                <a href="<?= base_url(); ?>" title="Lunar9">
                                    <img src="<?= base_url(); ?>assets/images/logos/logo-light.png" alt="Lunar9 Logo"
                                        title="lunar9 logo">
                                </a>
                            </div>
                            <!-- <p class="text-white mb-0">
                                Lunar-9 is committed to delivering innovative business solutions and
                                retail excellence.
                            </p> -->
                            <h5 class="footer-title text-white">Address</h5>
                            <p class="text-white mb-0">
                                <i class="fa-solid fa-location-dot me-2"></i> Building No:2/153,<br>
                                1st floor, ECR Main Road Paniyur,<br>
                                Chennai – 600119
                            </p><br>
                            <h5 class="footer-title text-white">Connect With Us</h5>
                            <div class="footer-social m-0">
                                <a href="https://www.instagram.com/lunar__nine/" target="_blank"
                                    title="Follow us on Instagram">
                                    <i class="fa-brands fa-instagram fa-xl text-white"></i>
                                </a>
                                <a href="https://www.linkedin.com/in/lunar9/" target="_blank" title="Connect on LinkedIn" class="linkedin">
                                    <i class="fa-brands fa-linkedin fa-xl text-white"></i>
                                </a>
                                <a href="https://www.facebook.com/people/Lunar-Nine/61575453156392/" target="_blank" title="Follow us on Facebook" class="facebook">
                                    <i class="fa-brands fa-facebook fa-xl text-white"></i>
                                </a>
                                <a href="https://www.youtube.com/channel/UC5Ur6_bSrmSDcqRbwSWOdcA" target="_blank" title="Subscribe on YouTube" class="youtube">
                                    <i class="fa-brands fa-youtube fa-xl text-white"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-3 col-md-6 mb-4 p-3">
                        <div class="footer-widget">
                            <h5 class="footer-title text-white">Important Links</h5>
                            <ul class="footer-menu list-unstyled text-white">
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="<?= base_url(); ?>about" title="About Us">About</a></li>
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="<?= base_url(); ?>gallery" title="Gallery">Gallery</a></li>
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="<?= base_url(); ?>contact" title="Contact Us">Contact</a></li>
                                <li class="mb-2">
                                    <i class="fa-solid fa-angles-right me-2"></i>
                                    <a href="<?= base_url(); ?>privacy-policy" title="Privacy Policy">Privacy Policy</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-lg-3 col-md-6 mb-4 p-3">
                        <div class="footer-widget">
                            <h5 class="footer-title text-white">Our Business</h5>
                            <ul class="footer-menu list-unstyled text-white">
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="<?= base_url(); ?>baskin-robbins" title="Baskin Robbins">BASKIN
                                        ROBBINS</a></li>
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="javascript:void(0);" title="PREMIER MALL (Gaming Area)">PREMIER MALL
                                        (Gaming Area)</a></li>
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="javascript:void(0);" title="BSR MALL (Gaming Area)">BSR MALL (Gaming
                                        Area)</a></li>
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="javascript:void(0);" title="POTATO WALA">POTATO WALA</a></li>
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="javascript:void(0);" title="WAFFLES">WAFFLES</a></li>
                                <li class="mb-2"><i class="fa-solid fa-angles-right me-2"></i><a
                                        href="javascript:void(0);" title="MADURAI FAMOUS JIGARTHANDA">MADURAI FAMOUS
                                        JIGARTHANDA</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-lg-3 col-md-6 mb-4 p-3">
                        <div class="footer-widget">
                            <h5 class="footer-title text-white">Contact Us</h5>
                            <p class="text-white">
                                <a href="tel:+917358816999" title="Call Us"><i class="fa-solid fa-phone me-2"></i>+91
                                    7358816999</a><br>
                                <a href="tel:+917200066999" title="Call Us"><i class="fa-solid fa-phone me-2"></i>+91
                                    7200066999</a><br>
                                <a href="tel:+919790916999" title="Call Us"><i class="fa-solid fa-phone me-2"></i>+91
                                    9790916999</a><br>
                                <a href="tel:+917358526999" title="Call Us"><i class="fa-solid fa-phone me-2"></i>+91
                                    7358526999</a><br>
                                <a href="mailto:support@lunarnine.com" title="Email Us">
                                    <i class="fa-solid fa-envelope me-2"></i> support@lunarnine.com</a><br>
                                <a href="mailto:projects@lunarnine.com" title="Email Us">
                                    <i class="fa-solid fa-envelope me-2"></i> projects@lunarnine.com</a><br>
                                <a href="mailto:lunar9.bspl@gmail.com" title="Email Us">
                                    <i class="fa-solid fa-envelope me-2"></i>lunar9.bspl@gmail.com</a>
                            </p>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="footer-copyright-area py-2">
            <div class="container text-center">
                <p class="mb-0 text-white">
                    © 2026 Lunar9. All rights reserved.
                </p>
                <p class="mb-0 text-white">
                    Designed and developed by <a href="https://www.godparticles.in" title="God Particles"
                        target="_blank" class="text-white">God Particles</a>
                </p>
            </div>
        </div>
        <a class="backtop" href="#" title="Back to Top"><i class="tji-arrow-up"></i></a>
    </footer>
    <script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/bootstrap.bundle.min.js">
    </script>
    <script src="<?php echo base_url(); ?>assets/js/appear.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/gsap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/gsap-scroll-to-plugin.min.js">
    </script>
    <script src="<?php echo base_url(); ?>assets/js/gsap-scroll-trigger.min.js">
    </script>
    <script src="<?php echo base_url(); ?>assets/js/gsap-split-text.min.js">
    </script>
    <script src="<?php echo base_url(); ?>assets/js/smooth-scroll.min.js">
    </script>
    <script src="<?php echo base_url(); ?>assets/js/wow.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/odometer.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/jquery-knob.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/swiper.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/nice-select.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/venobox.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/meanmenu.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/chart.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/main.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/venobox.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const cookieBanner = document.getElementById("cookie-banner");
        const acceptBtn = document.getElementById("accept-cookies");
        const rejectBtn = document.getElementById("reject-cookies");

        if (!localStorage.getItem("cookie_consent")) {
            cookieBanner.style.display = "block";
        }

        acceptBtn.addEventListener("click", function() {
            localStorage.setItem("cookie_consent", "accepted");
            cookieBanner.style.display = "none";
        });

        rejectBtn.addEventListener("click", function() {
            localStorage.setItem("cookie_consent", "rejected");
            cookieBanner.style.display = "none";
        });
    });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var track = document.getElementById('brandTrack');
        if (track && !track.dataset.duplicated) {
            track.innerHTML += track.innerHTML;
            track.dataset.duplicated = 'true';
        }
    });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const filterButtons = document.querySelectorAll(".filter-btn");
        const galleryItems = document.querySelectorAll(".gallery-item");

        filterButtons.forEach(button => {
            button.addEventListener("click", function() {
                const filter = this.getAttribute("data-filter");

                filterButtons.forEach(btn => btn.classList.remove("active"));
                this.classList.add("active");

                galleryItems.forEach(item => {
                    const category = item.getAttribute("data-category");

                    if (filter === "all" || category === filter) {
                        item.classList.remove("hide");
                    } else {
                        item.classList.add("hide");
                    }
                });
            });
        });

        if (typeof VenoBox !== "undefined") {
            new VenoBox({
                selector: ".venobox",
                numeration: true,
                infinigall: true,
                spinner: "wave"
            });
        } else {
            console.error("VenoBox is not loaded");
        }
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        new Swiper(".recent-memories-slider", {
            slidesPerView: 3,
            spaceBetween: 24,
            loop: true,
            navigation: {
                nextEl: ".recent-memories-next",
                prevEl: ".recent-memories-prev",
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                576: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 3
                }
            }
        });
    });
    </script>
</body>

</html>