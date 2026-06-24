<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Pieces extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Piecesinfo');
    }
    
    public function Piecesmanagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get menu access permissions for Pieces Type Management (Menu ID = 14)
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Pieces Type Management (Menu ID = 14)
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 14){ // Pieces Type Management menu ID
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('piecesmanagement', $result);
    }
    
    public function Piecesinsertupdate(){
        $this->load->model('Piecesinfo');
        $result = $this->Piecesinfo->Piecesinsertupdate();
        echo json_encode($result);
    }
    
    public function Piecesedit(){
        $this->load->model('Piecesinfo');
        $result = $this->Piecesinfo->Piecesedit();
        echo json_encode($result);
    }
    
    public function Piecesstatus(){
        $this->load->model('Piecesinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Piecesinfo->Piecesstatus($recordID, $type);
        echo json_encode($result);
    }
    
    public function Getpiecesdetails(){
        $this->load->model('Piecesinfo');
        $result = $this->Piecesinfo->Getpiecesdetails();
        echo json_encode($result);
    }
}
?>