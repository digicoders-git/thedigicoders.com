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
                <div class="ms-auto d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#manageCategoriesModal">
                        <i class="bi bi-tags me-1"></i> Manage Categories
                    </button>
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
                                    <th>Category</th>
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
                                        <td>
                                            <?php if (!empty($row->category_name)): ?>
                                                <span class="badge bg-primary"><?= htmlspecialchars($row->category_name, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php else: ?>
                                                <span class="text-muted small">Uncategorized</span>
                                            <?php endif; ?>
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
                                                    data-category-id="<?= (int) ($row->category_id ?? 0) ?>"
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
                            <select name="branch" id="add_branch" class="form-select" required>
                                <?php foreach ($branches as $bKey => $bLabel): ?>
                                    <option value="<?= $bKey ?>" <?= ($filter_branch === $bKey) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($bLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <select name="category_id" id="add_category_id" class="form-select">
                                <option value="">-- Select Category (Optional) --</option>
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
                            <label class="form-label fw-bold">Category</label>
                            <select name="category_id" id="edit_category_id" class="form-select">
                                <option value="">-- Select Category (Optional) --</option>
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

    <!-- Manage Categories Modal -->
    <div class="modal fade" id="manageCategoriesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Manage Branch Gallery Categories</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="categoryForm" class="row g-2 align-items-end mb-3 pb-3 border-bottom">
                        <input type="hidden" name="id" id="cat_id" value="">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">Branch *</label>
                            <select name="branch" id="cat_branch" class="form-select form-select-sm" required>
                                <?php foreach ($branches as $bKey => $bLabel): ?>
                                    <option value="<?= $bKey ?>" <?= ($filter_branch === $bKey) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($bLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Category Name *</label>
                            <input type="text" name="category_name" id="cat_name" class="form-control form-control-sm" placeholder="e.g. Class Training" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">Order</label>
                            <input type="number" name="sort_order" id="cat_order" class="form-control form-control-sm" placeholder="Auto">
                        </div>
                        <div class="col-md-3 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary flex-fill" id="catSaveBtn">Add Category</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="catCancelBtn">Cancel</button>
                        </div>
                    </form>

                    <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Branch</th>
                                    <th>Category Name</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($all_categories)): ?>
                                    <?php foreach ($all_categories as $cat): ?>
                                        <tr>
                                            <td><span class="badge bg-info text-dark text-uppercase"><?= htmlspecialchars($branches[$cat->branch] ?? $cat->branch, ENT_QUOTES, 'UTF-8') ?></span></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($cat->category_name, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= (int) $cat->sort_order ?></td>
                                            <td>
                                                <button type="button" class="btn btn-xs btn-sm <?= ((int) $cat->status === 1) ? 'btn-success' : 'btn-secondary' ?> toggle-cat-status-btn" data-id="<?= (int) $cat->id ?>">
                                                    <?= ((int) $cat->status === 1) ? 'Active' : 'Inactive' ?>
                                                </button>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-warning edit-cat-btn me-1"
                                                    data-id="<?= (int) $cat->id ?>"
                                                    data-branch="<?= htmlspecialchars($cat->branch, ENT_QUOTES, 'UTF-8') ?>"
                                                    data-name="<?= htmlspecialchars($cat->category_name, ENT_QUOTES, 'UTF-8') ?>"
                                                    data-order="<?= (int) $cat->sort_order ?>">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger delete-cat-btn" data-id="<?= (int) $cat->id ?>">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-3">No categories added yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include('include/jslinks.php'); ?>
    <script>
        var ALL_BRANCH_CATEGORIES = <?= json_encode($all_categories ?? array(), JSON_UNESCAPED_UNICODE) ?>;

        function populateBranchCategories(selectEl, branchVal, selectedCatId) {
            var $sel = $(selectEl);
            $sel.empty().append('<option value="">-- Select Category (Optional) --</option>');
            $.each(ALL_BRANCH_CATEGORIES, function (_, c) {
                if (String(c.branch).toLowerCase() === String(branchVal).toLowerCase() && parseInt(c.status, 10) === 1) {
                    var isSel = (parseInt(selectedCatId, 10) === parseInt(c.id, 10)) ? 'selected' : '';
                    $sel.append('<option value="' + c.id + '" ' + isSel + '>' + $('<div>').text(c.category_name).html() + '</option>');
                }
            });
        }

        $(document).ready(function () {
            populateBranchCategories('#add_category_id', $('#add_branch').val(), '');
            $('#add_branch').on('change', function () {
                populateBranchCategories('#add_category_id', $(this).val(), '');
            });
            $('#edit_branch').on('change', function () {
                populateBranchCategories('#edit_category_id', $(this).val(), '');
            });

            // Category Add / Update
            $('#categoryForm').on('submit', function (e) {
                e.preventDefault();
                var isUpdate = $('#cat_id').val() !== '';
                var url = isUpdate ? '<?= base_url("Admin/ManageBranchActivities/CategoryUpdate") ?>' : '<?= base_url("Admin/ManageBranchActivities/CategoryAdd") ?>';
                $('#catSaveBtn').prop('disabled', true);
                $.post(url, $(this).serialize(), function (res) {
                    $('#catSaveBtn').prop('disabled', false);
                    if (res.status === 'success') {
                        iziToast.success({ title: 'Success', message: res.msg || 'Category saved successfully.', position: 'topRight' });
                        setTimeout(function () { location.reload(); }, 600);
                    } else {
                        iziToast.error({ title: 'Error', message: res.msg || 'Error saving category', position: 'topRight' });
                    }
                }, 'json');
            });

            $('.edit-cat-btn').on('click', function () {
                $('#cat_id').val($(this).data('id'));
                $('#cat_branch').val($(this).data('branch'));
                $('#cat_name').val($(this).data('name'));
                $('#cat_order').val($(this).data('order'));
                $('#catSaveBtn').text('Update');
                $('#catCancelBtn').removeClass('d-none');
            });

            $('#catCancelBtn').on('click', function () {
                $('#cat_id').val('');
                $('#cat_name').val('');
                $('#cat_order').val('');
                $('#catSaveBtn').text('Add Category');
                $(this).addClass('d-none');
            });

            $('.toggle-cat-status-btn').on('click', function () {
                $.post('<?= base_url("Admin/ManageBranchActivities/CategoryToggleStatus") ?>', { id: $(this).data('id') }, function (res) {
                    if (res.status === 'success') {
                        iziToast.success({ title: 'Updated', message: 'Category status updated.', position: 'topRight' });
                        setTimeout(function () { location.reload(); }, 600);
                    } else {
                        iziToast.error({ title: 'Error', message: res.msg || 'Failed to update category status', position: 'topRight' });
                    }
                }, 'json');
            });

            $('.delete-cat-btn').on('click', function () {
                if (!confirm('Delete this category? Photos in this category will become Uncategorized.')) return;
                $.post('<?= base_url("Admin/ManageBranchActivities/CategoryDelete") ?>', { id: $(this).data('id') }, function (res) {
                    if (res.status === 'success') {
                        iziToast.success({ title: 'Deleted', message: res.msg || 'Category deleted.', position: 'topRight' });
                        setTimeout(function () { location.reload(); }, 600);
                    } else {
                        iziToast.error({ title: 'Error', message: res.msg || 'Failed to delete category', position: 'topRight' });
                    }
                }, 'json');
            });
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
                            iziToast.success({ title: 'Success', message: res.msg || 'Activity added successfully.', position: 'topRight' });
                            setTimeout(function () { location.reload(); }, 600);
                        } else {
                            iziToast.error({ title: 'Error', message: res.msg || 'Error adding activity', position: 'topRight' });
                        }
                    },
                    error: function () {
                        $('#btnAddSave').prop('disabled', false).text('Save Activity');
                        iziToast.error({ title: 'Error', message: 'Server error while saving.', position: 'topRight' });
                    }
                });
            });

            $('.edit-activity-btn').on('click', function () {
                var b = $(this).data('branch');
                var cid = $(this).data('category-id');
                $('#edit_id').val($(this).data('id'));
                $('#edit_branch').val(b);
                populateBranchCategories('#edit_category_id', b, cid);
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
                            iziToast.success({ title: 'Updated', message: res.msg || 'Activity updated successfully.', position: 'topRight' });
                            setTimeout(function () { location.reload(); }, 600);
                        } else {
                            iziToast.error({ title: 'Error', message: res.msg || 'Error updating activity', position: 'topRight' });
                        }
                    },
                    error: function () {
                        $('#btnEditSave').prop('disabled', false).text('Update Activity');
                        iziToast.error({ title: 'Error', message: 'Server error while updating.', position: 'topRight' });
                    }
                });
            });

            $('.toggle-status-btn').on('click', function () {
                var btn = $(this);
                var id = btn.data('id');
                $.post('<?= base_url("Admin/ManageBranchActivities/ToggleStatus") ?>', { id: id }, function (res) {
                    if (res.status === 'success') {
                        iziToast.success({ title: 'Updated', message: res.msg || 'Activity status updated.', position: 'topRight' });
                        setTimeout(function () { location.reload(); }, 600);
                    } else {
                        iziToast.error({ title: 'Error', message: res.msg || 'Failed to update status', position: 'topRight' });
                    }
                }, 'json');
            });

            $('.delete-activity-btn').on('click', function () {
                if (!confirm('Are you sure you want to delete this activity photo?')) return;
                var id = $(this).data('id');
                $.post('<?= base_url("Admin/ManageBranchActivities/Delete") ?>', { id: id }, function (res) {
                    if (res.status === 'success') {
                        iziToast.success({ title: 'Deleted', message: res.msg || 'Activity deleted successfully.', position: 'topRight' });
                        setTimeout(function () { location.reload(); }, 600);
                    } else {
                        iziToast.error({ title: 'Error', message: res.msg || 'Failed to delete', position: 'topRight' });
                    }
                }, 'json');
            });
        });
    </script>
</body>

</html>
