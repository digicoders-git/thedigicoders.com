<!DOCTYPE html>
<html lang="en">

<head>
    <title>Manage Recruiters - <?= $this->data['app_name'] ?></title>
    <?php include('include/headerlinks.php'); ?>
</head>

<body>
    <div class="wrapper">
        <?php include('include/header.php'); ?>
        <?php include('include/sidebar.php'); ?>

        <main class="page-content">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Recruiters List</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i class="bx bx-home-alt"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Recruiters</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="card">
                <div class="card-header py-3">
                    <div class="row align-items-center m-0 g-2">
                        <div class="col-md-6">
                            <h6 class="mb-0">Manage Recruiters / Hiring Partners</h6>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#recruiterModal">
                                <i class="bi bi-plus-lg"></i> Add Recruiter
                            </button>
                        </div>
                    </div>

                    <!-- Search & Status Filter -->
                    <form method="GET" action="<?= base_url('Admin/ManageRecruiters') ?>" class="row g-2 mt-2 align-items-center">
                        <div class="col-md-5 col-sm-6">
                            <input type="text" name="search" class="form-control form-control-sm"
                                value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="Search recruiter by company name..." />
                        </div>
                        <div class="col-md-3 col-sm-4">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Status</option>
                                <option value="1" <?= (isset($status_filter) && $status_filter === '1') ? 'selected' : '' ?>>Active Only</option>
                                <option value="0" <?= (isset($status_filter) && $status_filter === '0') ? 'selected' : '' ?>>Inactive Only</option>
                            </select>
                        </div>
                        <div class="col-md-4 col-sm-12 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-search"></i> Search</button>
                            <?php if (!empty($search) || ($status_filter !== '' && $status_filter !== null)): ?>
                                <a href="<?= base_url('Admin/ManageRecruiters') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-striped table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Action</th>
                                    <th>Status</th>
                                    <th>Logo</th>
                                    <th>Company Name</th>
                                    <th>Linked Placements</th>
                                    <th>Created / Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sr = 1;
                                foreach ($userdata as $data) {
                                    $is_active = ((int) $data->status === 1);
                                    $placement_cnt = isset($data->placement_count) ? (int) $data->placement_count : 0;
                                    ?>
                                    <tr>
                                        <td><?= $sr++ ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button"
                                                    onclick="safeDeleteRecruiter(<?= (int) $data->id ?>, <?= htmlspecialchars(json_encode((string) $data->name), ENT_QUOTES, 'UTF-8') ?>, <?= $placement_cnt ?>)"
                                                    class="btn btn-sm btn-danger" title="Delete Recruiter"><i class="bi bi-trash"></i></button>
                                                <button
                                                    onclick="EditData('tbl_recruiters', <?= (int) $data->id ?>, 'Edit Recruiter')"
                                                    type="button" class="btn btn-sm btn-primary" title="Edit Recruiter"><i class="bi bi-pencil-square"></i></button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    onchange="ChangeStatus(<?= (int) $data->id ?>,'<?= (int) $data->status ?>','tbl_recruiters','<?= base_url('Admin/ChangeStatus') ?>')"
                                                    id="flexSwitchCheckChecked<?= (int) $data->id ?>" <?= $is_active ? 'checked' : '' ?>>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($data->logo) && is_file(FCPATH . 'public/uploads/recruiters/' . $data->logo)): ?>
                                                <img src="<?= base_url('public/uploads/recruiters/' . rawurlencode($data->logo)) ?>"
                                                    alt="<?= htmlspecialchars((string) $data->name, ENT_QUOTES, 'UTF-8') ?>"
                                                    style="height: 48px; max-width: 110px; object-fit: contain; background: #fff; padding: 4px; border: 1px solid #e2e8f0; border-radius: 6px;" />
                                            <?php else: ?>
                                                <span class="badge bg-light text-secondary border">No Logo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-semibold"><?= htmlspecialchars((string) $data->name, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="badge <?= $placement_cnt > 0 ? 'bg-info text-dark' : 'bg-light text-muted border' ?>">
                                                <?= $placement_cnt ?> Student(s)
                                            </span>
                                        </td>
                                        <td>
                                            <small class="d-block text-muted">Created: <?= htmlspecialchars((string) $data->created_at, ENT_QUOTES, 'UTF-8') ?></small>
                                            <?php if (!empty($data->updated_at)): ?>
                                                <small class="d-block text-muted">Updated: <?= htmlspecialchars((string) $data->updated_at, ENT_QUOTES, 'UTF-8') ?></small>
                                            <?php endif; ?>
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

    <!-- Add Recruiter Modal -->
    <div class="modal fade" id="recruiterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add Recruiter</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url() ?>Admin/ManageRecruiters/Add" enctype="multipart/form-data" method="POST" id="recruiter-form">
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label class="form-label">Company / Recruiter Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Company Name (e.g. Infosys Limited)" required />
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Company Logo <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="dropify" accept=".png,.jpg,.jpeg,.webp,.gif" data-max-file-size="500K" required />
                            <small class="text-muted">Max 500 KB (PNG, JPG, WEBP). Transparent or white background works best.</small>
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Recruiter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Safe Reassign & Delete Modal -->
    <div class="modal fade" id="reassignRecruiterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Reassign &amp; Delete Recruiter</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="reassign-delete-form">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="del_recruiter_id" />
                        <div class="alert alert-warning mb-3" id="del_recruiter_msg"></div>
                        <div class="form-group mb-2">
                            <label class="form-label fw-bold">Reassign Placed Students To <span class="text-danger">*</span></label>
                            <select name="reassign_to_id" id="reassign_to_id" class="form-select" required>
                                <option value="">-- Select Another Recruiter --</option>
                                <?php if (!empty($all_recruiters)): ?>
                                    <?php foreach ($all_recruiters as $rec): ?>
                                        <option value="<?= (int) $rec->id ?>">
                                            <?= htmlspecialchars((string) $rec->name, ENT_QUOTES, 'UTF-8') ?><?= ((int) $rec->status === 0) ? ' (Inactive)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <small class="text-muted">All placed students currently linked to this company will be moved before deletion so no placement record is orphaned.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reassign &amp; Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $('.dropify').dropify();

        $("#recruiter-form").on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    var obj = JSON.parse(data);
                    if (obj.status == 'success') {
                        iziToast.success({ title: 'Success', message: obj.msg, position: 'topRight' });
                        setTimeout(function() { location.reload(); }, 600);
                    } else {
                        iziToast.error({ title: obj.title || 'Error', message: obj.msg, position: 'topRight' });
                    }
                }
            });
        });

        function safeDeleteRecruiter(id, name, assignedCount) {
            if (assignedCount > 0) {
                $('#del_recruiter_id').val(id);
                $('#del_recruiter_msg').html('<strong>' + name + '</strong> is currently linked to <strong>' + assignedCount + ' placement record(s)</strong>. Select a replacement recruiter below before deleting.');
                $('#reassign_to_id option').prop('disabled', false);
                $('#reassign_to_id option[value="' + id + '"]').prop('disabled', true);
                $('#reassign_to_id').val('');
                new bootstrap.Modal(document.getElementById('reassignRecruiterModal')).show();
                return;
            }

            Swal.fire({
                title: 'Delete Recruiter?',
                text: 'Remove "' + name + '" permanently?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, Delete'
            }).then(function(result) {
                if (result.isConfirmed) {
                    $.post("<?= base_url('Admin/DeleteRecruiter') ?>", { id: id }, function(res) {
                        var obj = JSON.parse(res);
                        if (obj.status === 'success') {
                            iziToast.success({ title: 'Deleted', message: obj.msg, position: 'topRight' });
                            setTimeout(function() { location.reload(); }, 600);
                        } else if (obj.status === 'assigned') {
                            safeDeleteRecruiter(id, name, obj.assigned_count);
                        } else {
                            iziToast.error({ title: 'Error', message: obj.msg, position: 'topRight' });
                        }
                    });
                }
            });
        }

        $("#reassign-delete-form").on('submit', function(e) {
            e.preventDefault();
            $.post("<?= base_url('Admin/DeleteRecruiter') ?>", $(this).serialize(), function(res) {
                var obj = JSON.parse(res);
                if (obj.status === 'success') {
                    iziToast.success({ title: 'Completed', message: obj.msg, position: 'topRight' });
                    setTimeout(function() { location.reload(); }, 600);
                } else {
                    iziToast.error({ title: 'Error', message: obj.msg, position: 'topRight' });
                }
            });
        });
    </script>
</body>
</html>
