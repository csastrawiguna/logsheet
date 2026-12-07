<?php defined('BASEPATH') or exit('No direct script access allowed');

class Leave_model extends CI_Model
{
	public function getAllLeaveData()
	{
		return $this->db->get('calendar')->result_array();
	}

	public function addNewLeave($data)
	{
		$this->db->insert('calendar', $data);
		return $this->db->affected_rows();
	}

	public function checkExistingLeave($data)
	{
		$this->db->where('start_date', $data['start_date']);
		$this->db->where('agent', $data['agent']);
		return $this->db->get('calendar')->num_rows();
	}

	public function checkLeaveOnDate($startDate, $endDate)
	{					
		if(strtotime($endDate)-strtotime($startDate) <= 86400){
			// $query = "SELECT * FROM calendar WHERE '$startDate' BETWEEN start_date AND end_date AND permit_status = 'approved'";
			$query = "SELECT * FROM calendar WHERE '$startDate' = start_date AND permit_status = 'approved'";
			return $this->db->query($query)->num_rows();
		}
		else{
			if($this->_performCheckLeaveOnDate($startDate) > 0 || $this->_performCheckLeaveOnDate($endDate) >0 ){
				return 1;
			}
		}		
	}

	private function _performCheckLeaveOnDate($date)
	{
		$query = "SELECT * FROM calendar WHERE '$date' BETWEEN start_date AND end_date AND permit_status = 'approved'";
		return $this->db->query($query)->num_rows();
	}

	public function getEventById($id)
	{
		$this->db->where('id', $id);
		return $this->db->get('calendar')->row_array();
	}

	public function getEventByDate($date)
	{
		$this->db->where('start_date', $date);
		return $this->db->get('calendar')->result_array();
	}

	public function deleteEventById($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('calendar');
		return $this->db->affected_rows();
	}

	public function dropEventById($id)
	{
		$this->db->where('id', $id);
		$this->db->set('permit_status', 'cancelled');
		$this->db->set('color', '#6c757d');
		$this->db->update('calendar');
		return $this->db->affected_rows();
	}

	public function updateEventById($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('calendar', $data);
		return $this->db->affected_rows();
	}

	public function allLongHolidayMonitoring()
	{
		return $this->db->get('calendar_longholiday')->result_array();
	}

	public function addNewLongHoliday($data)
	{
		$this->db->insert('calendar_longholiday', $data);
		return $this->db->affected_rows();
	}

	public function getEventLongHolidayById($id)
	{
		$this->db->where('id', $id);
		return $this->db->get('calendar_longholiday')->row_array();
	}
	public function checkExistingHolidaySlot($data){
		$this->db->where('start_date', $data['start_date']);
		$this->db->where('agent', $data['agent']);
		return $this->db->get('calendar_longholiday')->num_rows();		
	}

	public function updateLongHolidayById($data)
	{
		$this->db->set('start_date', $data['start_date']);
		$this->db->set('end_date', $data['end_date']);
		$this->db->set('color', $data['color']);
		$this->db->set('last_modified_by', $data['last_modified_by']);
		$this->db->set('last_modified_at', $data['last_modified_at']);
		$this->db->where('id', $data['id']);
		$this->db->update('calendar_longholiday');
		return $this->db->affected_rows();
	}

	public function performSpiFromColor($id, $color)
	{
		$this->db->where('id', $id);
		$this->db->set('color', $color);
		$this->db->update('calendar');
		return $this->db->affected_rows();
	}

