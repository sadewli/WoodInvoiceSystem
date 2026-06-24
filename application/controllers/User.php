<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class User extends CI_Controller {
    
    public function Useraccount(){
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $result['usertype'] = $this->Userinfo->Usertype();
        
        // User Account menu එකට privileges ගන්න (Menu ID = 2)
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // User Account page එකට specific privileges
        $menuprivilegearray = $result['menuaccess'];
        $result['addcheck'] = $this->checkprivilege($menuprivilegearray, 2, 1);
        $result['editcheck'] = $this->checkprivilege($menuprivilegearray, 2, 2);
        $result['statuscheck'] = $this->checkprivilege($menuprivilegearray, 2, 3);
        $result['deletecheck'] = $this->checkprivilege($menuprivilegearray, 2, 4);
        
        $this->load->view('useraccount', $result);
    }
    
    public function Usertype(){
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // User Type menu එකට privileges (Menu ID = 3)
        $menuprivilegearray = $result['menuaccess'];
        $result['addcheck'] = $this->checkprivilege($menuprivilegearray, 3, 1);
        $result['editcheck'] = $this->checkprivilege($menuprivilegearray, 3, 2);
        $result['statuscheck'] = $this->checkprivilege($menuprivilegearray, 3, 3);
        $result['deletecheck'] = $this->checkprivilege($menuprivilegearray, 3, 4);
        
        $this->load->view('usertype', $result);
    }
    
    public function Userprivilege(){
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $result['useraccount'] = $this->Userinfo->Useraccountmenu();
        $result['menulist'] = $this->Userinfo->Menulist();
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // User Privilege menu එකට privileges (Menu ID = 4)
        $menuprivilegearray = $result['menuaccess'];
        $result['addcheck'] = $this->checkprivilege($menuprivilegearray, 4, 1);
        $result['editcheck'] = $this->checkprivilege($menuprivilegearray, 4, 2);
        $result['statuscheck'] = $this->checkprivilege($menuprivilegearray, 4, 3);
        $result['deletecheck'] = $this->checkprivilege($menuprivilegearray, 4, 4);
        
        $this->load->view('userprivilege', $result);
    }
    
    // Privilege check function එක
    private function checkprivilege($arraymenu, $menuID, $type){
        foreach($arraymenu as $array){
            if($array->menuid == $menuID){
                if($type == 1){
                    return $array->add;
                }
                else if($type == 2){
                    return $array->edit;
                }
                else if($type == 3){
                    return $array->statuschange;
                }
                else if($type == 4){
                    return $array->remove;
                }
            }
        }
        return 0;
    }
    
   
    public function Useraccountinsertupdate(){
        $this->load->model('Userinfo');
        $result = $this->Userinfo->Useraccountinsertupdate();
        
        if($result){
            $actionObj = new stdClass();
            $actionObj->icon = 'fas fa-save';
            $actionObj->title = '';
            $actionObj->message = ($this->input->post('recordOption') == 1) ? 'Record Added Successfully' : 'Record Updated Successfully';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = ($this->input->post('recordOption') == 1) ? 'success' : 'primary';
        } else {
            $actionObj = new stdClass();
            $actionObj->icon = 'fas fa-exclamation-circle';
            $actionObj->title = '';
            $actionObj->message = 'Username already exists!';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'warning';
        }
        
        $this->session->set_flashdata('msg', json_encode($actionObj));
        redirect('User/Useraccount');
    }
    
    public function Useraccountedit(){
        $this->load->model('Userinfo');
        $this->Userinfo->Useraccountedit();
    }
    
    public function Useraccountstatus($x, $y){
        $this->load->model('Userinfo');
        $result = $this->Userinfo->Useraccountstatus($x, $y);
        
        $actionObj = new stdClass();
        if($result){
            $actionObj->icon = 'fas fa-check';
            $actionObj->title = '';
            if($y == 1) $actionObj->message = 'Record Activated Successfully';
            if($y == 2) $actionObj->message = 'Record Deactivated Successfully';
            if($y == 3) $actionObj->message = 'Record Removed Successfully';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'success';
        } else {
            $actionObj->icon = 'fas fa-times';
            $actionObj->title = '';
            $actionObj->message = 'Operation Failed!';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'danger';
        }
        
        $this->session->set_flashdata('msg', json_encode($actionObj));
        redirect('User/Useraccount');
    }
    
    public function Usertypeedit(){
        $this->load->model('Userinfo');
        $this->Userinfo->Usertypeedit();
    }
    
    public function Usertypeinsertupdate(){
        $this->load->model('Userinfo');
        $result = $this->Userinfo->Usertypeinsertupdate();
        
        if($result){
            $actionObj = new stdClass();
            $actionObj->icon = 'fas fa-save';
            $actionObj->title = '';
            $actionObj->message = ($this->input->post('recordOption') == 1) ? 'Record Added Successfully' : 'Record Updated Successfully';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = ($this->input->post('recordOption') == 1) ? 'success' : 'primary';
        } else {
            $actionObj = new stdClass();
            $actionObj->icon = 'fas fa-exclamation-circle';
            $actionObj->title = '';
            $actionObj->message = 'User type already exists!';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'warning';
        }
        
        $this->session->set_flashdata('msg', json_encode($actionObj));
        redirect('User/Usertype');
    }
    
    public function Usertypestatus($x, $y){
        $this->load->model('Userinfo');
        $result = $this->Userinfo->Usertypestatus($x, $y);
        
        $actionObj = new stdClass();
        if($result){
            $actionObj->icon = 'fas fa-check';
            $actionObj->title = '';
            if($y == 1) $actionObj->message = 'Record Activated Successfully';
            if($y == 2) $actionObj->message = 'Record Deactivated Successfully';
            if($y == 3) $actionObj->message = 'Record Removed Successfully';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'success';
        } else {
            $actionObj->icon = 'fas fa-times';
            $actionObj->title = '';
            $actionObj->message = 'Operation Failed!';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'danger';
        }
        
        $this->session->set_flashdata('msg', json_encode($actionObj));
        redirect('User/Usertype');
    }
    
    public function Userprivilegeinsertupdate(){
        $this->load->model('Userinfo');
        $result = $this->Userinfo->Userprivilegeinsertupdate();
        
        if($result){
            $actionObj = new stdClass();
            $actionObj->icon = 'fas fa-save';
            $actionObj->title = '';
            $actionObj->message = ($this->input->post('recordOption') == 1) ? 'Record Added Successfully' : 'Record Updated Successfully';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = ($this->input->post('recordOption') == 1) ? 'success' : 'primary';
        } else {
            $actionObj = new stdClass();
            $actionObj->icon = 'fas fa-times';
            $actionObj->title = '';
            $actionObj->message = 'Operation Failed!';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'danger';
        }
        
        $this->session->set_flashdata('msg', json_encode($actionObj));
        redirect('User/Userprivilege');
    }
    
    public function Userprivilegeedit(){
        $this->load->model('Userinfo');
        $this->Userinfo->Userprivilegeedit();
    }
    
    public function Userprivilegestatus($x, $y){
        $this->load->model('Userinfo');
        $result = $this->Userinfo->Userprivilegestatus($x, $y);
        
        $actionObj = new stdClass();
        if($result){
            $actionObj->icon = 'fas fa-check';
            $actionObj->title = '';
            if($y == 1) $actionObj->message = 'Record Activated Successfully';
            if($y == 2) $actionObj->message = 'Record Deactivated Successfully';
            if($y == 3) $actionObj->message = 'Record Removed Successfully';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'success';
        } else {
            $actionObj->icon = 'fas fa-times';
            $actionObj->title = '';
            $actionObj->message = 'Operation Failed!';
            $actionObj->url = '';
            $actionObj->target = '_self';
            $actionObj->type = 'danger';
        }
        
        $this->session->set_flashdata('msg', json_encode($actionObj));
        redirect('User/Userprivilege');
    }
}
?>