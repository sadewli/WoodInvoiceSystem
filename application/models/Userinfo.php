<?php
class Userinfo extends CI_Model{
    
    public function LoginUser(){
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));
        
        $this->db->select('*');
        $this->db->from('tbl_user');
        $this->db->join('tbl_user_type', 'tbl_user_type.idtbl_user_type = tbl_user.tbl_user_type_idtbl_user_type');
        $this->db->where('tbl_user.username', $username);
        $this->db->where('tbl_user.password', $password);
        $this->db->where('tbl_user.status', 1);
        
        $respond = $this->db->get();
        if($respond->num_rows() == 1){            
            return $respond->row(0);
        } else {
            return false; 
        }
    }

    public function Usertype(){
        $this->db->select('idtbl_user_type, usertype');
        $this->db->from('tbl_user_type');
        $this->db->where('status', 1);
        return $this->db->get();
    }

    public function Useraccountedit(){
        $recordID = $this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_user');
        $this->db->where('idtbl_user', $recordID);
        $this->db->where('status', 1);

        $respond = $this->db->get();

        if($respond->num_rows() > 0){
            $obj = new stdClass();
            $obj->id = $respond->row(0)->idtbl_user;
            $obj->name = $respond->row(0)->name;
            $obj->username = $respond->row(0)->username;
            $obj->type = $respond->row(0)->tbl_user_type_idtbl_user_type;

            echo json_encode($obj);
        }
    }

    public function Useraccountinsertupdate(){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $accountname = $this->input->post('accountname');
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));
        $usertype = $this->input->post('usertype');

        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');

        $updatedatetime = date('Y-m-d H:i:s');

        if($recordOption == 1){
            // Check duplicate username
            $this->db->where('username', $username);
            $this->db->where('status !=', 3);
            $check = $this->db->get('tbl_user');

            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return false;
            }

            $data = array(
                'name' => $accountname,
                'username' => $username,
                'password' => $password,
                'status' => '1',
                'insertdatetime' => $updatedatetime,
                'tbl_user_type_idtbl_user_type' => $usertype
            );
            $this->db->insert('tbl_user', $data);

        } else {
            // Check duplicate username excluding current record
            $this->db->where('username', $username);
            $this->db->where('idtbl_user !=', $recordID);
            $this->db->where('status !=', 3);
            $check = $this->db->get('tbl_user');

            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return false;
            }

            $data = array(
                'name' => $accountname,
                'username' => $username,
                'updateuser' => $userID,
                'updatedatetime' => $updatedatetime,
                'tbl_user_type_idtbl_user_type' => $usertype
            );

            // Update password only if provided
            if(!empty($this->input->post('password'))){
                $data['password'] = $password;
            }

            $this->db->where('idtbl_user', $recordID);
            $this->db->update('tbl_user', $data);
        }

        if($this->db->trans_status() === TRUE){
            $this->db->trans_commit();
            return true;
        } else {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function Useraccountstatus($x, $y){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $recordID = $x;
        $type = $y;
        $updatedatetime = date('Y-m-d H:i:s');

        $status_value = ($type == 1) ? 1 : (($type == 2) ? 2 : 3);

        $data = array(
            'status' => $status_value,
            'updateuser' => $userID,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('idtbl_user', $recordID);
        $this->db->update('tbl_user', $data);

        if($this->db->trans_status() === TRUE){
            $this->db->trans_commit();
            return true;
        } else {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function Usertypeedit(){
        $recordID = $this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_user_type');
        $this->db->where('idtbl_user_type', $recordID);
        $this->db->where('status', 1);

        $respond = $this->db->get();

        if($respond->num_rows() > 0){
            $obj = new stdClass();
            $obj->id = $respond->row(0)->idtbl_user_type;
            $obj->type = $respond->row(0)->usertype;

            echo json_encode($obj);
        }
    }

    public function Usertypeinsertupdate(){
        $this->db->trans_begin();

        $usertype = trim($this->input->post('usertype'));
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');

        $updatedatetime = date('Y-m-d H:i:s');

        if($recordOption == 1){
            // Check duplicate usertype
            $this->db->where('LOWER(usertype)', strtolower($usertype));
            $this->db->where('status !=', 3);
            $check = $this->db->get('tbl_user_type');

            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return false;
            }

            $data = array(
                'usertype' => $usertype,
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            $this->db->insert('tbl_user_type', $data);
        } else {
            // Check duplicate usertype excluding current record
            $this->db->where('LOWER(usertype)', strtolower($usertype));
            $this->db->where('idtbl_user_type !=', $recordID);
            $this->db->where('status !=', 3);
            $check = $this->db->get('tbl_user_type');

            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return false;
            }

            $data = array(
                'usertype' => $usertype,
                'updatedatetime' => $updatedatetime
            );
            $this->db->where('idtbl_user_type', $recordID);
            $this->db->update('tbl_user_type', $data);
        }

        if($this->db->trans_status() === TRUE){
            $this->db->trans_commit();
            return true;
        } else {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function Usertypestatus($x, $y){
        $this->db->trans_begin();

        $recordID = $x;
        $type = $y;
        $updatedatetime = date('Y-m-d H:i:s');

        $status_value = ($type == 1) ? 1 : (($type == 2) ? 2 : 3);

        $data = array(
            'status' => $status_value,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('idtbl_user_type', $recordID);
        $this->db->update('tbl_user_type', $data);

        if($this->db->trans_status() === TRUE){
            $this->db->trans_commit();
            return true;
        } else {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function Menulist(){
        $this->db->select('idtbl_menu_list, menu_name');
        $this->db->from('tbl_menu_list');
        $this->db->where('status', 1);
        return $this->db->get();
    }

    public function Useraccountmenu(){
        if($_SESSION['userid'] == 1){
            $this->db->select('idtbl_user, name');
            $this->db->from('tbl_user');
            $this->db->where('status', 1);
        } else {
            $this->db->select('idtbl_user, name');
            $this->db->from('tbl_user');
            $this->db->where('idtbl_user >', '1');
            $this->db->where('status', 1);
        }        
        return $this->db->get();
    }

    public function Userprivilegeinsertupdate(){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $userlist = $this->input->post('userlist');
        $menulist = $this->input->post('menulist');
        $addcheck = $this->input->post('addcheck') ? 1 : 0;
        $editcheck = $this->input->post('editcheck') ? 1 : 0;
        $statuscheck = $this->input->post('statuscheck') ? 1 : 0;
        $removecheck = $this->input->post('removecheck') ? 1 : 0;

        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');

        $updatedatetime = date('Y-m-d H:i:s');

        if($recordOption == 1){
            // Insert for each selected menu
            foreach($menulist as $menu_id){
                $data = array(
                    'can_add' => $addcheck,
                    'can_edit' => $editcheck,
                    'can_statuschange' => $statuscheck,
                    'can_remove' => $removecheck,
                    'access_status' => '1',
                    'status' => '1',
                    'insertdatetime' => $updatedatetime,
                    'tbl_user_idtbl_user' => $userlist,
                    'tbl_menu_list_idtbl_menu_list' => $menu_id
                );
                $this->db->insert('tbl_privilege', $data);
            }
        } else {
            // Update single record - FIXED: Remove updateuser or make it conditional
            $data = array(
                'can_add' => $addcheck,
                'can_edit' => $editcheck,
                'can_statuschange' => $statuscheck,
                'can_remove' => $removecheck,
                'access_status' => '1',
                'updatedatetime' => $updatedatetime,
                'tbl_user_idtbl_user' => $userlist,
                'tbl_menu_list_idtbl_menu_list' => $menulist[0] // Take first menu
            );

            $this->db->where('idtbl_privilege', $recordID);
            $this->db->update('tbl_privilege', $data);
        }

        if($this->db->trans_status() === TRUE){
            $this->db->trans_commit();
            return true;
        } else {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function Userprivilegeedit(){
        $recordID = $this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_privilege');
        $this->db->where('idtbl_privilege', $recordID);
        $this->db->where('status', 1);

        $respond = $this->db->get();

        if($respond->num_rows() > 0){
            $menulistArray = array();
            $objmenulist = new stdClass();
            $objmenulist->menulistID = $respond->row(0)->tbl_menu_list_idtbl_menu_list;
            array_push($menulistArray, $objmenulist);

            $obj = new stdClass();
            $obj->id = $respond->row(0)->idtbl_privilege;
            $obj->add = $respond->row(0)->can_add;
            $obj->edit = $respond->row(0)->can_edit;
            $obj->statuschange = $respond->row(0)->can_statuschange;
            $obj->remove = $respond->row(0)->can_remove;
            $obj->user = $respond->row(0)->tbl_user_idtbl_user;
            $obj->menu = $menulistArray;

            echo json_encode($obj);
        }
    }

    public function Userprivilegestatus($x, $y){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $recordID = $x;
        $type = $y;
        $updatedatetime = date('Y-m-d H:i:s');

        $status_value = ($type == 1) ? 1 : (($type == 2) ? 2 : 3);

        $data = array(
            'status' => $status_value,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('idtbl_privilege', $recordID);
        $this->db->update('tbl_privilege', $data);

        if($this->db->trans_status() === TRUE){
            $this->db->trans_commit();
            return true;
        } else {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function get_user_privilege($menu_name){
        $user_id = $_SESSION['userid'];

        return $this->db->select('p.can_add, p.can_edit, p.can_statuschange, p.can_remove')
            ->from('tbl_privilege p')
            ->join('tbl_menu_list m', 'm.idtbl_menu_list = p.tbl_menu_list_idtbl_menu_list')
            ->where('m.menu_name', $menu_name)
            ->where('p.tbl_user_idtbl_user', $user_id)
            ->where('p.status', 1)
            ->get()
            ->row_array();
    }
}