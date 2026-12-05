<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Career Controller
 *
 * Handles public hiring application page (/career/apply) and secure application submission (/career/submit).
 */
class Career extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Seo_model');
        $this->load->model('Hiring_model');
        $this->load->driver('cache', array('adapter' => 'file'));

        // Reuse the same cached footer variables as Home controller
        $cached_global = $this->cache->get('home_global_footer_vars');
        if ($cached_global === FALSE || empty($cached_global)) {
            $raw_state_cities = $this->Seo_model->getAllStatesWithCities();
            $states_map = array();
            if (!empty($raw_state_cities)) {
                foreach ($raw_state_cities as $row) {
                    if (!isset($states_map[$row->state_name])) {
                        $state_obj = new stdClass();
                        $state_obj->state_name = $row->state_name;
                        $state_obj->cities = array();
                        $states_map[$row->state_name] = $state_obj;
                    }
                    $city_obj = new stdClass();
                    $city_obj->city_name = $row->city_name;
                    $states_map[$row->state_name]->cities[] = $city_obj;
                }
            }
            $states = array_values($states_map);

            $allservice = $this->db
                ->select('course_name as service_name, url_slug')
                ->where('status', 'true')
                ->group_by('course_name')
                ->get('seo_pages')
                ->result();

            $services = $this->Seo_model->getServices();
            $seo_links = $this->db->where('status', 'true')->get('tbl_seo_training_links')->result();
            $gallery_categories = $this->db->where('status', 1)->get('tbl_gallery_categories')->result();
            $recruiters = $this->db->where('status', 1)->get('tbl_recruiters')->result();

            $cached_global = array(
                'states' => $states,
                'services' => $services,
                'allservice' => $allservice,
                'seo_links' => $seo_links,
                'gallery_categories' => $gallery_categories,
                'recruiters' => $recruiters,
            );

            $this->cache->save('home_global_footer_vars', $cached_global, 86400);
        }

        $this->load->vars($cached_global);
    }

    /**
     * Generate or retrieve session CSRF token for career form.
     *
     * @param bool $regenerate
     * @return string
     */
    private function _get_csrf_token($regenerate = FALSE)
    {
        $token = $this->session->userdata('hiring_csrf_token');
        if ($regenerate || empty($token)) {
            $token = bin2hex(random_bytes(32));
            $this->session->set_userdata('hiring_csrf_token', $token);
        }
        return $token;
    }

    /**
     * GET /career/apply
     * Shows Hiring Application Form when Hiring is ON, or Hiring Closed page when Hiring is OFF.
     */
    public function apply()
    {
        // Always read authoritative settings from DB for application gate
        $settings = $this->Hiring_model->get_settings(TRUE);
        $this->load->vars(array('hiring_settings' => $settings));

        if (strtoupper($this->input->method()) === 'POST') {
            if (empty($settings) || (int) $settings->hiring_status !== 1) {
                $this->output->set_status_header(403);
            } else {
                $this->submit();
                return;
            }
        }

        $data = array(
            'settings' => $settings,
            'positions' => $this->Hiring_model->get_allowed_positions(),
            'csrf_token' => $this->_get_csrf_token(FALSE),
            'meta_desc' => 'Build your career with DigiCoders Technologies. Apply for current software development and design opportunities at TheDigiCoders.',
        );

        $this->load->view('Home/CareerApply', $data);
    }

    /**
     * POST /career/submit
     * Validates hiring status, CSRF, rate-limit, fields, duplicate submission, and PDF resume upload.
     */
    public function submit()
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            return $this->_json_response(405, array(
                'status' => 'error',
                'message' => 'Method not allowed.',
            ));
        }

        // 1. Backend Hiring ON/OFF Guard (authoritative DB check)
        $settings = $this->Hiring_model->get_settings(TRUE);
        if (empty($settings) || (int) $settings->hiring_status !== 1) {
            return $this->_json_response(403, array(
                'status' => 'error',
                'hiring_closed' => TRUE,
                'message' => 'We are not hiring currently. Applications are closed.',
            ));
        }

        // 2. CSRF Token Validation
        $posted_token = (string) $this->input->post('hiring_csrf_token');
        $session_token = (string) $this->session->userdata('hiring_csrf_token');
        if ($session_token === '' || $posted_token === '' || !hash_equals($session_token, $posted_token)) {
            return $this->_json_response(403, array(
                'status' => 'error',
                'csrf_token' => $this->_get_csrf_token(TRUE),
                'message' => 'Your session expired. Please refresh the page and try again.',
            ));
        }

        // 3. IP Rate Limiting (max 10 submission attempts per 10 minutes per IP)
        $ip = $this->input->ip_address();
        $rate_key = 'hiring_rate_' . md5((string) $ip);
        $rate_data = $this->cache->get($rate_key);
        $now_ts = time();
        if (!is_array($rate_data) || ($now_ts - $rate_data['window_start']) > 600) {
            $rate_data = array('window_start' => $now_ts, 'count' => 0);
        }
        $rate_data['count']++;
        $this->cache->save($rate_key, $rate_data, 600);
        if ($rate_data['count'] > 10) {
            return $this->_json_response(429, array(
                'status' => 'error',
                'csrf_token' => $session_token,
                'message' => 'Too many application attempts. Please wait a few minutes and try again.',
            ));
        }

        // 4. Collect and Validate Form Fields (raw input; SQL-safe via Query Builder, XSS-escaped on output)
        $apply_for = trim((string) $this->input->post('apply_for', FALSE));
        $other_position = trim((string) $this->input->post('other_position', FALSE));
        $full_name = trim(preg_replace('/\s+/', ' ', (string) $this->input->post('full_name', FALSE)));
        $email = strtolower(trim((string) $this->input->post('email', FALSE)));
        $raw_mobile = trim((string) $this->input->post('mobile', FALSE));
        $message = trim((string) $this->input->post('message', FALSE));

        $errors = array();
        $allowed_positions = $this->Hiring_model->get_allowed_positions();

        if ($apply_for === '' || !in_array($apply_for, $allowed_positions, TRUE)) {
            $errors['apply_for'] = 'Please select a position.';
        }

        if ($apply_for === 'Other') {
            if ($other_position === '' || mb_strlen($other_position) < 2 || mb_strlen($other_position) > 120) {
                $errors['other_position'] = 'Please specify the position you are applying for.';
            } elseif (!preg_match('/^[\p{L}0-9\s\/\-\+\.&(),]{2,120}$/u', $other_position)) {
                $errors['other_position'] = 'Please enter a valid position name.';
            }
        } else {
            $other_position = NULL;
        }

        if ($full_name === '' || mb_strlen($full_name) < 2 || mb_strlen($full_name) > 100 || !preg_match('/^[\p{L}\s.\'-]{2,100}$/u', $full_name)) {
            $errors['full_name'] = 'Please enter your full name.';
        }

        if ($email === '' || mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        // Normalize Indian mobile number (+91 / 91 / leading 0)
        $digits = preg_replace('/\D+/', '', $raw_mobile);
        if (strlen($digits) === 12 && strpos($digits, '91') === 0) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && strpos($digits, '0') === 0) {
            $digits = substr($digits, 1);
        }
        if (!preg_match('/^[6-9]\d{9}$/', $digits)) {
            $errors['mobile'] = 'Please enter a valid mobile number.';
        }
        $mobile = $digits;

        if ($message !== '' && mb_strlen($message) > 1000) {
            $errors['message'] = 'Message must not exceed 1000 characters.';
        }

        // 5. Secure Resume Upload Validation (PDF only, max 2 MB)
        $resume_file = isset($_FILES['resume']) ? $_FILES['resume'] : NULL;
        if (empty($resume_file) || !isset($resume_file['error']) || $resume_file['error'] === UPLOAD_ERR_NO_FILE) {
            $errors['resume'] = 'Please upload your CV in PDF format.';
        } elseif ($resume_file['error'] !== UPLOAD_ERR_OK) {
            if ($resume_file['error'] === UPLOAD_ERR_INI_SIZE || $resume_file['error'] === UPLOAD_ERR_FORM_SIZE) {
                $errors['resume'] = 'CV/Resume file size must not exceed 2 MB.';
            } else {
                $errors['resume'] = 'Unable to upload CV/Resume. Please try again.';
            }
        } else {
            $max_bytes = 2 * 1024 * 1024; // 2 MB
            $file_size = isset($resume_file['size']) ? (int) $resume_file['size'] : 0;
            $orig_name = isset($resume_file['name']) ? (string) $resume_file['name'] : '';
            $tmp_name = isset($resume_file['tmp_name']) ? (string) $resume_file['tmp_name'] : '';

            if ($file_size <= 0) {
                $errors['resume'] = 'Please upload a valid non-empty PDF file.';
            } elseif ($file_size > $max_bytes) {
                $errors['resume'] = 'CV/Resume file size must not exceed 2 MB.';
            } elseif (strpos($orig_name, "\0") !== FALSE || preg_match('/\.(php|phtml|phar|exe|sh|js|html|htm|asp|jsp|cgi|pl|py)\b/i', $orig_name)) {
                $errors['resume'] = 'Invalid file name detected. Please upload your CV in PDF format.';
            } elseif (strtolower((string) pathinfo($orig_name, PATHINFO_EXTENSION)) !== 'pdf') {
                $errors['resume'] = 'Please upload your CV in PDF format.';
            } elseif (!is_uploaded_file($tmp_name) && ENVIRONMENT !== 'testing') {
                $errors['resume'] = 'Invalid upload source.';
            } else {
                // Validate actual MIME type and PDF magic signature
                $mime_ok = FALSE;
                if (function_exists('finfo_open')) {
                    $finfo = @finfo_open(FILEINFO_MIME_TYPE);
                    if ($finfo) {
                        $detected_mime = @finfo_file($finfo, $tmp_name);
                        @finfo_close($finfo);
                        $mime_ok = in_array($detected_mime, array('application/pdf', 'application/x-pdf'), TRUE);
                    }
                } else {
                    $mime_ok = TRUE;
                }

                $head = @file_get_contents($tmp_name, FALSE, NULL, 0, 1024);
                $has_pdf_magic = ($head !== FALSE && strpos($head, '%PDF-') === 0);
                $has_php_tag = ($head !== FALSE && stripos($head, '<?php') !== FALSE);

                if (!$mime_ok || !$has_pdf_magic || $has_php_tag) {
                    $errors['resume'] = 'Please upload a valid PDF document (max 2 MB).';
                }
            }
        }

        if (!empty($errors)) {
            return $this->_json_response(422, array(
                'status' => 'error',
                'errors' => $errors,
                'csrf_token' => $session_token,
                'message' => reset($errors),
            ));
        }

        // 6. Duplicate Submission Protection (same email/mobile + position within 24h)
        if ($this->Hiring_model->has_recent_duplicate($email, $mobile, $apply_for, $other_position)) {
            return $this->_json_response(409, array(
                'status' => 'error',
                'csrf_token' => $session_token,
                'message' => 'You have already submitted an application for this position recently.',
            ));
        }

        // 7. Store PDF inside protected non-webroot directory with cryptographic random filename
        $upload_dir = APPPATH . 'uploads' . DIRECTORY_SEPARATOR . 'hiring_resumes' . DIRECTORY_SEPARATOR;
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0750, TRUE);
        }
        $safe_filename = bin2hex(random_bytes(16)) . '.pdf';
        $dest_path = $upload_dir . $safe_filename;

        if (!@move_uploaded_file($resume_file['tmp_name'], $dest_path)) {
            return $this->_json_response(500, array(
                'status' => 'error',
                'csrf_token' => $session_token,
                'message' => 'Could not save your CV file. Please try again.',
            ));
        }

        // 8. Save application in database
        $created = $this->Hiring_model->create_application(array(
            'apply_for' => $apply_for,
            'other_position' => $other_position,
            'full_name' => $full_name,
            'email' => $email,
            'mobile' => $mobile,
            'message' => $message,
            'resume_path' => $safe_filename,
        ));

        if ($created === FALSE) {
            @unlink($dest_path);
            return $this->_json_response(500, array(
                'status' => 'error',
                'csrf_token' => $session_token,
                'message' => 'Failed to submit your application. Please try again.',
            ));
        }

        // Rotate CSRF token after successful submission to block replay/double-submit
        $new_token = $this->_get_csrf_token(TRUE);

        return $this->_json_response(200, array(
            'status' => 'success',
            'application_code' => $created['application_code'],
            'csrf_token' => $new_token,
            'message' => 'Your application has been submitted successfully. Thank you for applying to TheDigiCoders!',
        ));
    }

    /**
     * Send JSON response with clean headers.
     *
     * @param int $http_code
     * @param array $payload
     * @return void
     */
    private function _json_response($http_code, $payload)
    {
        $this->output
            ->set_status_header((int) $http_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload));
    }
}
