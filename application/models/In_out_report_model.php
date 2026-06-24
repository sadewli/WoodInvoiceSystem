<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class In_out_report_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Calculate total dispatched CFT for a specific month using dispatch records
     * NEW: Direct calculation from dispatch records only
     * Formula: Dispatched Production Qty = dispatch_item.quantity × pallet_master.total_cft
     */
    public function calculate_total_dispatched_cft($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        // Get dispatch items for the month with status 1,2,3,4,5
        $this->db->select([
            'di.quantity as dispatch_quantity',
            'di.pallet_type_id',
            'pt.pallet_name',
            'dm.dispatch_no',
            'dm.dispatch_date',
            'dm.status',
            'pm.total_cft as pallet_cft'
        ]);
        
        $this->db->from('tbl_dispatch_items di');
        $this->db->join('tbl_dispatch_master dm', 'di.dispatch_master_id = dm.idtbl_dispatch_master');
        $this->db->join('tbl_pallet_types pt', 'di.pallet_type_id = pt.idtbl_pallet_types', 'left');
        $this->db->join('tbl_pallet_master pm', 'di.pallet_type_id = pm.pallet_type_id', 'left');
        
        // IMPORTANT: Include status 1,2,3,4,5
        $this->db->where('dm.delete_status', 0);
        $this->db->where_in('dm.status', [1, 2, 3, 4, 5]); // All active statuses
        $this->db->where('di.delete_status', 0);
        $this->db->where("DATE(dm.dispatch_date) >=", $start_date);
        $this->db->where("DATE(dm.dispatch_date) <=", $end_date);
        
        $dispatch_items = $this->db->get()->result();
        
        $total_dispatched_cft = 0;
        $dispatched_details = [];
        
        foreach ($dispatch_items as $item) {
            // Calculate CFT per dispatch item
            $cft_per_pallet = 0;
            
            // Get CFT from pallet_master if available
            if ($item->pallet_cft && $item->pallet_cft > 0) {
                $cft_per_pallet = (float)$item->pallet_cft;
            } else {
                // Fallback: If no pallet_master record, get from pallet_types
                $this->db->select('length, width');
                $this->db->where('idtbl_pallet_types', $item->pallet_type_id);
                $pallet_type = $this->db->get('tbl_pallet_types')->row();
                
                if ($pallet_type && $pallet_type->length > 0 && $pallet_type->width > 0) {
                    // Convert inches to feet and calculate CFT
                    $length_ft = $pallet_type->length / 12;
                    $width_ft = $pallet_type->width / 12;
                    $height_ft = 0.5; // Standard pallet height (6 inches = 0.5 feet)
                    $cft_per_pallet = $length_ft * $width_ft * $height_ft;
                } else {
                    // Default CFT if no dimensions found
                    $cft_per_pallet = 0.5;
                }
            }
            
            // Calculate dispatched CFT for this item
            $dispatch_quantity = (int)$item->dispatch_quantity;
            $dispatched_cft = $dispatch_quantity * $cft_per_pallet;
            
            // Store details for debugging if needed
            $dispatched_details[] = [
                'dispatch_no' => $item->dispatch_no,
                'dispatch_date' => $item->dispatch_date,
                'pallet_name' => $item->pallet_name,
                'dispatch_quantity' => $dispatch_quantity,
                'cft_per_pallet' => $cft_per_pallet,
                'dispatched_cft' => $dispatched_cft
            ];
            
            $total_dispatched_cft += $dispatched_cft;
        }
        
        return round($total_dispatched_cft, 4);
    }

    /**
     * Get dispatch count for a month
     */
    public function get_dispatch_count($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        // Get count of dispatch records with status 1,2,3,4,5
        $this->db->select('COUNT(DISTINCT dm.idtbl_dispatch_master) as count');
        $this->db->from('tbl_dispatch_master dm');
        $this->db->join('tbl_dispatch_items di', 'dm.idtbl_dispatch_master = di.dispatch_master_id', 'left');
        
        $this->db->where('dm.delete_status', 0);
        $this->db->where_in('dm.status', [1, 2, 3, 4, 5]); // All active statuses
        $this->db->where('di.delete_status', 0);
        $this->db->where("DATE(dm.dispatch_date) >=", $start_date);
        $this->db->where("DATE(dm.dispatch_date) <=", $end_date);
        
        $result = $this->db->get()->row();
        return $result ? (int)$result->count : 0;
    }

    /**
     * Get all report data with production calculations - UPDATED
     */
    public function get_all_report_data($month) {
        $year = date('Y', strtotime($month));
        $month_num = date('m', strtotime($month));
        
        // Get opening balances (from previous month)
        $opening_balance = $this->get_opening_balance($year, $month_num);
        
        // Calculate total dispatched CFT for current month from dispatch records
        $total_dispatched_cft = $this->calculate_total_dispatched_cft($year, $month_num);
        
        // Get dispatch count
        $dispatch_count = $this->get_dispatch_count($year, $month_num);
        
        // Get current month data
        $grn_data = $this->get_grn_data($year, $month_num, null, null);
        $pallet_data = $this->get_pallet_data($year, $month_num, null, null);
        
        // Get totals for current month
        $grn_totals = $this->get_grn_totals($year, $month_num);
        $pallet_totals = $this->get_pallet_totals($year, $month_num);
        
        // Calculate current month totals
        $current_in = $grn_totals ? (float)$grn_totals->total_cft : 0;
        $gross_production = $pallet_totals ? (float)$pallet_totals->total_cft : 0;
        
        // Get waste percentage from saved data or use 0
        $saved_data = $this->get_saved_month_data($year, $month_num);
        $waste_percentage = $saved_data ? (float)$saved_data->waste_percentage : 0;
        $waste_amount_cft = 0;
        
        if ($waste_percentage > 0 && $gross_production > 0) {
            $waste_amount_cft = ($gross_production * $waste_percentage) / 100;
        }
        
        // Calculate net production: Net Production = Opening Balance + Waste Amount + Gross Production
        $net_production_cft = $opening_balance['out'] + $waste_amount_cft + $gross_production;
        
        // Calculate final IN: Final IN = (IN Opening + Current IN) - Gross Production
        $final_in = ($opening_balance['in'] + $current_in) - $gross_production;
        if ($final_in < 0) $final_in = 0;
        
        // Calculate final OUT: Final OUT = Net Production - Total Dispatched
        $final_out = $net_production_cft - $total_dispatched_cft;
        if ($final_out < 0) $final_out = 0;
        
        // Calculate net balance
        $net_balance = $final_in - $final_out;
        
        return [
            'month' => $month,
            'year' => $year,
            'month_num' => $month_num,
            'opening_balance' => $opening_balance,
            'production_calculations' => [
                'total_dispatched_cft' => $total_dispatched_cft
            ],
            'grn_data' => $grn_data,
            'pallet_data' => $pallet_data,
            'grn_totals' => $grn_totals,
            'pallet_totals' => $pallet_totals,
            'current_totals' => [
                'in' => $current_in,
                'gross_production' => $gross_production,
                'waste_percentage' => $waste_percentage,
                'waste_amount_cft' => $waste_amount_cft,
                'net_production_cft' => $net_production_cft
            ],
            'calculations' => [
                'final_in' => $final_in,
                'final_out' => $final_out,
                'net_balance' => $net_balance,
                'grn_count' => $grn_totals ? $grn_totals->grn_count : 0,
                'pallet_count' => $pallet_totals ? $pallet_totals->pallet_count : 0,
                'total_pallets' => $pallet_totals ? $pallet_totals->total_pallets : 0,
                'dispatch_count' => $dispatch_count
            ],
            'saved_data' => $saved_data
        ];
    }

    /**
     * DEBUG FUNCTION: Get detailed dispatch data for debugging
     */
    public function get_detailed_dispatch_data($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $this->db->select([
            'dm.dispatch_date',
            'dm.dispatch_no',
            'dm.status',
            'di.quantity as dispatch_quantity',
            'di.pallet_type_id',
            'pt.pallet_name',
            'pt.length',
            'pt.width',
            'pm.total_cft as pallet_cft',
            'CASE 
                WHEN pm.total_cft IS NOT NULL AND pm.total_cft > 0 THEN pm.total_cft
                ELSE (pt.length/12) * (pt.width/12) * 0.5
            END as calculated_cft_per_pallet'
        ]);
        
        $this->db->from('tbl_dispatch_items di');
        $this->db->join('tbl_dispatch_master dm', 'di.dispatch_master_id = dm.idtbl_dispatch_master');
        $this->db->join('tbl_pallet_types pt', 'di.pallet_type_id = pt.idtbl_pallet_types', 'left');
        $this->db->join('tbl_pallet_master pm', 'di.pallet_type_id = pm.pallet_type_id', 'left');
        
        $this->db->where('dm.delete_status', 0);
        $this->db->where_in('dm.status', [1, 2, 3, 4, 5]);
        $this->db->where('di.delete_status', 0);
        $this->db->where("DATE(dm.dispatch_date) >=", $start_date);
        $this->db->where("DATE(dm.dispatch_date) <=", $end_date);
        
        $this->db->order_by('dm.dispatch_date', 'ASC');
        $this->db->order_by('dm.dispatch_no', 'ASC');
        
        return $this->db->get()->result();
    }

  
   

   
    
    /**
     * Calculate standard CFT for a pallet type
     */
    private function calculate_standard_cft($pallet_type_id) {
        if (!$pallet_type_id) return 0.5; // Default CFT
        
        $this->db->select('length, width');
        $this->db->where('idtbl_pallet_types', $pallet_type_id);
        $pallet_type = $this->db->get('tbl_pallet_types')->row();
        
        if ($pallet_type && $pallet_type->length > 0 && $pallet_type->width > 0) {
            $length_ft = $pallet_type->length / 12;
            $width_ft = $pallet_type->width / 12;
            $height_ft = 0.5; // 6 inches
            return $length_ft * $width_ft * $height_ft;
        }
        
        return 0.5; // Default CFT if no dimensions
    }

    /**
     * Alternative calculation from dispatch master
     */
    private function calculate_from_dispatch_master($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        // Get total dispatched pallets count
        $this->db->select('SUM(di.quantity) as total_pallets');
        $this->db->from('tbl_dispatch_items di');
        $this->db->join('tbl_dispatch_master dm', 'di.dispatch_master_id = dm.idtbl_dispatch_master');
        
        $this->db->where('dm.delete_status', 0);
        $this->db->where('dm.status', 4);
        $this->db->where('di.delete_status', 0);
        $this->db->where("DATE(dm.dispatch_date) >=", $start_date);
        $this->db->where("DATE(dm.dispatch_date) <=", $end_date);
        
        $result = $this->db->get()->row();
        $total_pallets = $result ? (int)$result->total_pallets : 0;
        
        // Assume average CFT per pallet (adjust based on your business)
        $avg_cft_per_pallet = 0.75; // You can change this value
        
        return $total_pallets * $avg_cft_per_pallet;
    }

    /**
     * DEBUG FUNCTION: Check dispatch data for a month
     */
    public function debug_dispatch_data($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $this->db->select([
            'dm.dispatch_date',
            'dm.dispatch_no',
            'di.quantity',
            'di.pallet_type_id',
            'pt.pallet_name',
            'pt.length',
            'pt.width',
            'pm.total_cft'
        ]);
        
        $this->db->from('tbl_dispatch_items di');
        $this->db->join('tbl_dispatch_master dm', 'di.dispatch_master_id = dm.idtbl_dispatch_master');
        $this->db->join('tbl_pallet_types pt', 'di.pallet_type_id = pt.idtbl_pallet_types', 'left');
        $this->db->join('tbl_pallet_master pm', 'di.pallet_type_id = pm.pallet_type_id', 'left');
        
        $this->db->where('dm.delete_status', 0);
        $this->db->where('dm.status', 4);
        $this->db->where('di.delete_status', 0);
        $this->db->where("DATE(dm.dispatch_date) >=", $start_date);
        $this->db->where("DATE(dm.dispatch_date) <=", $end_date);
        
        $this->db->order_by('dm.dispatch_date', 'ASC');
        
        return $this->db->get()->result();
    }

   
    /**
     * Get opening balance for a specific month - ONLY from saved data
     * Returns from tbl_monthly_stock_report of previous month
     */
    public function get_opening_balance($year, $month) {
        $opening_balances = [
            'in' => 0,
            'out' => 0,
            'source' => 'not_found'
        ];
        
        // Calculate previous month
        $current_date = date("$year-$month-01");
        $prev_month_date = date('Y-m', strtotime('-1 month', strtotime($current_date)));
        list($prev_year, $prev_month) = explode('-', $prev_month_date);
        
        // Get saved opening balance from previous month
        $this->db->where('year', $prev_year);
        $this->db->where('month', $prev_month);
        $prev_month_data = $this->db->get('tbl_monthly_stock_report')->row();
        
        if ($prev_month_data) {
            // Get FINAL values from previous month as opening for current month
            $opening_balances['in'] = (float)$prev_month_data->final_in_cft;  // Previous month's final_in
            $opening_balances['out'] = (float)$prev_month_data->final_out_cft; // Previous month's final_out
            $opening_balances['source'] = 'previous_month';
            $opening_balances['prev_month_data'] = $prev_month_data;
        } else {
            // No previous month data - first month in system
            $opening_balances['in'] = 0;
            $opening_balances['out'] = 0;
            $opening_balances['source'] = 'first_month';
        }
        
        return $opening_balances;
    }

   
   

    /**
     * Save month data with all calculations
     */
    public function save_month_data($data, $action = 'save') {
        // Check if exists
        $existing = $this->get_saved_month_data($data['year'], $data['month']);
        
        // Determine status based on action
        $status_map = [
            'save' => 2, // Saved
            'confirm' => 3, // Confirmed
            'close' => 4 // Closed
        ];
        
        $status = isset($status_map[$action]) ? $status_map[$action] : 2;
        
        $save_data = [
            'year' => $data['year'],
            'month' => $data['month'],
            // IN Stock calculations
            'opening_in_cft' => $data['opening_in_cft'],
            'current_in_cft' => $data['current_in_cft'],
            'final_in_cft' => $data['final_in_cft'],
            
            // OUT/Production calculations
            'opening_out_cft' => $data['opening_out_cft'],
            'current_production_cft' => $data['current_production_cft'],
            'waste_percentage' => $data['waste_percentage'],
            'waste_amount_cft' => $data['waste_amount_cft'],
            'net_production_cft' => $data['net_production_cft'],
            'final_out_cft' => $data['final_out_cft'],
            
            'total_dispatched_cft' => $data['total_dispatched_cft'],
            'status' => $status,
            'updatedatetime' => date('Y-m-d H:i:s')
        ];
        
        // Add action-specific data
        if ($action === 'confirm') {
            $save_data['confirmed_by'] = $this->session->userdata('user_id');
            $save_data['confirmed_at'] = date('Y-m-d H:i:s');
        } elseif ($action === 'close') {
            $save_data['closed_by'] = $this->session->userdata('user_id');
            $save_data['closed_at'] = date('Y-m-d H:i:s');
        }
        
        if ($existing) {
            // Check if closed - cannot modify closed month
            if ($existing->status == 4) {
                return ['success' => false, 'message' => 'Cannot modify closed month'];
            }
            
            // Check if confirmed - cannot modify confirmed month without proper authorization
            if ($existing->status == 3 && $action !== 'close') {
                return ['success' => false, 'message' => 'Cannot modify confirmed month. Only closing is allowed.'];
            }
            
            // Update
            $this->db->where('id', $existing->id);
            $result = $this->db->update('tbl_monthly_stock_report', $save_data);
            
            return [
                'success' => $result,
                'message' => $result ? 'Month data updated successfully!' : 'Error updating data',
                'action' => $action,
                'status' => $status
            ];
        } else {
            // Insert
            $save_data['insertdatetime'] = date('Y-m-d H:i:s');
            $result = $this->db->insert('tbl_monthly_stock_report', $save_data);
            
            return [
                'success' => $result,
                'message' => $result ? 'Month data saved successfully!' : 'Error saving data',
                'action' => $action,
                'status' => $status
            ];
        }
    }

    /**
     * Get paginated data without dispatch section
     */
    public function get_paginated_data($month, $grn_page = 1, $pallet_page = 1, $per_page = 5) {
        $year = date('Y', strtotime($month));
        $month_num = date('m', strtotime($month));
        $grn_offset = ($grn_page - 1) * $per_page;
        $pallet_offset = ($pallet_page - 1) * $per_page;
        
        // Get paginated data - ALWAYS 5 ROWS
        $grn_data = $this->get_grn_data($year, $month_num, $per_page, $grn_offset);
        $pallet_data = $this->get_pallet_data($year, $month_num, $per_page, $pallet_offset);
        
        // Get all other data
        $report_data = $this->get_all_report_data($month);
        
        // Count totals for pagination
        $total_grn_records = $this->count_grn_records($year, $month_num);
        $total_pallet_records = $this->count_pallet_records($year, $month_num);
        
        $total_grn_pages = ceil($total_grn_records / $per_page);
        $total_pallet_pages = ceil($total_pallet_records / $per_page);
        
        // Fill empty rows to make exactly 5 rows
        $grn_data = $this->fill_empty_rows($grn_data, $per_page, 'grn');
        $pallet_data = $this->fill_empty_rows($pallet_data, $per_page, 'pallet');
        
        $report_data['grn_data'] = $grn_data;
        $report_data['pallet_data'] = $pallet_data;
        
        // Store pagination info
        $report_data['grn_pagination'] = [
            'total_records' => $total_grn_records,
            'total_pages' => $total_grn_pages,
            'page' => $grn_page,
            'per_page' => $per_page,
            'start_record' => min(($grn_page - 1) * $per_page + 1, $total_grn_records),
            'end_record' => min($grn_page * $per_page, $total_grn_records)
        ];
        
        $report_data['pallet_pagination'] = [
            'total_records' => $total_pallet_records,
            'total_pages' => $total_pallet_pages,
            'page' => $pallet_page,
            'per_page' => $per_page,
            'start_record' => min(($pallet_page - 1) * $per_page + 1, $total_pallet_records),
            'end_record' => min($pallet_page * $per_page, $total_pallet_records)
        ];
        
        // Calculate displayed totals
        $report_data['displayed_totals'] = [
            'grn_cft' => array_sum(array_column($grn_data, 'total_cft')),
            'pallet_cft' => array_sum(array_column($pallet_data, 'production_quantity'))
        ];
        
        return $report_data;
    }

    /**
     * Fill empty rows to make exactly 5 rows
     */
    private function fill_empty_rows($data, $per_page, $type = 'grn') {
        $filled_data = [];
        
        for ($i = 0; $i < $per_page; $i++) {
            if (isset($data[$i])) {
                $filled_data[] = $data[$i];
            } else {
                // Create empty row object
                $empty_row = new stdClass();
                if ($type === 'grn') {
                    $empty_row->grn_date = null;
                    $empty_row->grn_number = '';
                    $empty_row->wood_type_name = '';
                    $empty_row->quantity = 0;
                    $empty_row->total_cft = 0;
                    $empty_row->supplier_name = '';
                } else {
                    $empty_row->production_date = null;
                    $empty_row->production_id = '';
                    $empty_row->pallet_name = '';
                    $empty_row->pallet_qty = 0;
                    $empty_row->cft_per_pallet = 0;
                    $empty_row->production_quantity = 0;
                    $empty_row->pallet_qty_formula = 0;
                    $empty_row->length = 0;
                    $empty_row->width = 0;
                    $empty_row->employee_name = '';
                    $empty_row->total_cft = 0;
                }
                $filled_data[] = $empty_row;
            }
        }
        
        return $filled_data;
    }

    /**
     * Get GRN data
     */
    public function get_grn_data($year, $month, $limit = 5, $offset = 0) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $this->db->select([
            'gm.grn_date',
            'gm.grn_number',
            'wt.wood_type_name',
            'gi.quantity',
            'gi.total_cft',
            's.supplier_name'
        ]);
        
        $this->db->from('tbl_grn_items gi');
        $this->db->join('tbl_grn_master gm', 'gi.grn_master_id = gm.idtbl_grn_master');
        $this->db->join('tbl_wood_type wt', 'gi.wood_type_id = wt.idtbl_wood_type');
        $this->db->join('tbl_supplier s', 'gm.supplier_id = s.supplier_id', 'left');
        $this->db->where('gm.delete_status', 0);
        $this->db->where('gi.delete_status', 0);
        $this->db->where("DATE(gm.grn_date) >=", $start_date);
        $this->db->where("DATE(gm.grn_date) <=", $end_date);
        $this->db->order_by('gm.grn_date', 'DESC');
        $this->db->order_by('gm.grn_number', 'DESC');
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result();
    }

    /**
     * Get pallet data
     */
    public function get_pallet_data($year, $month, $limit = 5, $offset = 0) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $this->db->select([
            'fpi.idtbl_finished_pallet_inventory',
            'fpi.production_date',
            'fpi.production_id',
            'fpi.pallet_qty',
            'pt.idtbl_pallet_types',
            'pt.pallet_name',
            'pt.length',
            'pt.width',
            'em.employee_name',
            'pm.total_cft'
        ]);
        
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_pallet_types pt', 'fpi.pallet_type_id = pt.idtbl_pallet_types');
        $this->db->join('tbl_employee_master em', 'fpi.employee_id = em.idtbl_employee_master');
        $this->db->join('tbl_pallet_master pm', 
            'fpi.pallet_type_id = pm.pallet_type_id', 
            'left');
        
        $this->db->where('fpi.delete_status', 0);
        $this->db->where('fpi.status', 1);
        $this->db->where("DATE(fpi.production_date) >=", $start_date);
        $this->db->where("DATE(fpi.production_date) <=", $end_date);
        
        $this->db->group_by('fpi.idtbl_finished_pallet_inventory');
        $this->db->order_by('fpi.production_date', 'DESC');
        $this->db->order_by('fpi.production_id', 'DESC');
        $this->db->order_by('pm.insertdatetime', 'DESC');
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        $result = $this->db->get()->result();
        
        foreach ($result as &$row) {
            $cft_per_pallet = 0;
            
            if ($row->total_cft && $row->total_cft > 0) {
                $cft_per_pallet = (float)$row->total_cft;
            } else {
                $length_ft = $row->length / 12;
                $width_ft = $row->width / 12;
                $height_ft = 0.5;
                $cft_per_pallet = $length_ft * $width_ft * $height_ft;
            }
            
            $row->total_cft = round($cft_per_pallet, 4);
            $row->production_quantity = round($row->pallet_qty * $cft_per_pallet, 4);
            $row->pallet_qty_formula = $row->pallet_qty;
            $row->cft_per_pallet = $cft_per_pallet;
        }
        
        return $result;
    }

    /**
     * Get GRN totals
     */
    public function get_grn_totals($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $this->db->select([
            'COUNT(DISTINCT gm.grn_number) as grn_count',
            'COUNT(gi.idtbl_grn_items) as item_count',
            'SUM(gi.quantity) as total_quantity',
            'SUM(gi.total_cft) as total_cft'
        ]);
        
        $this->db->from('tbl_grn_items gi');
        $this->db->join('tbl_grn_master gm', 'gi.grn_master_id = gm.idtbl_grn_master');
        $this->db->where('gm.delete_status', 0);
        $this->db->where('gi.delete_status', 0);
        $this->db->where("DATE(gm.grn_date) >=", $start_date);
        $this->db->where("DATE(gm.grn_date) <=", $end_date);
        
        return $this->db->get()->row();
    }

    /**
     * Get pallet totals
     */
    public function get_pallet_totals($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $this->db->select([
            'fpi.idtbl_finished_pallet_inventory',
            'fpi.pallet_qty',
            'pt.length',
            'pt.width',
            'pm.total_cft'
        ]);
        
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->join('tbl_pallet_types pt', 'fpi.pallet_type_id = pt.idtbl_pallet_types');
        $this->db->join('tbl_pallet_master pm', 
            'fpi.pallet_type_id = pm.pallet_type_id', 
            'left');
        
        $this->db->where('fpi.delete_status', 0);
        $this->db->where('fpi.status', 1);
        $this->db->where("DATE(fpi.production_date) >=", $start_date);
        $this->db->where("DATE(fpi.production_date) <=", $end_date);
        
        $this->db->group_by('fpi.idtbl_finished_pallet_inventory');
        $this->db->order_by('pm.insertdatetime', 'DESC');
        
        $inventory_items = $this->db->get()->result();
        
        $total_pallets = 0;
        $total_production_cft = 0;
        $pallet_count = count($inventory_items);
        
        foreach ($inventory_items as $item) {
            $total_pallets += $item->pallet_qty;
            
            $cft_per_pallet = 0;
            
            if ($item->total_cft && $item->total_cft > 0) {
                $cft_per_pallet = (float)$item->total_cft;
            } else {
                $length_ft = $item->length / 12;
                $width_ft = $item->width / 12;
                $height_ft = 0.5;
                $cft_per_pallet = $length_ft * $width_ft * $height_ft;
            }
            
            $production_qty = $item->pallet_qty * $cft_per_pallet;
            $total_production_cft += $production_qty;
        }
        
        $result = new stdClass();
        $result->pallet_count = $pallet_count;
        $result->total_pallets = $total_pallets;
        $result->total_cft = round($total_production_cft, 4);
        $result->production_quantity = round($total_production_cft, 4);
        
        return $result;
    }

    /**
     * Count GRN records
     */
    private function count_grn_records($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $this->db->select('COUNT(*) as count');
        $this->db->from('tbl_grn_items gi');
        $this->db->join('tbl_grn_master gm', 'gi.grn_master_id = gm.idtbl_grn_master');
        $this->db->where('gm.delete_status', 0);
        $this->db->where('gi.delete_status', 0);
        $this->db->where("DATE(gm.grn_date) >=", $start_date);
        $this->db->where("DATE(gm.grn_date) <=", $end_date);
        
        $result = $this->db->get()->row();
        return $result ? (int)$result->count : 0;
    }

    /**
     * Count pallet records
     */
    private function count_pallet_records($year, $month) {
        $start_date = date('Y-m-d', strtotime("$year-$month-01"));
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $this->db->select('COUNT(*) as count');
        $this->db->from('tbl_finished_pallet_inventory fpi');
        $this->db->where('fpi.delete_status', 0);
        $this->db->where('fpi.status', 1);
        $this->db->where("DATE(fpi.production_date) >=", $start_date);
        $this->db->where("DATE(fpi.production_date) <=", $end_date);
        
        $result = $this->db->get()->row();
        return $result ? (int)$result->count : 0;
    }

    /**
     * Get saved month data
     */
    public function get_saved_month_data($year, $month) {
        $this->db->where('year', $year);
        $this->db->where('month', $month);
        return $this->db->get('tbl_monthly_stock_report')->row();
    }

    /**
     * Get available years
     */
    public function get_available_years() {
        $years = [];
        
        $this->db->distinct();
        $this->db->select('year');
        $this->db->from('tbl_monthly_stock_report');
        $this->db->order_by('year', 'DESC');
        $result1 = $this->db->get()->result();
        
        foreach ($result1 as $row) {
            $years[] = (int)$row->year;
        }
        
        $this->db->distinct();
        $this->db->select('YEAR(grn_date) as year');
        $this->db->from('tbl_grn_master');
        $this->db->where('delete_status', 0);
        $this->db->order_by('year', 'DESC');
        $result2 = $this->db->get()->result();
        
        foreach ($result2 as $row) {
            if (!in_array((int)$row->year, $years)) {
                $years[] = (int)$row->year;
            }
        }
        
        $this->db->distinct();
        $this->db->select('YEAR(production_date) as year');
        $this->db->from('tbl_finished_pallet_inventory');
        $this->db->where('delete_status', 0);
        $this->db->where('status', 1);
        $this->db->order_by('year', 'DESC');
        $result3 = $this->db->get()->result();
        
        foreach ($result3 as $row) {
            if (!in_array((int)$row->year, $years)) {
                $years[] = (int)$row->year;
            }
        }
        
        if (!empty($years)) {
            sort($years);
        }
        
        return $years;
    }

    /**
     * Delete month data
     */
    public function delete_month_data($year, $month) {
        $this->db->where('year', $year);
        $this->db->where('month', $month);
        return $this->db->delete('tbl_monthly_stock_report');
    }

    /**
     * Get all closed/confirmed months
     */
    public function get_closed_months() {
        $this->db->select('*');
        $this->db->from('tbl_monthly_stock_report');
        $this->db->where_in('status', [3, 4]);
        $this->db->order_by('year', 'DESC');
        $this->db->order_by('month', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get month status text
     */
    public function get_status_text($status) {
        $statuses = [
            1 => 'Draft',
            2 => 'Saved',
            3 => 'Confirmed',
            4 => 'Closed'
        ];
        return isset($statuses[$status]) ? $statuses[$status] : 'Unknown';
    }

    /**
     * Get status badge class
     */
    public function get_status_badge($status) {
        $classes = [
            1 => 'bg-secondary',
            2 => 'bg-info',
            3 => 'bg-success',
            4 => 'bg-danger'
        ];
        return isset($classes[$status]) ? $classes[$status] : 'bg-secondary';
    }
}