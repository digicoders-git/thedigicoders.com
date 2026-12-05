<!DOCTYPE html>
<html lang="en">

<head>
	<title>Online Fee Payment | DigiCoders Technologies Pvt. Ltd. - Secure Training Fees</title>
	<meta name="description"
		content="Securely pay your training fees online at DigiCoders Technologies Pvt. Ltd. We provide the best software development and IT training in Lucknow with live projects.">

	<meta name="keywords"
		content="online fee payment, DigiCoders fees, IT training fees Lucknow, software development training payment, DigiCoders Technologies Pvt. Ltd.">
	<meta property="og:title" content="Online Fee Payment | DigiCoders Technologies Pvt. Ltd. - Secure Training Fees" />
	<meta property="og:description"
		content="Securely pay your training fees online at DigiCoders Technologies Pvt. Ltd. We provide the best software development and IT training in Lucknow with live projects." />

	<?php include('include/headerlinks.php') ?>
	<style>
		:root {
			--orange: #E76028;
			--blue: #006DAB;
			--green: #00964C;
			--blue-light: #f0f7ff;
			--shadow-sm: 0 2px 8px rgba(0,0,0,0.05);
			--shadow-md: 0 10px 30px rgba(0,0,0,0.08);
		}

		body {
			background-color: #fcfdfe;
			font-family: 'Inter', sans-serif !important;
		}

		/* Banner Styling */
		.page-banner {
			height: 300px;
			display: flex;
			align-items: center;
			background-size: cover;
			background-position: center;
			position: relative;
			overflow: hidden;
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
			font-size: 3rem;
			font-weight: 700;
			position: relative;
			z-index: 2;
			letter-spacing: -1px;
		}

		/* Sidebar Styles */
		.sticky-sidebar {
			position: sticky;
			top: 100px;
		}

		.sidebar-card {
			background: #fff;
			border: 1px solid #eee;
			box-shadow: var(--shadow-sm);
			margin-bottom: 25px;
			overflow: hidden;
		}

		.sidebar-title-bx {
			padding: 15px;
			background: var(--blue-light);
			border-bottom: 1px solid #eee;
		}

		.sidebar-swiper-container {
			width: 100%;
			height: 250px;
			overflow: hidden;
			padding: 10px 15px;
			background: #f8fbff;
		}

		.sidebar-swiper-container img {
			width: 100%;
			height: 100%;
			object-fit: contain;
		}

		.btn-premium {
			display: block;
			width: 100%;
			padding: 12px;
			background: var(--blue);
			color: #fff !important;
			text-align: center;
			font-weight: 700;
			text-transform: uppercase;
			font-size: 13px;
			transition: all 0.3s ease;
		}

		.btn-premium:hover {
			background: var(--orange);
			transform: translateY(-2px);
		}

		.btn-enquiry {
			background: var(--orange);
		}

		/* Form Styling */
		.premium-form-card {
			background: #fff;
			border: 1px solid #e2e8f0;
			box-shadow: var(--shadow-md);
			padding: 40px;
			border-radius: 0;
			margin-bottom: 40px;
			border-top: 5px solid var(--blue);
		}

		.form-group label {
			font-weight: 700;
			color: #1e293b;
			margin-bottom: 8px;
			font-size: 14px;
			text-transform: uppercase;
			letter-spacing: 0.5px;
		}

		.form-control {
			border: 1px solid #e2e8f0;
			border-radius: 0;
			padding: 12px 15px;
			height: auto;
			font-size: 15px;
			transition: all 0.3s ease;
		}

		.form-control:focus {
			border-color: var(--blue);
			box-shadow: 0 0 0 3px rgba(0, 109, 171, 0.1);
		}

		.form-control[readonly] {
			background-color: #f8fafc;
			border-color: #f1f5f9;
			color: #64748b;
		}

		.btn-pay-now {
			background: var(--orange);
			color: #fff;
			border: none;
			padding: 15px 40px;
			font-size: 16px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 1px;
			cursor: pointer;
			transition: all 0.3s ease;
			box-shadow: 0 4px 15px rgba(231, 96, 40, 0.3);
		}

		.btn-pay-now:hover {
			background: var(--blue);
			transform: translateY(-2px);
			box-shadow: 0 6px 20px rgba(0, 109, 171, 0.3);
		}

		.course-features {
			list-style: none;
			padding: 0;
		}

		.course-features li {
			display: flex;
			justify-content: space-between;
			padding: 8px 0;
			border-bottom: 1px solid #f1f5f9;
			font-size: 14px;
		}

		@media (max-width: 768px) {
			.page-banner h1 { font-size: 2.2rem; }
			.premium-form-card { padding: 25px; }
		}
	</style>

</head>

