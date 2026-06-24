<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_check_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
/**
     * Get Issue Check Report - Strips (GRN Payments)
     */
    public function get_issue_check_strips_report($start_date = null, $end_date = null, $payment_method = null) {
        $this->db->select("
            gp.idtbl_grn_payment,
            CONCAT('IS-', LPAD(gp.idtbl_grn_payment, 4, '0')) as issue_no,
            gp.payment_date as issue_date,
            gm.grn_number as ref_no,
            gp.payment_method,
            gp.payment_amount,
            gp.paid_by as checked_by,
            s.supplier_name,
            'Strips' as material_type,
            gp.remarks,
            gm.total_amount as invoice_total,
            gp.bank_name,
            gp.cheque_no,
            gp.reference_no,
            gp.insertdatetime as created_at
        ");
        $this->db->from('tbl_grn_payment gp');
        $this->db->join('tbl_grn_master gm', 'gm.idtbl_grn_master = gp.grn_master_id');
        $this->db->join('tbl_supplier s', 's.supplier_id = gm.supplier_id');
        $this->db->where('gp.status', 1);
        
        if ($start_date) {
            $this->db->where('gp.payment_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('gp.payment_date <=', $end_date);
        }
        if ($payment_method && $payment_method !== 'all') {
            $this->db->where('gp.payment_method', $payment_method);
        }
        
        $this->db->order_by('gp.payment_date', 'DESC');
        $this->db->order_by('gp.idtbl_grn_payment', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Get Issue Check Report - Logs (Wood Invoice Payments)
     */
    public function get_issue_check_logs_report($start_date = null, $end_date = null, $payment_method = null) {
        $this->db->select("
            wip.id,
            CONCAT('IS-', LPAD(wip.id + 1000, 4, '0')) as issue_no,
            wip.payment_date as issue_date,
            i.invoice_no as ref_no,
            wip.payment_method,
            wip.payment_amount,
            wip.paid_by as checked_by,
            i.customer_name as supplier_name,
            'Logs' as material_type,
            wip.remarks,
            i.total_amount as invoice_total,
            wip.bank_name,
            wip.cheque_no,
            wip.reference_no,
            wip.created_at
        ");
        $this->db->from('wood_invoices_payments wip');
        $this->db->join('invoices i', 'i.id = wip.invoice_id');
        $this->db->where('wip.status', 1);
        
        if ($start_date) {
            $this->db->where('wip.payment_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('wip.payment_date <=', $end_date);
        }
        if ($payment_method && $payment_method !== 'all') {
            $this->db->where('wip.payment_method', $payment_method);
        }
        
        $this->db->order_by('wip.payment_date', 'DESC');
        $this->db->order_by('wip.id', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Get Receive Check Report (Dispatch Invoice Payments)
     */
    public function get_receive_check_report($start_date = null, $end_date = null, $payment_method = null, $customer_id = null) {
        $this->db->select("
            dp.inpayment_id,
            CONCAT('RC-', LPAD(dp.inpayment_id, 4, '0')) as receive_no,
            dp.payment_date as receive_date,
            im.invoice_no as ref_no,
            dp.payment_method,
            dp.payment_amount,
            dp.paid_by as checked_by,
            cm.customer_name,
            dp.remarks,
            im.total_amount as invoice_total,
            dp.bank_name,
            dp.cheque_no,
            dp.reference_no,
            dp.created_at
        ");
        $this->db->from('tbl_disinvoice_payment dp');
        $this->db->join('tbl_invoice_master im', 'im.idtbl_invoice_master = dp.disinvoice_id');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = im.customer_id');
        $this->db->where('dp.status', 1);
        
        if ($start_date) {
            $this->db->where('dp.payment_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('dp.payment_date <=', $end_date);
        }
        if ($payment_method && $payment_method !== 'all') {
            $this->db->where('dp.payment_method', $payment_method);
        }
        if ($customer_id) {
            $this->db->where('im.customer_id', $customer_id);
        }
        
        $this->db->order_by('dp.payment_date', 'DESC');
        $this->db->order_by('dp.inpayment_id', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Get combined issue report (both strips and logs)
     */
    public function get_combined_issue_report($start_date = null, $end_date = null) {
        $strips = $this->get_issue_check_strips_report($start_date, $end_date);
        $logs = $this->get_issue_check_logs_report($start_date, $end_date);
        
        $combined = array_merge($strips, $logs);
        
        // Sort by date
        usort($combined, function($a, $b) {
            return strtotime($b->issue_date) - strtotime($a->issue_date);
        });
        
        return $combined;
    }

    /**
     * Get total amounts for summary
     */
    public function get_summary_totals($start_date = null, $end_date = null) {
        // Strips total
        $this->db->select('SUM(gp.payment_amount) as strips_total');
        $this->db->from('tbl_grn_payment gp');
        $this->db->where('gp.status', 1);
        if ($start_date) $this->db->where('gp.payment_date >=', $start_date);
        if ($end_date) $this->db->where('gp.payment_date <=', $end_date);
        $strips_result = $this->db->get()->row();
        $strips_total = $strips_result->strips_total ?: 0;

        // Logs total
        $this->db->select('SUM(wip.payment_amount) as logs_total');
        $this->db->from('wood_invoices_payments wip');
        $this->db->where('wip.status', 1);
        if ($start_date) $this->db->where('wip.payment_date >=', $start_date);
        if ($end_date) $this->db->where('wip.payment_date <=', $end_date);
        $logs_result = $this->db->get()->row();
        $logs_total = $logs_result->logs_total ?: 0;

        // Receive total
        $this->db->select('SUM(dp.payment_amount) as receive_total');
        $this->db->from('tbl_disinvoice_payment dp');
        $this->db->where('dp.status', 1);
        if ($start_date) $this->db->where('dp.payment_date >=', $start_date);
        if ($end_date) $this->db->where('dp.payment_date <=', $end_date);
        $receive_result = $this->db->get()->row();
        $receive_total = $receive_result->receive_total ?: 0;

        return [
            'strips_total' => floatval($strips_total),
            'logs_total' => floatval($logs_total),
            'receive_total' => floatval($receive_total),
            'issue_total' => floatval($strips_total) + floatval($logs_total),
            'net_flow' => floatval($receive_total) - (floatval($strips_total) + floatval($logs_total))
        ];
    }

    /**
     * Get customers for dropdown
     */
    public function get_customers() {
        $this->db->select('idtbl_customer_master as id, customer_code, customer_name');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get payment methods for dropdown
     */
    public function get_payment_methods() {
        $this->db->select('payment_method');
        $this->db->from('tbl_grn_payment');
        $this->db->where('status', 1);
        $this->db->group_by('payment_method');
        $this->db->order_by('payment_method', 'ASC');
        $methods1 = $this->db->get()->result_array();
        
        $this->db->select('payment_method');
        $this->db->from('wood_invoices_payments');
        $this->db->where('status', 1);
        $this->db->group_by('payment_method');
        $this->db->order_by('payment_method', 'ASC');
        $methods2 = $this->db->get()->result_array();
        
        $this->db->select('payment_method');
        $this->db->from('tbl_disinvoice_payment');
        $this->db->where('status', 1);
        $this->db->group_by('payment_method');
        $this->db->order_by('payment_method', 'ASC');
        $methods3 = $this->db->get()->result_array();
        
        $all_methods = array_merge($methods1, $methods2, $methods3);
        
        $unique_methods = [];
        foreach ($all_methods as $method) {
            $unique_methods[$method['payment_method']] = $method['payment_method'];
        }
        
        return array_values($unique_methods);
    }
    



 
}