<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get Month End Report Data
    public function get_month_end_report($month, $year) {
        $this->db->select("
            DATE_FORMAT(gm.grn_date, '%Y-%m') as month_year,
            gm.grn_number,
            gm.grn_date,
            gm.total_cft as grn_total_cft,
            gm.total_amount as grn_total_amount,
            COUNT(DISTINCT pm.idtbl_pallet_master) as total_pallets,
            COALESCE(SUM(pm.total_cft), 0) as total_pallet_cft,
            COUNT(pi.idtbl_pallet_items) as total_pallet_items
        ");
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_grn_items gi', 'gi.grn_master_id = gm.idtbl_grn_master', 'left');
        $this->db->join('tbl_pallet_items pi', 'pi.grn_item_id = gi.idtbl_grn_items', 'left');
        $this->db->join('tbl_pallet_master pm', 'pm.idtbl_pallet_master = pi.pallet_master_id', 'left');
        
        $this->db->where('YEAR(gm.grn_date)', $year);
        $this->db->where('MONTH(gm.grn_date)', $month);
        $this->db->where('gm.status', 1);
        
        $this->db->group_by('gm.idtbl_grn_master');
        $this->db->order_by('gm.grn_date', 'DESC');
        
        $query = $this->db->get();
        return $query->result();
    }

    // Get Detailed GRN Items Report
    public function get_grn_items_report($month, $year) {
        $this->db->select("
            gm.grn_number,
            gm.grn_date,
            gi.wood_type_id,
            gi.piece_size,
            gi.width,
            gi.height,
            gi.length,
            gi.quantity,
            gi.cft_per_unit,
            gi.total_cft
        ");
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_grn_items gi', 'gi.grn_master_id = gm.idtbl_grn_master');
        
        $this->db->where('YEAR(gm.grn_date)', $year);
        $this->db->where('MONTH(gm.grn_date)', $month);
        $this->db->where('gm.status', 1);
        
        $this->db->order_by('gm.grn_date', 'DESC');
        
        $query = $this->db->get();
        return $query->result();
    }

    // Get Pallet Summary Report
    public function get_pallet_summary_report($month, $year) {
        $this->db->select("
            pm.pallet_id,
            pt.pallet_name,
            pm.total_cft,
            pm.insertdatetime,
            COUNT(pi.idtbl_pallet_items) as item_count,
            SUM(pi.quantity) as total_pieces
        ");
        $this->db->from('tbl_pallet_master pm');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pm.pallet_type_id', 'left');
        $this->db->join('tbl_pallet_items pi', 'pi.pallet_master_id = pm.idtbl_pallet_master', 'left');
        
        $this->db->where('YEAR(pm.insertdatetime)', $year);
        $this->db->where('MONTH(pm.insertdatetime)', $month);
        
        $this->db->group_by('pm.idtbl_pallet_master');
        $this->db->order_by('pm.insertdatetime', 'DESC');
        
        $query = $this->db->get();
        return $query->result();
    }

    // Get Monthly Summary
    public function get_monthly_summary($month, $year) {
        $this->db->select("
            COUNT(DISTINCT gm.idtbl_grn_master) as total_grns,
            SUM(gm.total_cft) as total_grn_cft,
            SUM(gm.total_amount) as total_grn_amount,
            COUNT(DISTINCT pm.idtbl_pallet_master) as total_pallets,
            COALESCE(SUM(pm.total_cft), 0) as total_pallet_cft
        ");
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_grn_items gi', 'gi.grn_master_id = gm.idtbl_grn_master', 'left');
        $this->db->join('tbl_pallet_items pi', 'pi.grn_item_id = gi.idtbl_grn_items', 'left');
        $this->db->join('tbl_pallet_master pm', 'pm.idtbl_pallet_master = pi.pallet_master_id', 'left');
        
        $this->db->where('YEAR(gm.grn_date)', $year);
        $this->db->where('MONTH(gm.grn_date)', $month);
        $this->db->where('gm.status', 1);
        
        $query = $this->db->get();
        return $query->row();
    }
}
?>