<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all stock data for a specific month
    public function get_monthly_stock_data($month_year) {
        $data = array();
        
        // Get GRN Stock (IN) - Internal
        $data['grn_stock_internal'] = $this->get_grn_stock($month_year, 'internal');
        
        // Get GRN Stock (IN) - External
        $data['grn_stock_external'] = $this->get_grn_stock($month_year, 'external');
        
        // Get Invoice Stock (IN) - Logs
        $data['invoice_stock'] = $this->get_invoice_stock($month_year);
        
        // Get Pallet Stock (OUT)
        $data['pallet_stock'] = $this->get_pallet_stock($month_year);
        
        // Get totals
        $data['totals'] = $this->calculate_totals($data);
        
        // Get saved monthly stock if exists
        $data['saved_stock'] = $this->get_saved_monthly_stock($month_year);
        
        return $data;
    }

    // Get GRN Stock (IN) - with supplier type filter
    public function get_grn_stock($month_year, $supplier_type = null) {
        try {
            $this->db->select([
                'gm.grn_date',
                'gm.grn_number',
                's.supplier_name',
                's.supplier_type',
                'wt.wood_type_name',
                'gi.total_cft',
                'gi.quantity',
                'gi.piece_size'
            ]);
            $this->db->from('tbl_grn_master gm');
            $this->db->join('tbl_grn_items gi', 'gm.idtbl_grn_master = gi.grn_master_id AND gi.delete_status = 0', 'left');
            $this->db->join('tbl_wood_type wt', 'gi.wood_type_id = wt.idtbl_wood_type', 'left');
            $this->db->join('tbl_supplier s', 'gm.supplier_id = s.idtbl_supplier', 'left');
            $this->db->where("DATE_FORMAT(gm.grn_date, '%Y-%m') =", $month_year);
            $this->db->where('gm.status', 1); // Active status only
            $this->db->where('gm.delete_status', 0); // Not deleted
            
            // Filter by supplier type if specified
            if ($supplier_type) {
                $this->db->where('s.supplier_type', $supplier_type);
            }
            
            $this->db->order_by('gm.grn_date', 'ASC');
            $this->db->order_by('gm.grn_number', 'ASC');
            
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                return $query->result();
            } else {
                return array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_grn_stock: ' . $e->getMessage());
            return array();
        }
    }

    // Get Invoice Stock (IN) - Exclude deleted invoices
    public function get_invoice_stock($month_year) {
        try {
            $this->db->select([
                'i.invoice_date',
                'i.id',
                'i.invoice_no',
                'i.customer_name',
                'i.total_cubic_feet as total_cft',
                'ii.wood_type',
                'ii.rate'
            ]);
            $this->db->from('invoices i');
            $this->db->join('invoice_items ii', 'i.id = ii.invoice_id', 'left');
            $this->db->where("DATE_FORMAT(i.invoice_date, '%Y-%m') =", $month_year);
            $this->db->where('i.delete_status', 0); // Not deleted
            $this->db->where('ii.id IS NOT NULL', null, false); // Only invoices with items
            $this->db->order_by('i.invoice_date', 'ASC');
            
            $query = $this->db->get();
            $result = $query->result();
            
            // Generate invoice numbers if invoice_no is empty
            foreach ($result as $invoice) {
                if (empty($invoice->invoice_no) || $invoice->invoice_no == '-') {
                    $invoice->invoice_no = 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT);
                }
            }
            
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error in get_invoice_stock: ' . $e->getMessage());
            return array();
        }
    }

    // Get Pallet Stock (OUT) - UPDATED with correct column name
    public function get_pallet_stock($month_year) {
        try {
            $this->db->select([
                'pm.pallet_date',
                'pm.pallet_id',
                'wt.wood_type_name',
                'pi.total_cft',
                'pi.quantity',
                'pi.piece_size'
            ]);
            $this->db->from('tbl_pallet_master pm');
            $this->db->join('tbl_pallet_items pi', 'pm.idtbl_pallet_master = pi.pallet_master_id AND pi.delete_status = 0', 'left');
            $this->db->join('tbl_wood_type wt', 'pi.wood_type_id = wt.idtbl_wood_type', 'left');
            $this->db->where("DATE_FORMAT(pm.pallet_date, '%Y-%m') =", $month_year);
            $this->db->where('pm.status', 1); // Active status only (not deleted)
            $this->db->where('pi.idtbl_pallet_items IS NOT NULL', null, false); // Only pallets with items
            $this->db->order_by('pm.pallet_date', 'ASC');
            
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                return $query->result();
            } else {
                return array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_pallet_stock: ' . $e->getMessage());
            return array();
        }
    }

    // Calculate totals - CORRECTED LOGIC with proper stock flow formula
    private function calculate_totals($data) {
        $totals = [
            'total_in' => 0,             // GRN (Internal + External) + Invoice (Logs)
            'total_out' => 0,            // Pallet
            'grn_total_internal' => 0,   // Internal GRN (Inside)
            'grn_total_external' => 0,   // External GRN (Outside)
            'grn_total' => 0,            // Total GRN (Inside + Outside)
            'invoice_total' => 0,        // Logs total
            'pallet_total' => 0,
            'net_balance' => 0
        ];

        // Calculate Internal GRN total (Inside)
        if (!empty($data['grn_stock_internal'])) {
            foreach ($data['grn_stock_internal'] as $grn) {
                $totals['grn_total_internal'] += (float)($grn->total_cft ?? 0);
            }
        }

        // Calculate External GRN total (Outside)
        if (!empty($data['grn_stock_external'])) {
            foreach ($data['grn_stock_external'] as $grn) {
                $totals['grn_total_external'] += (float)($grn->total_cft ?? 0);
            }
        }

        // Calculate total GRN (Inside + Outside)
        $totals['grn_total'] = $totals['grn_total_internal'] + $totals['grn_total_external'];

        // Calculate Invoice total (Logs)
        if (!empty($data['invoice_stock'])) {
            foreach ($data['invoice_stock'] as $invoice) {
                $totals['invoice_total'] += (float)($invoice->total_cft ?? 0);
            }
        }

        // Calculate Pallet total (OUT)
        if (!empty($data['pallet_stock'])) {
            foreach ($data['pallet_stock'] as $pallet) {
                $totals['pallet_total'] += (float)($pallet->total_cft ?? 0);
            }
        }

        // Calculate IN total (GRN + Logs)
        $totals['total_in'] = $totals['grn_total'] + $totals['invoice_total'];
        
        // Calculate OUT total (Pallet)
        $totals['total_out'] = $totals['pallet_total'];
        
        // Calculate net balance using CORRECT formula: (GRN + Logs) - Pallet
        $totals['net_balance'] = $totals['total_in'] - $totals['total_out'];

        // Format totals to 3 decimal places
        $totals['grn_total_internal'] = round($totals['grn_total_internal'], 3);
        $totals['grn_total_external'] = round($totals['grn_total_external'], 3);
        $totals['grn_total'] = round($totals['grn_total'], 3);
        $totals['invoice_total'] = round($totals['invoice_total'], 3);
        $totals['pallet_total'] = round($totals['pallet_total'], 3);
        $totals['total_in'] = round($totals['total_in'], 3);
        $totals['total_out'] = round($totals['total_out'], 3);
        $totals['net_balance'] = round($totals['net_balance'], 3);

        return $totals;
    }

    // Get saved monthly stock
    public function get_saved_monthly_stock($month_year) {
        try {
            $this->db->where('month_year', $month_year);
            $this->db->where('status', 1);
            $query = $this->db->get('tbl_monthly_stock');
            
            if ($query->num_rows() > 0) {
                return $query->row();
            } else {
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_saved_monthly_stock: ' . $e->getMessage());
            return false;
        }
    }

    // Save monthly stock - Updated for Internal/External GRN
    public function save_monthly_stock($month_year, $grn_total_internal, $grn_total_external, $invoice_total, $pallet_total) {
        try {
            // Calculate totals
            $grn_total = $grn_total_internal + $grn_total_external;
            $total_in = $grn_total + $invoice_total;  // GRN + Logs
            $total_out = $pallet_total;               // Pallet only
            $total_stock = $total_in - $total_out;    // Net balance

            // Check if record exists
            $this->db->where('month_year', $month_year);
            $existing = $this->db->get('tbl_monthly_stock')->row();

            $save_data = [
                'month_year' => $month_year,
                'total_grn_cft' => $grn_total,
                'grn_internal_cft' => $grn_total_internal,
                'grn_external_cft' => $grn_total_external,
                'total_invoice_cft' => $invoice_total,
                'total_pallet_cft' => $pallet_total,
                'total_stock_cft' => $total_stock,
                'updatedatetime' => date('Y-m-d H:i:s')
            ];

            if ($existing) {
                // Update existing record
                $this->db->where('month_year', $month_year);
                return $this->db->update('tbl_monthly_stock', $save_data);
            } else {
                // Insert new record
                $save_data['insertdatetime'] = date('Y-m-d H:i:s');
                $save_data['status'] = 1;
                return $this->db->insert('tbl_monthly_stock', $save_data);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in save_monthly_stock: ' . $e->getMessage());
            return false;
        }
    }

    // Get available years for dropdown
    public function get_available_years() {
        try {
            $years = array();
            
            // Get years from GRN (not deleted)
            $this->db->select("DISTINCT YEAR(grn_date) as year")
                ->from('tbl_grn_master')
                ->where('status', 1)
                ->where('delete_status', 0);
            $grn_years = $this->db->get()->result();
                
            // Get years from Invoice (not deleted)
            $this->db->select("DISTINCT YEAR(invoice_date) as year")
                ->from('invoices')
                ->where('delete_status', 0);
            $invoice_years = $this->db->get()->result();
                
            // Get years from Pallet (active only)
            $this->db->select("DISTINCT YEAR(pallet_date) as year")
                ->from('tbl_pallet_master')
                ->where('status', 1);
            $pallet_years = $this->db->get()->result();
            
            // Combine all years
            foreach ($grn_years as $year) {
                if ($year->year) $years[$year->year] = $year->year;
            }
            foreach ($invoice_years as $year) {
                if ($year->year) $years[$year->year] = $year->year;
            }
            foreach ($pallet_years as $year) {
                if ($year->year) $years[$year->year] = $year->year;
            }
            
            // Add current year if no data found
            if (empty($years)) {
                $years[date('Y')] = date('Y');
            }
            
            krsort($years); // Sort descending
            return array_values($years);
        } catch (Exception $e) {
            log_message('error', 'Error in get_available_years: ' . $e->getMessage());
            return [date('Y')]; // Return current year as fallback
        }
    }

    // Test function to check database connections
    public function test_database_connections() {
        $results = [];
        
        // Test GRN connection (not deleted)
        $grn_test = $this->db->select('COUNT(*) as count')
            ->from('tbl_grn_master')
            ->where('status', 1)
            ->where('delete_status', 0)
            ->get()->row();
        $results['grn'] = $grn_test->count;
        
        // Test Invoice connection (not deleted)
        $invoice_test = $this->db->select('COUNT(*) as count')
            ->from('invoices')
            ->where('delete_status', 0)
            ->get()->row();
        $results['invoice'] = $invoice_test->count;
        
        // Test Pallet connection (active only)
        $pallet_test = $this->db->select('COUNT(*) as count')
            ->from('tbl_pallet_master')
            ->where('status', 1)
            ->get()->row();
        $results['pallet'] = $pallet_test->count;
        
        return $results;
    }
}