<!DOCTYPE html>
<html lang="en">

<head>
	<title>Upcoming Batches - <?= $this->data['app_name'] ?></title>
	<?php include('include/headerlinks.php'); ?>
</head>

<body>
	<div class="wrapper">
		<?php include('include/header.php'); ?>
		<?php include('include/sidebar.php'); ?>

		<main class="page-content">
			<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
				<div class="breadcrumb-title pe-3">Technical Training</div>
				<div class="ps-3">
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb mb-0 p-0">
							<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i class="bx bx-home-alt"></i></a></li>
							<li class="breadcrumb-item active" aria-current="page">Upcoming Batches</li>
						</ol>
					</nav>
				</div>
			</div>

			<div class="card">
				<div class="card-header py-3">
					<div class="row align-items-center m-0 g-2">
						<div class="col-md-7">
							<h6 class="mb-0">Manage Upcoming Technical Training Batches (<?= count($batches) ?>)</h6>
							<small class="text-muted">Only active batches with date today or in the future appear automatically on the landing page.</small>
						</div>
						<div class="col-md-5 text-md-end d-flex justify-content-md-end gap-2">
							<a href="<?= base_url('job-oriented-winter-internship-2027') ?>" target="_blank" class="btn btn-outline-primary">
								<i class="bi bi-box-arrow-up-right"></i> View Landing Page
							</a>
							<button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addBatchModal">
								<i class="bi bi-plus-lg"></i> Add Batch
							</button>
						</div>
					</div>
				</div>

				<div class="card-body">
					<div class="table-responsive">
						<table id="example2" class="table table-striped table-bordered align-middle">
							<thead>
								<tr>
									<th>#</th>
									<th>Batch Start Date</th>
									<th>Title</th>
									<th>Available Programs</th>
									<th>Duration</th>
									<th>Branch / Mode</th>
									<th>Timing</th>
									<th>Order</th>
									<th>Status</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$sr = 1;
								$today = date('Y-m-d');
								foreach ($batches as $b):
									$is_past = ($b->batch_date < $today);
									$payload = htmlspecialchars(json_encode(array(
										'id'            => (int) $b->id,
										'batch_date'    => $b->batch_date,
										'title'         => $b->title,
										'programs'      => $b->programs,
										'duration'      => $b->duration ?? '',
										'branch_mode'   => $b->branch_mode,
										'batch_timing'  => $b->batch_timing ?? '',
										'display_order' => (int) $b->display_order,
										'status'        => (int) $b->status,
									)), ENT_QUOTES, 'UTF-8');
								?>
									<tr>
										<td><?= $sr++ ?></td>
										<td>
											<strong><?= date('d F Y', strtotime($b->batch_date)) ?></strong>
											<?php if ($is_past): ?>
												<span class="badge bg-secondary ms-1">Past Date</span>
											<?php else: ?>
												<span class="badge bg-success ms-1">Upcoming</span>
											<?php endif; ?>
										</td>
										<td><?= htmlspecialchars((string) $b->title, ENT_QUOTES, 'UTF-8') ?></td>
										<td><?= htmlspecialchars((string) $b->programs, ENT_QUOTES, 'UTF-8') ?></td>
										<td><?= !empty($b->duration) ? htmlspecialchars((string) $b->duration, ENT_QUOTES, 'UTF-8') : '<span class="text-muted">As per program</span>' ?></td>
										<td><?= htmlspecialchars((string) $b->branch_mode, ENT_QUOTES, 'UTF-8') ?></td>
										<td><?= !empty($b->batch_timing) ? htmlspecialchars((string) $b->batch_timing, ENT_QUOTES, 'UTF-8') : '<span class="text-muted">Not specified</span>' ?></td>
										<td><?= (int) $b->display_order ?></td>
										<td>
											<div class="form-check form-switch">
												<input class="form-check-input js-batch-status" type="checkbox"
													data-id="<?= (int) $b->id ?>"
													<?= ((int) $b->status === 1) ? 'checked' : '' ?>>
											</div>
										</td>
										<td>
											<div class="btn-group">
												<button type="button" onclick='openEditBatchModal(<?= $payload ?>)'
													class="btn btn-sm btn-primary" title="Edit Batch"><i class="bi bi-pencil-square"></i></button>
												<button type="button" onclick="deleteBatch(<?= (int) $b->id ?>)"
													class="btn btn-sm btn-danger" title="Delete Batch"><i class="bi bi-trash"></i></button>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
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

	<!-- Add Batch Modal -->
	<div class="modal fade" id="addBatchModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title">Add Upcoming Batch</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form id="add-batch-form" action="<?= base_url('Admin/UpcomingBatches/Add') ?>" method="POST">
					<div class="modal-body">
						<div class="row g-2">
							<div class="col-md-5 mb-3">
								<label class="form-label">Batch Start Date <span class="text-danger">*</span></label>
								<input type="date" name="batch_date" class="form-control" required />
							</div>
							<div class="col-md-7 mb-3">
								<label class="form-label">Batch Title <small class="text-muted">(e.g. Batch 01 — January 2027)</small></label>
								<input type="text" name="title" class="form-control" placeholder="Leave blank for auto title from date" />
							</div>
						</div>
						<div class="mb-3">
							<label class="form-label">Available Training Programs</label>
							<input type="text" name="programs" class="form-control" value="All Technical Training & Internship Programs" required />
						</div>
						<div class="row g-2">
							<div class="col-md-6 mb-3">
								<label class="form-label">Branch / Mode</label>
								<input type="text" name="branch_mode" class="form-control" value="Lucknow, Kanpur, Gorakhpur & Online" required />
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label">Duration <small class="text-muted">(Optional — leave empty if varies)</small></label>
								<input type="text" name="duration" class="form-control" placeholder="e.g. 45 Days / 6 Months" />
							</div>
						</div>
						<div class="row g-2">
							<div class="col-md-5 mb-3">
								<label class="form-label">Batch Timing <small class="text-muted">(Optional)</small></label>
								<input type="text" name="batch_timing" class="form-control" placeholder="Leave empty if not fixed" />
							</div>
							<div class="col-md-3 mb-3">
								<label class="form-label">Order</label>
								<input type="number" name="display_order" class="form-control" value="0" />
							</div>
							<div class="col-md-4 mb-3">
								<label class="form-label">Status</label>
								<select name="status" class="form-select">
									<option value="1" selected>Active</option>
									<option value="0">Inactive</option>
								</select>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-primary">Save Batch</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Edit Batch Modal -->
	<div class="modal fade" id="editBatchModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title">Edit Upcoming Batch</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form id="edit-batch-form" action="<?= base_url('Admin/UpcomingBatches/Update') ?>" method="POST">
					<input type="hidden" name="id" id="edit_batch_id" />
					<div class="modal-body">
						<div class="row g-2">
							<div class="col-md-5 mb-3">
								<label class="form-label">Batch Start Date <span class="text-danger">*</span></label>
								<input type="date" name="batch_date" id="edit_batch_date" class="form-control" required />
							</div>
							<div class="col-md-7 mb-3">
								<label class="form-label">Batch Title</label>
								<input type="text" name="title" id="edit_batch_title" class="form-control" />
							</div>
						</div>
						<div class="mb-3">
							<label class="form-label">Available Training Programs</label>
							<input type="text" name="programs" id="edit_batch_programs" class="form-control" required />
						</div>
						<div class="row g-2">
							<div class="col-md-6 mb-3">
								<label class="form-label">Branch / Mode</label>
								<input type="text" name="branch_mode" id="edit_batch_branch_mode" class="form-control" required />
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label">Duration <small class="text-muted">(Optional)</small></label>
								<input type="text" name="duration" id="edit_batch_duration" class="form-control" />
							</div>
						</div>
						<div class="row g-2">
							<div class="col-md-5 mb-3">
								<label class="form-label">Batch Timing <small class="text-muted">(Optional)</small></label>
								<input type="text" name="batch_timing" id="edit_batch_timing" class="form-control" />
							</div>
							<div class="col-md-3 mb-3">
								<label class="form-label">Order</label>
								<input type="number" name="display_order" id="edit_batch_order" class="form-control" value="0" />
							</div>
							<div class="col-md-4 mb-3">
								<label class="form-label">Status</label>
								<select name="status" id="edit_batch_status" class="form-select">
									<option value="1">Active</option>
									<option value="0">Inactive</option>
								</select>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-primary">Update Batch</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script>
		$('#add-batch-form, #edit-batch-form').on('submit', function(e) {
			e.preventDefault();
			var form = $(this);
			var btn = form.find('button[type="submit"]').prop('disabled', true);
			$.post(form.attr('action'), form.serialize(), function(res) {
				var obj = (typeof res === 'string') ? JSON.parse(res) : res;
				if (obj.status === 'success') {
					iziToast.success({ title: obj.title || 'Success', message: obj.msg, position: 'topRight' });
					setTimeout(function() { location.reload(); }, 500);
				} else {
					iziToast.error({ title: obj.title || 'Error', message: obj.msg, position: 'topRight' });
					btn.prop('disabled', false);
				}
			}).fail(function() {
				iziToast.error({ title: 'Error', message: 'Request failed.', position: 'topRight' });
				btn.prop('disabled', false);
			});
		});

		function openEditBatchModal(b) {
			$('#edit_batch_id').val(b.id);
			$('#edit_batch_date').val(b.batch_date);
			$('#edit_batch_title').val(b.title);
			$('#edit_batch_programs').val(b.programs);
			$('#edit_batch_branch_mode').val(b.branch_mode);
			$('#edit_batch_duration').val(b.duration);
			$('#edit_batch_timing').val(b.batch_timing);
			$('#edit_batch_order').val(b.display_order);
			$('#edit_batch_status').val(String(b.status));
			new bootstrap.Modal(document.getElementById('editBatchModal')).show();
		}

		$(document).on('change', '.js-batch-status', function() {
			var id = $(this).data('id');
			$.post('<?= base_url('Admin/UpcomingBatches/ToggleStatus') ?>', { id: id }, function(res) {
				var obj = (typeof res === 'string') ? JSON.parse(res) : res;
				if (obj.status === 'success') {
					iziToast.success({ title: 'Updated', message: 'Batch status updated.', position: 'topRight' });
				} else {
					iziToast.error({ title: 'Error', message: obj.msg || 'Failed.', position: 'topRight' });
				}
			});
		});

		function deleteBatch(id) {
			if (!confirm('Are you sure you want to delete this batch?')) return;
			$.post('<?= base_url('Admin/UpcomingBatches/Delete') ?>', { id: id }, function(res) {
				var obj = (typeof res === 'string') ? JSON.parse(res) : res;
				if (obj.status === 'success') {
					iziToast.success({ title: 'Deleted', message: obj.msg, position: 'topRight' });
					setTimeout(function() { location.reload(); }, 500);
				} else {
					iziToast.error({ title: 'Error', message: obj.msg || 'Delete failed.', position: 'topRight' });
				}
			});
		}
	</script>
</body>

</html>
