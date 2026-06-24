<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class GrnPieces extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('GrnPiecesinfo');
        
        // Start session
        if(!session_id()) {
            session_start();
        }
    }
    
    public function Piecesmanagement(){
        // Check if user is logged in
        if(!isset($_SESSION['userid'])) {
            redirect('login'); // ඔබගේ login page එකට redirect කරන්න
        }
        
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        $result['viewcheck'] = 1; // View is always allowed
        
        // Check privileges for GRN Pieces Type Management - ID 41
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 41){ // GRN Pieces Type Management menu ID is 41
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        // Debug: Log privileges
        error_log("GRN Pieces Privileges - Add: {$result['addcheck']}, Edit: {$result['editcheck']}, Delete: {$result['deletecheck']}, Status: {$result['statuscheck']}");
        
        $this->load->view('grnpiecesmanagement', $result);
    }
    
    public function Piecesinsertupdate(){
        // Check session
        if(!isset($_SESSION['userid'])) {
            echo json_encode(array(
                'status' => 'error',
                'title' => 'Session Expired',
                'message' => 'Your session has expired. Please login again.',
                'type' => 'error'
            ));
            return;
        }
        
        $result = $this->GrnPiecesinfo->Piecesinsertupdate();
        echo json_encode($result);
    }
    
    public function Piecesedit(){
        $result = $this->GrnPiecesinfo->Piecesedit();
        echo json_encode($result);
    }
    
    public function Piecesstatus(){
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->GrnPiecesinfo->Piecesstatus($recordID, $type);
        echo json_encode($result);
    }
    
    public function Getpiecesdetails(){
        $result = $this->GrnPiecesinfo->Getpiecesdetails();
        echo json_encode($result);
    }
    
    // NEW METHOD FOR DATATABLES AJAX REQUEST
    public function getPiecesList() {
        // Check session
        if(!isset($_SESSION['userid'])) {
            echo json_encode(array(
                "draw" => intval($this->input->post('draw')),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array()
            ));
            return;
        }
        
        // Load database
        $this->load->database();
        
        // Get DataTables parameters
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $searchValue = $this->input->post('search')['value'];
        $orderColumn = $this->input->post('order')[0]['column'];
        $orderDir = $this->input->post('order')[0]['dir'];
        
        // Column names mapping
        $columns = array(
            0 => 'idtbl_pieces_type',
            1 => 'piece_type_name',
            2 => 'length',
            3 => 'width',
            4 => 'height',
            5 => 'cft_per_unit',
            6 => 'description',
            7 => 'status'
        );
        
        $orderBy = $columns[$orderColumn];
        
        // Build query
        $this->db->from('tbl_grn_pieces_type');
        $this->db->where_in('status', [1, 2]); // Only active and inactive
        
        // Search filter
        if(!empty($searchValue)) {
            $this->db->group_start();
            $this->db->like('piece_type_name', $searchValue);
            $this->db->or_like('description', $searchValue);
            $this->db->or_like('CONCAT(length, "×", width, "×", height)', $searchValue);
            $this->db->or_like('cft_per_unit', $searchValue);
            $this->db->group_end();
        }
        
        // Get total records count
        $totalRecords = $this->db->count_all_results('', FALSE);
        
        // Apply ordering
        if(!empty($orderBy)) {
            $this->db->order_by($orderBy, $orderDir);
        } else {
            $this->db->order_by('idtbl_pieces_type', 'DESC');
        }
        
        // Apply limit and offset
        if($length != -1) {
            $this->db->limit($length, $start);
        }
        
        // Execute query
        $query = $this->db->get();
        $data = $query->result_array();
        
        // Prepare response
        $response = array(
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalRecords,
            "data" => $data
        );
        
        echo json_encode($response);
    }
}
?>