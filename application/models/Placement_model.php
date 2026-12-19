<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Placement & Recruiter Model
 * Single source of truth for structured placements, recruiters, filters, and statistics.
 */
class Placement_model extends CI_Model
{
	/**
	 * Package display modes map (key => Admin label).
	 */
	public function get_package_modes()
	{
		return array(
			'actual_package' => 'Show Package',
			'hide_package'   => 'Package Not Show',
		);
	}

	/**
	 * Resolve package display output consistently for a placement record.
	 */
	public function format_package_info($row)
	{
		$mode = isset($row->package_display_mode) ? trim((string) $row->package_display_mode) : 'hide_package';
		$raw_amount = isset($row->package_amount) ? trim((string) $row->package_amount) : '';

		if ($mode === 'actual_package' && $raw_amount !== '') {
			$formatted = $raw_amount;
			if (stripos($formatted, 'lpa') === false) {
				$formatted .= ' LPA';
			}
			return array(
				'show'      => true,
				'is_actual' => true,
				'text'      => $formatted,
			);
		}

		return array(
			'show'      => false,
			'is_actual' => false,
			'text'      => '',
		);
	}

	/**
	 * Fetch distinct active placement years ordered newest first.
	 */
	public function get_active_years()
	{
		$rows = $this->db->distinct()
			->select('placement_year')
			->from('placement')
			->where('status', 'true')
			->where('placement_year IS NOT NULL', NULL, FALSE)
			->where('placement_year >', 0)
			->order_by('placement_year', 'DESC')
			->get()
			->result();

		$years = array();
		foreach ($rows as $row) {
			$y = (int) $row->placement_year;
			if ($y > 0) {
				$years[] = $y;
			}
		}
		return $years;
	}

	/**
	 * Apply shared filter conditions for placement queries.
	 */
	private function _apply_placement_filters($filters)
	{
		$active_only = !isset($filters['active_only']) || $filters['active_only'];
		if ($active_only) {
			$this->db->where('p.status', 'true');
		} elseif (isset($filters['status']) && $filters['status'] !== '') {
			$this->db->where('p.status', $filters['status']);
		}

		if (!empty($filters['year']) && is_numeric($filters['year'])) {
			$this->db->where('p.placement_year', (int) $filters['year']);
		}

		if (!empty($filters['recruiter_id']) && is_numeric($filters['recruiter_id'])) {
			$this->db->where('p.recruiter_id', (int) $filters['recruiter_id']);
		}

		if (!empty($filters['featured_only'])) {
			$this->db->where('p.is_featured', 1);
		}

		if (!empty($filters['top_only'])) {
			$this->db->where('p.is_top_placement', 1);
		}

		if (!empty($filters['search'])) {
			$term = trim((string) $filters['search']);
			$esc_term = $this->db->escape_like_str($term);
			$this->db->group_start();
			$this->db->like('p.student_name', $term);
			$this->db->or_like('p.college_name', $term);
			$this->db->or_like('p.job_role', $term);
			$this->db->or_like('p.title', $term);
			$this->db->or_like('r.name', $term);
			$this->db->or_where("CAST(COALESCE(p.placement_year, '') AS CHAR) LIKE '%" . $esc_term . "%'", NULL, FALSE);
			$this->db->or_where("(p.package_display_mode = 'actual_package' AND (p.package_amount LIKE '%" . $esc_term . "%' OR CONCAT(TRIM(COALESCE(p.package_amount, '')), ' LPA') LIKE '%" . $esc_term . "%'))", NULL, FALSE);
			$this->db->group_end();
		}
	}