<body>
	<?php include('include/header.php') ?>

	<!-- 
			
			@{
			ViewBag.Title = "Registration";
			Layout = "~/Views/Shared/_Home_layout.cshtml";
			}
		@section Styles{ -->
	<style>
		.error {
			color: red !important;
		}
	</style>
	<!-- } -->
	<div class="page-content bg-white">
		<!-- Premium Hero Banner -->
		<div class="page-banner" style="background-image:url(<?= base_url('public') ?>/assets/images/banner/dct_banner.jpg);">
			<div class="container">
				<div class="page-banner-entry text-center">
					<h1 class="text-white">Online Fee Payment</h1>
					<p class="text-white mt-3 lead">Secure & Instant Payment Portal for Training Fees</p>
				</div>
			</div>
		</div>

		<div class="content-block">
			<div class="section-area section-sp1" style="padding-top: 50px; background-image: radial-gradient(#e2e8f0 0.5px, transparent 0.5px); background-size: 20px 20px;">
				<div class="container">
					<div class="row">
						<div class="col-lg-9 col-md-12">
							<!-- Student Fee Portal Container -->
							<div class="fee-portal-card" id="studentFeePortal">

								<!-- ================= STEP 1: FEE INQUIRY FORM ================= -->
								<div id="feeInquirySection" class="fee-portal-step active">
									<div class="fee-portal-header text-center mb-4">
										<div class="fee-badge-pill">
											<i class="fa-solid fa-shield-check"></i> Official DigiCoders ERP Payment Portal
										</div>
										<h2 class="fee-main-title">Check & Pay Your Fees</h2>
										<p class="fee-main-subtitle">
											Enter your registered mobile number or DCT ID to check your pending fees and make a full or partial payment.
										</p>
									</div>

									<div class="fee-inquiry-box">
										<form id="feeInquiryForm" onsubmit="handleFeeInquiry(event)">
											<div class="form-group mb-3">
												<label for="student_identifier" class="fee-input-label">
													<i class="fa-solid fa-id-card-clip mr-1" style="color: var(--blue);"></i> Mobile Number / DCT ID <span class="text-danger">*</span>
												</label>
												<div class="input-group fee-input-group">
													<div class="input-group-prepend">
														<span class="input-group-text fee-addon"><i class="fa-solid fa-magnifying-glass"></i></span>
													</div>
													<input type="text" id="student_identifier" name="identifier" class="form-control fee-input" 
														placeholder="e.g. 9696559848 or DCT-2026-0123" autocomplete="off" autofocus>
													<div class="input-group-append">
														<button type="submit" id="btn_check_fee" class="btn fee-btn-search">
															<span class="btn-text"><i class="fa fa-arrow-right mr-1"></i> Check Fees</span>
															<span class="btn-spinner d-none"><i class="fa fa-spinner fa-spin mr-1"></i> Checking...</span>
														</button>
													</div>
												</div>
												<div class="fee-input-helper mt-2">
													<i class="fa-solid fa-circle-info text-info mr-1"></i> Enter your 10-digit registered mobile number OR student DCT ID (e.g. DCT-2026-0123).
												</div>
											</div>
										</form>

										<!-- Error Alert Box -->
										<div id="inquiry_error_box" class="fee-alert fee-alert-danger d-none mt-3" role="alert">
											<i class="fa-solid fa-triangle-exclamation mr-2"></i>
											<span id="inquiry_error_msg">Student not found.</span>
										</div>
									</div>

									<!-- Secondary Link: Student Panel Login -->
									<div class="fee-secondary-panel-link mt-4 text-center">
										<div class="panel-link-card">
											<div class="d-flex align-items-center justify-content-between flex-wrap p-3">
												<div class="d-flex align-items-center text-left mb-2 mb-md-0">
													<div class="panel-icon mr-3">
														<i class="fa-solid fa-user-graduate"></i>
													</div>
													<div>
														<h6 class="mb-0 font-weight-bold" style="color: var(--blue);">Already have credentials?</h6>
														<small class="text-muted">You can also log in to your student panel to view your full profile and training history.</small>
													</div>
												</div>
												<a href="https://student.thedigicoders.com/" target="_blank" class="btn fee-btn-portal-sm">
													Student Login <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i>
												</a>
											</div>
										</div>
									</div>
								</div>

								<!-- ================= STEP 2 & 3: STUDENT FEE DETAILS & PAYMENT ================= -->
								<div id="feeDetailsSection" class="fee-portal-step d-none">
									<!-- Verified Student Header Card -->
									<div class="student-profile-header mb-4">
										<div class="d-flex align-items-center justify-content-between flex-wrap">
											<div class="d-flex align-items-center mb-2 mb-md-0">
												<div class="student-avatar-circle mr-3">
													<i class="fa-solid fa-user-check"></i>
												</div>
												<div>
													<div class="d-flex align-items-center flex-wrap">
														<h4 class="student-name mb-0 mr-2" id="disp_student_name">Student Name</h4>
														<span class="badge fee-status-badge mr-2" id="disp_fee_status_badge">Partial</span>
													</div>
													<div class="student-meta mt-1">
														<span class="mr-3"><i class="fa-solid fa-hashtag text-muted mr-1"></i>DCT ID: <strong id="disp_student_dctid" class="text-dark">DCT-2026-0000</strong></span>
														<span><i class="fa-solid fa-mobile-screen-button text-muted mr-1"></i><span id="disp_student_identifier"></span></span>
													</div>
												</div>
											</div>
											<button type="button" class="btn btn-sm btn-outline-secondary fee-btn-reset" onclick="resetToInquiry()">
												<i class="fa-solid fa-rotate-left mr-1"></i> Change Student / Search Again
											</button>
										</div>
									</div>

									<!-- Pending Due Amount Highlight Box -->
									<div class="fee-summary-highlight mb-4">
										<div class="row align-items-center">
											<div class="col-md-7 mb-3 mb-md-0">
												<span class="summary-label text-uppercase font-weight-bold">Total Pending Fee / Due Amount</span>
												<div class="summary-amount text-primary font-weight-bolder" id="disp_due_amount">₹0</div>
												<div class="summary-subtext text-muted" id="disp_due_subtext">
													Current outstanding balance retrieved live from DigiCoders ERP.
												</div>
											</div>
											<div class="col-md-5 text-md-right">
												<div class="erp-sync-pill">
													<i class="fa-solid fa-circle-dot text-success mr-1"></i> Live Verified ERP Record
												</div>
											</div>
										</div>
									</div>

									<!-- Fully Paid State (When dueAmount <= 0 or status == 'paid') -->
									<div id="feeFullyPaidBanner" class="fee-alert fee-alert-success d-none mb-4 text-center p-4">
										<div class="mb-2" style="font-size: 2.2rem; color: #16a34a;">
											<i class="fa-solid fa-circle-check"></i>
										</div>
										<h4 class="font-weight-bold text-success mb-2">Your fees are fully paid. No pending amount.</h4>
										<p class="text-muted mb-3">All your training fees are cleared in the DigiCoders ERP system. No further payment is required.</p>
										<button type="button" class="btn fee-btn-primary" onclick="resetToInquiry()">
											<i class="fa-solid fa-magnifying-glass mr-1"></i> Search Another Student
										</button>
									</div>

									<!-- Active Payment Workflow Form (When dueAmount > 0) -->
									<div id="paymentWorkflowContainer">
										<!-- Payment Option (Full vs Partial) -->
										<div class="payment-section-card mb-4">
											<div class="section-heading-row mb-3">
												<span class="step-num-badge">1</span>
												<h5 class="section-title mb-0">Select Payment Type</h5>
											</div>

											<div class="row payment-options-row">
												<!-- Option A: Full Payment -->
												<div class="col-md-6 mb-3">
													<div class="payment-type-card active" id="optCardFull" onclick="selectPaymentType('full')">
														<div class="custom-control custom-radio">
															<input type="radio" id="pay_opt_full" name="payment_type" class="custom-control-input" value="full" checked>
															<label class="custom-control-label font-weight-bold" for="pay_opt_full">
																Pay Full Fee
															</label>
														</div>
														<p class="card-desc mb-2">Pay your complete pending fee amount.</p>
														<div class="payable-badge">
															Payable Amount: <strong id="full_payable_disp">₹0</strong>
														</div>
													</div>
												</div>

												<!-- Option B: Partial Payment -->
												<div class="col-md-6 mb-3">
													<div class="payment-type-card" id="optCardPartial" onclick="selectPaymentType('partial')">
														<div class="custom-control custom-radio">
															<input type="radio" id="pay_opt_partial" name="payment_type" class="custom-control-input" value="partial">
															<label class="custom-control-label font-weight-bold" for="pay_opt_partial">
																Pay Partial Fee
															</label>
														</div>
														<p class="card-desc mb-2">Pay any amount towards your pending fee.</p>
														<div class="payable-badge text-orange">
															Custom Amount Input
														</div>
													</div>
												</div>
											</div>

											<!-- Partial Amount Input Block -->
											<div id="partialAmountInputContainer" class="partial-input-box mt-3 d-none">
												<div class="row align-items-center">
													<div class="col-md-6 mb-3 mb-md-0">
														<label for="partial_payment_amount" class="fee-input-label">
															Enter Partial Amount (₹) <span class="text-danger">*</span>
														</label>
														<div class="input-group">
															<div class="input-group-prepend">
																<span class="input-group-text font-weight-bold">₹</span>
															</div>
															<input type="number" id="partial_payment_amount" class="form-control fee-input" 
																placeholder="e.g. 2000" min="1" step="1" oninput="handlePartialAmountChange()">
														</div>
														<small class="text-muted">Must be greater than 0 and less than or equal to current due.</small>
													</div>
													<div class="col-md-6">
														<div class="live-calc-box">
															<div class="d-flex justify-content-between mb-1">
																<span class="text-muted">Current Due:</span>
																<strong id="calc_curr_due">₹0</strong>
															</div>
															<div class="d-flex justify-content-between mb-1">
																<span class="text-muted">Partial Payment:</span>
																<strong class="text-primary" id="calc_paying_now">₹0</strong>
															</div>
															<hr class="my-1">
															<div class="d-flex justify-content-between">
																<span class="font-weight-bold">Remaining Due After Payment:</span>
																<strong class="text-danger font-weight-bold" id="calc_remaining_due">₹0</strong>
															</div>
														</div>
													</div>
												</div>
												<div id="partial_amount_error" class="text-danger font-weight-bold mt-2 small d-none"></div>
											</div>
										</div>

										<!-- Online Gateway Summary & Pay Now -->
										<div class="payment-section-card mb-4">
											<div class="section-heading-row mb-3">
												<span class="step-num-badge">2</span>
												<h5 class="section-title mb-0">Proceed to Online Payment</h5>
											</div>

											<div class="razorpay-gateway-banner mb-3">
												<div class="d-flex align-items-center justify-content-between flex-wrap">
													<div class="d-flex align-items-center mb-2 mb-md-0">
														<div class="gateway-shield-icon mr-3">
															<i class="fa-solid fa-shield-halved"></i>
														</div>
														<div>
															<h6 class="mb-1 font-weight-bold" style="color: #0f172a;">Razorpay Official Checkout (ERP Connected)</h6>
															<small class="text-muted d-block">Pay seamlessly via <strong>UPI (GPay, PhonePe, Paytm), QR Code, Debit/Credit Card, or Netbanking</strong>. Your fee receipt &amp; ERP balance update instantly.</small>
														</div>
													</div>
													<div class="payable-pill-box">
														<span class="small text-muted d-block">Total Payable</span>
														<strong class="text-primary" id="disp_final_payable" style="font-size: 1.25rem;">₹0</strong>
													</div>
												</div>
											</div>

											<!-- Submission Error Alert Box -->
											<div id="payment_error_box" class="fee-alert fee-alert-danger d-none mb-3" role="alert">
												<i class="fa-solid fa-triangle-exclamation mr-2"></i>
												<span id="payment_error_msg"></span>
											</div>

											<!-- Pay Now Button -->
											<div class="text-center mt-4">
												<button type="button" id="btn_pay_now" class="btn fee-btn-primary btn-lg px-5 py-3" onclick="initiateErpRazorpayPayment()">
													<span class="btn-text">
														<i class="fa-solid fa-lock mr-2"></i> Pay Now <span id="btn_pay_now_amt"></span>
													</span>
													<span class="btn-spinner d-none">
														<i class="fa fa-spinner fa-spin mr-2"></i> Opening Payment Gateway...
													</span>
												</button>
												<div class="mt-2 small text-muted">
													<i class="fa-solid fa-circle-check text-success mr-1"></i> 256-bit SSL Encrypted &bull; Direct DigiCoders ERP Sync
												</div>
											</div>
										</div>
									</div>
								</div>

								<!-- ================= STEP 4: RECEIPT & RESULT SCREEN ================= -->
								<div id="feeReceiptSection" class="fee-portal-step d-none">
									<div class="receipt-card">
										<!-- Status Header Banner -->
										<div class="receipt-status-banner text-center p-4" id="receiptStatusBanner">
											<div class="receipt-icon mb-2" id="receiptStatusIcon">
												<i class="fa-solid fa-circle-check"></i>
											</div>
											<h3 class="font-weight-bold mb-1" id="receiptStatusTitle">Payment Successful</h3>
											<p class="mb-0 receipt-status-msg" id="receiptStatusMsg">
												Your payment has been verified and recorded successfully in DigiCoders ERP.
											</p>
										</div>

										<!-- Receipt Body Table -->
										<div class="receipt-body p-4">
											<div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
												<span class="text-muted font-weight-bold text-uppercase small">Receipt Details</span>
												<span class="badge badge-primary px-3 py-2" id="receipt_number_badge">DCTREC-2026-000000</span>
											</div>

											<div class="table-responsive">
												<table class="table table-borderless receipt-table mb-0">
													<tbody>
														<tr>
															<th class="text-muted" style="width: 40%;">Student Name:</th>
															<td><strong id="rec_student_name" class="text-dark">-</strong></td>
														</tr>
														<tr>
															<th class="text-muted">DCT ID:</th>
															<td><code id="rec_dctid" class="font-weight-bold text-primary">-</code></td>
														</tr>
														<tr>
															<th class="text-muted">Amount Paid:</th>
															<td><span class="font-weight-bolder text-success font-size-lg" id="rec_amount_paid">₹0</span></td>
														</tr>
														<tr id="rec_row_prev_due">
															<th class="text-muted">Previous Due:</th>
															<td><span class="font-weight-bold text-dark" id="rec_prev_due">₹0</span></td>
														</tr>
														<tr>
															<th class="text-muted">Remaining Due:</th>
															<td><span class="font-weight-bold text-danger" id="rec_remaining_due">₹0</span></td>
														</tr>
														<tr>
															<th class="text-muted">Payment Mode:</th>
															<td><span class="font-weight-bold text-uppercase" id="rec_payment_mode">Online (Razorpay)</span></td>
														</tr>
														<tr id="rec_row_txnid" class="d-none">
															<th class="text-muted">Transaction / Payment ID:</th>
															<td><span class="font-weight-bold text-dark" id="rec_txnid">-</span></td>
														</tr>
														<tr>
															<th class="text-muted">Payment Status:</th>
															<td><span class="badge" id="rec_status_pill">Accepted</span></td>
														</tr>
														<tr>
															<th class="text-muted">Date &amp; Time:</th>
															<td><small class="text-muted" id="rec_timestamp">-</small></td>
														</tr>
													</tbody>
												</table>
											</div>

											<!-- Pending Verification Notice (only if API returns non-accepted status) -->
											<div id="receiptPendingNotice" class="fee-alert fee-alert-warning mt-3 d-none">
												<i class="fa-solid fa-clock-rotate-left mr-2"></i>
												<strong>Verification Pending:</strong> Payment submitted successfully. Admin verification is pending.
											</div>

											<!-- Official Receipt Download Message (Student Portal) -->
											<div class="fee-alert mt-3" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a;">
												<i class="fa-solid fa-file-invoice mr-2 text-primary"></i>
												<strong>Official Fee Receipt:</strong> To download or print your official DigiCoders fee receipt, please log in to your <a href="https://student.thedigicoders.com/" target="_blank" class="font-weight-bold text-primary" style="text-decoration: underline;">Student Portal</a>.
											</div>

											<!-- Action Buttons -->
											<div class="receipt-actions mt-4 pt-3 border-top text-center">
												<a href="https://student.thedigicoders.com/" target="_blank" class="btn fee-btn-portal mr-2 mb-2">
													<i class="fa-solid fa-right-to-bracket mr-1"></i> Login to Student Portal (Get Receipt)
												</a>
												<button type="button" class="btn fee-btn-primary mb-2" onclick="resetToInquiry()">
													<i class="fa-solid fa-magnifying-glass mr-1"></i> Make Another Payment / New Search
												</button>
											</div>
										</div>
									</div>
								</div>

							</div>

							<style>
								.razorpay-gateway-banner {
									background: #f8fbff;
									border: 1px solid #dbeafe;
									border-radius: 8px;
									padding: 18px 20px;
								}
								.gateway-shield-icon {
									width: 44px;
									height: 44px;
									border-radius: 10px;
									background: rgba(0, 109, 171, 0.1);
									color: var(--blue);
									display: flex;
									align-items: center;
									justify-content: center;
									font-size: 20px;
									flex-shrink: 0;
								}
								.payable-pill-box {
									background: #fff;
									border: 1px solid #bfdbfe;
									border-radius: 8px;
									padding: 8px 16px;
									text-align: right;
								}
							</style>

							<!-- Portal Styles -->
							<style>
								.fee-portal-card {
									background: #fff;
									border: 1px solid #e2e8f0;
									box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
									border-radius: 8px;
									padding: 35px 30px;
									margin-bottom: 40px;
									position: relative;
								}
								.fee-badge-pill {
									display: inline-block;
									padding: 6px 16px;
									background: rgba(0, 109, 171, 0.08);
									color: var(--blue);
									border-radius: 50px;
									font-size: 13px;
									font-weight: 700;
									text-transform: uppercase;
									letter-spacing: 0.5px;
									margin-bottom: 15px;
								}
								.fee-main-title {
									color: var(--blue);
									font-weight: 800;
									letter-spacing: -0.5px;
									font-size: 2rem;
									margin-bottom: 10px;
								}
								.fee-main-subtitle {
									color: #64748b;
									font-size: 1.05rem;
									max-width: 650px;
									margin: 0 auto;
									line-height: 1.6;
								}
								.fee-inquiry-box {
									max-width: 650px;
									margin: 30px auto 10px auto;
								}
								.fee-input-label {
									font-weight: 700;
									color: #1e293b;
									font-size: 13.5px;
									letter-spacing: 0.3px;
									margin-bottom: 8px;
									display: block;
								}
								.fee-input-group {
									border-radius: 6px;
									overflow: hidden;
									box-shadow: 0 2px 8px rgba(0,0,0,0.04);
								}
								.fee-addon {
									background: #f8fafc;
									border-color: #cbd5e1;
									color: var(--blue);
									padding: 12px 16px;
								}
								.fee-input {
									border-color: #cbd5e1;
									padding: 12px 16px;
									height: auto;
									font-size: 15px;
									font-weight: 500;
								}
								.fee-input:focus {
									border-color: var(--blue);
									box-shadow: 0 0 0 3px rgba(0, 109, 171, 0.15);
								}
								.fee-btn-search {
									background-color: var(--blue) !important;
									color: #fff !important;
									font-weight: 700;
									padding: 12px 24px;
									border: none;
									border-radius: 0;
									transition: all 0.3s ease;
								}
								.fee-btn-search:hover,
								.fee-btn-search:focus {
									background-color: var(--orange) !important;
									color: #fff !important;
								}
								.fee-input-helper {
									font-size: 12.5px;
									color: #64748b;
								}
								.fee-alert {
									padding: 12px 18px;
									border-radius: 6px;
									font-size: 14px;
									font-weight: 500;
								}
								.fee-alert-danger {
									background: #fef2f2;
									border: 1px solid #fecaca;
									color: #b91c1c;
								}
								.fee-alert-success {
									background: #f0fdf4;
									border: 1px solid #bbf7d0;
									color: #15803d;
								}
								.fee-alert-warning {
									background: #fffbeb;
									border: 1px solid #fde68a;
									color: #b45309;
								}
								.fee-secondary-panel-link {
									max-width: 650px;
									margin: 0 auto;
								}
								.panel-link-card {
									background: #f8fafc;
									border: 1px dashed #cbd5e1;
									border-radius: 6px;
								}
								.panel-icon {
									width: 42px;
									height: 42px;
									background: rgba(0, 109, 171, 0.1);
									color: var(--blue);
									border-radius: 50%;
									display: flex;
									align-items: center;
									justify-content: center;
									font-size: 18px;
								}
								/* Student profile card */
								.student-profile-header {
									background: #f8fbff;
									border: 1px solid #dbeafe;
									border-radius: 8px;
									padding: 20px 24px;
								}
								.student-avatar-circle {
									width: 52px;
									height: 52px;
									border-radius: 50%;
									background: var(--blue);
									color: #fff;
									display: flex;
									align-items: center;
									justify-content: center;
									font-size: 22px;
								}
								.student-name {
									color: #0f172a;
									font-weight: 800;
									font-size: 1.4rem;
								}
								.fee-status-badge {
									padding: 4px 10px;
									font-size: 11px;
									font-weight: 700;
									text-transform: uppercase;
									letter-spacing: 0.5px;
									border-radius: 4px;
								}
								.fee-status-badge.status-paid {
									background: #dcfce7;
									color: #15803d;
								}
								.fee-status-badge.status-partial {
									background: #fef3c7;
									color: #b45309;
								}
								.fee-status-badge.status-pending {
									background: #fee2e2;
									color: #b91c1c;
								}
								.student-meta {
									font-size: 13.5px;
									color: #475569;
								}
								.fee-btn-reset {
									font-weight: 600;
									font-size: 12.5px;
								}
								.fee-summary-highlight {
									background: linear-gradient(135deg, #f0f7ff 0%, #e0effe 100%);
									border: 1px solid #bfdbfe;
									border-radius: 8px;
									padding: 24px;
								}
								.summary-label {
									font-size: 13px;
									letter-spacing: 0.5px;
									color: #1e3a8a;
								}
								.summary-amount {
									font-size: 2.4rem;
									line-height: 1.1;
									margin: 4px 0 6px 0;
									color: var(--blue);
								}
								.erp-sync-pill {
									display: inline-block;
									background: #fff;
									padding: 6px 14px;
									border-radius: 50px;
									font-size: 12.5px;
									font-weight: 700;
									color: #0f172a;
									box-shadow: 0 2px 6px rgba(0,0,0,0.05);
								}
								.payment-section-card {
									background: #fff;
									border: 1px solid #e2e8f0;
									border-radius: 8px;
									padding: 24px;
								}
								.section-heading-row {
									display: flex;
									align-items: center;
								}
								.step-num-badge {
									width: 28px;
									height: 28px;
									background: var(--blue);
									color: #fff;
									border-radius: 50%;
									display: inline-flex;
									align-items: center;
									justify-content: center;
									font-weight: 800;
									font-size: 13px;
									margin-right: 12px;
								}
								.section-title {
									font-weight: 800;
									color: #1e293b;
									font-size: 1.15rem;
								}
								.payment-type-card {
									border: 2px solid #e2e8f0;
									border-radius: 8px;
									padding: 18px;
									cursor: pointer;
									transition: all 0.25s ease;
									height: 100%;
								}
								.payment-type-card:hover {
									border-color: #93c5fd;
									background: #f8fafc;
								}
								.payment-type-card.active {
									border-color: var(--blue);
									background: #eff6ff;
								}
								.payment-type-card .card-desc {
									font-size: 13px;
									color: #64748b;
									margin-left: 24px;
								}
								.payable-badge {
									margin-left: 24px;
									font-size: 14px;
									color: var(--blue);
								}
								.partial-input-box {
									background: #f8fafc;
									border: 1px dashed #cbd5e1;
									border-radius: 8px;
									padding: 20px;
								}
								.live-calc-box {
									background: #fff;
									border: 1px solid #e2e8f0;
									border-radius: 6px;
									padding: 12px 16px;
									font-size: 13.5px;
								}
								.payment-mode-card {
									border: 2px solid #e2e8f0;
									border-radius: 8px;
									padding: 18px 14px;
									text-align: center;
									cursor: pointer;
									transition: all 0.25s ease;
									height: 100%;
									display: flex;
									flex-direction: column;
									align-items: center;
								}
								.payment-mode-card:hover {
									border-color: #93c5fd;
									background: #f8fafc;
									transform: translateY(-2px);
								}
								.payment-mode-card.active {
									border-color: var(--orange);
									background: #fff7ed;
									box-shadow: 0 4px 12px rgba(231, 96, 40, 0.12);
								}
								.payment-mode-card .mode-icon {
									font-size: 24px;
									color: var(--blue);
									margin-bottom: 8px;
								}
								.payment-mode-card.active .mode-icon {
									color: var(--orange);
								}
								.payment-mode-card .mode-title {
									font-weight: 800;
									font-size: 15px;
									color: #0f172a;
									margin-bottom: 4px;
								}
								.mode-badge {
									display: inline-block;
									font-size: 10px;
									font-weight: 700;
									text-transform: uppercase;
									padding: 2px 8px;
									border-radius: 4px;
									margin-bottom: 8px;
								}
								.badge-instant {
									background: #dcfce7;
									color: #166534;
								}
								.badge-pending {
									background: #fef3c7;
									color: #92400e;
								}
								.payment-mode-card .mode-desc {
									font-size: 11.5px;
									color: #64748b;
									line-height: 1.4;
									margin-bottom: 0;
								}
								.mode-notice-banner {
									background: #f0fdf4;
									border: 1px solid #bbf7d0;
									padding: 10px 14px;
									border-radius: 6px;
									font-size: 13px;
									color: #166534;
								}
								.txn-input-container {
									background: #fdf2f8;
									border: 1px dashed #f472b6;
									border-radius: 8px;
									padding: 16px;
								}
								.fee-btn-primary {
									background-color: var(--orange) !important;
									color: #fff !important;
									border: none;
									border-radius: 6px;
									font-weight: 700;
									padding: 12px 32px;
									font-size: 15px;
									text-transform: uppercase;
									letter-spacing: 0.5px;
									box-shadow: 0 4px 12px rgba(231, 96, 40, 0.25);
									transition: all 0.3s ease;
								}
								.fee-btn-primary:hover,
								.fee-btn-primary:focus {
									background-color: var(--blue) !important;
									color: #fff !important;
									transform: translateY(-2px);
									box-shadow: 0 6px 16px rgba(0, 109, 171, 0.3);
								}
								.fee-btn-portal {
									display: inline-block;
									background-color: var(--blue) !important;
									color: #fff !important;
									border: 2px solid var(--blue) !important;
									border-radius: 6px;
									font-weight: 700;
									padding: 10px 24px;
									font-size: 14.5px;
									text-decoration: none !important;
									box-shadow: 0 4px 12px rgba(0, 109, 171, 0.22);
									transition: all 0.25s ease;
								}
								.fee-btn-portal:hover,
								.fee-btn-portal:focus,
								.fee-btn-portal:active {
									background-color: #005485 !important;
									border-color: #005485 !important;
									color: #fff !important;
									transform: translateY(-2px);
									box-shadow: 0 6px 16px rgba(0, 109, 171, 0.32);
								}
								.fee-btn-portal-sm {
									display: inline-block;
									background-color: #fff !important;
									color: var(--blue) !important;
									border: 1.5px solid var(--blue) !important;
									border-radius: 6px;
									font-weight: 700;
									font-size: 13px;
									padding: 7px 14px;
									text-decoration: none !important;
									transition: all 0.25s ease;
								}
								.fee-btn-portal-sm:hover,
								.fee-btn-portal-sm:focus,
								.fee-btn-portal-sm:active {
									background-color: var(--blue) !important;
									color: #fff !important;
								}
								.receipt-card {
									border: 1px solid #e2e8f0;
									border-radius: 8px;
									overflow: hidden;
									box-shadow: 0 6px 20px rgba(0,0,0,0.05);
								}
								.receipt-status-banner.banner-success {
									background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);
									color: #ffffff !important;
								}
								.receipt-status-banner.banner-warning {
									background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
									color: #ffffff !important;
								}
								.receipt-status-banner h3,
								.receipt-status-banner p,
								.receipt-status-banner .receipt-icon,
								.receipt-status-banner .receipt-icon i {
									color: #ffffff !important;
								}
								.receipt-icon {
									font-size: 3rem;
								}
								.receipt-table th {
									padding: 10px 12px;
									font-size: 14px;
								}
								.receipt-table td {
									padding: 10px 12px;
									font-size: 14.5px;
								}
								.font-size-lg {
									font-size: 1.25rem;
								}
								@media (max-width: 768px) {
									.fee-portal-card { padding: 25px 15px; }
									.fee-main-title { font-size: 1.6rem; }
									.summary-amount { font-size: 1.8rem; }
									.student-name { font-size: 1.2rem; }
									.fee-btn-primary { width: 100%; }
								}
							</style>
						</div>

						<!-- Sidebar: Institutional Parity -->
						<div class="col-lg-3 col-md-12">
							<div class="sticky-sidebar">
								<?php
								$CI_pl_sb = &get_instance();
                                $CI_pl_sb->load->model('Placement_model');
                                $placements = $CI_pl_sb->Placement_model->get_placements(array('sort' => 'latest'), 12, 0);
								if (!empty($placements)) {
									?>
									<div class="sidebar-card">
										<div class="sidebar-title-bx text-center">
											<h5 class="mb-0" style="color: var(--blue); font-weight: 800; font-size: 16px; letter-spacing: 1px;">LATEST PLACEMENT</h5>
										</div>
										<?php include(APPPATH . 'views/Home/include/sidebar_placement_widget.php'); ?>

										<div class="p-3 pt-2">
											<?php $contacts = $this->db->get_where('tbl_contact_numbers', ['status' => 'true'])->result(); ?>
											<div class="contact-info text-center">
												<h5 class="mb-2" style="color: var(--blue); font-weight: 800; font-size: 14px; border-bottom: 2px solid var(--orange); display: inline-block; padding-bottom: 2px;">Connect With Us</h5>
												<div class="row no-gutters">
													<?php foreach ($contacts as $c) { ?>
														<div class="col-12 mb-1">
															<div class="d-flex align-items-center justify-content-center">
																<i class="<?= ($c->type == 'Landline') ? 'ti-headphone-alt' : 'ti-mobile' ?> mr-2" style="color: var(--orange); font-size: 13px;"></i>
																<?php 
																$num = $c->number;
																$display_num = (strlen($num) == 10 && is_numeric($num)) ? '+91 ' . $num : $num;
																?>
																<a href="tel:<?= $num ?>" style="color: #333; font-weight: 700; font-size: 12.5px;"><?= $display_num ?></a>
															</div>
														</div>
													<?php } ?>
												</div>
											</div>

											<div class="text-center py-1">
												<a href="<?= base_url() ?>Home/Placement" style="color: var(--blue); font-weight: 800; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">VIEW ALL SELECTIONS <i class="fa fa-arrow-right ml-1"></i></a>
											</div>

											<div class="row no-gutters mt-2">
												<div class="col-6 pr-1">
													<a href="<?= base_url() ?>Home/Registration" class="btn-premium" style="padding: 10px 5px; font-size: 13px;">Register</a>
												</div>
												<div class="col-6 pl-1" data-toggle="modal" data-target="#exampleModal">
													<a class="btn-premium btn-enquiry" style="cursor:pointer; padding: 10px 5px; font-size: 13px; color:white !important">Enquiry</a>
												</div>
											</div>
										</div>
									</div>
								<?php } ?>

								
							</div>
						</div>


					</div>
				</div>
			</div>
		</div>
	</div>

	
	<?php include('include/footer.php') ?>
	<?php include('include/jslinks.php') ?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
			if (typeof Swiper !== 'undefined') {
				new Swiper(".side-placement-swiper", {
					slidesPerView: 1,
					spaceBetween: 0,
					loop: true,
					autoplay: { delay: 3000, disableOnInteraction: false },
					speed: 1000
				});
			}
		});
	</script>

	<!-- Razorpay Standard Checkout -->
	<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

	<!-- DigiCoders Student Fee Portal Script -->
	<script>
		// Student Fee Portal State
		var feeState = {
			identifier: '',
			studentData: null,
			paymentType: 'full', // 'full' or 'partial'
			effectiveAmount: 0,
			isSubmitting: false
		};

		function formatCurrency(num) {
			return '₹' + Number(num || 0).toLocaleString('en-IN');
		}

		function setPayButtonLoading(loading, labelText) {
			var btn = document.getElementById('btn_pay_now');
			if (!btn) return;
			btn.disabled = !!loading;
			var txtEl = btn.querySelector('.btn-text');
			var spinEl = btn.querySelector('.btn-spinner');
			if (loading) {
				if (txtEl) txtEl.classList.add('d-none');
				if (spinEl) {
					spinEl.innerHTML = '<i class="fa fa-spinner fa-spin mr-2"></i> ' + (labelText || 'Processing...');
					spinEl.classList.remove('d-none');
				}
			} else {
				if (txtEl) txtEl.classList.remove('d-none');
				if (spinEl) spinEl.classList.add('d-none');
			}
		}

		function updatePayableDisplay(amount) {
			var validAmt = (amount > 0) ? amount : 0;
			var dispEl = document.getElementById('disp_final_payable');
			var btnAmtEl = document.getElementById('btn_pay_now_amt');
			if (dispEl) dispEl.textContent = formatCurrency(validAmt);
			if (btnAmtEl) btnAmtEl.textContent = validAmt > 0 ? '(' + formatCurrency(validAmt) + ')' : '';
		}

		// Handle Fee Inquiry
		function handleFeeInquiry(e) {
			if (e) e.preventDefault();
			var rawId = document.getElementById('student_identifier').value.trim();
			var errBox = document.getElementById('inquiry_error_box');
			var errMsg = document.getElementById('inquiry_error_msg');
			var btn = document.getElementById('btn_check_fee');

			errBox.classList.add('d-none');

			if (!rawId) {
				errMsg.textContent = 'Please enter your registered mobile number or DCT ID.';
				errBox.classList.remove('d-none');
				document.getElementById('student_identifier').focus();
				return false;
			}

			var isMobile = /^[6-9]\d{9}$/.test(rawId);
			var isDct = /^DCT[-_]?[A-Za-z0-9\-_]+$/i.test(rawId);
			if (!isMobile && !isDct && rawId.length < 4) {
				errMsg.textContent = 'Please enter a valid 10-digit mobile number or student DCT ID (e.g. DCT-2026-0123).';
				errBox.classList.remove('d-none');
				return false;
			}

			btn.disabled = true;
			btn.querySelector('.btn-text').classList.add('d-none');
			btn.querySelector('.btn-spinner').classList.remove('d-none');

			var formData = new FormData();
			formData.append('identifier', rawId);

			fetch('<?= base_url("pay-fee/check-due") ?>', {
				method: 'POST',
				body: formData
			})
			.then(function(res) {
				return res.json().then(function(data) {
					return { status: res.status, ok: res.ok, data: data };
				});
			})
			.then(function(response) {
				btn.disabled = false;
				btn.querySelector('.btn-text').classList.remove('d-none');
				btn.querySelector('.btn-spinner').classList.add('d-none');

				if (response.data && response.data.success) {
					feeState.identifier = rawId;
					feeState.studentData = response.data;
					renderStudentDetails(response.data);
				} else {
					var msg = (response.data && response.data.message) ? response.data.message : 'Student not found with this mobile number or DCT ID.';
					errMsg.textContent = msg;
					errBox.classList.remove('d-none');
				}
			})
			.catch(function() {
				btn.disabled = false;
				btn.querySelector('.btn-text').classList.remove('d-none');
				btn.querySelector('.btn-spinner').classList.add('d-none');
				errMsg.textContent = 'Unable to connect to fee server. Please check your internet connection and try again.';
				errBox.classList.remove('d-none');
			});

			return false;
		}

		// Render Details Screen
		function renderStudentDetails(data) {
			document.getElementById('feeInquirySection').classList.add('d-none');
			document.getElementById('feeDetailsSection').classList.remove('d-none');
			document.getElementById('feeReceiptSection').classList.add('d-none');
			document.getElementById('payment_error_box').classList.add('d-none');

			document.getElementById('disp_student_name').textContent = data.name || 'Student';
			document.getElementById('disp_student_dctid').textContent = data.dctId || '-';
			document.getElementById('disp_student_identifier').textContent = feeState.identifier;

			var badge = document.getElementById('disp_fee_status_badge');
			badge.className = 'badge fee-status-badge';
			var status = (data.feeStatus || 'pending').toLowerCase();
			if (status === 'paid' || Number(data.dueAmount) <= 0) {
				badge.classList.add('status-paid');
				badge.textContent = 'Fully Paid';
			} else if (status === 'partial') {
				badge.classList.add('status-partial');
				badge.textContent = 'Partial Due';
			} else {
				badge.classList.add('status-pending');
				badge.textContent = 'Pending Due';
			}

			var due = Number(data.dueAmount || 0);
			document.getElementById('disp_due_amount').textContent = formatCurrency(due);
			document.getElementById('full_payable_disp').textContent = formatCurrency(due);
			document.getElementById('calc_curr_due').textContent = formatCurrency(due);

			if (due <= 0 || status === 'paid') {
				document.getElementById('feeFullyPaidBanner').classList.remove('d-none');
				document.getElementById('paymentWorkflowContainer').classList.add('d-none');
			} else {
				document.getElementById('feeFullyPaidBanner').classList.add('d-none');
				document.getElementById('paymentWorkflowContainer').classList.remove('d-none');
				selectPaymentType('full');
			}

			document.getElementById('studentFeePortal').scrollIntoView({ behavior: 'smooth', block: 'start' });
		}

		// Reset to Inquiry Search
		function resetToInquiry() {
			feeState.identifier = '';
			feeState.studentData = null;
			feeState.paymentType = 'full';
			feeState.effectiveAmount = 0;
			feeState.isSubmitting = false;
			setPayButtonLoading(false);

			document.getElementById('inquiry_error_box').classList.add('d-none');
			document.getElementById('payment_error_box').classList.add('d-none');
			document.getElementById('partial_payment_amount').value = '';

			document.getElementById('feeInquirySection').classList.remove('d-none');
			document.getElementById('feeDetailsSection').classList.add('d-none');
			document.getElementById('feeReceiptSection').classList.add('d-none');

			document.getElementById('student_identifier').focus();
			document.getElementById('studentFeePortal').scrollIntoView({ behavior: 'smooth', block: 'start' });
		}

		// Payment Type Switcher
		function selectPaymentType(type) {
			feeState.paymentType = type;
			var due = Number(feeState.studentData ? feeState.studentData.dueAmount : 0);

			var cardFull = document.getElementById('optCardFull');
			var cardPartial = document.getElementById('optCardPartial');
			var partialContainer = document.getElementById('partialAmountInputContainer');
			document.getElementById('payment_error_box').classList.add('d-none');

			if (type === 'full') {
				cardFull.classList.add('active');
				cardPartial.classList.remove('active');
				document.getElementById('pay_opt_full').checked = true;
				partialContainer.classList.add('d-none');
				feeState.effectiveAmount = due;
				updatePayableDisplay(due);
			} else {
				cardFull.classList.remove('active');
				cardPartial.classList.add('active');
				document.getElementById('pay_opt_partial').checked = true;
				partialContainer.classList.remove('d-none');
				document.getElementById('partial_payment_amount').max = due;
				handlePartialAmountChange();
			}
		}

		// Handle Partial Amount Input & Real-Time Calculation
		function handlePartialAmountChange() {
			var input = document.getElementById('partial_payment_amount');
			var err = document.getElementById('partial_amount_error');
			var due = Number(feeState.studentData ? feeState.studentData.dueAmount : 0);
			var entered = parseFloat(input.value) || 0;

			err.classList.add('d-none');
			err.textContent = '';

			if (entered <= 0 && input.value !== '') {
				err.textContent = 'Payment amount must be greater than ₹0.';
				err.classList.remove('d-none');
			} else if (entered > due) {
				err.textContent = 'Payment amount cannot exceed total pending fee of ' + formatCurrency(due) + '.';
				err.classList.remove('d-none');
			}

			var remaining = Math.max(0, due - entered);
			document.getElementById('calc_paying_now').textContent = formatCurrency(entered);
			document.getElementById('calc_remaining_due').textContent = formatCurrency(remaining);
			feeState.effectiveAmount = entered;
			updatePayableDisplay(entered <= due ? entered : 0);
		}

		// Step 1 of Checkout: Create ERP Razorpay Order & Open Razorpay Gateway
		function initiateErpRazorpayPayment() {
			if (feeState.isSubmitting) return;

			var errBox = document.getElementById('payment_error_box');
			var errMsg = document.getElementById('payment_error_msg');
			errBox.classList.add('d-none');

			var due = Number(feeState.studentData ? feeState.studentData.dueAmount : 0);
			var amount = (feeState.paymentType === 'full') ? due : feeState.effectiveAmount;

			if (!amount || amount <= 0) {
				errMsg.textContent = 'Please enter a valid payment amount greater than ₹0.';
				errBox.classList.remove('d-none');
				if (feeState.paymentType === 'partial') document.getElementById('partial_payment_amount').focus();
				return;
			}

			if (amount > due) {
				errMsg.textContent = 'Payment amount (' + formatCurrency(amount) + ') cannot exceed current due of ' + formatCurrency(due) + '.';
				errBox.classList.remove('d-none');
				return;
			}

			if (typeof Razorpay === 'undefined') {
				errMsg.textContent = 'Payment gateway failed to load. Please refresh the page or check your internet connection.';
				errBox.classList.remove('d-none');
				return;
			}

			feeState.isSubmitting = true;
			setPayButtonLoading(true, 'Creating Payment Order...');

			var formData = new FormData();
			formData.append('identifier', feeState.identifier);
			formData.append('amount', amount);

			fetch('<?= base_url("pay-fee/create-order") ?>', {
				method: 'POST',
				body: formData
			})
			.then(function(res) {
				return res.json().then(function(data) {
					return { status: res.status, ok: res.ok, data: data };
				});
			})
			.then(function(response) {
				if (!response.data || !response.data.success || !response.data.orderId || !response.data.razorpayKey) {
					feeState.isSubmitting = false;
					setPayButtonLoading(false);
					var msg = (response.data && response.data.message) ? response.data.message : 'Unable to initiate payment order from ERP. Please try again.';
					errMsg.textContent = msg;
					errBox.classList.remove('d-none');
					return;
				}

				var orderData = response.data;
				var isMobile = /^[6-9]\d{9}$/.test(feeState.identifier);
				setPayButtonLoading(true, 'Waiting for Razorpay Checkout...');

				var options = {
					key: orderData.razorpayKey,
					amount: Math.round(Number(orderData.amount) * 100),
					currency: orderData.currency || 'INR',
					name: 'DigiCoders Technologies Pvt. Ltd.',
					description: 'Training Fee Payment - ' + (orderData.dctId || feeState.identifier),
					image: '<?= base_url("public/assets/images/logo.png") ?>',
					order_id: orderData.orderId,
					prefill: {
						name: orderData.name || (feeState.studentData ? feeState.studentData.name : ''),
						contact: isMobile ? feeState.identifier : ''
					},
					notes: {
						dctId: orderData.dctId || '',
						identifier: feeState.identifier
					},
					theme: {
						color: '#006DAB'
					},
					handler: function(rzpResponse) {
						verifyAndRecordErpPayment(rzpResponse, Number(orderData.amount), due);
					},
					modal: {
						ondismiss: function() {
							feeState.isSubmitting = false;
							setPayButtonLoading(false);
						}
					}
				};

				var rzp = new Razorpay(options);
				rzp.on('payment.failed', function(failResp) {
					feeState.isSubmitting = false;
					setPayButtonLoading(false);
					var failReason = (failResp && failResp.error && failResp.error.description)
						? failResp.error.description
						: 'Payment failed or cancelled by bank.';
					errMsg.textContent = 'Payment Failed: ' + failReason;
					errBox.classList.remove('d-none');
				});
				rzp.open();
			})
			.catch(function() {
				feeState.isSubmitting = false;
				setPayButtonLoading(false);
				errMsg.textContent = 'Network error while connecting to payment gateway. Please try again.';
				errBox.classList.remove('d-none');
			});
		}

		// Step 2 of Checkout: Verify Razorpay Signature via ERP API & Show Receipt
		function verifyAndRecordErpPayment(rzpResponse, paidAmount, prevDue) {
			var errBox = document.getElementById('payment_error_box');
			var errMsg = document.getElementById('payment_error_msg');
			errBox.classList.add('d-none');
			setPayButtonLoading(true, 'Verifying Payment & Updating ERP...');

			var formData = new FormData();
			formData.append('identifier', feeState.identifier);
			formData.append('amount', paidAmount);
			formData.append('razorpay_order_id', rzpResponse.razorpay_order_id);
			formData.append('razorpay_payment_id', rzpResponse.razorpay_payment_id);
			formData.append('razorpay_signature', rzpResponse.razorpay_signature);

			fetch('<?= base_url("pay-fee/verify-payment") ?>', {
				method: 'POST',
				body: formData
			})
			.then(function(res) {
				return res.json().then(function(data) {
					return { status: res.status, ok: res.ok, data: data };
				});
			})
			.then(function(response) {
				feeState.isSubmitting = false;
				setPayButtonLoading(false);

				if (response.data && response.data.success) {
					renderPaymentReceipt(response.data, paidAmount, prevDue, rzpResponse.razorpay_payment_id);
				} else {
					var msg = (response.data && response.data.message) ? response.data.message : 'Payment verification failed in ERP. Please contact accounts with Payment ID: ' + rzpResponse.razorpay_payment_id;
					errMsg.textContent = msg;
					errBox.classList.remove('d-none');
				}
			})
			.catch(function() {
				feeState.isSubmitting = false;
				setPayButtonLoading(false);
				errMsg.textContent = 'Payment succeeded (ID: ' + rzpResponse.razorpay_payment_id + '), but ERP confirmation timed out. Please do not pay again — contact DigiCoders support with this Payment ID.';
				errBox.classList.remove('d-none');
			});
		}

		// Render Receipt View
		function renderPaymentReceipt(res, amountPaid, prevDue, txnId) {
			document.getElementById('feeDetailsSection').classList.add('d-none');
			document.getElementById('feeReceiptSection').classList.remove('d-none');

			var status = (res.paymentStatus || 'accepted').toLowerCase();
			var banner = document.getElementById('receiptStatusBanner');
			var icon = document.getElementById('receiptStatusIcon');
			var title = document.getElementById('receiptStatusTitle');
			var msg = document.getElementById('receiptStatusMsg');
			var notice = document.getElementById('receiptPendingNotice');
			var pill = document.getElementById('rec_status_pill');

			if (status === 'accepted' || status === 'paid') {
				banner.className = 'receipt-status-banner text-center p-4 banner-success';
				icon.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
				title.textContent = 'Payment Successful';
				msg.textContent = res.message || 'Your payment has been verified and recorded successfully in DigiCoders ERP.';
				pill.className = 'badge badge-success px-3 py-1 font-weight-bold';
				pill.textContent = 'Accepted';
				notice.classList.add('d-none');
			} else {
				banner.className = 'receipt-status-banner text-center p-4 banner-warning';
				icon.innerHTML = '<i class="fa-solid fa-clock-rotate-left"></i>';
				title.textContent = 'Payment Submitted for Verification';
				msg.textContent = res.message || 'Payment submitted successfully. Admin verification is pending.';
				pill.className = 'badge badge-warning px-3 py-1 font-weight-bold text-dark';
				pill.textContent = 'Verification Pending';
				notice.classList.remove('d-none');
			}

			document.getElementById('receipt_number_badge').textContent = res.receiptNo || ('DCTREC-' + Date.now());
			document.getElementById('rec_student_name').textContent = res.name || (feeState.studentData ? feeState.studentData.name : '-');
			document.getElementById('rec_dctid').textContent = res.dctId || (feeState.studentData ? feeState.studentData.dctId : '-');
			document.getElementById('rec_amount_paid').textContent = formatCurrency(res.amountPaid !== undefined ? res.amountPaid : amountPaid);
			document.getElementById('rec_prev_due').textContent = formatCurrency(prevDue);
			document.getElementById('rec_remaining_due').textContent = formatCurrency(res.newDueAmount !== undefined ? res.newDueAmount : Math.max(0, prevDue - amountPaid));
			document.getElementById('rec_payment_mode').textContent = 'ONLINE (RAZORPAY)';

			var rowTxn = document.getElementById('rec_row_txnid');
			if (txnId) {
				rowTxn.classList.remove('d-none');
				document.getElementById('rec_txnid').textContent = txnId;
			} else {
				rowTxn.classList.add('d-none');
			}

			var now = new Date();
			var tsEl = document.getElementById('rec_timestamp');
			if (tsEl) {
				tsEl.textContent = now.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) + ' ' + now.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', hour12: true });
			}

			document.getElementById('studentFeePortal').scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
	</script>
</body>

</html>

