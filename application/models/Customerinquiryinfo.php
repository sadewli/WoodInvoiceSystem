<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customerinquiryinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }

    // In Customerinquiryinfo.php, update status mapping arrays:

// Update get_status_badge method:
private function get_status_badge($status) {
    $status_map = array(
        1 => array('text' => 'Pending', 'class' => 'warning'),
        2 => array('text' => 'Approved', 'class' => 'success'),
        3 => array('text' => 'Processing', 'class' => 'info'),
        4 => array('text' => 'Dispatched', 'class' => 'primary'),
        5 => array('text' => 'Completed', 'class' => 'success'),
        6 => array('text' => 'Cancelled', 'class' => 'danger'),
        7 => array('text' => 'Deleted', 'class' => 'secondary'),
        8 => array('text' => 'Quoted', 'class' => 'info'),
        9 => array('text' => 'Havedo', 'class' => 'primary')
    );
    
    $status_info = isset($status_map[$status]) ? $status_map[$status] : $status_map[1];
    return '<span class="badge badge-' . $status_info['class'] . '">' . $status_info['text'] . '</span>';
}

// Update getStatusText method:
private function getStatusText($status) {
    $status_map = array(
        1 => 'Pending',
        2 => 'Approved',
        3 => 'Processing',
        4 => 'Dispatched',
        5 => 'Completed',
        6 => 'Cancelled',
        7 => 'Deleted',
        8 => 'Quoted',
        9 => 'INQUIRY_HANDOVER_DELIVERED'
    );
    return isset($status_map[$status]) ? $status_map[$status] : 'Unknown';
}

// Update getStatusClass method:
private function getStatusClass($status) {
    $class_map = array(
        1 => 'badge-warning',
        2 => 'badge-success',
        3 => 'badge-info',
        4 => 'badge-primary',
        5 => 'badge-success',
        6 => 'badge-danger',
        7 => 'badge-secondary',
        8 => 'badge-info',
        9 => 'badge-primary'
    );
    return isset($class_map[$status]) ? $class_map[$status] : 'badge-secondary';
}
    // Add this method to your existing Customerinquiryinfo model