	/**
	 * Fetch joined placement records with recruiter info, filtering, sorting, and pagination.
	 */
	public function get_placements($filters = array(), $limit = null, $offset = 0)
	{
		$this->db->select('p.*, r.name AS company_name, r.logo AS company_logo, r.status AS recruiter_status');
		$this->db->from('placement p');
		$this->db->join('tbl_recruiters r', 'r.id = p.recruiter_id', 'left');
		$this->_apply_placement_filters($filters);

		$sort = isset($filters['sort']) ? $filters['sort'] : 'latest';
		if ($sort === 'package_desc') {
			$this->db->order_by("(p.package_display_mode = 'actual_package' AND p.package_amount IS NOT NULL AND TRIM(p.package_amount) != '') DESC", '', FALSE);
			$this->db->order_by("CAST(REPLACE(REPLACE(UPPER(TRIM(COALESCE(p.package_amount, '0'))), 'LPA', ''), ' ', '') AS DECIMAL(10,2)) DESC", '', FALSE);
			$this->db->order_by('(p.placement_year IS NULL) ASC', '', FALSE);
			$this->db->order_by('p.placement_year', 'DESC');
			$this->db->order_by('p.display_order', 'DESC');
			$this->db->order_by('p.id', 'DESC');
		} elseif ($sort === 'oldest') {
			$this->db->order_by('(p.placement_year IS NULL) ASC', '', FALSE);
			$this->db->order_by('p.placement_year', 'ASC');
			$this->db->order_by('p.display_order', 'ASC');
			$this->db->order_by('p.id', 'ASC');
		} elseif ($sort === 'custom') {
			$this->db->order_by('p.display_order', 'DESC');
			$this->db->order_by('(p.placement_year IS NULL) ASC', '', FALSE);
			$this->db->order_by('p.placement_year', 'DESC');
			$this->db->order_by('p.id', 'DESC');
		} else {
			$this->db->order_by('(p.placement_year IS NULL) ASC', '', FALSE);
			$this->db->order_by('p.placement_year', 'DESC');
			$this->db->order_by('p.display_order', 'DESC');
			$this->db->order_by('p.id', 'DESC');
		}

		if ($limit !== null && (int) $limit > 0) {
			$this->db->limit((int) $limit, max(0, (int) $offset));
		}

		return $this->db->get()->result();
	}

	/**
	 * Fetch top placements ordered by highest package first.
	 */
	public function get_top_package_placements($limit = 10)
	{
		$this->db->select('p.*, r.name AS company_name, r.logo AS company_logo, r.status AS recruiter_status');
		$this->db->from('placement p');
		$this->db->join('tbl_recruiters r', 'r.id = p.recruiter_id', 'left');
		$this->db->where('p.status', 'true');
		$this->db->where('p.package_display_mode', 'actual_package');
		$this->db->where('p.package_amount IS NOT NULL', NULL, FALSE);
		$this->db->where("TRIM(p.package_amount) !=", '');
		$this->db->order_by("CAST(REPLACE(REPLACE(UPPER(TRIM(p.package_amount)), 'LPA', ''), ' ', '') AS DECIMAL(10,2)) DESC", '', FALSE);
		$this->db->order_by('p.placement_year', 'DESC');
		$this->db->order_by('p.id', 'DESC');
		$this->db->limit((int) $limit);
		return $this->db->get()->result();
	}

	/**
	 * Fetch admin-curated featured placements (up to 10) for landing page / top stories.
	 * Falls back to verified structured student records if admin has not flagged featured ones yet.
	 */
	public function get_featured_top_placements($limit = 10)
	{
		$limit = max(1, (int) $limit);

		$featured = $this->db->select('p.*, r.name AS company_name, r.logo AS company_logo, r.status AS recruiter_status')
			->from('placement p')
			->join('tbl_recruiters r', 'r.id = p.recruiter_id', 'left')
			->where('p.status', 'true')
			->where('p.is_featured', 1)
			->order_by('(p.featured_order > 0) DESC', '', FALSE)
			->order_by('p.featured_order', 'ASC')
			->order_by('p.placement_year', 'DESC')
			->order_by('p.id', 'DESC')
			->limit($limit)
			->get()
			->result();

		if (!empty($featured)) {
			return $featured;
		}

		// Fallback: only verified structured records that have student_name (no dummy data)
		return $this->db->select('p.*, r.name AS company_name, r.logo AS company_logo, r.status AS recruiter_status')
			->from('placement p')
			->join('tbl_recruiters r', 'r.id = p.recruiter_id', 'left')
			->where('p.status', 'true')
			->where('p.student_name IS NOT NULL', NULL, FALSE)
			->where("TRIM(p.student_name) !=", '')
			->order_by("(p.package_display_mode = 'actual_package' AND p.package_amount IS NOT NULL AND TRIM(p.package_amount) != '') DESC", '', FALSE)
			->order_by("CAST(REPLACE(REPLACE(UPPER(TRIM(COALESCE(p.package_amount, '0'))), 'LPA', ''), ' ', '') AS DECIMAL(10,2)) DESC", '', FALSE)
			->order_by('p.placement_year', 'DESC')
			->order_by('p.id', 'DESC')
			->limit($limit)
			->get()
			->result();
	}

	/**
	 * Count active featured placements (used by Admin UI to enforce/guide Top 10 cap).
	 */
	public function count_featured_placements($exclude_id = 0)
	{
		$this->db->from('placement')
			->where('status', 'true')
			->where('is_featured', 1);
		if ((int) $exclude_id > 0) {
			$this->db->where('id !=', (int) $exclude_id);
		}
		return (int) $this->db->count_all_results();
	}

