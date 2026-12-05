<?php
if (defined('DG_SPLIT_OFFER_MODAL_LOADED')) {
	return;
}
define('DG_SPLIT_OFFER_MODAL_LOADED', true);

$modal_phone_raw = '9198483820';
$modal_phone_fmt = '+91 91984 83820';
$modal_wa_url    = 'https://api.whatsapp.com/send?phone=919198483820&text=' . rawurlencode('Hello DigiCoders Technologies, I want to enquire about Technical Training & Upcoming Batches.');
?>
<style>
	#offermodal {
		z-index: 2147483640 !important;
	}
	.modal-backdrop {
		z-index: 2147483630 !important;
	}
	#offermodal .modal-dialog.tt-split-modal-dialog {
		max-width: 760px !important;
		width: 92% !important;
		margin: 1rem auto !important;
		min-height: calc(100% - 2rem);
		display: flex;
		align-items: center;
	}
	#offermodal .modal-content {
		border-radius: 14px !important;
		border: 1px solid rgba(11, 37, 69, 0.1) !important;
		overflow: hidden !important;
		box-shadow: 0 20px 55px rgba(11, 37, 69, 0.28) !important;
		background: #ffffff;
		position: relative;
		width: 100%;
	}
	#offermodal .compact-close-x {
		position: absolute !important;
		top: 10px !important;
		right: 10px !important;
		z-index: 1060 !important;
		width: 30px !important;
		height: 30px !important;
		border-radius: 50%;
		background: #ffffff !important;
		color: #0B2545 !important;
		border: 1px solid #CBD5E1 !important;
		display: flex !important;
		align-items: center;
		justify-content: center;
		cursor: pointer;
		font-size: 13px;
		box-shadow: 0 3px 10px rgba(0, 0, 0, 0.16) !important;
		transition: all 0.2s ease;
	}
	#offermodal .compact-close-x:hover {
		background: #E76028 !important;
		color: #ffffff !important;
		border-color: #E76028 !important;
	}
	#offermodal .modal-body.tt-split-modal-body {
		padding: 0 !important;
		text-align: left !important;
	}
	.tt-split-modal-grid {
		display: grid !important;
		grid-template-columns: 1fr 1fr !important;
		align-items: stretch;
	}
	.tt-modal-left {
		padding: 24px 24px !important;
		background: #ffffff !important;
		display: flex;
		flex-direction: column;
		justify-content: center;
	}
	.tt-modal-badge {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		width: fit-content;
		padding: 4px 10px;
		border-radius: 50px;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.7px;
		background: rgba(231, 96, 40, 0.1);
		color: #E76028;
		border: 1px solid rgba(231, 96, 40, 0.25);
		margin-bottom: 8px;
	}
	.tt-modal-title {
		font-size: 1.24rem;
		font-weight: 800;
		color: #0B2545;
		margin: 0 0 4px;
		line-height: 1.25;
	}
	.tt-modal-sub {
		font-size: 12.5px;
		color: #64748B;
		margin: 0 0 13px;
		line-height: 1.45;
	}
	.tt-modal-left .tt-form-group {
		margin-bottom: 10px !important;
	}
	.tt-modal-left .tt-form-label {
		display: block;
		font-size: 12px;
		font-weight: 700;
		color: #0B2545;
		margin-bottom: 4px;
	}
	.tt-modal-left .tt-input {
		width: 100%;
		height: 41px !important;
		padding: 0 13px;
		border: 1.5px solid #CBD5E1;
		border-radius: 8px;
		font-size: 13.5px;
		color: #0B2545;
		background: #fff;
		box-sizing: border-box;
	}
	.tt-modal-left .tt-input:focus {
		outline: none;
		border-color: #006DAB;
		box-shadow: 0 0 0 3px rgba(0, 109, 171, 0.12);
	}
	.tt-modal-left .tt-field-error {
		display: none;
		color: #dc2626;
		font-size: 11.5px;
		font-weight: 600;
		margin-top: 3px;
	}
	.tt-modal-submit-btn {
		width: 100%;
		height: 43px;
		border: none;
		border-radius: 8px;
		background: linear-gradient(135deg, #E76028, #f2743b);
		color: #fff !important;
		font-size: 14px;
		font-weight: 700;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 7px;
		box-shadow: 0 6px 16px rgba(231, 96, 40, 0.25);
		margin-top: 2px;
	}
	.tt-modal-submit-btn:hover {
		background: linear-gradient(135deg, #c94c19, #E76028);
	}
	.tt-modal-quick-icons {
		display: flex !important;
		align-items: stretch;
		gap: 10px !important;
		margin-top: 12px !important;
		padding-top: 12px !important;
		border-top: 1px dashed #E2E8F0;
	}
	.tt-modal-quick-btn {
		flex: 1 1 0;
		display: inline-flex !important;
		align-items: center !important;
		justify-content: center !important;
		gap: 7px !important;
		padding: 10px 12px !important;
		border-radius: 8px !important;
		font-size: 13px !important;
		font-weight: 700 !important;
		line-height: 1.2 !important;
		text-decoration: none !important;
		color: #ffffff !important;
		box-shadow: 0 3px 10px rgba(11, 37, 69, 0.12);
	}
	.tt-modal-quick-btn.wa {
		background: #00964C !important;
	}
	.tt-modal-quick-btn.call {
		background: #006DAB !important;
	}
	.tt-modal-right {
		background: linear-gradient(145deg, #eef4fb 0%, #ffffff 100%) !important;
		padding: 20px 18px !important;
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		border-left: 1px solid #E2E8F0;
	}
	.tt-modal-right .compact-image-row {
		display: flex;
		gap: 8px;
		justify-content: center;
		align-items: center;
		margin-bottom: 12px !important;
		width: 100%;
	}
	.tt-modal-right .compact-img-card {
		flex: 1;
		border-radius: 8px;
		padding: 4px;
		background: #fff;
		border: 1px solid #E2E8F0;
		box-shadow: 0 6px 16px rgba(11, 37, 69, 0.08);
	}
	.tt-modal-right .compact-img-card img {
		max-height: 265px !important;
		width: 100% !important;
		object-fit: contain !important;
		border-radius: 6px;
		display: block;
		margin: 0 auto;
	}
	.tt-modal-right .compact-content-area {
		width: 100%;
		text-align: center;
	}
	.tt-modal-right .compact-desc {
		font-size: 12.5px;
		color: #475569;
		line-height: 1.45;
		margin: 0 0 11px !important;
	}
	.tt-modal-right .compact-btn-group {
		display: flex !important;
		gap: 10px !important;
		width: 100%;
	}
	.tt-modal-right .compact-btn {
		flex: 1;
		padding: 9px 12px !important;
		border-radius: 7px;
		font-size: 12.5px !important;
		font-weight: 700;
		text-decoration: none !important;
		text-align: center;
	}
	.tt-modal-right .btn-compact-dark {
		background: #1e293b;
		color: #fff !important;
	}
	.tt-modal-right .btn-compact-orange {
		background: #E76028;
		color: #fff !important;
	}

	/* Mobile: Above left/right ribbons, shifted slightly higher, wider crisp image, fits without scroll */
	@media (max-width: 767px) {
		#offermodal .modal-dialog.tt-split-modal-dialog {
			position: relative !important;
			top: auto !important;
			left: auto !important;
			margin: 10px auto !important;
			margin-left: auto !important;
			transform: none !important;
			max-width: 480px !important;
			width: 96% !important;
			min-height: calc(100% - 20px) !important;
			display: flex !important;
			align-items: center !important;
		}
		#offermodal .modal-content {
			max-height: calc(100vh - 20px) !important;
			overflow-y: auto !important;
		}
		#offermodal .compact-close-x {
			top: 10px !important;
			right: 10px !important;
			width: 30px !important;
			height: 30px !important;
			font-size: 13px !important;
		}
		.tt-split-modal-grid {
			grid-template-columns: 1fr !important;
		}
		.tt-modal-left {
			padding: 14px 16px 12px !important;
		}
		.tt-modal-badge {
			display: none !important;
		}
		.tt-modal-title {
			font-size: 17.5px !important;
			margin-bottom: 8px !important;
			padding-right: 32px;
		}
		.tt-modal-sub {
			display: none !important;
		}
		.tt-modal-left .tt-form-group {
			margin-bottom: 8px !important;
		}
		.tt-modal-left .tt-form-label {
			font-size: 12.5px !important;
			margin-bottom: 3px !important;
		}
		.tt-modal-left .tt-input {
			height: 41px !important;
			font-size: 14.5px !important;
			padding: 0 12px !important;
		}
		.tt-modal-submit-btn {
			height: 42px !important;
			font-size: 14px !important;
			margin-top: 2px;
		}
		.tt-modal-quick-icons {
			gap: 10px !important;
			margin-top: 9px !important;
			padding-top: 9px !important;
		}
		.tt-modal-quick-btn {
			padding: 9px 8px !important;
			font-size: 13px !important;
		}
		.tt-modal-right {
			border-left: none !important;
			border-top: 1px solid #E2E8F0;
			padding: 10px 16px 12px !important;
		}
		.tt-modal-right .compact-image-row {
			margin-bottom: 9px !important;
			width: 100% !important;
		}
		.tt-modal-right .compact-img-card {
			flex: 1 1 auto !important;
			width: 100% !important;
			padding: 0 !important;
			background: transparent !important;
			border: none !important;
			box-shadow: none !important;
		}
		.tt-modal-right .compact-img-card img {
			max-height: 205px !important;
			width: 100% !important;
			max-width: 235px !important;
			object-fit: contain !important;
			border-radius: 8px !important;
			box-shadow: 0 4px 12px rgba(11, 37, 69, 0.12);
			margin: 0 auto;
		}
		.tt-modal-right .compact-desc {
			display: none !important;
		}
		.tt-modal-right .compact-btn {
			padding: 8px 10px !important;
			font-size: 12.5px !important;
		}
	}
