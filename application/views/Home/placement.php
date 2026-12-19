<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Our Placements | Student Placement Success - DigiCoders Technologies</title>
	<meta name="description"
		content="Celebrating our talented students who have successfully started their careers with leading IT companies through DigiCoders Technologies.">
	<meta property="og:title" content="Our Placements | Student Placement Success - DigiCoders Technologies" />
	<meta property="og:description"
		content="Explore verified student placement records, hiring companies, batch years, and packages at DigiCoders Technologies." />
	<link rel="canonical" href="<?= base_url('placement') ?>" />

	<?php include('include/headerlinks.php') ?>
	<?php include(APPPATH . 'views/Home/include/placement_card_styles.php'); ?>

	<style>
		:root {
			--pl-orange: #E76028;
			--pl-green: #00964C;
			--pl-blue: #006DAB;
			--pl-navy: #0B2545;
			--pl-slate: #475569;
			--pl-border: #E2E8F0;
			--pl-surface: #FFFFFF;
			--pl-bg: #EEF4FB;
		}

		.placement-showcase-wrap {
			background:
				radial-gradient(circle at 12% 20%, rgba(0, 109, 171, 0.12) 0%, transparent 42%),
				radial-gradient(circle at 88% 28%, rgba(231, 96, 40, 0.10) 0%, transparent 40%),
				radial-gradient(circle at 50% 82%, rgba(0, 150, 76, 0.09) 0%, transparent 45%),
				var(--pl-bg);
			padding-bottom: 65px;
		}

		/* Standard Site Hero Banner matching Contact/About/HiringPartners */
		.page-banner {
			height: 280px !important;
			display: flex !important;
			align-items: center !important;
			justify-content: center !important;
			position: relative;
			background-size: cover;
			background-position: center;
			overflow: hidden;
			border-radius: 0;
			margin-bottom: 0;
			padding: 20px 16px !important;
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
			margin: 0 !important;
			padding: 0 !important;
			display: block !important;
			width: 100% !important;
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

		/* Filter & Sort Toolbar (Single-Row Responsive Layout) */
		.pl-toolbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			margin-top: 32px;
			margin-bottom: 24px;
		}

		.pl-toolbar-left {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 10px;
			flex: 1 1 auto;
			min-width: 0;
		}

		.pl-search-form {
			display: flex;
			align-items: center;
			background: rgba(255, 255, 255, 0.92);
			border: 1px solid rgba(203, 213, 225, 0.85);
			border-radius: 6px;
			padding: 2px 4px 2px 11px;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
			min-width: 240px;
			max-width: 375px;
			flex: 1 1 355px;
			height: 36px;
			margin-left: auto;
		}

		.pl-search-form:focus-within {
			border-color: var(--pl-blue);
			box-shadow: 0 0 0 3px rgba(0, 109, 171, 0.12);
		}

		.pl-search-input {
			border: none !important;
			outline: none !important;
			box-shadow: none !important;
			background: transparent !important;
			font-size: 13px;
			color: var(--pl-navy);
			width: 100%;
			padding: 5px 6px 5px 0;
		}

		.pl-search-btn {
			border: none;
			background: var(--pl-blue);
			color: #fff;
			border-radius: 6px;
			padding: 5px 10px;
			font-size: 12.5px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			transition: background 0.2s ease;
		}

		.pl-search-btn:hover {
			background: #00588a;
		}

		.pl-search-clear {
			color: #64748b;
			font-size: 14px;
			padding: 0 6px;
			text-decoration: none !important;
			line-height: 1;
		}

		.pl-search-clear:hover {
			color: #ef4444;
		}

		.pl-year-filters {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 8px;
		}

		.pl-filter-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 13px;
			border-radius: 6px;
			font-size: 13px;
			font-weight: 500;
			text-decoration: none !important;
			background: rgba(255, 255, 255, 0.82);
			backdrop-filter: blur(10px);
			-webkit-backdrop-filter: blur(10px);
			color: var(--pl-navy);
			border: 1px solid rgba(203, 213, 225, 0.75);
			transition: all 0.2s ease;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
		}

		.pl-filter-pill:hover {
			border-color: rgba(0, 109, 171, 0.45);
			color: var(--pl-blue);
			background: rgba(255, 255, 255, 0.96);
			transform: translateY(-1px);
		}

		.pl-filter-pill.active-all {
			background: linear-gradient(90deg, #E76028 0%, #F07B3F 100%);
			color: #fff !important;
			border-color: transparent;
			box-shadow: 0 4px 12px rgba(231, 96, 40, 0.25);
		}

		.pl-filter-pill.active-year {
			background: var(--pl-blue);
			color: #fff !important;
			border-color: transparent;
			box-shadow: 0 4px 12px rgba(0, 109, 171, 0.25);
		}

		.pl-filter-pill.active-top {
			background: linear-gradient(135deg, #006DAB, #0B2545);
			color: #fff !important;
			border-color: transparent;
			box-shadow: 0 4px 12px rgba(0, 109, 171, 0.28);
		}

		.pl-sort-wrap,
		.pl-year-wrap {
			display: inline-flex;
			align-items: center;
			background: transparent;
			border: none;
			padding: 0;
			margin: 0;
			box-shadow: none;
		}

		.pl-sort-wrap {
			margin-left: auto;
			flex-shrink: 0;
		}

		select.pl-sort-select,
		.bootstrap-select.pl-sort-select > .dropdown-toggle,
		select.pl-year-select,
		.bootstrap-select.pl-year-select > .dropdown-toggle {
			border: 1px solid rgba(203, 213, 225, 0.85) !important;
			outline: none !important;
			background: rgba(255, 255, 255, 0.90) !important;
			border-radius: 6px !important;
			font-size: 13px !important;
			font-weight: 500 !important;
			color: var(--pl-navy) !important;
			padding: 6px 28px 6px 12px !important;
			height: 36px !important;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
			cursor: pointer;
		}

		.bootstrap-select.pl-sort-select,
		.bootstrap-select.pl-year-select {
			border: none !important;
			background: transparent !important;
			padding: 0 !important;
			box-shadow: none !important;
			width: auto !important;
			min-width: 145px;
		}

		.bootstrap-select.pl-year-select {
			min-width: 120px;
		}

		.bootstrap-select.pl-sort-select .dropdown-menu,
		.bootstrap-select.pl-year-select .dropdown-menu {
			border-radius: 6px !important;
			font-size: 13px !important;
		}

		/* Glassmorphism Placement Cards Grid (4 per row on Laptop/Desktop) */
		.pl-cards-grid {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 18px;
		}

		/* Card styles loaded from include/placement_card_styles.php */

		/* Bottom Summary & Pagination Bar */
		.pl-footer-bar {
			margin-top: 38px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
			gap: 18px;
		}

		.pl-total-pill {
			background: rgba(255, 255, 255, 0.78);
			backdrop-filter: blur(12px);
			-webkit-backdrop-filter: blur(12px);
			border: 1.5px solid rgba(255, 255, 255, 0.92);
			border-radius: 6px;
			padding: 8px 16px;
			display: inline-flex;
			align-items: center;
			gap: 8px;
			box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
			font-size: 14px;
			font-weight: 600;
			color: var(--pl-navy);
			margin: 0 auto;
		}

		.pl-total-pill i {
			color: var(--pl-blue);
			font-size: 16px;
		}

		.pl-total-pill span.pl-count-accent {
			color: var(--pl-orange);
			font-weight: 700;
		}

		.pl-pagination {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
			margin: 0 auto;
		}

		.pl-page-btn {
			min-width: 38px;
			height: 38px;
			padding: 0 11px;
			border-radius: 50%;
			border: 1px solid rgba(255, 255, 255, 0.9);
			background: rgba(255, 255, 255, 0.75);
			backdrop-filter: blur(8px);
			color: var(--pl-navy);
			font-size: 14px;
			font-weight: 600;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			text-decoration: none !important;
			transition: all 0.2s ease;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
		}

		.pl-page-btn:hover {
			border-color: var(--pl-blue);
			color: var(--pl-blue);
		}

		.pl-page-btn.active {
			background: var(--pl-blue);
			border-color: var(--pl-blue);
			color: #fff !important;
			box-shadow: 0 4px 12px rgba(0, 109, 171, 0.28);
		}

		.pl-page-btn.disabled {
			opacity: 0.45;
			pointer-events: none;
		}

		.pl-empty-box {
			background: rgba(255, 255, 255, 0.78);
			backdrop-filter: blur(14px);
			border: 1.5px dashed rgba(148, 163, 184, 0.6);
			border-radius: 18px;
			padding: 55px 25px;
			text-align: center;
			max-width: 580px;
			margin: 20px auto;
		}

		.pl-empty-box i {
			font-size: 38px;
			color: var(--pl-blue);
			margin-bottom: 14px;
		}

		@media (max-width: 1099px) {
			.pl-cards-grid {
				grid-template-columns: repeat(3, minmax(0, 1fr));
			}
		}

		@media (max-width: 991px) {
			.pl-cards-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
			.pl-sort-wrap {
				margin-left: 0;
			}
		}

		@media (max-width: 575px) {
			.pl-cards-grid {
				grid-template-columns: 1fr;
			}

			.pl-toolbar-left {
				display: contents;
			}

			.pl-filter-pill {
				order: 1;
				flex: 1 1 calc(50% - 5px);
				justify-content: center;
				padding: 6px 10px;
				font-size: 12.5px;
			}

			.pl-year-wrap {
				order: 2;
				width: calc(50% - 5px);
			}

			.pl-sort-wrap {
				order: 3;
				width: calc(50% - 5px);
				margin-left: 0;
			}

			.pl-search-form {
				order: 4;
				width: 100%;
				max-width: 100%;
				flex: 1 1 100%;
				margin-left: 0;
			}

			.pl-year-select,
			.bootstrap-select.pl-year-select,
			.pl-sort-select,
			.bootstrap-select.pl-sort-select {
				width: 100% !important;
				min-width: 0 !important;
			}

			.page-banner {
				height: 250px;
				padding-bottom: 0;
			}

			.page-banner h1 {
				font-size: 2rem;
				letter-spacing: -1px;
			}

			.page-banner p {
				font-size: 1rem;
			}

			.pl-student-photo-box {
				width: 108px;
				height: 108px;
			}
		}
	</style>
</head>

<body>
	<?php include('include/header.php') ?>

	<?php
	$search_query = isset($search_query) ? trim((string) $search_query) : '';
	$build_filter_url = function ($yearVal, $sortVal, $pageVal = 1) use ($search_query) {
		$params = array();
		if ($yearVal !== '' && $yearVal !== 'all') {
			$params['year'] = $yearVal;
		}
		if ($sortVal !== '' && $sortVal !== 'latest') {
			$params['sort'] = $sortVal;
		}
		if ($search_query !== '') {
			$params['search'] = $search_query;
		}
		if ((int) $pageVal > 1) {
			$params['page'] = (int) $pageVal;
		}
		return base_url('placement') . (!empty($params) ? '?' . http_build_query($params) : '');
	};
	?>

	<div class="page-content placement-showcase-wrap">
		<!-- Hero Header -->
		<div class="page-banner"
			style="background-image:url(<?= base_url('public') ?>/assets/images/banner/dct_banner.jpg);">
			<div class="container">
				<div class="page-banner-entry text-center">
					<h1 class="text-white">Our Placements</h1>
					<p class="text-white mt-3 lead opacity-8">Celebrating our talented students who have successfully started their careers with leading companies.</p>
				</div>
			</div>
		</div>

		<div class="container">
			<!-- Single-Row Filter, Year Dropdown, Search & Sorting Toolbar -->
			<div class="pl-toolbar">
				<?php $non_top_sort = ($selected_year === 'top') ? 'latest' : $selected_sort; ?>
				<div class="pl-toolbar-left">
					<a href="<?= $build_filter_url('all', $non_top_sort, 1) ?>"
						class="pl-filter-pill <?= ($selected_year === 'all') ? 'active-all' : '' ?>">
						<i class="fa fa-th-large" aria-hidden="true"></i> All Placements
					</a>
					<a href="<?= $build_filter_url('top', 'package_desc', 1) ?>"
						class="pl-filter-pill <?= ($selected_year === 'top') ? 'active-top' : '' ?>">
						<i class="fa fa-trophy" aria-hidden="true"></i> Top Placements
					</a>

					<?php if (!empty($years)): ?>
						<form method="GET" action="<?= base_url('placement') ?>" class="pl-year-wrap">
							<?php if ($non_top_sort !== 'latest'): ?>
								<input type="hidden" name="sort" value="<?= htmlspecialchars($non_top_sort, ENT_QUOTES, 'UTF-8') ?>" />
							<?php endif; ?>
							<?php if ($search_query !== ''): ?>
								<input type="hidden" name="search" value="<?= htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8') ?>" />
							<?php endif; ?>
							<select name="year" class="pl-year-select" aria-label="Filter by Year" onchange="this.form.submit()">
								<option value="" <?= (!is_numeric($selected_year)) ? 'selected' : '' ?>>All Years</option>
								<?php foreach ($years as $y): ?>
									<option value="<?= (int) $y ?>" <?= ((string) $selected_year === (string) $y) ? 'selected' : '' ?>>
										Batch <?= (int) $y ?>
									</option>
								<?php endforeach; ?>
							</select>
						</form>
					<?php endif; ?>

					<form method="GET" action="<?= base_url('placement') ?>" class="pl-search-form" role="search">
						<?php if ($selected_year !== 'all'): ?>
							<input type="hidden" name="year" value="<?= htmlspecialchars($selected_year, ENT_QUOTES, 'UTF-8') ?>" />
						<?php endif; ?>
						<?php if ($selected_sort !== 'latest'): ?>
							<input type="hidden" name="sort" value="<?= htmlspecialchars($selected_sort, ENT_QUOTES, 'UTF-8') ?>" />
						<?php endif; ?>
						<input type="text" name="search" class="pl-search-input"
							value="<?= htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8') ?>"
							placeholder="Search name, college, role, company, year, package..."
							aria-label="Search placements" />
						<?php if ($search_query !== ''): ?>
							<a href="<?= base_url('placement') . ($selected_year !== 'all' || $selected_sort !== 'latest' ? '?' . http_build_query(array_filter(array('year' => ($selected_year !== 'all' ? $selected_year : null), 'sort' => ($selected_sort !== 'latest' ? $selected_sort : null)))) : '') ?>"
								class="pl-search-clear" title="Clear search">&times;</a>
						<?php endif; ?>
						<button type="submit" class="pl-search-btn" title="Search"><i class="fa fa-search" aria-hidden="true"></i></button>
					</form>
				</div>

				<form method="GET" action="<?= base_url('placement') ?>" class="pl-sort-wrap">
					<?php if ($selected_year !== 'all'): ?>
						<input type="hidden" name="year" value="<?= htmlspecialchars($selected_year, ENT_QUOTES, 'UTF-8') ?>" />
					<?php endif; ?>
					<?php if ($search_query !== ''): ?>
						<input type="hidden" name="search" value="<?= htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8') ?>" />
					<?php endif; ?>
					<select name="sort" class="pl-sort-select" aria-label="Sort placements" onchange="this.form.submit()">
						<option value="package_desc" <?= ($selected_sort === 'package_desc') ? 'selected' : '' ?>>Highest Package First</option>
						<option value="latest" <?= ($selected_sort === 'latest') ? 'selected' : '' ?>>Latest Year First</option>
						<option value="oldest" <?= ($selected_sort === 'oldest') ? 'selected' : '' ?>>Oldest Year First</option>
					</select>
				</form>
			</div>

			<!-- Placement Student Cards -->
			<?php if (!empty($placements)): ?>
				<div class="pl-cards-grid">
					<?php foreach ($placements as $row): ?>
						<?php include(APPPATH . 'views/Home/include/placement_card.php'); ?>
					<?php endforeach; ?>
				</div>

				<!-- Footer Pagination -->
				<?php if ($total_pages > 1): ?>
				<div class="pl-footer-bar justify-content-center">
						<nav class="pl-pagination" aria-label="Placements pagination">
							<a href="<?= $build_filter_url($selected_year, $selected_sort, max(1, $current_page - 1)) ?>"
								class="pl-page-btn <?= ($current_page <= 1) ? 'disabled' : '' ?>" aria-label="Previous page">
								<i class="fa fa-angle-left" aria-hidden="true"></i>
							</a>

							<?php
							$start = max(1, $current_page - 2);
							$end = min($total_pages, $current_page + 2);
							if ($start > 1): ?>
								<a href="<?= $build_filter_url($selected_year, $selected_sort, 1) ?>" class="pl-page-btn">1</a>
								<?php if ($start > 2): ?><span class="px-1 text-muted">...</span><?php endif; ?>
							<?php endif;

							for ($p = $start; $p <= $end; $p++): ?>
								<a href="<?= $build_filter_url($selected_year, $selected_sort, $p) ?>"
									class="pl-page-btn <?= ($p === $current_page) ? 'active' : '' ?>"><?= $p ?></a>
							<?php endfor;

							if ($end < $total_pages): ?>
								<?php if ($end < $total_pages - 1): ?><span class="px-1 text-muted">...</span><?php endif; ?>
								<a href="<?= $build_filter_url($selected_year, $selected_sort, $total_pages) ?>" class="pl-page-btn"><?= $total_pages ?></a>
							<?php endif; ?>

							<a href="<?= $build_filter_url($selected_year, $selected_sort, min($total_pages, $current_page + 1)) ?>"
								class="pl-page-btn <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>" aria-label="Next page">
								<i class="fa fa-angle-right" aria-hidden="true"></i>
							</a>
						</nav>
				</div>
				<?php endif; ?>
			<?php else: ?>
				<div class="pl-empty-box">
					<i class="fa fa-graduation-cap" aria-hidden="true"></i>
					<h3 style="font-weight: 700; color: var(--pl-navy);">
						<?php if ($search_query !== ''): ?>
							No Placements Found for "<?= htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8') ?>"
						<?php elseif ($selected_year === 'top'): ?>
							No Top Placements Found
						<?php elseif ($selected_year !== 'all'): ?>
							No Placements Found for <?= htmlspecialchars($selected_year, ENT_QUOTES, 'UTF-8') ?>
						<?php else: ?>
							Placement Records Coming Soon
						<?php endif; ?>
					</h3>
					<p class="text-muted mb-4">
						<?php if ($search_query !== ''): ?>
							No active student placement records matched your search. Try searching by another name, college, role, company, year, or package.
						<?php elseif ($selected_year !== 'all'): ?>
							No active student placement records match the selected filter.
						<?php else: ?>
							We are updating our latest student placement showcase. Check back soon or explore our hiring partners.
						<?php endif; ?>
					</p>
					<?php if ($search_query !== '' || $selected_year !== 'all'): ?>
						<a href="<?= base_url('placement') ?>" class="pl-filter-pill active-all">
							<i class="fa fa-refresh" aria-hidden="true"></i> View All Placements
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php include('include/footer.php') ?>
	<?php include('include/jslinks.php') ?>
</body>

</html>
