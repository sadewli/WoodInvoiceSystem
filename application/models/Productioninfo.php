<?php
class Productioninfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    // ==================================================
    // EMPLOYEE REPORT FUNCTIONS
    // ==================================================
    
    public function GetEmployeeReportData($start = 0, $length = 10, $search = null, $order = null, 
                                         $employee_id = null, $start_date = null, $end_date = null,
                                         $pallet_type_id = null, $location_id = null) {
        
        // Build main query
        $this->db->select("
            em.idtbl_employee_master as employee_id,
            em.employee_name,
            COALESCE(SUM(fpi.pallet_qty), 0) as total_qty,
            COUNT(DISTINCT fpi.production_id) as production_count
        ");
        
        $this->db->from('tbl_employee_master em');
        $this->db->join('tbl_finished_pallet_inventory fpi', 
                       'fpi.employee_id = em.idtbl_employee_master AND fpi.delete_status = 0', 
                       'left');
        
        // Apply filters
        $this->db->where('em.status', 1);
        
        if ($employee_id && $employee_id != 'all') {
            $this->db->where('em.idtbl_employee_master', $employee_id);
        }
        
        if ($start_date && $end_date) {
            $this->db->where('DATE(fpi.production_date) >=', $start_date);
            $this->db->where('DATE(fpi.production_date) <=', $end_date);
        }
        
        if ($pallet_type_id && $pallet_type_id != 'all') {
            $this->db->where('fpi.pallet_type_id', $pallet_type_id);
        }
        
        if ($location_id && $location_id != 'all') {
            $this->db->where('fpi.location_id', $location_id);
        }
        
        // Group by
        $this->db->group_by('em.idtbl_employee_master');
        $this->db->group_by('em.employee_name');
        
        // Search
        if ($search && !empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('em.employee_name', $search_value);
            $this->db->or_like('em.idtbl_employee_master', $search_value);
            $this->db->group_end();
        }
        
        // Get total records
        $total_records = $this->db->count_all_results('', FALSE);
        
        // Ordering
        if ($order && isset($order[0])) {
            $columns = array(
                0 => 'employee_id',
                1 => 'em.employee_name',
                2 => 'total_qty',
                3 => 'production_count'
            );
            
            if (isset($columns[$order[0]['column']])) {
                $this->db->order_by($columns[$order[0]['column']], $order[0]['dir']);
            }
        } else {
            $this->db->order_by('total_qty', 'DESC');
        }
        
        // Limit
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        $data = $query->result_array();
        
        return array(
            'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 1,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_records,
            'data' => $data
        );
    }
    
    public function GetEmployeeProductionDetails($employee_id, $start_date = null, $end_date = null, 
                                                $pallet_type_id = null, $location_id = null) {
        
        // Get employee basic info
        $this->db->select('idtbl_employee_master, employee_name');
        $this->db->from('tbl_employee_master');
        $this->db->where('idtbl_employee_master', $employee_id);
        $employee = $this->db->get()->row_array();
        
        if (!$employee) {
            return array(
                'success' => false, 
                'message' => 'Employee not found',
                'error' => 'Employee ID ' . $employee_id . ' not found in database'
            );
        }
        
        // Get employee production summary
        $this->db->select("
            COUNT(DISTINCT production_id) as total_productions,
            COALESCE(SUM(pallet_qty), 0) as total_pallets,
            MIN(DATE(production_date)) as first_production,
            MAX(DATE(production_date)) as last_production
        ");
        $this->db->from('tbl_finished_pallet_inventory');
        $this->db->where('employee_id', $employee_id);
        $this->db->where('delete_status', 0);
        
        if ($start_date && $end_date) {
            $this->db->where('DATE(production_date) >=', $start_date);
            $this->db->where('DATE(production_date) <=', $end_date);
        }
        
        if ($pallet_type_id && $pallet_type_id != 'all') {
            $this->db->where('pallet_type_id', $pallet_type_id);
        }
        
        if ($location_id && $location_id != 'all') {
            $this->db->where('location_id', $location_id);
        }
        
        $summary = $this->db->get()->row_array();
        
        // Get pallet type breakdown
        $this->db->select("
            pt.idtbl_pallet_types,
            pt.pallet_name,
            pt.length,
            pt.width,
            COUNT(DISTINCT fpi.production_id) as production_count,
            COALESCE(SUM(fpi.pallet_qty), 0) as total_pallets
        ");
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fpi.pallet_type_id', 'left');
        $this->db->where('fpi.employee_id', $employee_id);
        $this->db->where('fpi.delete_status', 0);
        
        if ($start_date && $end_date) {
            $this->db->where('DATE(fpi.production_date) >=', $start_date);
            $this->db->where('DATE(fpi.production_date) <=', $end_date);
        }
        
        if ($pallet_type_id && $pallet_type_id != 'all') {
            $this->db->where('fpi.pallet_type_id', $pallet_type_id);
        }
        
        if ($location_id && $location_id != 'all') {
            $this->db->where('fpi.location_id', $location_id);
        }
        
        $this->db->group_by('pt.idtbl_pallet_types, pt.pallet_name, pt.length, pt.width');
        $this->db->order_by('total_pallets', 'DESC');
        
        $pallet_breakdown = $this->db->get()->result_array();
        
        // Get production records
        $this->db->select("
            fpi.production_id,
            fpi.production_date,
            fpi.pallet_qty,
            fpi.status,
            pt.pallet_name,
            lm.location_name,
            DATE(fpi.production_date) as production_date_formatted
        ");
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fpi.pallet_type_id', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fpi.location_id', 'left');
        $this->db->where('fpi.employee_id', $employee_id);
        $this->db->where('fpi.delete_status', 0);
        
        if ($start_date && $end_date) {
            $this->db->where('DATE(fpi.production_date) >=', $start_date);
            $this->db->where('DATE(fpi.production_date) <=', $end_date);
        }
        
        if ($pallet_type_id && $pallet_type_id != 'all') {
            $this->db->where('fpi.pallet_type_id', $pallet_type_id);
        }
        
        if ($location_id && $location_id != 'all') {
            $this->db->where('fpi.location_id', $location_id);
        }
        
        $this->db->order_by('fpi.production_date', 'DESC');
        $records = $this->db->get()->result_array();
        
        // Get status names
        foreach($records as &$record) {
            $record['status_name'] = $this->getStatusName($record['status']);
        }
        
        return array(
            'success' => true,
            'data' => array(
                'employee_id' => $employee['idtbl_employee_master'],
                'employee_name' => $employee['employee_name'],
                'total_pallets' => $summary['total_pallets'] ? $summary['total_pallets'] : 0,
                'total_productions' => $summary['total_productions'] ? $summary['total_productions'] : 0,
                'first_production' => $summary['first_production'] ? $summary['first_production'] : 'N/A',
                'last_production' => $summary['last_production'] ? $summary['last_production'] : 'N/A',
                'filters' => array(
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'pallet_type_id' => $pallet_type_id,
                    'location_id' => $location_id
                )
            ),
            'pallet_breakdown' => $pallet_breakdown,
            'records' => $records
        );
    }
    
    private function getStatusName($status) {
        $statuses = array(
            1 => 'Active',
            2 => 'Completed',
            3 => 'Cancelled',
            4 => 'Deleted'
        );
        return isset($statuses[$status]) ? $statuses[$status] : 'Unknown';
    }
    
    public function GetEmployeeReportForExcel($employee_id = null, $start_date = null, $end_date = null,
                                            $pallet_type_id = null, $location_id = null) {
        
        $this->db->select("
            em.idtbl_employee_master as employee_id,
            em.employee_name,
            COALESCE(SUM(fpi.pallet_qty), 0) as total_qty,
            COUNT(DISTINCT fpi.production_id) as production_count
        ");
        
        $this->db->from('tbl_employee_master em');
        $this->db->join('tbl_finished_pallet_inventory fpi', 
                       'fpi.employee_id = em.idtbl_employee_master AND fpi.delete_status = 0', 
                       'left');
        
        $this->db->where('em.status', 1);
        
        if ($employee_id && $employee_id != 'all') {
            $this->db->where('em.idtbl_employee_master', $employee_id);
        }
        
        if ($start_date && $end_date) {
            $this->db->where('DATE(fpi.production_date) >=', $start_date);
            $this->db->where('DATE(fpi.production_date) <=', $end_date);
        }
        
        if ($pallet_type_id && $pallet_type_id != 'all') {
            $this->db->where('fpi.pallet_type_id', $pallet_type_id);
        }
        
        if ($location_id && $location_id != 'all') {
            $this->db->where('fpi.location_id', $location_id);
        }
        
        $this->db->group_by('em.idtbl_employee_master');
        $this->db->group_by('em.employee_name');
        $this->db->order_by('total_qty', 'DESC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function GetEmployeeReportForPDF($employee_id = null, $start_date = null, $end_date = null,
                                          $pallet_type_id = null, $location_id = null) {
        
        $data = $this->GetEmployeeReportForExcel($employee_id, $start_date, $end_date, $pallet_type_id, $location_id);
        
        return array(
            'data' => $data,
            'filters' => array(
                'employee_id' => $employee_id,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'pallet_type_id' => $pallet_type_id,
                'location_id' => $location_id,
                'generated_date' => date('Y-m-d H:i:s')
            )
        );
    }
    
    // ==================================================
    // BASIC GETTER METHODS
    // ==================================================
    
    public function GetEmployees() {
        $this->db->select('idtbl_employee_master, employee_name');
        $this->db->from('tbl_employee_master');
        $this->db->where('status', 1);
        $this->db->order_by('employee_name', 'ASC');
        return $this->db->get();
    }
    
    public function GetPalletTypes() {
        $this->db->select('*');
        $this->db->from('tbl_pallet_types');
        $this->db->where('status', 1);
        $this->db->order_by('pallet_name', 'ASC');
        return $this->db->get();
    }
    
    public function GetLocations() {
        $this->db->select('idtbl_location, location_name');
        $this->db->from('tbl_location_master');
        $this->db->where('status', 1);
        $this->db->order_by('location_name', 'ASC');
        return $this->db->get();
    }


    
    public function GetEmployeeReportDataForExport($employee_id = null, $start_date = null, $end_date = null,
                                              $pallet_type_id = null, $location_id = null) {
    
    $this->db->select("
        em.idtbl_employee_master as employee_id,
        em.employee_name,
        COUNT(DISTINCT fpi.production_id) as production_count,
        COALESCE(SUM(fpi.pallet_qty), 0) as total_qty
    ");
    
    $this->db->from('tbl_employee_master em');
    $this->db->join('tbl_finished_pallet_inventory fpi', 'fpi.employee_id = em.idtbl_employee_master AND fpi.delete_status = 0 AND fpi.status IN (1,2)', 'left');
    
    $this->db->where('em.status', 1);
    
    if (!empty($employee_id) && $employee_id != 'all') {
        $this->db->where('em.idtbl_employee_master', $employee_id);
    }
    
    if (!empty($start_date) && !empty($end_date)) {
        $this->db->where('DATE(fpi.production_date) >=', $start_date);
        $this->db->where('DATE(fpi.production_date) <=', $end_date);
    }
    
    if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
        $this->db->where('fpi.pallet_type_id', $pallet_type_id);
    }
    
    if (!empty($location_id) && $location_id != 'all') {
        $this->db->where('fpi.location_id', $location_id);
    }
    
    $this->db->group_by('em.idtbl_employee_master');
    $this->db->order_by('total_qty', 'DESC');
    
    $query = $this->db->get();
    return $query->result_array();
}



public function GetEmployeeDetailedReport($employee_id, $start_date = null, $end_date = null, 
                                        $pallet_type_id = null, $location_id = null, $detailed = false) {
    
    // Get employee summary
    $this->db->select("
        em.idtbl_employee_master,
        em.employee_name,
        COUNT(DISTINCT fpi.production_id) as total_productions,
        SUM(fpi.pallet_qty) as total_pallets,
        COUNT(DISTINCT fpi.pallet_type_id) as total_pallet_types,
        MIN(DATE(fpi.production_date)) as first_production,
        MAX(DATE(fpi.production_date)) as last_production
    ");
    
    $this->db->from('tbl_finished_pallet_inventory fpi');
    $this->db->join('tbl_employee_master em', 'em.idtbl_employee_master = fpi.employee_id', 'left');
    
    $this->db->where('fpi.delete_status', 0);
    $this->db->where_in('fpi.status', [1, 2]);
    $this->db->where('fpi.employee_id', $employee_id);
    
    if (!empty($start_date) && !empty($end_date)) {
        $this->db->where('DATE(fpi.production_date) >=', $start_date);
        $this->db->where('DATE(fpi.production_date) <=', $end_date);
    }
    
    if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
        $this->db->where('fpi.pallet_type_id', $pallet_type_id);
    }
    
    if (!empty($location_id) && $location_id != 'all') {
        $this->db->where('fpi.location_id', $location_id);
    }
    
    $this->db->group_by('em.idtbl_employee_master');
    
    $query = $this->db->get();
    
    if ($query->num_rows() > 0) {
        $employee = $query->row_array();
        
        // Get production records
        $this->db->select("
            fpi.production_id,
            DATE(fpi.production_date) as production_date,
            fpi.pallet_qty,
            fpi.status,
            pt.pallet_name,
            lm.location_name
        ");
        
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fpi.pallet_type_id', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fpi.location_id', 'left');
        
        $this->db->where('fpi.delete_status', 0);
        $this->db->where_in('fpi.status', [1, 2]);
        $this->db->where('fpi.employee_id', $employee_id);
        
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(fpi.production_date) >=', $start_date);
            $this->db->where('DATE(fpi.production_date) <=', $end_date);
        }
        
        if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
            $this->db->where('fpi.pallet_type_id', $pallet_type_id);
        }
        
        if (!empty($location_id) && $location_id != 'all') {
            $this->db->where('fpi.location_id', $location_id);
        }
        
        $this->db->order_by('fpi.production_date', 'DESC');
        $this->db->order_by('fpi.insertdatetime', 'DESC');
        
        $records_query = $this->db->get();
        $records = $records_query->result_array();
        
        return array(
            'success' => true,
            'data' => $employee,
            'records' => $records
        );
    } else {
        return array(
            'success' => false,
            'message' => 'Employee not found or no production data available'
        );
    }
}

  
     
    public function GetEmployeeReportDataTable($start = 0, $length = 10, $search = null, $order = null, 
                                             $employee_id = null, $start_date = null, $end_date = null,
                                             $pallet_type_id = null, $location_id = null, $status = null) {
        
        // Build the query with proper GROUP BY
        $this->db->select("
            em.idtbl_employee_master as employee_id,
            em.employee_name,
            COALESCE(SUM(fpi.pallet_qty), 0) as total_qty,
            COUNT(DISTINCT fpi.production_id) as production_count,
            'Active' as status_display,
            MAX(DATE(fpi.production_date)) as production_day
        ");
        
        $this->db->from('tbl_employee_master em');
        $this->db->join('tbl_finished_pallet_inventory fpi', 'fpi.employee_id = em.idtbl_employee_master AND fpi.delete_status = 0 AND fpi.status IN (1,2)', 'left');
        
        // Apply filters
        $this->db->where('em.status', 1); // Active employees only
        
        if (!empty($employee_id) && $employee_id != 'all') {
            $this->db->where('em.idtbl_employee_master', $employee_id);
        }
        
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(fpi.production_date) >=', $start_date);
            $this->db->where('DATE(fpi.production_date) <=', $end_date);
        }
        
        if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
            $this->db->where('fpi.pallet_type_id', $pallet_type_id);
        }
        
        if (!empty($location_id) && $location_id != 'all') {
            $this->db->where('fpi.location_id', $location_id);
        }
        
        // Group by employee
        $this->db->group_by('em.idtbl_employee_master');
        $this->db->group_by('em.employee_name');
        
        // Search functionality
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('em.employee_name', $search_value);
            $this->db->group_end();
        }
        
        // Get total count before pagination
        $total_records_query = clone $this->db;
        $total_records = $total_records_query->count_all_results('', FALSE);
        
        // Apply ordering
        if (!empty($order)) {
            $order_column = $order[0]['column'];
            $order_dir = $order[0]['dir'];
            
            $columns = array(
                0 => 'employee_id',
                1 => 'em.employee_name',
                2 => 'total_qty',
                3 => 'production_count'
            );
            
            if (isset($columns[$order_column])) {
                $this->db->order_by($columns[$order_column], $order_dir);
            } else {
                $this->db->order_by('total_qty', 'DESC');
            }
        } else {
            $this->db->order_by('total_qty', 'DESC');
            $this->db->order_by('em.employee_name', 'ASC');
        }
        
        // Apply pagination
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        $data = $query->result_array();
        
        // Format data for DataTable
        $formatted_data = array();
        foreach ($data as $row) {
            $formatted_data[] = array(
                'employee_id' => $row['employee_id'],
                'employee_name' => $row['employee_name'] ? $row['employee_name'] : 'Unknown',
                'total_qty' => $row['total_qty'] ? intval($row['total_qty']) : 0,
                'production_count' => $row['production_count'] ? intval($row['production_count']) : 0,
                'status_display' => $row['status_display'],
                'production_day' => $row['production_day'] ? $row['production_day'] : '-'
            );
        }
        
        // Get filtered count
        $total_filtered = $total_records;
        
        return array(
            'data' => $formatted_data,
            'total_records' => $total_records,
            'total_filtered' => $total_filtered
        );
    }
    
    // ==================================================
    // EMPLOYEE REPORT SUMMARY
    // ==================================================
    
    public function GetEmployeeReportSummary($employee_id = null, $start_date = null, $end_date = null, 
                                            $pallet_type_id = null, $location_id = null) {
        
        // Get total employees
        $this->db->select('COUNT(*) as total_employees');
        $this->db->from('tbl_employee_master');
        $this->db->where('status', 1);
        
        if (!empty($employee_id) && $employee_id != 'all') {
            $this->db->where('idtbl_employee_master', $employee_id);
        }
        
        $total_employees = $this->db->get()->row()->total_employees;
        
        // Get total pallets
        $this->db->select('COALESCE(SUM(pallet_qty), 0) as total_pallets');
        $this->db->from('tbl_finished_pallet_inventory');
        $this->db->where('delete_status', 0);
        $this->db->where_in('status', [1, 2]);
        
        if (!empty($employee_id) && $employee_id != 'all') {
            $this->db->where('employee_id', $employee_id);
        }
        
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(production_date) >=', $start_date);
            $this->db->where('DATE(production_date) <=', $end_date);
        }
        
        if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
            $this->db->where('pallet_type_id', $pallet_type_id);
        }
        
        if (!empty($location_id) && $location_id != 'all') {
            $this->db->where('location_id', $location_id);
        }
        
        $total_pallets = $this->db->get()->row()->total_pallets;
        
        // Get total pallet types
        $this->db->select('COUNT(DISTINCT pallet_type_id) as total_pallet_types');
        $this->db->from('tbl_finished_pallet_inventory');
        $this->db->where('delete_status', 0);
        $this->db->where_in('status', [1, 2]);
        
        if (!empty($employee_id) && $employee_id != 'all') {
            $this->db->where('employee_id', $employee_id);
        }
        
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(production_date) >=', $start_date);
            $this->db->where('DATE(production_date) <=', $end_date);
        }
        
        if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
            $this->db->where('pallet_type_id', $pallet_type_id);
        }
        
        if (!empty($location_id) && $location_id != 'all') {
            $this->db->where('location_id', $location_id);
        }
        
        $total_pallet_types = $this->db->get()->row()->total_pallet_types;
        
        // Get total locations
        $this->db->select('COUNT(DISTINCT location_id) as total_locations');
        $this->db->from('tbl_finished_pallet_inventory');
        $this->db->where('delete_status', 0);
        $this->db->where_in('status', [1, 2]);
        
        if (!empty($employee_id) && $employee_id != 'all') {
            $this->db->where('employee_id', $employee_id);
        }
        
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(production_date) >=', $start_date);
            $this->db->where('DATE(production_date) <=', $end_date);
        }
        
        if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
            $this->db->where('pallet_type_id', $pallet_type_id);
        }
        
        if (!empty($location_id) && $location_id != 'all') {
            $this->db->where('location_id', $location_id);
        }
        
        $total_locations = $this->db->get()->row()->total_locations;
        
        // Get total productions
        $this->db->select('COUNT(DISTINCT production_id) as total_productions');
        $this->db->from('tbl_finished_pallet_inventory');
        $this->db->where('delete_status', 0);
        $this->db->where_in('status', [1, 2]);
        
        if (!empty($employee_id) && $employee_id != 'all') {
            $this->db->where('employee_id', $employee_id);
        }
        
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(production_date) >=', $start_date);
            $this->db->where('DATE(production_date) <=', $end_date);
        }
        
        if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
            $this->db->where('pallet_type_id', $pallet_type_id);
        }
        
        if (!empty($location_id) && $location_id != 'all') {
            $this->db->where('location_id', $location_id);
        }
        
        $total_productions = $this->db->get()->row()->total_productions;
        
        return array(
            'success' => true,
            'summary' => array(
                'total_employees' => intval($total_employees),
                'total_pallets' => intval($total_pallets),
                'total_pallet_types' => intval($total_pallet_types),
                'total_locations' => intval($total_locations),
                'total_productions' => intval($total_productions)
            )
        );
    }
    
    

