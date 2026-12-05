<!doctype html>
<html lang="en">

<head>
    <?php include('include/headerlinks.php'); ?>
    <title>Manage Branch Activity Gallery | <?= $this->data['app_name'] ?? 'DigiCoders Admin' ?></title>
</head>

<body>
    <div class="wrapper">
        <?php include('include/header.php'); ?>
        <?php include('include/sidebar.php'); ?>

        <main class="page-content">
            <!-- Breadcrumb -->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Branches</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i class="bx bx-home-alt"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Activity Gallery</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                        <i class="bi bi-plus-circle me-1"></i> Add Activity Photo
                    </button>
                </div>
            </div>

            <!-- Branch Filter Tabs -->
            <div class="card mb-3">
                <div class="card-body py-2">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <span class="fw-bold me-2 text-muted small text-uppercase">Filter by Branch:</span>
                        <a href="<?= base_url('Admin/ManageBranchActivities') ?>"
                           class="btn btn-sm <?= empty($filter_branch) ? 'btn-primary' : 'btn-outline-primary' ?>">
                            All Branches
                        </a>
                        <?php foreach ($branches as $bKey => $bLabel): ?>
                            <a href="<?= base_url('Admin/ManageBranchActivities?branch=' . $bKey) ?>"
                               class="btn btn-sm <?= ($filter_branch === $bKey) ? 'btn-primary' : 'btn-outline-primary' ?>">
                                <?= htmlspecialchars($bLabel, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Activity Gallery Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-striped table-bordered align-middle" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Photo</th>
                                    <th>Branch</th>
                                    <th>Activity Name</th>
                                    <th>Sort Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $sr = 1; foreach ($activities as $row): ?>
                                    <tr>
                                        <td><?= $sr++ ?></td>
                                        <td>
                                            <img src="<?= base_url(ltrim((string) $row->image_path, '/')) ?>"
                                                 alt="<?= htmlspecialchars($row->activity_name, ENT_QUOTES, 'UTF-8') ?>"
                                                 style="width: 90px; height: 58px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6;">
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark text-uppercase">
                                                <?= htmlspecialchars($branches[$row->branch] ?? $row->branch, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td class="fw-semibold"><?= htmlspecialchars($row->activity_name, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= (int) $row->sort_order ?></td>
                                        <td>
                                            <button type="button"
                                                    class="btn btn-sm <?= ((int) $row->status === 1) ? 'btn-success' : 'btn-secondary' ?> toggle-status-btn"
                                                    data-id="<?= (int) $row->id ?>">
                                                <?= ((int) $row->status === 1) ? 'Active' : 'Inactive' ?>
                                            </button>
                                        </td>
                                        <td>
                                            <button type="button"
                                                    class="btn btn-sm btn-warning edit-activity-btn me-1"
                                                    data-id="<?= (int) $row->id ?>"
                                                    data-branch="<?= htmlspecialchars($row->branch, ENT_QUOTES, 'UTF-8') ?>"
                                                    data-name="<?= htmlspecialchars($row->activity_name, ENT_QUOTES, 'UTF-8') ?>"
                                                    data-sort="<?= (int) $row->sort_order ?>"
                                                    data-status="<?= (int) $row->status ?>"
                                                    data-img="<?= base_url(ltrim((string) $row->image_path, '/')) ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-danger delete-activity-btn"
                                                    data-id="<?= (int) $row->id ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        <?php include('include/footer.php'); ?>
    </div>

    <!-- Add Activity Modal -->
    <div class="modal fade" id="addActivityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addActivityForm" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Branch Activity Photo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Branch <span class="text-danger">*</span></label>
                            <select name="branch" class="form-select" required>
                                <?php foreach ($branches as $bKey => $bLabel): ?>
                                    <option value="<?= $bKey ?>" <?= ($filter_branch === $bKey) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($bLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Activity Name <span class="text-danger">*</span></label>
                            <input type="text" name="activity_name" class="form-control" placeholder="e.g. Python Workshop / Hackathon" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Activity Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                            <small class="text-muted">Allowed: JPG, PNG, WEBP (Max 5 MB)</small>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label fw-bold">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" placeholder="Auto">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="btnAddSave">Save Activity</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Activity Modal -->
    <div class="modal fade" id="editActivityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editActivityForm" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Branch Activity Photo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 text-center">
                            <img id="edit_preview_img" src="" alt="Preview" style="max-height: 140px; border-radius: 6px; border: 1px solid #dee2e6;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Branch <span class="text-danger">*</span></label>
                            <select name="branch" id="edit_branch" class="form-select" required>
                                <?php foreach ($branches as $bKey => $bLabel): ?>
                                    <option value="<?= $bKey ?>"><?= htmlspecialchars($bLabel, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Activity Name <span class="text-danger">*</span></label>
                            <input type="text" name="activity_name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Replace Image (Optional)</label>
                            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label fw-bold">Sort Order</label>
                                <input type="number" name="sort_order" id="edit_sort" class="form-control">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" id="edit_status" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="btnEditSave">Update Activity</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include('include/jslinks.php'); ?>
    <script>
        $(document).ready(function () {
            $('#addActivityForm').on('submit', function (e) {
                e.preventDefault();
                var fd = new FormData(this);
                $('#btnAddSave').prop('disabled', true).text('Saving...');
                $.ajax({
                    url: '<?= base_url("Admin/ManageBranchActivities/Add") ?>',
                    type: 'POST',
                    data: fd,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (res) {
                        $('#btnAddSave').prop('disabled', false).text('Save Activity');
                        if (res.status === 'success') {
                            location.reload();
                        } else {
                            alert(res.msg || 'Error adding activity');
                        }
                    },
                    error: function () {
                        $('#btnAddSave').prop('disabled', false).text('Save Activity');
                        alert('Server error while saving.');
                    }
                });
            });

            $('.edit-activity-btn').on('click', function () {
                $('#edit_id').val($(this).data('id'));
                $('#edit_branch').val($(this).data('branch'));
                $('#edit_name').val($(this).data('name'));
                $('#edit_sort').val($(this).data('sort'));
                $('#edit_status').val($(this).data('status'));
                $('#edit_preview_img').attr('src', $(this).data('img'));
                var modal = new bootstrap.Modal(document.getElementById('editActivityModal'));
                modal.show();
            });

            $('#editActivityForm').on('submit', function (e) {
                e.preventDefault();
                var fd = new FormData(this);
                $('#btnEditSave').prop('disabled', true).text('Updating...');
                $.ajax({
                    url: '<?= base_url("Admin/ManageBranchActivities/Update") ?>',
                    type: 'POST',
                    data: fd,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (res) {
                        $('#btnEditSave').prop('disabled', false).text('Update Activity');
                        if (res.status === 'success') {
                            location.reload();
                        } else {
                            alert(res.msg || 'Error updating activity');
                        }
                    },
                    error: function () {
                        $('#btnEditSave').prop('disabled', false).text('Update Activity');
                        alert('Server error while updating.');
                    }
                });
            });

            $('.toggle-status-btn').on('click', function () {
                var btn = $(this);
                var id = btn.data('id');
                $.post('<?= base_url("Admin/ManageBranchActivities/ToggleStatus") ?>', { id: id }, function (res) {
                    if (res.status === 'success') {
                        location.reload();
                    } else {
                        alert(res.msg || 'Failed to update status');
                    }
                }, 'json');
            });

            $('.delete-activity-btn').on('click', function () {
                if (!confirm('Are you sure you want to delete this activity photo?')) return;
                var id = $(this).data('id');
                $.post('<?= base_url("Admin/ManageBranchActivities/Delete") ?>', { id: id }, function (res) {
                    if (res.status === 'success') {
                        location.reload();
                    } else {
                        alert(res.msg || 'Failed to delete');
                    }
                }, 'json');
            });
        });
    </script>
</body>

</html>
