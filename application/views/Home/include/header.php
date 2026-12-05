<?php /* Premium Glassmorphism Header — all inner pages */ ?>
<link rel="stylesheet" href="<?= base_url('public') ?>/assets/premium-header.css?v=20261128d" media="all">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print"
    onload="this.media='all'">
<!-- Sleek YouTube-Style Top Progress Bar & Global Preloader -->
<div id="dg-top-progress-bar"
    style="position: fixed; top: 0; left: 0; height: 3px; width: 0%; background: linear-gradient(90deg, #E76028, #006DAB, #00b4d8); z-index: 99999999; transition: width 0.2s ease, opacity 0.3s ease; pointer-events: none; opacity: 0; box-shadow: 0 0 10px rgba(0, 109, 171, 0.7);">
</div>

<!-- Premium Global Loader Overlay -->
<div id="premium-loader-overlay" class="premium-loader-overlay active">
    <div class="premium-loader-container">
        <div class="premium-loader-spinner">
            <div class="premium-loader-ring blue"></div>
            <div class="premium-loader-ring orange"></div>
            <div class="premium-loader-ring green"></div>
            <img src="<?= base_url('public/assets/images/favicon.png') ?>" alt="Loading..." width="30" height="30">
        </div>
    </div>
</div>

<style>
    /* Sleek Shimmer Placeholder & Lazy Loading */
    img[loading="lazy"] {
        background-color: #f1f5f9;
        transition: opacity 0.3s ease-in-out;
    }

    .dg-lazy-shimmer {
        background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
        background-size: 200% 100%;
        animation: dgShimmerPulse 1.5s infinite;
    }

    @keyframes dgShimmerPulse {
        0% {
            background-position: 200% 0;
        }

        100% {
            background-position: -200% 0;
        }
    }
</style>

