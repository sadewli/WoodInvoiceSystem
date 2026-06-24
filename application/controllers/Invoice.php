<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Output $output
 * @property Invoice_model $Invoice_model
 * @property Pdf $pdf
 * @property Commeninfo $Commeninfo
 */

class Invoice extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Invoice_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('pdf');
        date_default_timezone_set('Asia/Colombo');
    }

    public function list()
    {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get menu access permissions for Invoice List (Menu ID = 6)
        $menuprivilegearray = $data['menuaccess'];
        
        // Initialize with default values
        $data['addcheck'] = 0;
        $data['editcheck'] = 0;
        $data['statuscheck'] = 0;
        $data['deletecheck'] = 0;
        
        // Check privileges for Invoice List (Menu ID = 6)
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 6){
                $data['addcheck'] = $menu->add;
                $data['editcheck'] = $menu->edit;
                $data['statuscheck'] = $menu->statuschange;
                $data['deletecheck'] = $menu->remove;
                break;
            }
        }

        $this->load->view('invoice_list', $data);
    }

    /** -------------------------
     * Load invoice form
     * ------------------------- */
    public function index() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get menu access permissions for Log Measure (Menu ID = 5)
        $menuprivilegearray = $data['menuaccess'];
        
        // Initialize with default values
        $data['addcheck'] = 0;
        $data['editcheck'] = 0;
        $data['statuscheck'] = 0;
        $data['deletecheck'] = 0;
        
        // Check privileges for Log Measure (Menu ID = 5)
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 5){
                $data['addcheck'] = $menu->add;
                $data['editcheck'] = $menu->edit;
                $data['statuscheck'] = $menu->statuschange;
                $data['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('invoice_form', $data);
    }

    /**
     * Get invoice payment details (AJAX)
     */
    public function get_payment_details() {
        $invoice_id = $this->input->get('invoice_id', TRUE);
        
        if (empty($invoice_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Invoice ID is required'
            ));
            return;
        }
        
        $payment_summary = $this->Invoice_model->get_invoice_payment_summary($invoice_id);
        $payment_history = $this->Invoice_model->get_payment_history($invoice_id);
        
        $response = array(
            'success' => true,
            'payment_summary' => $payment_summary,
            'payment_history' => $payment_history->result_array()
        );
        
        echo json_encode($response);
    }
    
    /**
     * Save payment (AJAX)
     */
    public function save_payment() {
        $data = array(
            'invoice_id' => $this->input->post('invoice_id', TRUE),
            'payment_amount' => $this->input->post('payment_amount', TRUE),
            'payment_method' => $this->input->post('payment_method', TRUE),
            'payment_date' => $this->input->post('payment_date', TRUE),
            'paid_by' => $this->input->post('paid_by', TRUE),
            'remarks' => $this->input->post('remarks', TRUE)
        );
        
        // Add payment method specific fields
        switch ($data['payment_method']) {
            case 'Bank Transfer':
                $data['bank_name'] = $this->input->post('bank_name', TRUE);
                $data['account_no'] = $this->input->post('account_no', TRUE);
                $data['reference_no'] = $this->input->post('reference_no', TRUE);
                break;
                
            case 'Cheque':
                $data['cheque_no'] = $this->input->post('cheque_no', TRUE);
                $data['bank_name'] = $this->input->post('cheque_bank_name', TRUE);
                $data['cheque_date'] = $this->input->post('cheque_date', TRUE);
                break;
                
            case 'Credit Card':
            case 'Debit Card':
                $data['card_holder'] = $this->input->post('card_holder_name', TRUE);
                $data['reference_no'] = $this->input->post('card_reference_no', TRUE);
                break;
                
            case 'Digital Wallet':
                $data['wallet_name'] = $this->input->post('wallet_name', TRUE);
                $data['reference_no'] = $this->input->post('wallet_reference_no', TRUE);
                break;
        }
        
        $result = $this->Invoice_model->save_payment($data);
        echo json_encode($result);
    }
    
    /**
     * Edit payment - Get payment details (AJAX)
     */
    public function edit_payment() {
        $payment_id = $this->input->post('payment_id', TRUE);
        
        if (empty($payment_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Payment ID is required'
            ));
            return;
        }
        
        $payment = $this->Invoice_model->get_payment_by_id($payment_id);
        
        if (!$payment) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Payment record not found'
            ));
            return;
        }
        
        $response = array(
            'success' => true,
            'payment' => $payment
        );
        
        echo json_encode($response);
    }
    
    /**
     * Update payment (AJAX)
     */
    public function update_payment() {
        $payment_id = $this->input->post('payment_id', TRUE);
        
        if (empty($payment_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Payment ID is required'
            ));
            return;
        }
        
        $data = array(
            'payment_amount' => $this->input->post('payment_amount', TRUE),
            'payment_method' => $this->input->post('payment_method', TRUE),
            'payment_date' => $this->input->post('payment_date', TRUE),
            'paid_by' => $this->input->post('paid_by', TRUE),
            'remarks' => $this->input->post('remarks', TRUE)
        );
        
        // Add payment method specific fields
        switch ($data['payment_method']) {
            case 'Bank Transfer':
                $data['bank_name'] = $this->input->post('bank_name', TRUE);
                $data['account_no'] = $this->input->post('account_no', TRUE);
                $data['reference_no'] = $this->input->post('reference_no', TRUE);
                break;
                
            case 'Cheque':
                $data['cheque_no'] = $this->input->post('cheque_no', TRUE);
                $data['bank_name'] = $this->input->post('cheque_bank_name', TRUE);
                $data['cheque_date'] = $this->input->post('cheque_date', TRUE);
                break;
                
            case 'Credit Card':
            case 'Debit Card':
                $data['card_holder'] = $this->input->post('card_holder_name', TRUE);
                $data['reference_no'] = $this->input->post('card_reference_no', TRUE);
                break;
                
            case 'Digital Wallet':
                $data['wallet_name'] = $this->input->post('wallet_name', TRUE);
                $data['reference_no'] = $this->input->post('wallet_reference_no', TRUE);
                break;
        }
        
        $result = $this->Invoice_model->update_payment($payment_id, $data);
        echo json_encode($result);
    }
    
    /**
     * Delete payment (AJAX)
     */
    public function delete_payment() {
        $payment_id = $this->input->post('payment_id', TRUE);
        
        if (empty($payment_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Payment ID is required'
            ));
            return;
        }
        
        $result = $this->Invoice_model->delete_payment($payment_id);
        
        if ($result) {
            echo json_encode(array(
                'success' => true,
                'message' => 'Payment deleted successfully'
            ));
        } else {
            echo json_encode(array(
                'success' => false,
                'message' => 'Failed to delete payment'
            ));
        }
    }
    
    /**
     * Get paginated payment history (AJAX)
     */
    public function get_paginated_payment_history() {
        $invoice_id = $this->input->get('invoice_id', TRUE);
        $page = $this->input->get('page', TRUE) ?: 1;
        $per_page = $this->input->get('per_page', TRUE) ?: 5;
        
        if (empty($invoice_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Invoice ID is required'
            ));
            return;
        }
        
        $offset = ($page - 1) * $per_page;
        $payment_history = $this->Invoice_model->get_payment_history($invoice_id, $per_page, $offset);
        $total_records = $this->Invoice_model->count_payment_history($invoice_id);
        $total_pages = ceil($total_records / $per_page);
        
        $response = array(
            'success' => true,
            'data' => $payment_history->result_array(),
            'pagination' => array(
                'current_page' => intval($page),
                'per_page' => intval($per_page),
                'total_records' => intval($total_records),
                'total_pages' => intval($total_pages)
            )
        );
        
        echo json_encode($response);
    }

    /**
     * Get invoice details for payment (NEW METHOD)
     */
    public function get_invoice_for_payment() {
        $invoice_id = $this->input->get('invoice_id', TRUE);
        
        if (empty($invoice_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Invoice ID is required'
            ));
            return;
        }
        
        $invoice = $this->Invoice_model->get_invoice_details($invoice_id);
        
        if (!$invoice) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Invoice not found'
            ));
            return;
        }
        
        // Get payment summary
        $payment_summary = $this->Invoice_model->get_invoice_payment_summary($invoice_id);
        
        $response = array(
            'success' => true,
            'invoice' => $invoice,
            'payment_summary' => $payment_summary
        );
        
        echo json_encode($response);
    }

    /** -------------------------
     * AJAX: calculate single log item
     * New Formula: (C × C × L) / 16
     * ------------------------- */
    public function calc() {
        // C (inches) and L (feet)
        $C_inch = (float) $this->input->post('circumference', true);
        $L_feet = (float) $this->input->post('length_ft', true);
        $rate   = (float) $this->input->post('rate', true);

        // ✅ Convert circumference from inches → feet
        $C_feet = $C_inch / 12.0;

        // ✅ Formula: (C × C × L) ÷ 16  (all in feet)
        $volume = ($C_feet * $C_feet * $L_feet) / 16.0;
        $amount = $volume * $rate;

        $out = [
            'circumference' => round($C_inch, 2), // keep input unit (inches)
            'cubic_feet'    => round($volume, 2),
            'amount'        => round($amount, 2)
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    /** -------------------------
     * Save invoice header + items
     * ------------------------- */
    public function save() {
        $invoice_date = trim($this->input->post('invoice_date', true));

        // 🟢 If user picked only a date (yyyy-mm-dd), add time part
        if ($invoice_date && strlen($invoice_date) == 10) {
            $invoice_date .= ' 00:00:00';
        }

        // 🟢 If user left it blank → use current date-time
        if (empty($invoice_date)) {
            $invoice_date = date('Y-m-d H:i:s');
        }

        // 🧾 Handle invoice number (allow manual + prevent duplicates)
        $invoice_no = trim($this->input->post('invoice_no', true));

        if ($invoice_no === '') {
            // Auto-generate if empty
            $last_no = $this->Invoice_model->get_last_invoice_no();
            $invoice_no = $this->generate_invoice_no($last_no);
        } else {
            // Check if manual number already exists
            if ($this->Invoice_model->is_invoice_no_exists($invoice_no)) {
                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => 'error',
                        'msg' => 'Invoice number already exists. Please use a different number.'
                    ]));
            }
        }

        // 🧱 Prepare header
        $header = [
            'invoice_no'     => $invoice_no,
            'invoice_date'   => $invoice_date,
            'customer_name'  => trim($this->input->post('customer_name', true)),
            'contact_number' => trim($this->input->post('contact_number', true)),
            'address'        => trim($this->input->post('address', true))
        ];

        // 🪵 Get item data
        $items_json = $this->input->post('items', false);
        $items = json_decode($items_json, true) ?: [];

        if (!$header['customer_name'] || empty($items)) {
            return $this->output->set_status_header(400)
                ->set_output(json_encode(['status' => 'error', 'msg' => 'Missing data']));
        }

        // 🔹 Normalize item values
        $normalized = [];
        foreach ($items as $it) {
            $L = (float)$it['length_ft'];
            if ($L > 50) { $L = $L / 12.0; } // convert inches to feet if needed
            $normalized[] = [
                'log_id'        => isset($it['log_id']) ? (int)$it['log_id'] : null,
                'wood_type'     => isset($it['wood_type']) ? trim($it['wood_type']) : '',
                'circumference' => (float)($it['circumference'] ?? 0),
                'length_ft'     => $L,
                'rate'          => (float)($it['rate'] ?? 0),
            ];
        }

        // 💾 Save invoice
        $invoice_id = $this->Invoice_model->create_invoice($header, $normalized);

        if (!$invoice_id) {
            return $this->output->set_status_header(500)
                ->set_output(json_encode(['status' => 'error', 'msg' => 'Database error']));
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'success',
                'invoice_id' => $invoice_id,
                'invoice_no' => $invoice_no
            ]));
    }

    /** -------------------------
     * View invoice (HTML)
     * ------------------------- */
    public function view($id) {
        $data = $this->Invoice_model->get_invoice((int)$id);
        if (!$data) show_404();
        $this->load->view('invoice_pdf', $data);
    }

    /** -------------------------
     * Generate and stream PDF
     * ------------------------- */
    public function pdf($id) {
        $data = $this->Invoice_model->get_invoice((int)$id);
        if (!$data) show_404();

        $html = $this->load->view('invoice_pdf', $data, true);
        $filename = 'Invoice_' . $id . '_' . date('Ymd_His') . '.pdf';
        $this->pdf->createPDF($html, $filename, TRUE, 'A4', 'portrait');
    }

    /** -------------------------
     * Delete invoice
     * ------------------------- */
    public function delete($id) {
        $ok = $this->Invoice_model->delete_invoice((int)$id);
        if ($ok) redirect('invoice/list');
        show_error('Delete failed', 500);
    }

    public function edit($id) {
        // 🟢 Get invoice data (header + items)
        $invoiceData = $this->Invoice_model->get_invoice((int)$id);
        if (!$invoiceData) show_404();

        // 🟢 Get menu access permissions for Log Measure (Menu ID = 5)
        $menuaccess = $this->Commeninfo->Getmenuprivilege();
        $addcheck = 0;
        $editcheck = 0;
        $statuscheck = 0;
        $deletecheck = 0;
        
        foreach($menuaccess as $menu){
            if($menu->menuid == 5){
                $addcheck = $menu->add;
                $editcheck = $menu->edit;
                $statuscheck = $menu->statuschange;
                $deletecheck = $menu->remove;
                break;
            }
        }

        // 🟢 Merge with menu access
        $data = array_merge($invoiceData, [
            'menuaccess' => $menuaccess,
            'addcheck' => $addcheck,
            'editcheck' => $editcheck,
            'statuscheck' => $statuscheck,
            'deletecheck' => $deletecheck
        ]);

        // 🟢 Load the same form view used for creating invoices
        $this->load->view('invoice_form', $data);
    }

    public function update($id) {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $invoice_date = trim($this->input->post('invoice_date', true));

        // ✅ Handle date formatting
        if ($invoice_date && strlen($invoice_date) == 10) {
            $invoice_date .= ' 00:00:00';
        }
        if (empty($invoice_date)) {
            $invoice_date = date('Y-m-d H:i:s');
        }

        // 🧾 Handle invoice number (manual + duplicate check)
        $invoice_no = trim($this->input->post('invoice_no', true));

        if ($invoice_no === '') {
            // Auto-generate if empty
            $last_no = $this->Invoice_model->get_last_invoice_no();
            $invoice_no = $this->generate_invoice_no($last_no);
        } else {
            // Check duplicates but ignore current invoice
            if ($this->Invoice_model->is_invoice_no_exists($invoice_no, $id)) {
                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => 'error',
                        'msg' => 'Invoice number already used by another invoice.'
                    ]));
            }
        }

        // ✅ Prepare header
        $header = [
            'invoice_no'     => $invoice_no,
            'customer_name'  => trim($this->input->post('customer_name', true)),
            'contact_number' => trim($this->input->post('contact_number', true)),
            'address'        => trim($this->input->post('address', true)),
            'invoice_date'   => $invoice_date
        ];

        // ✅ Decode and normalize items
        $items_json = $this->input->post('items', false);
        $items = json_decode($items_json, true) ?: [];

        if (!$header['customer_name'] || empty($items)) {
            return $this->output->set_status_header(400)
                ->set_output(json_encode(['status' => 'error', 'msg' => 'Missing data']));
        }

        $normalized = [];
        foreach ($items as $it) {
            $L = (float)($it['length_ft'] ?? 0);
            if ($L > 50) { $L = $L / 12.0; } // convert if inches
            $normalized[] = [
                'log_id'        => isset($it['log_id']) ? (int)$it['log_id'] : null,
                'wood_type'     => isset($it['wood_type']) ? trim($it['wood_type']) : '',
                'circumference' => (float)($it['circumference'] ?? 0),
                'length_ft'     => $L,
                'rate'          => (float)($it['rate'] ?? 0),
            ];
        }

        // ✅ Update invoice
        $ok = $this->Invoice_model->update_invoice((int)$id, $header, $normalized);

        // ✅ Response
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => $ok ? 'success' : 'error',
                'invoice_no' => $invoice_no
            ]));
    }

    public function next_number() {
        $this->load->model('Invoice_model');
        $last_no = $this->Invoice_model->get_last_invoice_no();
        $next_no = $this->generate_invoice_no($last_no);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['next_no' => $next_no]));
    }

    private function generate_invoice_no($last_no) {
        // If no previous invoice or non-numeric value, start from 1
        if (empty($last_no) || !is_numeric($last_no)) {
            return 1;
        }

        // Otherwise increment last number
        return (int)$last_no + 1;
    }

    public function check_duplicate_no() {
        $invoice_no = trim($this->input->post('invoice_no', true));
        $exclude_id = $this->input->post('exclude_id', true);
        $exists = $this->Invoice_model->is_invoice_no_exists($invoice_no, $exclude_id);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['exists' => $exists]));
    }
}
?>