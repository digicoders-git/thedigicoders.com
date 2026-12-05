<!DOCTYPE html>
<html lang="en">

<head>
	<title>Cookie Policy | DigiCoders Technologies Pvt. Ltd.</title>
	<meta name="description"
		content="Learn how DigiCoders Technologies Pvt. Ltd. (thedigicoders.com) uses cookies and similar technologies to improve website performance, security, and user experience.">
	<meta name="keywords"
		content="cookie policy, DigiCoders cookies, browser cookies, DigiCoders Technologies Pvt. Ltd.">
	<?php include('include/headerlinks.php') ?>
</head>

<body>
	<style>
		:root {
			--orange: #E76028;
			--blue: #006DAB;
			--dark: #111;
			--transition: all 0.3s ease;
		}

		body {
			font-family: 'Inter', sans-serif;
			color: #334155;
			line-height: 1.8;
		}

		h1, h2, h3, h4, h5, h6 {
			font-weight: 700;
			color: #000;
			letter-spacing: -0.5px;
			margin-top: 2rem;
			margin-bottom: 1rem;
		}

		.page-banner {
			height: 300px;
			display: flex;
			align-items: center;
			position: relative;
			background-size: cover;
			background-position: center;
			overflow: hidden;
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

		.page-banner h1 {
			font-size: 2.8rem;
			font-weight: 600;
			margin: 0;
			letter-spacing: -1px;
			text-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
		}

		.page-banner-entry {
			position: relative;
			z-index: 2;
			width: 100%;
		}

		.policy-container {
			padding: 80px 0;
			background-image: radial-gradient(#e2e8f0 0.5px, transparent 0.5px);
			background-size: 20px 20px;
		}

		.policy-card {
			background: #fff;
			padding: 50px;
			border-radius: 12px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
			border: 1px solid #f1f5f9;
		}

		.policy-card p {
			margin-bottom: 1.5rem;
			font-size: 1.05rem;
		}

		.policy-card ul {
			margin-bottom: 1.5rem;
			padding-left: 20px;
		}

		.policy-card ul li {
			margin-bottom: 0.5rem;
			list-style-type: disc;
		}

		@media (max-width: 768px) {
			.policy-card {
				padding: 30px 20px;
			}
			.page-banner h1 {
				font-size: 2rem;
			}
		}
	</style>

	<?php include('include/header.php') ?>

	<div class="page-content bg-white">
		<div class="page-banner" style="background-image:url(<?= base_url('public/assets/') ?>images/banner/dct_banner.jpg);">
			<div class="container">
				<div class="page-banner-entry text-center">
					<h1 class="text-white">Cookie Policy</h1>
					<p class="text-white mt-3 lead" style="opacity: 0.9; font-weight: 500;">How We Use Cookies to Improve Your Browsing Experience</p>
				</div>
			</div>
		</div>

		<section class="policy-container">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-12 col-md-12">
						<div class="policy-card">
							<div class="text-center mb-5">
								<h2 style="margin-top: 0; color: var(--blue);">Cookie Policy for DigiCoders Technologies Pvt. Ltd.</h2>
								<div style="width: 60px; height: 4px; background: var(--orange); margin: 20px auto;"></div>
							</div>

							<p>This Cookie Policy explains what cookies are, how <strong>thedigicoders.com</strong> uses them, and how you can manage your cookie preferences when visiting our website.</p>

							<h2>What Are Cookies?</h2>
							<p>Cookies are small text files stored on your browser or device when you visit a website. They help websites remember your session state, improve page loading speed, and deliver a smoother browsing experience.</p>

							<h2>Types of Cookies We Use</h2>
							<ul>
								<li><strong>Essential &amp; Security Cookies:</strong> Necessary for core site functionality, form security (CSRF protection), and session handling.</li>
								<li><strong>Performance &amp; Analytics Cookies:</strong> Help us understand visitor traffic patterns and optimize pages so we can serve faster and more relevant content.</li>
								<li><strong>Preference Cookies:</strong> Remember basic preferences such as notification or UI choices during your visits.</li>
							</ul>

							<h2>Managing or Disabling Cookies</h2>
							<p>You can control, clear, or disable cookies at any time through your web browser settings. Please note that disabling essential cookies may affect the operation of interactive forms or portal features on the website.</p>

							<h2>Contact Us</h2>
							<p>If you have any questions about our Cookie Policy, please reach out to us at <a href="mailto:info@thedigicoders.com">info@thedigicoders.com</a> or via our <a href="<?= base_url('contact') ?>">Contact Page</a>.</p>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>

	<?php include('include/footer.php') ?>
	<?php include('include/jslinks.php') ?>
</body>

</html>
