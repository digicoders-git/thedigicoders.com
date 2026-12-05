<!DOCTYPE html>
<html lang="en">

<head>
	<title>Review Videos - <?= $this->data['app_name'] ?></title>
	<?php include('include/headerlinks.php'); ?>
	<style>
		.rv-thumb-box {
			position: relative;
			width: 180px;
			aspect-ratio: 16 / 9;
			border-radius: 8px;
			overflow: hidden;
			background: #0f172a;
			border: 1px solid #e2e8f0;
			cursor: pointer;
		}
		.rv-thumb-box img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}
		.rv-thumb-play {
			position: absolute;
			inset: 0;
			display: flex;
			align-items: center;
			justify-content: center;
			background: rgba(15, 23, 42, 0.25);
			transition: background 0.2s ease;
		}
		.rv-thumb-box:hover .rv-thumb-play {
			background: rgba(15, 23, 42, 0.45);
		}
		.rv-thumb-play span {
			width: 40px;
			height: 28px;
			border-radius: 8px;
			background: #dc2626;
			color: #fff;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 15px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
		}
		.rv-thumb-box iframe {
			width: 100%;
			height: 100%;
			border: 0;
		}
		.rv-order-group {
			display: flex;
			align-items: center;
			gap: 4px;
			min-width: 105px;
		}
		.rv-order-input {
			width: 62px;
			text-align: center;
			padding: 0.25rem 0.35rem;
		}
	</style>
</head>

