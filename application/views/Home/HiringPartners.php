<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Our Hiring Partners | Top Recruiters - DigiCoders Technologies</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description"
		content="Explore Our Hiring Partners and top IT recruiters hiring software developers, web designers, and trainees trained at DigiCoders Technologies." />
	<meta name="keywords"
		content="DigiCoders Hiring Partners, Top IT Recruiters, DigiCoders Placement Companies, Software Developer Recruiters Lucknow" />
	<meta property="og:title" content="Our Hiring Partners | Top Recruiters - DigiCoders Technologies" />
	<meta property="og:description"
		content="Meet the companies and recruiting partners that hire skilled engineers trained at DigiCoders Technologies." />
	<meta property="og:url" content="<?= base_url('our-hiring-partners') ?>" />
	<link rel="canonical" href="<?= base_url('our-hiring-partners') ?>" />

	<?php include('include/headerlinks.php') ?>

	<style>
		:root {
			--hp-blue: #006dab;
			--hp-orange: #e76028;
			--hp-navy: #001c34;
			--hp-slate: #475569;
			--hp-border: #e2e8f0;
			--hp-bg: #f8fafc;
		}

		.page-banner {
			height: 300px;
			display: flex;
			align-items: center;
			position: relative;
			background-size: cover;
			background-position: center;
			overflow: hidden;
			border-radius: 0;
			margin-bottom: 0;
		}

		.page-banner::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: linear-gradient(135deg, rgba(0, 109, 171, 0.9) 0%, rgba(231, 96, 40, 0.8) 100%);
			z-index: 1;
		}

		.page-banner::after {
			content: none !important;
		}

		.page-banner-entry {
			position: relative;
			z-index: 2;
		}

		.page-banner h1 {
			font-size: 2.5rem;
			font-weight: 600;
			margin: 0;
			letter-spacing: -1px;
			text-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
		}

		.page-banner p {
			color: rgba(255, 255, 255, 0.95);
			font-size: 1.3rem;
			font-weight: 500;
			margin-top: 15px;
			letter-spacing: 0.5px;
		}

		@media (max-width: 768px) {
			.page-banner {
				height: 250px;
			}

			.page-banner h1 {
				font-size: 2.2rem;
				letter-spacing: -1px;
			}

			.page-banner p {
				font-size: 1.1rem;
			}
		}

		.hp-section {
			padding: 65px 0 80px;
			background: var(--hp-bg);
		}

		.hp-header-row {
			display: flex;
			align-items: flex-end;
			justify-content: space-between;
			flex-wrap: wrap;
			gap: 20px;
			margin-bottom: 40px;
			padding-bottom: 24px;
			border-bottom: 1px solid var(--hp-border);
		}

		.hp-eyebrow {
			display: inline-block;
			color: var(--hp-orange);
			font-size: 12px;
			font-weight: 800;
			letter-spacing: 1.8px;
			text-transform: uppercase;
			margin-bottom: 8px;
		}

		.hp-heading {
			font-size: 32px;
			font-weight: 800;
			color: var(--hp-navy);
			margin: 0 0 8px;
			line-height: 1.25;
		}

		.hp-subtext {
			color: var(--hp-slate);
			font-size: 15px;
			margin: 0;
			max-width: 650px;
			line-height: 1.6;
		}

		.hp-summary-pill {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			background: #fff;
			border: 1px solid var(--hp-border);
			padding: 10px 20px;
			border-radius: 50px;
			font-weight: 700;
			color: var(--hp-navy);
			font-size: 14px;
			box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
		}

		.hp-summary-pill i {
			color: var(--hp-blue);
			font-size: 16px;
		}

		.hp-grid {
			display: grid;
			grid-template-columns: repeat(5, minmax(0, 1fr));
			gap: 22px;
		}

		.hp-card {
			background: #fff;
			border: 1px solid var(--hp-border);
			border-radius: 10px;
			padding: 20px 16px 18px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: space-between;
			text-align: center;
			transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
			height: 100%;
		}

		.hp-card:hover {
			transform: translateY(-4px);
			border-color: rgba(0, 109, 171, 0.35);
			box-shadow: 0 14px 30px rgba(0, 109, 171, 0.1);
		}

		.hp-logo-wrap {
			width: 100%;
			height: 105px;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 10px;
			background: #ffffff;
			border-radius: 8px;
			margin-bottom: 14px;
			overflow: hidden;
		}

		.hp-logo-wrap img {
			max-width: 100%;
			max-height: 82px;
			width: auto;
			height: auto;
			object-fit: contain;
			display: block;
			transition: transform 0.25s ease;
		}

		.hp-card:hover .hp-logo-wrap img {
			transform: scale(1.04);
		}

		.hp-logo-fallback {
			width: 68px;
			height: 68px;
			border-radius: 14px;
			background: linear-gradient(135deg, rgba(0, 109, 171, 0.12), rgba(231, 96, 40, 0.12));
			border: 1px solid rgba(0, 109, 171, 0.2);
			color: var(--hp-blue);
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 22px;
			font-weight: 800;
			letter-spacing: 1px;
			text-transform: uppercase;
		}

		.hp-company-name {
			font-size: 14px;
			font-weight: 700;
			color: var(--hp-navy);
			margin: 0;
			line-height: 1.4;
			word-break: break-word;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}

		.hp-empty-state {
			background: #fff;
			border: 1px dashed #cbd5e1;
			border-radius: 12px;
			padding: 60px 25px;
			text-align: center;
			max-width: 620px;
			margin: 20px auto;
		}

		.hp-empty-icon {
			width: 72px;
			height: 72px;
			border-radius: 50%;
			background: rgba(0, 109, 171, 0.08);
			color: var(--hp-blue);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 28px;
			margin-bottom: 18px;
		}

		.hp-empty-state h3 {
			font-size: 22px;
			font-weight: 800;
			color: var(--hp-navy);
			margin-bottom: 10px;
		}

		.hp-empty-state p {
			color: var(--hp-slate);
			font-size: 15px;
			margin-bottom: 24px;
			line-height: 1.6;
		}

		.hp-cta-box {
			margin-top: 55px;
			background: linear-gradient(135deg, #001c34 0%, #006dab 100%);
			border-radius: 12px;
			padding: 38px 36px;
			color: #fff;
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
			gap: 24px;
			box-shadow: 0 18px 38px rgba(0, 28, 52, 0.14);
		}

		.hp-cta-box h3 {
			color: #fff;
			font-size: 24px;
			font-weight: 800;
			margin: 0 0 6px;
		}

		.hp-cta-box p {
			color: rgba(255, 255, 255, 0.86);
			margin: 0;
			font-size: 15px;
		}

		.hp-cta-actions {
			display: flex;
			flex-wrap: wrap;
			gap: 12px;
		}

		.hp-btn-light {
			background: #fff;
			color: var(--hp-navy) !important;
			padding: 12px 24px;
			font-weight: 700;
			font-size: 14px;
			border-radius: 6px;
			text-decoration: none !important;
			display: inline-flex;
			align-items: center;
			gap: 8px;
			transition: transform 0.2s ease, box-shadow 0.2s ease;
		}

		.hp-btn-light:hover {
			transform: translateY(-2px);
			box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
		}

		.hp-btn-accent {
			background: var(--hp-orange);
			color: #fff !important;
			padding: 12px 24px;
			font-weight: 700;
			font-size: 14px;
			border-radius: 6px;
			text-decoration: none !important;
			display: inline-flex;
			align-items: center;
			gap: 8px;
			transition: transform 0.2s ease, opacity 0.2s ease;
		}

		.hp-btn-accent:hover {
			transform: translateY(-2px);
			opacity: 0.94;
		}

		@media (max-width: 1199px) {
			.hp-grid {
				grid-template-columns: repeat(4, minmax(0, 1fr));
			}
		}

		@media (max-width: 991px) {
			.hp-grid {
				grid-template-columns: repeat(3, minmax(0, 1fr));
				gap: 18px;
			}

			.hp-heading {
				font-size: 26px;
			}
		}

		@media (max-width: 575px) {
			.hp-section {
				padding: 45px 0 60px;
			}

			.hp-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
				gap: 14px;
			}

			.hp-card {
				padding: 16px 12px 14px;
			}

			.hp-logo-wrap {
				height: 88px;
			}

			.hp-logo-wrap img {
				max-height: 68px;
			}

			.hp-cta-box {
				padding: 28px 20px;
			}

			.hp-cta-box h3 {
				font-size: 20px;
			}
		}
	</style>
