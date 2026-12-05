<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Hiring_model
 *
 * Manages hiring announcement settings and candidate applications for TheDigiCoders.com.
 */
class Hiring_model extends CI_Model
{
    const SETTINGS_TABLE = 'tbl_hiring_settings';
    const APPLICATIONS_TABLE = 'tbl_hiring_applications';
    const SETTINGS_CACHE_KEY = 'hiring_settings_v1';

    /**
     * Allowed positions for "Apply For" dropdown.
     *
     * @return array
     */
    public function get_allowed_positions()
    {
        return array(
            'PHP Developer',
            'Laravel Developer',
            'Frontend Developer',
            'Full Stack Developer',
            'Web Designer',
            'Other',
        );
    }

    /**
     * Allowed workflow statuses for hiring applications.
     *
     * @return array
     */
    public function get_allowed_statuses()
    {
        return array(
            'New',
            'Under Review',
            'Shortlisted',
            'Interview Scheduled',
            'Selected',
            'Rejected',
        );
    }

    /**
     * Safe default hiring settings object.
     *
     * @return object
     */
    public function get_default_settings()
    {
        return (object) array(
            'id' => 1,
            'hiring_status' => 0,
            'active_message' => 'We are hiring! Apply now and become a part of TheDigiCoders team.',
            'closed_message' => 'We are not hiring currently. For future opportunities, follow us on LinkedIn.',
            'apply_button_text' => 'Apply Now',
            'linkedin_url' => 'https://www.linkedin.com/company/digicoders/',
            'announcement_visible' => 1,
            'updated_by_admin' => NULL,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        );
    }

    /**
     * Retrieve hiring settings with 24-hour file caching for zero-overhead public reads.
     *
     * @param bool $bypass_cache
     * @return object
     */
    public function get_settings($bypass_cache = FALSE)
    {
        $this->load->driver('cache', array('adapter' => 'file'));

        if (!$bypass_cache) {
            $cached = $this->cache->get(self::SETTINGS_CACHE_KEY);
            if ($cached !== FALSE && is_object($cached)) {
                return $cached;
            }
        }

        $prev_debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $query = $this->db->where('id', 1)->limit(1)->get(self::SETTINGS_TABLE);
        $this->db->db_debug = $prev_debug;

        if ($query && $query->num_rows() > 0) {
            $row = $query->row();
            $this->cache->save(self::SETTINGS_CACHE_KEY, $row, 86400);
            return $row;
        }

        return $this->get_default_settings();
    }

    /**
     * Persist hiring settings and immediately clear public caches.
     *
     * @param array $data
     * @param int|null $admin_id
     * @return bool
     */
    public function save_settings($data, $admin_id = NULL)
    {
        $now = date('Y-m-d H:i:s');
        $payload = array(
            'hiring_status' => !empty($data['hiring_status']) ? 1 : 0,
            'active_message' => trim((string) $data['active_message']),
            'closed_message' => trim((string) $data['closed_message']),
            'apply_button_text' => trim((string) $data['apply_button_text']),
            'linkedin_url' => trim((string) $data['linkedin_url']),
            'announcement_visible' => !empty($data['announcement_visible']) ? 1 : 0,
            'updated_by_admin' => $admin_id ? (int) $admin_id : NULL,
            'updated_at' => $now,
        );

        $existing = $this->db->where('id', 1)->limit(1)->get(self::SETTINGS_TABLE)->row();
        if ($existing) {
            $ok = $this->db->where('id', 1)->update(self::SETTINGS_TABLE, $payload);
        } else {
            $payload['id'] = 1;
            $payload['created_at'] = $now;
            $ok = $this->db->insert(self::SETTINGS_TABLE, $payload);
        }

        if ($ok) {
            $this->purge_public_caches();
        }
        return (bool) $ok;
    }

    /**
     * Clear hiring settings file cache and pre-CI static HTML page cache.
     *
     * @return void
     */
    public function purge_public_caches()
    {
        $this->load->driver('cache', array('adapter' => 'file'));
        $this->cache->delete(self::SETTINGS_CACHE_KEY);

        $html_cache_dir = APPPATH . 'cache' . DIRECTORY_SEPARATOR . 'html_pages' . DIRECTORY_SEPARATOR;
        if (is_dir($html_cache_dir)) {
            $files = glob($html_cache_dir . '*.html');
            if (is_array($files)) {
                foreach ($files as $file) {
                    @unlink($file);
                }
            }
        }
    }

    /**
     * Check whether an applicant already submitted for the same position recently (24h).
     *
     * @param string $email
     * @param string $mobile
     * @param string $apply_for
     * @param string|null $other_position
     * @return bool
     */
    public function has_recent_duplicate($email, $mobile, $apply_for, $other_position = NULL)
    {
        $cutoff = date('Y-m-d H:i:s', time() - 86400);
        $this->db->from(self::APPLICATIONS_TABLE);
        $this->db->group_start()
            ->where('email', $email)
            ->or_where('mobile', $mobile)
            ->group_end();
        $this->db->where('apply_for', $apply_for);
        if ($apply_for === 'Other' && $other_position !== NULL && $other_position !== '') {
            $this->db->where('other_position', $other_position);
        }
        $this->db->where('created_at >=', $cutoff);
        return $this->db->count_all_results() > 0;
    }

