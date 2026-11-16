<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Custom Database Session Driver for CodeIgniter 3
 * 1. Non-blocking lock (0s timeout) to eliminate 30s locks
 * 2. Suppresses empty guest sessions so 'faltu' rows are never created in ci_sessions
 */
class MY_Session_database_driver extends CI_Session_database_driver {

	/**
	 * Only write to database if session contains actual user/flash data.
	 * Prevents millions of empty guest sessions from clogging MySQL.
	 */
	#[\ReturnTypeWillChange]
	public function write($session_id, $session_data)
	{
		// ✅ Smart Filter: Anonymous visitors without user data NEVER touch or lock MySQL
		if (empty($_SESSION['AdminID']) && empty($_SESSION['student_id']) && empty($_SESSION['user_id']))
		{
			$custom_keys = array_diff(array_keys(isset($_SESSION) ? $_SESSION : array()), array('__ci_last_regenerate', '__ci_vars'));
			if (empty($custom_keys))
			{
				return $this->_success;
			}
		}

		return parent::write($session_id, $session_data);
	}

	/**
	 * Non-blocking Lock Acquisition
	 * CI3 default uses GET_LOCK('...', 300) which hangs background requests & queues up lsphp workers.
	 * Here we use timeout 0 so concurrent requests from the same user proceed immediately without freezing.
	 */
	protected function _get_lock($session_id)
	{
		if ($this->_platform === 'mysql')
		{
			$arg = md5($session_id . ($this->_config['match_ip'] ? '_' . $_SERVER['REMOTE_ADDR'] : ''));
			// Timeout = 0 (Immediate: acquire lock if free, but NEVER hang for 300s)
			$query = $this->_db->query("SELECT GET_LOCK('" . $arg . "', 0) AS ci_session_lock");
			if ($query && ($row = $query->row()) && $row->ci_session_lock)
			{
				$this->_lock = $arg;
			}
			// Always return TRUE so concurrent requests (AJAX, parallel clicks) never stall or die
			return TRUE;
		}

		return parent::_get_lock($session_id);
	}

	/**
	 * Release Lock safely
	 */
	protected function _release_lock()
	{
		if ($this->_lock)
		{
			if ($this->_platform === 'mysql')
			{
				$this->_db->query("SELECT RELEASE_LOCK('" . $this->_lock . "')");
				$this->_lock = FALSE;
				return TRUE;
			}
		}

		return TRUE;
	}
}

