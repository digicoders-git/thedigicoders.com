<!doctype html>
<html lang="en">

<head>
    <title>Hiring Management - <?= $this->data['app_name'] ?></title>
    <?php include('include/headerlinks.php'); ?>
    <style>
        .hiring-preview-bar {
            border-radius: 8px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #fff;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .hiring-preview-bar.is-on,
        .hiring-preview-bar.is-off {
            background: linear-gradient(90deg, #001529 0%, #00284a 60%, #00345f 100%);
            border-bottom: none;
        }

        .hiring-preview-bar.is-hidden {
            opacity: 0.45;
            filter: grayscale(0.6);
        }

        .hiring-status-card {
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            padding: 16px;
            transition: all 0.2s ease;
        }

        .hiring-status-card.active-on {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .hiring-status-card.active-off {
            border-color: #d97706;
            background: #fffbeb;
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
                            <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>"><i
                                        class="bx bx-home-alt"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Hiring Management</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto d-flex gap-2">
                    <a href="<?= base_url('career/apply') ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Preview /career/apply
                    </a>
                    <a href="<?= base_url('Admin/HiringApplications') ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-people-fill me-1"></i>View Applications (<?= (int) $stats['total'] ?>)
                    </a>
                </div>
            </div>

            <?php
            $is_on = isset($settings->hiring_status) && ((int) $settings->hiring_status === 1);
            $is_visible = !isset($settings->announcement_visible) || ((int) $settings->announcement_visible === 1);
            ?>

            <!-- Live Marquee Preview -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-eye-fill text-primary me-2"></i>Live Top Announcement
                            Bar Preview</h6>
                        <span id="previewVisibilityBadge"
                            class="badge <?= $is_visible ? 'bg-success' : 'bg-secondary' ?>">
                            <?= $is_visible ? 'Visible on Website' : 'Hidden on Website' ?>
                        </span>
                    </div>
                    <div id="liveMarqueePreview"
                        class="hiring-preview-bar <?= $is_on ? 'is-on' : 'is-off' ?> <?= $is_visible ? '' : 'is-hidden' ?>">
                        <div class="d-flex align-items-center gap-2 text-truncate">
                            <span id="previewPill"
                                class="badge <?= $is_on ? 'bg-warning text-dark' : 'bg-secondary' ?>"><?= $is_on ? "WE'RE HIRING" : 'CAREERS' ?></span>
                            <span id="previewText" class="small fw-medium text-truncate">
                                <?= htmlspecialchars($is_on ? $settings->active_message : $settings->closed_message, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                        <div id="previewActionWrap" class="flex-shrink-0">
                            <?php if ($is_on): ?>
                                <span
                                    class="btn btn-sm btn-warning fw-bold px-3 py-1"><?= htmlspecialchars($settings->apply_button_text, ENT_QUOTES, 'UTF-8') ?>
                                    &rarr;</span>
                            <?php else: ?>
                                <span class="btn btn-sm btn-primary fw-bold px-3 py-1"><i
                                        class="fa-brands fa-linkedin me-1"></i>Follow on LinkedIn</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-sliders text-primary me-2"></i>Hiring Announcement &amp;
                                Recruitment Control</h5>
                        </div>
                        <div class="card-body">
                            <form id="hiringSettingsForm" action="<?= base_url('Admin/SaveHiringSettings') ?>"
                                method="POST">
                                <input type="hidden" name="admin_hiring_csrf" id="admin_hiring_csrf"
                                    value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

                                <div class="row g-3 mb-4">
                                    <!-- 1. Hiring Status ON/OFF -->
                                    <div class="col-md-6">
                                        <div id="hiringStatusCard"
                                            class="hiring-status-card <?= $is_on ? 'active-on' : 'active-off' ?>">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <label class="form-label fw-bold mb-1"
                                                        for="hiringStatusSwitch">Hiring Status</label>
                                                    <div class="small text-muted" id="hiringStatusDesc">
                                                        <?= $is_on ? 'Hiring is ON — Accepting applications.' : 'Hiring is OFF — Applications closed.' ?>
                                                    </div>
                                                </div>
                                                <div class="form-check form-switch fs-4 mb-0">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        id="hiringStatusSwitch" name="hiring_status" value="1" <?= $is_on ? 'checked' : '' ?>>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <span id="hiringStatusBadge"
                                                    class="badge <?= $is_on ? 'bg-success' : 'bg-warning text-dark' ?>">
                                                    <?= $is_on ? 'HIRING ON' : 'HIRING OFF (Default)' ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 6. Announcement Bar Visibility -->
                                    <div class="col-md-6">
                                        <div class="hiring-status-card">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <label class="form-label fw-bold mb-1"
                                                        for="visibilitySwitch">Announcement Bar Visibility</label>
                                                    <div class="small text-muted" id="visibilityDesc">
                                                        <?= $is_visible ? 'Top marquee bar is shown across website.' : 'Top marquee bar is hidden.' ?>
                                                    </div>
                                                </div>
                                                <div class="form-check form-switch fs-4 mb-0">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        id="visibilitySwitch" name="announcement_visible" value="1"
                                                        <?= $is_visible ? 'checked' : '' ?>>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <span id="visibilityStatusBadge"
                                                    class="badge <?= $is_visible ? 'bg-primary' : 'bg-secondary' ?>">
                                                    <?= $is_visible ? 'VISIBLE' : 'HIDDEN' ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Hiring Active Message -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="active_message">Hiring Active Message
                                        (When Hiring is ON) <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="active_message" name="active_message" rows="2"
                                        maxlength="500"
                                        required><?= htmlspecialchars($settings->active_message, ENT_QUOTES, 'UTF-8') ?></textarea>
                                    <small class="text-muted">Shown in the top marquee when Hiring Status is ON.</small>
                                </div>

                                <!-- 3. Hiring Closed Message -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="closed_message">Hiring Closed Message
                                        (When Hiring is OFF) <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="closed_message" name="closed_message" rows="2"
                                        maxlength="500"
                                        required><?= htmlspecialchars($settings->closed_message, ENT_QUOTES, 'UTF-8') ?></textarea>
                                    <small class="text-muted">Shown in the top marquee when Hiring Status is
                                        OFF.</small>
                                </div>

                                <div class="row g-3 mb-4">
                                    <!-- 4. Apply Now Button Text -->
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold" for="apply_button_text">Apply Now Button
                                            Text <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="apply_button_text"
                                            name="apply_button_text" maxlength="100"
                                            value="<?= htmlspecialchars($settings->apply_button_text, ENT_QUOTES, 'UTF-8') ?>"
                                            required>
                                    </div>

                                    <!-- 5. LinkedIn URL -->
                                    <div class="col-md-7">
                                        <label class="form-label fw-semibold" for="linkedin_url">LinkedIn URL <span
                                                class="text-danger">*</span></label>
                                        <input type="url" class="form-control" id="linkedin_url" name="linkedin_url"
                                            maxlength="500"
                                            value="<?= htmlspecialchars($settings->linkedin_url, ENT_QUOTES, 'UTF-8') ?>"
                                            placeholder="https://www.linkedin.com/company/digicoders/" required>
                                    </div>
                                </div>

                                <div
                                    class="d-flex flex-wrap gap-2 justify-content-between align-items-center pt-2 border-top">
                                    <small class="text-muted">
                                        Last updated:
                                        <?= !empty($settings->updated_at) ? htmlspecialchars($settings->updated_at, ENT_QUOTES, 'UTF-8') : 'Never' ?>
                                    </small>
                                    <button type="submit" id="saveHiringBtn" class="btn btn-primary px-4">
                                        <i class="bi bi-save2 me-1"></i> Save Settings
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Quick Stats & Behavior Info -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Recruitment
                                Snapshot</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Total Applications</span>
                                    <span class="badge bg-primary rounded-pill"><?= (int) $stats['total'] ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>New Applications</span>
                                    <span class="badge bg-info rounded-pill"><?= (int) $stats['New'] ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Shortlisted</span>
                                    <span
                                        class="badge bg-warning text-dark rounded-pill"><?= (int) $stats['Shortlisted'] ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Selected</span>
                                    <span class="badge bg-success rounded-pill"><?= (int) $stats['Selected'] ?></span>
                                </li>
                            </ul>
                            <div class="d-grid mt-3">
                                <a href="<?= base_url('Admin/HiringApplications') ?>"
                                    class="btn btn-outline-primary btn-sm">
                                    Go to Hiring Applications <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="fw-bold mb-2"><i class="bi bi-shield-check text-success me-2"></i>Automatic
                                Controls</h6>
                            <ul class="small text-muted ps-3 mb-0">
                                <li class="mb-1"><strong>When Hiring is ON:</strong> Top marquee shows your active
                                    message + Apply Now button; <code>/career/apply</code> accepts applications.</li>
                                <li class="mb-1"><strong>When Hiring is OFF:</strong> Top marquee shows closed message +
                                    LinkedIn link; <code>/career/apply</code> displays Hiring Closed page and backend
                                    rejects submissions.</li>
                                <li>Previously submitted applications always remain safe in the Admin Panel.</li>
                            </ul>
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
            function refreshPreview() {
                var isOn = $('#hiringStatusSwitch').is(':checked');
                var isVisible = $('#visibilitySwitch').is(':checked');
                var activeMsg = $.trim($('#active_message').val()) || 'We are hiring! Apply now and become a part of TheDigiCoders team.';
                var closedMsg = $.trim($('#closed_message').val()) || 'We are not hiring currently. For future opportunities, follow us on LinkedIn.';
                var applyText = $.trim($('#apply_button_text').val()) || 'Apply Now';

                $('#hiringStatusCard')
                    .toggleClass('active-on', isOn)
                    .toggleClass('active-off', !isOn);
                $('#hiringStatusBadge')
                    .attr('class', 'badge ' + (isOn ? 'bg-success' : 'bg-warning text-dark'))
                    .text(isOn ? 'HIRING ON' : 'HIRING OFF');
                $('#hiringStatusDesc').text(isOn ? 'Hiring is ON — Accepting applications.' : 'Hiring is OFF — Applications closed.');

                $('#visibilityStatusBadge')
                    .attr('class', 'badge ' + (isVisible ? 'bg-primary' : 'bg-secondary'))
                    .text(isVisible ? 'VISIBLE' : 'HIDDEN');
                $('#visibilityDesc').text(isVisible ? 'Top marquee bar is shown across website.' : 'Top marquee bar is hidden.');
                $('#previewVisibilityBadge')
                    .attr('class', 'badge ' + (isVisible ? 'bg-success' : 'bg-secondary'))
                    .text(isVisible ? 'Visible on Website' : 'Hidden on Website');

                var $preview = $('#liveMarqueePreview');
                $preview.toggleClass('is-on', isOn).toggleClass('is-off', !isOn).toggleClass('is-hidden', !isVisible);
                $('#previewPill')
                    .attr('class', 'badge ' + (isOn ? 'bg-warning text-dark' : 'bg-secondary'))
                    .text(isOn ? "WE'RE HIRING" : 'CAREERS');
                $('#previewText').text(isOn ? activeMsg : closedMsg);

                if (isOn) {
                    $('#previewActionWrap').html($('<span class="btn btn-sm btn-warning fw-bold px-3 py-1"></span>').text(applyText + ' →'));
                } else {
                    $('#previewActionWrap').html('<span class="btn btn-sm btn-primary fw-bold px-3 py-1"><i class="fa-brands fa-linkedin me-1"></i>Follow on LinkedIn</span>');
                }
            }

            $('#hiringStatusSwitch, #visibilitySwitch').on('change', refreshPreview);
            $('#active_message, #closed_message, #apply_button_text').on('input', refreshPreview);

            $('#hiringSettingsForm').on('submit', function (e) {
                e.preventDefault();
                var $btn = $('#saveHiringBtn');
                var formData = new FormData(this);
                if (!$('#hiringStatusSwitch').is(':checked')) {
                    formData.set('hiring_status', '0');
                }
                if (!$('#visibilitySwitch').is(':checked')) {
                    formData.set('announcement_visible', '0');
                }

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    beforeSend: function () {
                        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');
                    },
                    success: function (res) {
                        if (res && res.csrf_token) {
                            $('#admin_hiring_csrf').val(res.csrf_token);
                        }
                        if (res && res.status === 'success') {
                            iziToast.success({ title: 'Saved', message: res.msg, position: 'topRight' });
                        } else {
                            iziToast.error({ title: 'Error', message: (res && res.msg) ? res.msg : 'Failed to save.', position: 'topRight' });
                        }
                    },
                    error: function () {
                        iziToast.error({ title: 'Error', message: 'Network or server error occurred.', position: 'topRight' });
                    },
                    complete: function () {
                        $btn.prop('disabled', false).html('<i class="bi bi-save2 me-1"></i> Save Settings');
                    }
                });
            });
        });
    </script>
</body>

</html>