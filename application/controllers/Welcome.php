<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Cart $cart
 * @property Userinfo $Userinfo
 * @property Commeninfo $Commeninfo
 */

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->view('login');
	}
	public function LoginUser(){
		$this->load->model('Userinfo');
        $result=$this->Userinfo->LoginUser();
		// print_r($result);
        if($result!=false){
            $user_data=array(
                'userid'=>$result->idtbl_user,
                'name'=>$result->name,
                'type'=>$result->idtbl_user_type,
                'typename'=>$result->usertype,
                'loggedin'=>true
            );

			$this->session->set_userdata($user_data);
			
			redirect('Welcome/Dashboard');            
        }
        else{
            $this->session->set_flashdata('msg', 'Invalid Username or password');
            redirect();
        }
	}



	public function Logout(){
        $this->session->unset_userdata('userid');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('type');
        $this->session->unset_userdata('typename');
        $this->session->unset_userdata('loggedin');
        $this->cart->destroy();
        redirect(base_url());
    }
	public function Dashboard(){
    $this->load->model('Commeninfo');
    $this->load->model('Dashboard_model');

    $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();

    // Summary
    $data['total']       = $this->Dashboard_model->total_orders();
    $data['active']      = $this->Dashboard_model->orders_by_status(1);
    $data['processing']  = $this->Dashboard_model->orders_by_status(3);
    $data['dispatched']  = $this->Dashboard_model->orders_by_status(4);
    $data['completed']   = $this->Dashboard_model->orders_by_status(5);
    $data['cancelled']   = $this->Dashboard_model->orders_by_status(6);

    // Dates
    $data['today']       = $this->Dashboard_model->today_deliveries();
    $data['next7']       = $this->Dashboard_model->next_7_days();
    $data['overdue']     = $this->Dashboard_model->overdue_deliveries();

    // Others
    $data['changed_total'] = $this->Dashboard_model->changed_dates_count();
    $data['changed_recent']= $this->Dashboard_model->recent_changed_dates();
    $data['customers']     = $this->Dashboard_model->top_customers();
    $data['pallets']       = $this->Dashboard_model->pallet_summary();
    $data['locations']     = $this->Dashboard_model->top_locations();
    $data['users']         = $this->Dashboard_model->user_activity();
    $data['recent_orders'] = $this->Dashboard_model->recent_orders();

    $this->load->view('dashboard',$data);
}
}

