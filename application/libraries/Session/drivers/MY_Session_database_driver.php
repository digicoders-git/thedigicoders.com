<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Custom Non-Blocking Database Session Driver for CodeIgniter 3
 * Prevents GET_LOCK(300) concurrency stalls and hung lsphp processes.
 */
class MY_Session_database_driver extends CI_Session_database_driver {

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

