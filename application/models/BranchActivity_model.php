<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Branch Activity Gallery Model
 * Manages dynamic branch-wise activity gallery photos & categories (Lucknow, Kanpur, Gorakhpur).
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

    public function get_categories($branch = '', $active_only = true)
    {
        $this->db->from('branch_activity_categories');
        if (!empty($branch)) {
            $this->db->where('branch', strtolower(trim((string) $branch)));
        }
        if ($active_only) {
            $this->db->where('status', 1);
        }
        $this->db->order_by('branch', 'ASC');
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function get_category_by_id($id)
    {
        return $this->db->get_where('branch_activity_categories', array('id' => (int) $id))->row();
    }

    public function get_next_category_sort_order($branch)
    {
        $row = $this->db->select_max('sort_order')
            ->where('branch', strtolower(trim((string) $branch)))
            ->get('branch_activity_categories')
            ->row();
        return ($row && $row->sort_order !== null) ? ((int) $row->sort_order + 1) : 1;
    }

    public function get_activities($branch = '', $active_only = true, $category_id = 0, $latest_first = false)
    {
        $this->db->select('bag.*, bac.category_name, bac.slug AS category_slug');
        $this->db->from('branch_activity_gallery bag');
        $this->db->join('branch_activity_categories bac', 'bac.id = bag.category_id', 'left');

        if (!empty($branch)) {
            $this->db->where('bag.branch', strtolower(trim((string) $branch)));
        }
        if ((int) $category_id > 0) {
            $this->db->where('bag.category_id', (int) $category_id);
        }
        if ($active_only) {
            $this->db->where('bag.status', 1);
        }
        if ($latest_first) {
            $this->db->order_by('bag.id', 'DESC');
            $this->db->order_by('bag.sort_order', 'ASC');
        } else {
            $this->db->order_by('bag.sort_order', 'ASC');
            $this->db->order_by('bag.id', 'DESC');
        }
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('branch_activity_gallery', array('id' => (int) $id))->row();
    }

    public function get_next_sort_order($branch)
    {
        $row = $this->db->select_max('sort_order')
            ->where('branch', strtolower(trim((string) $branch)))
            ->get('branch_activity_gallery')
            ->row();
        return ($row && $row->sort_order !== null) ? ((int) $row->sort_order + 1) : 1;
    }
}
