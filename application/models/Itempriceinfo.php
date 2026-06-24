<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Itempriceinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }

    public function Itempriceinsertupdate() {
        $this->db->trans_begin();
        
        $date = $this->input->post('date');
        $customer = $this->input->post('customer');
        $pallet_type_id = $this->input->post('pallet_type_id'); // Changed from 'item'
        $price = $this->input->post('price');
        $comments = $this->input->post('comments');
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        $insertdatetime = date('Y-m-d H:i:s');
        
        if ($recordOption == 1) {
            // Check if price already exists for this customer and pallet type
            $this->db->where('customer_id', $customer);
            $this->db->where('pallet_type_id', $pallet_type_id);
            $this->db->where('status !=', 3);
            $existing = $this->db->get('tbl_item_prices');
            
            if ($existing->num_rows() > 0) {
                $response = array(
                    'status' => 0,
                    'message' => 'Price already exists for this customer and pallet type',
                    'type' => 'warning'
                );
                echo json_encode($response);
                return;
            }
            
            // Insert new
            $data = array(
                'customer_id' => $customer,
                'pallet_type_id' => $pallet_type_id,
                'date' => $date,
                'price' => $price,
                'comments' => $comments,
                'status' => 1,
                'insertdatetime' => $insertdatetime
            );
            
            $this->db->insert('tbl_item_prices', $data);
        } else {
            // Update existing
            $data = array(
                'customer_id' => $customer,
                'pallet_type_id' => $pallet_type_id,
                'date' => $date,
                'price' => $price,
                'comments' => $comments,
                'updatedatetime' => $insertdatetime
            );
            
            $this->db->where('idtbl_item_prices', $recordID);
            $this->db->update('tbl_item_prices', $data);
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            $response = array(
                'status' => 1,
                'message' => ($recordOption == 1) ? 'Price added successfully' : 'Price updated successfully',
                'type' => 'success'
            );
        } else {
            $this->db->trans_rollback();
            $response = array(
                'status' => 0,
                'message' => 'Error saving price',
                'type' => 'danger'
            );
        }
        
        echo json_encode($response);
    }

    public function Itempriceedit() {
        $recordID = $this->input->post('recordID');
        
        $this->db->select('ip.*, cm.customer_name, pt.pallet_name, pt.length, pt.width');
        $this->db->from('tbl_item_prices ip');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ip.customer_id', 'left');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = ip.pallet_type_id', 'left');
        $this->db->where('ip.idtbl_item_prices', $recordID);
        $this->db->where('ip.status !=', 3);
        
        $respond = $this->db->get();
        
        if ($respond->num_rows() > 0) {
            $row = $respond->row();
            $obj = array(
                'id' => $row->idtbl_item_prices,
                'date' => date('Y-m-d', strtotime($row->date)),
                'customer' => $row->customer_id,
                'pallet_type_id' => $row->pallet_type_id,
                'pallet_type_name' => $row->pallet_name . ' (' . $row->length . '×' . $row->width . ')',
                'price' => $row->price,
                'comments' => $row->comments
            );
            echo json_encode($obj);
        } else {
            echo json_encode(array('error' => 'Record not found'));
        }
    }

    public function Itempricestatus($x, $y) {
        $this->db->trans_begin();
        
        $recordID = $x;
        $type = $y;
        $updatedatetime = date('Y-m-d H:i:s');
        
        $data = array(
            'status' => $type,
            'updatedatetime' => $updatedatetime
        );
        
        $this->db->where('idtbl_item_prices', $recordID);
        $this->db->update('tbl_item_prices', $data);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
        }
        
        return true;
    }

    public function GetItemPriceList() {
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        $search = $this->input->post('search')['value'] ?? '';
        $order_column = intval($this->input->post('order')[0]['column'] ?? 0);
        $order_dir = $this->input->post('order')[0]['dir'] ?? 'desc';
        
        // Define columns for ordering
        $columns = array(
            0 => 'ip.idtbl_item_prices',
            1 => 'pt.pallet_name',
            2 => 'ip.price',
            3 => 'ip.comments',
            4 => 'ip.status',
            5 => 'cm.customer_name',
            6 => 'ip.date',
            7 => 'ip.insertdatetime'
        );
        
        // Base query
        $this->db->select('SQL_CALC_FOUND_ROWS ip.idtbl_item_prices, 
                          pt.pallet_name, pt.length, pt.width,
                          CONCAT(pt.pallet_name, " (", pt.length, "×", pt.width, ")") as pallet_display_name,
                          ip.price, ip.comments, ip.status,
                          cm.customer_name, ip.date, ip.insertdatetime', FALSE);
        $this->db->from('tbl_item_prices ip');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ip.customer_id', 'left');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = ip.pallet_type_id', 'left');
        $this->db->where('ip.status !=', 3);
        
        // Apply search filter
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('ip.idtbl_item_prices', $search);
            $this->db->or_like('pt.pallet_name', $search);
            $this->db->or_like('cm.customer_name', $search);
            $this->db->or_like('ip.price', $search);
            $this->db->or_like('ip.comments', $search);
            $this->db->or_like('ip.date', $search);
            $this->db->group_end();
        }
        
        // Apply ordering
        if (isset($columns[$order_column])) {
            $this->db->order_by($columns[$order_column], $order_dir);
        } else {
            $this->db->order_by('ip.idtbl_item_prices', 'desc');
        }
        
        // Apply pagination
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        // Get total records count
        $count_query = $this->db->query('SELECT FOUND_ROWS() as total');
        $total_records = $count_query->row()->total;
        $total_filtered = $total_records;
        
        // Prepare data for DataTable
        $data = array();
        $counter = $start + 1;
        
        foreach ($results as $row) {
            // Format price
            $formatted_price = number_format($row['price'], 2, '.', ',');
            
            // Format date
            $formatted_date = date('Y-m-d', strtotime($row['date']));
            
            // Status badge
            $status_badge = '';
            if ($row['status'] == 1) {
                $status_badge = '<span class="badge badge-success">Active</span>';
            } elseif ($row['status'] == 2) {
                $status_badge = '<span class="badge badge-warning">Inactive</span>';
            }
            
            $data[] = array(
                $counter++, // 0: #
                $row['pallet_display_name'], // 1: Pallet Type with size
                'Rs. ' . $formatted_price, // 2: Price with currency
                $row['comments'] ?: '-', // 3: Comments
                $status_badge, // 4: Status badge
                $row['customer_name'], // 5: Customer
                $formatted_date, // 6: Date
                $row['status'], // 7: Status (for internal use)
                $row['idtbl_item_prices'] // 8: ID (for buttons)
            );
        }
        
        $output = array(
            "draw" => $draw,
            "recordsTotal" => intval($total_records),
            "recordsFiltered" => intval($total_filtered),
            "data" => $data
        );
        
        return $output;
    }

    // Get approved inquiry pallet types for customer
    public function get_approved_inquiry_pallets($customer_id) {
        $this->db->distinct();
        $this->db->select('pt.idtbl_pallet_types, pt.pallet_name, pt.length, pt.width');
        $this->db->from('tbl_customer_inquiry_master cim');
        $this->db->join('tbl_customer_inquiry_items cii', 'cii.inquiry_id = cim.idtbl_customer_inquiry');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = cii.pallet_type_id');
        $this->db->where('cim.customer_id', $customer_id);
        $this->db->where('cim.status', 'approved');
        $this->db->where('cii.status', 1);
        $this->db->where('cim.status !=', 'deleted');
        $this->db->order_by('pt.pallet_name', 'asc');
        
        $query = $this->db->get();
        return $query->result_array();
    }
}
?>