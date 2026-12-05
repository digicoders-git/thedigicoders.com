<?php
if (empty($row) || !is_object($row)) {
	return;
}

if (!isset($placement_model) || !is_object($placement_model)) {
	$CI_card = &get_instance();
	$CI_card->load->model('Placement_model');
	$placement_model = $CI_card->Placement_model;
}

$has_structured = !empty(trim((string) ($row->student_name ?? '')));
$student_name = trim((string) ($row->student_name ?? ''));
$college_name = trim((string) ($row->college_name ?? ''));
$company_name = trim((string) ($row->company_name ?? ''));
$company_logo = trim((string) ($row->company_logo ?? ''));
$year_val = !empty($row->placement_year) ? (int) $row->placement_year : null;
$photo_file = trim((string) ($row->photo ?? ''));
$has_photo = ($photo_file !== '' && is_file(FCPATH . 'public/uploads/placement/' . $photo_file));
$has_logo = ($company_logo !== '' && is_file(FCPATH . 'public/uploads/recruiters/' . $company_logo));
$pkg = $placement_model->format_package_info($row);

// Student initials for missing photo fallback
$s_initials = 'DC';
if ($student_name !== '') {
	$parts = preg_split('/\s+/', preg_replace('/[^a-zA-Z0-9\s]/', ' ', $student_name));
	$tmp = '';
	foreach ($parts as $p) {
		if ($p !== '') {
			$tmp .= strtoupper(substr($p, 0, 1));
			if (strlen($tmp) >= 2) break;
		}
	}
	if ($tmp !== '') $s_initials = $tmp;
}