<header class="prem-header" id="prem-site-header">

    <?php include(__DIR__ . '/hiring_marquee.php'); ?>

    <!-- ░░░ TOP BAR ░░░ -->
    <div class="prem-topbar">
        <div class="prem-inner">

            <!-- Left: Phone -->
            <div class="prem-topbar-left">
                <a href="tel:+919198483820">
                    <i class="fa-solid fa-mobile-screen-button"></i>+91 9198483820
                </a>
            </div>

            <!-- Right: Links + Buttons + Socials -->
            <div class="prem-topbar-right">

                <!-- Brochures -->
                <div class="prem-topbar-downloads">
                    <a href="<?= base_url('public') ?>/assets/images/DigiCoders_2026_Company_Profile.pdf"
                        target="_blank" download>
                        <i class="fa-solid fa-file-pdf"></i> Company Profile
                    </a>
                    <a href="<?= base_url('public') ?>/assets/images/DigiCoders_2026_Training_Brochure.pdf"
                        target="_blank" download>
                        <i class="fa-solid fa-file-pdf"></i> Training Brochure
                    </a>
                    <a href="<?= base_url('public') ?>/assets/images/DigiCoders_2026_Placement_Brochure.pdf"
                        target="_blank" download class="prem-mob-show-pill">
                        <i class="fa-solid fa-file-pdf"></i> Placement Brochure
                    </a>
                </div>

                <span class="prem-sep"></span>

                <!-- CTA Pills -->
                <a href="<?= base_url() ?>verify-certificate" class="prem-pill-verify">
                    <i class="fa-solid fa-certificate"></i> Verify Certificate
                </a>
                <a href="<?= base_url() ?>registration" class="prem-pill-register">
                    <i class="fa-solid fa-pencil"></i> Register For Training
                </a>
                <a href="https://student.thedigicoders.com/" target="_blank" class="prem-pill-login">
                    <i class="fa-solid fa-right-to-bracket"></i> Student Login
                </a>

                <span class="prem-sep"></span>

                <!-- Development Segment Link -->
                <a href="https://digicoders.in/" target="_blank" class="prem-pill-dev">
                    Development Website
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="prem-navbar" id="prem-navbar">
        <div class="prem-inner">

            <!-- Logo -->
            <div class="prem-logo">
                <a href="<?= base_url() ?>">
                    <img src="<?= base_url('public') ?>/assets/images/logo.png" alt="DigiCoders Technologies Logo"
                        title="DigiCoders Technologies" width="220" height="60">
                </a>
            </div>


            <?php $req = $_SERVER['REQUEST_URI']; ?>
            <ul class="prem-nav" id="prem-nav">
                <li
                    class="<?= ($req == '/' || strpos($req, 'Index') !== false || substr($req, -1) == '/') ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>">HOME</a>
                </li>

                <li
                    class="<?= (strpos($req, 'About') !== false || strpos($req, 'Expert') !== false || strpos($req, 'MOU') !== false || strpos($req, 'Achievement') !== false || stripos($req, 'career') !== false || stripos($req, 'hiring-partner') !== false || stripos($req, 'recruiter') !== false) ? 'active' : '' ?>">
                    <a href="javascript:void(0)">ABOUT</a>
                    <ul class="prem-dropdown">
                        <li><a href="<?= base_url() ?>about">About Us</a></li>
                        <li><a href="<?= base_url() ?>our-expert">Our Experts</a></li>
                        <li><a href="<?= base_url() ?>appreciation">Appreciation Letter</a></li>
                        <li><a href="<?= base_url() ?>mou">MOU With Colleges</a></li>
                        <li><a href="<?= base_url() ?>achievements">Certifications & Achievements</a></li>
                        <li><a href="<?= base_url() ?>our-hiring-partners">Our Hiring Partners</a></li>
                        <li><a href="<?= base_url() ?>career/apply">Careers / Apply</a></li>
                    </ul>
                </li>

                <li class="<?= (strpos($req, 'branch') !== false) ? 'active' : '' ?>">
                    <a href="javascript:void(0)">OUR BRANCHES</a>
                    <ul class="prem-dropdown">
                        <li><a href="<?= base_url() ?>lucknow-head-office">Lucknow Head Office</a></li>
                        <li><a href="<?= base_url() ?>kanpur-branch">Kanpur Branch</a></li>
                        <li><a href="<?= base_url() ?>gorakhpur-branch">Gorakhpur Branch</a></li>
                        <li><a href="<?= base_url() ?>qatar-branch">Qatar Branch</a></li>
                    </ul>
                </li>

                <li class="<?= (strpos($req, 'Training') !== false || stripos($req, 'success-stor') !== false) ? 'active' : '' ?>">
                    <a href="javascript:void(0)">TRAININGS</a>
                    <ul class="prem-dropdown">
                        <li><a href="<?= base_url() ?>summer-training">Summer Training</a></li>
                        <li><a href="<?= base_url() ?>vocational-training">Vocational Training</a></li>
                        <li><a href="<?= base_url() ?>winter-training">Winter Training</a></li>
                        <li><a href="<?= base_url() ?>industrial-training">Industrial Training</a></li>
                        <li><a href="<?= base_url() ?>apprenticeship-training">Apprenticeship Training</a></li>
                        <li><a href="<?= base_url() ?>internship-training">Internship Training</a></li>
                        <li><a href="<?= base_url() ?>project-training">Project Training</a></li>
                        <li><a href="<?= base_url() ?>syllabus-training">Syllabus Training</a></li>
                        <li><a href="<?= base_url() ?>faculty-training">Faculty Training</a></li>
                        <li><a href="<?= base_url() ?>quick-links">Quick Links</a></li>
                        <li><a href="<?= base_url() ?>reviews">Student Reviews</a></li>
                        <li><a href="<?= base_url() ?>success-story">Success Story</a></li>
                    </ul>
                </li>

                <li class="<?= (strpos($req, 'Registration') !== false) ? 'active' : '' ?>"><a
                        href="<?= base_url() ?>registration">REGISTRATION</a></li>

                <li class="<?= (strpos($req, 'Gallery') !== false) ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>gallery">GALLERY</a>
                </li>

                <li class="<?= (strpos($req, 'placement') !== false) ? 'active' : '' ?>"><a
                        href="<?= base_url() ?>placement">PLACEMENTS</a></li>
                <li class="<?= (strpos($req, 'Contact') !== false) ? 'active' : '' ?>"><a
                        href="<?= base_url() ?>contact">CONTACT US</a></li>

                <li class="<?= (strpos($req, 'Blog') !== false || strpos($req, 'blogs') !== false) ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>blogs">BLOGS</a>
                </li>

                <li>
                    <a href="javascript:void(0)">OUR SERVICES</a>
                    <ul class="prem-dropdown">
                        <li><a href="https://digicoders.in/Home/SoftwareDevelopment" target="_blank">Software
                                Development</a></li>
                        <li><a href="https://digicoders.in/Home/WebsiteDevelopment" target="_blank">Website
                                Development</a></li>
                        <li><a href="https://digicoders.in/Home/MobileApplicationDevelopment" target="_blank">Mobile App
                                Development</a></li>
                        <li><a href="https://digicoders.in/Home/DigitalMarketing" target="_blank">Digital Marketing</a>
                        </li>
                        <li><a href="https://digicoders.in/Home/GraphicsDesigning" target="_blank">Graphics
                                Designing</a></li>
                        <li><a href="https://digicoders.in/Home/DomainAndHosting" target="_blank">Domain &amp;
                                Hosting</a></li>
                        <li><a href="https://digicoders.in/Home/ERPandCRMDevelopment" target="_blank">ERP &amp; CRM
                                Development</a></li>
                        <li><a href="https://digicoders.in/Home/MaintenanceServices" target="_blank">Maintenance
                                Services</a></li>
                    </ul>
                </li>
            </ul>

            <!-- Hamburger -->
            <div class="prem-hamburger" id="prem-hamburger" onclick="premToggleMobile()" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div class="prem-mob-overlay" id="prem-mob-overlay" onclick="premToggleMobile()"></div>

        <!-- Mobile Menu Drawer (Left Side) -->
        <div class="prem-mobile-menu" id="prem-mobile-menu">
            <div class="prem-mob-header">
                <div class="prem-logo" style="margin: 0 auto;">
                    <img loading="lazy" src="<?= base_url('public') ?>/assets/images/logo.png" alt="Logo">
                </div>
            </div>
            <ul>
                <li
                    class="<?= ($req == '/' || strpos($req, 'Index') !== false || substr($req, -1) == '/') ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>">Home</a>
                </li>
                <li
                    class="prem-mob-parent <?= (strpos($req, 'About') !== false || strpos($req, 'Expert') !== false || strpos($req, 'MOU') !== false || strpos($req, 'Achievement') !== false || stripos($req, 'career') !== false) ? 'active' : '' ?>">
                    <a href="javascript:void(0)" onclick="premToggleSub(this)">About</a>
                    <ul class="prem-mob-sub">
                        <li><a href="<?= base_url() ?>about">About Us</a></li>
                        <li><a href="<?= base_url() ?>our-expert">Our Experts</a></li>
                        <li><a href="<?= base_url() ?>appreciation">Appreciation Letter</a></li>
                        <li><a href="<?= base_url() ?>mou">MOU With Colleges</a></li>
                        <li><a href="<?= base_url() ?>achievements">Certifications & Achievements</a></li>
                        <li><a href="<?= base_url() ?>our-hiring-partners">Our Hiring Partners</a></li>
                        <li><a href="<?= base_url() ?>career/apply">Careers / Apply</a></li>
                    </ul>
                </li>
                <li class="prem-mob-parent <?= (strpos($req, 'branch') !== false) ? 'active' : '' ?>">
                    <a href="javascript:void(0)" onclick="premToggleSub(this)">Our Branches</a>
                    <ul class="prem-mob-sub">
                        <li><a href="<?= base_url() ?>lucknow-head-office">Lucknow Head Office</a></li>
                        <li><a href="<?= base_url() ?>kanpur-branch">Kanpur Branch</a></li>
                        <li><a href="<?= base_url() ?>gorakhpur-branch">Gorakhpur Branch</a></li>
                        <li><a href="<?= base_url() ?>qatar-branch">Qatar Branch</a></li>
                    </ul>
                </li>
                <li class="prem-mob-parent <?= (strpos($req, 'Training') !== false) ? 'active' : '' ?>">
                    <a href="javascript:void(0)" onclick="premToggleSub(this)">Trainings</a>
                    <ul class="prem-mob-sub">
                        <li><a href="<?= base_url() ?>summer-training">Summer Training</a></li>
                        <li><a href="<?= base_url() ?>vocational-training">Vocational Training</a></li>

                        <li><a href="<?= base_url() ?>winter-training">Winter Training</a></li>
                        <li><a href="<?= base_url() ?>industrial-training">Industrial Training</a></li>
                        <li><a href="<?= base_url() ?>apprenticeship-training">Apprenticeship Training</a></li>
                        <li><a href="<?= base_url() ?>internship-training">Internship Training</a></li>
                        <li><a href="<?= base_url() ?>project-training">Project Training</a></li>
                        <li><a href="<?= base_url() ?>syllabus-training">Syllabus Training</a></li>
                        <li><a href="<?= base_url() ?>faculty-training">Faculty Training</a></li>
                        <li><a href="<?= base_url() ?>quick-links">Quick Links</a></li>
                        <li><a href="<?= base_url() ?>reviews">Student Reviews</a></li>
                        <li><a href="<?= base_url() ?>success-story">Success Story</a></li>
                    </ul>
                </li>
                <li class="<?= (strpos($req, 'VerifyCertificate') !== false) ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>verify-certificate">Verify Certificate</a>
                </li>
                <li class="<?= (strpos($req, 'Registration') !== false) ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>registration">Registration</a>
                </li>
                <li class="<?= (strpos($req, 'Gallery') !== false) ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>gallery">Gallery</a>
                </li>
                <li class="<?= (strpos($req, 'placement') !== false) ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>placement">Placements</a>
                </li>
                <li class="<?= (strpos($req, 'Contact') !== false) ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>contact">Contact Us</a>
                </li>
                <li class="<?= (strpos($req, 'Blog') !== false || strpos($req, 'blogs') !== false) ? 'active' : '' ?>">
                    <a href="<?= base_url() ?>blogs">Blogs</a>
                </li>
                <li class="prem-mob-parent">
                    <a href="javascript:void(0)" onclick="premToggleSub(this)">Our Services</a>
                    <ul class="prem-mob-sub">
                        <li><a href="https://digicoders.in/Home/SoftwareDevelopment" target="_blank">Software
                                Development</a></li>
                        <li><a href="https://digicoders.in/Home/WebsiteDevelopment" target="_blank">Website
                                Development</a></li>
                        <li><a href="https://digicoders.in/Home/MobileApplicationDevelopment" target="_blank">Mobile App
                                Development</a></li>
                        <li><a href="https://digicoders.in/Home/DigitalMarketing" target="_blank">Digital Marketing</a>
                        </li>
                        <li><a href="https://digicoders.in/Home/GraphicsDesigning" target="_blank">Graphics
                                Designing</a></li>
                        <li><a href="https://digicoders.in/Home/DomainAndHosting" target="_blank">Domain &amp;
                                Hosting</a></li>
                        <li><a href="https://digicoders.in/Home/ERPandCRMDevelopment" target="_blank">ERP &amp; CRM
                                Development</a></li>
                        <li><a href="https://digicoders.in/Home/MaintenanceServices" target="_blank">Maintenance
                                Services</a></li>
                    </ul>
                </li>
            </ul>

            <!-- Mobile Menu Actions (Brochures + Registration/Login/Dev) -->
            <div class="prem-mob-actions d-md-none">
                <a href="<?= base_url('public') ?>/assets/images/DigiCoders_2026_Training_Brochure.pdf" target="_blank"
                    download class="prem-mob-action-btn pm-bro">
                    <i class="fa-solid fa-file-pdf"></i> Training Brochure
                </a>
                <a href="<?= base_url('public') ?>/assets/images/DigiCoders_2026_Placement_Brochure.pdf" target="_blank"
                    download class="prem-mob-action-btn pm-bro">
                    <i class="fa-solid fa-file-pdf"></i> Placement Brochure
                </a>
                <a href="<?= base_url() ?>verify-certificate" class="prem-mob-action-btn pm-verify">
                    <i class="fa-solid fa-certificate"></i> Verify Certificate
                </a>
                <a href="<?= base_url() ?>registration" class="prem-mob-action-btn pm-reg">
                    <i class="fa-solid fa-pencil"></i> Register For Training
                </a>
                <a href="https://student.thedigicoders.com/" target="_blank" class="prem-mob-action-btn pm-log">
                    <i class="fa-solid fa-right-to-bracket"></i> Student Login
                </a>
                <a href="https://digicoders.in" target="_blank" class="prem-mob-action-btn pm-dev">
                    <i class="fa-solid fa-globe"></i> Development Website
                </a>
            </div>

            <!-- Mobile Social -->
            <div class="prem-mob-social">
                <a href="https://www.facebook.com/DigiCodersTech/" target="_blank" rel="noopener"
                    aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="https://twitter.com/DigiCodersTech/" target="_blank" rel="noopener" aria-label="Twitter"><i
                        class="fa-brands fa-x-twitter"></i></a>
                <a href="https://www.linkedin.com/company/digicoders" target="_blank" rel="noopener"
                    aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="https://api.whatsapp.com/send?phone=919198483820" target="_blank" rel="noopener"
                    aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="https://www.instagram.com/digicoderstech" target="_blank" rel="noopener"
                    aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </nav>

