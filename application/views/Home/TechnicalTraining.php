<!DOCTYPE html>
<html lang="en">

<head>
	<title>Technical Training, Industrial Training &amp; Internship | DigiCoders Technologies Pvt. Ltd.</title>
	<?php
	$meta_desc = "Join DigiCoders Technologies Pvt. Ltd. for practical Technical Training, Summer Training, Industrial Training, Internship & Apprenticeship with live projects in Lucknow, Kanpur, Gorakhpur & Online.";
	include('include/headerlinks.php');
	?>
	<meta property="og:title" content="Build Your Future in Technology with DigiCoders | Technical Training & Internship" />
	<meta property="og:description" content="<?= htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8') ?>" />
	<link rel="stylesheet" href="<?= base_url('public/assets/home-premium.css?v=' . (@filemtime(FCPATH . 'public/assets/home-premium.css') ?: '20261204b')) ?>">
	<link rel="stylesheet" href="<?= base_url('public/assets/technical-training-landing.css?v=' . (@filemtime(FCPATH . 'public/assets/technical-training-landing.css') ?: '20261204b')) ?>">
</head>

<body class="tt-landing">
	<?php include('include/header.php'); ?>

	<?php
	// Verified contact numbers & URLs
	$primary_phone_raw = '9198483820';
	$primary_phone_fmt = '+91 91984 83820';
	$kanpur_phone_fmt  = '+91 6394 296 293';
	$gkp_phone_fmt     = '+91 98010 17529';
	$whatsapp_url      = 'https://api.whatsapp.com/send?phone=919198483820&text=' . rawurlencode('Hello DigiCoders Technologies, I want to enquire about Technical Training & Upcoming Batches.');

	// Compute verified dynamic statistics from tbl_impact_stats & Placement_model::get_stats()
	$stat_students  = '21000';
	$stat_projects  = '1000';
	$stat_tech      = '40';
	if (!empty($impact_stats)) {
		foreach ($impact_stats as $st) {
			$lbl_low = strtolower((string) $st->label);
			if (strpos($lbl_low, 'student') !== false) {
				$stat_students = preg_replace('/[^0-9]/', '', (string) $st->count) ?: $stat_students;
			} elseif (strpos($lbl_low, 'project') !== false && strpos($lbl_low, 'global') !== false) {
				$stat_projects = preg_replace('/[^0-9]/', '', (string) $st->count) ?: $stat_projects;
			} elseif (strpos($lbl_low, 'tech') !== false) {
				$stat_tech = preg_replace('/[^0-9]/', '', (string) $st->count) ?: $stat_tech;
			}
		}
	}
	$hiring_partners_cnt = !empty($placement_stats['total_companies']) ? (int) $placement_stats['total_companies'] : 92;
	$company_exp_text    = !empty($placement_stats['company_experience']) ? $placement_stats['company_experience'] : '8+ Year';
	$team_exp_text       = !empty($placement_stats['team_experience']) ? $placement_stats['team_experience'] : '11+ Year';
	?>

	<!-- ==================== 1. HERO SECTION ==================== -->
	<section class="tt-hero" id="top">
		<div class="tt-container">
			<div class="tt-hero-grid">
				<div>
					<div class="tt-eyebrow orange">
						<i class="fa-solid fa-building-laptop"></i> DigiCoders Technologies Pvt. Ltd. (Software &amp; Training Company)
					</div>
					<h1 class="tt-hero-title">
						Build Your Future in Technology with <span style="color: var(--tt-orange);">DigiCoders</span>
					</h1>
					<p class="tt-hero-lead">
						Learn in-demand technologies through practical training, live projects and industry-oriented learning with DigiCoders Technologies.
					</p>

					<div class="tt-trust-strip">
						<span class="tt-trust-pill"><i class="fa-solid fa-certificate" style="color:var(--tt-blue);"></i> ISO 9001:2015 Certified</span>
						<span class="tt-trust-pill"><i class="fa-solid fa-calendar-check" style="color:var(--tt-orange);"></i> Est. 2019 (<?= htmlspecialchars($company_exp_text, ENT_QUOTES, 'UTF-8') ?>)</span>
						<span class="tt-trust-pill"><i class="fa-solid fa-user-graduate" style="color:var(--tt-green);"></i> <?= number_format((int) $stat_students) ?>+ Students Trained</span>
						<span class="tt-trust-pill"><i class="fa-solid fa-location-dot" style="color:var(--tt-blue);"></i> Lucknow • Kanpur • Gorakhpur &amp; Online</span>
					</div>

					<div class="tt-hero-ctas">
						<a href="#training-programs" class="tt-btn tt-btn-blue">
							<i class="fa-solid fa-compass"></i> Explore Training Programs
						</a>
						<button type="button" class="tt-btn tt-btn-orange js-open-enquiry-modal" data-context="Hero Enquire for Admission">
							<i class="fa-solid fa-graduation-cap"></i> Enquire for Admission
						</button>
						<a href="<?= $whatsapp_url ?>" target="_blank" rel="noopener" class="tt-btn tt-btn-green">
							<i class="fa-brands fa-whatsapp"></i> WhatsApp Now
						</a>
					</div>

					<div style="font-size:13px; color:var(--tt-muted); display:flex; flex-wrap:wrap; gap:14px; align-items:center;">
						<span><i class="fa-solid fa-check-circle" style="color:var(--tt-green);"></i> Upcoming Batches: <strong>14, 21 &amp; 28 Dec 2026</strong></span>
						<span><i class="fa-solid fa-phone" style="color:var(--tt-blue);"></i> Helpline: <a href="tel:<?= $primary_phone_raw ?>" style="color:var(--tt-navy); font-weight:700;"><?= $primary_phone_fmt ?></a></span>
					</div>
				</div>

				<div class="tt-hero-visual">
					<div class="tt-hero-photo-frame">
						<img src="<?= base_url('public/assets/images/campus/industrial-training-center-smart-classroom-digicoders-lucknow.jpeg') ?>"
							alt="DigiCoders Technologies Practical Training Lab and Software Development Team">
						<div class="tt-hero-photo-badge">
							<i class="fa-solid fa-code" style="color:#fbbf24;"></i> DigiCoders Technologies — Practical Training &amp; Development Center
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==================== 2. ABOUT THE DIGICODERS ==================== -->
	<section class="tt-section" id="about-digicoders">
		<div class="tt-container">
			<div class="tt-about-grid">
				<div class="tt-about-photos">
					<div class="tt-about-photo span2">
						<img loading="lazy" src="<?= base_url('public/assets/images/background/team-2025.jpg') ?>"
							alt="DigiCoders Technologies Pvt. Ltd. Team">
					</div>
					<div class="tt-about-photo">
						<img loading="lazy" src="<?= base_url('public/assets/images/about/digicoders-expert-trainer.jpg') ?>"
							alt="DigiCoders Expert Technical Trainers">
					</div>
					<div class="tt-about-photo">
						<img loading="lazy" src="<?= base_url('public/assets/images/campus/industrial-training-center-smart-classroom-digicoders-lucknow.jpeg') ?>"
							alt="DigiCoders Smart Classroom Session">
					</div>
				</div>

				<div>
					<div class="tt-eyebrow"><i class="fa-solid fa-building"></i> About Our Company</div>
					<h2 class="tt-heading">
						Learn Inside a Real <span class="accent-blue">Software Development</span> Company
					</h2>
					<p style="color:var(--tt-slate); line-height:1.7; font-size:15px;">
						<strong>DigiCoders Technologies Pvt. Ltd.</strong> was founded in <strong>February 2019</strong> in Lucknow by <strong>Er. Himanshu Kashyap</strong> and <strong>Er. Gopal Singh</strong> to bridge the gap between academic theory and real software engineering.
					</p>
					<p style="color:var(--tt-slate); line-height:1.7; font-size:15px;">
						Alongside building custom Web Applications, Mobile Apps, ERPs, CRMs, and E-Commerce platforms for commercial clients, our active engineering teams mentor B.Tech, BCA, MCA, and Polytechnic students inside our offices in <strong>Lucknow (Head Office), Kanpur, Gorakhpur</strong>, and via <strong>Live Online Training</strong>.
					</p>

					<div class="tt-cred-grid">
						<div class="tt-cred-box">
							<strong>CIN: U72900UP2019PTC113696</strong>
							<span>MCA Incorporated Private Limited</span>
						</div>
						<div class="tt-cred-box" style="border-left-color:var(--tt-orange);">
							<strong>ISO 9001:2015 &amp; MSME</strong>
							<span>Quality Certified • GSTIN: 09AAHCD1032D1Z6</span>
						</div>
						<div class="tt-cred-box" style="border-left-color:var(--tt-green);">
							<strong>Startup India &amp; Digital India</strong>
							<span>Recognized by Govt. Initiatives &amp; GeM</span>
						</div>
						<div class="tt-cred-box">
							<strong>Software + Training Synergy</strong>
							<span>Real SDLC workflows &amp; live client standards</span>
						</div>
					</div>

					<div class="tt-btn-row">
						<a href="<?= base_url('about') ?>" class="tt-btn tt-btn-outline">
							Read Full Company Story <i class="fa-solid fa-arrow-right"></i>
						</a>
						<a href="<?= base_url('public/assets/images/DigiCoders_2026_Company_Profile.pdf') ?>" target="_blank" class="tt-btn tt-btn-blue">
							<i class="fa-solid fa-file-pdf"></i> Company Profile PDF
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==================== 3. COMPANY EXPERIENCE & STATISTICS ==================== -->
	<section class="tt-section tt-section-soft" id="company-stats">
		<div class="tt-container">
			<div class="text-center">
				<div class="tt-eyebrow green"><i class="fa-solid fa-chart-line"></i> Verified Milestones</div>
				<h2 class="tt-heading">Experience &amp; Impact in <span class="accent-orange">Numbers</span></h2>
				<p class="tt-subtitle">Verified figures from DigiCoders Technologies Pvt. Ltd. company and placement records.</p>
			</div>

			<div class="tt-stats-grid">
				<div class="tt-stat-card">
					<div class="tt-stat-icon" style="background:rgba(0,109,171,0.1); color:var(--tt-blue);">
						<i class="fa-solid fa-landmark"></i>
					</div>
					<div class="tt-stat-num"><span class="tt-counter" data-target="8">0</span><sup>th Year</sup></div>
					<div class="tt-stat-lbl">Company Experience</div>
				</div>
				<div class="tt-stat-card">
					<div class="tt-stat-icon" style="background:rgba(231,96,40,0.1); color:var(--tt-orange);">
						<i class="fa-solid fa-users-gear"></i>
					</div>
					<div class="tt-stat-num"><span class="tt-counter" data-target="11">0</span><sup>th Year</sup></div>
					<div class="tt-stat-lbl">Team Experience</div>
				</div>
				<div class="tt-stat-card">
					<div class="tt-stat-icon" style="background:rgba(0,150,76,0.1); color:var(--tt-green);">
						<i class="fa-solid fa-user-graduate"></i>
					</div>
					<div class="tt-stat-num"><span class="tt-counter" data-target="<?= (int) $stat_students ?>">0</span><sup>+</sup></div>
					<div class="tt-stat-lbl">Students Trained</div>
				</div>
				<div class="tt-stat-card">
					<div class="tt-stat-icon" style="background:rgba(231,96,40,0.1); color:var(--tt-orange);">
						<i class="fa-solid fa-diagram-project"></i>
					</div>
					<div class="tt-stat-num"><span class="tt-counter" data-target="<?= (int) $stat_projects ?>">0</span><sup>+</sup></div>
					<div class="tt-stat-lbl">Projects Developed</div>
				</div>
				<div class="tt-stat-card">
					<div class="tt-stat-icon" style="background:rgba(0,109,171,0.1); color:var(--tt-blue);">
						<i class="fa-solid fa-handshake"></i>
					</div>
					<div class="tt-stat-num"><span class="tt-counter" data-target="<?= (int) $hiring_partners_cnt ?>">0</span><sup>+</sup></div>
					<div class="tt-stat-lbl">Hiring Partners</div>
				</div>
				<div class="tt-stat-card">
					<div class="tt-stat-icon" style="background:rgba(0,150,76,0.1); color:var(--tt-green);">
						<i class="fa-solid fa-microchip"></i>
					</div>
					<div class="tt-stat-num"><span class="tt-counter" data-target="<?= (int) $stat_tech ?>">0</span><sup>+</sup></div>
					<div class="tt-stat-lbl">Technology Programs</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==================== 4. OUR TRAINING PROGRAMS & TECHNICAL COURSES ==================== -->
	<?php
	$training_programs = array(
		array('name' => 'Summer Training', 'duration' => '45 Days / 6 Weeks', 'eligibility' => 'B.Tech, BCA, MCA, Polytechnic (Diploma)', 'desc' => 'Intensive practical summer training on live industry projects with coding practice and certification.', 'tech' => array('PHP', 'Python', 'Java', 'MERN', 'AI/ML', 'Android', 'IoT'), 'url' => base_url('summer-training'), 'icon' => 'fa-sun', 'color' => '#E76028'),
		array('name' => 'Winter Training', 'duration' => '45 Days / 6 Weeks', 'eligibility' => 'B.Tech, BCA, MCA, Diploma Students', 'desc' => 'Focused winter semester training strengthening programming foundations and real-world project building.', 'tech' => array('Python', 'Java', 'PHP', '.NET', 'Data Analytics', 'CADD'), 'url' => base_url('winter-training'), 'icon' => 'fa-snowflake', 'color' => '#006DAB'),
		array('name' => 'Vocational Training', 'duration' => '45 Days / 6 Weeks', 'eligibility' => 'Polytechnic / Diploma & Engineering', 'desc' => 'Skill-focused vocational training aligned with technical board requirements and hands-on lab execution.', 'tech' => array('Web Tech', 'PHP', 'Python', 'Android', 'IoT', 'AutoCAD'), 'url' => base_url('vocational-training'), 'icon' => 'fa-screwdriver-wrench', 'color' => '#00964C'),
		array('name' => 'Industrial Training', 'duration' => '6 Weeks / 6 Months', 'eligibility' => 'Pre-Final & Final Year CS / IT / EC / ME / CE', 'desc' => 'Exposure to software development company workflows, Git, databases, testing, and live project deployment.', 'tech' => array('Full Stack', 'Java Spring', 'MERN', 'Flutter', 'Cloud'), 'url' => base_url('industrial-training'), 'icon' => 'fa-industry', 'color' => '#006DAB'),
		array('name' => 'Internship Training', 'duration' => '45 Days / 6 Months', 'eligibility' => 'B.Tech, MCA, BCA, Diploma Graduates & Final Year', 'desc' => 'Industry internship working alongside development teams with live project completion & experience credentials.', 'tech' => array('MERN', 'Python Django', 'Laravel', 'Android', 'AI/ML'), 'url' => base_url('internship-training'), 'icon' => 'fa-briefcase', 'color' => '#E76028'),
		array('name' => 'Apprenticeship Training', 'duration' => '6 Months', 'eligibility' => 'Pass-outs & Final Year Job Seekers', 'desc' => 'Long-term practical apprenticeship designed for career readiness, portfolio projects, and interview preparation.', 'tech' => array('Full Stack', 'Live Deployment', 'Git', 'Testing', 'Interview Prep'), 'url' => base_url('apprenticeship-training'), 'icon' => 'fa-user-tie', 'color' => '#00964C'),
		array('name' => 'Project Training', 'duration' => 'Minor & Major Projects', 'eligibility' => 'Diploma, B.Tech, BCA, MCA Final Year', 'desc' => 'End-to-end project guidance from SRS documentation and UI/UX design to backend coding, testing & viva prep.', 'tech' => array('SRS & DFD', 'Database Design', 'Live Hosting', 'Viva Prep'), 'url' => base_url('project-training'), 'icon' => 'fa-laptop-code', 'color' => '#E76028'),
		array('name' => 'Syllabus Training', 'duration' => 'Semester-Aligned', 'eligibility' => 'B.Tech, Diploma, BCA, MCA Students', 'desc' => 'Academic syllabus mastery combining university/BTEUP coding subjects with practical implementation.', 'tech' => array('C Language', 'Data Structures', 'DBMS', 'Java', 'Python'), 'url' => base_url('syllabus-training'), 'icon' => 'fa-book-open', 'color' => '#006DAB'),
		array('name' => 'Faculty Training', 'duration' => 'FDP / Custom Schedule', 'eligibility' => 'College Faculty & Technical Educators', 'desc' => 'Faculty Development Programs (FDP) on emerging frameworks, AI tools, and industry coding standards.', 'tech' => array('AI & ML', 'Full Stack', 'Cloud & Git', 'Modern Frameworks'), 'url' => base_url('faculty-training'), 'icon' => 'fa-chalkboard-user', 'color' => '#00964C'),
	);

	$technical_courses = array(
		array('name' => 'PHP Development', 'cat' => 'web', 'duration' => '45 Days / 6 Months', 'eligibility' => 'Beginner to Intermediate', 'desc' => 'Build dynamic websites & enterprise backends from scratch using Core PHP, MySQL, CodeIgniter & Laravel.', 'tech' => array('HTML/CSS/JS', 'Core PHP', 'MySQL', 'CodeIgniter', 'Laravel'), 'url' => base_url('summer-training'), 'icon' => 'fa-brands fa-php', 'color' => '#006DAB'),
		array('name' => 'Python Development', 'cat' => 'web', 'duration' => '45 Days / 6 Months', 'eligibility' => 'B.Tech / BCA / MCA / Diploma', 'desc' => 'Master Python programming, OOPs, database connectivity, and scalable web apps with Django.', 'tech' => array('Python Core', 'OOPs', 'Django', 'SQLite/MySQL', 'REST APIs'), 'url' => base_url('python-training-in-lucknow-in-digicoders'), 'icon' => 'fa-brands fa-python', 'color' => '#00964C'),
		array('name' => 'ASP.NET / C#', 'cat' => 'web', 'duration' => '45 Days / 6 Months', 'eligibility' => 'CS / IT / BCA / MCA Students', 'desc' => 'Enterprise application development on Microsoft stack with C#, ADO.NET, ASP.NET MVC & SQL Server.', 'tech' => array('C#', 'ASP.NET MVC', 'ADO.NET', 'SQL Server', 'Entity Framework'), 'url' => base_url('net-training-in-lucknow-in-digicoders'), 'icon' => 'fa-solid fa-code', 'color' => '#006DAB'),
		array('name' => 'Java Development', 'cat' => 'web', 'duration' => '45 Days / 6 Months', 'eligibility' => 'Engineering & CS/IT Students', 'desc' => 'Learn Core & Advanced Java, JDBC, Servlet, JSP, Spring Boot & Hibernate for robust backend careers.', 'tech' => array('Core Java', 'JDBC & JSP', 'Spring Boot', 'Hibernate', 'MySQL'), 'url' => base_url('java-training-in-lucknow-in-digicoders'), 'icon' => 'fa-brands fa-java', 'color' => '#E76028'),
		array('name' => 'Android Development', 'cat' => 'mobile', 'duration' => '45 Days / 6 Months', 'eligibility' => 'Students with Basic Coding Knowledge', 'desc' => 'Design and publish native Android apps using Android Studio, Java/Kotlin, Firebase & REST APIs.', 'tech' => array('Android Studio', 'Java / Kotlin', 'Firebase', 'SQLite', 'REST APIs'), 'url' => base_url('android-training-in-lucknow-in-digicoders'), 'icon' => 'fa-brands fa-android', 'color' => '#00964C'),
		array('name' => 'MERN Stack Development', 'cat' => 'web', 'duration' => '45 Days / 6 Months', 'eligibility' => 'B.Tech / BCA / MCA / Graduates', 'desc' => 'Full-stack JavaScript mastery with MongoDB, Express.js, React.js & Node.js + live cloud hosting.', 'tech' => array('MongoDB', 'Express.js', 'React.js', 'Node.js', 'JWT Auth'), 'url' => base_url('mern-stack-training-in-lucknow-in-digicoders'), 'icon' => 'fa-brands fa-react', 'color' => '#006DAB'),
		array('name' => 'Flutter', 'cat' => 'mobile', 'duration' => '45 Days / 6 Months', 'eligibility' => 'B.Tech / BCA / MCA / Diploma', 'desc' => 'Cross-platform mobile app development for Android & iOS from a single codebase using Dart & Flutter.', 'tech' => array('Dart', 'Flutter UI', 'State Mgmt', 'Firebase', 'API Integration'), 'url' => base_url('Home/Flutter_training_in_lucknow_in_digicoders'), 'icon' => 'fa-solid fa-mobile-screen-button', 'color' => '#006DAB'),
		array('name' => 'AI & Machine Learning', 'cat' => 'ai', 'duration' => '45 Days / 6 Months', 'eligibility' => 'B.Tech / MCA / Data Enthusiasts', 'desc' => 'Hands-on AI & ML workflows covering data preprocessing, predictive models, and real datasets in Python.', 'tech' => array('Python', 'NumPy & Pandas', 'Scikit-Learn', 'ML Algorithms', 'Model Eval'), 'url' => base_url('python-training-in-lucknow-in-digicoders'), 'icon' => 'fa-solid fa-brain', 'color' => '#E76028'),
		array('name' => 'Embedded Systems & IoT', 'cat' => 'ai', 'duration' => '45 Days / 6 Months', 'eligibility' => 'EC / EE / CS / Polytechnic Students', 'desc' => 'Hardware-meets-software training with microcontrollers, sensors, NodeMCU/ESP32 & live cloud dashboards.', 'tech' => array('Embedded C', 'Arduino', 'ESP8266/ESP32', 'Sensors', 'IoT Cloud'), 'url' => base_url('industrial-training'), 'icon' => 'fa-solid fa-microchip', 'color' => '#00964C'),
		array('name' => 'Data Analytics', 'cat' => 'ai', 'duration' => '45 Days / 6 Months', 'eligibility' => 'All Technical & Graduate Streams', 'desc' => 'Analyze datasets, automate reporting, and build interactive business intelligence dashboards.', 'tech' => array('Excel', 'SQL', 'Python', 'Power BI', 'Tableau'), 'url' => base_url('Home/Data_analysis_training_in_lucknow_in_digicoders'), 'icon' => 'fa-solid fa-chart-pie', 'color' => '#006DAB'),
		array('name' => 'Graphic Designing', 'cat' => 'design', 'duration' => '45 Days / 6 Months', 'eligibility' => 'Creative Learners & Students', 'desc' => 'Create professional brand identities, UI assets, social creatives, and print layouts using industry tools.', 'tech' => array('Photoshop', 'CorelDRAW', 'Illustrator', 'UI Assets', 'Branding'), 'url' => base_url('summer-training'), 'icon' => 'fa-solid fa-pen-nib', 'color' => '#E76028'),
		array('name' => 'Digital Marketing', 'cat' => 'design', 'duration' => '45 Days / 6 Months', 'eligibility' => 'Students, Graduates & Entrepreneurs', 'desc' => 'Practical performance marketing covering SEO, Google Ads, Meta Ads, content strategy & analytics.', 'tech' => array('SEO', 'Google Ads', 'Meta Ads', 'SMM', 'GA4 Analytics'), 'url' => base_url('digital-marketing-training-in-lucknow-in-digicoders'), 'icon' => 'fa-solid fa-bullhorn', 'color' => '#00964C'),
		array('name' => 'CADD – Mechanical', 'cat' => 'cadd', 'duration' => '45 Days / 6 Months', 'eligibility' => 'Mechanical Engineering & Diploma', 'desc' => '2D drafting, 3D parametric part design, and industrial assembly modeling for mechanical engineers.', 'tech' => array('AutoCAD Mech', 'SolidWorks', 'CATIA', '3D Assembly'), 'url' => base_url('vocational-training'), 'icon' => 'fa-solid fa-gears', 'color' => '#006DAB'),
		array('name' => 'CADD – Civil / Architecture', 'cat' => 'cadd', 'duration' => '45 Days / 6 Months', 'eligibility' => 'Civil Engineering & Architecture', 'desc' => 'Architectural floor planning, structural modeling, and photorealistic 3D building visualization.', 'tech' => array('AutoCAD Civil', 'Revit', 'STAAD.Pro', '3ds Max'), 'url' => base_url('vocational-training'), 'icon' => 'fa-solid fa-compass-drafting', 'color' => '#E76028'),
		array('name' => 'CADD – Electrical', 'cat' => 'cadd', 'duration' => '45 Days / 6 Months', 'eligibility' => 'Electrical & Electronics Students', 'desc' => 'Electrical schematic layouts, control panel drawings, wiring diagrams & industrial automation basics.', 'tech' => array('AutoCAD Elec', 'Panel Layout', 'Schematics', 'PLC Basics'), 'url' => base_url('vocational-training'), 'icon' => 'fa-solid fa-bolt', 'color' => '#00964C'),
	);
	?>

	<section class="tt-section" id="training-programs">
		<div class="tt-container">
			<div class="text-center">
				<div class="tt-eyebrow"><i class="fa-solid fa-layer-group"></i> Training Tracks</div>
				<h2 class="tt-heading">Our <span class="accent-blue">Training Programs</span></h2>
				<p class="tt-subtitle">Structured practical training tracks tailored for Diploma, B.Tech, BCA, MCA students, graduates, and faculty members.</p>
			</div>

			<div class="tt-programs-grid">
				<?php foreach ($training_programs as $prog): ?>
					<article class="tt-card">
						<div>
							<div class="tt-card-top">
								<div class="tt-card-icon" style="background: <?= $prog['color'] ?>18; color: <?= $prog['color'] ?>;">
									<i class="fa-solid <?= $prog['icon'] ?>"></i>
								</div>
								<span class="tt-duration-badge"><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($prog['duration'], ENT_QUOTES, 'UTF-8') ?></span>
							</div>
							<h3><?= htmlspecialchars($prog['name'], ENT_QUOTES, 'UTF-8') ?></h3>
							<p><?= htmlspecialchars($prog['desc'], ENT_QUOTES, 'UTF-8') ?></p>
							<div class="tt-tech-chips">
								<?php foreach ($prog['tech'] as $chip): ?>
									<span class="tt-chip"><?= htmlspecialchars($chip, ENT_QUOTES, 'UTF-8') ?></span>
								<?php endforeach; ?>
							</div>
							<div class="tt-eligibility">
								<i class="fa-solid fa-user-check"></i> <?= htmlspecialchars($prog['eligibility'], ENT_QUOTES, 'UTF-8') ?>
							</div>
						</div>
						<div class="tt-card-actions">
							<a href="<?= $prog['url'] ?>" class="tt-link-muted">Program Details <i class="fa-solid fa-arrow-right"></i></a>
							<button type="button" class="tt-btn tt-btn-orange js-enquire-trigger"
								data-context="<?= htmlspecialchars('Program: ' . $prog['name'], ENT_QUOTES, 'UTF-8') ?>"
								style="padding:8px 14px; font-size:13px;">
								Enquire Now
							</button>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="tt-section tt-section-alt" id="technical-courses">
		<div class="tt-container">
			<div class="text-center">
				<div class="tt-eyebrow orange"><i class="fa-solid fa-code"></i> Industry Curriculum</div>
				<h2 class="tt-heading">Technical Courses &amp; <span class="accent-orange">Technologies</span></h2>
				<p class="tt-subtitle">Learn verified, in-demand technologies taught by practicing developers on live project modules.</p>
			</div>

			<div class="tt-tabs" id="courseFilterTabs">
				<button type="button" class="tt-tab-btn active" data-filter="all">All 15 Technologies</button>
				<button type="button" class="tt-tab-btn" data-filter="web">Web &amp; Software</button>
				<button type="button" class="tt-tab-btn" data-filter="mobile">Mobile Apps</button>
				<button type="button" class="tt-tab-btn" data-filter="ai">AI, Data &amp; IoT</button>
				<button type="button" class="tt-tab-btn" data-filter="design">Design &amp; Marketing</button>
				<button type="button" class="tt-tab-btn" data-filter="cadd">CADD Engineering</button>
			</div>

			<div class="tt-courses-grid" id="coursesGrid">
				<?php foreach ($technical_courses as $course): ?>
					<article class="tt-card js-course-card" data-cat="<?= htmlspecialchars($course['cat'], ENT_QUOTES, 'UTF-8') ?>">
						<div>
							<div class="tt-card-top">
								<div class="tt-card-icon" style="background: <?= $course['color'] ?>18; color: <?= $course['color'] ?>;">
									<i class="<?= $course['icon'] ?>"></i>
								</div>
								<span class="tt-duration-badge"><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($course['duration'], ENT_QUOTES, 'UTF-8') ?></span>
							</div>
							<h3><?= htmlspecialchars($course['name'], ENT_QUOTES, 'UTF-8') ?></h3>
							<p><?= htmlspecialchars($course['desc'], ENT_QUOTES, 'UTF-8') ?></p>
							<div class="tt-tech-chips">
								<?php foreach ($course['tech'] as $chip): ?>
									<span class="tt-chip"><?= htmlspecialchars($chip, ENT_QUOTES, 'UTF-8') ?></span>
								<?php endforeach; ?>
							</div>
							<div class="tt-eligibility">
								<i class="fa-solid fa-graduation-cap"></i> <?= htmlspecialchars($course['eligibility'], ENT_QUOTES, 'UTF-8') ?>
							</div>
						</div>
						<div class="tt-card-actions">
							<a href="<?= $course['url'] ?>" class="tt-link-muted">Explore Syllabus <i class="fa-solid fa-arrow-right"></i></a>
							<button type="button" class="tt-btn tt-btn-blue js-enquire-trigger"
								data-context="<?= htmlspecialchars('Course: ' . $course['name'], ENT_QUOTES, 'UTF-8') ?>"
								style="padding:8px 14px; font-size:13px;">
								Enquire Now
							</button>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="text-center mt-4">
				<a href="<?= base_url('public/assets/images/DigiCoders_2026_Training_Brochure.pdf') ?>" target="_blank" class="tt-btn tt-btn-outline">
					<i class="fa-solid fa-file-arrow-down" style="color:var(--tt-orange);"></i> Download Official 2026 Training Brochure (PDF)
				</a>
			</div>
		</div>
	</section>

	<!-- ==================== 5. PRACTICAL TRAINING & LIVE PROJECTS ==================== -->
	<section class="tt-section" id="practical-training">
		<div class="tt-container">
			<div class="tt-practical-grid">
				<div>
					<div class="tt-eyebrow green"><i class="fa-solid fa-laptop-code"></i> Hands-On Methodology</div>
					<h2 class="tt-heading">100% Practical Training &amp; <span class="accent-green">Live Projects</span></h2>
					<p style="color:var(--tt-slate); line-height:1.65; margin-bottom:22px;">
						Every session focuses on real implementation inside our software development ecosystem — from writing clean code and designing relational/NoSQL databases to pushing code on GitHub and deploying live applications on cloud servers.
					</p>

					<div class="tt-checklist-grid">
						<div class="tt-check-item">
							<div class="tt-check-icon"><i class="fa-solid fa-terminal"></i></div>
							<div>
								<strong>100% Practical Classes</strong>
								<span>Lab-first sessions with daily hands-on coding exercises</span>
							</div>
						</div>
						<div class="tt-check-item">
							<div class="tt-check-icon"><i class="fa-solid fa-rocket"></i></div>
							<div>
								<strong>Live Project Development</strong>
								<span>Real-world client-grade web &amp; mobile projects</span>
							</div>
						</div>
						<div class="tt-check-item">
							<div class="tt-check-icon"><i class="fa-solid fa-list-check"></i></div>
							<div>
								<strong>Real-World Assignments</strong>
								<span>Industry problem statements &amp; code reviews</span>
							</div>
						</div>
						<div class="tt-check-item">
							<div class="tt-check-icon"><i class="fa-solid fa-database"></i></div>
							<div>
								<strong>Database Development</strong>
								<span>Schema design, SQL queries, MySQL &amp; MongoDB</span>
							</div>
						</div>
						<div class="tt-check-item">
							<div class="tt-check-icon"><i class="fa-solid fa-layer-group"></i></div>
							<div>
								<strong>Frontend &amp; Backend</strong>
								<span>End-to-end UI responsiveness &amp; RESTful APIs</span>
							</div>
						</div>
						<div class="tt-check-item">
							<div class="tt-check-icon"><i class="fa-brands fa-github"></i></div>
							<div>
								<strong>Git &amp; GitHub</strong>
								<span>Version control, branching &amp; collaborative repos</span>
							</div>
						</div>
						<div class="tt-check-item">
							<div class="tt-check-icon"><i class="fa-solid fa-server"></i></div>
							<div>
								<strong>Hosting &amp; Deployment</strong>
								<span>cPanel, domain setup, SSL &amp; live server launch</span>
							</div>
						</div>
						<div class="tt-check-item">
							<div class="tt-check-icon"><i class="fa-solid fa-clipboard-question"></i></div>
							<div>
								<strong>Weekly Tests &amp; Doubts</strong>
								<span>Weekly assessments, backup classes &amp; doubt desks</span>
							</div>
						</div>
						<div class="tt-check-item" style="grid-column: span 2;">
							<div class="tt-check-icon"><i class="fa-solid fa-file-lines"></i></div>
							<div>
								<strong>Resume, LinkedIn &amp; Interview Preparation</strong>
								<span>Technical resume building, LinkedIn profile setup, HR rounds &amp; mock technical interviews</span>
							</div>
						</div>
					</div>
				</div>

				<div class="tt-about-photos">
					<div class="tt-about-photo span2">
						<img loading="lazy" src="<?= base_url('public/assets/images/campus/it-training-institute-project-development-lab-digicoders-lucknow.jpg') ?>"
							alt="DigiCoders Live Project Development Lab">
					</div>
					<div class="tt-about-photo">
						<img loading="lazy" src="<?= base_url('public/assets/images/campus/best-it-training-company-seminar-hall-digicoders-lucknow.jpg') ?>"
							alt="DigiCoders Technical Seminar and Workshop">
					</div>
					<div class="tt-about-photo">
						<img loading="lazy" src="<?= base_url('public/assets/images/campus/corporate-training-center-collaboration-zone-digicoders-lucknow.jpeg') ?>"
							alt="DigiCoders Student Collaboration Zone">
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==================== 6. TOP 10 PLACEMENT SUCCESS STORIES (AUTOMATIC SWIPER) ==================== -->
	<section class="tt-section top-pl-section" id="top-placements" style="padding: 68px 0 !important;">
		<div class="tt-container">
			<div class="text-center mb-4">
				<span class="top-pl-heading-badge"><i class="fa fa-trophy"></i> Verified Placements</span>
				<h2 class="tt-heading">Our Top 10 Placement <span class="accent-blue">Success Stories</span></h2>
				<p class="tt-subtitle" style="margin-bottom: 24px;">
					Learning skills, building confidence and moving towards successful careers.
				</p>
			</div>

			<?php if (!empty($top_placements)): ?>
				<div class="tt-top10-wrap">
					<div class="swiper tt-top10-swiper">
						<div class="swiper-wrapper">
							<?php $rank = 1; foreach ($top_placements as $row): ?>
								<div class="swiper-slide">
									<?php include(APPPATH . 'views/Home/include/top_placement_card.php'); ?>
								</div>
								<?php $rank++; ?>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php else: ?>
				<div class="text-center p-4 bg-white rounded border">
					<p class="mb-0 text-muted">Placement records are being updated. View all verified placements below.</p>
				</div>
			<?php endif; ?>

			<div class="text-center mt-4">
				<a href="<?= base_url('placement') ?>" class="tt-btn tt-btn-blue">
					<i class="fa-solid fa-award"></i> View All Placements <i class="fa-solid fa-arrow-right"></i>
				</a>
			</div>
		</div>
	</section>

	<!-- ==================== 7. UPCOMING BATCHES — DECEMBER 2026 ==================== -->
	<section class="tt-section" id="upcoming-batches">
		<div class="tt-container">
			<div class="text-center">
				<div class="tt-eyebrow orange"><i class="fa-solid fa-calendar-days"></i> Admissions Open</div>
				<h2 class="tt-heading">Upcoming Technical Training <span class="accent-orange">Batches</span></h2>
				<p class="tt-subtitle">Start your technical learning journey with our upcoming batches.</p>
			</div>

			<?php if (!empty($upcoming_batches)): ?>
				<div class="tt-batches-grid">
					<?php foreach ($upcoming_batches as $b):
						$date_label = date('d F Y', strtotime($b->batch_date));
						$day_label  = date('l', strtotime($b->batch_date));
					?>
						<div class="tt-batch-card">
							<div>
								<div class="tt-batch-head">
									<div>
										<div style="font-size:12px; opacity:0.85; font-weight:600;"><?= htmlspecialchars($day_label, ENT_QUOTES, 'UTF-8') ?></div>
										<div class="tt-batch-date-main"><?= htmlspecialchars($date_label, ENT_QUOTES, 'UTF-8') ?></div>
									</div>
									<span class="tt-batch-tag">Upcoming</span>
								</div>
								<div class="tt-batch-body">
									<div class="tt-batch-row">
										<i class="fa-solid fa-book-open"></i>
										<div><strong>Programs:</strong> <?= htmlspecialchars((string) $b->programs, ENT_QUOTES, 'UTF-8') ?></div>
									</div>
									<div class="tt-batch-row">
										<i class="fa-solid fa-location-dot"></i>
										<div><strong>Mode / Branches:</strong> <?= htmlspecialchars((string) $b->branch_mode, ENT_QUOTES, 'UTF-8') ?></div>
									</div>
									<?php if (!empty($b->duration)): ?>
										<div class="tt-batch-row">
											<i class="fa-regular fa-clock"></i>
											<div><strong>Duration:</strong> <?= htmlspecialchars((string) $b->duration, ENT_QUOTES, 'UTF-8') ?></div>
										</div>
									<?php endif; ?>
									<?php if (!empty($b->batch_timing)): ?>
										<div class="tt-batch-row">
											<i class="fa-solid fa-hourglass-half"></i>
											<div><strong>Timing:</strong> <?= htmlspecialchars((string) $b->batch_timing, ENT_QUOTES, 'UTF-8') ?></div>
										</div>
									<?php endif; ?>
								</div>
							</div>
							<div class="tt-batch-foot">
								<button type="button" class="tt-btn tt-btn-orange js-enquire-trigger" style="width:100%;"
									data-context="<?= htmlspecialchars('Upcoming Batch: ' . $date_label, ENT_QUOTES, 'UTF-8') ?>">
									<i class="fa-solid fa-paper-plane"></i> Enquire Now
								</button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else: ?>
				<div class="text-center p-4 bg-light rounded border">
					<p class="mb-3" style="color:var(--tt-slate);">New training batches are scheduled regularly across our Lucknow, Kanpur, Gorakhpur &amp; Online centers.</p>
					<a href="#admission-enquiry" class="tt-btn tt-btn-orange">Enquire for Next Batch</a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- ==================== 8. WHY CHOOSE DIGICODERS? ==================== -->
	<section class="tt-section tt-section-alt" id="why-digicoders">
		<div class="tt-container">
			<div class="text-center">
				<div class="tt-eyebrow green"><i class="fa-solid fa-shield-check"></i> Our Strengths</div>
				<h2 class="tt-heading">Why Choose <span class="accent-blue">DigiCoders?</span></h2>
				<p class="tt-subtitle">Built on software engineering practice, personal mentorship, and measurable skill growth.</p>
			</div>

			<?php
			$why_items = array(
				array('title' => 'Industry-Oriented Training', 'desc' => 'Updated curriculum aligned with active IT hiring needs.', 'icon' => 'fa-compass', 'color' => '#006DAB'),
				array('title' => 'Experienced Technical Team', 'desc' => htmlspecialchars($team_exp_text, ENT_QUOTES, 'UTF-8') . ' team experience led by practicing engineers.', 'icon' => 'fa-users', 'color' => '#E76028'),
				array('title' => 'Practical Learning', 'desc' => 'Code daily in labs instead of relying on passive slides.', 'icon' => 'fa-laptop-code', 'color' => '#00964C'),
				array('title' => 'Live Project Exposure', 'desc' => 'Build real modules with hosting, Git &amp; database workflows.', 'icon' => 'fa-rocket', 'color' => '#006DAB'),
				array('title' => 'Multiple Tech Programs', 'desc' => 'Web, Mobile, Java, Python, AI/ML, IoT, Data, Marketing &amp; CADD.', 'icon' => 'fa-layer-group', 'color' => '#E76028'),
				array('title' => 'Weekly Tests & Assignments', 'desc' => 'Regular coding evaluations and task reviews for clarity.', 'icon' => 'fa-clipboard-check', 'color' => '#00964C'),
				array('title' => 'Career Guidance', 'desc' => 'Structured roadmap from fundamentals to job readiness.', 'icon' => 'fa-route', 'color' => '#006DAB'),
				array('title' => 'Resume & Interview Prep', 'desc' => 'Portfolio building, mock interviews &amp; technical HR prep.', 'icon' => 'fa-user-check', 'color' => '#E76028'),
				array('title' => 'Lifetime Technical Support', 'desc' => 'Continued guidance via DigiCoders alumni &amp; technical desk.', 'icon' => 'fa-life-ring', 'color' => '#00964C'),
				array('title' => 'Software Company Environment', 'desc' => 'Train directly inside an active software development company.', 'icon' => 'fa-building', 'color' => '#006DAB'),
			);
			?>

			<div class="tt-why-grid">
				<?php foreach ($why_items as $w): ?>
					<div class="tt-why-card">
						<div class="tt-why-icon" style="background:<?= $w['color'] ?>15; color:<?= $w['color'] ?>;">
							<i class="fa-solid <?= $w['icon'] ?>"></i>
						</div>
						<h4><?= $w['title'] ?></h4>
						<p><?= $w['desc'] ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ==================== 9. OUR BRANCHES & TRAINING LOCATIONS ==================== -->
	<section class="tt-section" id="branches">
		<div class="tt-container">
			<div class="text-center">
				<div class="tt-eyebrow"><i class="fa-solid fa-map-location-dot"></i> Offline &amp; Online Centers</div>
				<h2 class="tt-heading">Our <span class="accent-blue">Branches</span> &amp; Training Modes</h2>
				<p class="tt-subtitle">Join in-person practical training at Lucknow, Kanpur, or Gorakhpur, or attend live interactive online batches from anywhere.</p>
			</div>

			<div class="tt-branches-grid">
				<div class="tt-branch-card">
					<div class="tt-branch-img">
						<img loading="lazy" src="<?= base_url('public/assets/images/lucknow-head-office-digicoders.jpg') ?>" alt="DigiCoders Lucknow Head Office">
					</div>
					<div class="tt-branch-body">
						<span class="tt-eyebrow" style="margin-bottom:4px; font-size:10.5px;">Head Office (Est. Feb 2019)</span>
						<h3>Lucknow Branch</h3>
						<div class="tt-branch-meta">
							<i class="fa-solid fa-location-dot"></i>
							<span>2nd Floor, B-36, Sector O, Near Ram Ram Bank Chauraha, Aliganj, Lucknow, UP 226021</span>
						</div>
						<div class="tt-branch-meta">
							<i class="fa-solid fa-phone"></i>
							<a href="tel:9198483820" style="color:var(--tt-navy); font-weight:700;"><?= $primary_phone_fmt ?></a>
						</div>
						<a href="<?= base_url('lucknow-head-office') ?>" class="tt-link-muted">Visit Lucknow Center <i class="fa-solid fa-arrow-right"></i></a>
					</div>
				</div>

				<div class="tt-branch-card">
					<div class="tt-branch-img">
						<img loading="lazy" src="<?= base_url('public/assets/images/kanpur-branch-digicoders.jpg') ?>" alt="DigiCoders Kanpur Branch">
					</div>
					<div class="tt-branch-body">
						<span class="tt-eyebrow orange" style="margin-bottom:4px; font-size:10.5px;">Regional Hub (Est. Feb 2025)</span>
						<h3>Kanpur Branch</h3>
						<div class="tt-branch-meta">
							<i class="fa-solid fa-location-dot"></i>
							<span>340, S-Block, Near Annapoorna Hospital, Shehnai Chauraha, Yashoda Nagar, Kanpur 208011</span>
						</div>
						<div class="tt-branch-meta">
							<i class="fa-solid fa-phone"></i>
							<a href="tel:6394296293" style="color:var(--tt-navy); font-weight:700;"><?= $kanpur_phone_fmt ?></a>
						</div>
						<a href="<?= base_url('kanpur-branch') ?>" class="tt-link-muted">Visit Kanpur Center <i class="fa-solid fa-arrow-right"></i></a>
					</div>
				</div>

				<div class="tt-branch-card">
					<div class="tt-branch-img">
						<img loading="lazy" src="<?= base_url('public/assets/images/digicoders-gorakhpur-branch.jpg') ?>" alt="DigiCoders Gorakhpur Branch">
					</div>
					<div class="tt-branch-body">
						<span class="tt-eyebrow green" style="margin-bottom:4px; font-size:10.5px;">Campus Center (Est. May 2026)</span>
						<h3>Gorakhpur Branch</h3>
						<div class="tt-branch-meta">
							<i class="fa-solid fa-location-dot"></i>
							<span>Inside Main Building, Buddha Institute of Technology, CL-1, Sector-7, GIDA, Gorakhpur, UP 273209</span>
						</div>
						<div class="tt-branch-meta">
							<i class="fa-solid fa-phone"></i>
							<a href="tel:9801017529" style="color:var(--tt-navy); font-weight:700;"><?= $gkp_phone_fmt ?></a>
						</div>
						<a href="<?= base_url('gorakhpur-branch') ?>" class="tt-link-muted">Visit Gorakhpur Center <i class="fa-solid fa-arrow-right"></i></a>
					</div>
				</div>

				<div class="tt-branch-card" style="background:linear-gradient(135deg,#EEF4FB 0%, #ffffff 100%);">
					<div class="tt-branch-img">
						<img loading="lazy" src="<?= base_url('public/assets/images/campus/digicoders-students-learning-kanpur.jpg') ?>" alt="DigiCoders Live Online Training">
					</div>
					<div class="tt-branch-body">
						<span class="tt-eyebrow" style="margin-bottom:4px; font-size:10.5px;">Pan-India Access</span>
						<h3>Live Online Training</h3>
						<div class="tt-branch-meta">
							<i class="fa-solid fa-video"></i>
							<span>Live interactive instructor sessions, screen-shared debugging, daily backup support &amp; Hindi/English notes.</span>
						</div>
						<div class="tt-branch-meta">
							<i class="fa-solid fa-phone"></i>
							<a href="tel:9198483820" style="color:var(--tt-navy); font-weight:700;"><?= $primary_phone_fmt ?></a>
						</div>
						<button type="button" class="tt-btn tt-btn-blue js-enquire-trigger" data-context="Mode: Live Online Training" style="padding:7px 14px; font-size:12.5px;">
							Enquire for Online Batch
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==================== 10. STUDENT ACTIVITIES & TRAINING GALLERY ==================== -->
	<section class="tt-section tt-section-alt" id="training-gallery">
		<div class="tt-container">
			<div class="text-center">
				<div class="tt-eyebrow orange"><i class="fa-solid fa-images"></i> Inside DigiCoders</div>
				<h2 class="tt-heading">Student Activities &amp; <span class="accent-orange">Training Gallery</span></h2>
				<p class="tt-subtitle">Real classrooms, software development labs, workshops, technical seminars, and student celebrations across our centers.</p>
			</div>

			<div class="tt-gallery-grid">
				<?php
				$shown_photos = 0;
				if (!empty($branch_activities)):
					foreach ($branch_activities as $act):
						if ($shown_photos >= 8) break;
						$img_path = ltrim((string) $act->image_path, '/');
						if (!is_file(FCPATH . $img_path)) continue;
						$shown_photos++;
						?>
						<div class="tt-gallery-item js-lightbox-trigger"
							data-src="<?= base_url($img_path) ?>"
							data-title="<?= htmlspecialchars((string) $act->activity_name . ' (' . ucfirst((string) $act->branch) . ')', ENT_QUOTES, 'UTF-8') ?>">
							<img loading="lazy" src="<?= base_url($img_path) ?>"
								alt="<?= htmlspecialchars((string) $act->activity_name, ENT_QUOTES, 'UTF-8') ?>">
							<div class="tt-gallery-cap">
								<?= htmlspecialchars((string) $act->activity_name, ENT_QUOTES, 'UTF-8') ?>
							</div>
						</div>
					<?php endforeach;
				endif;

				if (!empty($campus_gallery) && $shown_photos < 12):
					foreach ($campus_gallery as $cg):
						if ($shown_photos >= 12) break;
						$m_path = 'public/' . ltrim((string) $cg->media_url, '/');
						if (!is_file(FCPATH . $m_path)) continue;
						$shown_photos++;
						?>
						<div class="tt-gallery-item js-lightbox-trigger"
							data-src="<?= base_url($m_path) ?>"
							data-title="<?= htmlspecialchars((string) $cg->category_name . ' - ' . (string) $cg->title, ENT_QUOTES, 'UTF-8') ?>">
							<img loading="lazy" src="<?= base_url($m_path) ?>"
								alt="<?= htmlspecialchars((string) ($cg->alt_text ?: $cg->title), ENT_QUOTES, 'UTF-8') ?>">
							<div class="tt-gallery-cap">
								<?= htmlspecialchars((string) $cg->category_name, ENT_QUOTES, 'UTF-8') ?>
							</div>
						</div>
					<?php endforeach;
				endif;
				?>
			</div>

			<div class="text-center mt-4">
				<a href="<?= base_url('gallery') ?>" class="tt-btn tt-btn-outline">
					Explore Full Photo Gallery <i class="fa-solid fa-arrow-right"></i>
				</a>
			</div>
		</div>
	</section>

	<!-- ==================== 11. ADMISSION ENQUIRY SECTION ==================== -->
	<section class="tt-section" id="admission-enquiry">
		<div class="tt-container">
			<div class="tt-enquiry-box">
				<div class="tt-enquiry-info">
					<div>
						<span class="tt-eyebrow" style="background:rgba(255,255,255,0.14); color:#fff; border-color:rgba(255,255,255,0.28);">
							<i class="fa-solid fa-phone-volume"></i> Admission Helpdesk
						</span>
						<h2>Start Your Technical Career with DigiCoders</h2>
						<p style="color:rgba(255,255,255,0.88); line-height:1.65; margin-bottom:24px;">
							Have questions about upcoming December 2026 batches, training duration, or technologies? Share your name and mobile number — our technical counselor will call you right back.
						</p>

						<div style="display:grid; gap:12px; font-size:14px;">
							<div><i class="fa-solid fa-phone" style="color:#fbbf24; width:22px;"></i> Lucknow HQ: <a href="tel:9198483820" style="color:#fff; font-weight:700;"><?= $primary_phone_fmt ?></a></div>
							<div><i class="fa-solid fa-phone" style="color:#fbbf24; width:22px;"></i> Kanpur Branch: <a href="tel:6394296293" style="color:#fff; font-weight:700;"><?= $kanpur_phone_fmt ?></a></div>
							<div><i class="fa-solid fa-phone" style="color:#fbbf24; width:22px;"></i> Gorakhpur Branch: <a href="tel:9801017529" style="color:#fff; font-weight:700;"><?= $gkp_phone_fmt ?></a></div>
							<div><i class="fa-solid fa-envelope" style="color:#fbbf24; width:22px;"></i> Email: <a href="mailto:info@digicoders.in" style="color:#fff; font-weight:700;">info@digicoders.in</a></div>
						</div>
					</div>

					<div class="tt-btn-row mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,0.2);">
						<a href="<?= $whatsapp_url ?>" target="_blank" rel="noopener" class="tt-btn tt-btn-green">
							<i class="fa-brands fa-whatsapp"></i> WhatsApp Now
						</a>
						<a href="tel:<?= $primary_phone_raw ?>" class="tt-btn" style="background:#ffffff; color:var(--tt-navy) !important;">
							<i class="fa-solid fa-phone"></i> Call Now
						</a>
					</div>
				</div>

				<div class="tt-enquiry-form-wrap">
					<h3 style="font-size:1.4rem; font-weight:800; color:var(--tt-navy); margin-bottom:6px;">
						Admission Enquiry Form
					</h3>
					<p style="font-size:13.5px; color:var(--tt-muted); margin-bottom:18px;">
						Quick 2-step form — enter only your Name and 10-digit Mobile Number.
					</p>

					<div class="tt-context-pill" id="landingContextPill">
						<span id="landingContextText"></span>
						<button type="button" id="clearLandingContext" style="background:none; border:none; color:var(--tt-blue); font-weight:800; cursor:pointer;" aria-label="Clear selection">&times;</button>
					</div>

					<form class="js-landing-enquiry-form" data-form-id="main" action="<?= base_url('Home/submitLandingEnquiry') ?>" method="POST" novalidate>
						<input type="hidden" name="enquiry_context" id="main_enquiry_context" value="Admission Enquiry Section" />
						<div class="tt-form-group">
							<label class="tt-form-label" for="main_name">Student Full Name <span style="color:#dc2626;">*</span></label>
							<input type="text" id="main_name" name="name" class="tt-input" placeholder="Enter your full name" maxlength="50" required />
							<div class="tt-field-error" data-err="name"></div>
						</div>
						<div class="tt-form-group">
							<label class="tt-form-label" for="main_phone">Mobile Number (10 Digits) <span style="color:#dc2626;">*</span></label>
							<input type="tel" id="main_phone" name="phone" class="tt-input js-mobile-input" placeholder="Starts with 6, 7, 8 or 9 (e.g. 9198483820)" maxlength="10" inputmode="numeric" required />
							<div class="tt-field-error" data-err="phone"></div>
						</div>

						<button type="submit" class="tt-btn tt-btn-orange" style="width:100%; height:48px; font-size:15.5px; margin-top:6px;">
							<i class="fa-solid fa-paper-plane"></i> Enquire Now
						</button>
					</form>

					<div class="tt-form-quick-icons">
						<a href="<?= $whatsapp_url ?>" target="_blank" rel="noopener" class="tt-quick-icon-btn wa">
							<i class="fa-brands fa-whatsapp" style="font-size:16px;"></i> WhatsApp Now
						</a>
						<a href="tel:<?= $primary_phone_raw ?>" class="tt-quick-icon-btn call">
							<i class="fa-solid fa-phone"></i> Call <?= $primary_phone_fmt ?>
						</a>
					</div>

					<div style="margin-top:12px; font-size:12px; color:var(--tt-muted); display:flex; align-items:center; gap:6px;">
						<i class="fa-solid fa-lock" style="color:var(--tt-green);"></i>
						<span>Your enquiry is saved securely with DigiCoders Technologies Pvt. Ltd.</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==================== 12. FINAL CTA ==================== -->
	<section class="tt-final-cta">
		<div class="tt-container">
			<h2>Your Future in Technology Starts Here</h2>
			<p style="max-width:660px; margin:0 auto 24px; color:rgba(255,255,255,0.9); font-size:1.05rem;">
				Join the upcoming December 2026 batches (14, 21 &amp; 28 Dec) at Lucknow, Kanpur, Gorakhpur, or Live Online.
			</p>
			<div class="tt-btn-row-center">
				<a href="#technical-courses" class="tt-btn" style="background:#ffffff; color:var(--tt-navy) !important;">
					<i class="fa-solid fa-laptop-code"></i> Explore Courses
				</a>
				<a href="#admission-enquiry" class="tt-btn tt-btn-orange">
					<i class="fa-solid fa-graduation-cap"></i> Enquire Now
				</a>
				<a href="<?= $whatsapp_url ?>" target="_blank" rel="noopener" class="tt-btn tt-btn-green">
					<i class="fa-brands fa-whatsapp"></i> WhatsApp Us
				</a>
			</div>
		</div>
	</section>

	<!-- Gallery Lightbox Modal -->
	<div class="modal fade" id="galleryLightboxModal" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content" style="border-radius:12px; overflow:hidden;">
				<div class="modal-header" style="background:var(--tt-navy); color:#fff; border:none;">
					<h5 class="modal-title" id="galleryLightboxTitle" style="color:#fff;">DigiCoders Gallery</h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:1;">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body p-2 text-center bg-dark">
					<img id="galleryLightboxImg" src="" alt="" style="max-width:100%; max-height:76vh; object-fit:contain;">
				</div>
			</div>
		</div>
	</div>

	<?php include('include/footer.php'); ?>
	<?php include('include/jslinks.php'); ?>

	<?php
	$modal_source_context = 'Technical Training Landing Page Modal';
	include(APPPATH . 'views/Home/include/offer_enquiry_modal.php');
	?>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			// 1. Animated Experience & Impact Counters
			var counters = document.querySelectorAll('.tt-counter');
			var animateCounter = function (el) {
				if (el.dataset.animated) return;
				el.dataset.animated = '1';
				var target = parseInt(el.getAttribute('data-target'), 10) || 0;
				var duration = 1200;
				var start = performance.now();
				var step = function (now) {
					var progress = Math.min((now - start) / duration, 1);
					var eased = 1 - Math.pow(1 - progress, 3);
					el.textContent = Math.floor(eased * target).toLocaleString('en-IN');
					if (progress < 1) {
						requestAnimationFrame(step);
					} else {
						el.textContent = target.toLocaleString('en-IN');
					}
				};
				requestAnimationFrame(step);
			};

			if ('IntersectionObserver' in window) {
				var obs = new IntersectionObserver(function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							animateCounter(entry.target);
							obs.unobserve(entry.target);
						}
					});
				}, { threshold: 0.25 });
				counters.forEach(function (c) { obs.observe(c); });
			} else {
				counters.forEach(animateCounter);
			}

			// 2. Course Category Filter Tabs
			var filterBtns = document.querySelectorAll('#courseFilterTabs .tt-tab-btn');
			var courseCards = document.querySelectorAll('#coursesGrid .js-course-card');
			filterBtns.forEach(function (btn) {
				btn.addEventListener('click', function () {
					filterBtns.forEach(function (b) { b.classList.remove('active'); });
					btn.classList.add('active');
					var f = btn.getAttribute('data-filter');
					courseCards.forEach(function (card) {
						if (f === 'all' || card.getAttribute('data-cat') === f) {
							card.style.display = 'flex';
						} else {
							card.style.display = 'none';
						}
					});
				});
			});

			// 3. Top 10 Placement Automatic Swiper
			if (typeof Swiper !== 'undefined' && document.querySelector('.tt-top10-swiper')) {
				var topPlEl = document.querySelector('.tt-top10-swiper');
				var slideCnt = topPlEl.querySelectorAll('.swiper-slide').length;
				var top10Swiper = new Swiper('.tt-top10-swiper', {
					slidesPerView: 1,
					spaceBetween: 18,
					loop: slideCnt > 3,
					speed: 750,
					grabCursor: true,
					autoplay: {
						delay: 2600,
						disableOnInteraction: false,
						pauseOnMouseEnter: true
					},
					breakpoints: {
						576: { slidesPerView: Math.min(2, slideCnt) },
						900: { slidesPerView: Math.min(3, slideCnt) },
						1140: { slidesPerView: Math.min(4, slideCnt) }
					}
				});

				topPlEl.addEventListener('mouseenter', function () {
					if (top10Swiper.autoplay) top10Swiper.autoplay.stop();
				});
				topPlEl.addEventListener('mouseleave', function () {
					if (top10Swiper.autoplay) top10Swiper.autoplay.start();
				});
			}

			// 4. Contextual Enquire Now buttons -> smoothly scroll to Admission Enquiry Form
			var contextInput = document.getElementById('main_enquiry_context');
			var contextPill = document.getElementById('landingContextPill');
			var contextText = document.getElementById('landingContextText');
			var clearCtxBtn = document.getElementById('clearLandingContext');

			document.querySelectorAll('.js-enquire-trigger').forEach(function (btn) {
				btn.addEventListener('click', function () {
					var ctx = btn.getAttribute('data-context') || 'Admission Enquiry';
					if (contextInput) contextInput.value = ctx;
					if (contextText && contextPill) {
						contextText.textContent = 'Enquiring for: ' + ctx;
						contextPill.style.display = 'flex';
					}
					var target = document.getElementById('admission-enquiry');
					if (target) {
						target.scrollIntoView({ behavior: 'smooth', block: 'start' });
						setTimeout(function () {
							var nameInput = document.getElementById('main_name');
							if (nameInput) nameInput.focus();
						}, 450);
					}
				});
			});

			if (clearCtxBtn) {
				clearCtxBtn.addEventListener('click', function () {
					if (contextInput) contextInput.value = 'Admission Enquiry Section';
					if (contextPill) contextPill.style.display = 'none';
				});
			}

			// 5. Gallery Lightbox
			document.querySelectorAll('.js-lightbox-trigger').forEach(function (el) {
				el.addEventListener('click', function () {
					if (!window.jQuery) return;
					jQuery('#galleryLightboxImg').attr('src', el.getAttribute('data-src'));
					jQuery('#galleryLightboxTitle').text(el.getAttribute('data-title') || 'DigiCoders Gallery');
					jQuery('#galleryLightboxModal').modal('show');
				});
			});
		});
	</script>
</body>

</html>