</style>

<div class="modal fade" id="offermodal" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered tt-split-modal-dialog">
		<div class="modal-content">
			<button type="button" class="compact-close-x" data-dismiss="modal" aria-label="Close">
				<i class="fa-solid fa-xmark"></i>
			</button>
			<div class="modal-body tt-split-modal-body">
				<div class="tt-split-modal-grid">
					<!-- Left Column: Quick Admission Call Back Form + WhatsApp & Call Icons -->
					<div class="tt-modal-left">
						<div class="tt-modal-badge">
							<i class="fa-solid fa-graduation-cap"></i> Admissions Open 2026
						</div>
						<h3 class="tt-modal-title">Quick Admission Call Back</h3>
						<p class="tt-modal-sub">Enter Name &amp; 10-digit Mobile for batch &amp; fee details.</p>

						<form class="js-landing-enquiry-form" data-form-id="modal" action="<?= base_url('Home/submitLandingEnquiry') ?>" method="POST" novalidate>
							<input type="hidden" name="enquiry_context" id="modal_enquiry_context" value="<?= !empty($modal_source_context) ? htmlspecialchars((string) $modal_source_context, ENT_QUOTES, 'UTF-8') : 'Offer Popup Modal' ?>" />
							<div class="tt-form-group">
								<label class="tt-form-label" for="modal_name">Full Name <span style="color:#dc2626;">*</span></label>
								<input type="text" id="modal_name" name="name" class="tt-input" placeholder="Enter your full name" maxlength="50" required />
								<div class="tt-field-error" data-err="name"></div>
							</div>
							<div class="tt-form-group">
								<label class="tt-form-label" for="modal_phone">Mobile Number <span style="color:#dc2626;">*</span></label>
								<input type="tel" id="modal_phone" name="phone" class="tt-input js-mobile-input" placeholder="10-digit mobile (6, 7, 8 or 9)" maxlength="10" inputmode="numeric" required />
								<div class="tt-field-error" data-err="phone"></div>
							</div>
							<button type="submit" class="tt-modal-submit-btn">
								<i class="fa-solid fa-paper-plane"></i> Enquiry for Admission
							</button>
						</form>

						<div class="tt-modal-quick-icons">
							<a href="<?= $modal_wa_url ?>" target="_blank" rel="noopener" class="tt-modal-quick-btn wa">
								<i class="fa-brands fa-whatsapp" style="font-size:15px;"></i> WhatsApp
							</a>
							<a href="tel:<?= $modal_phone_raw ?>" class="tt-modal-quick-btn call">
								<i class="fa-solid fa-phone"></i> Call Now
							</a>
						</div>
					</div>

					<!-- Right Column: Home Offer Modal Image(s) & Action Buttons -->
					<div class="tt-modal-right">
						<?php if (!empty($modal)): ?>
							<div class="compact-image-row <?= (count($modal) == 1) ? 'single-image' : '' ?>">
								<?php foreach ($modal as $m): ?>
									<div class="compact-img-card">
										<a target="_blank" href="<?= $m->url ?>">
											<img src="<?= base_url('public/uploads/modal_images/') . $m->image ?>"
												title="<?= htmlspecialchars((string) $m->title, ENT_QUOTES, 'UTF-8') ?>"
												alt="<?= htmlspecialchars((string) $m->title, ENT_QUOTES, 'UTF-8') ?> - DigiCoders Technologies Offer" />
										</a>
									</div>
								<?php endforeach; ?>
							</div>
							<?php if (!empty($modal_content)): ?>
								<div class="compact-content-area">
									<p class="compact-desc"><?= $modal_content->description ?></p>
									<div class="compact-btn-group">
										<a href="<?= $modal_content->btn1_url ?>" target="_blank"
											class="compact-btn btn-compact-dark"><?= $modal_content->btn1_text ?></a>
										<a href="<?= $modal_content->btn2_url ?>" target="_blank"
											class="compact-btn btn-compact-orange"><?= $modal_content->btn2_text ?></a>
									</div>
								</div>
							<?php endif; ?>
						<?php else: ?>
							<div class="compact-image-row single-image">
								<div class="compact-img-card">
									<img src="<?= base_url('public/assets/images/campus/digicoders-class1.jpg') ?>"
										alt="DigiCoders Practical Training Session" />
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	(function () {
		if (window.__dgSplitModalInit) return;
		window.__dgSplitModalInit = true;

		window.addEventListener('load', function () {
			if (window.jQuery && jQuery('#offermodal').length > 0) {
				setTimeout(function () {
					if (!jQuery('#offermodal').hasClass('show')) {
						jQuery('#offermodal').modal('show');
					}
				}, 3000);
			}
		});

		document.addEventListener('DOMContentLoaded', function () {
			document.querySelectorAll('.js-open-enquiry-modal').forEach(function (btn) {
				btn.addEventListener('click', function () {
					var modalCtx = document.getElementById('modal_enquiry_context');
					if (modalCtx) modalCtx.value = btn.getAttribute('data-context') || 'Enquire for Admission';
					if (window.jQuery && jQuery('#offermodal').length > 0) {
						jQuery('#offermodal').modal('show');
						setTimeout(function () {
							var mn = document.getElementById('modal_name');
							if (mn) mn.focus();
						}, 350);
					}
				});
			});

			document.querySelectorAll('.js-mobile-input').forEach(function (inp) {
				if (inp.dataset.dgMobBound) return;
				inp.dataset.dgMobBound = '1';
				inp.addEventListener('input', function () {
					var digits = inp.value.replace(/\D/g, '');
					if (digits.length > 0 && !/^[6-9]/.test(digits)) {
						digits = digits.replace(/^[^6-9]+/, '');
					}
					inp.value = digits.slice(0, 10);
				});
			});

			var submittedPhones = window.__dgSubmittedPhones = window.__dgSubmittedPhones || {};
			document.querySelectorAll('.js-landing-enquiry-form').forEach(function (form) {
				if (form.dataset.dgFormBound) return;
				form.dataset.dgFormBound = '1';

				form.addEventListener('submit', function (e) {
					e.preventDefault();

					var nameEl = form.querySelector('input[name="name"]');
					var phoneEl = form.querySelector('input[name="phone"]');
					var nameErrEl = form.querySelector('[data-err="name"]');
					var phoneErrEl = form.querySelector('[data-err="phone"]');
					var submitBtn = form.querySelector('button[type="submit"]');

					var nameVal = (nameEl ? nameEl.value : '').trim();
					var phoneVal = (phoneEl ? phoneEl.value : '').replace(/\D/g, '');

					if (nameErrEl) { nameErrEl.style.display = 'none'; nameErrEl.textContent = ''; }
					if (phoneErrEl) { phoneErrEl.style.display = 'none'; phoneErrEl.textContent = ''; }

					var hasErr = false;
					if (nameVal.length < 2) {
						if (nameErrEl) {
							nameErrEl.textContent = 'Please enter your full name (at least 2 characters).';
							nameErrEl.style.display = 'block';
						}
						hasErr = true;
					}
					if (!/^[6-9][0-9]{9}$/.test(phoneVal)) {
						if (phoneErrEl) {
							phoneErrEl.textContent = 'Enter a valid 10-digit mobile number starting with 6, 7, 8, or 9.';
							phoneErrEl.style.display = 'block';
						}
						hasErr = true;
					}
					if (hasErr) return;

					if (submittedPhones[phoneVal] && (Date.now() - submittedPhones[phoneVal]) < 180000) {
						if (typeof swal === 'function') {
							swal('Already Submitted', 'We already received your enquiry for ' + phoneVal + '. Our counselor will contact you shortly.', 'info');
						} else {
							alert('We already received your enquiry for ' + phoneVal + '.');
						}
						return;
					}

					var origHtml = submitBtn ? submitBtn.innerHTML : '';
					if (submitBtn) {
						submitBtn.disabled = true;
						submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Submitting...';
					}

					var fd = new FormData(form);
					fd.set('name', nameVal);
					fd.set('phone', phoneVal);

					fetch(form.getAttribute('action'), {
						method: 'POST',
						body: fd,
						headers: { 'X-Requested-With': 'XMLHttpRequest' }
					})
					.then(function (resp) { return resp.json(); })
					.then(function (res) {
						if (submitBtn) {
							submitBtn.disabled = false;
							submitBtn.innerHTML = origHtml;
						}
						if (res.status === 'success') {
							submittedPhones[phoneVal] = Date.now();
							form.reset();
							if (window.jQuery && jQuery('#offermodal').hasClass('show')) {
								jQuery('#offermodal').modal('hide');
							}
							if (typeof swal === 'function') {
								swal(res.title || 'Enquiry Submitted!', res.msg || 'Thank you! Our team will contact you shortly.', 'success');
							} else {
								alert(res.msg || 'Thank you! Your enquiry has been submitted.');
							}
						} else if (res.status === 'duplicate') {
							submittedPhones[phoneVal] = Date.now();
							if (typeof swal === 'function') {
								swal(res.title || 'Already Submitted', res.msg, 'info');
							} else {
								alert(res.msg);
							}
						} else {
							if (typeof swal === 'function') {
								swal(res.title || 'Validation Error', res.msg || 'Please check your details.', 'error');
							} else {
								alert(res.msg || 'Please check your details.');
							}
						}
					})
					.catch(function () {
						if (submitBtn) {
							submitBtn.disabled = false;
							submitBtn.innerHTML = origHtml;
						}
						if (typeof swal === 'function') {
							swal('Network Error', 'Could not submit right now. Please call +91 9198483820.', 'error');
						} else {
							alert('Could not submit right now. Please call +91 9198483820.');
						}
					});
				});
			});
		});
	})();
</script>
