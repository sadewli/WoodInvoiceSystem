<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Picgrn extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Picgrninfo');
    }
    
    // Pieces Type Management Page
    public function PiecesTypeList(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Assuming Menu ID = 14 for Pieces Type Management
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 14){
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('picgrnlist', $result);
    }
    
    // AJAX Functions for Pieces Type
    public function PiecesTypeInsertUpdate(){
        $this->load->model('Picgrninfo');
        $result = $this->Picgrninfo->PiecesTypeInsertUpdate();
        echo json_encode($result);
    }
    
    public function PiecesTypeEdit(){
        $this->load->model('Picgrninfo');
        $result = $this->Picgrninfo->PiecesTypeEdit();
        echo json_encode($result);
    }
    
    public function PiecesTypeStatus(){
        $this->load->model('Picgrninfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Picgrninfo->PiecesTypeStatus($recordID, $type);
        echo json_encode($result);
    }
    
    // Calculate CFT based on dimensions
    public function CalculateCFT(){
        $this->load->model('Picgrninfo');
        $length = $this->input->post('length');
        $width = $this->input->post('width');
        $height = $this->input->post('height');
        $result = $this->Picgrninfo->CalculateCFT($length, $width, $height);
        echo json_encode($result);
    }
}
?>