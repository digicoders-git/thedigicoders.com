<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Branch Activity Gallery Model
 * Manages dynamic branch-wise activity gallery photos (Lucknow, Kanpur, Gorakhpur).
 */
class BranchActivity_model extends CI_Model
{
    public function get_branches()
    {
        return array(
            'lucknow'   => 'Lucknow Head Office',
            'kanpur'    => 'Kanpur Branch',
            'gorakhpur' => 'Gorakhpur Branch',
        );
    }

    public function get_activities($branch = '', $active_only = true)
    {
        if (!empty($branch)) {
            $this->db->where('branch', strtolower(trim($branch)));
        }
        if ($active_only) {
            $this->db->where('status', 1);
        }
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('branch_activity_gallery')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('branch_activity_gallery', array('id' => (int) $id))->row();
    }

    public function get_next_sort_order($branch)
    {
        $row = $this->db->select_max('sort_order')
            ->where('branch', strtolower(trim($branch)))
            ->get('branch_activity_gallery')
            ->row();
        return ($row && $row->sort_order !== null) ? ((int) $row->sort_order + 1) : 1;
    }
}
