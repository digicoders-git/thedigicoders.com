<?php
/**
 * Dynamic Top Hiring Announcement Marquee
 * Controlled from Admin Panel -> Hiring Management
 */
if (!isset($hiring_settings) || !is_object($hiring_settings)) {
    $ci_inst =& get_instance();
    if (isset($ci_inst->Hiring_model)) {
        $hiring_settings = $ci_inst->Hiring_model->get_settings();
    } else {
        $ci_inst->load->model('Hiring_model');
        $hiring_settings = $ci_inst->Hiring_model->get_settings();
    }
}

$dg_hiring_visible = isset($hiring_settings->announcement_visible) ? ((int) $hiring_settings->announcement_visible === 1) : TRUE;
if ($dg_hiring_visible):
    $dg_hiring_on = isset($hiring_settings->hiring_status) && ((int) $hiring_settings->hiring_status === 1);
    $dg_active_msg = !empty($hiring_settings->active_message) ? $hiring_settings->active_message : 'We are hiring! Apply now and become a part of TheDigiCoders team.';
    $dg_closed_msg = !empty($hiring_settings->closed_message) ? $hiring_settings->closed_message : 'We are not hiring currently. For future opportunities, follow us on LinkedIn.';
    $dg_apply_text = !empty($hiring_settings->apply_button_text) ? $hiring_settings->apply_button_text : 'Apply Now';
    $dg_linkedin_url = !empty($hiring_settings->linkedin_url) ? $hiring_settings->linkedin_url : 'https://www.linkedin.com/company/digicoders/';

    $dg_escaped_url = htmlspecialchars($dg_linkedin_url, ENT_QUOTES, 'UTF-8');
    $dg_escaped_closed = htmlspecialchars($dg_closed_msg, ENT_QUOTES, 'UTF-8');
    if (stripos($dg_escaped_closed, 'LinkedIn') !== FALSE) {
        $dg_closed_html = preg_replace(
            '/\b(LinkedIn)\b/i',
            '<a href="' . $dg_escaped_url . '" target="_blank" rel="noopener noreferrer" class="dg-hiring-text-link">$1</a>',
            $dg_escaped_closed,
            1
        );
    } else {
        $dg_closed_html = '<a href="' . $dg_escaped_url . '" target="_blank" rel="noopener noreferrer" class="dg-hiring-text-link">' . $dg_escaped_closed . '</a>';
    }
    ?>
    <div id="dg-hiring-bar" class="dg-hiring-bar <?= $dg_hiring_on ? 'dg-hiring-on' : 'dg-hiring-off' ?>" role="region"
        aria-label="Hiring Announcement">
        <div class="prem-inner dg-hiring-inner">
            <div class="dg-hiring-badge">
                <span class="dg-hiring-dot" aria-hidden="true"></span>
                <i class="fa-solid <?= $dg_hiring_on ? 'fa-briefcase' : 'fa-bullhorn' ?>" aria-hidden="true"></i>
                <span class="dg-hiring-badge-text"><?= $dg_hiring_on ? "WE'RE HIRING" : 'CAREERS' ?></span>
            </div>

            <div class="dg-hiring-marquee-wrap">
                <div class="dg-hiring-marquee-track">
                    <span class="dg-hiring-marquee-item">
                        <i class="fa-solid <?= $dg_hiring_on ? 'fa-rocket' : 'fa-circle-info' ?>" aria-hidden="true"></i>
                        <?php if ($dg_hiring_on): ?>
                            <span class="dg-hiring-msg-text"><?= htmlspecialchars($dg_active_msg, ENT_QUOTES, 'UTF-8') ?></span>
                            <a href="<?= base_url('career/apply') ?>" class="dg-hiring-inline-apply">
                                <span><?= htmlspecialchars($dg_apply_text, ENT_QUOTES, 'UTF-8') ?></span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        <?php else: ?>
                            <span class="dg-hiring-msg-text"><?= $dg_closed_html ?></span>
                        <?php endif; ?>
                    </span>
                    <span class="dg-hiring-marquee-item" aria-hidden="true">
                        <i class="fa-solid <?= $dg_hiring_on ? 'fa-rocket' : 'fa-circle-info' ?>"></i>
                        <?php if ($dg_hiring_on): ?>
                            <span class="dg-hiring-msg-text"><?= htmlspecialchars($dg_active_msg, ENT_QUOTES, 'UTF-8') ?></span>
                            <a href="<?= base_url('career/apply') ?>" class="dg-hiring-inline-apply" tabindex="-1">
                                <span><?= htmlspecialchars($dg_apply_text, ENT_QUOTES, 'UTF-8') ?></span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        <?php else: ?>
                            <span
                                class="dg-hiring-msg-text"><?= str_replace('class="dg-hiring-text-link"', 'class="dg-hiring-text-link" tabindex="-1"', $dg_closed_html) ?></span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    </div>
<?php endif; ?>