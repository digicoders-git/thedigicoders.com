<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    $is_hiring_on = isset($settings->hiring_status) && ((int) $settings->hiring_status === 1);
    $linkedin_url = !empty($settings->linkedin_url) ? $settings->linkedin_url : 'https://www.linkedin.com/company/digicoders/';
    ?>
    <title><?= $is_hiring_on ? 'Careers – Join TheDigiCoders Team' : 'Careers – Hiring Closed | TheDigiCoders' ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= $is_hiring_on ? 'Join TheDigiCoders Team | Careers' : 'Careers at TheDigiCoders' ?>" />
    <meta property="og:description" content="<?= htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8') ?>" />
    <?php include('include/headerlinks.php') ?>
    <style>
        :root {
            --dc-blue: #006DAB;
            --dc-blue-dark: #00284a;
            --dc-orange: #E76028;
            --dc-green: #00964C;
            --dc-bg: #f4f7fb;
            --dc-border: #dbe3ee;
            --dc-text: #1e293b;
            --dc-muted: #64748b;
        }

        body {
            background-color: var(--dc-bg);
        }

        .page-banner {
            height: 300px;
            display: flex;
            align-items: center;
            position: relative;
            background-size: cover;
            background-position: center;
            overflow: hidden;
            border-radius: 0;
            margin-bottom: 50px;
        }

        .page-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 109, 171, 0.9) 0%, rgba(231, 96, 40, 0.8) 100%);
            z-index: 1;
        }

        .page-banner h1 {
            font-size: 2.5rem;
            font-weight: 600;
            margin: 0;
            letter-spacing: -1px;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .page-banner p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.3rem;
            font-weight: 500;
            margin-top: 15px;
            letter-spacing: 0.5px;
        }

        .page-banner-entry {
            position: relative;
            z-index: 2;
        }

        .career-main-wrap {
            margin-top: -100px;
            padding-bottom: 70px;
            position: relative;
            z-index: 5;
        }

        .career-card {
            background: #ffffff;
            border: 1px solid #e6ecf4;
            border-radius: 14px;
            box-shadow: 0 20px 55px rgba(0, 40, 74, 0.08);
            padding: 38px 40px;
            max-width: 780px;
            margin: 0 auto;
        }

        .career-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 20px;
            margin-bottom: 26px;
            border-bottom: 1px solid #eef2f7;
        }

        .career-card-top h2 {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--dc-blue-dark);
            margin: 0;
        }

        .career-req-note {
            font-size: 0.85rem;
            color: var(--dc-muted);
        }

        .career-req-note span {
            color: #dc2626;
            font-weight: 700;
        }

        .career-field {
            margin-bottom: 20px;
        }

        .career-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--dc-text);
            margin-bottom: 7px;
        }

        .career-label i {
            color: var(--dc-blue);
            font-size: 0.85rem;
        }

        .career-label .req-star {
            color: #dc2626;
        }

        .career-label .opt-tag {
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--dc-muted);
            margin-left: 4px;
        }

        .career-input,
        .career-select,
        .career-textarea {
            width: 100%;
            border: 1.5px solid var(--dc-border);
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 0.95rem;
            color: var(--dc-text);
            background-color: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            box-sizing: border-box;
        }

        .career-input,
        .career-select {
            height: 48px;
        }

        .career-select {
            background-image: none !important;
            padding-right: 14px;
            cursor: pointer;
        }

        /* Guard against global bootstrap-select double-wrapping #apply_for */
        .bootstrap-select.career-select {
            width: 100% !important;
            height: auto !important;
            border: none !important;
            padding: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        .bootstrap-select.career-select > .dropdown-toggle {
            height: 48px !important;
            border: 1.5px solid var(--dc-border) !important;
            border-radius: 8px !important;
            background-color: #ffffff !important;
            background-image: none !important;
            padding: 11px 36px 11px 14px !important;
            font-size: 0.95rem !important;
            color: var(--dc-text) !important;
            box-shadow: none !important;
        }

        .bootstrap-select.career-select > .dropdown-toggle::after {
            display: none !important;
        }

        .career-textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.5;
        }

        .career-input:focus,
        .career-select:focus,
        .career-textarea:focus {
            outline: none;
            border-color: var(--dc-blue);
            box-shadow: 0 0 0 3.5px rgba(0, 109, 171, 0.13);
        }

        .career-input.is-invalid,
        .career-select.is-invalid,
        .career-textarea.is-invalid,
        .career-upload-box.is-invalid {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
        }

        .career-error-msg {
            display: none;
            color: #dc2626;
            font-size: 0.83rem;
            font-weight: 500;
            margin-top: 6px;
        }

        .career-error-msg.show {
            display: block;
        }

        .career-mobile-group {
            display: flex;
            align-items: stretch;
        }

        .career-mobile-prefix {
            display: inline-flex;
            align-items: center;
            padding: 0 14px;
            background: #f1f5f9;
            border: 1.5px solid var(--dc-border);
            border-right: none;
            border-radius: 8px 0 0 8px;
            color: var(--dc-blue-dark);
            font-weight: 600;
            font-size: 0.92rem;
            user-select: none;
        }

        .career-mobile-group .career-input {
            border-radius: 0 8px 8px 0;
        }

        /* Resume Upload Box */
        .career-upload-box {
            border: 2px dashed #bfd1e5;
            border-radius: 10px;
            background: #f8fbff;
            padding: 24px 20px;
            text-align: center;
            transition: all 0.2s ease;
            cursor: pointer;
            position: relative;
        }

        .career-upload-box:hover,
        .career-upload-box.drag-over {
            border-color: var(--dc-blue);
            background: #eef6fc;
        }

        .career-upload-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: rgba(0, 109, 171, 0.1);
            color: var(--dc-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .career-upload-title {
            font-size: 0.96rem;
            font-weight: 600;
            color: var(--dc-blue-dark);
            margin-bottom: 4px;
        }

        .career-upload-hint {
            font-size: 0.82rem;
            color: var(--dc-muted);
            margin: 0;
        }

        .career-file-preview {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #f0fdf4;
            border: 1.5px solid #86efac;
            border-radius: 8px;
            padding: 12px 14px;
            margin-top: 10px;
            text-align: left;
        }

        .career-file-preview.show {
            display: flex;
        }

        .career-file-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            flex: 1;
        }

        .career-file-info i {
            font-size: 22px;
            color: #dc2626;
            flex-shrink: 0;
        }

        .career-file-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dc-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        .career-file-size {
            font-size: 0.78rem;
            color: var(--dc-muted);
        }

        .career-file-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .career-file-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--dc-text);
            border-radius: 6px;
            padding: 5px 10px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .career-file-btn:hover {
            background: #f8fafc;
        }

        .career-file-btn.remove {
            border-color: #fecaca;
            color: #dc2626;
            background: #fff5f5;
        }

        .career-file-btn.remove:hover {
            background: #fee2e2;
        }

        .career-submit-btn {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--dc-blue) 0%, #005182 100%);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.25s ease;
            box-shadow: 0 8px 20px rgba(0, 109, 171, 0.25);
        }

        .career-submit-btn:hover:not(:disabled) {
            background: linear-gradient(135deg, var(--dc-orange) 0%, #c94c19 100%);
            box-shadow: 0 10px 24px rgba(231, 96, 40, 0.28);
            transform: translateY(-1px);
        }

        .career-submit-btn:disabled {
            opacity: 0.72;
            cursor: not-allowed;
            transform: none;
        }

        .career-alert {
            display: none;
            padding: 14px 16px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .career-alert.error {
            display: block;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        /* Success Card */
        .career-success-box {
            display: none;
            text-align: center;
            padding: 25px 15px;
        }

        .career-success-box.show {
            display: block;
        }

        .career-success-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #dcfce7;
            color: var(--dc-green);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 18px;
        }

        .career-ref-pill {
            display: inline-block;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 7px 14px;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dc-blue-dark);
            margin: 12px 0 22px;
        }

        /* Closed State Card */
        .career-closed-box {
            text-align: center;
            padding: 24px 12px;
        }

        .career-closed-icon {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: #fff7ed;
            border: 2px solid #fed7aa;
            color: var(--dc-orange);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 20px;
        }

        .career-closed-box h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dc-blue-dark);
            margin-bottom: 12px;
        }

        .career-closed-box p {
            font-size: 1rem;
            color: var(--dc-muted);
            max-width: 560px;
            margin: 0 auto 26px;
            line-height: 1.65;
        }

        .career-linkedin-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 28px;
            border-radius: 8px;
            background: #0a66c2;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.98rem;
            text-decoration: none !important;
            box-shadow: 0 8px 20px rgba(10, 102, 194, 0.25);
            transition: all 0.2s ease;
        }

        .career-linkedin-btn:hover {
            background: #004182;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .page-banner {
                height: 250px;
            }
            .page-banner h1 {
                font-size: 2.2rem;
                letter-spacing: -1px;
            }
            .page-banner p {
                font-size: 1.1rem;
            }
            .career-main-wrap {
                margin-top: -70px;
            }
            .career-card {
                padding: 26px 20px;
                border-radius: 10px;
            }
            .career-file-preview {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    <?php include('include/header.php') ?>

    <div class="page-content bg-white">
        <!-- Banner -->
        <div class="page-banner"
            style="background-image:url(<?= base_url('public') ?>/assets/images/banner/dct_banner.jpg);">
            <div class="container">
                <div class="page-banner-entry text-center">
                    <?php if ($is_hiring_on): ?>
                        <h1 class="text-white">Join TheDigiCoders Team</h1>
                        <p class="text-white mt-3 lead opacity-8">Build your career with us. Apply for opportunities and become a part of our team.</p>
                    <?php else: ?>
                        <h1 class="text-white">We Are Not Hiring Currently</h1>
                        <p class="text-white mt-3 lead opacity-8">Stay connected with TheDigiCoders for upcoming career opportunities.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="container career-main-wrap">
            <div class="career-card">
                <?php if ($is_hiring_on): ?>
                    <div id="careerFormWrapper">
                        <div class="career-card-top">
                            <h2>Application Form</h2>
                            <div class="career-req-note"><span>*</span> Indicates required fields</div>
                        </div>

                        <div id="careerServerAlert" class="career-alert" role="alert"></div>

                        <form id="careerApplicationForm" action="<?= base_url('career/submit') ?>" method="POST" enctype="multipart/form-data" novalidate>
                            <input type="hidden" name="hiring_csrf_token" id="hiring_csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

                            <div class="row">
                                <!-- 1. Apply For -->
                                <div class="col-md-12 career-field">
                                    <label class="career-label" for="apply_for">
                                        <i class="fa-solid fa-briefcase"></i> Apply For <span class="req-star">*</span>
                                    </label>
                                    <select class="career-select" id="apply_for" name="apply_for" required>
                                        <option value="">Select Position</option>
                                        <?php foreach ($positions as $pos): ?>
                                            <option value="<?= htmlspecialchars($pos, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($pos, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="career-error-msg" id="err_apply_for">Please select a position.</div>
                                </div>

                                <!-- Conditional Specify Position (when Other is selected) -->
                                <div class="col-md-12 career-field" id="otherPositionGroup" style="display: none;">
                                    <label class="career-label" for="other_position">
                                        <i class="fa-solid fa-pen-to-square"></i> Specify Position <span class="req-star">*</span>
                                    </label>
                                    <input type="text" class="career-input" id="other_position" name="other_position" maxlength="120" placeholder="Enter the position you are applying for">
                                    <div class="career-error-msg" id="err_other_position">Please specify the position you are applying for.</div>
                                </div>

                                <!-- 2. Full Name -->
                                <div class="col-md-12 career-field">
                                    <label class="career-label" for="full_name">
                                        <i class="fa-solid fa-user"></i> Full Name <span class="req-star">*</span>
                                    </label>
                                    <input type="text" class="career-input" id="full_name" name="full_name" maxlength="100" placeholder="Enter your full name" autocomplete="name" required>
                                    <div class="career-error-msg" id="err_full_name">Please enter your full name.</div>
                                </div>

                                <!-- 3. Email Address -->
                                <div class="col-md-6 career-field">
                                    <label class="career-label" for="email">
                                        <i class="fa-solid fa-envelope"></i> Email Address <span class="req-star">*</span>
                                    </label>
                                    <input type="email" class="career-input" id="email" name="email" maxlength="150" placeholder="example@domain.com" autocomplete="email" required>
                                    <div class="career-error-msg" id="err_email">Please enter a valid email address.</div>
                                </div>

                                <!-- 4. Mobile Number -->
                                <div class="col-md-6 career-field">
                                    <label class="career-label" for="mobile">
                                        <i class="fa-solid fa-mobile-screen-button"></i> Mobile Number <span class="req-star">*</span>
                                    </label>
                                    <div class="career-mobile-group">
                                        <span class="career-mobile-prefix">+91</span>
                                        <input type="tel" class="career-input" id="mobile" name="mobile" maxlength="10" inputmode="numeric" placeholder="10-digit mobile number" autocomplete="tel-national" required>
                                    </div>
                                    <div class="career-error-msg" id="err_mobile">Please enter a valid mobile number.</div>
                                </div>

                                <!-- 5. Message (Optional) -->
                                <div class="col-md-12 career-field">
                                    <label class="career-label" for="message">
                                        <i class="fa-solid fa-message"></i> Message <span class="opt-tag">(Optional)</span>
                                    </label>
                                    <textarea class="career-textarea" id="message" name="message" maxlength="1000" placeholder="Write a short message about yourself or your background (optional)"></textarea>
                                    <div class="career-error-msg" id="err_message">Message must not exceed 1000 characters.</div>
                                </div>

                                <!-- 6. Upload CV/Resume -->
                                <div class="col-md-12 career-field">
                                    <label class="career-label" for="resume">
                                        <i class="fa-solid fa-file-pdf"></i> Upload CV/Resume <span class="req-star">*</span>
                                    </label>
                                    <input type="file" id="resume" name="resume" accept=".pdf,application/pdf" style="display: none;">
                                    <div class="career-upload-box" id="resumeDropZone" tabindex="0" role="button" aria-label="Upload CV/Resume in PDF format (Max 2 MB)">
                                        <div class="career-upload-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </div>
                                        <div class="career-upload-title">Click to upload or drag &amp; drop your CV/Resume</div>
                                        <p class="career-upload-hint">PDF format only &bull; Maximum file size: 2 MB</p>
                                    </div>

                                    <div class="career-file-preview" id="resumeFilePreview">
                                        <div class="career-file-info">
                                            <i class="fa-solid fa-file-pdf"></i>
                                            <div style="min-width: 0;">
                                                <span class="career-file-name" id="resumeFileName"></span>
                                                <span class="career-file-size" id="resumeFileSize"></span>
                                            </div>
                                        </div>
                                        <div class="career-file-actions">
                                            <button type="button" class="career-file-btn" id="changeResumeBtn">Change</button>
                                            <button type="button" class="career-file-btn remove" id="removeResumeBtn">Remove</button>
                                        </div>
                                    </div>
                                    <div class="career-error-msg" id="err_resume">Please upload your CV in PDF format.</div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-12 mt-2">
                                    <button type="submit" class="career-submit-btn" id="careerSubmitBtn">
                                        <i class="fa-solid fa-paper-plane" id="careerSubmitIcon"></i>
                                        <span id="careerSubmitText">Submit Application</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="career-success-box" id="careerSuccessBox">
                        <div class="career-success-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <h2 style="color: var(--dc-blue-dark); font-weight: 700; margin-bottom: 10px;">Application Submitted!</h2>
                        <p style="color: var(--dc-text); font-size: 1.03rem; max-width: 520px; margin: 0 auto;" id="careerSuccessMsg">
                            Your application has been submitted successfully. Thank you for applying to TheDigiCoders!
                        </p>
                        <div class="career-ref-pill" id="careerRefBadge" style="display: none;">
                            Application ID: <span id="careerRefCode"></span>
                        </div>
                        <div class="mt-2">
                            <a href="<?= base_url() ?>" class="btn btn-primary px-4 py-2" style="background: var(--dc-blue); border: none; border-radius: 8px;">
                                <i class="fa-solid fa-house mr-1"></i> Back to Home
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="career-closed-box">
                        <div class="career-closed-icon">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <h2>We Are Not Hiring Currently</h2>
                        <p>
                            Thank you for your interest in joining TheDigiCoders. We are currently not accepting applications. Follow us on LinkedIn for future opportunities.
                        </p>
                        <a href="<?= htmlspecialchars($linkedin_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="career-linkedin-btn">
                            <i class="fa-brands fa-linkedin"></i> Follow Us on LinkedIn
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include('include/footer.php') ?>
    <?php include('include/jslinks.php') ?>

    <?php if ($is_hiring_on): ?>
    <script>
        (function () {
            function initCareerForm() {
                if (!window.jQuery) {
                    setTimeout(initCareerForm, 50);
                    return;
                }
                var $ = window.jQuery;

                // Ensure global functions.js selectpicker does not double-wrap our clean native select
                function unwrapSelectPicker() {
                    var $sel = $('#apply_for');
                    if ($.fn.selectpicker && $sel.parent().hasClass('bootstrap-select')) {
                        $sel.selectpicker('destroy');
                    }
                    $sel.show();
                }

                window.addEventListener('load', unwrapSelectPicker);
                if (window.MutationObserver) {
                    var fieldParent = document.getElementById('apply_for') ? document.getElementById('apply_for').parentNode : null;
                    if (fieldParent) {
                        var obs = new MutationObserver(function () {
                            unwrapSelectPicker();
                        });
                        obs.observe(fieldParent, { childList: true, subtree: true });
                    }
                }

                $(function () {
                    unwrapSelectPicker();
                    setTimeout(unwrapSelectPicker, 100);
                    var $select = $('#apply_for');

                    var $otherGroup = $('#otherPositionGroup');
                    var $otherInput = $('#other_position');
                    var $resumeInput = $('#resume');
                    var $dropZone = $('#resumeDropZone');
                    var $filePreview = $('#resumeFilePreview');
                    var $fileName = $('#resumeFileName');
                    var $fileSize = $('#resumeFileSize');
                    var $form = $('#careerApplicationForm');
                    var $submitBtn = $('#careerSubmitBtn');
                    var $submitIcon = $('#careerSubmitIcon');
                    var $submitText = $('#careerSubmitText');
                    var $serverAlert = $('#careerServerAlert');
                    var selectedFile = null;
                    var isSubmitting = false;

                    function showFieldError(field, msg) {
                        var $el = $('#' + field);
                        if (field === 'resume') {
                            $dropZone.addClass('is-invalid');
                        } else {
                            $el.addClass('is-invalid');
                        }
                        $('#err_' + field).text(msg).addClass('show');
                    }

                    function clearFieldError(field) {
                        var $el = $('#' + field);
                        if (field === 'resume') {
                            $dropZone.removeClass('is-invalid');
                        } else {
                            $el.removeClass('is-invalid');
                        }
                        $('#err_' + field).removeClass('show');
                    }

                    function clearAllErrors() {
                        ['apply_for', 'other_position', 'full_name', 'email', 'mobile', 'message', 'resume'].forEach(clearFieldError);
                        $serverAlert.removeClass('error').text('').hide();
                    }

                    // Position conditional field
                    $select.on('change', function () {
                        clearFieldError('apply_for');
                        if ($(this).val() === 'Other') {
                            $otherGroup.slideDown(180);
                            $otherInput.prop('required', true);
                        } else {
                            $otherGroup.slideUp(150);
                            $otherInput.prop('required', false).val('');
                            clearFieldError('other_position');
                        }
                    });

                    // Mobile input restriction: normalize pasted +91/0 and keep digits only, max 10
                    $('#mobile').on('input', function () {
                        var cleaned = this.value.replace(/\D/g, '');
                        if (cleaned.length === 12 && cleaned.indexOf('91') === 0) {
                            cleaned = cleaned.slice(2);
                        } else if (cleaned.length === 11 && cleaned.indexOf('0') === 0) {
                            cleaned = cleaned.slice(1);
                        }
                        cleaned = cleaned.slice(0, 10);
                        if (this.value !== cleaned) {
                            this.value = cleaned;
                        }
                        if (/^[6-9]\d{9}$/.test(cleaned)) {
                            clearFieldError('mobile');
                        }
                    });

                    $('#full_name').on('input', function () {
                        clearFieldError('full_name');
                    });
                    $('#email').on('input', function () {
                        clearFieldError('email');
                    });
                    $otherInput.on('input', function () {
                        clearFieldError('other_position');
                    });
                    $('#message').on('input', function () {
                        clearFieldError('message');
                    });

                    function formatBytes(bytes) {
                        if (bytes < 1024) return bytes + ' B';
                        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
                        return (bytes / 1048576).toFixed(2) + ' MB';
                    }

                    function handleSelectedFile(file) {
                        clearFieldError('resume');
                        if (!file) {
                            selectedFile = null;
                            $filePreview.removeClass('show');
                            $dropZone.show();
                            return;
                        }
                        var ext = file.name.split('.').pop().toLowerCase();
                        var isPdfMime = (file.type === 'application/pdf' || file.type === 'application/x-pdf' || file.type === '');
                        if (ext !== 'pdf' || !isPdfMime) {
                            selectedFile = null;
                            $resumeInput.val('');
                            $filePreview.removeClass('show');
                            $dropZone.show();
                            showFieldError('resume', 'Please upload your CV in PDF format.');
                            return;
                        }
                        if (file.size <= 0) {
                            selectedFile = null;
                            $resumeInput.val('');
                            showFieldError('resume', 'Selected PDF file appears to be empty.');
                            return;
                        }
                        if (file.size > 2 * 1024 * 1024) {
                            selectedFile = null;
                            $resumeInput.val('');
                            $filePreview.removeClass('show');
                            $dropZone.show();
                            showFieldError('resume', 'CV/Resume file size must not exceed 2 MB.');
                            return;
                        }

                        selectedFile = file;
                        $fileName.text(file.name);
                        $fileSize.text(formatBytes(file.size));
                        $dropZone.hide();
                        $filePreview.addClass('show');
                    }

                    $dropZone.on('click', function () {
                        $resumeInput.trigger('click');
                    });
                    $dropZone.on('keydown', function (e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            $resumeInput.trigger('click');
                        }
                    });
                    $('#changeResumeBtn').on('click', function () {
                        $resumeInput.trigger('click');
                    });
                    $('#removeResumeBtn').on('click', function () {
                        selectedFile = null;
                        $resumeInput.val('');
                        $filePreview.removeClass('show');
                        $dropZone.show();
                        clearFieldError('resume');
                    });

                    $resumeInput.on('change', function () {
                        var file = (this.files && this.files.length > 0) ? this.files[0] : null;
                        handleSelectedFile(file);
                    });

                    $dropZone.on('dragover dragenter', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        $dropZone.addClass('drag-over');
                    });
                    $dropZone.on('dragleave dragend drop', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        $dropZone.removeClass('drag-over');
                    });
                    $dropZone.on('drop', function (e) {
                        var dt = e.originalEvent.dataTransfer;
                        if (dt && dt.files && dt.files.length > 0) {
                            handleSelectedFile(dt.files[0]);
                        }
                    });

                    function validateForm() {
                        clearAllErrors();
                        var valid = true;
                        var firstErrField = null;

                        var applyFor = $.trim($select.val() || '');
                        if (!applyFor) {
                            showFieldError('apply_for', 'Please select a position.');
                            valid = false;
                            firstErrField = firstErrField || '#apply_for';
                        }

                        if (applyFor === 'Other') {
                            var otherVal = $.trim($otherInput.val() || '');
                            if (otherVal.length < 2) {
                                showFieldError('other_position', 'Please specify the position you are applying for.');
                                valid = false;
                                firstErrField = firstErrField || '#other_position';
                            }
                        }

                        var fullName = $.trim($('#full_name').val() || '');
                        if (fullName.length < 2 || !/^[a-zA-Z\s.'-]{2,100}$/.test(fullName)) {
                            showFieldError('full_name', 'Please enter your full name.');
                            valid = false;
                            firstErrField = firstErrField || '#full_name';
                        }

                        var email = $.trim($('#email').val() || '');
                        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
                            showFieldError('email', 'Please enter a valid email address.');
                            valid = false;
                            firstErrField = firstErrField || '#email';
                        }

                        var mobile = $.trim($('#mobile').val() || '');
                        if (!/^[6-9]\d{9}$/.test(mobile)) {
                            showFieldError('mobile', 'Please enter a valid mobile number.');
                            valid = false;
                            firstErrField = firstErrField || '#mobile';
                        }

                        var msg = $.trim($('#message').val() || '');
                        if (msg.length > 1000) {
                            showFieldError('message', 'Message must not exceed 1000 characters.');
                            valid = false;
                            firstErrField = firstErrField || '#message';
                        }

                        var fileObj = selectedFile || ($resumeInput[0].files && $resumeInput[0].files[0] ? $resumeInput[0].files[0] : null);
                        if (!fileObj) {
                            showFieldError('resume', 'Please upload your CV in PDF format.');
                            valid = false;
                            firstErrField = firstErrField || '#resumeDropZone';
                        } else if (fileObj.name.split('.').pop().toLowerCase() !== 'pdf') {
                            showFieldError('resume', 'Please upload your CV in PDF format.');
                            valid = false;
                            firstErrField = firstErrField || '#resumeDropZone';
                        } else if (fileObj.size > 2 * 1024 * 1024) {
                            showFieldError('resume', 'CV/Resume file size must not exceed 2 MB.');
                            valid = false;
                            firstErrField = firstErrField || '#resumeDropZone';
                        }

                        if (!valid && firstErrField) {
                            $('html, body').animate({ scrollTop: $(firstErrField).offset().top - 120 }, 250);
                        }
                        return valid;
                    }

                    $form.on('submit', function (e) {
                        e.preventDefault();
                        if (isSubmitting) return;
                        if (!validateForm()) return;

                        isSubmitting = true;
                        $submitBtn.prop('disabled', true);
                        $submitIcon.attr('class', 'fa-solid fa-spinner fa-spin');
                        $submitText.text('Submitting Application...');

                        var formData = new FormData();
                        formData.append('hiring_csrf_token', $('#hiring_csrf_token').val());
                        formData.append('apply_for', $.trim($select.val() || ''));
                        formData.append('other_position', $.trim($otherInput.val() || ''));
                        formData.append('full_name', $.trim($('#full_name').val() || ''));
                        formData.append('email', $.trim($('#email').val() || ''));
                        formData.append('mobile', $.trim($('#mobile').val() || ''));
                        formData.append('message', $.trim($('#message').val() || ''));
                        var fileObj = selectedFile || ($resumeInput[0].files && $resumeInput[0].files[0] ? $resumeInput[0].files[0] : null);
                        if (fileObj) {
                            formData.append('resume', fileObj);
                        }

                        $.ajax({
                            url: $form.attr('action'),
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            success: function (res) {
                                if (res && res.csrf_token) {
                                    $('#hiring_csrf_token').val(res.csrf_token);
                                }
                                if (res && res.status === 'success') {
                                    $('#careerFormWrapper').hide();
                                    $('#careerSuccessMsg').text(res.message || 'Your application has been submitted successfully. Thank you for applying to TheDigiCoders!');
                                    if (res.application_code) {
                                        $('#careerRefCode').text(res.application_code);
                                        $('#careerRefBadge').show();
                                    }
                                    $('#careerSuccessBox').addClass('show');
                                    $('html, body').animate({ scrollTop: 0 }, 300);
                                } else {
                                    $serverAlert.text((res && res.message) ? res.message : 'Unable to submit application. Please check the form.').addClass('error').show();
                                    if (res && res.errors) {
                                        $.each(res.errors, function (k, v) {
                                            showFieldError(k, v);
                                        });
                                    }
                                }
                            },
                            error: function (xhr) {
                                var res = null;
                                try {
                                    res = xhr.responseJSON || JSON.parse(xhr.responseText);
                                } catch (err) {
                                    res = null;
                                }
                                if (res && res.csrf_token) {
                                    $('#hiring_csrf_token').val(res.csrf_token);
                                }
                                if (res && res.hiring_closed) {
                                    location.reload();
                                    return;
                                }
                                if (res && res.errors) {
                                    $.each(res.errors, function (k, v) {
                                        showFieldError(k, v);
                                    });
                                }
                                var errMsg = (res && res.message) ? res.message : 'Something went wrong while submitting your application. Please try again.';
                                $serverAlert.text(errMsg).addClass('error').show();
                                $('html, body').animate({ scrollTop: $serverAlert.offset().top - 120 }, 250);
                            },
                            complete: function () {
                                isSubmitting = false;
                                $submitBtn.prop('disabled', false);
                                $submitIcon.attr('class', 'fa-solid fa-paper-plane');
                                $submitText.text('Submit Application');
                            }
                        });
                    });
                });
            }
            initCareerForm();
        })();
    </script>
    <?php endif; ?>
</body>
</html>
