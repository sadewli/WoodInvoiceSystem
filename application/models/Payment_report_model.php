<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_report_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
public function get_issue_payments($material_type = 'ALL', $from_date = null, $to_date = null, $payment_method = null) {
        $issue_payments = array();
        
        // 1. GRN Payments (Strips)
        if ($material_type == 'ALL' || $material_type == 'STRIPS') {
            $this->db->select("
                gp.*,
                gm.grn_number as ref_no,
                'GRN Payment' as payment_type,
                'STRIPS' as material_type,
                s.supplier_name,
                s.supplier_type,
                'ISSUE' as check_type,
                CONCAT('IS-', LPAD(gp.idtbl_grn_payment, 4, '0')) as check_no,
                gp.payment_date as issue_date
            ");
            $this->db->from('tbl_grn_payment gp');
            $this->db->join('tbl_grn_master gm', 'gm.idtbl_grn_master = gp.grn_master_id');
            $this->db->join('tbl_supplier s', 's.supplier_id = gm.supplier_id');
            $this->db->where('gp.status', 1);
            
            if ($from_date) {
                $this->db->where('gp.payment_date >=', $from_date);
            }
            if ($to_date) {
                $this->db->where('gp.payment_date <=', $to_date);
            }
            if ($payment_method) {
                $this->db->where('gp.payment_method', $payment_method);
            }
            
            $grn_payments = $this->db->get()->result_array();
            
            foreach ($grn_payments as $payment) {
                $payment['payment_mode'] = $payment['payment_method'];
                $payment['checked_by'] = $payment['paid_by'] ?: 'Admin';
                $issue_payments[] = $payment;
            }
        }
        
        // 2. Wood Invoice Payments (Logs)
        if ($material_type == 'ALL' || $material_type == 'LOGS') {
            $this->db->select("
                wp.*,
                i.invoice_no as ref_no,
                'Wood Invoice Payment' as payment_type,
                'LOGS' as material_type,
                i.customer_name as supplier_name,
                'outside' as supplier_type,
                'ISSUE' as check_type,
                CONCAT('IS-', LPAD(wp.id + 1000, 4, '0')) as check_no,
                wp.payment_date as issue_date
            ");
            $this->db->from('wood_invoices_payments wp');
            $this->db->join('invoices i', 'i.id = wp.invoice_id');
            $this->db->where('wp.status', 1);
            
            if ($from_date) {
                $this->db->where('wp.payment_date >=', $from_date);
            }
            if ($to_date) {
                $this->db->where('wp.payment_date <=', $to_date);
            }
            if ($payment_method) {
                $this->db->where('wp.payment_method', $payment_method);
            }
            
            $wood_payments = $this->db->get()->result_array();
            
            foreach ($wood_payments as $payment) {
                $payment['payment_mode'] = $payment['payment_method'];
                $payment['checked_by'] = $payment['paid_by'] ?: 'Admin';
                $issue_payments[] = $payment;
            }
        }
        
        // Sort by date
        usort($issue_payments, function($a, $b) {
            return strtotime($a['issue_date']) - strtotime($b['issue_date']);
        });
        
        return $issue_payments;
    }
    
    /**
     * Get Receive Payments (Customer → Us)
     */
    public function get_receive_payments($customer_id = null, $from_date = null, $to_date = null, $payment_method = null) {
        $receive_payments = array();
        
        // Dispatch Invoice Payments - FIXED TABLE NAME
        $this->db->select("
            dp.*,
            im.invoice_no as ref_no,
            'Dispatch Payment' as payment_type,
            'ALL' as material_type,
            cm.customer_name,
            'RECEIVE' as check_type,
            CONCAT('RC-', LPAD(dp.inpayment_id, 4, '0')) as check_no,
            dp.payment_date as receive_date,
            cm.customer_code
        ");
        $this->db->from('tbl_disinvoice_payment dp');  // FIXED: Changed from tbl_invoice_payment
        $this->db->join('tbl_invoice_master im', 'im.idtbl_invoice_master = dp.disinvoice_id');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = im.customer_id');
        $this->db->where('dp.status', 1);
        
        if ($customer_id) {
            $this->db->where('im.customer_id', $customer_id);
        }
        if ($from_date) {
            $this->db->where('dp.payment_date >=', $from_date);
        }
        if ($to_date) {
            $this->db->where('dp.payment_date <=', $to_date);
        }
        if ($payment_method) {
            $this->db->where('dp.payment_method', $payment_method);
        }
        
        $dispatch_payments = $this->db->get()->result_array();
        
        foreach ($dispatch_payments as $payment) {
            $payment['payment_mode'] = $payment['payment_method'];
            $payment['checked_by'] = $payment['paid_by'] ?: 'Admin';
            $receive_payments[] = $payment;
        }
        
        // Sort by date
        usort($receive_payments, function($a, $b) {
            return strtotime($a['receive_date']) - strtotime($b['receive_date']);
        });
        
        return $receive_payments;
    }
    
    /**
     * Get Payment Summary
     */
    public function get_payment_summary($check_type = 'BOTH', $material_type = 'ALL', $from_date = null, $to_date = null, $customer_id = null) {
        $summary = array(
            'issue_payments' => array(),
            'receive_payments' => array(),
            'total_issue' => 0,
            'total_receive' => 0,
            'net_flow' => 0
        );
        
        // Get Issue Payments
        if ($check_type == 'ISSUE' || $check_type == 'BOTH') {
            $issue_payments = $this->get_issue_payments($material_type, $from_date, $to_date);
            $summary['issue_payments'] = $issue_payments;
            
            // Calculate total issue amount
            foreach ($issue_payments as $payment) {
                $summary['total_issue'] += floatval($payment['payment_amount']);
            }
        }
        
        // Get Receive Payments
        if ($check_type == 'RECEIVE' || $check_type == 'BOTH') {
            $receive_payments = $this->get_receive_payments($customer_id, $from_date, $to_date);
            $summary['receive_payments'] = $receive_payments;
            
            // Calculate total receive amount
            foreach ($receive_payments as $payment) {
                $summary['total_receive'] += floatval($payment['payment_amount']);
            }
        }
        
        // Calculate net cash flow
        $summary['net_flow'] = $summary['total_receive'] - $summary['total_issue'];
        
        return $summary;
    }
    
    /**
     * Get All Customers for dropdown
     */
    public function get_all_customers() {
        $this->db->select('idtbl_customer_master as customer_id, customer_code, customer_name');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get()->result_array();
    }
    
    /**
     * Get Payment Methods
     */
    public function get_payment_methods() {
        return array(
            array('value' => '', 'label' => 'All Methods'),
            array('value' => 'Cash', 'label' => 'Cash'),
            array('value' => 'Bank Transfer', 'label' => 'Bank Transfer'),
            array('value' => 'Cheque', 'label' => 'Cheque'),
            array('value' => 'Credit Card', 'label' => 'Credit Card'),
            array('value' => 'Debit Card', 'label' => 'Debit Card'),
            array('value' => 'Digital Wallet', 'label' => 'Digital Wallet')
        );
    }
  
    

}