<!doctype html>
<html lang="en">
<head>
    <title>Hiring Applications - <?= $this->data['app_name'] ?></title>
    <?php include('include/headerlinks.php'); ?>
    <style>
        .status-badge-New { background-color: #0ea5e9; color: #fff; }
        .status-badge-Under-Review { background-color: #f59e0b; color: #111827; }
        .status-badge-Shortlisted { background-color: #6366f1; color: #fff; }
        .status-badge-Interview-Scheduled { background-color: #8b5cf6; color: #fff; }
        .status-badge-Selected { background-color: #16a34a; color: #fff; }
        .status-badge-Rejected { background-color: #dc2626; color: #fff; }
        .stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #334155;
            text-decoration: none;
            transition: all 0.2s;
        }
        .stat-pill:hover, .stat-pill.active {
            background: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include('include/header.php'); ?>
        <?php include('include/sidebar.php'); ?>

        <main class="page-content">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Hiring &amp; Careers</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i class="bx bx-home-alt"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Hiring Applications</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    <a href="<?= base_url('Admin/HiringManagement') ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-sliders me-1"></i>Hiring Settings
                    </a>
                </div>
            </div>

            <input type="hidden" id="admin_hiring_csrf" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

            <!-- Status Quick Summary Pills -->
            <div class="d-flex flex-wrap gap-2 mb-3">
                <a href="<?= base_url('Admin/HiringApplications') ?>" class="stat-pill <?= empty($filters['status']) ? 'active' : '' ?>">
                    All <span class="badge bg-dark"><?= (int) $stats['total'] ?></span>
                </a>
                <?php foreach ($statuses as $st): ?>
                    <a href="<?= base_url('Admin/HiringApplications?status=' . urlencode($st)) ?>"
                       class="stat-pill <?= ($filters['status'] === $st) ? 'active' : '' ?>">
                        <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                        <span class="badge bg-secondary"><?= isset($stats[$st]) ? (int) $stats[$st] : 0 ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Search & Filters -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <form method="GET" action="<?= base_url('Admin/HiringApplications') ?>" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Search Candidate</label>
                            <input type="text" class="form-control" name="search" value="<?= htmlspecialchars($filters['search'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Name, Email, Mobile, or App ID">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Position</label>
                            <select class="form-select" name="position">
                                <option value="">All Positions</option>
                                <?php foreach ($positions as $pos): ?>
                                    <option value="<?= htmlspecialchars($pos, ENT_QUOTES, 'UTF-8') ?>" <?= ($filters['position'] === $pos) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($pos, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Status</label>
                            <select class="form-select" name="status">
                                <option value="">All Statuses</option>
                                <?php foreach ($statuses as $st): ?>
                                    <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($filters['status'] === $st) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Applied Date</label>
                            <input type="date" class="form-control" name="applied_date" value="<?= htmlspecialchars($filters['applied_date'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="col-md-1 d-flex gap-1">
                            <button type="submit" class="btn btn-primary w-100" title="Filter"><i class="bi bi-search"></i></button>
                            <a href="<?= base_url('Admin/HiringApplications') ?>" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Hiring Applications (<?= (int) $total_rows ?>)</h6>
                    <small class="text-muted">Page <?= (int) $current_page ?> of <?= (int) $total_pages ?></small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Application ID</th>
                                    <th>Candidate Name</th>
                                    <th>Email</th>
                                    <th>Mobile Number</th>
                                    <th>Applied For</th>
                                    <th>Application Date</th>
                                    <th>Status</th>
                                    <th style="min-width: 175px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($applications)): ?>
                                    <?php foreach ($applications as $app):
                                        $badge_cls = 'status-badge-' . str_replace(' ', '-', $app->application_status);
                                        $display_pos = ($app->apply_for === 'Other' && !empty($app->other_position))
                                            ? $app->other_position . ' (Other)'
                                            : $app->apply_for;
                                    ?>
                                        <tr id="app-row-<?= (int) $app->id ?>">
                                            <td>
                                                <a href="<?= base_url('Admin/HiringApplicationView/' . (int) $app->id) ?>" class="fw-bold text-primary text-decoration-none">
                                                    <?= htmlspecialchars($app->application_code, ENT_QUOTES, 'UTF-8') ?>
                                                </a>
                                            </td>
                                            <td class="fw-semibold"><?= htmlspecialchars($app->full_name, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><a href="mailto:<?= htmlspecialchars($app->email, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($app->email, ENT_QUOTES, 'UTF-8') ?></a></td>
                                            <td><a href="tel:+91<?= htmlspecialchars($app->mobile, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($app->mobile, ENT_QUOTES, 'UTF-8') ?></a></td>
                                            <td>
                                                <?= htmlspecialchars($display_pos, ENT_QUOTES, 'UTF-8') ?>
                                            </td>
                                            <td><?= htmlspecialchars($app->applied_date, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>
                                                <select class="form-select form-select-sm status-select" data-id="<?= (int) $app->id ?>" style="min-width: 155px;">
                                                    <?php foreach ($statuses as $st): ?>
                                                        <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($app->application_status === $st) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="<?= base_url('Admin/HiringApplicationView/' . (int) $app->id) ?>" class="btn btn-primary" title="View Details">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="<?= base_url('Admin/DownloadHiringResume/' . (int) $app->id) ?>" class="btn btn-success" title="Download CV (PDF)">
                                                        <i class="bi bi-file-earmark-arrow-down"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger delete-app-btn" data-id="<?= (int) $app->id ?>" data-name="<?= htmlspecialchars($app->full_name, ENT_QUOTES, 'UTF-8') ?>" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            No hiring applications found matching your criteria.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($total_pages > 1):
                        $base_q = array_filter($filters, function ($v) { return $v !== ''; });
                    ?>
                        <nav class="mt-3" aria-label="Applications pagination">
                            <ul class="pagination justify-content-end mb-0">
                                <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= base_url('Admin/HiringApplications?' . http_build_query(array_merge($base_q, array('page' => max(1, $current_page - 1))))) ?>">Previous</a>
                                </li>
                                <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                                    <li class="page-item <?= ($p === $current_page) ? 'active' : '' ?>">
                                        <a class="page-link" href="<?= base_url('Admin/HiringApplications?' . http_build_query(array_merge($base_q, array('page' => $p)))) ?>"><?= $p ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= base_url('Admin/HiringApplications?' . http_build_query(array_merge($base_q, array('page' => min($total_pages, $current_page + 1))))) ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </main>

        <div class="overlay nav-toggle-icon"></div>
        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
    </div>

    <?php include('include/jslinks.php'); ?>

    <script>
        $(document).ready(function () {
            $('.status-select').on('change', function () {
                var $sel = $(this);
                var appId = $sel.data('id');
                var newStatus = $sel.val();

                $.ajax({
                    url: '<?= base_url('Admin/UpdateHiringStatus') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        id: appId,
                        status: newStatus,
                        admin_hiring_csrf: $('#admin_hiring_csrf').val()
                    },
                    success: function (res) {
                        if (res && res.status === 'success') {
                            iziToast.success({ title: 'Updated', message: res.msg, position: 'topRight' });
                        } else {
                            iziToast.error({ title: 'Error', message: (res && res.msg) ? res.msg : 'Failed to update status.', position: 'topRight' });
                        }
                    },
                    error: function () {
                        iziToast.error({ title: 'Error', message: 'Unable to update status.', position: 'topRight' });
                    }
                });
            });

            $('.delete-app-btn').on('click', function () {
                var appId = $(this).data('id');
                var candName = $(this).data('name');

                Swal.fire({
                    title: 'Delete Application?',
                    text: 'Are you sure you want to permanently delete the application from ' + candName + '?',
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
                                id: appId,
                                admin_hiring_csrf: $('#admin_hiring_csrf').val()
                            },
                            success: function (res) {
                                if (res && res.status === 'success') {
                                    $('#app-row-' + appId).fadeOut(250, function () { $(this).remove(); });
                                    iziToast.success({ title: 'Deleted', message: res.msg, position: 'topRight' });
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
