<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Review Video Model
 * Manages dynamic student review YouTube videos with strict URL validation and duplicate prevention.
 */
class ReviewVideo_model extends CI_Model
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
	 * Fetch review videos ordered by sort_order ASC, id ASC.
	 */
	public function get_videos($active_only = true)
	{
		$this->db->from('review_videos');
		if ($active_only) {
			$this->db->where('status', 1);
		}
		$this->db->order_by('sort_order', 'ASC');
		$this->db->order_by('id', 'ASC');
		return $this->db->get()->result();
	}

	/**
	 * Check whether a video with the same extracted 11-character YouTube ID already exists.
	 */
	public function exists_by_video_id($video_id, $exclude_id = null)
	{
		$this->db->from('review_videos');
		$this->db->where('youtube_video_id', (string) $video_id);
		if (!empty($exclude_id)) {
			$this->db->where('id !=', (int) $exclude_id);
		}
		return $this->db->count_all_results() > 0;
	}

	/**
	 * Next sequential sort_order helper.
	 */
	public function get_next_sort_order()
	{
		$row = $this->db->select_max('sort_order')->get('review_videos')->row();
		return ($row && $row->sort_order !== null) ? ((int) $row->sort_order + 1) : 1;
	}
}
