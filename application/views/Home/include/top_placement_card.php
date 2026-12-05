<?php
if (empty($row) || !is_object($row)) {
	return;
}

if (!isset($placement_model) || !is_object($placement_model)) {
	$CI_tpc = &get_instance();
	$CI_tpc->load->model('Placement_model');
	$placement_model = $CI_tpc->Placement_model;
}

if (!defined('DG_TOP_PL_CARD_STYLES')) {
	define('DG_TOP_PL_CARD_STYLES', true);
	?>
	<style>
		.top-pl-section {
			background:
				radial-gradient(circle at 12% 18%, rgba(245, 158, 11, 0.08) 0%, transparent 42%),
				radial-gradient(circle at 88% 80%, rgba(0, 109, 171, 0.09) 0%, transparent 45%),
				#f4f7fb;
			padding: 20px 0 48px !important;
		}

		.top-pl-heading-badge {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: linear-gradient(135deg, rgba(245, 158, 11, 0.14), rgba(231, 96, 40, 0.12));
			border: 1px solid rgba(245, 158, 11, 0.35);
			color: #b45309;
			font-size: 11.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.9px;
			padding: 5px 15px;
			border-radius: 50px;
			margin-bottom: 8px;
		}

		.top-pl-card {
			position: relative;
			background:
				radial-gradient(circle at 50% 25%, #ffffff 0%, #f3f7fe 68%, #e6effc 100%);
			border: 1.5px solid rgba(212, 160, 23, 0.45);
			border-radius: 14px;
			padding: 22px 16px 16px;
			box-shadow: 0 14px 34px rgba(11, 37, 69, 0.11), inset 0 1px 0 rgba(255, 255, 255, 0.95);
			overflow: hidden;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			height: 100%;
			width: 100%;
			text-align: left;
			transition: box-shadow 0.28s ease, border-color 0.28s ease;
		}

		.top-pl-card:hover {
			border-color: #d97706;
			box-shadow: 0 18px 38px rgba(11, 37, 69, 0.16);
		}

		/* Royal Blue & Gold Corner Waves */
		.top-pl-corner-tl {
			position: absolute;
			top: -24px;
			left: -24px;
			width: 95px;
			height: 95px;
			border-radius: 50%;
			background: linear-gradient(135deg, #06285c 0%, #0b4696 100%);
			border: 3px solid #eab308;
			opacity: 0.16;
			pointer-events: none;
		}

		.top-pl-corner-br {
			position: absolute;
			bottom: -30px;
			right: -30px;
			width: 110px;
			height: 110px;
			border-radius: 50%;
			background: linear-gradient(135deg, #0b4696 0%, #06285c 100%);
			border: 3px solid #eab308;
			opacity: 0.14;
			pointer-events: none;
		}

		/* Top-left slanted Navy-Gold Package Ribbon */
		.top-pl-pkg-ribbon {
			position: absolute;
			top: 12px;
			left: -34px;
			width: 120px;
			padding: 3px 0;
			transform: rotate(-42deg);
			background: linear-gradient(135deg, #06285c 0%, #0c4a9e 100%);
			border-top: 1.5px solid #fbbf24;
			border-bottom: 1.5px solid #fbbf24;
			color: #ffffff;
			font-size: 10.5px;
			font-weight: 700;
			text-align: center;
			letter-spacing: 0.3px;
			box-shadow: 0 4px 10px rgba(6, 40, 92, 0.28);
			z-index: 4;
			pointer-events: none;
		}

		/* Top-right Trophy + Rank Badge */
		.top-pl-trophy-badge {
			position: absolute;
			top: 10px;
			right: 12px;
			display: inline-flex;
			align-items: center;
			gap: 5px;
			background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
			border: 1.5px solid #d97706;
			color: #92400e;
			font-size: 11px;
			font-weight: 800;
			padding: 3px 10px;
			border-radius: 50px;
			box-shadow: 0 3px 8px rgba(217, 119, 6, 0.2);
			z-index: 4;
		}

		.top-pl-trophy-badge i {
			color: #d97706;
		}

		/* Main Student Header (Photo Left + Info Right) */
		.top-pl-hero-row {
			display: flex;
			align-items: center;
			gap: 14px;
			margin-top: 14px;
			position: relative;
			z-index: 2;
		}

		.top-pl-photo-wrap {
			position: relative;
			width: 104px;
			flex-shrink: 0;
			display: flex;
			flex-direction: column;
			align-items: center;
		}

		.top-pl-photo-ring {
			width: 100px;
			height: 100px;
			border-radius: 50%;
			padding: 3px;
			background: linear-gradient(135deg, #fbbf24 0%, #d97706 50%, #f59e0b 100%);
			box-shadow: 0 6px 18px rgba(217, 119, 6, 0.28);
		}

		.top-pl-photo-inner {
			width: 100%;
			height: 100%;
			border-radius: 50%;
			overflow: hidden;
			background: #ffffff;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		.top-pl-photo-inner img {
			width: 100% !important;
			height: 100% !important;
			object-fit: contain !important;
			border-radius: 50% !important;
			display: block;
		}

		.top-pl-initials {
			font-size: 24px;
			font-weight: 700;
			color: #06285c;
		}

		.top-pl-ribbon-tag {
			margin-top: -12px;
			background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
			color: #ffffff;
			font-size: 10px;
			font-weight: 700;
			padding: 2px 11px;
			border-radius: 4px;
			border: 1px solid #fde68a;
			box-shadow: 0 3px 8px rgba(0, 0, 0, 0.18);
			letter-spacing: 0.4px;
			text-transform: uppercase;
			z-index: 3;
		}

		.top-pl-meta {
			flex: 1;
			min-width: 0;
			padding-top: 6px;
		}

		.top-pl-name {
			color: #06285c;
			font-size: 16.5px;
			font-weight: 700;
			margin: 0 0 4px;
			line-height: 1.25;
			word-break: break-word;
		}

		.top-pl-star-line {
			display: flex;
			align-items: center;
			gap: 6px;
			margin: 4px 0 6px;
		}

		.top-pl-star-line::before,
		.top-pl-star-line::after {
			content: '';
			flex: 1;
			height: 1px;
			background: linear-gradient(90deg, rgba(217, 119, 6, 0.45), transparent);
		}

		.top-pl-star-line i {
			color: #eab308;
			font-size: 11px;
		}

		.top-pl-college {
			color: #334155;
			font-size: 12px;
			line-height: 1.38;
			display: flex;
			align-items: flex-start;
			gap: 5px;
		}

		.top-pl-college i {
			color: #0b4696;
			margin-top: 2px;
			flex-shrink: 0;
		}

		/* Placement Divider */
		.top-pl-divider {
			display: flex;
			align-items: center;
			gap: 8px;
			margin: 14px 0 10px;
			position: relative;
			z-index: 2;
		}

		.top-pl-divider::before,
		.top-pl-divider::after {
			content: '';
			flex: 1;
			height: 1px;
			background: linear-gradient(90deg, transparent, rgba(217, 119, 6, 0.55), transparent);
		}

		.top-pl-divider span {
			font-size: 10.5px;
			font-weight: 700;
			letter-spacing: 2px;
			text-transform: uppercase;
			color: #06285c;
		}

		/* Recruiter + Placed Row */
		.top-pl-recruiter-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			position: relative;
			z-index: 2;
		}

		.top-pl-company-wrap {
			display: flex;
			align-items: center;
			gap: 8px;
			min-width: 0;
			flex: 1;
		}

		.top-pl-logo-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 6px;
			padding: 3px 6px;
			height: 36px;
			max-width: 78px;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}

		.top-pl-logo-box img {
			max-width: 66px !important;
			max-height: 28px !important;
			width: auto !important;
			height: auto !important;
			object-fit: contain !important;
			display: block;
		}

		.top-pl-company {
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
			line-height: 1.3;
			word-break: break-word;
		}

		.top-pl-placed-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
			border: 1px solid #16a34a;
			color: #15803d;
			font-size: 11.5px;
			font-weight: 700;
			padding: 4px 12px;
			border-radius: 50px;
			flex-shrink: 0;
		}

		/* Bottom Footer: Batch Year + Placed Badge */
		.top-pl-footer {
			margin-top: auto;
			padding-top: 12px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			position: relative;
			z-index: 2;
		}

		.top-pl-batch-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: linear-gradient(135deg, #fef9c3 0%, #fde68a 100%);
			border: 1px solid #d97706;
			color: #78350f;
			font-size: 11.5px;
			font-weight: 700;
			padding: 4px 12px;
			border-radius: 50px;
		}

		.top-pl-batch-pill i {
			color: #d97706;
		}
	</style>
	<?php
}

$student_name = trim((string) ($row->student_name ?? ''));
$college_name = trim((string) ($row->college_name ?? ''));
$company_name = trim((string) ($row->company_name ?? ''));
$company_logo = trim((string) ($row->company_logo ?? ''));
$year_val = !empty($row->placement_year) ? (int) $row->placement_year : date('Y');
$photo_file = trim((string) ($row->photo ?? ''));
$has_photo = ($photo_file !== '' && is_file(FCPATH . 'public/uploads/placement/' . $photo_file));
$has_logo = ($company_logo !== '' && is_file(FCPATH . 'public/uploads/recruiters/' . $company_logo));
$pkg = $placement_model->format_package_info($row);
$rank_num = isset($rank) ? (int) $rank : 1;

$s_initials = 'DC';
if ($student_name !== '') {
	$parts = preg_split('/\s+/', preg_replace('/[^a-zA-Z0-9\s]/', ' ', $student_name));
	$tmp = '';
	foreach ($parts as $p) {
		if ($p !== '') {
			$tmp .= strtoupper(substr($p, 0, 1));
			if (strlen($tmp) >= 2)
				break;
		}
	}
	if ($tmp !== '')
		$s_initials = $tmp;
}
?>
<article class="top-pl-card">
	<div class="top-pl-corner-tl" aria-hidden="true"></div>
	<div class="top-pl-corner-br" aria-hidden="true"></div>

	<?php if (!empty($pkg['show'])): ?>
		<div class="top-pl-pkg-ribbon">
			<?= htmlspecialchars($pkg['text'], ENT_QUOTES, 'UTF-8') ?>
		</div>
	<?php endif; ?>

	<div class="top-pl-trophy-badge">
		<i class="fa fa-trophy" aria-hidden="true"></i> #<?= $rank_num ?>
	</div>

	<div class="top-pl-hero-row">
		<div class="top-pl-photo-wrap">
			<div class="top-pl-photo-ring">
				<div class="top-pl-photo-inner">
					<?php if ($has_photo): ?>
						<img loading="lazy" src="<?= base_url('public/uploads/placement/' . rawurlencode($photo_file)) ?>"
							alt="<?= htmlspecialchars($student_name ?: 'Top Placed Student', ENT_QUOTES, 'UTF-8') ?>"
							onerror="this.style.display='none'; if(this.nextElementSibling){this.nextElementSibling.style.display='block';}">
						<span class="top-pl-initials"
							style="display:none;"><?= htmlspecialchars($s_initials, ENT_QUOTES, 'UTF-8') ?></span>
					<?php else: ?>
						<span class="top-pl-initials"><?= htmlspecialchars($s_initials, ENT_QUOTES, 'UTF-8') ?></span>
					<?php endif; ?>
				</div>
			</div>
			<span class="top-pl-ribbon-tag"><i class="fa fa-star" aria-hidden="true"></i> Top 10</span>
		</div>

		<div class="top-pl-meta">
			<h4 class="top-pl-name">

				<?= htmlspecialchars($student_name !== '' ? $student_name : ($row->title ?: 'DigiCoders Achiever'), ENT_QUOTES, 'UTF-8') ?>
			</h4>
			<?php if (!empty($row->job_role)): ?>
				<div style="font-size: 11.5px; font-weight: 700; color: #006DAB; margin-bottom: 2px;">
					<?= htmlspecialchars((string) $row->job_role, ENT_QUOTES, 'UTF-8') ?>
				</div>
			<?php endif; ?>
			<div class="top-pl-star-line"><i class="fa fa-star" aria-hidden="true"></i></div>
			<div class="top-pl-college">
				<i class="fa fa-graduation-cap" aria-hidden="true"></i>
				<span><?= htmlspecialchars($college_name !== '' ? $college_name : 'DigiCoders Alumni', ENT_QUOTES, 'UTF-8') ?></span>
			</div>
		</div>
	</div>

	<div class="top-pl-divider">
		<span>Placement</span>
	</div>

	<div class="top-pl-recruiter-row">
		<div class="top-pl-company-wrap">
			<?php if ($has_logo): ?>
				<div class="top-pl-logo-box">
					<img loading="lazy" src="<?= base_url('public/uploads/recruiters/' . rawurlencode($company_logo)) ?>"
						alt="<?= htmlspecialchars($company_name ?: 'Recruiter', ENT_QUOTES, 'UTF-8') ?>">
				</div>
			<?php endif; ?>
			<span
				class="top-pl-company"><?= htmlspecialchars($company_name !== '' ? $company_name : 'Top Hiring Partner', ENT_QUOTES, 'UTF-8') ?></span>
		</div>
	</div>

	<div class="top-pl-footer">
		<span class="top-pl-batch-pill"><i class="fa fa-briefcase" aria-hidden="true"></i> Batch <?= $year_val ?></span>
		<span class="top-pl-placed-pill"><i class="fa fa-check-circle" aria-hidden="true"></i> Placed</span>
	</div>
</article>