<body>
	<!--start wrapper-->
	<div class="wrapper">
		<!--start top header-->
		<?php include('include/header.php'); ?>
		<!--end top header-->

		<!--start sidebar -->
		<?php include('include/sidebar.php'); ?>
		<!--end sidebar -->

		<!--start content-->
		<main class="page-content">
			<?php
			$all_videos = !empty($userdata) ? $userdata : array();
			$total_count = count($all_videos);
			$active_count = 0;
			foreach ($all_videos as $v) {
				if ((int) $v->status === 1) {
					$active_count++;
				}
			}
			$inactive_count = $total_count - $active_count;
			?>

			<!--breadcrumb-->
			<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
				<div class="breadcrumb-title pe-3">Review Videos</div>
				<div class="ps-3">
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb mb-0 p-0">
							<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i class="bx bx-home-alt"></i></a></li>
							<li class="breadcrumb-item"><a href="<?= base_url('Admin/ManageReview') ?>">Reviews</a></li>
							<li class="breadcrumb-item active" aria-current="page">Review Videos</li>
						</ol>
					</nav>
				</div>
				<div class="ms-auto">
					<a href="<?= base_url('reviews') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm me-2">
						<i class="bi bi-box-arrow-up-right me-1"></i>View Live Reviews Page
					</a>
					<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#reviewVideoModal">
						<i class="bi bi-plus-circle me-1"></i>Add Review Video
					</button>
				</div>
			</div>
			<!--end breadcrumb-->

			<div class="row g-3 mb-3">
				<div class="col-md-4">
					<div class="card mb-0">
						<div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
							<div>
								<small class="text-muted d-block">Total Unique Videos</small>
								<h5 class="mb-0 fw-bold"><?= $total_count ?></h5>
							</div>
							<span class="badge bg-primary rounded-pill px-3 py-2"><i class="bi bi-youtube me-1"></i>All</span>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="card mb-0">
						<div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
							<div>
								<small class="text-muted d-block">Active on Reviews Page</small>
								<h5 class="mb-0 fw-bold text-success"><?= $active_count ?></h5>
							</div>
							<span class="badge bg-success rounded-pill px-3 py-2">Active</span>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="card mb-0">
						<div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
							<div>
								<small class="text-muted d-block">Hidden / Inactive</small>
								<h5 class="mb-0 fw-bold text-secondary"><?= $inactive_count ?></h5>
							</div>
							<span class="badge bg-secondary rounded-pill px-3 py-2">Inactive</span>
						</div>
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
					<div>
						<h6 class="mb-0 fw-bold">Manage Student Review Videos</h6>
						<small class="text-muted">Only Active videos appear on the public Reviews page. Duplicate YouTube Video IDs are automatically prevented.</small>
					</div>
					<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reviewVideoModal">
						<i class="fa fa-plus-circle me-1"></i> Add New Video
					</button>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="example2" class="table table-striped table-bordered align-middle">
							<thead>
								<tr>
									<th>#</th>
									<th>Action</th>
									<th>Status</th>
									<th>Display Order</th>
									<th>Video Preview</th>
									<th>Title &amp; Description</th>
									<th>YouTube Video ID &amp; URL</th>
									<th>Added On</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$sr = 1;
								foreach ($all_videos as $data) {
									$vid = (!empty($data->youtube_video_id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $data->youtube_video_id)) ? $data->youtube_video_id : '';
									$isActive = ((int) $data->status === 1);
									?>
									<tr>
										<td><?= $sr++ ?></td>
										<td>
											<div class="d-flex gap-1">
												<button type="button"
													onclick="EditData('review_videos', <?= (int) $data->id ?>, 'Edit Review Video')"
													class="btn btn-sm btn-outline-primary" title="Edit & Preview">
													<i class="bi bi-pencil-square"></i>
												</button>
												<button type="button"
													onclick="deleteItem(<?= (int) $data->id ?>,'review_videos','','<?= base_url('Admin/deleteData') ?>')"
													class="btn btn-sm btn-outline-danger" title="Delete Video">
													<i class="bi bi-trash"></i>
												</button>
											</div>
										</td>
										<td>
											<div class="form-check form-switch">
												<input class="form-check-input" type="checkbox" role="switch"
													<?= $isActive ? 'checked' : '' ?>
													onchange="ChangeStatus(<?= (int) $data->id ?>,'<?= (int) $data->status ?>','review_videos','<?= base_url('Admin/ChangeStatus') ?>')">
												<span class="badge <?= $isActive ? 'bg-success' : 'bg-secondary' ?>">
													<?= $isActive ? 'Active' : 'Inactive' ?>
												</span>
											</div>
										</td>
										<td>
											<div class="rv-order-group">
												<input type="number" class="form-control form-control-sm rv-order-input"
													id="rv_order_<?= (int) $data->id ?>"
													value="<?= (int) $data->sort_order ?>" min="0">
												<button type="button" class="btn btn-sm btn-outline-success save-rv-order"
													data-id="<?= (int) $data->id ?>" title="Save Order">
													<i class="bi bi-check2"></i>
												</button>
											</div>
										</td>
										<td>
											<?php if ($vid !== ''): ?>
												<div class="rv-thumb-box js-rv-inline-play" data-vid="<?= htmlspecialchars($vid, ENT_QUOTES, 'UTF-8') ?>" title="Click to preview video inline">
													<img src="https://img.youtube.com/vi/<?= htmlspecialchars($vid, ENT_QUOTES, 'UTF-8') ?>/hqdefault.jpg" alt="YouTube thumbnail <?= htmlspecialchars($vid, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
													<div class="rv-thumb-play"><span><i class="bi bi-play-fill"></i></span></div>
												</div>
											<?php else: ?>
												<span class="text-muted small">Invalid ID</span>
											<?php endif; ?>
										</td>
										<td style="min-width: 220px; max-width: 320px; white-space: normal;">
											<?php if (!empty($data->title)): ?>
												<div class="fw-semibold text-dark small mb-1"><?= htmlspecialchars($data->title, ENT_QUOTES, 'UTF-8') ?></div>
											<?php else: ?>
												<div class="text-muted small fst-italic">No title set</div>
											<?php endif; ?>
											<?php if (!empty($data->description)): ?>
												<div class="text-muted small"><?= htmlspecialchars($data->description, ENT_QUOTES, 'UTF-8') ?></div>
											<?php endif; ?>
										</td>
										<td style="max-width: 250px; white-space: normal;">
											<div class="mb-1"><code><?= htmlspecialchars((string) $data->youtube_video_id, ENT_QUOTES, 'UTF-8') ?></code></div>
											<a href="<?= htmlspecialchars((string) $data->youtube_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="small text-break">
												<?= htmlspecialchars((string) $data->youtube_url, ENT_QUOTES, 'UTF-8') ?>
											</a>
										</td>
										<td>
											<small class="text-muted"><?= !empty($data->created_at) ? date('d M Y', strtotime($data->created_at)) : '-' ?></small>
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
		<!--end page main-->

		<!--start overlay-->
		<div class="overlay nav-toggle-icon"></div>
		<!--end overlay-->

		<!--Start Back To Top Button-->
		<a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
		<!--End Back To Top Button-->
	</div>
	<!--end wrapper-->

	<!-- Add Review Video Modal -->
	<div class="modal fade" id="reviewVideoModal" tabindex="-1" aria-labelledby="reviewVideoModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title" id="reviewVideoModalLabel"><i class="bi bi-youtube me-2"></i>Add Review Video</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form action="<?= base_url('Admin/ManageReviewVideos/Add') ?>" method="POST" id="add-review-video-form">
					<div class="modal-body">
						<div class="alert alert-danger d-none" id="add_rv_server_err"></div>
						<div class="row">
							<div class="col-md-12 mb-3">
								<label class="form-label fw-semibold">Video Title <small class="text-muted">(Optional)</small></label>
								<input type="text" name="title" class="form-control" maxlength="255" placeholder="e.g., Summer Training Student Review">
							</div>
							<div class="col-md-12 mb-3">
								<label class="form-label fw-semibold">YouTube Video URL <span class="text-danger">*</span></label>
								<input type="url" name="youtube_url" id="add_rv_youtube_url" class="form-control" required maxlength="500" placeholder="https://www.youtube.com/watch?v=..., https://youtu.be/..., or https://www.youtube.com/shorts/...">
								<small class="text-danger d-none" id="add_rv_url_err">Please enter a valid YouTube video URL (youtube.com, youtu.be, or youtube.com/shorts).</small>
							</div>
							<div class="col-md-12 mb-3">
								<div id="add_rv_preview_wrap" class="border rounded p-2 bg-light d-none">
									<div class="small fw-semibold text-muted mb-2"><i class="bi bi-play-btn text-danger me-1"></i>Live Video Preview</div>
									<div class="ratio ratio-16x9">
										<iframe id="add_rv_preview_iframe" src="" title="YouTube Video Preview" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="border:0;border-radius:6px;"></iframe>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-3">
								<label class="form-label fw-semibold">Short Description <small class="text-muted">(Optional)</small></label>
								<textarea name="description" class="form-control" rows="2" placeholder="Optional short feedback summary"></textarea>
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label fw-semibold">Status</label>
								<select name="status" class="form-control form-select">
									<option value="1" selected>Active</option>
									<option value="0">Inactive</option>
								</select>
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label fw-semibold">Display Order</label>
								<input type="number" name="sort_order" class="form-control" min="0" value="<?= isset($next_sort) ? (int) $next_sort : 1 ?>">
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-primary" id="addRvSubmitBtn">
							<i class="bi bi-save me-1"></i>Save Review Video
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<?php include('include/jslinks.php'); ?>
	<script src="<?= base_url('public/app-assets/js/youtube-preview.js') ?>"></script>
	<script>
		$(document).ready(function() {
			if (typeof window.bindYouTubePreview === 'function') {
				window.bindYouTubePreview('#add_rv_youtube_url', '#add_rv_preview_wrap', '#add_rv_preview_iframe', '#add_rv_url_err');
			}

			// Click thumbnail in table to load live 16:9 iframe on demand
			$(document).on('click', '.js-rv-inline-play', function() {
				var vid = $(this).data('vid');
				if (!vid || !/^[A-Za-z0-9_-]{11}$/.test(vid)) return;
				$(this).removeClass('js-rv-inline-play').html(
					'<iframe src="https://www.youtube.com/embed/' + vid + '?autoplay=1" title="Review Video Preview" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>'
				);
			});

			// Reset Add modal iframe when closed so audio stops cleanly
			$('#reviewVideoModal').on('hidden.bs.modal', function() {
				$('#add_rv_preview_wrap').addClass('d-none');
				$('#add_rv_preview_iframe').attr('src', '');
				$('#add_rv_url_err').addClass('d-none');
				$('#add_rv_server_err').addClass('d-none').text('');
			});

			// Add Review Video submit
			$('#add-review-video-form').on('submit', function(e) {
				e.preventDefault();
				$('#add_rv_server_err').addClass('d-none').text('');
				var vid = (typeof window.extractYouTubeId === 'function')
					? window.extractYouTubeId($('#add_rv_youtube_url').val())
					: '';
				if (!vid) {
					$('#add_rv_url_err').removeClass('d-none');
					return;
				}
				var btn = $('#addRvSubmitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i>Saving...');
				$.post($(this).attr('action'), $(this).serialize(), function(res) {
					try {
						var obj = (typeof res === 'string') ? JSON.parse(res) : res;
						if (obj.status === 'success') {
							iziToast.success({ title: obj.title || 'Saved', message: obj.msg, position: 'topRight' });
							setTimeout(function() { location.reload(); }, 600);
						} else {
							$('#add_rv_server_err').removeClass('d-none').text(obj.msg || 'Could not save video.');
							iziToast.error({ title: obj.title || 'Error', message: obj.msg || 'Could not save video.', position: 'topRight' });
							btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Review Video');
						}
					} catch (err) {
						iziToast.error({ title: 'Error', message: 'Unexpected server response.', position: 'topRight' });
						btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Review Video');
					}
				}).fail(function() {
					iziToast.error({ title: 'Error', message: 'Request failed. Please try again.', position: 'topRight' });
					btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Review Video');
				});
			});

			// Inline sort order update (event delegation works across DataTables pagination)
			$(document).on('click', '.save-rv-order', function() {
				var btn = $(this);
				var id = btn.data('id');
				var sortOrder = $('#rv_order_' + id).val();
				btn.prop('disabled', true);
				$.post('<?= base_url('Admin/ManageReviewVideos/UpdateOrder') ?>', {
					id: id,
					sort_order: sortOrder
				}, function(res) {
					try {
						var obj = (typeof res === 'string') ? JSON.parse(res) : res;
						if (obj.status === 'success') {
							iziToast.success({ title: 'Updated', message: obj.msg, position: 'topRight' });
						} else {
							iziToast.error({ title: 'Error', message: obj.msg || 'Could not update order.', position: 'topRight' });
						}
					} catch (err) {
						iziToast.error({ title: 'Error', message: 'Unexpected response.', position: 'topRight' });
					}
					btn.prop('disabled', false);
				}).fail(function() {
					iziToast.error({ title: 'Error', message: 'Failed to update sort order.', position: 'topRight' });
					btn.prop('disabled', false);
				});
			});
		});
	</script>
</body>

</html>
