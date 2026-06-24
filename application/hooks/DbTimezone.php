<?php defined('BASEPATH') OR exit('No direct script access allowed');

class DbTimezone {
    public function set() {
        $CI = &get_instance();
        if (isset($CI->db)) {
            // MySQL offset for Asia/Colombo
            $CI->db->query("SET time_zone = '+05:30'");
        }
    }
}
