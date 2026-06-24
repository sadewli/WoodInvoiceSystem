<?php
class Piecesinfo extends CI_Model {
    
    public function Piecesinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $piecetypename = $this->input->post('piecetypename');
        $length_inches = $this->input->post('length');
        $width_inches = $this->input->post('width');
        $height_inches = $this->input->post('height');
        $description = $this->input->post('description');
        
        // Convert inches to feet for CFT calculation
        $length_feet = $length_inches / 12;
        $width_feet = $width_inches / 12;
        $height_feet = $height_inches / 12;
        
        // Calculate CFT per unit (Length × Width × Height in feet)
        $cft_per_unit = $length_feet * $width_feet * $height_feet;
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){ 
            $recordID = $this->input->post('recordID'); 
        }
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        if($recordOption == 1){
            // Check for duplicate piece type name (only if not empty)
            if(!empty(trim($piecetypename)) && trim($piecetypename) != '-') {
                $this->db->where('piece_type_name', $piecetypename);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_pieces_type');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Piece type name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new piece type with default values for empty fields
            $data = array(
                'piece_type_name' => (!empty(trim($piecetypename))) ? trim($piecetypename) : '-',
                'length' => $length_inches,
                'width' => $width_inches,
                'height' => $height_inches,
                'cft_per_unit' => $cft_per_unit,
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            $this->db->insert('tbl_pieces_type', $data);
            
        } else {
            // Update existing piece type with default values for empty fields
            $data = array(
                'piece_type_name' => (!empty(trim($piecetypename))) ? trim($piecetypename) : '-',
                'length' => $length_inches,
                'width' => $width_inches,
                'height' => $height_inches,
                'cft_per_unit' => $cft_per_unit,
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'updatedatetime' => $updatedatetime
            );
            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_pieces_type', $data);
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return array(
                'status' => 'success',
                'title' => ($recordOption == 1) ? 'Piece Type Added' : 'Piece Type Updated',
                'message' => ($recordOption == 1) ? 'Piece Type Added Successfully' : 'Piece Type Updated Successfully',
                'type' => ($recordOption == 1) ? 'success' : 'info'
            );
        } else {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Record Error',
                'message' => 'An error occurred while saving the piece type',
                'type' => 'error'
            );
        }
    }
    
    public function Piecesedit(){
        $recordID = $this->input->post('recordID');
        
        // Debug: Check if recordID is received
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_pieces_type');
        $this->db->where('idtbl_pieces_type', $recordID);
        // Remove status check to allow editing of inactive records too
        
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
                'message' => 'Piece type not found. Record ID: ' . $recordID
            );
        }
    }
    
    public function Getpiecesdetails(){
        $piecesID = $this->input->post('pieces_id');
        
        $this->db->select('*');
        $this->db->from('tbl_pieces_type');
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
                'message' => 'Piece type not found'
            );
        }
    }
    
    public function Piecesstatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('idtbl_pieces_type', $recordID);
        $check_record = $this->db->get('tbl_pieces_type');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Piece type not found in the database',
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
            $this->db->update('tbl_pieces_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Piece Type Activated',
                    'message' => 'Piece Type Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the piece type',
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
            $this->db->update('tbl_pieces_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Piece Type Deactivated',
                    'message' => 'Piece Type Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the piece type',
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
            $this->db->update('tbl_pieces_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Piece Type Deleted',
                    'message' => 'Piece Type Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the piece type',
                    'type' => 'error'
                );
            }
        }
    }
}
?>