// Company initials for missing logo fallback
$c_initials = 'CO';
if ($company_name !== '') {
	$parts = preg_split('/\s+/', preg_replace('/[^a-zA-Z0-9\s]/', ' ', $company_name));
	$tmp = '';
	foreach ($parts as $p) {
		if ($p !== '') {
			$tmp .= strtoupper(substr($p, 0, 1));
			if (strlen($tmp) >= 2) break;
		}
	}
	if ($tmp !== '') $c_initials = $tmp;
}
?>
<article class="pl-card">
	<div class="pl-card-ribbon-bl" aria-hidden="true"></div>
	<?php if (!empty($pkg['show'])): ?>
		<div class="pl-pkg-ribbon" title="<?= htmlspecialchars($pkg['text'], ENT_QUOTES, 'UTF-8') ?>">
			<?= htmlspecialchars($pkg['text'], ENT_QUOTES, 'UTF-8') ?>
		</div>
	<?php endif; ?>
	<div class="pl-card-inner">
		<?php if ($has_structured): ?>
			<!-- Student Header -->
			<div class="pl-student-top">
				<div class="pl-student-photo-box">
					<?php if ($has_photo): ?>
						<img loading="lazy"
							src="<?= base_url('public/uploads/placement/' . rawurlencode($photo_file)) ?>"
							alt="<?= htmlspecialchars($student_name, ENT_QUOTES, 'UTF-8') ?>"
							onerror="this.style.display='none'; if(this.nextElementSibling){this.nextElementSibling.style.display='flex';}">
						<div class="pl-student-fallback" style="display:none;"><?= htmlspecialchars($s_initials, ENT_QUOTES, 'UTF-8') ?></div>
					<?php else: ?>
						<div class="pl-student-fallback"><?= htmlspecialchars($s_initials, ENT_QUOTES, 'UTF-8') ?></div>
					<?php endif; ?>
				</div>

				<div class="pl-student-meta">
					<h3 class="pl-student-name" title="<?= htmlspecialchars($student_name, ENT_QUOTES, 'UTF-8') ?>">
						<?= htmlspecialchars($student_name, ENT_QUOTES, 'UTF-8') ?>
					</h3>
					<?php if (!empty($row->job_role)): ?>
						<div style="font-size: 11.5px; font-weight: 700; color: #006DAB; margin-bottom: 3px; line-height: 1.25;">
							<?= htmlspecialchars((string) $row->job_role, ENT_QUOTES, 'UTF-8') ?>
						</div>
					<?php endif; ?>
					<div class="pl-college-row">
						<i class="fa fa-graduation-cap" aria-hidden="true"></i>
						<span class="pl-college-text" title="<?= htmlspecialchars($college_name ?: 'DigiCoders Alumni', ENT_QUOTES, 'UTF-8') ?>">
							<?= htmlspecialchars($college_name !== '' ? $college_name : 'DigiCoders Alumni', ENT_QUOTES, 'UTF-8') ?>
						</span>
					</div>
				</div>
			</div>

			<div class="pl-divider">
				<span>Placement</span>
			</div>

			<!-- Recruiter Row -->
			<div class="pl-recruiter-row">
				<div class="pl-company-logo-box">
					<?php if ($has_logo): ?>
						<img loading="lazy"
							src="<?= base_url('public/uploads/recruiters/' . rawurlencode($company_logo)) ?>"
							alt="<?= htmlspecialchars($company_name ?: 'Hiring Partner', ENT_QUOTES, 'UTF-8') ?>"
							onerror="this.style.display='none'; if(this.nextElementSibling){this.nextElementSibling.style.display='inline-block';}">
						<span class="pl-company-logo-fallback" style="display:none;"><?= htmlspecialchars($c_initials, ENT_QUOTES, 'UTF-8') ?></span>
					<?php else: ?>
						<span class="pl-company-logo-fallback"><?= htmlspecialchars($c_initials, ENT_QUOTES, 'UTF-8') ?></span>
					<?php endif; ?>
				</div>
				<div class="pl-company-name-box">
					<span class="pl-company-name" title="<?= htmlspecialchars($company_name ?: 'Hiring Partner', ENT_QUOTES, 'UTF-8') ?>">
						<?= htmlspecialchars($company_name !== '' ? $company_name : 'Hiring Partner', ENT_QUOTES, 'UTF-8') ?>
					</span>
				</div>
			</div>

			<!-- Footer Row (Batch Year + Placed Badge) -->
			<div class="pl-bottom-row">
				<span class="pl-meta-chip">
					<i class="fa fa-calendar" aria-hidden="true"></i> Batch <?= $year_val ? (int) $year_val : date('Y') ?>
				</span>

				<span class="pl-placed-badge">
					<i class="fa fa-check-circle" aria-hidden="true"></i> Placed
				</span>
			</div>
		<?php else: ?>
			<!-- Migrated Pre-Upgrade Record View -->
			<div class="pl-legacy-stage">
				<?php if ($has_photo): ?>
					<img loading="lazy"
						src="<?= base_url('public/uploads/placement/' . rawurlencode($photo_file)) ?>"
						alt="<?= htmlspecialchars($row->alt_text ?: 'DigiCoders Placement Success Story', ENT_QUOTES, 'UTF-8') ?>"
						onerror="this.style.display='none'; if(this.nextElementSibling){this.nextElementSibling.style.display='flex';}">
					<div class="pl-student-fallback" style="display:none; width:100px; height:100px;">DC</div>
				<?php else: ?>
					<div class="pl-student-fallback" style="width:100px; height:100px;">DC</div>
				<?php endif; ?>
			</div>
			<?php if ($company_name !== ''): ?>
				<div class="pl-recruiter-row mt-3">
					<div class="pl-company-logo-box">
						<?php if ($has_logo): ?>
							<img loading="lazy"
								src="<?= base_url('public/uploads/recruiters/' . rawurlencode($company_logo)) ?>"
								alt="<?= htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8') ?>">
						<?php else: ?>
							<span class="pl-company-logo-fallback"><?= htmlspecialchars($c_initials, ENT_QUOTES, 'UTF-8') ?></span>
						<?php endif; ?>
					</div>
					<div class="pl-company-name-box">
						<span class="pl-company-name"><?= htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8') ?></span>
					</div>
				</div>
			<?php else: ?>
				<div class="pl-legacy-caption">
					<?= htmlspecialchars($row->title ?: 'Placed DigiCoders Student', ENT_QUOTES, 'UTF-8') ?>
				</div>
			<?php endif; ?>
			<div class="pl-bottom-row">
				<?php if ($year_val): ?>
					<span class="pl-meta-chip">
						<i class="fa fa-calendar" aria-hidden="true"></i> Batch <?= (int) $year_val ?>
					</span>
				<?php else: ?>
					<span></span>
				<?php endif; ?>
				<span class="pl-placed-badge">
					<i class="fa fa-check-circle" aria-hidden="true"></i> Placed
				</span>
			</div>
		<?php endif; ?>
	</div>
</article>