</head>

<body>
	<?php include('include/header.php') ?>

	<div class="page-content bg-white">
		<!-- Banner -->
		<div class="page-banner"
			style="background-image:url(<?= base_url('public') ?>/assets/images/banner/dct_banner.jpg);">
			<div class="container">
				<div class="page-banner-entry text-center">
					<h1 class="text-white">Our Hiring Partners</h1>
					<p class="text-white mt-3 lead opacity-8">Trusted IT companies and recruiters hiring talented
						engineers from DigiCoders Technologies</p>
				</div>
			</div>
		</div>

		<!-- Breadcrumb -->
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="<?= base_url() ?>">Home</a></li>
					<li><a href="<?= base_url('placement') ?>">Placements</a></li>
					<li>Our Hiring Partners</li>
				</ul>
			</div>
		</div>

		<!-- Hiring Partners Grid Section -->
		<section class="hp-section">
			<div class="container">
				<div class="hp-header-row">
					<div>
						<span class="hp-eyebrow">Campus &amp; Industry Placements</span>
						<h2 class="hp-heading">Companies Hiring DigiCoders Talent</h2>
						<p class="hp-subtext">We collaborate with leading software firms, product companies, and tech
							startups across India to place trained developers and IT professionals.</p>
					</div>

					<?php if (!empty($recruiters)): ?>
						<div class="hp-summary-pill">
							<i class="fa fa-building-o" aria-hidden="true"></i>
							<span><?= count($recruiters) ?>+ Active Hiring Partners</span>
						</div>
					<?php endif; ?>
				</div>

				<?php if (!empty($recruiters)): ?>
					<div class="hp-grid">
						<?php foreach ($recruiters as $recruiter): ?>
							<?php
							$company_name = !empty($recruiter->name) ? trim($recruiter->name) : 'Hiring Partner';
							$safe_name = htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8');
							$logo_file = !empty($recruiter->logo) ? trim($recruiter->logo) : '';
							$has_logo = ($logo_file !== '' && is_file(FCPATH . 'public/uploads/recruiters/' . $logo_file));

							// Build clean initials for missing-logo fallback
							$words = preg_split('/\s+/', preg_replace('/[^a-zA-Z0-9\s]/', ' ', $company_name));
							$initials = '';
							foreach ($words as $w) {
								if ($w !== '') {
									$initials .= strtoupper(substr($w, 0, 1));
									if (strlen($initials) >= 2) {
										break;
									}
								}
							}
							if ($initials === '') {
								$initials = 'HP';
							}
							?>
							<div class="hp-card">
								<div class="hp-logo-wrap">
									<?php if ($has_logo): ?>
										<img loading="lazy"
											src="<?= base_url('public/uploads/recruiters/' . rawurlencode($logo_file)) ?>"
											alt="<?= $safe_name ?>"
											onerror="this.style.display='none'; if (this.nextElementSibling) { this.nextElementSibling.style.display='flex'; }">
										<div class="hp-logo-fallback" style="display: none;" aria-hidden="true">
											<?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
										</div>
									<?php else: ?>
										<div class="hp-logo-fallback" title="<?= $safe_name ?>">
											<?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
										</div>
									<?php endif; ?>
								</div>
								<h3 class="hp-company-name" title="<?= $safe_name ?>"><?= $safe_name ?></h3>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else: ?>
					<div class="hp-empty-state">
						<div class="hp-empty-icon">
							<i class="fa fa-building-o" aria-hidden="true"></i>
						</div>
						<h3>No Hiring Partners Found Right Now</h3>
						<p>Our recruiter directory is currently being updated. Please check back soon or explore our recent
							student placement stories.</p>
						<div class="hp-cta-actions justify-content-center">
							<a href="<?= base_url('placement') ?>" class="hp-btn-accent">
								<i class="fa fa-trophy" aria-hidden="true"></i> View Placements
							</a>
							<a href="<?= base_url('contact') ?>" class="hp-btn-light"
								style="border: 1px solid var(--hp-border);">
								<i class="fa fa-envelope-o" aria-hidden="true"></i> Contact Us
							</a>
						</div>
					</div>
				<?php endif; ?>

				<!-- CTA Banner -->
				<div class="hp-cta-box">
					<div>
						<h3>Looking to Hire Skilled Tech Talent?</h3>
						<p>Partner with DigiCoders Technologies to recruit project-ready full-stack, mobile, and software
							developers.</p>
					</div>
					<div class="hp-cta-actions">
						<a href="<?= base_url('placement') ?>" class="hp-btn-light">
							<i class="fa fa-users" aria-hidden="true"></i> Explore Placements
						</a>
						<a href="<?= base_url('contact') ?>" class="hp-btn-accent">
							<i class="fa fa-handshake-o" aria-hidden="true"></i> Partner With Us
						</a>
					</div>
				</div>
			</div>
		</section>
	</div>

	<?php include('include/footer.php') ?>
	<?php include('include/jslinks.php') ?>
</body>

</html>
