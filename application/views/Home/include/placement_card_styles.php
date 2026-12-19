<?php
if (defined('DG_PL_CARD_STYLES_LOADED')) {
	return;
}
define('DG_PL_CARD_STYLES_LOADED', true);
?>
<style>
	:root {
		--pl-orange: #E76028;
		--pl-green: #00964C;
		--pl-blue: #006DAB;
		--pl-navy: #0B2545;
		--pl-slate: #475569;
		--pl-border: #E2E8F0;
		--pl-surface: #FFFFFF;
		--pl-bg: #EEF4FB;
	}

	.pl-card {
		position: relative;
		background: radial-gradient(circle at 50% 25%, #ffffff 0%, #f3f7fe 68%, #e6effc 100%);
		border: 1.5px solid rgba(0, 109, 171, 0.25);
		border-radius: 10px;
		padding: 18px 14px 15px;
		box-shadow:
			0 12px 30px rgba(11, 37, 69, 0.09),
			inset 0 1px 0 rgba(255, 255, 255, 0.95);
		overflow: hidden;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		transition: box-shadow 0.28s ease, border-color 0.28s ease;
		height: 100%;
		text-align: left;
	}

	/* Top-left slanted Package Ribbon (shown only when Show Package is enabled) */
	.pl-pkg-ribbon {
		position: absolute;
		top: 9px;
		left: -38px;
		width: 118px;
		padding: 2px 0;
		transform: rotate(-45deg);
		background: linear-gradient(135deg, rgba(231, 96, 40, 0.94) 0%, rgba(245, 158, 11, 0.92) 100%);
		backdrop-filter: blur(8px);
		-webkit-backdrop-filter: blur(8px);
		border-top: 1px solid rgba(255, 255, 255, 0.45);
		border-bottom: 1px solid rgba(255, 255, 255, 0.35);
		color: #fff;
		font-size: 10px;
		font-weight: 600;
		text-align: center;
		letter-spacing: 0.2px;
		box-shadow: 0 4px 12px rgba(231, 96, 40, 0.28);
		z-index: 4;
		pointer-events: none;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}

	.pl-card:hover {
		border-color: rgba(0, 109, 171, 0.48);
		box-shadow: 0 16px 36px rgba(11, 37, 69, 0.14);
	}

	/* Soft subtle corner bubbles */
	.pl-card::after {
		content: '';
		position: absolute;
		right: -30px;
		bottom: -30px;
		width: 110px;
		height: 110px;
		border-radius: 50%;
		background: linear-gradient(135deg, rgba(0, 109, 171, 0.07) 0%, rgba(0, 150, 76, 0.05) 100%);
		border: 1.5px solid rgba(0, 109, 171, 0.08);
		pointer-events: none;
		z-index: 1;
	}

	.pl-card-ribbon-bl {
		position: absolute;
		left: -24px;
		top: -24px;
		width: 92px;
		height: 92px;
		border-radius: 50%;
		background: linear-gradient(135deg, rgba(231, 96, 40, 0.06) 0%, rgba(0, 109, 171, 0.05) 100%);
		border: 1.5px solid rgba(231, 96, 40, 0.08);
		pointer-events: none;
		z-index: 1;
	}

	/* Placement Divider */
	.pl-divider {
		display: flex;
		align-items: center;
		gap: 8px;
		margin: 12px 0 8px;
	}
	.pl-divider::before,
	.pl-divider::after {
		content: '';
		flex: 1;
		height: 1px;
		background: linear-gradient(90deg, transparent, rgba(0, 109, 171, 0.35), transparent);
	}
	.pl-divider span {
		font-size: 10px;
		font-weight: 700;
		letter-spacing: 2px;
		text-transform: uppercase;
		color: var(--pl-navy);
	}

	.pl-card-inner {
		position: relative;
		z-index: 2;
		display: flex;
		flex-direction: column;
		height: 100%;
	}

	.pl-student-top {
		display: flex;
		gap: 11px;
		align-items: center;
	}

	.pl-student-photo-box {
		width: 108px;
		height: 108px;
		border-radius: 50%;
		overflow: hidden;
		flex-shrink: 0;
		border: 2px solid rgba(36, 113, 144, 0.96);
		background: #ffffff;
		padding: 2px;
		display: flex;
		align-items: center;
		justify-content: center;
		box-shadow: 0 8px 18px rgba(11, 37, 69, 0.08);
	}

	.pl-student-photo-box img {
		width: 100% !important;
		height: 100% !important;
		object-fit: contain !important;
		border-radius: 50% !important;
		background: #ffffff !important;
		display: block;
	}

	.pl-student-fallback {
		width: 100%;
		height: 100%;
		border-radius: 50%;
		background: linear-gradient(135deg, rgba(0, 109, 171, 0.14), rgba(0, 150, 76, 0.14));
		color: var(--pl-blue);
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		font-weight: 600;
		font-size: 24px;
	}

	.pl-student-meta {
		flex: 1;
		min-width: 0;
	}

	/* Frosted Glass Placed Badge */
	.pl-placed-badge {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		background: linear-gradient(135deg, rgba(0, 150, 76, 0.15) 0%, rgba(16, 185, 129, 0.22) 100%);
		backdrop-filter: blur(10px);
		-webkit-backdrop-filter: blur(10px);
		border: 1px solid rgba(0, 150, 76, 0.36);
		color: #066E38;
		padding: 5px 13px;
		border-radius: 50px;
		font-size: 12px;
		font-weight: 500;
		line-height: 1.25;
		letter-spacing: 0.2px;
		box-shadow: 0 4px 12px rgba(0, 150, 76, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.85);
	}

	.pl-placed-badge i {
		color: var(--pl-green);
		font-size: 13px;
	}

	.pl-student-name {
		font-size: 16px;
		font-weight: 600;
		color: #06285c;
		margin: 0 0 5px;
		line-height: 1.3;
		word-break: break-word;
		overflow-wrap: anywhere;
	}

	.pl-college-row {
		display: flex;
		align-items: flex-start;
		gap: 6px;
		font-size: 12px;
		color: var(--pl-slate);
		line-height: 1.4;
		font-weight: 400;
	}

	.pl-college-row i {
		color: var(--pl-blue);
		margin-top: 3px;
		flex-shrink: 0;
	}

	.pl-college-text {
		display: block;
		word-break: break-word;
		overflow-wrap: anywhere;
	}

	/* Company / Recruiter Row */
	.pl-recruiter-row {
		margin-top: 4px;
		display: flex;
		align-items: center;
		gap: 10px;
		min-height: 42px;
		background: transparent;
		border: none;
		border-radius: 0;
		padding: 4px 0;
		box-shadow: none;
	}

	.pl-company-logo-box {
		width: auto;
		min-width: 68px;
		max-width: 122px;
		height: 42px;
		background: #ffffff;
		border: 1px solid #e2e8f0;
		border-radius: 6px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		padding: 4px 8px;
		flex-shrink: 0;
		box-sizing: border-box;
		overflow: hidden;
		box-shadow: 0 2px 6px rgba(11, 37, 69, 0.04);
	}

	.pl-company-logo-box img {
		min-width: 0 !important;
		max-width: 100px !important;
		max-height: 30px !important;
		width: auto !important;
		height: auto !important;
		object-fit: contain !important;
		object-position: center !important;
		background: transparent !important;
		display: block;
	}

	.pl-company-logo-fallback {
		padding: 5px 11px;
		border-radius: 8px;
		background: rgba(241, 245, 249, 0.85);
		border: 1px solid rgba(203, 213, 225, 0.6);
		color: var(--pl-navy);
		font-size: 13px;
		font-weight: 500;
		letter-spacing: 0.5px;
	}

	.pl-company-name-box {
		flex: 1;
		min-width: 0;
		display: flex;
		align-items: center;
		gap: 7px;
	}

	.pl-company-name {
		font-size: 14px;
		font-weight: 400;
		color: #1E293B;
		line-height: 1.35;
		word-break: break-word;
		overflow-wrap: anywhere;
	}

	/* Bottom Year + Glass Badges Row */
	.pl-bottom-row {
		margin-top: auto;
		padding-top: 14px;
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
		flex-wrap: wrap;
	}

	.pl-meta-chip {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		min-width: 0;
		background: linear-gradient(135deg, rgba(231, 96, 40, 0.09) 0%, rgba(245, 158, 11, 0.13) 100%);
		backdrop-filter: blur(10px);
		-webkit-backdrop-filter: blur(10px);
		border: 1px solid rgba(231, 96, 40, 0.28);
		color: var(--pl-navy);
		border-radius: 50px;
		padding: 5px 13px;
		font-size: 12px;
		font-weight: 500;
		line-height: 1.25;
		box-shadow: 0 4px 12px rgba(231, 96, 40, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.85);
	}

	.pl-meta-chip i {
		color: var(--pl-orange);
		font-size: 12px;
		flex-shrink: 0;
	}

	/* Legacy Migrated Placement Card (pre-upgrade image rows without student_name) */
	.pl-legacy-stage {
		margin-top: 8px;
		background: rgba(255, 255, 255, 0.72);
		backdrop-filter: blur(8px);
		border: 1px solid rgba(255, 255, 255, 0.92);
		border-radius: 8px;
		padding: 10px;
		height: 205px;
		display: flex;
		align-items: center;
		justify-content: center;
		overflow: hidden;
		box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
	}

	.pl-legacy-stage img {
		max-width: 100%;
		max-height: 100%;
		width: auto !important;
		height: auto !important;
		object-fit: contain;
		display: block;
		border-radius: 6px;
	}

	.pl-legacy-caption {
		margin-top: 12px;
		font-size: 13px;
		font-weight: 400;
		color: var(--pl-navy);
		text-align: center;
		line-height: 1.4;
		word-break: break-word;
	}

	/* Homepage Carousel Integration */
	.placement-swiper-section {
		background:
			radial-gradient(circle at 12% 20%, rgba(0, 109, 171, 0.10) 0%, transparent 45%),
			radial-gradient(circle at 88% 30%, rgba(231, 96, 40, 0.08) 0%, transparent 42%),
			#EEF4FB;
		padding: 48px 0 18px !important;
	}

	.placement-swiper {
		padding: 10px 4px 14px;
	}

	.placement-swiper .swiper-slide {
		height: auto;
		display: flex;
	}

	.placement-swiper .pl-card {
		width: 100%;
	}

	/* Sidebar Carousel Integration (all inner/training pages) */
	.sidebar-swiper-container.pl-sidebar-swiper-wrap {
		height: auto !important;
		max-height: none !important;
		padding: 10px 10px 12px !important;
		overflow: hidden !important;
		background: linear-gradient(145deg, #eef4fb 0%, #f8fbff 100%) !important;
	}

	.pl-sidebar-swiper-wrap .swiper-slide {
		height: auto;
		display: flex;
	}

	.pl-sidebar-swiper-wrap .pl-card {
		width: 100%;
		padding: 14px 12px 12px;
		min-height: 235px;
	}

	.pl-sidebar-swiper-wrap .pl-card:hover {
		transform: none;
	}

	.pl-sidebar-swiper-wrap .pl-student-photo-box {
		width: 82px;
		height: 82px;
	}

	.pl-sidebar-swiper-wrap .pl-student-name {
		font-size: 14.5px;
	}

	.pl-sidebar-swiper-wrap .pl-college-row {
		font-size: 11.5px;
	}

	.pl-sidebar-swiper-wrap .pl-company-logo-box {
		min-width: 58px;
		max-width: 96px;
		height: 36px;
		padding: 3px 6px;
		box-sizing: border-box;
		overflow: hidden;
	}

	.pl-sidebar-swiper-wrap .pl-company-logo-box img {
		max-width: 80px !important;
		max-height: 28px !important;
	}

	.pl-sidebar-swiper-wrap .pl-company-name {
		font-size: 13px;
	}

	.pl-sidebar-swiper-wrap .pl-meta-chip,
	.pl-sidebar-swiper-wrap .pl-placed-badge {
		padding: 4px 10px;
		font-size: 11px;
	}

	@media (max-width: 575px) {
		.pl-student-photo-box {
			width: 108px;
			height: 108px;
		}
	}
</style>
