<?php
class GrnPiecesinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        
        // Start session if not started
        if(!session_id()) {
            session_start();
        }
    }
    
    public function Piecesinsertupdate(){
        $this->db->trans_begin();
        
        // Check session
        if(!isset($_SESSION['userid'])) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Session Error',
                'message' => 'User session not found. Please login again.',
                'type' => 'error'
            );
        }
        
        $userID = $_SESSION['userid'];
        $piecetypename = $this->input->post('piecetypename', TRUE);
        $length_inches = $this->input->post('length', TRUE);
        $width_inches = $this->input->post('width', TRUE);
        $height_inches = $this->input->post('height', TRUE);
        $description = $this->input->post('description', TRUE);
        
        // Validate dimensions
        if(empty($length_inches) || empty($width_inches) || empty($height_inches)) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Length, Width, and Height are required.',
                'type' => 'error'
            );
        }
        
        // Convert to float
        $length_inches = floatval($length_inches);
        $width_inches = floatval($width_inches);
        $height_inches = floatval($height_inches);
        
        // Convert inches to feet for CFT calculation
        $length_feet = $length_inches / 12;
        $width_feet = $width_inches / 12;
        $height_feet = $height_inches / 12;
        
        // Calculate CFT per unit (Length × Width × Height in feet)
        $cft_per_unit = $length_feet * $width_feet * $height_feet;
        
        $recordOption = $this->input->post('recordOption', TRUE);
        $recordID = $this->input->post('recordID', TRUE);
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        if($recordOption == 1){
            // Check for duplicate piece type name
            if(!empty(trim($piecetypename))) {
                $this->db->where('piece_type_name', $piecetypename);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_grn_pieces_type');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'GRN Piece Type name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new piece type
            $data = array(
                'piece_type_name' => (!empty(trim($piecetypename))) ? trim($piecetypename) : '-',
                'length' => $length_inches,
                'width' => $width_inches,
                'height' => $height_inches,
                'cft_per_unit' => round($cft_per_unit, 4),
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'status' => '1',
                'insertdatetime' => $updatedatetime,
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->insert('tbl_grn_pieces_type', $data);
            
            if ($this->db->affected_rows() > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'GRN Piece Type Added',
                    'message' => 'GRN Piece Type Added Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Insert Error',
                    'message' => 'Failed to insert GRN piece type record',
                    'type' => 'error'
                );
            }
            
        } else {
            // Check for duplicate piece type name (excluding current record)
            if(!empty(trim($piecetypename))) {
                $this->db->where('piece_type_name', $piecetypename);
                $this->db->where('idtbl_pieces_type !=', $recordID);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_grn_pieces_type');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'GRN Piece Type name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Update existing piece type
            $data = array(
                'piece_type_name' => (!empty(trim($piecetypename))) ? trim($piecetypename) : '-',
                'length' => $length_inches,
                'width' => $width_inches,
                'height' => $height_inches,
                'cft_per_unit' => round($cft_per_unit, 4),
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_grn_pieces_type', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'GRN Piece Type Updated',
                    'message' => 'GRN Piece Type Updated Successfully',
                    'type' => 'info'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Update Error',
                    'message' => 'Failed to update GRN piece type record',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function Piecesedit(){
        $recordID = $this->input->post('recordID', TRUE);
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_grn_pieces_type');
        $this->db->where('idtbl_pieces_type', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_pieces_type,
                    'piecetypename' => $row->piece_type_name,
                    'length' => $row->length,
                    'width' => $row->width,
                    'height' => $row->height,
                    'description' => $row->description,
                    'cft_per_unit' => $row->cft_per_unit,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'GRN piece type not found. Record ID: ' . $recordID
            );
        }
    }
    
    public function Getpiecesdetails(){
        $piecesID = $this->input->post('pieces_id', TRUE);
        
        if(empty($piecesID)) {
            return array(
                'status' => 'error',
                'message' => 'Piece ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_grn_pieces_type');
        $this->db->where('idtbl_pieces_type', $piecesID);
        $this->db->where('status', 1);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_pieces_type,
                    'piece_type_name' => $row->piece_type_name,
                    'length' => $row->length,
                    'width' => $row->width,
                    'height' => $row->height,
                    'cft_per_unit' => $row->cft_per_unit
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'GRN piece type not found or inactive'
            );
        }
    }
    
    public function Piecesstatus($recordID, $type){
        $this->db->trans_begin();

        // Check session
        if(!isset($_SESSION['userid'])) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Session Error',
                'message' => 'User session not found. Please login again.',
                'type' => 'error'
            );
        }

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('idtbl_pieces_type', $recordID);
        $check_record = $this->db->get('tbl_grn_pieces_type');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'GRN piece type not found in the database',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate piece type
            $data = array(
                'status' => '1',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_grn_pieces_type', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'GRN Piece Type Activated',
                    'message' => 'GRN Piece Type Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the GRN piece type',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate piece type
            $data = array(
                'status' => '2',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_grn_pieces_type', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'GRN Piece Type Deactivated',
                    'message' => 'GRN Piece Type Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the GRN piece type',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete piece type
            $data = array(
                'status' => '3',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_grn_pieces_type', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'GRN Piece Type Deleted',
                    'message' => 'GRN Piece Type Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the GRN piece type',
                    'type' => 'error'
                );
            }
        }
    }
}
?>