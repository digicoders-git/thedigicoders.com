<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Success Story Model
 * Manages dynamic student video success stories and strict YouTube URL extraction/validation.
 */
class SuccessStory_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('youtube');
	}

	public function extract_youtube_info($url)
	{
		return extract_youtube_video_info($url);
	}

	/**
	 * Fetch success stories ordered by sort_order ASC, id ASC.
	 */
	public function get_stories($active_only = true)
	{
		$this->db->from('success_stories');
		if ($active_only) {
			$this->db->where('status', 1);
		}
		$this->db->order_by('sort_order', 'ASC');
		$this->db->order_by('id', 'ASC');
		return $this->db->get()->result();
	}

	/**
	 * Next sequential sort_order helper for Admin convenience.
	 */
	public function get_next_sort_order()
	{
		$row = $this->db->select_max('sort_order')->get('success_stories')->row();
		return ($row && $row->sort_order !== null) ? ((int) $row->sort_order + 1) : 1;
	}
}
