<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock_report_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get Opening Balance from monthly log stock (previous month's closing balance)
    public function get_opening_balance($month) {
        $this->db->where('month', $month);
        $this->db->order_by('process_date', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('tbl_monthly_log_stock');
        return $query->row();
    }

    // Get Invoice Logs with individual wood types (from invoice_items)
    public function get_invoice_logs_detailed($start_date, $end_date) {
        $this->db->select('i.invoice_date, 
                          ii.wood_type,
                          ii.cubic_feet as total_cft, 
                          ii.amount as total_amount,
                          i.customer_name');
        $this->db->from('invoices i');
        $this->db->join('invoice_items ii', 'ii.invoice_id = i.id', 'left');
        $this->db->where('i.invoice_date >=', $start_date);
        $this->db->where('i.invoice_date <=', $end_date);
        $this->db->where('i.delete_status', 0);
        $this->db->where('ii.wood_type IS NOT NULL');
        $this->db->where('ii.wood_type !=', '');
        $this->db->order_by('i.invoice_date', 'ASC');
        $this->db->order_by('ii.wood_type', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Get Internal Suppliers Stock with individual wood types (from tbl_grn_items)
    public function get_internal_suppliers_stock_detailed($start_date, $end_date) {
        $this->db->select('gm.grn_date, 
                          wt.wood_type_name as wood_type,
                          gi.total_cft, 
                          gi.amount as total_amount,
                          s.supplier_name,
                          gi.piece_size');
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_grn_items gi', 'gi.grn_master_id = gm.idtbl_grn_master', 'left');
        $this->db->join('tbl_wood_type wt', 'wt.idtbl_wood_type = gi.wood_type_id', 'left');
        $this->db->join('tbl_supplier s', 's.idtbl_supplier = gm.supplier_id');
        $this->db->where('gm.grn_date >=', $start_date);
        $this->db->where('gm.grn_date <=', $end_date);
        $this->db->where('s.supplier_type', 'internal');
        $this->db->where('gm.status', 1);
        $this->db->where('wt.wood_type_name IS NOT NULL');
        $this->db->order_by('gm.grn_date', 'ASC');
        $this->db->order_by('wt.wood_type_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Get External Suppliers Stock with individual wood types (from tbl_grn_items)
    public function get_external_suppliers_stock_detailed($start_date, $end_date) {
        $this->db->select('gm.grn_date, 
                          wt.wood_type_name as wood_type,
                          gi.total_cft, 
                          gi.amount as total_amount,
                          s.supplier_name,
                          gi.piece_size');
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_grn_items gi', 'gi.grn_master_id = gm.idtbl_grn_master', 'left');
        $this->db->join('tbl_wood_type wt', 'wt.idtbl_wood_type = gi.wood_type_id', 'left');
        $this->db->join('tbl_supplier s', 's.idtbl_supplier = gm.supplier_id');
        $this->db->where('gm.grn_date >=', $start_date);
        $this->db->where('gm.grn_date <=', $end_date);
        $this->db->where('s.supplier_type', 'external');
        $this->db->where('gm.status', 1);
        $this->db->where('wt.wood_type_name IS NOT NULL');
        $this->db->order_by('gm.grn_date', 'ASC');
        $this->db->order_by('wt.wood_type_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Get Pallet Dispatch Details with individual wood types (from tbl_pallet_items)
    public function get_pallet_dispatch_detailed($start_date, $end_date) {
        $this->db->select('pm.pallet_date, 
                          wt.wood_type_name as wood_type,
                          pi.total_cft, 
                          (pi.total_cft * 1200) as total_amount,
                          c.customer_name,
                          pi.piece_size');
        $this->db->from('tbl_pallet_master pm');
        $this->db->join('tbl_pallet_items pi', 'pi.pallet_master_id = pm.idtbl_pallet_master', 'left');
        $this->db->join('tbl_wood_type wt', 'wt.idtbl_wood_type = pi.wood_type_id', 'left');
        $this->db->join('tbl_customer_master c', 'c.idtbl_customer_master = pm.customer_id', 'left');
        $this->db->where('pm.pallet_date >=', $start_date);
        $this->db->where('pm.pallet_date <=', $end_date);
        $this->db->where('wt.wood_type_name IS NOT NULL');
        $this->db->order_by('pm.pallet_date', 'ASC');
        $this->db->order_by('wt.wood_type_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Get Waste, Damage, Samples
    public function get_adjustments($start_date, $end_date) {
        // For now, returning sample data - you should replace this with actual queries
        return array(
            'waste' => 45.0,
            'damage' => 35.0,
            'samples' => 80.0
        );
    }

    // Calculate totals for summary
    public function calculate_totals($start_date, $end_date) {
        $totals = array();

        // Internal Suppliers Total
        $this->db->select('SUM(gi.total_cft) as total_cft, SUM(gi.amount) as total_amount');
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_grn_items gi', 'gi.grn_master_id = gm.idtbl_grn_master', 'left');
        $this->db->join('tbl_supplier s', 's.idtbl_supplier = gm.supplier_id');
        $this->db->where('gm.grn_date >=', $start_date);
        $this->db->where('gm.grn_date <=', $end_date);
        $this->db->where('s.supplier_type', 'internal');
        $this->db->where('gm.status', 1);
        $internal = $this->db->get()->row();
        $totals['internal'] = $internal;

        // External Suppliers Total
        $this->db->select('SUM(gi.total_cft) as total_cft, SUM(gi.amount) as total_amount');
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_grn_items gi', 'gi.grn_master_id = gm.idtbl_grn_master', 'left');
        $this->db->join('tbl_supplier s', 's.idtbl_supplier = gm.supplier_id');
        $this->db->where('gm.grn_date >=', $start_date);
        $this->db->where('gm.grn_date <=', $end_date);
        $this->db->where('s.supplier_type', 'external');
        $this->db->where('gm.status', 1);
        $external = $this->db->get()->row();
        $totals['external'] = $external;

        // Pallet Dispatch Total
        $this->db->select('SUM(pi.total_cft) as total_cft, SUM(pi.total_cft * 1200) as total_amount');
        $this->db->from('tbl_pallet_master pm');
        $this->db->join('tbl_pallet_items pi', 'pi.pallet_master_id = pm.idtbl_pallet_master', 'left');
        $this->db->where('pm.pallet_date >=', $start_date);
        $this->db->where('pm.pallet_date <=', $end_date);
        $dispatch = $this->db->get()->row();
        $totals['dispatch'] = $dispatch;

        return $totals;
    }
}