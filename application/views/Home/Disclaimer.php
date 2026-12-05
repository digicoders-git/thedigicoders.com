<!DOCTYPE html>
<html lang="en">

<head>
	<title>Disclaimer | DigiCoders Technologies Pvt. Ltd.</title>
	<meta name="description"
		content="Read the official Website Disclaimer for DigiCoders Technologies Pvt. Ltd. (thedigicoders.com) covering training information, placement assistance, and external links.">
	<meta name="keywords"
		content="disclaimer, DigiCoders disclaimer, training disclaimer, DigiCoders Technologies Pvt. Ltd.">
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
					<h1 class="text-white">Disclaimer</h1>
					<p class="text-white mt-3 lead" style="opacity: 0.9; font-weight: 500;">Important Legal Information &amp; Terms of Website Use</p>
				</div>
			</div>
		</div>

		<section class="policy-container">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-12 col-md-12">
						<div class="policy-card">
							<div class="text-center mb-5">
								<h2 style="margin-top: 0; color: var(--blue);">Disclaimer for DigiCoders Technologies Pvt. Ltd.</h2>
								<div style="width: 60px; height: 4px; background: var(--orange); margin: 20px auto;"></div>
							</div>

							<p>The information provided by DigiCoders Technologies Pvt. Ltd. ("we", "us", or "our") on <strong>thedigicoders.com</strong> is for general educational and informational purposes only. All information on the website is provided in good faith; however, we make no representation or warranty of any kind, express or implied, regarding the accuracy, adequacy, validity, reliability, availability, or completeness of any information on the site.</p>

							<h2>Training &amp; Course Curriculum</h2>
							<p>Course syllabi, batch schedules, durations, fees, and training formats (offline/online) displayed on the website are subject to periodic updates in line with industry standards. Enrolled students are governed by the active curriculum and program guidelines provided at the time of registration.</p>

							<h2>Placement Assistance</h2>
							<p>While DigiCoders provides dedicated career guidance, interview preparation, and placement assistance, job placement outcomes depend on individual student performance, technical skill acquisition, attendance, and recruiter hiring criteria.</p>

							<h2>External Links Disclaimer</h2>
							<p>The website may contain links to external websites or third-party platforms (such as our development portal, student portals, payment gateways, or social media channels). We do not warrant, endorse, guarantee, or assume responsibility for the accuracy or reliability of any information offered by third-party websites linked through the site.</p>

							<h2>Contact Us</h2>
							<p>If you require any more information or have any questions about our site's disclaimer, please feel free to contact us at <a href="mailto:info@thedigicoders.com">info@thedigicoders.com</a> or visit our <a href="<?= base_url('contact') ?>">Contact Page</a>.</p>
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