	/**
	 * Count total matching placements for pagination and statistics.
	 */
	public function count_placements($filters = array())
	{
		$this->db->from('placement p');
		$this->db->join('tbl_recruiters r', 'r.id = p.recruiter_id', 'left');
		$this->_apply_placement_filters($filters);
		return (int) $this->db->count_all_results();
	}

	/**
	 * Fetch single placement record with recruiter info.
	 */
	public function get_placement_by_id($id)
	{
		return $this->db->select('p.*, r.name AS company_name, r.logo AS company_logo')
			->from('placement p')
			->join('tbl_recruiters r', 'r.id = p.recruiter_id', 'left')
			->where('p.id', (int) $id)
			->get()
			->row();
	}

	/**
	 * Dynamic placement page statistics (live counts + verified experience).
	 */
	public function get_stats()
	{
		$total_placed = (int) $this->db->where('status', 'true')->count_all_results('placement');
		$total_companies = (int) $this->db->where('status', 1)->count_all_results('tbl_recruiters');

		return array(
			'total_placed'       => $total_placed,
			'total_companies'    => $total_companies,
			'team_experience'    => '11th Year',
			'company_experience' => '8th Year',
		);
	}

	/**
	 * Fetch recruiters with placement usage count and optional search/status filters.
	 */
	public function get_recruiters($filters = array())
	{
		$this->db->select('r.*, COUNT(p.id) AS placement_count');
		$this->db->from('tbl_recruiters r');
		$this->db->join('placement p', 'p.recruiter_id = r.id', 'left');

		if (isset($filters['active_only']) && $filters['active_only']) {
			$this->db->where('r.status', 1);
		}
		if (!empty($filters['search'])) {
			$this->db->like('r.name', trim((string) $filters['search']));
		}

		$this->db->group_by('r.id');
		if (!empty($filters['order_by_name'])) {
			$this->db->order_by('r.name', 'ASC');
		} else {
			$this->db->order_by('r.id', 'DESC');
		}

		return $this->db->get()->result();
	}

	/**
	 * Count placements assigned to a specific recruiter.
	 */
	public function count_recruiter_placements($recruiter_id)
	{
		return (int) $this->db->where('recruiter_id', (int) $recruiter_id)->count_all_results('placement');
	}

	/**
	 * Safely reassign linked placements (if requested) and delete recruiter.
	 */
	public function safe_delete_recruiter($recruiter_id, $reassign_to_id = null)
	{
		$recruiter_id = (int) $recruiter_id;
		$assigned_count = $this->count_recruiter_placements($recruiter_id);

		if ($assigned_count > 0) {
			if (empty($reassign_to_id) || (int) $reassign_to_id === $recruiter_id) {
				return array(
					'status'         => 'assigned',
					'assigned_count' => $assigned_count,
					'msg'            => "Cannot delete: $assigned_count placement record(s) are assigned to this recruiter. Reassign them to another company first.",
				);
			}
			$target = $this->db->get_where('tbl_recruiters', array('id' => (int) $reassign_to_id))->row();
			if (!$target) {
				return array(
					'status' => 'error',
					'msg'    => 'Selected target recruiter for reassignment does not exist.',
				);
			}
		}

		$recruiter = $this->db->get_where('tbl_recruiters', array('id' => $recruiter_id))->row();
		if (!$recruiter) {
			return array(
				'status' => 'error',
				'msg'    => 'Recruiter not found.',
			);
		}

		$this->db->trans_start();
		if ($assigned_count > 0) {
			$this->db->where('recruiter_id', $recruiter_id)
				->update('placement', array('recruiter_id' => (int) $reassign_to_id));
		}
		$this->db->where('id', $recruiter_id)->delete('tbl_recruiters');
		$this->db->trans_complete();

		if (!$this->db->trans_status()) {
			return array(
				'status' => 'error',
				'msg'    => 'Database error while deleting recruiter.',
			);
		}

		if (!empty($recruiter->logo) && is_file('./public/uploads/recruiters/' . $recruiter->logo)) {
			@unlink('./public/uploads/recruiters/' . $recruiter->logo);
		}

		return array(
			'status' => 'success',
			'msg'    => $assigned_count > 0
				? "Reassigned $assigned_count placement(s) and deleted recruiter successfully."
				: 'Recruiter deleted successfully.',
		);
	}
}
