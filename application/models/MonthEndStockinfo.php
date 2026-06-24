<?php
class MonthEndStockinfo extends CI_Model {
    
    public function SaveMonthEndReport(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $current_datetime = date('Y-m-d H:i:s');
        
        // Get form data
        $report_month = $this->input->post('report_month');
        $report_year = $this->input->post('report_year');
        $waste_percentage = floatval($this->input->post('waste_percentage'));
        
        // Get opening balance from previous month
        $opening_in_stock = $this->getOpeningBalance($report_month, $report_year);
        
        // Get IN stock details for the month
        $in_stock_data = $this->getInStockSummary($report_month, $report_year);
        $total_in_cft = $in_stock_data['total_cft'];
        $final_in_stock_cft = $opening_in_stock + $total_in_cft;
        
        // Get OUT stock details for the month
        $out_stock_data = $this->getOutStockSummary($report_month, $report_year);
        $total_out_cft = $out_stock_data['total_cft'];
        
        // Calculate waste
        $waste_cft = ($total_out_cft * $waste_percentage) / 100;
        $out_with_waste_cft = $total_out_cft + $waste_cft;
        
        // Calculate net balance
        $net_balance_cft = $final_in_stock_cft - $out_with_waste_cft;
        
        // Check if report already exists for this month/year
        $this->db->where('report_month', $report_month);
        $this->db->where('report_year', $report_year);
        $existing_report = $this->db->get('tbl_month_end_stock_summary');
        
        $data = array(
            'report_month' => $report_month,
            'report_year' => $report_year,
            'opening_in_stock_cft' => $opening_in_stock,
            'total_in_cft' => $total_in_cft,
            'final_in_stock_cft' => $final_in_stock_cft,
            'total_out_cft' => $total_out_cft,
            'waste_percentage' => $waste_percentage,
            'waste_cft' => $waste_cft,
            'out_with_waste_cft' => $out_with_waste_cft,
            'net_balance_cft' => $net_balance_cft,
            'created_at' => $current_datetime
        );
        
        if($existing_report->num_rows() > 0){
            // Update existing report
            $this->db->where('report_month', $report_month);
            $this->db->where('report_year', $report_year);
            $this->db->update('tbl_month_end_stock_summary', $data);
        } else {
            // Insert new report
            $this->db->insert('tbl_month_end_stock_summary', $data);
        }
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Failed to save month end report',
                'type' => 'error'
            );
        } else {
            $this->db->trans_commit();
            return array(
                'status' => 'success',
                'title' => 'Success',
                'message' => 'Month End Stock Report saved successfully',
                'type' => 'success'
            );
        }
    }
    
    private function getOpeningBalance($month, $year){
        // Get previous month's closing balance
        $month_num = date('m', strtotime($month));
        $prev_month_num = $month_num - 1;
        $prev_year = $year;
        
        if($prev_month_num == 0){
            $prev_month_num = 12;
            $prev_year = $year - 1;
        }
        
        $prev_month_name = date('F', mktime(0, 0, 0, $prev_month_num, 10));
        
        $this->db->select('net_balance_cft');
        $this->db->where('report_month', $prev_month_name);
        $this->db->where('report_year', $prev_year);
        $result = $this->db->get('tbl_month_end_stock_summary');
        
        if($result->num_rows() > 0){
            return floatval($result->row()->net_balance_cft);
        } else {
            // Default opening balance if no previous report
            return 1250.500; // Default from your example
        }
    }
    
    private function getInStockSummary($month, $year){
        // Get IN stock from GRN for the month
        $month_num = date('m', strtotime($month));
        $start_date = $year . '-' . $month_num . '-01';
        $end_date = $year . '-' . $month_num . '-' . date('t', strtotime($start_date));
        
        $this->db->select('
            SUM(g.total_cft) as total_cft,
            COUNT(*) as count_items
        ');
        $this->db->from('tbl_grn_master g');
        $this->db->where("DATE(g.grn_date) BETWEEN '$start_date' AND '$end_date'", NULL, FALSE);
        $this->db->where('g.status', 2); // Invoiced GRNs
        $this->db->where('g.delete_status', 0); // Not deleted
        
        $result = $this->db->get();
        
        return array(
            'total_cft' => $result->num_rows() > 0 ? floatval($result->row()->total_cft) : 0,
            'count_items' => $result->num_rows() > 0 ? intval($result->row()->count_items) : 0
        );
    }
    
    private function getOutStockSummary($month, $year){
        // Get OUT stock from Production for the month
        $month_num = date('m', strtotime($month));
        $start_date = $year . '-' . $month_num . '-01';
        $end_date = $year . '-' . $month_num . '-' . date('t', strtotime($start_date));
        
        // Calculate total CFT from finished pallets production
        $this->db->select('
            SUM((pt.length * pt.width * pt.height) / 1728 * fp.pallet_qty) as total_cft,
            COUNT(*) as count_items
        ');
        $this->db->from('tbl_finished_pallet_inventory fp');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fp.pallet_type_id', 'left');
        $this->db->where("DATE(fp.production_date) BETWEEN '$start_date' AND '$end_date'", NULL, FALSE);
        $this->db->where('fp.status', 2); // Completed production
        $this->db->where('fp.delete_status', 0); // Not deleted
        
        $result = $this->db->get();
        
        return array(
            'total_cft' => $result->num_rows() > 0 ? floatval($result->row()->total_cft) : 0,
            'count_items' => $result->num_rows() > 0 ? intval($result->row()->count_items) : 0
        );
    }
    
    public function GetMonthEndReport($month, $year){
        $this->db->select('*');
        $this->db->from('tbl_month_end_stock_summary');
        if($month && $year){
            $this->db->where('report_month', $month);
            $this->db->where('report_year', $year);
        }
        $this->db->order_by('report_year', 'desc');
        $this->db->order_by("FIELD(report_month, 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December')", '', false);
        
        $result = $this->db->get();
        
        $reports = array();
        if($result->num_rows() > 0){
            foreach($result->result() as $row){
                $reports[] = array(
                    'id' => $row->id,
                    'report_month' => $row->report_month,
                    'report_year' => $row->report_year,
                    'opening_in_stock_cft' => number_format($row->opening_in_stock_cft, 3),
                    'total_in_cft' => number_format($row->total_in_cft, 3),
                    'final_in_stock_cft' => number_format($row->final_in_stock_cft, 3),
                    'total_out_cft' => number_format($row->total_out_cft, 3),
                    'waste_percentage' => number_format($row->waste_percentage, 2),
                    'waste_cft' => number_format($row->waste_cft, 3),
                    'out_with_waste_cft' => number_format($row->out_with_waste_cft, 3),
                    'net_balance_cft' => number_format($row->net_balance_cft, 3),
                    'created_at' => $row->created_at
                );
            }
            return array('status' => 'success', 'data' => $reports);
        } else {
            return array('status' => 'error', 'message' => 'No reports found');
        }
    }
    
    public function GetInStockDetails($month, $year){
        $month_num = date('m', strtotime($month));
        $start_date = $year . '-' . $month_num . '-01';
        $end_date = $year . '-' . $month_num . '-' . date('t', strtotime($start_date));
        
        $this->db->select('
            DATE(g.grn_date) as date,
            s.supplier_name as description,
            COUNT(gi.idtbl_grn_items) as qty,
            SUM(gi.total_cft) as cft
        ');
        $this->db->from('tbl_grn_master g');
        $this->db->join('tbl_supplier s', 's.supplier_id = g.supplier_id', 'left');
        $this->db->join('tbl_grn_items gi', 'gi.grn_master_id = g.idtbl_grn_master', 'left');
        $this->db->where("DATE(g.grn_date) BETWEEN '$start_date' AND '$end_date'", NULL, FALSE);
        $this->db->where('g.status', 2); // Invoiced GRNs
        $this->db->where('g.delete_status', 0); // Not deleted
        $this->db->group_by('DATE(g.grn_date), s.supplier_name');
        $this->db->order_by('g.grn_date', 'asc');
        
        $result = $this->db->get();
        
        $details = array();
        if($result->num_rows() > 0){
            foreach($result->result() as $row){
                $details[] = array(
                    'date' => date('d/m', strtotime($row->date)),
                    'description' => $row->description,
                    'qty' => $row->qty,
                    'cft' => number_format($row->cft, 3)
                );
            }
        }
        return array('status' => 'success', 'data' => $details);
    }
    
    public function GetOutStockDetails($month, $year){
        $month_num = date('m', strtotime($month));
        $start_date = $year . '-' . $month_num . '-01';
        $end_date = $year . '-' . $month_num . '-' . date('t', strtotime($start_date));
        
        $this->db->select('
            DATE(fp.production_date) as date,
            pt.pallet_name as pallet_type,
            fp.pallet_qty as qty,
            (pt.length * pt.width * pt.height) / 1728 * fp.pallet_qty as cft
        ');
        $this->db->from('tbl_finished_pallet_inventory fp');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fp.pallet_type_id', 'left');
        $this->db->where("DATE(fp.production_date) BETWEEN '$start_date' AND '$end_date'", NULL, FALSE);
        $this->db->where('fp.status', 2); // Completed production
        $this->db->where('fp.delete_status', 0); // Not deleted
        $this->db->order_by('fp.production_date', 'asc');
        
        $result = $this->db->get();
        
        $details = array();
        if($result->num_rows() > 0){
            foreach($result->result() as $row){
                $details[] = array(
                    'date' => date('d/m', strtotime($row->date)),
                    'pallet_type' => $row->pallet_type,
                    'qty' => $row->qty,
                    'cft' => number_format($row->cft, 3)
                );
            }
        }
        return array('status' => 'success', 'data' => $details);
    }
    
    public function DeleteMonthEndReport($id){
        $this->db->trans_begin();
        
        $this->db->where('id', $id);
        $this->db->delete('tbl_month_end_stock_summary');
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Failed to delete report',
                'type' => 'error'
            );
        } else {
            $this->db->trans_commit();
            return array(
                'status' => 'success',
                'title' => 'Success',
                'message' => 'Report deleted successfully',
                'type' => 'success'
            );
        }
    }
}
?>