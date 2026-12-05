<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Success Stories | DigiCoders Technologies</title>
	<meta name="description"
		content="Watch real student Success Stories and video testimonials from DigiCoders Technologies. Discover how our training programs launch IT careers across India." />
	<meta name="keywords"
		content="DigiCoders Success Stories, Student Video Testimonials, IT Training Success Stories Lucknow, DigiCoders Placements" />
	<meta property="og:title" content="Success Stories | DigiCoders Technologies" />
	<meta property="og:description"
		content="Watch real student Success Stories and video testimonials from DigiCoders Technologies." />
	<meta property="og:url" content="<?= base_url('success-story') ?>" />
	<link rel="canonical" href="<?= base_url('success-story') ?>" />

	<?php include('include/headerlinks.php') ?>

	<style>
		:root {
			--ss-blue: #006DAB;
			--ss-orange: #E76028;
			--ss-navy: #0B2545;
			--ss-slate: #475569;
			--ss-border: #E2E8F0;
			--ss-bg: #F8FAFC;
		}

		/* Consistent Hero Banner */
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
			font-size: 1.25rem;
			font-weight: 400;
			margin-top: 12px;
			letter-spacing: 0.3px;
		}

		.ss-section {
			padding: 60px 0 75px;
			background: var(--ss-bg);
		}

		.ss-section-header {
			text-align: center;
			max-width: 720px;
			margin: 0 auto 40px;
		}

		.ss-eyebrow {
			display: inline-block;
			color: var(--ss-orange);
			font-size: 12px;
			font-weight: 700;
			letter-spacing: 1.6px;
			text-transform: uppercase;
			margin-bottom: 8px;
		}

		.ss-heading {
			font-size: 32px;
			font-weight: 700;
			color: var(--ss-navy);
			margin: 0 0 10px;
			line-height: 1.25;
		}

		.ss-subtext {
			color: var(--ss-slate);
			font-size: 15px;
			margin: 0;
			line-height: 1.6;
		}

		/* Grid Layout: 3 Desktop / 2 Tablet / 1 Mobile */
		.ss-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 24px;
		}

		.ss-card {
			background: #fff;
			border: 1px solid var(--ss-border);
			border-radius: 10px;
			overflow: hidden;
			box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
			display: flex;
			flex-direction: column;
			height: 100%;
			transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
		}

		.ss-card:hover {
			transform: translateY(-3px);
			border-color: rgba(0, 109, 171, 0.3);
			box-shadow: 0 12px 26px rgba(0, 109, 171, 0.1);
		}

		.ss-video-frame {
			position: relative;
			width: 100%;
			aspect-ratio: 16 / 9;
			background: #0F172A;
			overflow: hidden;
		}

		.ss-video-frame iframe {
			position: absolute;
			inset: 0;
			width: 100%;
			height: 100%;
			border: 0;
			display: block;
		}

		.ss-card-body {
			padding: 16px 18px 18px;
			display: flex;
			flex-direction: column;
			flex: 1;
		}

		.ss-card-title {
			font-size: 16px;
			font-weight: 600;
			color: var(--ss-navy);
			margin: 0;
			line-height: 1.4;
			word-break: break-word;
		}

		.ss-card-desc {
			margin: 8px 0 0;
			font-size: 13.5px;
			color: var(--ss-slate);
			line-height: 1.55;
			word-break: break-word;
		}

		.ss-empty-box {
			background: #fff;
			border: 1px dashed #CBD5E1;
			border-radius: 10px;
			padding: 55px 25px;
			text-align: center;
			max-width: 580px;
			margin: 10px auto;
		}

		.ss-empty-icon {
			width: 68px;
			height: 68px;
			border-radius: 50%;
			background: rgba(0, 109, 171, 0.08);
			color: var(--ss-blue);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 28px;
			margin-bottom: 16px;
		}

		.ss-empty-actions {
			display: flex;
			justify-content: center;
			flex-wrap: wrap;
			gap: 12px;
			margin-top: 20px;
		}

		.ss-btn-primary {
			background: var(--ss-blue);
			color: #fff !important;
			padding: 10px 22px;
			border-radius: 6px;
			font-size: 14px;
			font-weight: 600;
			text-decoration: none !important;
			display: inline-flex;
			align-items: center;
			gap: 8px;
		}

		.ss-btn-outline {
			background: #fff;
			color: var(--ss-navy) !important;
			border: 1px solid var(--ss-border);
			padding: 10px 22px;
			border-radius: 6px;
			font-size: 14px;
			font-weight: 600;
			text-decoration: none !important;
			display: inline-flex;
			align-items: center;
			gap: 8px;
		}

		@media (max-width: 991px) {
			.ss-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
				gap: 20px;
			}

			.ss-heading {
				font-size: 26px;
			}
		}

		@media (max-width: 767px) {
			.page-banner {
				height: 250px;
			}

			.page-banner h1 {
				font-size: 2rem;
			}

			.page-banner p {
				font-size: 1rem;
			}
		}

		@media (max-width: 575px) {
			.ss-section {
				padding: 45px 0 60px;
			}

			.ss-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
	</style>
</head>

<body>
	<?php include('include/header.php') ?>

	<div class="page-content bg-white">
		<!-- Hero Banner -->
		<div class="page-banner"
			style="background-image:url(<?= base_url('public') ?>/assets/images/banner/dct_banner.jpg);">
			<div class="container">
				<div class="page-banner-entry text-center">
					<h1 class="text-white">Student Success Stories</h1>
					<p class="text-white mt-3 lead opacity-8">Hear directly from our trained students about their hands-on learning, live projects, and career breakthroughs.</p>
				</div>
			</div>
		</div>

		<!-- Breadcrumb -->
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="<?= base_url() ?>">Home</a></li>
					<li>Trainings</li>
					<li>Success Story</li>
				</ul>
			</div>
		</div>

		<!-- Success Stories Video Grid -->
		<section class="ss-section">
			<div class="container">
				<?php if (!empty($stories)): ?>
					<div class="ss-grid">
						<?php foreach ($stories as $story): ?>
							<?php
							$vid = preg_match('/^[A-Za-z0-9_-]{11}$/', (string) ($story->youtube_video_id ?? ''))
								? $story->youtube_video_id
								: '';
							if ($vid === '') {
								continue;
							}
							$embed_src = 'https://www.youtube.com/embed/' . rawurlencode($vid) . '?rel=0';
							$title_txt = trim((string) ($story->title ?? ''));
							$desc_txt = trim((string) ($story->description ?? ''));
							$iframe_title = ($title_txt !== '') ? $title_txt : 'DigiCoders Student Success Story';
							?>
							<article class="ss-card">
								<div class="ss-video-frame">
									<iframe
										src="<?= htmlspecialchars($embed_src, ENT_QUOTES, 'UTF-8') ?>"
										title="<?= htmlspecialchars($iframe_title, ENT_QUOTES, 'UTF-8') ?>"
										loading="lazy"
										frameborder="0"
										allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
										referrerpolicy="strict-origin-when-cross-origin"
										allowfullscreen></iframe>
								</div>
								<?php if ($title_txt !== '' || $desc_txt !== ''): ?>
									<div class="ss-card-body">
										<?php if ($title_txt !== ''): ?>
											<h3 class="ss-card-title"><?= htmlspecialchars($title_txt, ENT_QUOTES, 'UTF-8') ?></h3>
										<?php endif; ?>
										<?php if ($desc_txt !== ''): ?>
											<p class="ss-card-desc"><?= htmlspecialchars($desc_txt, ENT_QUOTES, 'UTF-8') ?></p>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				<?php else: ?>
					<div class="ss-empty-box">
						<div class="ss-empty-icon">
							<i class="fa fa-play-circle-o" aria-hidden="true"></i>
						</div>
						<h3 style="color: var(--ss-navy); font-weight: 700;">Success Stories Coming Soon</h3>
						<p class="text-muted mb-0">We are preparing student video stories right now. Meanwhile, explore our student placements and written reviews.</p>
						<div class="ss-empty-actions">
							<a href="<?= base_url('placement') ?>" class="ss-btn-primary">
								<i class="fa fa-trophy" aria-hidden="true"></i> View Placements
							</a>
							<a href="<?= base_url('reviews') ?>" class="ss-btn-outline">
								<i class="fa fa-comments-o" aria-hidden="true"></i> Student Reviews
							</a>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<?php include('include/footer.php') ?>
	<?php include('include/jslinks.php') ?>
</body>

</html>