public function GetEmployeeReportSummaryData($start = 0, $length = 10, $search = null, $order = null, 
                                           $employee_id = null, $start_date = null, $end_date = null,
                                           $pallet_type_id = null, $location_id = null, $group_by = 'employee') {
    
    if ($group_by == 'employee') {
        // Group by employee
        $this->db->select("
            em.idtbl_employee_master as employee_id,
            em.employee_name,
            COUNT(DISTINCT fpi.production_id) as production_count,
            SUM(fpi.pallet_qty) as total_pallets
        ");
        
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_employee_master em', 'em.idtbl_employee_master = fpi.employee_id', 'left');
        
        $this->db->where('fpi.delete_status', 0);
        $this->db->where_in('fpi.status', [1, 2]); // Active and Completed
        
        if (!empty($employee_id) && $employee_id != 'all') {
            $this->db->where('fpi.employee_id', $employee_id);
        }
        
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(fpi.production_date) >=', $start_date);
            $this->db->where('DATE(fpi.production_date) <=', $end_date);
        }
        
        if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
            $this->db->where('fpi.pallet_type_id', $pallet_type_id);
        }
        
        if (!empty($location_id) && $location_id != 'all') {
            $this->db->where('fpi.location_id', $location_id);
        }
        
        $this->db->group_by('em.idtbl_employee_master');
        
        // Search functionality
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('em.employee_name', $search_value);
            $this->db->group_end();
        }
        
        // Get total count before pagination
        $total_records_query = clone $this->db;
        $total_records = $total_records_query->count_all_results('', FALSE);
        
        // Apply ordering
        if (!empty($order)) {
            $order_column = $order[0]['column'];
            $order_dir = $order[0]['dir'];
            
            $columns = array(
                0 => 'em.employee_name',
                1 => 'total_pallets',
                2 => 'production_count'
            );
            
            if (isset($columns[$order_column])) {
                $this->db->order_by($columns[$order_column], $order_dir);
            } else {
                $this->db->order_by('total_pallets', 'DESC');
            }
        } else {
            $this->db->order_by('total_pallets', 'DESC');
        }
        
        // Apply pagination
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        $data = $query->result_array();
        
        // Get summary
        $summary = $this->GetEmployeeReportSummary($employee_id, $start_date, $end_date, $pallet_type_id, $location_id);
        
        return array(
            'data' => $data,
            'total_records' => $total_records,
            'total_filtered' => $total_records,
            'summary' => $summary['summary'] || array()
        );
    }
    
    return array(
        'data' => array(),
        'total_records' => 0,
        'total_filtered' => 0,
        'summary' => array()
    );
}


    
    // ==================================================
    // SAVE PRODUCTION (WITH AUTO STOCK UPDATE)
    // ==================================================
    
    public function SaveProduction() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Get production data from form
            $production_id = $this->input->post('production_id', TRUE);
            $production_date = $this->input->post('production_date', TRUE);
            $employee_id = $this->input->post('employee_id', TRUE);
            $pallet_type_id = $this->input->post('pallet_type_id', TRUE);
            $pallet_qty = $this->input->post('pallet_qty', TRUE);
            $location_id = $this->input->post('location_id', TRUE);
            
            // Validation
            if (empty($production_id) || empty($production_date) || empty($employee_id) || 
                empty($pallet_type_id) || empty($pallet_qty) || empty($location_id)) {
                throw new Exception('Required fields are missing! All fields are required.');
            }
            
            // Check if production ID already exists
            $this->db->where('production_id', $production_id);
            $this->db->where('delete_status', 0);
            $existing = $this->db->get('tbl_finished_pallet_inventory');
            
            if ($existing->num_rows() > 0) {
                throw new Exception('Production ID already exists! Please use a different ID.');
            }
            
            // Get pallet type details
            $this->db->where('idtbl_pallet_types', $pallet_type_id);
            $pallet_type = $this->db->get('tbl_pallet_types')->row();
            
            if (!$pallet_type) {
                throw new Exception('Invalid pallet type selected!');
            }
            
            // Get employee details
            $this->db->select('employee_name');
            $this->db->where('idtbl_employee_master', $employee_id);
            $employee = $this->db->get('tbl_employee_master')->row();
            
            if (!$employee) {
                throw new Exception('Invalid employee selected!');
            }
            
            // Get location details
            $this->db->select('location_name');
            $this->db->where('idtbl_location', $location_id);
            $location = $this->db->get('tbl_location_master')->row();
            
            if (!$location) {
                throw new Exception('Invalid location selected!');
            }
            
            // 1. Insert into tbl_finished_pallet_inventory
            $inventory_data = array(
                'production_id' => $production_id,
                'production_date' => $production_date,
                'employee_id' => intval($employee_id),
                'pallet_type_id' => intval($pallet_type_id),
                'location_id' => intval($location_id),
                'pallet_qty' => intval($pallet_qty),
                'status' => 1, // Active
                'delete_status' => 0,
                'insertdatetime' => $currentDateTime,
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->insert('tbl_finished_pallet_inventory', $inventory_data);
            $inventory_id = $this->db->insert_id();
            
            if (!$inventory_id) {
                throw new Exception('Failed to save production inventory!');
            }
            
            // 2. Update tbl_finish_stock (Auto update stock)
            $this->updateFinishStock($pallet_type_id, $location_id, $pallet_qty, 'ADD');
            
            // 3. Add to production stock history
            $history_data = array(
                'production_id' => $production_id,
                'pallet_type_id' => $pallet_type_id,
                'location_id' => $location_id,
                'quantity' => $pallet_qty,
                'action_type' => 'ADD',
                'notes' => 'Production added: ' . $production_id,
                'insertdatetime' => $currentDateTime
            );
            
            $this->db->insert('tbl_production_stock_history', $history_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Production completed successfully!',
                'production_id' => $production_id,
                'pallet_type' => $pallet_type->pallet_name,
                'employee_name' => $employee->employee_name,
                'location_name' => $location->location_name,
                'pallet_qty' => $pallet_qty
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error saving production: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // UPDATE PRODUCTION (WITH STOCK UPDATE)
    // ==================================================
    
    public function UpdateProduction($id, $production_data, $location_id, $production_id) {
        $this->db->trans_start();
        
        try {
            // 1. Get existing production details
            $this->db->select('pallet_type_id, pallet_qty, location_id as old_location_id');
            $this->db->where('idtbl_finished_pallet_inventory', $id);
            $this->db->where('delete_status', 0);
            $existing_production = $this->db->get('tbl_finished_pallet_inventory')->row();
            
            if (!$existing_production) {
                throw new Exception('Production record not found!');
            }
            
            $old_pallet_type_id = $existing_production->pallet_type_id;
            $old_pallet_qty = $existing_production->pallet_qty;
            $old_location_id = $existing_production->old_location_id;
            $new_pallet_type_id = $production_data['pallet_type_id'];
            $new_pallet_qty = $production_data['pallet_qty'];
            
            // 2. Update production record
            $production_data['location_id'] = $location_id;
            $production_data['updatedatetime'] = date('Y-m-d H:i:s');
            
            $this->db->where('idtbl_finished_pallet_inventory', $id);
            $update_result = $this->db->update('tbl_finished_pallet_inventory', $production_data);
            
            if (!$update_result) {
                $error = $this->db->error();
                throw new Exception('Failed to update production record! Database error: ' . $error['message']);
            }
            
            // 3. Handle stock updates based on changes
            
            // Case 1: Location changed - remove from old location, add to new location
            if ($old_location_id != $location_id) {
                // Remove from old location
                if ($old_pallet_qty > 0) {
                    $this->updateFinishStock($old_pallet_type_id, $old_location_id, $old_pallet_qty, 'REMOVE', 'Location changed');
                }
                // Add to new location
                $this->updateFinishStock($new_pallet_type_id, $location_id, $new_pallet_qty, 'ADD', 'Location changed');
            }
            // Case 2: Quantity changed - adjust stock
            else if ($old_pallet_qty != $new_pallet_qty) {
                $quantity_diff = $new_pallet_qty - $old_pallet_qty;
                if ($quantity_diff > 0) {
                    // Add difference
                    $this->updateFinishStock($new_pallet_type_id, $location_id, $quantity_diff, 'ADD', 'Quantity updated');
                } else if ($quantity_diff < 0) {
                    // Remove difference
                    $this->updateFinishStock($new_pallet_type_id, $location_id, abs($quantity_diff), 'REMOVE', 'Quantity updated');
                }
            }
            // Case 3: Pallet type changed
            else if ($old_pallet_type_id != $new_pallet_type_id) {
                // Remove old pallet type from stock
                $this->updateFinishStock($old_pallet_type_id, $location_id, $old_pallet_qty, 'REMOVE', 'Pallet type changed');
                // Add new pallet type to stock
                $this->updateFinishStock($new_pallet_type_id, $location_id, $new_pallet_qty, 'ADD', 'Pallet type changed');
            }
            
            // 4. Add to history
            $history_data = array(
                'production_id' => $production_id,
                'pallet_type_id' => $new_pallet_type_id,
                'location_id' => $location_id,
                'quantity' => $new_pallet_qty,
                'action_type' => 'UPDATE',
                'notes' => 'Production updated: ' . $production_id,
                'insertdatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('tbl_production_stock_history', $history_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Production updated successfully!',
                'production_id' => $production_id
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating production: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // DELETE PRODUCTION (WITH STOCK UPDATE)
    // ==================================================
    
    public function DeleteProduction($id, $production_id) {
        $this->db->trans_start();
        
        try {
            // 1. Get production details before deletion
            $this->db->select('pallet_type_id, pallet_qty, location_id');
            $this->db->where('idtbl_finished_pallet_inventory', $id);
            $this->db->where('production_id', $production_id);
            $production = $this->db->get('tbl_finished_pallet_inventory')->row();
            
            if (!$production) {
                throw new Exception('Production record not found!');
            }
            
            $pallet_type_id = $production->pallet_type_id;
            $pallet_qty = $production->pallet_qty;
            $location_id = $production->location_id;
            
            // 2. Remove from tbl_finish_stock
            if ($pallet_qty > 0) {
                $this->updateFinishStock($pallet_type_id, $location_id, $pallet_qty, 'REMOVE', 'Production deleted: ' . $production_id);
            }
            
            // 3. Soft delete production record
            $this->db->where('idtbl_finished_pallet_inventory', $id);
            $this->db->where('production_id', $production_id);
            $this->db->update('tbl_finished_pallet_inventory', array(
                'delete_status' => 1,
                'status' => 4, // Deleted
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            $affected_rows = $this->db->affected_rows();
            
            if ($affected_rows === 0) {
                throw new Exception('Failed to delete production record!');
            }
            
            // 4. Add to history
            $history_data = array(
                'production_id' => $production_id,
                'pallet_type_id' => $pallet_type_id,
                'location_id' => $location_id,
                'quantity' => $pallet_qty,
                'action_type' => 'DELETE',
                'notes' => 'Production deleted: ' . $production_id,
                'insertdatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('tbl_production_stock_history', $history_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Production deleted successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error deleting production: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // UPDATE PRODUCTION STATUS (WITH STOCK UPDATE)
    // ==================================================
    
    public function UpdateProductionStatus($id, $status) {
        $this->db->trans_start();
        
        try {
            // 1. Get production details
            $this->db->select('production_id, pallet_type_id, pallet_qty, location_id');
            $this->db->where('idtbl_finished_pallet_inventory', $id);
            $this->db->where('delete_status', 0);
            $production = $this->db->get('tbl_finished_pallet_inventory')->row();
            
            if (!$production) {
                throw new Exception('Production record not found!');
            }
            
            $pallet_type_id = $production->pallet_type_id;
            $pallet_qty = $production->pallet_qty;
            $location_id = $production->location_id;
            $production_id = $production->production_id;
            
            // 2. Update status
            $update_data = array(
                'status' => $status,
                'updatedatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->where('idtbl_finished_pallet_inventory', $id);
            $result = $this->db->update('tbl_finished_pallet_inventory', $update_data);
            
            if (!$result) {
                throw new Exception('Failed to update production status!');
            }
            
            // 3. Handle stock changes based on status
            if ($status == 3) { // Cancelled - remove from stock
                $this->updateFinishStock($pallet_type_id, $location_id, $pallet_qty, 'REMOVE', 'Production cancelled: ' . $production_id);
                
                // Add to history
                $history_data = array(
                    'production_id' => $production_id,
                    'pallet_type_id' => $pallet_type_id,
                    'location_id' => $location_id,
                    'quantity' => $pallet_qty,
                    'action_type' => 'REMOVE',
                    'notes' => 'Production cancelled: ' . $production_id,
                    'insertdatetime' => date('Y-m-d H:i:s')
                );
                
                $this->db->insert('tbl_production_stock_history', $history_data);
            }
            else if ($status == 2 && $pallet_qty > 0) { // Completed - ensure stock is added
                // Check if stock exists for this location
                $this->db->where('pallet_type_id', $pallet_type_id);
                $this->db->where('location_id', $location_id);
                $existing_stock = $this->db->get('tbl_finish_stock')->row();
                
                if (!$existing_stock || $existing_stock->available_qty == 0) {
                    $this->updateFinishStock($pallet_type_id, $location_id, $pallet_qty, 'ADD', 'Production completed: ' . $production_id);
                }
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Production status updated successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // STOCK MANAGEMENT FUNCTIONS
    // ==================================================
    
    private function updateFinishStock($pallet_type_id, $location_id, $quantity, $action, $notes = '') {
        // Check if stock record exists
        $this->db->where('pallet_type_id', $pallet_type_id);
        $this->db->where('location_id', $location_id);
        $existing_stock = $this->db->get('tbl_finish_stock')->row();
        
        $current_qty = 0;
        if ($existing_stock) {
            $current_qty = $existing_stock->available_qty;
        }
        
        // Calculate new quantity
        $new_qty = $current_qty;
        if ($action == 'ADD') {
            $new_qty += $quantity;
        } else if ($action == 'REMOVE') {
            $new_qty -= $quantity;
            if ($new_qty < 0) $new_qty = 0; // Prevent negative stock
        }
        
        $stock_data = array(
            'pallet_type_id' => $pallet_type_id,
            'location_id' => $location_id,
            'available_qty' => $new_qty,
            'updatedatetime' => date('Y-m-d H:i:s')
        );
        
        if ($existing_stock) {
            // Update existing record
            $this->db->where('pallet_type_id', $pallet_type_id);
            $this->db->where('location_id', $location_id);
            $this->db->update('tbl_finish_stock', $stock_data);
        } else {
            // Insert new record
            $stock_data['insertdatetime'] = date('Y-m-d H:i:s');
            $this->db->insert('tbl_finish_stock', $stock_data);
        }
        
        return $new_qty;
    }
    
    public function GetFinishStock() {
        $this->db->select('fs.*, 
            pt.pallet_name,
            pt.length,
            pt.width,
            lm.location_name');
        $this->db->from('tbl_finish_stock fs');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fs.pallet_type_id', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fs.location_id', 'left');
        $this->db->where('fs.available_qty >', 0);
        $this->db->order_by('pt.pallet_name', 'ASC');
        $this->db->order_by('lm.location_name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function UpdateStockLocation($stock_id, $location_id) {
        $this->db->trans_start();
        
        try {
            // Get current stock details
            $this->db->select('fs.*, pt.pallet_name, lm_old.location_name as old_location');
            $this->db->from('tbl_finish_stock fs');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fs.pallet_type_id', 'left');
            $this->db->join('tbl_location_master lm_old', 'lm_old.idtbl_location = fs.location_id', 'left');
            $this->db->where('fs.idtbl_finish_stock', $stock_id);
            $current_stock = $this->db->get()->row();
            
            if (!$current_stock) {
                throw new Exception('Stock record not found!');
            }
            
            if ($current_stock->location_id == $location_id) {
                throw new Exception('Stock is already in this location!');
            }
            
            // Get new location name
            $this->db->select('location_name');
            $this->db->where('idtbl_location', $location_id);
            $new_location = $this->db->get('tbl_location_master')->row();
            
            if (!$new_location) {
                throw new Exception('New location not found!');
            }
            
            // Check if stock already exists in new location
            $this->db->where('pallet_type_id', $current_stock->pallet_type_id);
            $this->db->where('location_id', $location_id);
            $existing_stock_new = $this->db->get('tbl_finish_stock')->row();
            
            if ($existing_stock_new) {
                // Update existing stock in new location
                $new_qty = $existing_stock_new->available_qty + $current_stock->available_qty;
                $this->db->where('idtbl_finish_stock', $existing_stock_new->idtbl_finish_stock);
                $this->db->update('tbl_finish_stock', array(
                    'available_qty' => $new_qty,
                    'updatedatetime' => date('Y-m-d H:i:s')
                ));
                
                // Delete old stock record
                $this->db->where('idtbl_finish_stock', $stock_id);
                $this->db->delete('tbl_finish_stock');
            } else {
                // Update location in current stock record
                $this->db->where('idtbl_finish_stock', $stock_id);
                $this->db->update('tbl_finish_stock', array(
                    'location_id' => $location_id,
                    'updatedatetime' => date('Y-m-d H:i:s')
                ));
            }
            
            // Add to history
            $history_data = array(
                'pallet_type_id' => $current_stock->pallet_type_id,
                'location_id' => $location_id,
                'quantity' => $current_stock->available_qty,
                'action_type' => 'UPDATE',
                'notes' => 'Stock moved from ' . $current_stock->old_location . ' to ' . $new_location->location_name,
                'insertdatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('tbl_production_stock_history', $history_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Stock location updated successfully!',
                'new_location' => $new_location->location_name
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating stock location: ' . $e->getMessage()
            );
        }
    }
    
    public function DispatchStock($stock_id, $dispatch_qty, $customer_id, $dispatch_date) {
        $this->db->trans_start();
        
        try {
            // Get stock details
            $this->db->select('fs.*, pt.pallet_name, lm.location_name');
            $this->db->from('tbl_finish_stock fs');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fs.pallet_type_id', 'left');
            $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fs.location_id', 'left');
            $this->db->where('fs.idtbl_finish_stock', $stock_id);
            $stock = $this->db->get()->row();
            
            if (!$stock) {
                throw new Exception('Stock record not found!');
            }
            
            if ($stock->available_qty < $dispatch_qty) {
                throw new Exception('Insufficient stock! Available: ' . $stock->available_qty);
            }
            
            // Get customer details
            $this->db->select('customer_name');
            $this->db->where('idtbl_customer_master', $customer_id);
            $customer = $this->db->get('tbl_customer_master')->row();
            
            if (!$customer) {
                throw new Exception('Customer not found!');
            }
            
            // Update stock quantity
            $new_qty = $stock->available_qty - $dispatch_qty;
            $this->db->where('idtbl_finish_stock', $stock_id);
            $this->db->update('tbl_finish_stock', array(
                'available_qty' => $new_qty,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            // Add dispatch record (you might want to create a separate table for this)
            $dispatch_data = array(
                'stock_id' => $stock_id,
                'pallet_type_id' => $stock->pallet_type_id,
                'location_id' => $stock->location_id,
                'customer_id' => $customer_id,
                'dispatch_qty' => $dispatch_qty,
                'dispatch_date' => $dispatch_date,
                'notes' => 'Dispatched to ' . $customer->customer_name,
                'insertdatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('tbl_stock_dispatch', $dispatch_data);
            
            // Add to history
            $history_data = array(
                'pallet_type_id' => $stock->pallet_type_id,
                'location_id' => $stock->location_id,
                'quantity' => $dispatch_qty,
                'action_type' => 'DISPATCH',
                'notes' => 'Dispatched ' . $dispatch_qty . ' pallets to ' . $customer->customer_name,
                'insertdatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('tbl_production_stock_history', $history_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Stock dispatched successfully!',
                'remaining_qty' => $new_qty,
                'customer_name' => $customer->customer_name
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error dispatching stock: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // GET PRODUCTION BY ID (EDIT & VIEW)
    // ==================================================
    
    public function GetProductionById($id, $action = 'edit') {
        $this->db->select('fpi.*, 
            em.employee_name,
            pt.pallet_name,
            pt.length,
            pt.width,
            lm.location_name');
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_employee_master em', 'em.idtbl_employee_master = fpi.employee_id', 'left');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fpi.pallet_type_id', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fpi.location_id', 'left');
        $this->db->where('fpi.idtbl_finished_pallet_inventory', $id);
        $this->db->where('fpi.delete_status', 0);
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $production = $query->row();
            $production_date = date('Y-m-d', strtotime($production->production_date));
            
            $response_data = array(
                'idtbl_finished_pallet_inventory' => $production->idtbl_finished_pallet_inventory,
                'production_id' => $production->production_id,
                'production_date' => $production_date,
                'employee_id' => $production->employee_id,
                'employee_name' => $production->employee_name,
                'pallet_type_id' => $production->pallet_type_id,
                'pallet_name' => $production->pallet_name,
                'length' => $production->length,
                'width' => $production->width,
                'location_id' => $production->location_id,
                'location_name' => $production->location_name,
                'pallet_qty' => $production->pallet_qty,
                'status' => $production->status,
                'insertdatetime' => $production->insertdatetime,
                'updatedatetime' => $production->updatedatetime
            );
            
            return array(
                'success' => true,
                'data' => $response_data,
                'action' => $action
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Production record not found!'
            );
        }
    }
    
    // ==================================================
    // PRODUCTION LIST DATATABLE FUNCTION
    // ==================================================
    
    public function GetProductionListDatatable($start = 0, $length = 10, $search = null, $order = null) {
        // Build query
        $this->db->select('fpi.idtbl_finished_pallet_inventory, fpi.production_id, fpi.production_date, 
            em.employee_name, pt.pallet_name, fpi.pallet_qty,
            lm.location_name, fpi.status, fpi.insertdatetime');
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_employee_master em', 'em.idtbl_employee_master = fpi.employee_id', 'left');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fpi.pallet_type_id', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fpi.location_id', 'left');
        $this->db->where('fpi.delete_status', 0);
        
        // Search functionality
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('fpi.production_id', $search_value);
            $this->db->or_like('em.employee_name', $search_value);
            $this->db->or_like('pt.pallet_name', $search_value);
            $this->db->or_like('lm.location_name', $search_value);
            $this->db->group_end();
        }
        
        // Get total count before pagination
        $total_records_query = clone $this->db;
        $total_records = $total_records_query->count_all_results('', FALSE);
        
        // Apply ordering
        if (!empty($order)) {
            $order_column = $order[0]['column'];
            $order_dir = $order[0]['dir'];
            
            $columns = array(
                0 => 'fpi.idtbl_finished_pallet_inventory',
                1 => 'fpi.production_id',
                2 => 'fpi.production_date',
                3 => 'em.employee_name',
                4 => 'pt.pallet_name',
                5 => 'fpi.pallet_qty',
                6 => 'lm.location_name',
                7 => 'fpi.status',
                8 => 'fpi.insertdatetime'
            );
            
            if (isset($columns[$order_column])) {
                $this->db->order_by($columns[$order_column], $order_dir);
            } else {
                $this->db->order_by('fpi.insertdatetime', 'DESC');
            }
        } else {
            $this->db->order_by('fpi.insertdatetime', 'DESC');
        }
        
        // Apply pagination
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        $data = $query->result_array();
        
        // Format data for DataTable
        $formatted_data = array();
        foreach ($data as $row) {
            $status_badge = '';
            switch($row['status']) {
                case 1: $status_badge = '<span class="badge badge-success">Active</span>'; break;
                case 2: $status_badge = '<span class="badge badge-info">Completed</span>'; break;
                case 3: $status_badge = '<span class="badge badge-danger">Cancelled</span>'; break;
                case 4: $status_badge = '<span class="badge badge-secondary">Deleted</span>'; break;
                default: $status_badge = '<span class="badge badge-secondary">Unknown</span>';
            }
            
            $formatted_data[] = array(
                'idtbl_finished_pallet_inventory' => $row['idtbl_finished_pallet_inventory'],
                'production_id' => $row['production_id'],
                'production_date' => date('Y-m-d', strtotime($row['production_date'])),
                'employee_name' => $row['employee_name'],
                'pallet_name' => $row['pallet_name'],
                'location_name' => $row['location_name'] ? $row['location_name'] : 'Not Assigned',
                'pallet_qty' => $row['pallet_qty'],
                'status' => $status_badge,
                'insertdatetime' => $row['insertdatetime'],
                'raw_status' => $row['status']
            );
        }
        
        // Get filtered count
        $this->db->select('COUNT(*) as count');
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_employee_master em', 'em.idtbl_employee_master = fpi.employee_id', 'left');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fpi.pallet_type_id', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fpi.location_id', 'left');
        $this->db->where('fpi.delete_status', 0);
        
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('fpi.production_id', $search_value);
            $this->db->or_like('em.employee_name', $search_value);
            $this->db->or_like('pt.pallet_name', $search_value);
            $this->db->or_like('lm.location_name', $search_value);
            $this->db->group_end();
        }
        
        $filtered_query = $this->db->get();
        $total_filtered = $filtered_query->row()->count;
        
        return array(
            'data' => $formatted_data,
            'total_records' => $total_records,
            'total_filtered' => $total_filtered
        );
    }
    
    // ==================================================
    // EMPLOYEE REPORT FUNCTIONS
    // ==================================================
    

    
    private function GetEmployeeProductionSummary($employee_id, $pallet_type_id, $location_id, $start_date = null, $end_date = null) {
        $this->db->select("
            COUNT(DISTINCT fpi.production_id) as total_productions,
            SUM(fpi.pallet_qty) as total_pallets,
            MIN(DATE(fpi.production_date)) as first_production,
            MAX(DATE(fpi.production_date)) as last_production
        ");
        
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->where('fpi.delete_status', 0);
        $this->db->where('fpi.employee_id', $employee_id);
        $this->db->where('fpi.pallet_type_id', $pallet_type_id);
        $this->db->where('fpi.location_id', $location_id);
        
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(fpi.production_date) >=', $start_date);
            $this->db->where('DATE(fpi.production_date) <=', $end_date);
        }
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return array();
    }
    
    // ==================================================
    // PRODUCTION ID MANAGEMENT
    // ==================================================
    
    public function GenerateProductionID() {
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('production_id');
        $this->db->from('tbl_finished_pallet_inventory');
        $this->db->like('production_id', 'PROD-' . $year . $month, 'after');
        $this->db->order_by('idtbl_finished_pallet_inventory', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get();
        
        if($result->num_rows() > 0){
            $lastNumber = $result->row()->production_id;
            $lastSeq = intval(substr($lastNumber, -3));
            $newSeq = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newSeq = '001';
        }
        
        $productionId = 'PROD-' . $year . $month . $newSeq;
        
        echo json_encode(array('production_id' => $productionId));
    }
    
    public function CheckProductionIDExists($production_id) {
        $this->db->where('production_id', $production_id);
        $this->db->where('delete_status', 0);
        $query = $this->db->get('tbl_finished_pallet_inventory');
        
        if ($query->num_rows() > 0) {
            return array(
                'exists' => true,
                'message' => 'Production ID already exists in the system!'
            );
        } else {
            return array(
                'exists' => false,
                'message' => 'Production ID is available'
            );
        }
    }
    
    // ==================================================
    // UTILITY FUNCTIONS
    // ==================================================
    
    public function GetProductionDetails($id) {
        $this->db->select('fpi.*, 
            em.employee_name,
            pt.pallet_name,
            lm.location_name');
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_employee_master em', 'em.idtbl_employee_master = fpi.employee_id', 'left');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fpi.pallet_type_id', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fpi.location_id', 'left');
        $this->db->where('fpi.idtbl_finished_pallet_inventory', $id);
        $this->db->where('fpi.delete_status', 0);
        
        $query = $this->db->get();
        return $query->row();
    }
}
?>