<?php

class Cusprofileinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }


    // Add this method to the model
public function GetRecordDetails($type, $id) {
    try {
        $data = array();
        
        switch ($type) {
            case 'location':
                $this->db->select('*');
                $this->db->from('tbl_customer_delivery_locations');
                $this->db->where('id', $id);
                $data = $this->db->get()->row();
                break;
                
            case 'inquiry':
                $this->db->select('cim.*, cm.customer_name, cm.customer_code');
                $this->db->from('tbl_customer_inquiry_master cim');
                $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = cim.customer_id');
                $this->db->where('cim.idtbl_customer_inquiry', $id);
                $data = $this->db->get()->row();
                break;
                
            case 'quotation':
                $this->db->select('q.*, cm.customer_name, cm.customer_code');
                $this->db->from('tbl_quotation q');
                $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = q.customer_id');
                $this->db->where('q.idtbl_quotation', $id);
                $data = $this->db->get()->row();
                break;
                
            case 'order':
                $this->db->select('po.*, cm.customer_name, cm.customer_code');
                $this->db->from('tbl_delivery_porder po');
                $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = po.tbl_customer_idtbl_customer');
                $this->db->where('po.idtbl_delivery_porder', $id);
                $data = $this->db->get()->row();
                break;
                
            case 'dispatch':
                $this->db->select('dm.*, cm.customer_name, cm.customer_code');
                $this->db->from('tbl_dispatch_master dm');
                $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id');
                $this->db->where('dm.idtbl_dispatch_master', $id);
                $data = $this->db->get()->row();
                break;
                
            case 'invoice':
                $this->db->select('im.*, cm.customer_name, cm.customer_code');
                $this->db->from('tbl_invoice_master im');
                $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = im.customer_id');
                $this->db->where('im.idtbl_invoice_master', $id);
                $data = $this->db->get()->row();
                break;
                
            default:
                throw new Exception('Invalid record type');
        }
        
        if (!$data) {
            throw new Exception('Record not found');
        }
        
        return array(
            'success' => true,
            'data' => $data
        );
        
    } catch (Exception $e) {
        return array(
            'success' => false,
            'message' => $e->getMessage()
        );
    }
}
    // In Cusprofileinfo.php model, update GetDataDetails function:

public function GetDataDetails($type, $id) {
    try {
        log_message('debug', 'GetDataDetails called with type: ' . $type . ', id: ' . $id);
        
        if (empty($type) || empty($id)) {
            throw new Exception('Type and ID are required! Received type: ' . $type . ', id: ' . $id);
        }
        
        switch ($type) {
            case 'location':
                return $this->GetLocationDetails($id);
            case 'inquiry':
                return $this->GetInquiryDetails($id);
            case 'quotation':
                return $this->GetQuotationDetails($id);
            case 'order':
                return $this->GetOrderDetails($id);
            case 'dispatch':
                return $this->GetDispatchDetails($id);
            case 'invoice':
                return $this->GetInvoiceDetails($id);
            case 'transaction':
                return $this->GetTransactionDetails($id);
            default:
                throw new Exception('Invalid data type: ' . $type);
        }
    } catch (Exception $e) {
        log_message('error', 'GetDataDetails Error: ' . $e->getMessage());
        return array(
            'success' => false,
            'message' => $e->getMessage()
        );
    }
}

// Also update each individual function to handle string IDs:

private function GetLocationDetails($id) {
    $this->db->select('*');
    $this->db->from('tbl_customer_delivery_locations');
    $this->db->where('id', (int)$id); // Cast to int
    $location = $this->db->get()->row();
    
    if (!$location) {
        throw new Exception('Location not found with ID: ' . $id);
    }
    
    return array(
        'success' => true,
        'data' => array(
            'id' => $location->id,
            'location_name' => $location->location_name,
            'address' => $location->address,
            'contact_person' => $location->contact_person,
            'contact_phone' => $location->contact_phone,
            'is_default' => $location->is_default,
            'status' => $location->status,
            'insertdatetime' => $location->insertdatetime
        )
    );
}

    // ==================================================
    // PROFILE PICTURE FUNCTIONS - SIMPLIFIED VERSION
    // ==================================================
    
    public function GetProfilePicture($customer_id) {
        $this->db->select('*');
        $this->db->from('tbl_customer_profile_pictures');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('is_active', 1);
        $this->db->order_by('uploaded_at', 'DESC');
        $this->db->limit(1);
        return $this->db->get()->row();
    }
    
    public function GetProfilePicturesHistory($customer_id, $limit = 10) {
        $this->db->select('*');
        $this->db->from('tbl_customer_profile_pictures');
        $this->db->where('customer_id', $customer_id);
        $this->db->order_by('uploaded_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
    
    public function UploadProfilePicture($customer_id, $file_data) {
        try {
            // Simple file upload without GD library
            $upload_path = FCPATH . 'uploads/customers/' . $customer_id . '/';
            
            // Create directory if not exists
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            
            // Generate unique filename
            $file_extension = pathinfo($file_data['file_name'], PATHINFO_EXTENSION);
            $unique_filename = 'profile_' . time() . '_' . uniqid() . '.' . $file_extension;
            $destination = $upload_path . $unique_filename;
            
            // Move uploaded file
            if (!move_uploaded_file($file_data['tmp_name'], $destination)) {
                throw new Exception('Failed to move uploaded file');
            }
            
            // Get image info
            $image_info = @getimagesize($destination);
            if (!$image_info) {
                @unlink($destination);
                throw new Exception('Invalid image file');
            }
            
            $width = $image_info[0];
            $height = $image_info[1];
            
            // Create simple thumbnails using copy (no GD required)
            $thumbnail_path = $upload_path . 'thumbnail_' . $unique_filename;
            $small_path = $upload_path . 'small_' . $unique_filename;
            
            // For now, just copy the original as thumbnails
            // Later you can add GD if available
            copy($destination, $thumbnail_path);
            copy($destination, $small_path);
            
            // First, deactivate all existing profile pictures for this customer
            $this->db->where('customer_id', $customer_id);
            $this->db->update('tbl_customer_profile_pictures', array('is_active' => 0));
            
            // Insert new profile picture record
            $picture_data = array(
                'customer_id' => $customer_id,
                'profile_picture' => 'uploads/customers/' . $customer_id . '/' . $unique_filename,
                'profile_picture_thumbnail' => 'uploads/customers/' . $customer_id . '/thumbnail_' . $unique_filename,
                'profile_picture_small' => 'uploads/customers/' . $customer_id . '/small_' . $unique_filename,
                'original_filename' => $file_data['file_name'],
                'file_size' => $file_data['file_size'],
                'file_type' => $file_data['file_type'],
                'width' => $width,
                'height' => $height,
                'is_active' => 1,
                'uploaded_by' => $this->session->userdata('user_id') ? $this->session->userdata('user_id') : 1,
                'uploaded_at' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('tbl_customer_profile_pictures', $picture_data);
            $picture_id = $this->db->insert_id();
            
            // Get the inserted record
            $this->db->where('id', $picture_id);
            $picture = $this->db->get('tbl_customer_profile_pictures')->row();
            
            return array(
                'success' => true,
                'message' => 'Profile picture uploaded successfully!',
                'picture' => $picture
            );
            
        } catch (Exception $e) {
            // Clean up if error
            if (isset($destination) && file_exists($destination)) {
                @unlink($destination);
            }
            if (isset($thumbnail_path) && file_exists($thumbnail_path)) {
                @unlink($thumbnail_path);
            }
            if (isset($small_path) && file_exists($small_path)) {
                @unlink($small_path);
            }
            
            return array(
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            );
        }
    }
    
    public function DeleteProfilePicture($picture_id, $customer_id) {
        try {
            // Get picture details
            $this->db->where('id', $picture_id);
            $this->db->where('customer_id', $customer_id);
            $picture = $this->db->get('tbl_customer_profile_pictures')->row();
            
            if (!$picture) {
                throw new Exception('Picture not found!');
            }
            
            // Delete files
            if ($picture->profile_picture && file_exists(FCPATH . $picture->profile_picture)) {
                @unlink(FCPATH . $picture->profile_picture);
            }
            if ($picture->profile_picture_thumbnail && file_exists(FCPATH . $picture->profile_picture_thumbnail)) {
                @unlink(FCPATH . $picture->profile_picture_thumbnail);
            }
            if ($picture->profile_picture_small && file_exists(FCPATH . $picture->profile_picture_small)) {
                @unlink(FCPATH . $picture->profile_picture_small);
            }
            
            // Delete database record
            $this->db->where('id', $picture_id);
            $this->db->where('customer_id', $customer_id);
            $this->db->delete('tbl_customer_profile_pictures');
            
            // If this was the active picture, set another one as active
            if ($picture->is_active == 1) {
                $this->SetLatestPictureAsActive($customer_id);
            }
            
            return array(
                'success' => true,
                'message' => 'Profile picture deleted successfully!'
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage()
            );
        }
    }
    
    public function SetProfilePictureAsActive($picture_id, $customer_id) {
        try {
            // First, deactivate all pictures for this customer
            $this->db->where('customer_id', $customer_id);
            $this->db->update('tbl_customer_profile_pictures', array('is_active' => 0));
            
            // Then activate the selected picture
            $this->db->where('id', $picture_id);
            $this->db->where('customer_id', $customer_id);
            $this->db->update('tbl_customer_profile_pictures', array('is_active' => 1));
            
            if ($this->db->affected_rows() > 0) {
                return array(
                    'success' => true,
                    'message' => 'Profile picture set as active!'
                );
            } else {
                throw new Exception('Picture not found!');
            }
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Set active failed: ' . $e->getMessage()
            );
        }
    }
    
    private function SetLatestPictureAsActive($customer_id) {
        // Get the latest picture for this customer
        $this->db->where('customer_id', $customer_id);
        $this->db->order_by('uploaded_at', 'DESC');
        $this->db->limit(1);
        $latest_picture = $this->db->get('tbl_customer_profile_pictures')->row();
        
        if ($latest_picture) {
            $this->db->where('id', $latest_picture->id);
            $this->db->update('tbl_customer_profile_pictures', array('is_active' => 1));
        }
    }
    


    
    // ==================================================
    // DEBUG FUNCTION - Check upload directory
    // ==================================================
    
    public function CheckUploadDirectory($customer_id) {
        $upload_path = FCPATH . 'uploads/customers/' . $customer_id . '/';
        
        $result = array(
            'upload_path' => $upload_path,
            'exists' => is_dir($upload_path),
            'writable' => is_writable($upload_path),
            'permissions' => substr(sprintf('%o', fileperms($upload_path)), -4)
        );
        
        return $result;
    }
    
    // ==================================================
    // CUSTOMER LIST FOR DATATABLE
    // ==================================================
    
    public function GetCustomerListDataTable($start, $length, $search_value = '') {
        try {
            // Count total records
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_customer_master');
            $this->db->where('status IN (1,2)');
            $total_records = $this->db->get()->row()->total;
            
            // Main query with search
            $this->db->select("
                cm.*,
                (SELECT COUNT(*) FROM tbl_customer_inquiry_master WHERE customer_id = cm.idtbl_customer_master AND status != 7) as total_inquiries,
                (SELECT COUNT(*) FROM tbl_quotation WHERE customer_id = cm.idtbl_customer_master AND status != 3) as total_quotations,
                (SELECT COUNT(*) FROM tbl_delivery_porder WHERE tbl_customer_idtbl_customer = cm.idtbl_customer_master AND status != 7) as total_delivery_orders,
                (SELECT COUNT(*) FROM tbl_dispatch_master WHERE customer_id = cm.idtbl_customer_master AND delete_status = 0 AND status != 6) as total_dispatches,
                (SELECT COUNT(*) FROM tbl_invoice_master WHERE customer_id = cm.idtbl_customer_master AND invoice_status != 3) as total_invoices,
                DATE_FORMAT(cm.insertdatetime, '%d %b %Y') as insertdate
            ");
            $this->db->from('tbl_customer_master cm');
            $this->db->where('cm.status IN (1,2)');
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('cm.customer_name', $search_value);
                $this->db->or_like('cm.customer_code', $search_value);
                $this->db->or_like('cm.contact_person', $search_value);
                $this->db->or_like('cm.phone', $search_value);
                $this->db->or_like('cm.address', $search_value);
                $this->db->group_end();
            }
            
            // Get filtered count
            $filtered_query = $this->db->get_compiled_select();
            $filtered_records = $this->db->query("SELECT COUNT(*) as total FROM ($filtered_query) as filtered")->row()->total;
            
            // Get data with limit
            $this->db->select("
                cm.*,
                (SELECT COUNT(*) FROM tbl_customer_inquiry_master WHERE customer_id = cm.idtbl_customer_master AND status != 7) as total_inquiries,
                (SELECT COUNT(*) FROM tbl_quotation WHERE customer_id = cm.idtbl_customer_master AND status != 3) as total_quotations,
                (SELECT COUNT(*) FROM tbl_delivery_porder WHERE tbl_customer_idtbl_customer = cm.idtbl_customer_master AND status != 7) as total_delivery_orders,
                (SELECT COUNT(*) FROM tbl_dispatch_master WHERE customer_id = cm.idtbl_customer_master AND delete_status = 0 AND status != 6) as total_dispatches,
                (SELECT COUNT(*) FROM tbl_invoice_master WHERE customer_id = cm.idtbl_customer_master AND invoice_status != 3) as total_invoices,
                DATE_FORMAT(cm.insertdatetime, '%d %b %Y') as insertdate
            ");
            $this->db->from('tbl_customer_master cm');
            $this->db->where('cm.status IN (1,2)');
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('cm.customer_name', $search_value);
                $this->db->or_like('cm.customer_code', $search_value);
                $this->db->or_like('cm.contact_person', $search_value);
                $this->db->or_like('cm.phone', $search_value);
                $this->db->or_like('cm.address', $search_value);
                $this->db->group_end();
            }
            
            $this->db->order_by('cm.customer_name', 'ASC');
            $this->db->limit($length, $start);
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data for DataTables
            $formatted_data = [];
            foreach ($data as $row) {
                $status_badge = '';
                if ($row['status'] == 1) {
                    $status_badge = '<span class="badge badge-success">Active</span>';
                } elseif ($row['status'] == 2) {
                    $status_badge = '<span class="badge badge-warning">Inactive</span>';
                } else {
                    $status_badge = '<span class="badge badge-secondary">' . $row['status'] . '</span>';
                }
                
                $formatted_data[] = [
                    'idtbl_customer_master' => $row['idtbl_customer_master'],
                    'customer_code' => $row['customer_code'],
                    'customer_name' => $row['customer_name'],
                    'contact_person' => $row['contact_person'] ?: '-',
                    'phone' => $row['phone'] ?: '-',
                    'address' => $row['address'] ?: '-',
                    'total_inquiries' => $row['total_inquiries'],
                    'total_quotations' => $row['total_quotations'],
                    'total_delivery_orders' => $row['total_delivery_orders'],
                    'total_dispatches' => $row['total_dispatches'],
                    'total_invoices' => $row['total_invoices'],
                    'status' => $row['status'],
                    'status_label' => $status_badge,
                    'insertdatetime' => $row['insertdate']
                ];
            }
            
            return [
                'total_records' => intval($total_records),
                'total_filtered' => intval($filtered_records),
                'data' => $formatted_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerListDataTable Error: ' . $e->getMessage());
            return [
                'total_records' => 0,
                'total_filtered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }
    
    // ==================================================
    // GET CUSTOMER DETAILS
    // ==================================================
    
    public function GetCustomerDetails($customer_id) {
        $this->db->select('*');
        $this->db->from('tbl_customer_master');
        $this->db->where('idtbl_customer_master', $customer_id);
        $query = $this->db->get();
        return $query->row();
    }
    
    // ==================================================
    // RECENT ACTIVITY FUNCTION
    // ==================================================
    
    public function GetCustomerRecentActivity($customer_id, $limit = 10) {
        try {
            $activities = array();
            
            // Get recent inquiries
            $this->db->select("
                cim.idtbl_customer_inquiry as id,
                'inquiry' as type,
                cim.inquiry_no as reference_no,
                cim.inquiry_date as activity_date,
                cim.status,
                cim.insertdatetime,
                CONCAT('Inquiry created: ', cim.inquiry_no) as description
            ");
            $this->db->from('tbl_customer_inquiry_master cim');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = cim.customer_id');
            $this->db->where('cim.customer_id', $customer_id);
            $this->db->where('cim.status !=', 7);
            $this->db->order_by('cim.insertdatetime', 'DESC');
            $this->db->limit($limit);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $row) {
                    $activities[] = $row;
                }
            }
            
            // Get recent quotations
            $this->db->select("
                q.idtbl_quotation as id,
                'quotation' as type,
                q.quotation_no as reference_no,
                q.quotation_date as activity_date,
                q.status,
                q.insertdatetime,
                CONCAT('Quotation created: ', q.quotation_no) as description
            ");
            $this->db->from('tbl_quotation q');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = q.customer_id');
            $this->db->where('q.customer_id', $customer_id);
            $this->db->where('q.status !=', 3);
            $this->db->order_by('q.insertdatetime', 'DESC');
            $this->db->limit($limit);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $row) {
                    $activities[] = $row;
                }
            }
            
            // Get recent purchase orders
            $this->db->select("
                po.idtbl_delivery_porder as id,
                'order' as type,
                po.podate as activity_date,
                po.status,
                po.insertdatetime,
                CONCAT('Delivery Order created') as description
            ");
            $this->db->from('tbl_delivery_porder po');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = po.tbl_customer_idtbl_customer');
            $this->db->where('po.tbl_customer_idtbl_customer', $customer_id);
            $this->db->where('po.status !=', 7);
            $this->db->order_by('po.insertdatetime', 'DESC');
            $this->db->limit($limit);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $row) {
                    $activities[] = $row;
                }
            }
            
            // Get recent dispatches
            $this->db->select("
                dm.idtbl_dispatch_master as id,
                'dispatch' as type,
                dm.dispatch_no as reference_no,
                dm.dispatch_date as activity_date,
                dm.status,
                dm.insertdatetime,
                CONCAT('Dispatch: ', dm.dispatch_no) as description
            ");
            $this->db->from('tbl_dispatch_master dm');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id');
            $this->db->where('dm.customer_id', $customer_id);
            $this->db->where('dm.delete_status', 0);
            $this->db->where('dm.status IN (2,3,4,5)');
            $this->db->order_by('dm.insertdatetime', 'DESC');
            $this->db->limit($limit);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $row) {
                    $activities[] = $row;
                }
            }
            
            // Get recent invoices
            $this->db->select("
                i.idtbl_invoice_master as id,
                'invoice' as type,
                i.invoice_no as reference_no,
                i.invoice_date as activity_date,
                i.payment_status as status,
                i.insertdatetime,
                CONCAT('Invoice: ', i.invoice_no) as description
            ");
            $this->db->from('tbl_invoice_master i');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = i.customer_id');
            $this->db->where('i.customer_id', $customer_id);
            $this->db->where('i.invoice_status !=', 3);
            $this->db->order_by('i.insertdatetime', 'DESC');
            $this->db->limit($limit);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $row) {
                    $activities[] = $row;
                }
            }
            
            // Sort all activities by date (newest first)
            usort($activities, function($a, $b) {
                return strtotime($b['insertdatetime']) - strtotime($a['insertdatetime']);
            });
            
            // Limit to requested number
            $activities = array_slice($activities, 0, $limit);
            
            // Format activities
            $formatted_activities = array();
            foreach ($activities as $activity) {
                $formatted_activity = array(
                    'id' => $activity['id'],
                    'type' => $activity['type'],
                    'reference_no' => isset($activity['reference_no']) ? $activity['reference_no'] : '',
                    'description' => $activity['description'],
                    'status' => $activity['status'],
                    'time_ago' => $this->getTimeAgo($activity['insertdatetime']),
                    'formatted_date' => date('d M Y H:i', strtotime($activity['insertdatetime'])),
                    'icon' => $this->getActivityIcon($activity['type']),
                    'color' => $this->getActivityColor($activity['type'])
                );
                $formatted_activities[] = $formatted_activity;
            }
            
            return array(
                'success' => true,
                'data' => $formatted_activities
            );
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerRecentActivity Error: ' . $e->getMessage());
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => []
            );
        }
    }
    
    private function getTimeAgo($datetime) {
        $time = strtotime($datetime);
        $time_difference = time() - $time;
        
        if ($time_difference < 60) {
            return 'just now';
        } elseif ($time_difference < 3600) {
            $minutes = round($time_difference / 60);
            return $minutes . ' min ago';
        } elseif ($time_difference < 86400) {
            $hours = round($time_difference / 3600);
            return $hours . ' hours ago';
        } elseif ($time_difference < 604800) {
            $days = round($time_difference / 86400);
            return $days . ' days ago';
        } else {
            return date('d M Y', $time);
        }
    }
    
    private function getActivityIcon($type) {
        $icons = array(
            'inquiry' => 'fa-question-circle',
            'quotation' => 'fa-file-invoice-dollar',
            'order' => 'fa-shopping-cart',
            'dispatch' => 'fa-truck',
            'invoice' => 'fa-file-invoice'
        );
        return isset($icons[$type]) ? $icons[$type] : 'fa-bell';
    }
    
    private function getActivityColor($type) {
        $colors = array(
            'inquiry' => 'text-primary',
            'quotation' => 'text-info',
            'order' => 'text-warning',
            'dispatch' => 'text-success',
            'invoice' => 'text-purple'
        );
        return isset($colors[$type]) ? $colors[$type] : 'text-secondary';
    }
    
    // ==================================================
    // CUSTOMER PROFILE DATA
    // ==================================================
    
    public function GetCustomerProfileData($customer_id) {
        try {
            $data = array();
            
            // Get basic customer info
            $this->db->select('*');
            $this->db->from('tbl_customer_master');
            $this->db->where('idtbl_customer_master', $customer_id);
            $customer = $this->db->get()->row();
            
            if (!$customer) {
                throw new Exception('Customer not found!');
            }
            
            $data['customer'] = $customer;
            $data['summary'] = $this->GetCustomerSummary($customer_id);
            
            return array(
                'success' => true,
                'data' => $data
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    private function GetCustomerSummary($customer_id) {
        $summary = array();
        
        // Total Inquiries
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_customer_inquiry_master');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('status !=', 7);
        $result = $this->db->get()->row();
        $summary['total_inquiries'] = $result ? $result->total : 0;
        
        // Total Quotations
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_quotation');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('status !=', 3);
        $result = $this->db->get()->row();
        $summary['total_quotations'] = $result ? $result->total : 0;
        
        // Total Orders (Delivery Orders)
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_delivery_porder');
        $this->db->where('tbl_customer_idtbl_customer', $customer_id);
        $this->db->where('status !=', 7);
        $result = $this->db->get()->row();
        $summary['total_orders'] = $result ? $result->total : 0;
        
        // Total Dispatches
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_dispatch_master');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('delete_status', 0);
        $this->db->where('status !=', 6);
        $result = $this->db->get()->row();
        $summary['total_dispatches'] = $result ? $result->total : 0;
        
        // Total Invoices
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_invoice_master');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('invoice_status !=', 3);
        $result = $this->db->get()->row();
        $summary['total_invoices'] = $result ? $result->total : 0;
        
        // Outstanding Amount
        $this->db->select('
            SUM(net_amount) as total_amount,
            COALESCE((SELECT SUM(payment_amount) 
                     FROM tbl_disinvoice_payment dp 
                     JOIN tbl_invoice_master im ON im.idtbl_invoice_master = dp.disinvoice_id
                     WHERE im.customer_id = tbl_invoice_master.customer_id AND dp.status = 1), 0) as total_paid
        ');
        $this->db->from('tbl_invoice_master');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('invoice_status !=', 3);
        $result = $this->db->get()->row();
        $total_invoices = $result ? $result->total_amount : 0;
        $total_paid = $result ? $result->total_paid : 0;
        $summary['outstanding_amount'] = $total_invoices - $total_paid;
        
        return $summary;
    }
    
    // ==================================================
    // DATATABLE FUNCTIONS
    // ==================================================
    
    public function GetCustomerDeliveryLocationsDataTable($customer_id, $start, $length, $search_value = '') {
        try {
            // Count total records
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_customer_delivery_locations');
            $this->db->where('customer_id', $customer_id);
            $this->db->where('status', 1);
            $total_records = $this->db->get()->row()->total;
            
            // Main query with search
            $this->db->select('*');
            $this->db->from('tbl_customer_delivery_locations');
            $this->db->where('customer_id', $customer_id);
            $this->db->where('status', 1);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('location_name', $search_value);
                $this->db->or_like('address', $search_value);
                $this->db->or_like('city', $search_value);
                $this->db->group_end();
            }
            
            // Get filtered count
            $filtered_query = $this->db->get_compiled_select();
            $filtered_records = $this->db->query("SELECT COUNT(*) as total FROM ($filtered_query) as filtered")->row()->total;
            
            // Get data with limit
            $this->db->select('*');
            $this->db->from('tbl_customer_delivery_locations');
            $this->db->where('customer_id', $customer_id);
            $this->db->where('status', 1);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('location_name', $search_value);
                $this->db->or_like('address', $search_value);
                $this->db->or_like('city', $search_value);
                $this->db->group_end();
            }
            
            $this->db->order_by('is_default', 'DESC');
            $this->db->order_by('location_name', 'ASC');
            $this->db->limit($length, $start);
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data for DataTables
            $formatted_data = [];
            foreach ($data as $index => $row) {
                $formatted_data[] = [
                    'DT_RowIndex' => $start + $index + 1,
                    'location_name' => $row['location_name'],
                    'address' => $row['address'] ?? '-',
                    'city' => $row['city'] ?? '-',
                    'contact_person' => $row['contact_person'] ?? '-',
                    'contact_phone' => $row['contact_phone'] ?? '-',
                    'status_badge' => $row['status'] == 1 ? 
                        '<span class="badge badge-success">Active</span>' : 
                        '<span class="badge badge-secondary">Inactive</span>',
                    'default_badge' => $row['is_default'] == 1 ? 
                        '<span class="badge badge-primary"><i class="fas fa-check"></i> Default</span>' : '-',
                    'created_date' => date('d M Y', strtotime($row['insertdatetime'])),
                    'actions' => '<button class="btn btn-sm btn-outline-info view-location" data-id="' . $row['id'] . '" title="View"><i class="fas fa-eye"></i></button>'
                ];
            }
            
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => intval($total_records),
                'recordsFiltered' => intval($filtered_records),
                'data' => $formatted_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerDeliveryLocationsDataTable Error: ' . $e->getMessage());
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function GetCustomerInquiriesDataTable($customer_id, $start, $length, $search_value = '') {
        try {
            // Count total records
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_customer_inquiry_master');
            $this->db->where('customer_id', $customer_id);
            $this->db->where('status !=', 7);
            $total_records = $this->db->get()->row()->total;
            
            // Main query
            $this->db->select("
                cim.idtbl_customer_inquiry,
                cim.inquiry_no,
                DATE_FORMAT(cim.inquiry_date, '%d %b %Y') as inquiry_date,
                cim.status,
                cim.comments,
                DATE_FORMAT(cim.insertdatetime, '%d %b %Y %H:%i') as created_date,
                (SELECT COUNT(*) FROM tbl_customer_inquiry_items WHERE inquiry_id = cim.idtbl_customer_inquiry) as total_items
            ");
            
            $this->db->from('tbl_customer_inquiry_master cim');
            $this->db->where('cim.customer_id', $customer_id);
            $this->db->where('cim.status !=', 7);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('cim.inquiry_no', $search_value);
                $this->db->or_like('cim.comments', $search_value);
                $this->db->group_end();
            }
            
            // Get filtered count
            $filtered_query = $this->db->get_compiled_select();
            $filtered_records = $this->db->query("SELECT COUNT(*) as total FROM ($filtered_query) as filtered")->row()->total;
            
            // Get data with limit
            $this->db->select("
                cim.idtbl_customer_inquiry,
                cim.inquiry_no,
                DATE_FORMAT(cim.inquiry_date, '%d %b %Y') as inquiry_date,
                cim.status,
                cim.comments,
                DATE_FORMAT(cim.insertdatetime, '%d %b %Y %H:%i') as created_date,
                (SELECT COUNT(*) FROM tbl_customer_inquiry_items WHERE inquiry_id = cim.idtbl_customer_inquiry) as total_items
            ");
            
            $this->db->from('tbl_customer_inquiry_master cim');
            $this->db->where('cim.customer_id', $customer_id);
            $this->db->where('cim.status !=', 7);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('cim.inquiry_no', $search_value);
                $this->db->or_like('cim.comments', $search_value);
                $this->db->group_end();
            }
            
            $this->db->order_by('cim.inquiry_date', 'DESC');
            $this->db->limit($length, $start);
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data for DataTables
            $formatted_data = [];
            $status_labels = [
                1 => '<span class="badge badge-secondary">Pending</span>',
                2 => '<span class="badge badge-success">Approved</span>',
                3 => '<span class="badge badge-warning">Processing</span>',
                4 => '<span class="badge badge-primary">Dispatched</span>',
                5 => '<span class="badge badge-success">Completed</span>',
                6 => '<span class="badge badge-danger">Cancelled</span>',
                8 => '<span class="badge badge-info">Quoted</span>',
                9 => '<span class="badge badge-success">Delivered</span>'
            ];
            
            foreach ($data as $row) {
                $formatted_data[] = [
                    'inquiry_no' => $row['inquiry_no'],
                    'inquiry_date' => $row['inquiry_date'],
                    'items_badge' => '<span class="badge badge-info">' . $row['total_items'] . ' items</span>',
                    'status_badge' => isset($status_labels[$row['status']]) ? $status_labels[$row['status']] : '<span class="badge badge-secondary">Unknown</span>',
                    'comments_short' => $row['comments'] ? 
                        (strlen($row['comments']) > 50 ? substr($row['comments'], 0, 50) . '...' : $row['comments']) : '-',
                    'created_date' => $row['created_date'],
                    'actions' => '<a href="' . base_url() . 'inquiry/view/' . $row['idtbl_customer_inquiry'] . '" class="btn btn-sm btn-outline-info" title="View Inquiry"><i class="fas fa-eye"></i></a>'
                ];
            }
            
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => intval($total_records),
                'recordsFiltered' => intval($filtered_records),
                'data' => $formatted_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerInquiriesDataTable Error: ' . $e->getMessage());
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function GetCustomerQuotationsDataTable($customer_id, $start, $length, $search_value = '') {
        try {
            // Count total records
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_quotation q');
            $this->db->where('q.customer_id', $customer_id);
            $this->db->where('q.status !=', 3);
            $total_records = $this->db->get()->row()->total;
            
            // Main query
            $this->db->select("
                q.idtbl_quotation,
                q.quotation_no,
                DATE_FORMAT(q.quotation_date, '%d %b %Y') as quotation_date,
                DATE_FORMAT(q.valid_until, '%d %b %Y') as valid_until,
                q.total_amount,
                q.status,
                DATE_FORMAT(q.insertdatetime, '%d %b %Y %H:%i') as created_date,
                (SELECT COUNT(*) FROM tbl_quotation_items WHERE quotation_id = q.idtbl_quotation) as total_items
            ");
            
            $this->db->from('tbl_quotation q');
            $this->db->where('q.customer_id', $customer_id);
            $this->db->where('q.status !=', 3);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('q.quotation_no', $search_value);
                $this->db->or_like('q.notes', $search_value);
                $this->db->group_end();
            }
            
            // Get filtered count
            $filtered_query = $this->db->get_compiled_select();
            $filtered_records = $this->db->query("SELECT COUNT(*) as total FROM ($filtered_query) as filtered")->row()->total;
            
            // Get data with limit
            $this->db->select("
                q.idtbl_quotation,
                q.quotation_no,
                DATE_FORMAT(q.quotation_date, '%d %b %Y') as quotation_date,
                DATE_FORMAT(q.valid_until, '%d %b %Y') as valid_until,
                q.total_amount,
                q.status,
                DATE_FORMAT(q.insertdatetime, '%d %b %Y %H:%i') as created_date,
                (SELECT COUNT(*) FROM tbl_quotation_items WHERE quotation_id = q.idtbl_quotation) as total_items
            ");
            
            $this->db->from('tbl_quotation q');
            $this->db->where('q.customer_id', $customer_id);
            $this->db->where('q.status !=', 3);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('q.quotation_no', $search_value);
                $this->db->or_like('q.notes', $search_value);
                $this->db->group_end();
            }
            
            $this->db->order_by('q.quotation_date', 'DESC');
            $this->db->limit($length, $start);
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data for DataTables
            $formatted_data = [];
            $status_labels = [
                1 => '<span class="badge badge-secondary">Draft</span>',
                2 => '<span class="badge badge-success">Confirmed</span>',
                3 => '<span class="badge badge-danger">Cancelled</span>'
            ];
            
            foreach ($data as $row) {
                $formatted_data[] = [
                    'quotation_no' => $row['quotation_no'],
                    'quotation_date' => $row['quotation_date'],
                    'valid_until_fmt' => $row['valid_until'] ? $row['valid_until'] : 'Not set',
                    'items_badge' => '<span class="badge badge-info">' . $row['total_items'] . ' items</span>',
                    'total_amount_fmt' => 'LKR ' . number_format($row['total_amount'], 2),
                    'status_badge' => isset($status_labels[$row['status']]) ? $status_labels[$row['status']] : '<span class="badge badge-secondary">Unknown</span>',
                    'created_date' => $row['created_date'],
                    'actions' => '<a href="' . base_url() . 'quotation/view/' . $row['idtbl_quotation'] . '" class="btn btn-sm btn-outline-info" title="View Quotation"><i class="fas fa-eye"></i></a>'
                ];
            }
            
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => intval($total_records),
                'recordsFiltered' => intval($filtered_records),
                'data' => $formatted_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerQuotationsDataTable Error: ' . $e->getMessage());
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function GetCustomerOrdersDataTable($customer_id, $start, $length, $search_value = '') {
        try {
            // Count total records
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_delivery_porder po');
            $this->db->where('po.tbl_customer_idtbl_customer', $customer_id);
            $this->db->where('po.status !=', 7);
            $total_records = $this->db->get()->row()->total;
            
            // Main query
            $this->db->select("
                po.idtbl_delivery_porder,
                po.podate as order_date,
                po.status,
                po.remarks,
                DATE_FORMAT(po.insertdatetime, '%d %b %Y %H:%i') as created_date,
                (SELECT COUNT(*) FROM tbl_delivery_porder_detail WHERE tbl_delivery_porder_idtbl_delivery_porder = po.idtbl_delivery_porder) as total_items,
                (SELECT SUM(quantity) FROM tbl_delivery_porder_detail WHERE tbl_delivery_porder_idtbl_delivery_porder = po.idtbl_delivery_porder) as total_quantity
            ");
            
            $this->db->from('tbl_delivery_porder po');
            $this->db->where('po.tbl_customer_idtbl_customer', $customer_id);
            $this->db->where('po.status !=', 7);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('po.remarks', $search_value);
                $this->db->group_end();
            }
            
            // Get filtered count
            $filtered_query = $this->db->get_compiled_select();
            $filtered_records = $this->db->query("SELECT COUNT(*) as total FROM ($filtered_query) as filtered")->row()->total;
            
            // Get data with limit
            $this->db->select("
                po.idtbl_delivery_porder,
                po.podate as order_date,
                po.status,
                po.remarks,
                DATE_FORMAT(po.insertdatetime, '%d %b %Y %H:%i') as created_date,
                (SELECT COUNT(*) FROM tbl_delivery_porder_detail WHERE tbl_delivery_porder_idtbl_delivery_porder = po.idtbl_delivery_porder) as total_items,
                (SELECT SUM(quantity) FROM tbl_delivery_porder_detail WHERE tbl_delivery_porder_idtbl_delivery_porder = po.idtbl_delivery_porder) as total_quantity
            ");
            
            $this->db->from('tbl_delivery_porder po');
            $this->db->where('po.tbl_customer_idtbl_customer', $customer_id);
            $this->db->where('po.status !=', 7);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('po.remarks', $search_value);
                $this->db->group_end();
            }
            
            $this->db->order_by('po.podate', 'DESC');
            $this->db->limit($length, $start);
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data for DataTables
            $formatted_data = [];
            $status_labels = [
                1 => '<span class="badge badge-primary">Active</span>',
                2 => '<span class="badge badge-secondary">Inactive</span>',
                3 => '<span class="badge badge-warning">Processing</span>',
                4 => '<span class="badge badge-info">Dispatched</span>',
                5 => '<span class="badge badge-success">Completed</span>',
                6 => '<span class="badge badge-danger">Cancelled</span>'
            ];
            
            foreach ($data as $row) {
                $formatted_data[] = [
                    'po_no' => 'DO-' . str_pad($row['idtbl_delivery_porder'], 6, '0', STR_PAD_LEFT),
                    'po_date' => date('d M Y', strtotime($row['order_date'])),
                    'items_badge' => '<span class="badge badge-info">' . $row['total_items'] . ' items</span>',
                    'quantity_badge' => '<span class="badge badge-warning">' . $row['total_quantity'] . ' qty</span>',
                    'status_badge' => isset($status_labels[$row['status']]) ? $status_labels[$row['status']] : '<span class="badge badge-secondary">Unknown</span>',
                    'remarks_short' => $row['remarks'] ? 
                        (strlen($row['remarks']) > 50 ? substr($row['remarks'], 0, 50) . '...' : $row['remarks']) : '-',
                    'created_date' => $row['created_date'],
                    'actions' => '<a href="' . base_url() . 'delivery_order/view/' . $row['idtbl_delivery_porder'] . '" class="btn btn-sm btn-outline-info" title="View Order"><i class="fas fa-eye"></i></a>'
                ];
            }
            
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => intval($total_records),
                'recordsFiltered' => intval($filtered_records),
                'data' => $formatted_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerOrdersDataTable Error: ' . $e->getMessage());
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function GetCustomerDispatchesDataTable($customer_id, $start, $length, $search_value = '') {
        try {
            // Count total records
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_dispatch_master dm');
            $this->db->where('dm.customer_id', $customer_id);
            $this->db->where('dm.delete_status', 0);
            $this->db->where('dm.status !=', 6);
            $total_records = $this->db->get()->row()->total;
            
            // Main query
            $this->db->select("
                dm.idtbl_dispatch_master,
                dm.dispatch_no,
                DATE_FORMAT(dm.dispatch_date, '%d %b %Y') as dispatch_date,
                dm.vehicle_no,
                dm.driver_name,
                dm.total_pallets,
                dm.total_qty,
                dm.status,
                dm.remarks,
                DATE_FORMAT(dm.insertdatetime, '%d %b %Y %H:%i') as created_date
            ");
            
            $this->db->from('tbl_dispatch_master dm');
            $this->db->where('dm.customer_id', $customer_id);
            $this->db->where('dm.delete_status', 0);
            $this->db->where('dm.status !=', 6);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('dm.dispatch_no', $search_value);
                $this->db->or_like('dm.vehicle_no', $search_value);
                $this->db->or_like('dm.driver_name', $search_value);
                $this->db->or_like('dm.remarks', $search_value);
                $this->db->group_end();
            }
            
            // Get filtered count
            $filtered_query = $this->db->get_compiled_select();
            $filtered_records = $this->db->query("SELECT COUNT(*) as total FROM ($filtered_query) as filtered")->row()->total;
            
            // Get data with limit
            $this->db->select("
                dm.idtbl_dispatch_master,
                dm.dispatch_no,
                DATE_FORMAT(dm.dispatch_date, '%d %b %Y') as dispatch_date,
                dm.vehicle_no,
                dm.driver_name,
                dm.total_pallets,
                dm.total_qty,
                dm.status,
                dm.remarks,
                DATE_FORMAT(dm.insertdatetime, '%d %b %Y %H:%i') as created_date
            ");
            
            $this->db->from('tbl_dispatch_master dm');
            $this->db->where('dm.customer_id', $customer_id);
            $this->db->where('dm.delete_status', 0);
            $this->db->where('dm.status !=', 6);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('dm.dispatch_no', $search_value);
                $this->db->or_like('dm.vehicle_no', $search_value);
                $this->db->or_like('dm.driver_name', $search_value);
                $this->db->or_like('dm.remarks', $search_value);
                $this->db->group_end();
            }
            
            $this->db->order_by('dm.dispatch_date', 'DESC');
            $this->db->limit($length, $start);
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data for DataTables
            $formatted_data = [];
            $status_labels = [
                1 => '<span class="badge badge-primary">Active</span>',
                2 => '<span class="badge badge-warning">In Process</span>',
                3 => '<span class="badge badge-info">Invoiced</span>',
                4 => '<span class="badge badge-success">Dispatched</span>',
                5 => '<span class="badge badge-success">Delivered</span>',
                6 => '<span class="badge badge-danger">Cancelled</span>'
            ];
            
            foreach ($data as $row) {
                $formatted_data[] = [
                    'dispatch_no' => $row['dispatch_no'],
                    'dispatch_date' => $row['dispatch_date'],
                    'vehicle_info' => $row['vehicle_no'] ?: 'Not specified',
                    'driver_info' => $row['driver_name'] ?: 'Not specified',
                    'quantity_badge' => '<span class="badge badge-info">' . $row['total_qty'] . ' qty</span>',
                    'pallets_badge' => '<span class="badge badge-warning">' . $row['total_pallets'] . ' pallets</span>',
                    'status_badge' => isset($status_labels[$row['status']]) ? $status_labels[$row['status']] : '<span class="badge badge-secondary">Unknown</span>',
                    'remarks_short' => $row['remarks'] ? 
                        (strlen($row['remarks']) > 50 ? substr($row['remarks'], 0, 50) . '...' : $row['remarks']) : '-',
                    'created_date' => $row['created_date'],
                    'actions' => '<a href="' . base_url() . 'dispatch/view/' . $row['idtbl_dispatch_master'] . '" class="btn btn-sm btn-outline-info" title="View Dispatch"><i class="fas fa-eye"></i></a>'
                ];
            }
            
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => intval($total_records),
                'recordsFiltered' => intval($filtered_records),
                'data' => $formatted_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerDispatchesDataTable Error: ' . $e->getMessage());
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function GetCustomerInvoicesDataTable($customer_id, $start, $length, $search_value = '') {
        try {
            // Count total records
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_invoice_master im');
            $this->db->where('im.customer_id', $customer_id);
            $this->db->where('im.invoice_status !=', 3);
            $total_records = $this->db->get()->row()->total;
            
            // Main query
            $this->db->select("
                im.idtbl_invoice_master,
                im.invoice_no,
                DATE_FORMAT(im.invoice_date, '%d %b %Y') as invoice_date,
                im.total_amount,
                im.net_amount,
                im.payment_status,
                im.invoice_status,
                DATE_FORMAT(im.insertdatetime, '%d %b %Y %H:%i') as created_date,
                (SELECT SUM(payment_amount) FROM tbl_disinvoice_payment WHERE disinvoice_id = im.idtbl_invoice_master AND status = 1) as total_paid
            ");
            
            $this->db->from('tbl_invoice_master im');
            $this->db->where('im.customer_id', $customer_id);
            $this->db->where('im.invoice_status !=', 3);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('im.invoice_no', $search_value);
                $this->db->or_like('im.remarks', $search_value);
                $this->db->group_end();
            }
            
            // Get filtered count
            $filtered_query = $this->db->get_compiled_select();
            $filtered_records = $this->db->query("SELECT COUNT(*) as total FROM ($filtered_query) as filtered")->row()->total;
            
            // Get data with limit
            $this->db->select("
                im.idtbl_invoice_master,
                im.invoice_no,
                DATE_FORMAT(im.invoice_date, '%d %b %Y') as invoice_date,
                im.total_amount,
                im.net_amount,
                im.payment_status,
                im.invoice_status,
                DATE_FORMAT(im.insertdatetime, '%d %b %Y %H:%i') as created_date,
                (SELECT SUM(payment_amount) FROM tbl_disinvoice_payment WHERE disinvoice_id = im.idtbl_invoice_master AND status = 1) as total_paid
            ");
            
            $this->db->from('tbl_invoice_master im');
            $this->db->where('im.customer_id', $customer_id);
            $this->db->where('im.invoice_status !=', 3);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('im.invoice_no', $search_value);
                $this->db->or_like('im.remarks', $search_value);
                $this->db->group_end();
            }
            
            $this->db->order_by('im.invoice_date', 'DESC');
            $this->db->limit($length, $start);
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data for DataTables
            $formatted_data = [];
            $payment_status_labels = [
                1 => '<span class="badge badge-danger">Unpaid</span>',
                2 => '<span class="badge badge-warning">Partial</span>',
                3 => '<span class="badge badge-success">Paid</span>',
                4 => '<span class="badge badge-secondary">Cancelled</span>'
            ];
            
            $invoice_status_labels = [
                1 => '<span class="badge badge-secondary">Draft</span>',
                2 => '<span class="badge badge-success">Finalized</span>',
                3 => '<span class="badge badge-danger">Cancelled</span>'
            ];
            
            foreach ($data as $row) {
                $total_paid = $row['total_paid'] ?: 0;
                $outstanding = $row['net_amount'] - $total_paid;
                
                $formatted_data[] = [
                    'invoice_no' => $row['invoice_no'],
                    'invoice_date' => $row['invoice_date'],
                    'total_amount_fmt' => 'LKR ' . number_format($row['net_amount'], 2),
                    'paid_amount_fmt' => 'LKR ' . number_format($total_paid, 2),
                    'outstanding_fmt' => 'LKR ' . number_format($outstanding, 2),
                    'payment_status_badge' => isset($payment_status_labels[$row['payment_status']]) ? $payment_status_labels[$row['payment_status']] : '<span class="badge badge-secondary">Unknown</span>',
                    'invoice_status_badge' => isset($invoice_status_labels[$row['invoice_status']]) ? $invoice_status_labels[$row['invoice_status']] : '<span class="badge badge-secondary">Unknown</span>',
                    'created_date' => $row['created_date'],
                    'actions' => '<a href="' . base_url() . 'invoice/view/' . $row['idtbl_invoice_master'] . '" class="btn btn-sm btn-outline-info" title="View Invoice"><i class="fas fa-eye"></i></a>'
                ];
            }
            
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => intval($total_records),
                'recordsFiltered' => intval($filtered_records),
                'data' => $formatted_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerInvoicesDataTable Error: ' . $e->getMessage());
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function GetCustomerTransactionsDataTable($customer_id, $start, $length, $search_value = '') {
        try {
            // Count total records
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_disinvoice_payment dp');
            $this->db->join('tbl_invoice_master im', 'im.idtbl_invoice_master = dp.disinvoice_id');
            $this->db->where('im.customer_id', $customer_id);
            $this->db->where('dp.status', 1);
            $total_records = $this->db->get()->row()->total;
            
            // Main query
            $this->db->select("
                dp.inpayment_id,
                DATE_FORMAT(dp.payment_date, '%d %b %Y') as payment_date_fmt,
                dp.payment_amount,
                dp.payment_method,
                dp.remarks,
                im.invoice_no,
                DATE_FORMAT(dp.created_at, '%d %b %Y %H:%i') as created_date,
                dp.reference_no,
                dp.cheque_no,
                dp.card_no,
                dp.digital_wallet_type
            ");
            
            $this->db->from('tbl_disinvoice_payment dp');
            $this->db->join('tbl_invoice_master im', 'im.idtbl_invoice_master = dp.disinvoice_id');
            $this->db->where('im.customer_id', $customer_id);
            $this->db->where('dp.status', 1);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('im.invoice_no', $search_value);
                $this->db->or_like('dp.payment_method', $search_value);
                $this->db->or_like('dp.remarks', $search_value);
                $this->db->or_like('dp.reference_no', $search_value);
                $this->db->or_like('dp.cheque_no', $search_value);
                $this->db->group_end();
            }
            
            // Get filtered count
            $filtered_query = $this->db->get_compiled_select();
            $filtered_records = $this->db->query("SELECT COUNT(*) as total FROM ($filtered_query) as filtered")->row()->total;
            
            // Get data with limit
            $this->db->select("
                dp.inpayment_id,
                DATE_FORMAT(dp.payment_date, '%d %b %Y') as payment_date_fmt,
                dp.payment_amount,
                dp.payment_method,
                dp.remarks,
                im.invoice_no,
                DATE_FORMAT(dp.created_at, '%d %b %Y %H:%i') as created_date,
                dp.reference_no,
                dp.cheque_no,
                dp.card_no,
                dp.digital_wallet_type
            ");
            
            $this->db->from('tbl_disinvoice_payment dp');
            $this->db->join('tbl_invoice_master im', 'im.idtbl_invoice_master = dp.disinvoice_id');
            $this->db->where('im.customer_id', $customer_id);
            $this->db->where('dp.status', 1);
            
            if (!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('im.invoice_no', $search_value);
                $this->db->or_like('dp.payment_method', $search_value);
                $this->db->or_like('dp.remarks', $search_value);
                $this->db->or_like('dp.reference_no', $search_value);
                $this->db->or_like('dp.cheque_no', $search_value);
                $this->db->group_end();
            }
            
            $this->db->order_by('dp.payment_date', 'DESC');
            $this->db->limit($length, $start);
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data for DataTables
            $formatted_data = [];
            
            foreach ($data as $row) {
                // Determine payment type
                $type_badge = '';
                if (!empty($row['cheque_no'])) {
                    $type_badge = '<span class="badge badge-info">Cheque</span>';
                } elseif (!empty($row['card_no'])) {
                    $type_badge = '<span class="badge badge-warning">Card</span>';
                } elseif (!empty($row['digital_wallet_type'])) {
                    $type_badge = '<span class="badge badge-success">Digital</span>';
                } else {
                    $type_badge = '<span class="badge badge-primary">Cash</span>';
                }
                
                $formatted_data[] = [
                    'payment_date_fmt' => $row['payment_date_fmt'],
                    'type_badge' => $type_badge,
                    'payment_amount_fmt' => 'LKR ' . number_format($row['payment_amount'], 2),
                    'payment_method' => $row['payment_method'],
                    'invoice_no' => $row['invoice_no'],
                    'remarks_short' => $row['remarks'] ? 
                        (strlen($row['remarks']) > 50 ? substr($row['remarks'], 0, 50) . '...' : $row['remarks']) : '-',
                    'created_date' => $row['created_date']
                ];
            }
            
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => intval($total_records),
                'recordsFiltered' => intval($filtered_records),
                'data' => $formatted_data
            ];
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerTransactionsDataTable Error: ' . $e->getMessage());
            return [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }
    
    // ==================================================
    // MONTHLY ACTIVITY
    // ==================================================
    
    public function GetCustomerMonthlyActivity($customer_id, $year = null) {
        try {
            if (!$year) {
                $year = date('Y');
            }
            
            // Get inquiries by month
            $this->db->select("DATE_FORMAT(inquiry_date, '%Y-%m') as month, COUNT(*) as count");
            $this->db->from('tbl_customer_inquiry_master');
            $this->db->where('customer_id', $customer_id);
            $this->db->where('status !=', 7);
            $this->db->where('YEAR(inquiry_date)', $year);
            $this->db->group_by('DATE_FORMAT(inquiry_date, "%Y-%m")');
            $this->db->order_by('month', 'ASC');
            
            $query = $this->db->get();
            $inquiries = $query->result_array();
            
            // Get orders by month
            $this->db->select("DATE_FORMAT(podate, '%Y-%m') as month, COUNT(*) as count");
            $this->db->from('tbl_delivery_porder');
            $this->db->where('tbl_customer_idtbl_customer', $customer_id);
            $this->db->where('status !=', 7);
            $this->db->where('YEAR(podate)', $year);
            $this->db->group_by('DATE_FORMAT(podate, "%Y-%m")');
            $this->db->order_by('month', 'ASC');
            
            $query = $this->db->get();
            $orders = $query->result_array();
            
            // Initialize all months
            $months = array();
            $monthNames = array();
            $inquiry_data = array_fill(0, 12, 0);
            $order_data = array_fill(0, 12, 0);
            
            for ($i = 1; $i <= 12; $i++) {
                $month = sprintf('%04d-%02d', $year, $i);
                $months[] = $month;
                $monthNames[] = date('M', mktime(0, 0, 0, $i, 1));
            }
            
            foreach ($inquiries as $inquiry) {
                $month_index = intval(substr($inquiry['month'], 5, 2)) - 1;
                $inquiry_data[$month_index] = intval($inquiry['count']);
            }
            
            foreach ($orders as $order) {
                $month_index = intval(substr($order['month'], 5, 2)) - 1;
                $order_data[$month_index] = intval($order['count']);
            }
            
            return array(
                'success' => true,
                'months' => $monthNames,
                'inquiries' => $inquiry_data,
                'orders' => $order_data
            );
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerMonthlyActivity Error: ' . $e->getMessage());
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // FINANCIAL SUMMARY
    // ==================================================
    
    public function GetCustomerFinancialSummary($customer_id) {
        try {
            $summary = array();
            
            // Get total invoices
            $this->db->select('
                COUNT(*) as total, 
                SUM(net_amount) as total_amount,
                COALESCE((SELECT SUM(payment_amount) 
                         FROM tbl_disinvoice_payment dp 
                         JOIN tbl_invoice_master im ON im.idtbl_invoice_master = dp.disinvoice_id
                         WHERE im.customer_id = ' . $customer_id . ' AND dp.status = 1), 0) as total_paid
            ');
            $this->db->from('tbl_invoice_master');
            $this->db->where('customer_id', $customer_id);
            $this->db->where('invoice_status !=', 3);
            $invoice_result = $this->db->get()->row();
            
            $summary['total_invoices'] = $invoice_result ? $invoice_result->total : 0;
            $summary['total_invoice_amount'] = $invoice_result ? $invoice_result->total_amount : 0;
            $summary['total_paid'] = $invoice_result ? $invoice_result->total_paid : 0;
            $summary['outstanding_amount'] = ($summary['total_invoice_amount'] - $summary['total_paid']);
            
            // Get payment rate
            if ($summary['total_invoice_amount'] > 0) {
                $summary['payment_rate'] = round(($summary['total_paid'] / $summary['total_invoice_amount']) * 100, 2);
            } else {
                $summary['payment_rate'] = 0;
            }
            
            // Get recent payments
            $this->db->select('dp.*, im.invoice_no');
            $this->db->from('tbl_disinvoice_payment dp');
            $this->db->join('tbl_invoice_master im', 'im.idtbl_invoice_master = dp.disinvoice_id');
            $this->db->where('im.customer_id', $customer_id);
            $this->db->where('dp.status', 1);
            $this->db->order_by('dp.payment_date', 'DESC');
            $this->db->limit(5);
            $recent_payments = $this->db->get()->result_array();
            
            $summary['recent_payments'] = $recent_payments;
            
            return array(
                'success' => true,
                'data' => $summary
            );
            
        } catch (Exception $e) {
            log_message('error', 'GetCustomerFinancialSummary Error: ' . $e->getMessage());
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }

    

}