    /**
     * Insert a new hiring application and assign a unique application code.
     *
     * @param array $data
     * @return array|false Returns ['id' => int, 'application_code' => string] on success
     */
    public function create_application($data)
    {
        $now = date('Y-m-d H:i:s');
        $temp_code = 'TMP-' . strtoupper(bin2hex(random_bytes(5)));

        $insert = array(
            'application_code' => $temp_code,
            'apply_for' => $data['apply_for'],
            'other_position' => ($data['apply_for'] === 'Other') ? $data['other_position'] : NULL,
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'mobile' => $data['mobile'],
            'message' => ($data['message'] !== '' && $data['message'] !== NULL) ? $data['message'] : NULL,
            'resume_path' => $data['resume_path'],
            'application_status' => 'New',
            'applied_date' => date('Y-m-d'),
            'created_at' => $now,
            'updated_at' => $now,
        );

        if (!$this->db->insert(self::APPLICATIONS_TABLE, $insert)) {
            return FALSE;
        }

        $insert_id = (int) $this->db->insert_id();
        $code = 'DCT-' . date('Y') . '-' . str_pad((string) $insert_id, 4, '0', STR_PAD_LEFT);
        $this->db->where('id', $insert_id)->update(self::APPLICATIONS_TABLE, array(
            'application_code' => $code,
        ));

        return array(
            'id' => $insert_id,
            'application_code' => $code,
        );
    }

    /**
     * Apply shared search and filter clauses for listing queries.
     *
     * @param array $filters
     * @return void
     */
    private function _apply_filters($filters)
    {
        if (!empty($filters['search'])) {
            $q = trim((string) $filters['search']);
            $this->db->group_start()
                ->like('full_name', $q)
                ->or_like('email', $q)
                ->or_like('mobile', $q)
                ->or_like('application_code', $q)
                ->group_end();
        }
        if (!empty($filters['position'])) {
            $this->db->where('apply_for', $filters['position']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('application_status', $filters['status']);
        }
        if (!empty($filters['applied_date'])) {
            $this->db->where('applied_date', $filters['applied_date']);
        }
    }

    /**
     * Count filtered applications for pagination.
     *
     * @param array $filters
     * @return int
     */
    public function count_applications($filters = array())
    {
        $this->db->from(self::APPLICATIONS_TABLE);
        $this->_apply_filters($filters);
        return (int) $this->db->count_all_results();
    }

    /**
     * Fetch paginated filtered applications ordered newest first.
     *
     * @param array $filters
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_applications($filters = array(), $limit = 15, $offset = 0)
    {
        $this->db->from(self::APPLICATIONS_TABLE);
        $this->_apply_filters($filters);
        $this->db->order_by('id', 'DESC');
        if ($limit > 0) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result();
    }

    /**
     * Fetch a single application by numeric ID.
     *
     * @param int $id
     * @return object|null
     */
    public function get_application($id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return NULL;
        }
        return $this->db->where('id', $id)->limit(1)->get(self::APPLICATIONS_TABLE)->row();
    }

    /**
     * Update application workflow status.
     *
     * @param int $id
     * @param string $status
     * @return bool
     */
    public function update_status($id, $status)
    {
        if (!in_array($status, $this->get_allowed_statuses(), TRUE)) {
            return FALSE;
        }
        return (bool) $this->db->where('id', (int) $id)->update(self::APPLICATIONS_TABLE, array(
            'application_status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
    }

    /**
     * Delete application record and remove its stored resume file safely.
     *
     * @param int $id
     * @return bool
     */
    public function delete_application($id)
    {
        $app = $this->get_application($id);
        if (!$app) {
            return FALSE;
        }

        if (!$this->db->where('id', (int) $app->id)->delete(self::APPLICATIONS_TABLE)) {
            return FALSE;
        }

        $safe_path = $this->resolve_safe_resume_path($app->resume_path);
        if ($safe_path && is_file($safe_path)) {
            @unlink($safe_path);
        }

        return TRUE;
    }

    /**
     * Resolve and verify a stored resume path stays strictly inside the protected upload directory.
     *
     * @param string $relative_name
     * @return string|false
     */
    public function resolve_safe_resume_path($relative_name)
    {
        $filename = basename((string) $relative_name);
        if ($filename === '' || !preg_match('/^[a-zA-Z0-9_\-]+\.pdf$/i', $filename)) {
            return FALSE;
        }

        $base_dir = realpath(APPPATH . 'uploads' . DIRECTORY_SEPARATOR . 'hiring_resumes');
        if ($base_dir === FALSE) {
            return FALSE;
        }

        $target = $base_dir . DIRECTORY_SEPARATOR . $filename;
        $real_target = realpath($target);
        if ($real_target === FALSE || strpos($real_target, $base_dir . DIRECTORY_SEPARATOR) !== 0) {
            return FALSE;
        }

        return $real_target;
    }

    /**
     * Return real DB counts grouped by application_status for Admin Dashboard & badges.
     *
     * @return array
     */
    public function get_statistics()
    {
        $stats = array(
            'total' => 0,
            'New' => 0,
            'Under Review' => 0,
            'Shortlisted' => 0,
            'Interview Scheduled' => 0,
            'Selected' => 0,
            'Rejected' => 0,
        );

        $prev_debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $query = $this->db->select('application_status, COUNT(*) AS cnt', FALSE)
            ->from(self::APPLICATIONS_TABLE)
            ->group_by('application_status')
            ->get();
        $this->db->db_debug = $prev_debug;

        if ($query) {
            foreach ($query->result() as $row) {
                if (isset($stats[$row->application_status])) {
                    $stats[$row->application_status] = (int) $row->cnt;
                    $stats['total'] += (int) $row->cnt;
                }
            }
        }

        return $stats;
    }
}
