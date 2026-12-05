<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Upcoming_batch_model
 * Manages upcoming technical training batches displayed on the landing page and managed in Admin.
 */
class Upcoming_batch_model extends CI_Model
{
	protected $table = 'tbl_upcoming_batches';

	/**
	 * Fetch active upcoming batches where batch_date >= today (past dates never shown as upcoming).
	 */
	public function get_upcoming_batches($limit = 12)
	{
		$today = date('Y-m-d');
		return $this->db
			->from($this->table)
			->where('status', 1)
			->where('batch_date >=', $today)
			->order_by('batch_date', 'ASC')
			->order_by('display_order', 'ASC')
			->order_by('id', 'ASC')
			->limit((int) $limit)
			->get()
			->result();
	}

	/**
	 * Fetch all batches for Admin management (upcoming first, then past).
	 */
	public function get_all_batches()
	{
		return $this->db
			->from($this->table)
			->order_by('batch_date', 'DESC')
			->order_by('display_order', 'ASC')
			->order_by('id', 'DESC')
			->get()
			->result();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where($this->table, array('id' => (int) $id))->row();
	}

	public function create_batch($data)
	{
		return $this->db->insert($this->table, $data);
	}

	public function update_batch($id, $data)
	{
		return $this->db->where('id', (int) $id)->update($this->table, $data);
	}

	public function delete_batch($id)
	{
		return $this->db->where('id', (int) $id)->delete($this->table);
	}
}
