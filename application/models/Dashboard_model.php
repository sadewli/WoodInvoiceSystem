<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    /* ================= SUMMARY ================= */

    public function pallet_summary(){
    return $this->db->select('pt.pallet_name AS pallet_type, SUM(d.quantity) as qty')
                    ->from('tbl_delivery_porder_detail d')
                    ->join('tbl_pallet_types pt','pt.idtbl_pallet_types = d.pallet_type_id')
                    ->group_by('pt.idtbl_pallet_types')
                    ->get()
                    ->result();
}


    public function total_orders(){
        return $this->db->count_all('tbl_delivery_porder');
    }

    public function orders_by_status($status){
        return $this->db->where('status',$status)
                        ->count_all_results('tbl_delivery_porder');
    }

    /* ================= DELIVERY DATES ================= */

    public function today_deliveries(){
        return $this->db->where('item_date',date('Y-m-d'))
                        ->where('status !=',5)
                        ->count_all_results('tbl_delivery_porder_detail');
    }

    public function next_7_days(){
        return $this->db->where('item_date >=',date('Y-m-d'))
                        ->where('item_date <=',date('Y-m-d',strtotime('+7 days')))
                        ->count_all_results('tbl_delivery_porder_detail');
    }

    public function overdue_deliveries(){
        return $this->db->where('item_date <',date('Y-m-d'))
                        ->where('status !=',5)
                        ->count_all_results('tbl_delivery_porder_detail');
    }

    /* ================= CHANGED DATES ================= */

    public function changed_dates_count(){
        return $this->db->count_all('tbl_delivery_porder_changed_date');
    }

    public function recent_changed_dates(){
        return $this->db->order_by('insertdatetime','DESC')
                        ->limit(5)
                        ->get('tbl_delivery_porder_changed_date')
                        ->result();
    }

    /* ================= CUSTOMER SUMMARY ================= */

    public function top_customers(){
        return $this->db->select('c.customer_name, SUM(d.quantity) qty')
                        ->from('tbl_delivery_porder p')
                        ->join('tbl_customer_master c','c.idtbl_customer_master=p.tbl_customer_idtbl_customer')
                        ->join('tbl_delivery_porder_detail d','d.tbl_delivery_porder_idtbl_delivery_porder=p.idtbl_delivery_porder')
                        ->group_by('c.idtbl_customer_master')
                        ->order_by('qty','DESC')
                        ->limit(5)
                        ->get()->result();
    }

    /* ================= PALLET SUMMARY ================= */


    /* ================= LOCATION SUMMARY ================= */

    public function top_locations(){
        return $this->db->select('delivery_location_name, SUM(quantity) qty')
                        ->from('tbl_delivery_porder_detail')
                        ->group_by('delivery_location_name')
                        ->order_by('qty','DESC')
                        ->limit(5)
                        ->get()->result();
    }

    /* ================= USER ACTIVITY ================= */

    public function user_activity(){
        return $this->db->select('u.name, COUNT(p.idtbl_delivery_porder) total')
                        ->from('tbl_delivery_porder p')
                        ->join('tbl_user u','u.idtbl_user=p.tbl_user_idtbl_user')
                        ->group_by('u.idtbl_user')
                        ->get()->result();
    }

    public function recent_orders(){
        return $this->db->order_by('insertdatetime','DESC')
                        ->limit(5)
                        ->get('tbl_delivery_porder')
                        ->result();
    }
}