	public function get_yearly_summary($year)
	{
	    $year = (int) $year;

	    // 1. Ambil kuota cuti per tahun tina tabel kuota (kolom: year, personal_leave)
	    $quotaRow = $this->db
	        ->select('year, personal_leave')
	        ->from('leave_quota') // ganti luyu nama tabel kuota
	        ->where('year', $year)
	        ->limit(1)
	        ->get()
	        ->row_array();

	    $yearlyQuota = isset($quotaRow['personal_leave']) ? (int) $quotaRow['personal_leave'] : 0;

	    // 2. Ambil daptar agent ngan nu is_active = 1 tina tabel users
	    // Ganti 'username' / 'name' luyu nama kolom ngaran nu sarua jeung kolom `agent` di tabel cuti
	    $activeUsers = $this->db
	        ->select('u.user_id AS agent')
	        ->from('user u')
	        ->where('u.is_active', 1)
	        ->where('u.status !=', 'Apprentice')
	        ->order_by('u.user_id', 'ASC')
	        ->get()
	        ->result_array();

	    $summary = [];
	    foreach ($activeUsers as $u) {
	        $agentName = trim((string) $u['agent']);
	        if ($agentName === '') {
	            continue;
	        }

	        $summary[$agentName] = [
	            'agent'           => $agentName,
	            'year'            => $year,
	            'quota'           => $yearlyQuota,
	            'proposed_days'   => 0,   // biru (New)
	            'approved_days'   => 0,   // héjo kolot (Approved)
	            'spi_days'        => 0,   // héjo ngora (SPI)
	            'approved_dates'  => [],  // deret tanggal cuti nu tos di-approve
	            'remaining_quota' => $yearlyQuota,
	        ];
	    }

	    // 3. Ambil data cuti nu nempel ka taun nu dipilih, ngan pikeun user nu is_active = 1
	    $permits = $this->db
	        ->select('p.agent, p.permit_type, p.permit_status, p.start_date, p.end_date')
	        ->from('calendar p') // ganti luyu nama tabel alokasi cuti
	        ->join('user u', 'u.user_id = p.agent', 'inner')
	        ->where('u.is_active', 1)
	        ->where('u.status !=', 'Apprentice')
	        ->group_start()
	            ->where('YEAR(p.start_date)', $year)
	            ->or_where('YEAR(p.end_date)', $year)
	        ->group_end()
	        ->where_not_in('LOWER(p.permit_status)', ['rejected', 'cancelled'])
	        ->order_by('p.start_date', 'ASC')
	        ->get()
	        ->result_array();

	    $yearStart = new DateTime("{$year}-01-01");
	    $yearEnd   = new DateTime("{$year}-12-31");

	    foreach ($permits as $p) {
	        $agentName = trim((string) $p['agent']);
	        if (!isset($summary[$agentName]) || empty($p['start_date'])) {
	            continue;
	        }

	        $start = new DateTime($p['start_date']);
	        $end   = !empty($p['end_date']) ? new DateTime($p['end_date']) : clone $start;

	        // Potong rentang tanggal sangkan ngan di jero taun nu dipilih
	        if ($start < $yearStart) $start = clone $yearStart;
	        if ($end > $yearEnd)     $end   = clone $yearEnd;
	        if ($end < $start)       continue;

	        $dates = [];
	        $cursor = clone $start;
	        while ($cursor <= $end) {
	            $dates[] = $cursor->format('Y-m-d');
	            $cursor->modify('+1 day');
	        }
	        $dayCount = count($dates);

	        $status = strtolower(trim((string) $p['permit_status']));

	        if ($status === 'new') {
	            $summary[$agentName]['proposed_days'] += $dayCount;
	        } elseif ($status === 'approved') {
	            $summary[$agentName]['approved_days'] += $dayCount;
	            $summary[$agentName]['approved_dates'] = array_merge(
	                $summary[$agentName]['approved_dates'],
	                $dates
	            );
	        } elseif ($status === 'spi') {
	            $summary[$agentName]['spi_days'] += $dayCount;
	        }
	    }

	    // 4. Rapihkeun deret tanggal & hitung sisa kuota
	    foreach ($summary as &$item) {
	        $item['approved_dates'] = array_values(array_unique($item['approved_dates']));
	        sort($item['approved_dates']);
	        $item['remaining_quota'] = $item['quota'] - $item['approved_days'];
	    }
	    unset($item);

	    ksort($summary);

	    return array_values($summary);
	}	
}
