<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        $safe_course = htmlspecialchars((string) ($course_name ?? 'Technical'), ENT_QUOTES, 'UTF-8');
        $display_city = !empty($city_name) ? (string) $city_name : 'Lucknow';
        $safe_city = htmlspecialchars($display_city, ENT_QUOTES, 'UTF-8');
        $safe_desc = htmlspecialchars((string) ($description ?? ($course_name . ' Training at DigiCoders Technologies Pvt. Ltd.')), ENT_QUOTES, 'UTF-8');
        $safe_kw = htmlspecialchars((string) ($keywords ?? ($course_name . ' Training, DigiCoders Technologies')), ENT_QUOTES, 'UTF-8');
    ?>
    <title><?= $safe_course ?> Training in <?= $safe_city ?> | DigiCoders Technologies</title>
    <meta name="description" content="<?= $safe_desc ?>. Learn Web Development, Software Engineering, Data Science, Cybersecurity, AI/ML and more with 100% placement assistance.">
    <meta name="keywords" content="<?= $safe_kw ?>. Learn Web Development, Software Engineering, Data Science, Cybersecurity, AI/ML and more with 100% placement assistance.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <?php include('include/headerlinks.php') ?>

    <style>
        :root {
            --dc-orange: #E76028;
            --dc-blue: #006DAB;
            --dc-green: #00964C;
            --dc-navy: #0B2545;
            --dc-slate: #475569;
            --dc-muted: #64748B;
            --dc-border: #E2E8F0;
            --dc-bg-soft: #F4F8FC;
        }

        .crs-page {
            overflow-x: hidden;
            background: #ffffff;
            color: var(--dc-navy);
        }

        .crs-sec {
            padding: 68px 0;
        }

        .crs-sec-soft {
            padding: 68px 0;
            background: linear-gradient(180deg, #F5F9FF 0%, #FFFFFF 100%);
        }

        .crs-sec-tinted {
            padding: 68px 0;
            background: radial-gradient(circle at 10% 15%, rgba(0, 109, 171, 0.06) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(231, 96, 40, 0.06) 0%, transparent 40%),
                #F8FAFC;
        }

        .crs-head {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 44px;
        }

        .crs-kicker {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            background: rgba(0, 109, 171, 0.09);
            color: var(--dc-blue);
            margin-bottom: 12px;
        }

        .crs-kicker.orange {
            background: rgba(231, 96, 40, 0.1);
            color: var(--dc-orange);
        }

        .crs-kicker.green {
            background: rgba(0, 150, 76, 0.1);
            color: var(--dc-green);
        }

        .crs-head h2 {
            font-size: clamp(1.6rem, 2.8vw, 2.25rem);
            font-weight: 600;
            color: var(--dc-navy);
            margin-bottom: 10px;
            line-height: 1.25;
        }

        .crs-head p {
            color: var(--dc-slate);
            font-size: 15.5px;
            line-height: 1.6;
            margin: 0;
        }

        /* ========== 1. HERO BANNER (CENTERED) ========== */
        .crs-hero {
            position: relative;
            min-height: 290px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 54px 16px;
            background: linear-gradient(135deg, rgba(0, 109, 171, 0.92) 0%, rgba(231, 96, 40, 0.85) 100%),
                url('<?= base_url("public/assets/images/banner/dct_banner.jpg") ?>') center/cover no-repeat;
            color: #ffffff;
        }

        .crs-hero-inner {
            max-width: 820px;
            margin: 0 auto;
        }

        .crs-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            padding: 7px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .crs-hero h1 {
            font-size: clamp(1.85rem, 3.6vw, 2.95rem);
            font-weight: 600;
            color: #ffffff !important;
            line-height: 1.18;
            letter-spacing: -0.5px;
            margin-bottom: 16px;
        }

        .crs-hero-sub {
            font-size: clamp(0.98rem, 1.4vw, 1.12rem);
            color: rgba(255, 255, 255, 0.94) !important;
            line-height: 1.65;
            margin: 0 auto 22px;
            max-width: 720px;
        }

        .crs-hero-pills {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .crs-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.24);
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: #ffffff;
        }

        .crs-hero-pill i {
            color: #4ade80;
        }

        .crs-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .crs-btn-orange {
            background: var(--dc-orange);
            color: #ffffff !important;
            padding: 13px 24px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
            box-shadow: 0 10px 22px rgba(231, 96, 40, 0.35);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .crs-btn-orange:hover {
            transform: translateY(-2px);
            background: #cf4e18;
        }

        .crs-btn-green {
            background: var(--dc-green);
            color: #ffffff !important;
            padding: 13px 22px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
            box-shadow: 0 10px 22px rgba(0, 150, 76, 0.3);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .crs-btn-green:hover {
            transform: translateY(-2px);
            background: #007d3f;
        }

        .crs-hero-card {
            background: rgba(255, 255, 255, 0.11);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 16px;
            padding: 24px;
            color: #ffffff;
        }

        .crs-stat-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .crs-stat-box {
            background: rgba(11, 37, 69, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 16px 14px;
            text-align: center;
        }

        .crs-stat-val {
            font-size: 1.55rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
        }

        .crs-stat-lbl {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 4px;
            font-weight: 600;
        }

        /* ========== 2. OUR SERVICES & 4. WHY CHOOSE CARDS ========== */
        .crs-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .crs-card {
            background: #ffffff;
            border: 1px solid var(--dc-border);
            border-radius: 16px;
            padding: 28px 24px;
            box-shadow: 0 6px 20px rgba(11, 37, 69, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .crs-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--dc-blue), var(--dc-orange));
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .crs-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 34px rgba(0, 109, 171, 0.11);
            border-color: rgba(0, 109, 171, 0.28);
        }

        .crs-card:hover::before {
            opacity: 1;
        }

        .crs-icon-box {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
            background: rgba(0, 109, 171, 0.09);
            color: var(--dc-blue);
        }

        .crs-icon-box.orange {
            background: rgba(231, 96, 40, 0.1);
            color: var(--dc-orange);
        }

        .crs-icon-box.green {
            background: rgba(0, 150, 76, 0.1);
            color: var(--dc-green);
        }

        .crs-card h3,
        .crs-card h4 {
            font-size: 18px;
            font-weight: 600;
            color: var(--dc-navy);
            margin-bottom: 8px;
        }

        .crs-card p {
            font-size: 14.2px;
            color: var(--dc-slate);
            line-height: 1.6;
            margin: 0;
        }

        /* ========== 3. LUCKNOW GALLERY ========== */
        .lko-filter-wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin-bottom: 28px;
        }

        .lko-cat-btn {
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 13.5px;
            font-weight: 600;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .lko-cat-btn:hover,
        .lko-cat-btn.active {
            background: var(--dc-blue);
            color: #ffffff;
            border-color: var(--dc-blue);
            box-shadow: 0 6px 14px rgba(0, 109, 171, 0.22);
        }

        .lko-office-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .lko-office-thumb {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid var(--dc-border);
            box-shadow: 0 6px 18px rgba(11, 37, 69, 0.05);
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            display: flex;
            flex-direction: column;
        }

        .lko-office-thumb:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(0, 109, 171, 0.14);
        }

        .lko-thumb-img-wrap {
            width: 100%;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #f1f5f9;
        }

        .lko-thumb-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .lko-office-thumb:hover .lko-thumb-img-wrap img {
            transform: scale(1.04);
        }

        .lko-thumb-caption {
            padding: 11px 14px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--dc-navy);
            border-top: 1px solid #f1f5f9;
        }

        /* ========== 5. ADMISSION PROCESS ========== */
        .crs-steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            position: relative;
        }

        .crs-step-card {
            background: #ffffff;
            border: 1px solid var(--dc-border);
            border-radius: 16px;
            padding: 28px 20px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(11, 37, 69, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            position: relative;
        }

        .crs-step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 28px rgba(0, 109, 171, 0.12);
        }

        .crs-step-num {
            width: 52px;
            height: 52px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--dc-blue), var(--dc-orange));
            color: #ffffff;
            font-size: 20px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px rgba(0, 109, 171, 0.25);
        }

        .crs-step-card h4 {
            font-size: 17px;
            font-weight: 600;
            color: var(--dc-navy);
            margin-bottom: 6px;
        }

        .crs-step-card p {
            font-size: 14px;
            color: var(--dc-slate);
            margin: 0;
        }

        /* ========== 7. TRAINING COURSES BOX ========== */
        .crs-directory-card {
            display: grid;
            grid-template-columns: 1fr;
            background: #ffffff;
            border: 1px solid var(--dc-border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(11, 37, 69, 0.08);
        }

        .crs-directory-left {
            padding: 36px 34px;
            text-align: center;
        }

        .crs-directory-left h2 {
            font-size: 1.65rem;
            font-weight: 600;
            color: var(--dc-navy);
            margin-bottom: 22px;
            text-align: center;
        }

        .crs-course-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px 18px;
            text-align: left;
        }

        .crs-course-links li {
            margin: 0;
        }

        .crs-course-links li a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 6px;
            background: transparent;
            border-bottom: 1px dashed #e2e8f0;
            color: var(--dc-navy);
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .crs-course-links li a i {
            color: var(--dc-orange);
            font-size: 11px;
            flex-shrink: 0;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .crs-course-links li a:hover {
            background: rgba(0, 109, 171, 0.06);
            color: var(--dc-blue);
            transform: translateX(3px);
        }

        .crs-course-links li a:hover i {
            color: var(--dc-blue);
            transform: translateX(2px);
        }

        .crs-directory-right {
            background: linear-gradient(155deg, var(--dc-navy) 0%, var(--dc-blue) 100%);
            color: #ffffff;
            padding: 28px 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .crs-directory-right span {
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 10px;
        }

        .crs-directory-right h3 {
            color: #ffffff;
            font-size: 1.35rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .crs-quote-btn {
            width: auto;
            min-width: 220px;
            background: #ffffff;
            color: var(--dc-blue);
            border: none;
            border-radius: 10px;
            padding: 14px 20px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.16);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .crs-quote-btn:hover {
            transform: translateY(-2px);
            background: #f8fafc;
        }

        /* ========== 8. BOTTOM CTA ========== */
        .crs-cta-box {
            background: #334155;
            border: 1px solid #475569;
            border-radius: 20px;
            padding: 52px 28px;
            text-align: center;
            color: #ffffff;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14);
        }

        .crs-cta-box h2 {
            color: #ffffff !important;
            font-size: clamp(1.55rem, 2.8vw, 2.2rem);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .crs-cta-box p {
            color: rgba(255, 255, 255, 0.92);
            max-width: 680px;
            margin: 0 auto 26px;
            font-size: 15.5px;
            line-height: 1.6;
        }

        .crs-cta-btns {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .crs-btn-white {
            background: #ffffff;
            color: var(--dc-navy) !important;
            padding: 13px 24px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
            transition: transform 0.2s ease;
        }

        .crs-btn-white:hover {
            transform: translateY(-2px);
        }

        /* ========== LIGHTBOX MODAL ========== */
        #courseLkoModal {
            z-index: 99999 !important;
        }

        .modal-backdrop {
            z-index: 99990 !important;
        }

        .lko-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            background: rgba(15, 23, 42, 0.78);
            color: #ffffff;
            font-size: 18px;
            cursor: pointer;
            z-index: 5;
        }

        .lko-nav-btn:hover {
            background: var(--dc-blue);
        }

        /* ========== RESPONSIVE BREAKPOINTS ========== */
        @media (max-width: 991.98px) {
            .crs-grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
            .lko-office-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .crs-steps-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .crs-directory-card {
                grid-template-columns: 1fr;
            }
            .crs-course-links {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 575.98px) {
            .crs-hero {
                padding: 46px 0 42px;
            }
            .crs-sec,
            .crs-sec-soft,
            .crs-sec-tinted {
                padding: 44px 0;
            }
            .crs-grid-3,
            .lko-office-grid,
            .crs-steps-grid,
            .crs-course-links {
                grid-template-columns: 1fr;
            }
            .crs-directory-left {
                padding: 26px 20px;
            }
            .crs-cta-box {
                padding: 38px 18px;
            }
        }
    </style>
</head>

<body>
    <?php include('include/header.php') ?>

    <div class="crs-page">
        <!-- ========== 1. HERO BANNER ========== -->
        <section class="crs-hero" title="digicoders-services">
            <div class="container">
                <div class="crs-hero-inner">
                    <div class="crs-hero-badge">
                        <i class="fas fa-graduation-cap"></i> Best <?= $safe_course ?> Training
                    </div>
                    <h1>Professional <?= $safe_course ?> Training in <?= $safe_city ?> for Career Growth</h1>
                    <p class="crs-hero-sub">
                        Master <?= $safe_course ?> with industry experts at DigiCoders Technologies Pvt. Ltd.
                        Get hands-on experience with live projects and 100% placement support.
                    </p>
                    <div class="crs-hero-pills">
                        <span class="crs-hero-pill"><i class="fas fa-check-circle"></i> 100% Placement Support</span>
                        <span class="crs-hero-pill"><i class="fas fa-check-circle"></i> Live Project Training</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== 2. OUR SERVICES ========== -->
        <section class="crs-sec-soft">
            <div class="container">
                <div class="crs-head">
                    <span class="crs-kicker"><i class="fas fa-layer-group"></i> Training Solutions</span>
                    <h2>Our Services</h2>
                    <p>Comprehensive IT &amp; technical training solutions tailored for students and professionals</p>
                </div>

                <div class="crs-grid-3">
                    <div class="crs-card">
                        <div class="crs-icon-box"><i class="fas fa-user-tie"></i></div>
                        <h3>Corporate Training</h3>
                        <p>Customized technical training programs designed for corporate engineering &amp; IT teams.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box orange"><i class="fas fa-graduation-cap"></i></div>
                        <h3>Campus Placement Training</h3>
                        <p>Focused aptitude, coding, and interview preparation for college students aiming for placements.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box green"><i class="fas fa-laptop-house"></i></div>
                        <h3>Online Training</h3>
                        <p>Live interactive online classes with mentor support and recordings for remote learners.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box orange"><i class="fas fa-project-diagram"></i></div>
                        <h3>Project Guidance</h3>
                        <p>One-on-one major &amp; minor project architecture and live deployment guidance for final-year students.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box"><i class="fas fa-certificate"></i></div>
                        <h3>Certification Prep</h3>
                        <p>Structured preparation for industry-recognized global technical certifications.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box green"><i class="fas fa-briefcase"></i></div>
                        <h3>Internship Programs</h3>
                        <p>Hands-on industrial &amp; software development internships working alongside active project teams.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== 3. LUCKNOW BRANCH GALLERY & WORK CULTURE ========== -->
        <section class="crs-sec">
            <div class="container">
                <div class="crs-head">
                    <span class="crs-kicker orange"><i class="fas fa-images"></i> Campus Life &amp; Labs</span>
                    <h2>Lucknow Branch Gallery &amp; Work Culture</h2>
                    <p>A glimpse of our Lucknow campus, practical labs, workshops &amp; placement moments</p>
                </div>

                <?php if (!empty($lucknow_categories)): ?>
                    <div class="lko-filter-wrap" id="courseLkoCats">
                        <button type="button" class="lko-cat-btn active" data-cat-id="all">All Photos</button>
                        <?php foreach ($lucknow_categories as $lcat): ?>
                            <button type="button" class="lko-cat-btn" data-cat-id="<?= (int) $lcat->id ?>">
                                <?= htmlspecialchars($lcat->category_name, ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="lko-office-grid" id="courseLkoGrid">
                    <?php if (!empty($lucknow_activities)): ?>
                        <?php foreach ($lucknow_activities as $lact): ?>
                            <div class="lko-office-thumb js-lko-lightbox"
                                data-cat-id="<?= (int) ($lact->category_id ?? 0) ?>"
                                data-src="<?= base_url('public/uploads/branch_activities/' . rawurlencode($lact->image_path)) ?>"
                                data-title="<?= htmlspecialchars($lact->activity_name, ENT_QUOTES, 'UTF-8') ?>">
                                <div class="lko-thumb-img-wrap">
                                    <img loading="lazy"
                                        src="<?= base_url('public/uploads/branch_activities/' . rawurlencode($lact->image_path)) ?>"
                                        alt="<?= htmlspecialchars($lact->activity_name, ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                                <div class="lko-thumb-caption">
                                    <?= htmlspecialchars($lact->activity_name, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="lko-office-thumb">
                            <div class="lko-thumb-img-wrap">
                                <img loading="lazy" src="<?= base_url('public/assets/images/campus/digicoders-class1.jpg') ?>" alt="DigiCoders Lucknow">
                            </div>
                            <div class="lko-thumb-caption">DigiCoders Lucknow Campus</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- ========== 4. WHY CHOOSE US ========== -->
        <section class="crs-sec-tinted">
            <div class="container">
                <div class="crs-head">
                    <span class="crs-kicker green"><i class="fas fa-award"></i> Our Edge</span>
                    <h2>Why Choose DigiCoders Technologies Pvt. Ltd.?</h2>
                    <p>Our practical, company-environment approach makes us the preferred choice for technical education</p>
                </div>

                <div class="crs-grid-3">
                    <div class="crs-card">
                        <div class="crs-icon-box"><i class="fas fa-chalkboard-teacher"></i></div>
                        <h3>Industry Expert Trainers</h3>
                        <p>Learn directly from experienced engineers with 11+ years of software &amp; training expertise.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box green"><i class="fas fa-briefcase"></i></div>
                        <h3>100% Placement Assistance</h3>
                        <p>Dedicated placement cell connected with 200+ active hiring companies across India.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box orange"><i class="fas fa-laptop-code"></i></div>
                        <h3>Live Project Training</h3>
                        <p>Build real-world web, mobile, and engineering applications from scratch.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box"><i class="fas fa-certificate"></i></div>
                        <h3>Verified Certifications</h3>
                        <p>Earn ISO 9001:2015 recognized training &amp; project completion certificates.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box orange"><i class="fas fa-users"></i></div>
                        <h3>Small Batch Size</h3>
                        <p>Focused batches ensuring personalized code review and individual mentor attention.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box green"><i class="fas fa-file-invoice-dollar"></i></div>
                        <h3>Flexible Fee Plans</h3>
                        <p>Student-friendly fee structure with easy installment options available.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== 5. ADMISSION PROCESS ========== -->
        <section class="crs-sec">
            <div class="container">
                <div class="crs-head">
                    <span class="crs-kicker"><i class="fas fa-route"></i> How To Join</span>
                    <h2>Simple Admission Process</h2>
                    <p>4 Easy Steps to Start Your Technical Career in <?= $safe_city ?></p>
                </div>

                <div class="crs-steps-grid">
                    <div class="crs-step-card">
                        <div class="crs-step-num">1</div>
                        <h4>Free Counselling</h4>
                        <p>Call or visit our center for personalized course &amp; career guidance</p>
                    </div>
                    <div class="crs-step-card">
                        <div class="crs-step-num">2</div>
                        <h4>Demo Class</h4>
                        <p>Attend a free live demo session to experience our teaching style</p>
                    </div>
                    <div class="crs-step-card">
                        <div class="crs-step-num">3</div>
                        <h4>Admission</h4>
                        <p>Complete your batch registration &amp; simple enrollment formalities</p>
                    </div>
                    <div class="crs-step-card">
                        <div class="crs-step-num">4</div>
                        <h4>Start Learning</h4>
                        <p>Begin hands-on lab sessions, live projects &amp; weekly assessments</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== 6. FACILITIES ========== -->
        <section class="crs-sec-soft">
            <div class="container">
                <div class="crs-head">
                    <span class="crs-kicker orange"><i class="fas fa-building"></i> Infrastructure</span>
                    <h2>World-Class Training Facilities in <?= $safe_city ?></h2>
                    <p>Experience a modern software-company environment built for focused learning</p>
                </div>

                <div class="crs-grid-3">
                    <div class="crs-card">
                        <div class="crs-icon-box"><i class="fas fa-desktop"></i></div>
                        <h4>Modern Computer Labs</h4>
                        <p>Updated high-performance workstations and guided lab workstations for every student.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box green"><i class="fas fa-wifi"></i></div>
                        <h4>High-Speed Internet</h4>
                        <p>Seamless dedicated broadband connectivity for cloud deployments and live sessions.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box orange"><i class="fas fa-book"></i></div>
                        <h4>Digital Study Resources</h4>
                        <p>Curated notes, code repositories, assignments, and practical reference material.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box"><i class="fas fa-video"></i></div>
                        <h4>Revision Support</h4>
                        <p>Backup and doubt-clearing classes so you never fall behind on any topic.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box orange"><i class="fas fa-chalkboard"></i></div>
                        <h4>Smart Classrooms</h4>
                        <p>Projector-equipped lecture rooms with interactive live coding &amp; tool demonstrations.</p>
                    </div>
                    <div class="crs-card">
                        <div class="crs-icon-box green"><i class="fas fa-handshake"></i></div>
                        <h4>Interview Preparation</h4>
                        <p>Resume workshops, mock technical interviews, and personality development sessions.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== 7. TRAINING COURSES DIRECTORY ========== -->
        <section class="crs-sec">
            <div class="container">
                <div class="crs-directory-card">
                    <div class="crs-directory-left">
                        <h2>Explore All Training Courses</h2>
                        <ul class="crs-course-links">
                            <?php if (!empty($allservice)): ?>
                                <?php foreach ($allservice as $service): ?>
                                    <?php $clean_slug = explode('-training-', $service->url_slug)[0]; ?>
                                    <li>
                                        <a href="<?= base_url('courses/' . $clean_slug . '-training') ?>">
                                            <i class="fas fa-chevron-right"></i>
                                            <span><?= htmlspecialchars($service->service_name, ENT_QUOTES, 'UTF-8') ?> Training</span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li><a href="javascript:void(0)">No services found</a></li>
                            <?php endif; ?>
                        </ul>
                        <p class="mt-4 mb-0" style="font-size: 14.5px; color: var(--dc-slate);">
                            Need help choosing a course or batch?
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#exampleModal" style="color: var(--dc-blue); font-weight: 600; text-decoration: none;">
                                Request a Free Demo / Quote &rarr;
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== 8. BOTTOM CTA SECTION ========== -->
        <section id="contact" class="crs-sec-soft">
            <div class="container">
                <div class="crs-cta-box">
                    <h2>Ready to Launch Your Technical Career in <?= $safe_city ?>?</h2>
                    <p>
                        Take the first step towards a successful career in technology. Join 21,000+ students who
                        built their skills and careers with DigiCoders Technologies Pvt. Ltd.
                    </p>
                    <div class="crs-cta-btns">
                        <a href="tel:+919198483820" class="crs-btn-white">
                            <i class="fas fa-phone-alt"></i> Call +91 91984 83820
                        </a>
                        <a href="https://api.whatsapp.com/send?phone=919198483820&text=Hello%20DigiCoders%20Technologies%20Pvt.%20Ltd.%20<?= rawurlencode($display_city) ?>,%20I%20want%20to%20know%20more%20about%20<?= rawurlencode(($course_name ?? 'Technical') . ' Training') ?>"
                            target="_blank" class="crs-btn-green">
                            <i class="fab fa-whatsapp"></i> WhatsApp Us
                        </a>
                        <a href="<?= base_url('Home/Contact') ?>" class="crs-btn-orange">
                            <i class="fas fa-map-marker-alt"></i> Visit Center
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Lucknow Gallery Lightbox Modal -->
    <div class="modal fade" id="courseLkoModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="courseLkoTitle">Lucknow Branch</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-2 text-center bg-dark position-relative">
                    <button type="button" class="lko-nav-btn" id="lkoPrevBtn" style="left:12px;">&#10094;</button>
                    <img id="courseLkoImg" src="" alt="" style="max-width:100%; max-height:76vh; object-fit:contain;">
                    <button type="button" class="lko-nav-btn" id="lkoNextBtn" style="right:12px;">&#10095;</button>
                </div>
            </div>
        </div>
    </div>

    <?php include('include/footer.php') ?>
    <?php include('include/jslinks.php') ?>

    <script>
        (function () {
            var btns = document.querySelectorAll('#courseLkoCats .lko-cat-btn');
            var items = document.querySelectorAll('#courseLkoGrid .lko-office-thumb');

            btns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    btns.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    var target = btn.getAttribute('data-cat-id');
                    items.forEach(function (item) {
                        item.style.display = (target === 'all' || item.getAttribute('data-cat-id') === target) ? '' : 'none';
                    });
                });
            });

            var visibleCards = [];
            var currentIdx = 0;

            function getVisible() {
                var arr = [];
                items.forEach(function (item) {
                    if (item.style.display !== 'none' && item.classList.contains('js-lko-lightbox')) {
                        arr.push(item);
                    }
                });
                return arr;
            }

            function showAt(idx) {
                if (!visibleCards.length || !window.jQuery) return;
                currentIdx = (idx + visibleCards.length) % visibleCards.length;
                var el = visibleCards[currentIdx];
                jQuery('#courseLkoImg').attr('src', el.getAttribute('data-src'));
                jQuery('#courseLkoTitle').text(el.getAttribute('data-title') || 'Lucknow Branch');
            }

            document.querySelectorAll('.js-lko-lightbox').forEach(function (card) {
                card.addEventListener('click', function () {
                    if (!window.jQuery) return;
                    visibleCards = getVisible();
                    var idx = visibleCards.indexOf(card);
                    showAt(idx >= 0 ? idx : 0);
                    jQuery('#courseLkoModal').modal('show');
                });
            });

            var prev = document.getElementById('lkoPrevBtn');
            var next = document.getElementById('lkoNextBtn');
            if (prev) prev.addEventListener('click', function () { showAt(currentIdx - 1); });
            if (next) next.addEventListener('click', function () { showAt(currentIdx + 1); });

            document.addEventListener('keydown', function (e) {
                var modalEl = document.getElementById('courseLkoModal');
                if (!modalEl || !modalEl.classList.contains('show')) return;
                if (e.key === 'ArrowLeft') showAt(currentIdx - 1);
                if (e.key === 'ArrowRight') showAt(currentIdx + 1);
            });
        })();
    </script>
</body>

</html>
