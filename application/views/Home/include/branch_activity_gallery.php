<?php
if (empty($branch_key)) {
    return;
}
$CI_ba = &get_instance();
$CI_ba->load->model('BranchActivity_model');
$activities = $CI_ba->BranchActivity_model->get_activities($branch_key, true);
?>
<!-- Activity Gallery -->
<section class="infra-section" id="activity-gallery">
    <div class="container">
        <div class="section-header text-center">
            <span>Campus Life &amp; Events</span>
            <h2>Activity Gallery</h2>
        </div>
        <?php if (!empty($activities)): ?>
            <div class="infra-grid">
                <?php foreach ($activities as $act): ?>
                    <div class="activity-gallery-card">
                        <div class="activity-img-wrap">
                            <img loading="lazy"
                                src="<?= base_url(ltrim((string) $act->image_path, '/')) ?>"
                                alt="<?= htmlspecialchars($act->activity_name, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="activity-caption">
                            <?= htmlspecialchars($act->activity_name, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center text-muted mb-0">No activity photos available at the moment.</p>
        <?php endif; ?>
    </div>
</section>
<style>
    .activity-gallery-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .activity-gallery-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 26px rgba(0, 109, 171, 0.12);
    }
    .activity-img-wrap {
        width: 100%;
        aspect-ratio: 16 / 10;
        overflow: hidden;
        background: #f1f5f9;
    }
    .activity-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.45s ease;
    }
    .activity-gallery-card:hover .activity-img-wrap img {
        transform: scale(1.05);
    }
    .activity-caption {
        padding: 12px 14px;
        font-size: 0.95rem;
        font-weight: 600;
        color: #1e293b;
        text-align: center;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
    }
</style>
