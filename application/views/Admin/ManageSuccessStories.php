<!DOCTYPE html>
<html lang="en">

<head>
	<title>Success Stories - <?= $this->data['app_name'] ?></title>
	<?php include('include/headerlinks.php'); ?>
</head>

<body>
	<div class="wrapper">
		<?php include('include/header.php'); ?>
		<?php include('include/sidebar.php'); ?>

		<main class="page-content">
			<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
				<div class="breadcrumb-title pe-3">Success Stories</div>
				<div class="ps-3">
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb mb-0 p-0">
							<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i class="bx bx-home-alt"></i></a></li>
							<li class="breadcrumb-item active" aria-current="page">Manage Success Stories</li>
						</ol>
					</nav>
				</div>
			</div>

			<div class="card">
				<div class="card-header py-3">
					<div class="row align-items-center m-0 g-2">
						<div class="col-md-6">
							<h6 class="mb-0">Manage Success Story Videos (<?= count($userdata) ?>)</h6>
						</div>
						<div class="col-md-6 text-md-end d-flex justify-content-md-end gap-2">
							<a href="<?= base_url('success-story') ?>" target="_blank" class="btn btn-outline-primary">
								<i class="bi bi-box-arrow-up-right"></i> View Frontend Page
							</a>
							<button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#successStoryModal">
								<i class="bi bi-plus-lg"></i> Add Success Story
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
									<th>Actions</th>
									<th>Status</th>
									<th>Sort Order</th>
									<th>Video Preview</th>
									<th>Title &amp; Description</th>
									<th>YouTube Link</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$sr = 1;
								foreach ($userdata as $data) {
									$is_active = ((int) $data->status === 1);
									$safe_vid = preg_match('/^[A-Za-z0-9_-]{11}$/', (string) $data->youtube_video_id) ? $data->youtube_video_id : '';
									?>
									<tr>
										<td><?= $sr++ ?></td>
										<td>
											<div class="btn-group">
												<button type="button"
													onclick="EditData('success_stories', <?= (int) $data->id ?>, 'Edit Success Story')"
													class="btn btn-sm btn-primary" title="Edit Video"><i class="bi bi-pencil-square"></i></button>
												<button type="button"
													onclick="deleteItem(<?= (int) $data->id ?>,'success_stories','','<?= base_url('Admin/deleteData') ?>')"
													class="btn btn-sm btn-danger" title="Delete Video"><i class="bi bi-trash"></i></button>
											</div>
										</td>
										<td>
											<div class="form-check form-switch">
												<input class="form-check-input" type="checkbox"
													onchange="ChangeStatus(<?= (int) $data->id ?>,'<?= (int) $data->status ?>','success_stories','<?= base_url('Admin/ChangeStatus') ?>')"
													id="ssSwitch<?= (int) $data->id ?>" <?= $is_active ? 'checked' : '' ?>>
											</div>
										</td>
										<td style="min-width: 120px;">
											<div class="input-group input-group-sm">
												<input type="number" class="form-control" id="sort_val_<?= (int) $data->id ?>"
													value="<?= (int) $data->sort_order ?>" />
												<button type="button" class="btn btn-outline-secondary"
													onclick="saveSortOrder(<?= (int) $data->id ?>)" title="Save Order">
													<i class="bi bi-check2"></i>
												</button>
											</div>
										</td>
										<td style="width: 170px;">
											<?php if ($safe_vid !== ''): ?>
												<div class="ratio ratio-16x9 rounded overflow-hidden border bg-dark">
													<iframe loading="lazy"
														src="https://www.youtube.com/embed/<?= htmlspecialchars($safe_vid, ENT_QUOTES, 'UTF-8') ?>"
														title="<?= htmlspecialchars((string) ($data->title ?: 'Success Story Video'), ENT_QUOTES, 'UTF-8') ?>"
														frameborder="0" allowfullscreen></iframe>
												</div>
											<?php else: ?>
												<span class="badge bg-light text-secondary border">Invalid ID</span>
											<?php endif; ?>
										</td>
										<td>
											<div class="fw-semibold"><?= htmlspecialchars((string) ($data->title ?: 'Untitled Success Story'), ENT_QUOTES, 'UTF-8') ?></div>
											<?php if (!empty($data->description)): ?>
												<small class="text-muted d-block mt-1"><?= htmlspecialchars((string) $data->description, ENT_QUOTES, 'UTF-8') ?></small>
											<?php endif; ?>
										</td>
										<td>
											<a href="<?= htmlspecialchars((string) $data->youtube_url, ENT_QUOTES, 'UTF-8') ?>"
												target="_blank" rel="noopener noreferrer" class="small d-inline-block text-break" style="max-width: 220px;">
												<?= htmlspecialchars((string) $data->youtube_url, ENT_QUOTES, 'UTF-8') ?>
											</a>
											<small class="d-block text-muted">ID: <code><?= htmlspecialchars($safe_vid, ENT_QUOTES, 'UTF-8') ?></code></small>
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

	<!-- Add Success Story Modal -->
	<div class="modal fade" id="successStoryModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title">Add Success Story Video</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form action="<?= base_url('Admin/ManageSuccessStories/Add') ?>" method="POST" id="add-success-story-form">
					<div class="modal-body">
						<div class="form-group mb-3">
							<label class="form-label">Title <small class="text-muted">(Optional — defaults to Success Story #)</small></label>
							<input type="text" class="form-control" name="title" placeholder="e.g. Success Story <?= (int) $next_sort ?>" />
						</div>

						<div class="form-group mb-3">
							<label class="form-label">Description <small class="text-muted">(Optional)</small></label>
							<textarea class="form-control" name="description" rows="2" placeholder="Optional short student placement story or highlight"></textarea>
						</div>

						<div class="form-group mb-2">
							<label class="form-label">YouTube URL <span class="text-danger">*</span></label>
							<input type="url" class="form-control" name="youtube_url" id="add_ss_youtube_url"
								placeholder="https://youtu.be/tCz3TbKxCA4 or https://www.youtube.com/watch?v=tCz3TbKxCA4" required />
							<small class="text-muted d-block mt-1">Supports standard watch links, <code>youtu.be/</code>, <code>/embed/</code>, and <code>/shorts/</code>.</small>
							<small class="text-danger d-none mt-1" id="add_ss_url_err">Invalid YouTube URL. Please enter a valid youtube.com or youtu.be video link.</small>
						</div>

						<!-- Live Responsive 16:9 YouTube Iframe Preview -->
						<div class="mb-3 d-none" id="add_ss_preview_wrap">
							<label class="form-label small text-muted mb-1">Live Video Preview</label>
							<div class="ratio ratio-16x9 border rounded overflow-hidden bg-light">
								<iframe id="add_ss_preview_iframe" src="" title="Success Story Live Preview" frameborder="0"
									allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
									referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
							</div>
						</div>

						<div class="row g-2">
							<div class="col-md-6 mb-2">
								<label class="form-label">Status</label>
								<select name="status" class="form-select">
									<option value="1" selected>Active</option>
									<option value="0">Inactive</option>
								</select>
							</div>
							<div class="col-md-6 mb-2">
								<label class="form-label">Sort Order</label>
								<input type="number" class="form-control" name="sort_order" value="<?= (int) $next_sort ?>" required />
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="submit" id="addSsBtn" class="btn btn-primary">Save Success Story</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script>
		function extractYouTubeVideoId(url) {
			url = $.trim(url || '');
			if (!url) return '';
			if (!/^https?:\/\//i.test(url)) url = 'https://' + url;
			try {
				var u = new URL(url);
				var host = u.hostname.toLowerCase();
				var allowed = ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com', 'youtu.be', 'www.youtu.be', 'youtube-nocookie.com', 'www.youtube-nocookie.com'];
				if (allowed.indexOf(host) === -1) return '';
				var vid = '';
				if (host === 'youtu.be' || host === 'www.youtu.be') {
					vid = u.pathname.replace(/^\/+/, '').split('/')[0] || '';
				} else {
					vid = u.searchParams.get('v') || '';
					if (!vid) {
						var m = u.pathname.match(/^\/(?:embed|shorts|live|v)\/([A-Za-z0-9_-]{11})(?:[/?#]|$)/i);
						if (m) vid = m[1];
					}
				}
				return /^[A-Za-z0-9_-]{11}$/.test(vid) ? vid : '';
			} catch (e) {
				return '';
			}
		}

		$('#add_ss_youtube_url').on('input paste change', function() {
			var val = $(this).val();
			var vid = extractYouTubeVideoId(val);
			if (vid) {
				$('#add_ss_url_err').addClass('d-none');
				$('#add_ss_preview_iframe').attr('src', 'https://www.youtube.com/embed/' + vid);
				$('#add_ss_preview_wrap').removeClass('d-none');
			} else {
				$('#add_ss_preview_wrap').addClass('d-none');
				$('#add_ss_preview_iframe').attr('src', '');
				if ($.trim(val) !== '') {
					$('#add_ss_url_err').removeClass('d-none');
				} else {
					$('#add_ss_url_err').addClass('d-none');
				}
			}
		});

		$('#successStoryModal').on('hidden.bs.modal', function() {
			$('#add_ss_preview_iframe').attr('src', '');
			$('#add_ss_preview_wrap').addClass('d-none');
			$('#add_ss_url_err').addClass('d-none');
		});

		$('#add-success-story-form').on('submit', function(e) {
			e.preventDefault();
			var vid = extractYouTubeVideoId($('#add_ss_youtube_url').val());
			if (!vid) {
				$('#add_ss_url_err').removeClass('d-none');
				return;
			}
			var btn = $('#addSsBtn').prop('disabled', true).text('Saving...');
			$.post($(this).attr('action'), $(this).serialize(), function(res) {
				var obj = JSON.parse(res);
				if (obj.status === 'success') {
					iziToast.success({ title: obj.title || 'Added', message: obj.msg, position: 'topRight' });
					setTimeout(function() { location.reload(); }, 600);
				} else {
					iziToast.error({ title: obj.title || 'Error', message: obj.msg, position: 'topRight' });
					btn.prop('disabled', false).text('Save Success Story');
				}
			}).fail(function() {
				iziToast.error({ title: 'Error', message: 'Failed to save video.', position: 'topRight' });
				btn.prop('disabled', false).text('Save Success Story');
			});
		});

		function saveSortOrder(id) {
			var order = $('#sort_val_' + id).val();
			$.post("<?= base_url('Admin/ManageSuccessStories/UpdateOrder') ?>", { id: id, sort_order: order }, function(res) {
				var obj = JSON.parse(res);
				if (obj.status === 'success') {
					iziToast.success({ title: 'Saved', message: obj.msg, position: 'topRight' });
				} else {
					iziToast.error({ title: 'Error', message: obj.msg, position: 'topRight' });
				}
			});
		}
	</script>
</body>

</html>
