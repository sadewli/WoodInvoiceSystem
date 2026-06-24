<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Cusprofile extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Cusprofileinfo');
        
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        $this->load->library('upload');
    }

    // ==================================================
    // MAIN PAGES
    // ==================================================

    // Customer List Page
    public function index() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('cusprofile_list', $data);
    }

    // Upload Profile Picture
    public function UploadProfilePicture() {
        $this->_json_header();
        
        try {
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                throw new Exception('Customer ID is required!');
            }
            
            if (empty($_FILES['profile_picture']['name'])) {
                throw new Exception('Please select a profile picture!');
            }
            
            error_log('File upload attempt for customer: ' . $customer_id);
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            $file_extension = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
            
            if (!in_array($file_extension, $allowed_types)) {
                throw new Exception('Invalid file type. Allowed types: JPG, JPEG, PNG, GIF');
            }
            
            $max_size = 5 * 1024 * 1024;
            if ($_FILES['profile_picture']['size'] > $max_size) {
                throw new Exception('File size exceeds 5MB limit!');
            }
            
            $file_data = array(
                'file_name' => $_FILES['profile_picture']['name'],
                'file_type' => $_FILES['profile_picture']['type'],
                'file_size' => $_FILES['profile_picture']['size'],
                'tmp_name' => $_FILES['profile_picture']['tmp_name']
            );
            
            $result = $this->Cusprofileinfo->UploadProfilePicture($customer_id, $file_data);
            
            error_log('Upload result: ' . print_r($result, true));
            
            echo json_encode($result);
            
        } catch (Exception $e) {
            error_log('Controller Upload Error: ' . $e->getMessage());
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // Customer Profile View Page
    public function view($customer_id) {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $customer_data = $this->Cusprofileinfo->GetCustomerDetails($customer_id);
        
        if (!$customer_data || empty($customer_data)) {
            show_404();
        }
        
        $data['customer'] = $customer_data;
        $data['customer_id'] = $customer_id;
        
        $data['profile_picture'] = $this->Cusprofileinfo->GetProfilePicture($customer_id);
        
        $this->load->view('cusprofile_view', $data);
    }

    // ==================================================
    // AJAX DATA FUNCTIONS
    // ==================================================
    
    private function _json_header() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST');
        header('Access-Control-Allow-Headers: Content-Type');
    }
    
    // 1. Customer List for DataTable
    public function GetCustomerListDataTable() {
        $this->_json_header();
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search')['value'] ?? '';
            
            $result = $this->Cusprofileinfo->GetCustomerListDataTable($start, $length, $search_value);
            
            if (!isset($result['data'])) {
                throw new Exception('No data returned from model');
            }
            
            $response = array(
                "draw" => $draw,
                "recordsTotal" => $result['total_records'] ?? 0,
                "recordsFiltered" => $result['total_filtered'] ?? 0,
                "data" => $result['data']
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = array(
                "draw" => isset($draw) ? intval($draw) : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => "Error: " . $e->getMessage()
            );
            echo json_encode($response);
        }
    }
    
    // 2. Customer Profile Data
    public function GetCustomerProfileData() {
        $this->_json_header();
        
        try {
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerProfileData($customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 3. Get Customer Recent Activity
    public function GetCustomerRecentActivity() {
        $this->_json_header();
        
        try {
            $customer_id = $this->input->post('customer_id');
            $limit = $this->input->post('limit') ?: 10;
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerRecentActivity($customer_id, $limit);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 4. Customer Delivery Locations
    public function GetCustomerDeliveryLocations() {
        $this->_json_header();
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search')['value'] ?? '';
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerDeliveryLocationsDataTable(
                $customer_id, 
                $start, 
                $length, 
                $search_value
            );
            
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 5. Customer Inquiries
    public function GetCustomerInquiries() {
        $this->_json_header();
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search')['value'] ?? '';
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerInquiriesDataTable(
                $customer_id, 
                $start, 
                $length, 
                $search_value
            );
            
            $response = array(
                "draw" => $draw,
                "recordsTotal" => $result['recordsTotal'] ?? $result['total_records'] ?? 0,
                "recordsFiltered" => $result['recordsFiltered'] ?? $result['total_filtered'] ?? 0,
                "data" => $result['data'] ?? []
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = array(
                "draw" => isset($draw) ? intval($draw) : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );
            echo json_encode($response);
        }
    }
    
    // 6. Customer Quotations
    public function GetCustomerQuotations() {
        $this->_json_header();
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search')['value'] ?? '';
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerQuotationsDataTable(
                $customer_id, 
                $start, 
                $length, 
                $search_value
            );
            
            $response = array(
                "draw" => $draw,
                "recordsTotal" => $result['recordsTotal'] ?? $result['total_records'] ?? 0,
                "recordsFiltered" => $result['recordsFiltered'] ?? $result['total_filtered'] ?? 0,
                "data" => $result['data'] ?? []
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = array(
                "draw" => isset($draw) ? intval($draw) : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );
            echo json_encode($response);
        }
    }
    
    // 7. Customer Purchase Orders
    public function GetCustomerOrders() {
        $this->_json_header();
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search')['value'] ?? '';
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerOrdersDataTable(
                $customer_id, 
                $start, 
                $length, 
                $search_value
            );
            
            $response = array(
                "draw" => $draw,
                "recordsTotal" => $result['recordsTotal'] ?? $result['total_records'] ?? 0,
                "recordsFiltered" => $result['recordsFiltered'] ?? $result['total_filtered'] ?? 0,
                "data" => $result['data'] ?? []
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = array(
                "draw" => isset($draw) ? intval($draw) : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );
            echo json_encode($response);
        }
    }
    
    // 8. Customer Dispatches
    public function GetCustomerDispatches() {
        $this->_json_header();
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search')['value'] ?? '';
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerDispatchesDataTable(
                $customer_id, 
                $start, 
                $length, 
                $search_value
            );
            
            $response = array(
                "draw" => $draw,
                "recordsTotal" => $result['recordsTotal'] ?? $result['total_records'] ?? 0,
                "recordsFiltered" => $result['recordsFiltered'] ?? $result['total_filtered'] ?? 0,
                "data" => $result['data'] ?? []
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = array(
                "draw" => isset($draw) ? intval($draw) : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );
            echo json_encode($response);
        }
    }
    
    // 9. Customer Invoices
    public function GetCustomerInvoices() {
        $this->_json_header();
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search')['value'] ?? '';
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerInvoicesDataTable(
                $customer_id, 
                $start, 
                $length, 
                $search_value
            );
            
            $response = array(
                "draw" => $draw,
                "recordsTotal" => $result['recordsTotal'] ?? $result['total_records'] ?? 0,
                "recordsFiltered" => $result['recordsFiltered'] ?? $result['total_filtered'] ?? 0,
                "data" => $result['data'] ?? []
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = array(
                "draw" => isset($draw) ? intval($draw) : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );
            echo json_encode($response);
        }
    }
    
    // 10. Customer Transactions
    public function GetCustomerTransactions() {
        $this->_json_header();
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search')['value'] ?? '';
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerTransactionsDataTable(
                $customer_id, 
                $start, 
                $length, 
                $search_value
            );
            
            $response = array(
                "draw" => $draw,
                "recordsTotal" => $result['recordsTotal'] ?? $result['total_records'] ?? 0,
                "recordsFiltered" => $result['recordsFiltered'] ?? $result['total_filtered'] ?? 0,
                "data" => $result['data'] ?? []
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = array(
                "draw" => isset($draw) ? intval($draw) : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );
            echo json_encode($response);
        }
    }
    
    // 11. Monthly Activity
    public function GetCustomerMonthlyActivity() {
        $this->_json_header();
        
        try {
            $customer_id = $this->input->post('customer_id');
            $year = $this->input->post('year') ?: date('Y');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerMonthlyActivity($customer_id, $year);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 12. Get Customer Financial Summary
    public function GetCustomerFinancialSummary() {
        $this->_json_header();
        
        try {
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetCustomerFinancialSummary($customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 13. Get Detailed Records for View Popup
    public function GetRecordDetails() {
        $this->_json_header();
        
        try {
            $type = $this->input->post('type');
            $id = $this->input->post('id');
            
            if (empty($type) || empty($id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Type and ID are required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetRecordDetails($type, $id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    // Test Upload
    public function TestUpload() {
        $this->_json_header();
        
        try {
            $customer_id = $this->input->post('customer_id') ?: 1;
            
            $upload_path = FCPATH . 'uploads/customers/' . $customer_id . '/';
            $result = array();
            
            $result['upload_path'] = $upload_path;
            $result['directory_exists'] = is_dir($upload_path) ? 'Yes' : 'No';
            $result['writable'] = is_writable($upload_path) ? 'Yes' : 'No';
            
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
                mkdir($upload_path . 'thumbnail/', 0755, true);
                mkdir($upload_path . 'small/', 0755, true);
                $result['directories_created'] = 'Yes';
            }
            
            $result['gd_installed'] = extension_loaded('gd') ? 'Yes' : 'No';
            $result['upload_max_filesize'] = ini_get('upload_max_filesize');
            $result['post_max_size'] = ini_get('post_max_size');
            $result['memory_limit'] = ini_get('memory_limit');
            $result['max_execution_time'] = ini_get('max_execution_time');
            $result['session_user_id'] = $this->session->userdata('user_id');
            
            echo json_encode(array(
                'success' => true,
                'debug_info' => $result
            ));
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function SimpleUpload() {
        $this->_json_header();
        
        try {
            $customer_id = $this->input->post('customer_id');
            
            if (empty($customer_id)) {
                throw new Exception('Customer ID is required!');
            }
            
            if (empty($_FILES['profile_picture']['name'])) {
                throw new Exception('Please select a profile picture!');
            }
            
            $upload_path = FCPATH . 'uploads/customers/' . $customer_id . '/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            
            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 5120;
            $config['file_name'] = 'test_' . time() . '.jpg';
            
            $this->load->library('upload', $config);
            
            if (!$this->upload->do_upload('profile_picture')) {
                throw new Exception('Upload failed: ' . $this->upload->display_errors());
            }
            
            $upload_data = $this->upload->data();
            
            echo json_encode(array(
                'success' => true,
                'message' => 'Simple upload successful!',
                'file_info' => array(
                    'file_name' => $upload_data['file_name'],
                    'file_size' => $upload_data['file_size'],
                    'file_path' => 'uploads/customers/' . $customer_id . '/' . $upload_data['file_name']
                )
            ));
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function DeleteProfilePicture() {
        $this->_json_header();
        
        try {
            $picture_id = $this->input->post('picture_id');
            $customer_id = $this->input->post('customer_id');
            
            if (empty($picture_id)) {
                throw new Exception('Picture ID is required!');
            }
            
            $result = $this->Cusprofileinfo->DeleteProfilePicture($picture_id, $customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function SetProfilePictureActive() {
        $this->_json_header();
        
        try {
            $picture_id = $this->input->post('picture_id');
            $customer_id = $this->input->post('customer_id');
            
            if (empty($picture_id) || empty($customer_id)) {
                throw new Exception('Picture ID and Customer ID are required!');
            }
            
            $result = $this->Cusprofileinfo->SetProfilePictureAsActive($picture_id, $customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetProfilePictures() {
        $this->_json_header();
        
        try {
            $customer_id = $this->input->post('customer_id');
            $limit = $this->input->post('limit') ?: 10;
            
            if (empty($customer_id)) {
                throw new Exception('Customer ID is required!');
            }
            
            $pictures = $this->Cusprofileinfo->GetProfilePicturesHistory($customer_id, $limit);
            
            $result = array();
            foreach ($pictures as $picture) {
                $result[] = array(
                    'id' => $picture->id,
                    'profile_picture' => $picture->profile_picture ? base_url($picture->profile_picture) : null,
                    'profile_picture_thumbnail' => $picture->profile_picture_thumbnail ? base_url($picture->profile_picture_thumbnail) : null,
                    'original_filename' => $picture->original_filename,
                    'file_size' => $this->_formatFileSize($picture->file_size),
                    'file_type' => $picture->file_type,
                    'dimensions' => $picture->width . ' x ' . $picture->height,
                    'is_active' => $picture->is_active,
                    'uploaded_at' => date('d M Y H:i', strtotime($picture->uploaded_at))
                );
            }
            
            echo json_encode(array(
                'success' => true,
                'pictures' => $result
            ));
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    private function _formatFileSize($bytes) {
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }
        return $bytes;
    }


    // In Cusprofile.php controller, update the GetDataDetails method:

public function GetDataDetails() {
    // Set proper headers for JSON response
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST');
    header('Access-Control-Allow-Headers: Content-Type');
    
    try {
        // Get POST data
        $type = $this->input->post('type');
        $id = $this->input->post('id');
        
        // Log for debugging
        error_log('GetDataDetails called - Type: ' . $type . ', ID: ' . $id);
        
        if (empty($type) || empty($id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Type and ID are required! Received type: ' . $type . ', id: ' . $id
            ));
            return;
        }
        
        $result = $this->Cusprofileinfo->GetDataDetails($type, $id);
        echo json_encode($result);
        
    } catch (Exception $e) {
        error_log('GetDataDetails Controller Error: ' . $e->getMessage());
        echo json_encode(array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
}


    
    // 13. Get Inquiry Details
    public function GetInquiryDetails() {
        $this->_json_header();
        
        try {
            $inquiry_id = $this->input->post('inquiry_id');
            
            if (empty($inquiry_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Inquiry ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetInquiryDetails($inquiry_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 14. Get Quotation Details
    public function GetQuotationDetails() {
        $this->_json_header();
        
        try {
            $quotation_id = $this->input->post('quotation_id');
            
            if (empty($quotation_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Quotation ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetQuotationDetails($quotation_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 15. Get Order Details
    public function GetOrderDetails() {
        $this->_json_header();
        
        try {
            $order_id = $this->input->post('order_id');
            
            if (empty($order_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Order ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetOrderDetails($order_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 16. Get Dispatch Details
    public function GetDispatchDetails() {
        $this->_json_header();
        
        try {
            $dispatch_id = $this->input->post('dispatch_id');
            
            if (empty($dispatch_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetDispatchDetails($dispatch_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 17. Get Invoice Details
    public function GetInvoiceDetails() {
        $this->_json_header();
        
        try {
            $invoice_id = $this->input->post('invoice_id');
            
            if (empty($invoice_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Invoice ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetInvoiceDetails($invoice_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // 18. Get Delivery Location Details
    public function GetDeliveryLocationDetails() {
        $this->_json_header();
        
        try {
            $location_id = $this->input->post('location_id');
            
            if (empty($location_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Location ID is required!'
                ));
                return;
            }
            
            $result = $this->Cusprofileinfo->GetDeliveryLocationDetails($location_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
  
    private function _createThumbnail($source, $destination, $width, $height) {
        $source_image = null;
        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                $source_image = imagecreatefromjpeg($source);
                break;
            case 'png':
                $source_image = imagecreatefrompng($source);
                break;
            case 'gif':
                $source_image = imagecreatefromgif($source);
                break;
            default:
                return false;
        }
        
        if (!$source_image) return false;
        
        $src_width = imagesx($source_image);
        $src_height = imagesy($source_image);
        
        // Calculate thumbnail dimensions
        $thumb_width = $width;
        $thumb_height = $height;
        
        if ($src_width > $src_height) {
            $thumb_height = floor($src_height * ($width / $src_width));
        } else {
            $thumb_width = floor($src_width * ($height / $src_height));
        }
        
        $thumbnail = imagecreatetruecolor($thumb_width, $thumb_height);
        
        // Preserve transparency for PNG and GIF
        if ($extension == 'png' || $extension == 'gif') {
            imagecolortransparent($thumbnail, imagecolorallocatealpha($thumbnail, 0, 0, 0, 127));
            imagealphablending($thumbnail, false);
            imagesavealpha($thumbnail, true);
        }
        
        imagecopyresampled($thumbnail, $source_image, 0, 0, 0, 0, 
            $thumb_width, $thumb_height, $src_width, $src_height);
        
        // Save thumbnail
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                imagejpeg($thumbnail, $destination, 90);
                break;
            case 'png':
                imagepng($thumbnail, $destination, 9);
                break;
            case 'gif':
                imagegif($thumbnail, $destination);
                break;
        }
        
        imagedestroy($source_image);
        imagedestroy($thumbnail);
        
        return true;
    }
    
 
}