</header>

<script>
    function premToggleMobile() {
        var m = document.getElementById('prem-mobile-menu');
        var h = document.getElementById('prem-hamburger');
        var o = document.getElementById('prem-mob-overlay');
        m.classList.toggle('open');
        h.classList.toggle('open');
        o.classList.toggle('active');

        // Prevent body scroll when menu is open
        if (m.classList.contains('open')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }
    function premToggleSub(el) {
        var sub = el.nextElementSibling;
        if (sub) sub.classList.toggle('open');
        var icon = el.querySelector('.fa-chevron-down');
        if (icon) icon.style.transform = sub.classList.contains('open') ? 'rotate(180deg)' : '';
    }
    window.addEventListener('scroll', function () {
        var nb = document.getElementById('prem-navbar');
        var header = document.getElementById('prem-site-header');
        var hb = document.getElementById('dg-hiring-bar');
        var tb = document.querySelector('.prem-topbar');
        var threshold = (hb ? hb.offsetHeight : 0) + (tb ? tb.offsetHeight : 42);
        if (nb) {
            if (window.scrollY > threshold) {
                nb.classList.add('scrolled');
                if (header) header.style.paddingBottom = nb.offsetHeight + 'px';
            } else {
                nb.classList.remove('scrolled');
                if (header) header.style.paddingBottom = '0';
            }
        }
    });
</script>
<script>
    (function () {
        var overlay = document.getElementById('premium-loader-overlay');
        var topBar = document.getElementById('dg-top-progress-bar');

        function startProgress() {
            if (!topBar) return;
            topBar.style.opacity = '1';
            topBar.style.width = '25%';
            setTimeout(function () { if (topBar) topBar.style.width = '65%'; }, 150);
            setTimeout(function () { if (topBar) topBar.style.width = '85%'; }, 400);
        }

        function finishProgress() {
            if (topBar) {
                topBar.style.width = '100%';
                setTimeout(function () {
                    topBar.style.opacity = '0';
                    setTimeout(function () { if (topBar) topBar.style.width = '0%'; }, 300);
                }, 200);
            }
            if (overlay) overlay.classList.remove('active');
        }

        // Complete loader on page load
        if (document.readyState === 'interactive' || document.readyState === 'complete') {
            finishProgress();
        } else {
            document.addEventListener('DOMContentLoaded', finishProgress);
            window.addEventListener('load', finishProgress);
        }
        setTimeout(finishProgress, 1500);

        // ⚡ Instant Link Click Interceptor: Triggers loading feedback in 0ms!
        document.addEventListener('click', function (e) {
            var link = e.target.closest('a');
            if (!link) return;
            var href = link.getAttribute('href');
            if (!href) return;
            // Ignore anchors, JS actions, external tabs, phone, mail
            if (href.indexOf('#') === 0 || href.indexOf('javascript:') === 0 || href.indexOf('tel:') === 0 || href.indexOf('mailto:') === 0 || link.target === '_blank') {
                return;
            }
            // Trigger instant progress bar for internal links
            if (link.hostname === window.location.hostname || !link.hostname) {
                startProgress();
            }
        }, true);
    })();
</script>