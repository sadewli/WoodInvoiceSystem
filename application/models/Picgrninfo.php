<?php
class Picgrninfo extends CI_Model {
    
    // ==================== PIECES TYPE MANAGEMENT FUNCTIONS ====================
    
    public function PiecesTypeInsertUpdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $piece_type_name = trim($this->input->post('piece_type_name'));
        $length = $this->input->post('length');
        $width = $this->input->post('width');
        $height = $this->input->post('height');
        $cft_per_unit = $this->input->post('cft_per_unit');
        $description = trim($this->input->post('description'));
        
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        
        $current_datetime = date('Y-m-d H:i:s');
        
        // Validate required fields
        if(empty($piece_type_name) || $piece_type_name == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Piece type name is required',
                'type' => 'warning'
            );
        }
        
        // Validate dimensions
        if(empty($length) || $length <= 0) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Length must be greater than 0',
                'type' => 'warning'
            );
        }
        
        if(empty($width) || $width <= 0) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Width must be greater than 0',
                'type' => 'warning'
            );
        }
        
        if(empty($height) || $height <= 0) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Height must be greater than 0',
                'type' => 'warning'
            );
        }
        
        // Validate CFT
        if(empty($cft_per_unit) || $cft_per_unit <= 0) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'CFT per unit must be greater than 0',
                'type' => 'warning'
            );
        }
        
        if($recordOption == 1){
            // INSERT NEW PIECE TYPE
            
            // Check for duplicate piece type name
            $this->db->where('piece_type_name', $piece_type_name);
            $this->db->where('status !=', 3); // Not deleted
            $check = $this->db->get('tbl_grn_pieces_type');
            
            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'Piece type name already exists',
                    'type' => 'warning'
                );
            }
            
            // Insert data
            $data = array(
                'piece_type_name' => $piece_type_name,
                'length' => $length,
                'width' => $width,
                'height' => $height,
                'cft_per_unit' => $cft_per_unit,
                'description' => $description,
                'status' => 1,
                'insertdatetime' => $current_datetime
            );
            
            $this->db->insert('tbl_grn_pieces_type', $data);
            $insert_id = $this->db->insert_id();
            
            if ($insert_id > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Piece type added successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to add piece type',
                    'type' => 'error'
                );
            }
            
        } else {
            // UPDATE EXISTING PIECE TYPE
            
            if(empty($recordID)) {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Record ID is required for update',
                    'type' => 'error'
                );
            }
            
            // Check for duplicate piece type name (excluding current record)
            $this->db->where('piece_type_name', $piece_type_name);
            $this->db->where('idtbl_pieces_type !=', $recordID);
            $this->db->where('status !=', 3);
            $check = $this->db->get('tbl_grn_pieces_type');
            
            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'Piece type name already exists',
                    'type' => 'warning'
                );
            }
            
            // Update data
            $data = array(
                'piece_type_name' => $piece_type_name,
                'length' => $length,
                'width' => $width,
                'height' => $height,
                'cft_per_unit' => $cft_per_unit,
                'description' => $description,
                'updatedatetime' => $current_datetime
            );
            
            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_grn_pieces_type', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Piece type updated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to update piece type',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function PiecesTypeEdit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->where('idtbl_pieces_type', $recordID);
        $respond = $this->db->get('tbl_grn_pieces_type');
        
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
                    'cft_per_unit' => $row->cft_per_unit,
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Piece type not found'
            );
        }
    }
    
    public function PiecesTypeStatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('idtbl_pieces_type', $recordID);
        $check_record = $this->db->get('tbl_grn_pieces_type');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Piece type not found',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate (status = 1)
            $data = array(
                'status' => 1,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_grn_pieces_type', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Activated',
                    'message' => 'Piece type activated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to activate piece type',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate (status = 2)
            $data = array(
                'status' => 2,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_grn_pieces_type', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Deactivated',
                    'message' => 'Piece type deactivated successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to deactivate piece type',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete (status = 3)
            // Check if piece type is being used in other tables
            // For example: tbl_pallet_items, tbl_grn_items, etc.
            $check_usage = $this->checkPieceTypeUsage($recordID);
            
            if($check_usage['is_used']) {
                return array(
                    'status' => 'error',
                    'title' => 'Cannot Delete',
                    'message' => 'Cannot delete piece type. It is being used in ' . $check_usage['table_name'] . '.',
                    'type' => 'error'
                );
            }
            
            $data = array(
                'status' => 3,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_pieces_type', $recordID);
            $this->db->update('tbl_grn_pieces_type', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Deleted',
                    'message' => 'Piece type deleted successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to delete piece type',
                    'type' => 'error'
                );
            }
        }
    }
    
    private function checkPieceTypeUsage($piece_type_id) {
        // Check in tbl_pallet_items
        $this->db->where('piece_type_id', $piece_type_id);
        $this->db->where('delete_status', 0);
        $pallet_items = $this->db->get('tbl_pallet_items');
        
        if($pallet_items->num_rows() > 0) {
            return array('is_used' => true, 'table_name' => 'pallet items');
        }
        
        // Check in tbl_grn_items
        $this->db->where('wood_type_id', $piece_type_id); // Assuming wood_type_id references pieces_type
        $this->db->where('delete_status', 0);
        $grn_items = $this->db->get('tbl_grn_items');
        
        if($grn_items->num_rows() > 0) {
            return array('is_used' => true, 'table_name' => 'GRN items');
        }
        
        return array('is_used' => false, 'table_name' => '');
    }
    
    // Calculate CFT based on dimensions
    public function CalculateCFT($length, $width, $height){
        if(empty($length) || empty($width) || empty($height)) {
            return array(
                'status' => 'error',
                'message' => 'All dimensions are required'
            );
        }
        
        // Convert inches to feet (1 foot = 12 inches)
        $length_feet = $length / 12;
        $width_feet = $width / 12;
        $height_feet = $height / 12;
        
        // Calculate CFT: length × width × height (in feet)
        $cft = $length_feet * $width_feet * $height_feet;
        
        // Format to 4 decimal places
        $cft_formatted = number_format($cft, 4, '.', '');
        
        return array(
            'status' => 'success',
            'cft' => $cft_formatted,
            'formula' => "CFT = (Length × Width × Height) ÷ 1728",
            'calculation' => "($length × $width × $height) ÷ 1728 = $cft_formatted"
        );
    }
    
    // Get all active piece types for dropdown
    public function GetActivePieceTypes(){
        $this->db->select('idtbl_pieces_type as id, piece_type_name, length, width, height, cft_per_unit');
        $this->db->from('tbl_grn_pieces_type');
        $this->db->where('status', 1);
        $this->db->order_by('piece_type_name', 'ASC');
        
        $query = $this->db->get();
        
        $piece_types = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $piece_types[] = array(
                    'id' => $row->id,
                    'piece_type_name' => $row->piece_type_name,
                    'dimensions' => $row->length . '" × ' . $row->width . '" × ' . $row->height . '"',
                    'cft_per_unit' => $row->cft_per_unit,
                    'length' => $row->length,
                    'width' => $row->width,
                    'height' => $row->height
                );
            }
        }
        
        return $piece_types;
    }
    
    // Get piece type details by ID
    public function GetPieceTypeById($piece_type_id){
        $this->db->where('idtbl_pieces_type', $piece_type_id);
        $this->db->where('status', 1);
        $query = $this->db->get('tbl_grn_pieces_type');
        
        if($query->num_rows() > 0){
            return $query->row();
        }
        return false;
    }
}
?>