public function GetApprovedInquiriesForDataTable() {
    $draw = intval($this->input->post('draw'));
    $start = intval($this->input->post('start'));
    $length = intval($this->input->post('length'));
    $search = $this->input->post('search')['value'] ?? '';
    $order_column = intval($this->input->post('order')[0]['column'] ?? 0);
    $order_dir = $this->input->post('order')[0]['dir'] ?? 'desc';
    
    // Define columns
    $columns = array(
        0 => 'ci.idtbl_customer_inquiry',
        1 => 'ci.inquiry_date',
        2 => 'cm.customer_name',
        3 => 'ci.status',
        4 => 'ci.idtbl_customer_inquiry',
        5 => 'ci.idtbl_customer_inquiry'
    );
    
    // Base query - ONLY APPROVED (status = 2)
    $this->db->select('SQL_CALC_FOUND_ROWS ci.idtbl_customer_inquiry, ci.inquiry_no, ci.inquiry_date, 
                      cm.customer_name, ci.status, ci.insertdatetime', FALSE);
    $this->db->from('tbl_customer_inquiry_master ci');
    $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id', 'left');
    $this->db->where('ci.status', 2); // ONLY APPROVED
    $this->db->where('ci.status !=', 7); // Not deleted
    
    // Apply search filter
    if (!empty($search)) {
        $this->db->group_start();
        $this->db->like('ci.idtbl_customer_inquiry', $search);
        $this->db->or_like('ci.inquiry_no', $search);
        $this->db->or_like('cm.customer_name', $search);
        $this->db->or_like('ci.inquiry_date', $search);
        $this->db->group_end();
    }
    
    // Apply ordering
    if (isset($columns[$order_column])) {
        $this->db->order_by($columns[$order_column], $order_dir);
    } else {
        $this->db->order_by('ci.idtbl_customer_inquiry', 'desc');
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
        // Format date
        $formatted_date = date('Y-m-d', strtotime($row['inquiry_date']));
        
        // Get total items count
        $this->db->select('COUNT(*) as total_items');
        $this->db->from('tbl_customer_inquiry_items');
        $this->db->where('inquiry_id', $row['idtbl_customer_inquiry']);
        $this->db->where('status', 1); // Active items
        $item_query = $this->db->get();
        $item_count = $item_query->row()->total_items ?? 0;
        
        // Status badge - Always Approved for this page
        $status_badge = '<span class="badge badge-success">Approved</span>';
        
        // Action buttons - Only View button for approved inquiries
        $action_buttons = '<div class="btn-group" role="group">';
        $action_buttons .= '<button type="button" class="btn btn-info btn-sm btnView" 
                          data-id="' . $row['idtbl_customer_inquiry'] . '" 
                          data-customer="' . htmlspecialchars($row['customer_name']) . '" 
                          data-inquiry-id="' . $row['inquiry_no'] . '"
                          data-date="' . $formatted_date . '"
                          data-status="2"
                          title="View Details">
                          <i class="fas fa-eye"></i></button>';
        $action_buttons .= '</div>';
        
        $data[] = array(
            $counter++,
            $formatted_date,
            $row['customer_name'],
            $status_badge,
            '<span class="badge badge-primary">' . $item_count . '</span>',
            $action_buttons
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
    // Get all inquiries with pagination and search (for DataTable)
    public function GetAllCustomerInquiries() {
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        $search = $this->input->post('search')['value'] ?? '';
        $order_column = intval($this->input->post('order')[0]['column'] ?? 0);
        $order_dir = $this->input->post('order')[0]['dir'] ?? 'desc';
        
        // Define columns
        $columns = array(
            0 => 'ci.idtbl_customer_inquiry',
            1 => 'ci.inquiry_date',
            2 => 'cm.customer_name',
            3 => 'ci.status',
            4 => 'ci.idtbl_customer_inquiry',
            5 => 'ci.idtbl_customer_inquiry'
        );
        
        // Base query
        $this->db->select('SQL_CALC_FOUND_ROWS ci.idtbl_customer_inquiry, ci.inquiry_no, ci.inquiry_date, 
                          cm.customer_name, ci.status, ci.insertdatetime', FALSE);
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id', 'left');
        $this->db->where('ci.status !=', 7); // Not deleted
        
        // Apply search filter
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('ci.idtbl_customer_inquiry', $search);
            $this->db->or_like('ci.inquiry_no', $search);
            $this->db->or_like('cm.customer_name', $search);
            $this->db->or_like('ci.inquiry_date', $search);
            $this->db->group_end();
        }
        
        // Apply ordering
        if (isset($columns[$order_column])) {
            $this->db->order_by($columns[$order_column], $order_dir);
        } else {
            $this->db->order_by('ci.idtbl_customer_inquiry', 'desc');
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
            // Format date
            $formatted_date = date('Y-m-d', strtotime($row['inquiry_date']));
            
            // Get total items count
            $this->db->select('COUNT(*) as total_items');
            $this->db->from('tbl_customer_inquiry_items');
            $this->db->where('inquiry_id', $row['idtbl_customer_inquiry']);
            $this->db->where('status', 1); // Active items
            $item_query = $this->db->get();
            $item_count = $item_query->row()->total_items ?? 0;
            
            // Status badge
            $status_badge = $this->get_status_badge($row['status']);
            
            // Action buttons
            $action_buttons = $this->get_action_buttons($row['idtbl_customer_inquiry'], $row['status']);
            
            $data[] = array(
                $counter++,
                $formatted_date,
                $row['customer_name'],
                $status_badge,
                '<span class="badge badge-primary">' . $item_count . '</span>',
                $action_buttons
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
    
    // Get approved inquiries (for DataTable - but we use scripts file)
    public function GetApprovedCustomerInquiries() {
        // This method is now not used - data loaded via scripts file
        // Keeping for backward compatibility
        $this->db->select('ci.*, cm.customer_name');
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id', 'left');
        $this->db->where('ci.status', 2); // Approved
        $this->db->where('ci.status !=', 7); // Not deleted
        $this->db->order_by('ci.inquiry_date', 'desc');
        return $this->db->get()->result();
    }
    
    // Get approved inquiries for dropdown
    public function GetApprovedInquiriesWithCustomers() {
        $this->db->select('ci.idtbl_customer_inquiry, ci.inquiry_no, ci.inquiry_date, cm.customer_name');
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id');
        $this->db->where('ci.status', 2); // Approved inquiries only
        $this->db->where('ci.status !=', 7); // Not deleted
        $this->db->order_by('ci.inquiry_date', 'desc');
        return $this->db->get()->result();
    }
    
    // Update inquiry status to Quoted
    public function update_inquiry_to_quoted($inquiry_id) {
        $this->db->where('idtbl_customer_inquiry', $inquiry_id);
        return $this->db->update('tbl_customer_inquiry_master', array(
            'status' => 8, // Quoted
            'updatedatetime' => date('Y-m-d H:i:s')
        ));
    }
    
    // Get inquiry customer info
    public function get_inquiry_customer_info($inquiry_id) {
        $this->db->select('cm.*');
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id');
        $this->db->where('ci.idtbl_customer_inquiry', $inquiry_id);
        return $this->db->get()->row_array();
    }
    
    // Get delivery locations by customer ID
    public function GetDeliveryLocationsByCustomer($customer_id) {
        $this->db->select('*');
        $this->db->from('tbl_customer_delivery_locations');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('status', 1); // Active locations only
        $this->db->order_by('is_default', 'DESC'); // Default first
        $this->db->order_by('location_name', 'ASC');
        return $this->db->get()->result();
    }
    
    // Get approved inquiries for quotation (status = 2 and status != 8)
    public function GetApprovedInquiriesForQuotation() {
        $this->db->select('ci.idtbl_customer_inquiry, ci.inquiry_no, ci.inquiry_date, 
                          ci.customer_id, cm.customer_name');
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id');
        $this->db->where('ci.status', 2); // Approved
        $this->db->where('ci.status !=', 8); // Not already quoted
        $this->db->where('ci.status !=', 7); // Not deleted
        $this->db->order_by('ci.inquiry_date', 'DESC');
        return $this->db->get()->result();
    }
    
    // CRUD Operations
    public function Customerinquiryinsertupdate() {
        $this->db->trans_begin();

        $date = $this->input->post('date');
        $customer = $this->input->post('customer');
        $tableData = $this->input->post('tableData');
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        $insertdatetime = date('Y-m-d H:i:s');

        if ($recordOption == 1) {
            // Insert new inquiry - status 1 = Pending
            $data = array(
                'customer_id' => $customer,
                'inquiry_date' => $date,
                'status' => 1,
                'insertdatetime' => $insertdatetime,
            );

            $this->db->insert('tbl_customer_inquiry_master', $data);
            $insertId = $this->db->insert_id();

            // Generate inquiry number
            $inquiryNo = 'INQ' . str_pad($insertId, 6, '0', STR_PAD_LEFT);
            $this->db->where('idtbl_customer_inquiry', $insertId);
            $this->db->update('tbl_customer_inquiry_master', array('inquiry_no' => $inquiryNo));

            if (isset($tableData) && is_array($tableData)) {
                foreach ($tableData as $rowtabledata) {
                    $data = array(
                        'inquiry_id' => $insertId,
                        'pallet_type_id' => isset($rowtabledata['col_5']) ? $rowtabledata['col_5'] : 0,
                        'quantity' => isset($rowtabledata['col_2']) ? $rowtabledata['col_2'] : 0,
                        'comments' => isset($rowtabledata['col_3']) ? $rowtabledata['col_3'] : '',
                        'delivery_location_id' => isset($rowtabledata['col_7']) ? $rowtabledata['col_7'] : NULL,
                        'status' => 1,
                        'insertdatetime' => $insertdatetime,
                    );
                    $this->db->insert('tbl_customer_inquiry_items', $data);
                }
            }
        } else {
            // Update existing inquiry
            $data = array(
                'customer_id' => $customer,
                'inquiry_date' => $date,
                'updatedatetime' => $insertdatetime,
            );

            $this->db->where('idtbl_customer_inquiry', $recordID);
            $this->db->update('tbl_customer_inquiry_master', $data);

            $existingItems = array();
            $this->db->select('idtbl_customer_inquiry_items');
            $this->db->from('tbl_customer_inquiry_items');
            $this->db->where('inquiry_id', $recordID);
            $query = $this->db->get();
            foreach ($query->result() as $row) {
                $existingItems[] = $row->idtbl_customer_inquiry_items;
            }

            $currentItems = array();

            if (isset($tableData) && is_array($tableData)) {
                foreach ($tableData as $rowtabledata) {
                    $detailID = isset($rowtabledata['col_6']) ? $rowtabledata['col_6'] : 0;
                    $insertMethod = isset($rowtabledata['col_4']) ? $rowtabledata['col_4'] : 0;

                    $detailData = array(
                        'pallet_type_id' => isset($rowtabledata['col_5']) ? $rowtabledata['col_5'] : 0,
                        'quantity' => isset($rowtabledata['col_2']) ? $rowtabledata['col_2'] : 0,
                        'comments' => isset($rowtabledata['col_3']) ? $rowtabledata['col_3'] : '',
                        'delivery_location_id' => isset($rowtabledata['col_7']) ? $rowtabledata['col_7'] : NULL,
                        'inquiry_id' => $recordID,
                        'updatedatetime' => $insertdatetime,
                    );

                    if ($insertMethod == 0) {
                        $detailData['status'] = 1;
                        $detailData['insertdatetime'] = $insertdatetime;
                        $this->db->insert('tbl_customer_inquiry_items', $detailData);
                        $currentItems[] = $this->db->insert_id();
                    } else if ($insertMethod == 1 && $detailID != 0) {
                        $this->db->where('idtbl_customer_inquiry_items', $detailID);
                        $this->db->update('tbl_customer_inquiry_items', $detailData);
                        $currentItems[] = $detailID;
                    }
                }

                $itemsToDelete = array_diff($existingItems, $currentItems);
                if (!empty($itemsToDelete)) {
                    $this->db->where_in('idtbl_customer_inquiry_items', $itemsToDelete);
                    $this->db->update('tbl_customer_inquiry_items', array('status' => 4));
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            $response = array(
                'status' => 1,
                'message' => ($recordOption == 1) ? 'Record Added Successfully' : 'Record Updated Successfully',
                'type' => 'success'
            );
            echo json_encode($response);
        } else {
            $this->db->trans_rollback();
            $response = array(
                'status' => 0,
                'message' => 'Record Error',
                'type' => 'danger'
            );
            echo json_encode($response);
        }
    }

    public function Customerinquirystatus($x, $y) {
        $this->db->trans_begin();

        $recordID = $x;
        $type = $y;
        $updatedatetime = date('Y-m-d H:i:s');

        $data = array(
            'status' => $type,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('idtbl_customer_inquiry', $recordID);
        $this->db->update('tbl_customer_inquiry_master', $data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            redirect('Customerinquiry');
        } else {
            $this->db->trans_rollback();
            redirect('Customerinquiry');
        }
    }

    public function Customerinquiryapprove($x) {
        $this->db->trans_begin();

        $recordID = $x;
        $updatedatetime = date('Y-m-d H:i:s');

        // Get current status
        $this->db->select('status');
        $this->db->where('idtbl_customer_inquiry', $recordID);
        $query = $this->db->get('tbl_customer_inquiry_master');
        
        if ($query->num_rows() > 0) {
            $current = $query->row();
            // Toggle between Pending (1) and Approved (2)
            $newStatus = ($current->status == 2) ? 1 : 2;

            $data = array(
                'status' => $newStatus,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_customer_inquiry', $recordID);
            $this->db->update('tbl_customer_inquiry_master', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
            }
        }
        
        redirect('Customerinquiry');
    }

    public function Customerinquiryedit() {
        $recordID = $this->input->post('recordID');

        if (empty($recordID)) {
            echo json_encode(array('error' => 'Record ID is required'));
            return;
        }

        $this->db->select('*');
        $this->db->from('tbl_customer_inquiry_master');
        $this->db->where('idtbl_customer_inquiry', $recordID);
        $this->db->where('status !=', 7); // Not deleted

        $respond = $this->db->get();

        if ($respond->num_rows() > 0) {
            $row = $respond->row();
            $obj = array(
                'success' => true,
                'id' => $row->idtbl_customer_inquiry,
                'date' => date('Y-m-d', strtotime($row->inquiry_date)),
                'customer' => $row->customer_id,
                'comments' => $row->comments ?: ''
            );
            echo json_encode($obj);
        } else {
            echo json_encode(array('error' => 'Record not found'));
        }
    }

    public function Customerinquiryjobedit() {
        $recordID = $this->input->post('recordID');

        if (empty($recordID)) {
            echo 'No items found';
            return;
        }

        $html = '';
        $this->db->select('ci.*, pt.pallet_name, pt.length, pt.width, cdl.location_name as delivery_location_name');
        $this->db->from('tbl_customer_inquiry_items ci');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = ci.pallet_type_id', 'left');
        $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = ci.delivery_location_id', 'left');
        $this->db->where('ci.inquiry_id', $recordID);
        $this->db->where('ci.status', 1);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $rowlist) {
                $html .= '
                <tr>
                    <td>' . $rowlist->pallet_name . ' (' . $rowlist->length . '×' . $rowlist->width . ')</td>
                    <td class="text-center">' . $rowlist->quantity . '</td>
                    <td>' . ($rowlist->comments ?: '-') . '</td>
                    <td>' . ($rowlist->delivery_location_name ?: '-') . '</td>
                    <td class="d-none">1</td>
                    <td class="d-none">' . $rowlist->pallet_type_id . '</td>
                    <td class="d-none hiddendetailid">' . $rowlist->idtbl_customer_inquiry_items . '</td>
                    <td class="d-none delivery-location-id">' . $rowlist->delivery_location_id . '</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-warning btn-sm btnEditItem mr-1" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm btnRemoveItem" title="Remove">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>';
            }
        } else {
            $html = '<tr><td colspan="8" class="text-center">No items found</td></tr>';
        }

        echo $html;
    }

    public function Customerinquiryjoblistedit() {
        $recordID = $this->input->post('recordID');
        $this->db->select('*');
        $this->db->from('tbl_customer_inquiry_items');
        $this->db->where('idtbl_customer_inquiry_items', $recordID);
        $this->db->where('status', 1);

        $respond = $this->db->get();

        if ($respond->num_rows() > 0) {
            $row = $respond->row();
            $obj = array(
                'id' => $row->idtbl_customer_inquiry_items,
                'quantity' => $row->quantity,
                'comments' => $row->comments,
                'inquiry_id' => $row->inquiry_id,
                'pallet_type_id' => $row->pallet_type_id,
                'delivery_location_id' => $row->delivery_location_id
            );
            echo json_encode($obj);
        } else {
            echo json_encode(array('error' => 'Item not found'));
        }
    }

    public function Customerinquiryviewjoblist() {
        $recordID = $this->input->post('recordID');

        if (empty($recordID)) {
            echo '<tr><td colspan="4" class="text-center">No items found</td></tr>';
            return;
        }

        $html = '';
        $this->db->select('ci.*, pt.pallet_name, pt.length, pt.width, cdl.location_name as delivery_location_name');
        $this->db->from('tbl_customer_inquiry_items ci');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = ci.pallet_type_id', 'left');
        $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = ci.delivery_location_id', 'left');
        $this->db->where('ci.inquiry_id', $recordID);
        $this->db->where('ci.status', 1);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $rowlist) {
                $html .= '
                <tr>
                    <td>' . $rowlist->pallet_name . ' (' . $rowlist->length . '×' . $rowlist->width . ')</td>
                    <td class="text-center"><span class="badge badge-primary">' . $rowlist->quantity . '</span></td>
                    <td>' . ($rowlist->comments ?: '-') . '</td>
                    <td>' . ($rowlist->delivery_location_name ?: '-') . '</td>
                </tr>';
            }
        } else {
            $html = '<tr><td colspan="4" class="text-center">No items found</td></tr>';
        }

        echo $html;
    }

    public function get_approved_inquiry_items($customer_id) {
        $this->db->select('DISTINCT pt.idtbl_pallet_types as pallet_id, 
                          CONCAT(pt.pallet_name, " (", pt.length, "×", pt.width, ")") as item_name',
                          FALSE);
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->join('tbl_customer_inquiry_items cii', 'cii.inquiry_id = ci.idtbl_customer_inquiry');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = cii.pallet_type_id');
        $this->db->where('ci.customer_id', $customer_id);
        $this->db->where('ci.status', 2);
        $this->db->where('cii.status', 1);
        $this->db->where('pt.status', 1);
        $this->db->order_by('pt.pallet_name', 'asc');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    public function GetApprovedInquiriesByCustomer($customer_id) {
        $this->db->select('ci.idtbl_customer_inquiry, ci.inquiry_no, ci.inquiry_date');
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->where('ci.customer_id', $customer_id);
        $this->db->where('ci.status', 2);
        $this->db->where('ci.status !=', 7);
        $this->db->order_by('ci.inquiry_date', 'DESC');
        return $this->db->get()->result();
    }
    
    
    
    private function get_action_buttons($inquiry_id, $status) {
        $buttons = '<div class="btn-group" role="group">';
        
        // View button always shown
        $buttons .= '<button type="button" class="btn btn-info btn-sm btnView" 
                    data-id="' . $inquiry_id . '" title="View Details">
                    <i class="fas fa-eye"></i></button>';
        
        // Edit button for pending and approved (not quoted)
        if (in_array($status, [1, 2])) {
            $buttons .= '<button type="button" class="btn btn-warning btn-sm btnEdit ml-1" 
                        data-id="' . $inquiry_id . '" title="Edit">
                        <i class="fas fa-edit"></i></button>';
        }
        
        // Approve/Unapprove button for pending/approved
        if (in_array($status, [1, 2])) {
            $approve_text = ($status == 2) ? 'Unapprove' : 'Approve';
            $approve_class = ($status == 2) ? 'btn-warning' : 'btn-success';
            $buttons .= '<button type="button" class="btn ' . $approve_class . ' btn-sm btnApprove ml-1" 
                        data-id="' . $inquiry_id . '" title="' . $approve_text . '">
                        <i class="fas fa-check"></i></button>';
        }
        
        // Status change dropdown for other statuses
        if ($status != 7) {
            $buttons .= '
            <div class="btn-group ml-1" role="group">
                <button type="button" class="btn btn-primary btn-sm dropdown-toggle" 
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-cogs"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item btnStatus" href="#" data-id="' . $inquiry_id . '" data-status="3">Processing</a>
                    <a class="dropdown-item btnStatus" href="#" data-id="' . $inquiry_id . '" data-status="4">Dispatched</a>
                    <a class="dropdown-item btnStatus" href="#" data-id="' . $inquiry_id . '" data-status="5">Completed</a>
                    <a class="dropdown-item btnStatus" href="#" data-id="' . $inquiry_id . '" data-status="6">Cancel</a>
                </div>
            </div>';
        }
        
        // Delete button
        if ($status != 7) {
            $buttons .= '<button type="button" class="btn btn-danger btn-sm btnDelete ml-1" 
                        data-id="' . $inquiry_id . '" title="Delete">
                        <i class="fas fa-trash"></i></button>';
        }
        
        $buttons .= '</div>';
        return $buttons;
    }
    
 

}