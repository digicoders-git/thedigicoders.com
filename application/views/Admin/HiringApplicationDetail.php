<!doctype html>
<html lang="en">
<head>
    <title>Application <?= htmlspecialchars($app->application_code, ENT_QUOTES, 'UTF-8') ?> - <?= $this->data['app_name'] ?></title>
    <?php include('include/headerlinks.php'); ?>
</head>

<body>
    <div class="wrapper">
        <?php include('include/header.php'); ?>
        <?php include('include/sidebar.php'); ?>

        <main class="page-content">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Hiring Applications</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i class="bx bx-home-alt"></i></a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('Admin/HiringApplications') ?>">Applications</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($app->application_code, ENT_QUOTES, 'UTF-8') ?></li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    <a href="<?= base_url('Admin/HiringApplications') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Back to List
                    </a>
                </div>
            </div>

            <input type="hidden" id="admin_hiring_csrf" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <h5 class="mb-0 fw-bold"><?= htmlspecialchars($app->full_name, ENT_QUOTES, 'UTF-8') ?></h5>
                                <small class="text-muted">Application ID: <strong><?= htmlspecialchars($app->application_code, ENT_QUOTES, 'UTF-8') ?></strong></small>
                            </div>
                            <span id="detailStatusBadge" class="badge bg-primary fs-6 px-3 py-2"><?= htmlspecialchars($app->application_status, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="p-3 rounded bg-light border h-100">
                                        <div class="small text-muted mb-1">Full Name</div>
                                        <div class="fw-semibold"><?= htmlspecialchars($app->full_name, ENT_QUOTES, 'UTF-8') ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded bg-light border h-100">
                                        <div class="small text-muted mb-1">Application Date</div>
                                        <div class="fw-semibold"><?= htmlspecialchars($app->applied_date, ENT_QUOTES, 'UTF-8') ?> <small class="text-muted">(<?= htmlspecialchars($app->created_at, ENT_QUOTES, 'UTF-8') ?>)</small></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded bg-light border h-100">
                                        <div class="small text-muted mb-1">Email Address</div>
                                        <div class="fw-semibold"><a href="mailto:<?= htmlspecialchars($app->email, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($app->email, ENT_QUOTES, 'UTF-8') ?></a></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded bg-light border h-100">
                                        <div class="small text-muted mb-1">Mobile Number</div>
                                        <div class="fw-semibold"><a href="tel:+91<?= htmlspecialchars($app->mobile, ENT_QUOTES, 'UTF-8') ?>">+91 <?= htmlspecialchars($app->mobile, ENT_QUOTES, 'UTF-8') ?></a></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded bg-light border h-100">
                                        <div class="small text-muted mb-1">Applied For</div>
                                        <div class="fw-semibold"><?= htmlspecialchars($app->apply_for, ENT_QUOTES, 'UTF-8') ?></div>
                                    </div>
                                </div>
                                <?php if ($app->apply_for === 'Other' || !empty($app->other_position)): ?>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded bg-light border h-100">
                                            <div class="small text-muted mb-1">Custom Position</div>
                                            <div class="fw-semibold"><?= htmlspecialchars((string) $app->other_position, ENT_QUOTES, 'UTF-8') ?></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="col-12">
                                    <div class="p-3 rounded bg-light border">
                                        <div class="small text-muted mb-1">Message</div>
                                        <div style="white-space: pre-wrap;"><?= !empty($app->message) ? htmlspecialchars($app->message, ENT_QUOTES, 'UTF-8') : '<span class="text-muted fst-italic">No message provided.</span>' ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Resume Card -->
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>CV / Resume</h6>
                        </div>
                        <div class="card-body">
                            <p class="small text-muted mb-3">Protected PDF document stored securely on server.</p>
                            <div class="d-grid gap-2">
                                <a href="<?= base_url('Admin/DownloadHiringResume/' . (int) $app->id . '?mode=inline') ?>" target="_blank" class="btn btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> View CV in Browser
                                </a>
                                <a href="<?= base_url('Admin/DownloadHiringResume/' . (int) $app->id) ?>" class="btn btn-success">
                                    <i class="bi bi-download me-1"></i> Download CV (PDF)
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Danger Actions Card -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-gear-fill text-primary me-2"></i>Manage Application</h6>
                        </div>
                        <div class="card-body">
                            <label class="form-label fw-semibold" for="detailStatusSelect">Application Status</label>
                            <select class="form-select mb-3" id="detailStatusSelect">
                                <?php foreach ($statuses as $st): ?>
                                    <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($app->application_status === $st) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="d-grid gap-2">
                                <button type="button" id="updateStatusBtn" class="btn btn-primary">
                                    <i class="bi bi-check2-circle me-1"></i> Update Status
                                </button>
                                <button type="button" id="deleteAppBtn" class="btn btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i> Delete Application
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <div class="overlay nav-toggle-icon"></div>
        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
    </div>

    <?php include('include/jslinks.php'); ?>

    <script>
        $(document).ready(function () {
            $('#updateStatusBtn').on('click', function () {
                var $btn = $(this);
                var newStatus = $('#detailStatusSelect').val();
                $btn.prop('disabled', true);

                $.ajax({
                    url: '<?= base_url('Admin/UpdateHiringStatus') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        id: <?= (int) $app->id ?>,
                        status: newStatus,
                        admin_hiring_csrf: $('#admin_hiring_csrf').val()
                    },
                    success: function (res) {
                        if (res && res.status === 'success') {
                            $('#detailStatusBadge').text(newStatus);
                            iziToast.success({ title: 'Updated', message: res.msg, position: 'topRight' });
                        } else {
                            iziToast.error({ title: 'Error', message: (res && res.msg) ? res.msg : 'Failed to update status.', position: 'topRight' });
                        }
                    },
                    error: function () {
                        iziToast.error({ title: 'Error', message: 'Unable to update status.', position: 'topRight' });
                    },
                    complete: function () {
                        $btn.prop('disabled', false);
                    }
                });
            });

            $('#deleteAppBtn').on('click', function () {
                Swal.fire({
                    title: 'Delete Application?',
                    text: 'This will permanently delete this application and its uploaded resume.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, Delete'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('Admin/DeleteHiringApplication') ?>',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                id: <?= (int) $app->id ?>,
                                admin_hiring_csrf: $('#admin_hiring_csrf').val()
                            },
                            success: function (res) {
                                if (res && res.status === 'success') {
                                    iziToast.success({ title: 'Deleted', message: res.msg, position: 'topRight' });
                                    setTimeout(function () {
                                        window.location.href = '<?= base_url('Admin/HiringApplications') ?>';
                                    }, 700);
                                } else {
                                    iziToast.error({ title: 'Error', message: (res && res.msg) ? res.msg : 'Delete failed.', position: 'topRight' });
                                }
                            },
                            error: function () {
                                iziToast.error({ title: 'Error', message: 'Failed to delete application.', position: 'topRight' });
                            }
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
