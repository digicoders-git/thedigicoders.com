<!DOCTYPE html>
<html lang="en">

<head>
	<title>Placement Management - <?= $this->data['app_name'] ?></title>
	<?php include('include/headerlinks.php'); ?>
</head>

<body>
	<div class="wrapper">
		<?php include('include/header.php'); ?>
		<?php include('include/sidebar.php'); ?>

		<main class="page-content">
			<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
				<div class="breadcrumb-title pe-3">Placement Management</div>
				<div class="ps-3">
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb mb-0 p-0">
							<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i class="bx bx-home-alt"></i></a></li>
							<li class="breadcrumb-item active" aria-current="page">Student Placements</li>
						</ol>
					</nav>
				</div>
			</div>

			<div class="card">
				<div class="card-header py-3">
					<div class="row align-items-center m-0 g-2">
						<div class="col-md-6">
							<h6 class="mb-0">Manage Placed Students (<?= count($userdata) ?>)
								<span class="badge bg-warning text-dark ms-2" id="featuredCountBadge">Top 10 Featured: <?= isset($featured_count) ? (int) $featured_count : 0 ?> / 10</span>
							</h6>
						</div>
						<div class="col-md-6 text-md-end d-flex justify-content-md-end flex-wrap gap-2">
							<button type="button" id="bulkDeletePlacementsBtn" class="btn btn-danger d-none">
								<i class="bi bi-trash"></i> Delete Selected (<span id="bulkSelectedCount">0</span>)
							</button>
							<a href="<?= base_url('Admin/UpcomingBatches') ?>" class="btn btn-outline-success">
								<i class="bi bi-calendar-event"></i> Upcoming Batches
							</a>
							<a href="<?= base_url('Admin/ManageRecruiters') ?>" class="btn btn-outline-primary">
								<i class="bi bi-building"></i> Manage Recruiters
							</a>
							<button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#placementAddModal">
								<i class="bi bi-plus-lg"></i> Add Placement
							</button>
						</div>
					</div>

					<!-- Search & Filter Bar -->
					<form method="GET" action="<?= base_url('Admin/placement') ?>" class="row g-2 mt-2 align-items-center">
						<div class="col-md-3 col-sm-6">
							<input type="text" name="search" class="form-control form-control-sm"
								value="<?= htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
								placeholder="Search student, college, company..." />
						</div>
						<div class="col-md-3 col-sm-6">
							<select name="recruiter_id" class="form-select form-select-sm">
								<option value="">All Companies</option>
								<?php if (!empty($all_recruiters)): ?>
									<?php foreach ($all_recruiters as $rec): ?>
										<option value="<?= (int) $rec->id ?>"
											<?= (isset($filters['recruiter_id']) && (string) $filters['recruiter_id'] === (string) $rec->id) ? 'selected' : '' ?>>
											<?= htmlspecialchars((string) $rec->name, ENT_QUOTES, 'UTF-8') ?><?= ((int) $rec->status === 0) ? ' (Inactive)' : '' ?>
										</option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
						</div>
						<div class="col-md-2 col-sm-4">
							<select name="year" class="form-select form-select-sm">
								<option value="">All Years</option>
								<?php if (!empty($years)): ?>
									<?php foreach ($years as $y): ?>
										<option value="<?= (int) $y ?>"
											<?= (isset($filters['year']) && (string) $filters['year'] === (string) $y) ? 'selected' : '' ?>>
											<?= (int) $y ?>
										</option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
						</div>
						<div class="col-md-2 col-sm-4">
							<select name="status" class="form-select form-select-sm">
								<option value="">All Status</option>
								<option value="true" <?= (isset($filters['status']) && $filters['status'] === 'true') ? 'selected' : '' ?>>Active</option>
								<option value="false" <?= (isset($filters['status']) && $filters['status'] === 'false') ? 'selected' : '' ?>>Inactive</option>
							</select>
						</div>
						<div class="col-md-2 col-sm-4">
							<select name="featured" class="form-select form-select-sm">
								<option value="">All Placements</option>
								<option value="top" <?= !empty($filters['top_only']) ? 'selected' : '' ?>>Top Placements Tab Only</option>
								<option value="1" <?= !empty($filters['featured_only']) ? 'selected' : '' ?>>Top 10 Featured Only</option>
							</select>
						</div>
						<div class="col-md-2 col-sm-4 d-flex gap-1">
							<button type="submit" class="btn btn-sm btn-dark flex-fill"><i class="bi bi-funnel"></i> Filter</button>
							<?php if (!empty($filters['search']) || !empty($filters['recruiter_id']) || !empty($filters['year']) || !empty($filters['status']) || !empty($filters['featured_only']) || !empty($filters['top_only'])): ?>
								<a href="<?= base_url('Admin/placement') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
							<?php endif; ?>
						</div>
					</form>
				</div>

				<div class="card-body">
					<div class="table-responsive">
						<table id="example2" class="table table-striped table-bordered align-middle">
							<thead>
								<tr>
									<th style="width: 36px;" class="text-center">
										<input type="checkbox" class="form-check-input" id="selectAllPlacements" title="Select All" />
									</th>
									<th>#</th>
									<th>Student Photo</th>
									<th>Student Name</th>
									<th>College Name</th>
									<th>Company / Recruiter</th>
									<th>Year</th>
									<th>Package</th>
									<th>Top 10 Featured</th>
									<th>Status</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$sr = 1;
								foreach ($userdata as $data) {
									$pkg = $placement_model->format_package_info($data);
									$s_name = !empty($data->student_name) ? $data->student_name : '— Legacy Photo #' . (int) $data->id . ' —';
									$c_name = !empty($data->college_name) ? $data->college_name : '—';
									$comp_name = !empty($data->company_name) ? $data->company_name : '— Not Assigned —';
									$year_disp = !empty($data->placement_year) ? (int) $data->placement_year : '—';
									$photo_url = (!empty($data->photo) && is_file(FCPATH . 'public/uploads/placement/' . $data->photo))
										? base_url('public/uploads/placement/' . rawurlencode($data->photo))
										: '';
									$logo_url = (!empty($data->company_logo) && is_file(FCPATH . 'public/uploads/recruiters/' . $data->company_logo))
										? base_url('public/uploads/recruiters/' . rawurlencode($data->company_logo))
										: '';

									$preview_payload = htmlspecialchars(json_encode(array(
										'id'           => (int) $data->id,
										'student_name' => $data->student_name ?: ('Placement Record #' . $data->id),
										'college_name' => $data->college_name ?: 'Not Specified',
										'company_name' => $data->company_name ?: 'Not Assigned',
										'company_logo' => $logo_url,
										'photo'        => $photo_url,
										'year'         => $year_disp,
										'package'      => $pkg['show'] ? $pkg['text'] : 'Package Not Show',
										'status'       => ($data->status === 'true') ? 'Active' : 'Inactive',
									)), ENT_QUOTES, 'UTF-8');
									?>
									<tr>
										<td class="text-center">
											<input type="checkbox" class="form-check-input js-placement-check" value="<?= (int) $data->id ?>" />
										</td>
										<td><?= $sr++ ?></td>
										<td>
											<?php if ($photo_url !== ''): ?>
												<img src="<?= $photo_url ?>"
													alt="<?= htmlspecialchars((string) $s_name, ENT_QUOTES, 'UTF-8') ?>"
													style="width: 60px; height: 64px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;" />
											<?php else: ?>
												<span class="badge bg-light text-secondary border">No Photo</span>
											<?php endif; ?>
										</td>
										<td class="fw-semibold">
											<?= htmlspecialchars((string) $s_name, ENT_QUOTES, 'UTF-8') ?>
											<?php if (!empty($data->is_top_placement)): ?>
												<span class="badge bg-primary ms-1" style="font-size:10px;">Top</span>
											<?php endif; ?>
											<?php if (empty($data->student_name) && !empty($data->title)): ?>
												<small class="d-block text-muted"><?= htmlspecialchars((string) $data->title, ENT_QUOTES, 'UTF-8') ?></small>
											<?php endif; ?>
										</td>
										<td><?= htmlspecialchars((string) $c_name, ENT_QUOTES, 'UTF-8') ?></td>
										<td>
											<div class="d-flex align-items-center gap-2">
												<?php if ($logo_url !== ''): ?>
													<img src="<?= $logo_url ?>" alt="<?= htmlspecialchars((string) $comp_name, ENT_QUOTES, 'UTF-8') ?>"
														style="height: 28px; max-width: 56px; object-fit: contain; background: #fff; border: 1px solid #e2e8f0; padding: 2px; border-radius: 4px;" />
												<?php endif; ?>
												<span><?= htmlspecialchars((string) $comp_name, ENT_QUOTES, 'UTF-8') ?></span>
											</div>
										</td>
										<td><?= htmlspecialchars((string) $year_disp, ENT_QUOTES, 'UTF-8') ?></td>
										<td>
											<?php if (!$pkg['show']): ?>
												<span class="badge bg-light text-secondary border">Package Not Show</span>
											<?php else: ?>
												<span class="badge bg-warning text-dark"><?= htmlspecialchars($pkg['text'], ENT_QUOTES, 'UTF-8') ?></span>
											<?php endif; ?>
										</td>
										<td>
											<div class="d-flex align-items-center gap-1">
												<div class="form-check form-switch mb-0" title="Feature in Top 10 Swiper">
													<input class="form-check-input js-featured-toggle" type="checkbox"
														data-id="<?= (int) $data->id ?>"
														id="featSwitch<?= (int) $data->id ?>"
														<?= !empty($data->is_featured) ? 'checked' : '' ?>>
												</div>
												<input type="number" min="0" max="10"
													class="form-control form-control-sm js-featured-order"
													data-id="<?= (int) $data->id ?>"
													value="<?= (int) ($data->featured_order ?? 0) ?>"
													title="Featured Order (1 = First)"
													style="width:58px;" />
											</div>
										</td>
										<td>
											<div class="form-check form-switch">
												<input class="form-check-input" type="checkbox"
													onchange="ChangeStatus(<?= (int) $data->id ?>,'<?= $data->status ?>','placement','<?= base_url('Admin/ChangeStatus') ?>')"
													id="statusSwitch<?= (int) $data->id ?>" <?= ($data->status == 'true') ? 'checked' : '' ?>>
											</div>
										</td>
										<td>
											<div class="btn-group">
												<button type="button" onclick='viewPlacement(<?= $preview_payload ?>)'
													class="btn btn-sm btn-info text-white" title="View Details"><i class="bi bi-eye"></i></button>
												<button type="button"
													onclick="EditData('placement',<?= (int) $data->id ?>,'Edit Student Placement')"
													class="btn btn-sm btn-primary" title="Edit"><i class="bi bi-pencil-square"></i></button>
												<button type="button"
													onclick="deleteItem(<?= (int) $data->id ?>,'placement','<?= htmlspecialchars((string) $data->photo, ENT_QUOTES, 'UTF-8') ?>','<?= base_url('Admin/deleteWithFilename') ?>')"
													class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
											</div>
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</main>

		<div class="overlay nav-toggle-icon"></div>
		<a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
	</div>

	<?php include('include/jslinks.php') ?>

	<!-- Add Placement Modal -->
	<div class="modal fade" id="placementAddModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title">Add Student Placement</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form action="<?= base_url() ?>Admin/placement/Add" enctype="multipart/form-data" method="POST" id="add-placement-form">
					<div class="modal-body">
						<div class="form-group mb-3">
							<label class="form-label">Student Photo <span class="text-danger">*</span>
								<small class="text-muted">(Max 500 KB | JPG, PNG, WEBP)</small>
							</label>
							<input type="file" name="image" class="dropify" accept=".jpg,.jpeg,.png,.webp" data-max-file-size="500K" required />
						</div>

						<div class="row g-2">
							<div class="col-md-5 mb-3">
								<label class="form-label">Student Name <span class="text-danger">*</span></label>
								<input type="text" name="student_name" class="form-control" placeholder="e.g. Saurabh Kumar" required />
							</div>
							<div class="col-md-4 mb-3">
								<label class="form-label">College Name <span class="text-danger">*</span></label>
								<input type="text" name="college_name" class="form-control" placeholder="e.g. Government Polytechnic Jaunpur" required />
							</div>
							<div class="col-md-3 mb-3">
								<label class="form-label">Job Role <small class="text-muted">(Optional)</small></label>
								<input type="text" name="job_role" class="form-control" placeholder="e.g. Software Developer" />
							</div>
						</div>

						<div class="row g-2">
							<div class="col-md-7 mb-3">
								<label class="form-label">Recruiter / Company <span class="text-danger">*</span></label>
								<select name="recruiter_id" class="form-select" required>
									<option value="" selected disabled>-- Select Recruiter / Company --</option>
									<?php if (!empty($recruiters)): ?>
										<?php foreach ($recruiters as $rec): ?>
											<option value="<?= (int) $rec->id ?>"><?= htmlspecialchars((string) $rec->name, ENT_QUOTES, 'UTF-8') ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<div class="col-md-5 mb-3">
								<label class="form-label">Placement Year <span class="text-danger">*</span></label>
								<input type="number" name="placement_year" class="form-control" min="2015" max="<?= (int) date('Y') + 2 ?>"
									value="<?= (int) date('Y') ?>" required />
							</div>
						</div>

						<div class="row g-2">
							<div class="col-md-6 mb-3">
								<label class="form-label">Package Display Option <span class="text-danger">*</span></label>
								<select name="package_display_mode" id="add_package_display_mode" class="form-select" required>
									<?php foreach ($package_modes as $mkey => $mlabel): ?>
										<option value="<?= htmlspecialchars($mkey, ENT_QUOTES, 'UTF-8') ?>"
											<?= ($mkey === 'actual_package') ? 'selected' : '' ?>>
											<?= htmlspecialchars($mlabel, ENT_QUOTES, 'UTF-8') ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="col-md-6 mb-3" id="add_package_amount_wrap">
								<label class="form-label">Package Amount <span class="text-danger" id="add_pkg_req">*</span></label>
								<input type="text" name="package_amount" id="add_package_amount" class="form-control"
									placeholder="e.g. 4.5 LPA" required />
							</div>
						</div>

						<div class="row g-2">
							<div class="col-md-3 mb-3">
								<label class="form-label">Status</label>
								<select name="status" class="form-select">
									<option value="true" selected>Active</option>
									<option value="false">Inactive</option>
								</select>
							</div>
							<div class="col-md-3 mb-3">
								<label class="form-label">Top Placement</label>
								<select name="is_top_placement" class="form-select">
									<option value="0" selected>No</option>
									<option value="1">Yes (Top Tab)</option>
								</select>
							</div>
							<div class="col-md-3 mb-3">
								<label class="form-label">Display Priority <small class="text-muted">(Higher first)</small></label>
								<input type="number" name="display_order" class="form-control" value="0" />
							</div>
							<div class="col-md-3 mb-3">
								<label class="form-label">Top 10 Featured <small class="text-muted">(1-10)</small></label>
								<div class="input-group">
									<div class="input-group-text">
										<input class="form-check-input mt-0" type="checkbox" name="is_featured" value="1" aria-label="Feature in Top 10" title="Feature in Top 10" />
									</div>
									<input type="number" name="featured_order" class="form-control" min="0" max="10" value="0" placeholder="Order" />
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="submit" id="addPlacementBtn" class="btn btn-primary">
							<i class="fa fa-spinner fa-spin" style="display:none;" id="addPlacementSpin"></i> Save Placement
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- View Placement Modal -->
	<div class="modal fade" id="viewPlacementModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header bg-dark text-white">
					<h5 class="modal-title">Placement Details</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body" id="viewPlacementBody"></div>
			</div>
		</div>
	</div>

	<!-- Crop Photo Modal -->
	<div class="modal fade" id="cropPhotoModal" tabindex="-1" aria-hidden="true" style="z-index: 10650;">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-dark text-white">
					<h5 class="modal-title">Crop Student Photo</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body text-center" style="max-height: 70vh; overflow: hidden; background: #0f172a;">
					<img id="cropPhotoImg" src="" alt="Crop Preview" style="max-width: 100%; max-height: 62vh; display: block; margin: 0 auto;" />
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" id="applyCropBtn">Crop &amp; Use Photo</button>
				</div>
			</div>
		</div>
	</div>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />
	<style>
		#edit-modal .modal-dialog {
			max-width: 800px;
		}
		#placementAddModal .modal-body {
			max-height: 70vh;
			overflow-y: auto;
		}
		.select2-container--default .select2-selection--single {
			height: 38px;
			border: 1px solid #ced4da;
			border-radius: 0.375rem;
			padding: 4px 8px;
		}
		.select2-container--default .select2-selection--single .select2-selection__arrow {
			height: 36px;
		}
	</style>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
	<script>
		$('.dropify').dropify();

		// Select2 searchable dropdown inside Add & Edit modals
		function initRecruiterSelect2($modal) {
			var $sel = $modal.find('select[name="recruiter_id"]');
			if ($sel.length && $.fn.select2) {
				if ($sel.hasClass('select2-hidden-accessible')) {
					$sel.select2('destroy');
				}
				$sel.select2({
					width: '100%',
					dropdownParent: $modal,
					placeholder: '-- Select Recruiter / Company --'
				});
			}
		}

		$('#placementAddModal').on('shown.bs.modal', function() {
			initRecruiterSelect2($(this));
		});

		$('#edit-modal').on('shown.bs.modal', function() {
			initRecruiterSelect2($(this));
		});

		// Drag & Drop + Cropper.js for Student Photo (Add & Edit modals)
		(function() {
			var activeFileInput = null;
			var cropperInstance = null;
			var skipNextChange = false;

			function openCropperForFile(file, inputEl) {
				if (!file || !file.type || file.type.indexOf('image/') !== 0) return;
				activeFileInput = inputEl;
				var reader = new FileReader();
				reader.onload = function(ev) {
					var img = document.getElementById('cropPhotoImg');
					img.src = ev.target.result;
					var cropModal = new bootstrap.Modal(document.getElementById('cropPhotoModal'));
					cropModal.show();
				};
				reader.readAsDataURL(file);
			}

			$('#cropPhotoModal').on('shown.bs.modal', function() {
				var img = document.getElementById('cropPhotoImg');
				if (cropperInstance) {
					cropperInstance.destroy();
				}
				cropperInstance = new Cropper(img, {
					aspectRatio: 1,
					viewMode: 1,
					autoCropArea: 0.9,
					responsive: true
				});
			}).on('hidden.bs.modal', function() {
				if (cropperInstance) {
					cropperInstance.destroy();
					cropperInstance = null;
				}
			});

			$(document).on('change', 'input[type="file"].dropify[name="image"], input[type="file"].dropify[name="photo"]', function() {
				if (skipNextChange) {
					skipNextChange = false;
					return;
				}
				if (this.files && this.files[0]) {
					openCropperForFile(this.files[0], this);
				}
			});

			$(document).on('dragover', '.dropify-wrapper', function(e) {
				e.preventDefault();
				e.stopPropagation();
				$(this).addClass('touch-fallback');
			});

			$(document).on('drop', '.dropify-wrapper', function(e) {
				var dt = e.originalEvent && e.originalEvent.dataTransfer;
				if (dt && dt.files && dt.files.length > 0) {
					e.preventDefault();
					e.stopPropagation();
					var inputEl = $(this).find('input[type="file"].dropify')[0];
					if (inputEl && (inputEl.name === 'image' || inputEl.name === 'photo')) {
						openCropperForFile(dt.files[0], inputEl);
					}
				}
			});

			$('#applyCropBtn').on('click', function() {
				if (!cropperInstance || !activeFileInput) return;
				var canvas = cropperInstance.getCroppedCanvas({ width: 500, height: 500 });
				if (!canvas) return;
				canvas.toBlob(function(blob) {
					if (!blob) return;
					var fileName = 'student_' + Date.now() + '.jpg';
					var croppedFile = new File([blob], fileName, { type: 'image/jpeg' });
					var dt = new DataTransfer();
					dt.items.add(croppedFile);
					activeFileInput.files = dt.files;

					// Update Dropify preview
					var $wrapper = $(activeFileInput).closest('.dropify-wrapper');
					var $preview = $wrapper.find('.dropify-preview');
					var $render = $preview.find('.dropify-render');
					$render.html('<img src="' + URL.createObjectURL(croppedFile) + '" />');
					$preview.show();
					$wrapper.addClass('has-preview');

					var modalInst = bootstrap.Modal.getInstance(document.getElementById('cropPhotoModal'));
					if (modalInst) modalInst.hide();
				}, 'image/jpeg', 0.88);
			});
		})();

		function toggleAddPackageAmount() {
			var mode = $('#add_package_display_mode').val();
			if (mode === 'actual_package') {
				$('#add_package_amount_wrap').show();
				$('#add_package_amount').prop('required', true);
				$('#add_pkg_req').show();
			} else {
				$('#add_package_amount').prop('required', false).val('');
				$('#add_pkg_req').hide();
				$('#add_package_amount_wrap').hide();
			}
		}
		toggleAddPackageAmount();
		$('#add_package_display_mode').on('change', toggleAddPackageAmount);

		$('#add-placement-form').on('submit', function(e) {
			e.preventDefault();
			var btn = $('#addPlacementBtn').prop('disabled', true);
			$('#addPlacementSpin').show();
			$.ajax({
				url: $(this).attr('action'),
				type: 'POST',
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function(res) {
					var obj = JSON.parse(res);
					if (obj.status === 'success') {
						iziToast.success({ title: obj.title || 'Success', message: obj.msg, position: 'topRight' });
						setTimeout(function() { location.reload(); }, 600);
					} else {
						iziToast.error({ title: obj.title || 'Error', message: obj.msg, position: 'topRight' });
						btn.prop('disabled', false);
						$('#addPlacementSpin').hide();
					}
				},
				error: function() {
					iziToast.error({ title: 'Error', message: 'Failed to save placement record.', position: 'topRight' });
					btn.prop('disabled', false);
					$('#addPlacementSpin').hide();
				}
			});
		});

		function saveFeaturedPlacement(id, checkboxEl, orderEl) {
			var isFeatured = checkboxEl.is(':checked') ? 1 : 0;
			var featuredOrder = parseInt(orderEl.val(), 10) || 0;
			$.post('<?= base_url('Admin/ToggleFeaturedPlacement') ?>', {
				id: id,
				is_featured: isFeatured,
				featured_order: featuredOrder
			}, function(res) {
				var obj = (typeof res === 'string') ? JSON.parse(res) : res;
				if (obj.status === 'success') {
					iziToast.success({ title: 'Updated', message: obj.msg, position: 'topRight' });
					if (typeof obj.featured_count !== 'undefined') {
						$('#featuredCountBadge').text('Top 10 Featured: ' + obj.featured_count + ' / 10');
					}
					if (typeof obj.featured_order !== 'undefined') {
						orderEl.val(obj.featured_order);
					}
				} else {
					iziToast.error({ title: 'Limit / Error', message: obj.msg || 'Update failed.', position: 'topRight' });
					checkboxEl.prop('checked', !isFeatured);
				}
			}).fail(function() {
				iziToast.error({ title: 'Error', message: 'Network error updating featured placement.', position: 'topRight' });
				checkboxEl.prop('checked', !isFeatured);
			});
		}

		$(document).on('change', '.js-featured-toggle', function() {
			var id = $(this).data('id');
			var orderEl = $('.js-featured-order[data-id="' + id + '"]');
			saveFeaturedPlacement(id, $(this), orderEl);
		});

		$(document).on('change', '.js-featured-order', function() {
			var id = $(this).data('id');
			var cb = $('.js-featured-toggle[data-id="' + id + '"]');
			if (cb.is(':checked')) {
				saveFeaturedPlacement(id, cb, $(this));
			}
		});

		function viewPlacement(item) {
			var html = '<div class="text-center mb-3">';
			if (item.photo) {
				html += '<img src="' + item.photo + '" style="width:130px;height:140px;object-fit:cover;border-radius:10px;border:2px solid #e2e8f0;" />';
			}
			html += '</div>';
			html += '<table class="table table-bordered table-sm mb-0">';
			html += '<tr><th>Student Name</th><td>' + $('<div>').text(item.student_name).html() + '</td></tr>';
			html += '<tr><th>College Name</th><td>' + $('<div>').text(item.college_name).html() + '</td></tr>';
			html += '<tr><th>Recruiter / Company</th><td>';
			if (item.company_logo) {
				html += '<img src="' + item.company_logo + '" style="height:26px;max-width:70px;object-fit:contain;margin-right:8px;" />';
			}
			html += $('<div>').text(item.company_name).html() + '</td></tr>';
			html += '<tr><th>Batch Year</th><td>' + $('<div>').text(item.year).html() + '</td></tr>';
			html += '<tr><th>Package Display</th><td>' + $('<div>').text(item.package).html() + '</td></tr>';
			html += '<tr><th>Status</th><td>' + $('<div>').text(item.status).html() + '</td></tr>';
			html += '</table>';
			$('#viewPlacementBody').html(html);
			new bootstrap.Modal(document.getElementById('viewPlacementModal')).show();
		}

		// Multi-select & Bulk Delete for Placement Records
		(function() {
			function updateBulkDeleteUI() {
				var count = $('.js-placement-check:checked').length;
				$('#bulkSelectedCount').text(count);
				if (count > 0) {
					$('#bulkDeletePlacementsBtn').removeClass('d-none');
				} else {
					$('#bulkDeletePlacementsBtn').addClass('d-none');
				}
				var visibleChecks = $('#example2 tbody .js-placement-check');
				var allChecked = visibleChecks.length > 0 && visibleChecks.filter(':checked').length === visibleChecks.length;
				$('#selectAllPlacements').prop('checked', allChecked);
			}

			$(document).on('change', '#selectAllPlacements', function() {
				var isChecked = $(this).is(':checked');
				$('#example2 tbody .js-placement-check').prop('checked', isChecked);
				updateBulkDeleteUI();
			});

			$(document).on('change', '.js-placement-check', function() {
				updateBulkDeleteUI();
			});

			$('#example2').on('draw.dt', function() {
				updateBulkDeleteUI();
			});

			// Preserve DataTable pagination page across reloads
			$(function() {
				var pageKey = 'dg_admin_placement_page';
				function restoreOrBindPage() {
					if (!$.fn.DataTable || !$.fn.DataTable.isDataTable('#example2')) return;
					var plTable = $('#example2').DataTable();
					var savedPage = parseInt(sessionStorage.getItem(pageKey), 10);
					if (!isNaN(savedPage) && savedPage > 0 && plTable.page() === 0) {
						var totalPages = plTable.page.info().pages;
						var targetPage = Math.min(savedPage, Math.max(0, totalPages - 1));
						if (targetPage > 0) {
							plTable.page(targetPage).draw('page');
						}
					}
					$('#example2').off('page.dt.dgKeep').on('page.dt.dgKeep', function() {
						sessionStorage.setItem(pageKey, plTable.page());
					});
				}
				if ($.fn.DataTable && $.fn.DataTable.isDataTable('#example2')) {
					setTimeout(restoreOrBindPage, 50);
				} else {
					$('#example2').one('init.dt', function() {
						setTimeout(restoreOrBindPage, 50);
					});
				}
			});

			$('#bulkDeletePlacementsBtn').on('click', function() {
				var ids = [];
				$('.js-placement-check:checked').each(function() {
					ids.push($(this).val());
				});
				if (!ids.length) return;
				if (!confirm('Delete ' + ids.length + ' selected placement record(s)? This cannot be undone.')) {
					return;
				}
				var $btn = $(this).prop('disabled', true);
				$.post('<?= base_url('Admin/BulkDeletePlacements') ?>', { ids: ids }, function(res) {
					var obj = (typeof res === 'string') ? JSON.parse(res) : res;
					if (obj.status === 'success') {
						iziToast.success({ title: 'Deleted', message: obj.msg || 'Selected placements deleted.', position: 'topRight' });
						setTimeout(function() { location.reload(); }, 600);
					} else {
						iziToast.error({ title: 'Error', message: obj.msg || 'Failed to delete selected records.', position: 'topRight' });
						$btn.prop('disabled', false);
					}
				}).fail(function() {
					iziToast.error({ title: 'Error', message: 'Server error while deleting placements.', position: 'topRight' });
					$btn.prop('disabled', false);
				});
			});
		})();
	</script>
</body>

</html>
