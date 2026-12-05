<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best IT Training &amp; Software Development Center in Qatar | Doha - DigiCoders</title>
    <meta name="description"
        content="DigiCoders Qatar brings industry-focused IT training, software development, corporate upskilling, and live project mentorship to Doha, Qatar &amp; the GCC region.">

    <meta property="og:title" content="Best IT Training &amp; Software Development Center in Qatar | Doha - DigiCoders" />
    <meta property="og:description"
        content="DigiCoders Qatar brings industry-focused IT training, software development, corporate upskilling, and live project mentorship to Doha, Qatar &amp; the GCC region." />

    <?php include('include/headerlinks.php') ?>
    <link rel="stylesheet" href="<?= base_url('public/assets/home-premium.css') ?>">

    <style>
        :root {
            --primary-blue: #006DAB;
            --accent-orange: #E76028;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-dark);
            background-color: #fff;
        }

        /* --- Pure Visual Hero (No Images) --- */
        .branch-hero {
            padding: 85px 0 95px;
            background:
                radial-gradient(circle at 85% 20%, rgba(0, 109, 171, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(231, 96, 40, 0.10) 0%, transparent 40%),
                linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            position: relative;
            overflow: hidden;
        }

        .branch-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(0, 109, 171, 0.08) 1px, transparent 1px);
            background-size: 26px 26px;
            pointer-events: none;
        }

        .hero-badge {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(0, 109, 171, 0.1);
            color: var(--primary-blue);
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-title {
            font-size: 2.8rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
            color: var(--text-dark);
        }

        .hero-desc {
            font-size: 1.1rem;
            color: var(--text-muted);
            max-width: 640px;
            line-height: 1.6;
            margin: 0 auto 30px;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* --- Key Highlights --- */
        .highlight-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-top: -40px;
            position: relative;
            z-index: 10;
        }

        .highlight-card {
            background: #fff;
            padding: 30px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .highlight-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-blue);
        }

        .highlight-card i {
            font-size: 2rem;
            color: var(--accent-orange);
            margin-bottom: 20px;
            display: block;
        }

        .highlight-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .highlight-card p {
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin: 0;
        }

        /* --- Pure Visual Profile Card (No Images) --- */
        .profile-section {
            padding: 80px 0;
        }

        .visual-showcase-card {
            background: linear-gradient(145deg, #004e7c 0%, #006DAB 60%, #0a82c4 100%);
            color: #fff;
            padding: 40px 32px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 109, 171, 0.18);
            border-bottom: 5px solid var(--accent-orange);
        }

        .visual-showcase-card::after {
            content: '';
            position: absolute;
            right: -45px;
            bottom: -45px;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }

        .visual-icon-pill {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            color: #fff;
            margin-bottom: 22px;
        }

        .visual-showcase-card h3 {
            color: #fff;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .visual-showcase-card p {
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .visual-tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .visual-tag {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #fff;
            padding: 5px 12px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .profile-content {
            padding-left: 40px;
        }

        .section-header {
            margin-bottom: 30px;
        }

        .section-header span {
            color: var(--accent-orange);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 8px;
        }

        .section-header h2 {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        /* --- Pure Visual Programs Grid (No Images) --- */
        .infra-section {
            padding: 80px 0;
            background: var(--bg-light);
        }

        .infra-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .program-visual-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            padding: 28px 24px;
            transition: all 0.3s ease;
            border-top: 3px solid transparent;
        }

        .program-visual-card:hover {
            transform: translateY(-4px);
            border-top-color: var(--accent-orange);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.06);
        }

        .program-visual-card i {
            font-size: 1.6rem;
            color: var(--primary-blue);
            margin-bottom: 14px;
            display: block;
        }

        .program-visual-card h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .program-visual-card p {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.55;
            margin: 0;
        }

        .btn-primary-orange {
            background: var(--accent-orange);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary-orange:hover {
            background: #d35400;
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 96, 40, 0.3);
        }

        .btn-primary-blue {
            background: var(--primary-blue);
            color: #fff !important;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary-blue:hover {
            background: #005a8e;
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 109, 171, 0.3);
        }

        @media (max-width: 991px) {
            .hero-title {
                font-size: 2rem;
            }

            .profile-content {
                padding-left: 0;
                margin-top: 40px;
            }

            .infra-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 575px) {
            .infra-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include('include/header.php') ?>

    <!-- Pure Visual Qatar Hero -->
    <section class="branch-hero text-center">
        <div class="container position-relative">
            <div class="hero-badge">International Operations &bull; Qatar</div>
            <h1 class="hero-title">DigiCoders Qatar</h1>
            <p class="hero-desc">Expanding DigiCoders Technologies' industry-standard IT training, live software
                development, and corporate upskilling programs to students and tech professionals in Qatar &amp; the GCC
                region.</p>
            <div class="hero-actions">
                <a href="<?= base_url('home/registration') ?>"
                    class="btn btn-primary-orange btn-lg rounded-0 px-4 py-3">Enquire Now</a>
                <a href="#programs" class="btn btn-primary-blue btn-lg rounded-0 px-4 py-3">Explore Programs</a>
            </div>
        </div>
    </section>

    <!-- Key Highlights -->
    <div class="container">
        <div class="highlight-grid">
            <div class="highlight-card">
                <i class="fa-solid fa-globe"></i>
                <h3>Global Tech Standards</h3>
                <p>International curriculum designed around enterprise software engineering, AI, Cloud, and GCC market
                    demands.</p>
            </div>
            <div class="highlight-card">
                <i class="fa-solid fa-laptop-code"></i>
                <h3>Live Project Mentorship</h3>
                <p>Hands-on practical training in Full-Stack Web, Mobile Apps, Python, and Java guided by senior
                    architects.</p>
            </div>
            <div class="highlight-card">
                <i class="fa-solid fa-briefcase"></i>
                <h3>Career &amp; Corporate Hub</h3>
                <p>Dedicated upskilling, global certifications, and placement readiness for graduates and working
                    professionals.</p>
            </div>
        </div>
    </div>

    <!-- Branch Profile (Pure Visual Showcase) -->
    <section class="profile-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="visual-showcase-card">
                        <div class="visual-icon-pill">
                            <i class="fa-solid fa-earth-asia"></i>
                        </div>
                        <h3>GCC Tech &amp; Training Hub</h3>
                        <p>Delivering practical software engineering, enterprise bootcamps, and career-oriented IT
                            certifications tailored for Qatar's growing digital economy.</p>
                        <div class="visual-tag-list">
                            <span class="visual-tag">Full-Stack Web</span>
                            <span class="visual-tag">AI &amp; Data Science</span>
                            <span class="visual-tag">Mobile Apps</span>
                            <span class="visual-tag">Cloud &amp; DevOps</span>
                            <span class="visual-tag">ISO 9001:2015</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="profile-content">
                        <div class="section-header">
                            <span>Global Expansion</span>
                            <h2>DigiCoders Qatar – Empowering Next-Gen Tech Talent</h2>
                        </div>
                        <p>DigiCoders Technologies is extending its proven, practical IT education and enterprise
                            software training ecosystem to Qatar. Designed for university students, fresh graduates, and
                            working professionals, our programs focus on real-world coding and live project delivery.</p>
                        <p>Backed by ISO 9001:2015 certified training standards and a strong network of 350+ hiring
                            partners, DigiCoders Qatar delivers high-impact technical workshops, corporate bootcamps,
                            and career-oriented certifications.</p>
                        <div class="row mt-4">
                            <div class="col-sm-4 col-6 mb-2">
                                <h4 class="fw-bold mb-1" style="color: var(--primary-blue);">Qatar / GCC</h4>
                                <p class="small text-muted">International Presence</p>
                            </div>
                            <div class="col-sm-4 col-6 mb-2">
                                <h4 class="fw-bold mb-1" style="color: var(--primary-blue);">Global Mentors</h4>
                                <p class="small text-muted">Industry Architects</p>
                            </div>
                            <div class="col-sm-4 col-12">
                                <h4 class="fw-bold mb-1" style="color: var(--primary-blue);">ISO 9001:2015</h4>
                                <p class="small text-muted">Certified Quality</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pure Visual Programs & Capabilities Grid -->
    <section class="infra-section" id="programs">
        <div class="container">
            <div class="section-header text-center">
                <span>Training Ecosystem</span>
                <h2>Core Programs &amp; Capabilities</h2>
            </div>
            <div class="infra-grid">
                <div class="program-visual-card">
                    <i class="fa-solid fa-code"></i>
                    <h4>Full-Stack Development</h4>
                    <p>MERN, Python Django, Java Spring Boot &amp; PHP enterprise web application engineering.</p>
                </div>
                <div class="program-visual-card">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                    <h4>Mobile App Engineering</h4>
                    <p>Cross-platform Flutter &amp; native Android app development with live API integration.</p>
                </div>
                <div class="program-visual-card">
                    <i class="fa-solid fa-brain"></i>
                    <h4>AI &amp; Data Analytics</h4>
                    <p>Applied Python, Machine Learning workflows, data visualization, and automation tools.</p>
                </div>
                <div class="program-visual-card">
                    <i class="fa-solid fa-cloud"></i>
                    <h4>Cloud &amp; Deployment</h4>
                    <p>Modern DevOps pipelines, Linux server management, Git workflows, and cloud hosting.</p>
                </div>
                <div class="program-visual-card">
                    <i class="fa-solid fa-chalkboard-user"></i>
                    <h4>Corporate Upskilling</h4>
                    <p>Customized technical bootcamps and hands-on workshops for teams and organizations.</p>
                </div>
                <div class="program-visual-card">
                    <i class="fa-solid fa-award"></i>
                    <h4>Certification &amp; Career</h4>
                    <p>Globally recognized project portfolio building, mock interviews, and career mentoring.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include('include/footer.php') ?>
    <?php include('include/jslinks.php') ?>
</body>

</html>
