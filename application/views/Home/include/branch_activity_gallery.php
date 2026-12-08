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

            <!-- Featured YouTube Shorts Video Card (Last Item) -->
            <div class="activity-gallery-card activity-video-card"
                role="button" tabindex="0"
                onclick="openBranchActivityVideo('<?= $branch_video_embed ?>')"
                onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openBranchActivityVideo('<?= $branch_video_embed ?>');}"
                aria-label="Play DigiCoders Activity Video">
                <div class="activity-img-wrap activity-video-thumb-wrap">
                    <img loading="lazy"
                        src="<?= $branch_video_thumb ?>"
                        alt="DigiCoders Campus Activity Video">
                    <div class="activity-play-overlay" aria-hidden="true">
                        <span class="activity-play-btn"><i class="fa fa-play"></i></span>
                    </div>
                </div>
                <div class="activity-caption">
                    <i class="fa fa-youtube-play" style="color:#dc2626; margin-right:5px;"></i> Watch Campus Activity Video
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Branch Activity Video Modal -->
<div class="modal fade" id="branchActivityVideoModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px; width: 92%;">
        <div class="modal-content" style="background:#0b1324; border:none; border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.12); padding:10px 16px;">
                <h5 class="modal-title" style="color:#fff; font-size:15px; font-weight:700; margin:0;">DigiCoders Campus Activity</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div style="position:relative; width:100%; aspect-ratio:9 / 16; max-height:78vh; background:#000;">
                    <iframe id="branchActivityVideoIframe" src="" title="DigiCoders Campus Activity Video"
                        style="position:absolute; inset:0; width:100%; height:100%; border:0;"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openBranchActivityVideo(embedBaseUrl) {
        var iframe = document.getElementById('branchActivityVideoIframe');
        if (iframe) {
            iframe.src = embedBaseUrl + '?autoplay=1&rel=0';
        }
        if (window.jQuery) {
            jQuery('#branchActivityVideoModal').modal('show');
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery) {
            jQuery('#branchActivityVideoModal').on('hidden.bs.modal', function () {
                var iframe = document.getElementById('branchActivityVideoIframe');
                if (iframe) {
                    iframe.src = '';
                }
            });
        }
    });
</script>
<style>
    .activity-video-card {
        cursor: pointer;
    }
    .activity-video-thumb-wrap {
        position: relative;
    }
    .activity-play-overlay {
        position: absolute;
        inset: 0;
        background: rgba(11, 37, 69, 0.28);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.25s ease;
    }
    .activity-video-card:hover .activity-play-overlay {
        background: rgba(11, 37, 69, 0.45);
    }
    .activity-play-btn {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: #E76028;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        padding-left: 3px;
        box-shadow: 0 8px 22px rgba(231, 96, 40, 0.45);
        transition: transform 0.25s ease;
    }
    .activity-video-card:hover .activity-play-btn {
        transform: scale(1.1);
    }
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
