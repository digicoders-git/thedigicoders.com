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
        <?php
        $branch_video_id = 'Juq3J0xLpnA';
        $branch_video_embed = 'https://www.youtube.com/embed/' . $branch_video_id;
        $branch_video_thumb = 'https://img.youtube.com/vi/' . $branch_video_id . '/hqdefault.jpg';
        ?>
        <div class="infra-grid">
            <?php if (!empty($activities)): ?>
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
            <?php endif; ?>

            <!-- YouTube Shorts Video Card (Last Item) -->
            <div class="activity-gallery-card" style="cursor:pointer;" data-toggle="modal" data-target="#branchActivityVideoModal">
                <div class="activity-img-wrap" style="position:relative;">
                    <img loading="lazy"
                        src="https://img.youtube.com/vi/Juq3J0xLpnA/hqdefault.jpg"
                        alt="DigiCoders Campus Activity Video">
                    <span style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); width:50px; height:50px; border-radius:50%; background:rgba(231,96,40,0.92); color:#fff; display:flex; align-items:center; justify-content:center; font-size:18px; padding-left:3px; box-shadow:0 4px 14px rgba(0,0,0,0.3);">
                        <i class="fa fa-play"></i>
                    </span>
                </div>
                <div class="activity-caption">
                    Campus Activity Video
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Normal Video Modal -->
<div class="modal fade" id="branchActivityVideoModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Campus Activity Video</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div style="position:relative; width:100%; aspect-ratio:9/16; max-height:75vh;">
                    <iframe src="https://www.youtube.com/embed/Juq3J0xLpnA" title="Campus Activity Video"
                        style="width:100%; height:100%; border:0;" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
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
