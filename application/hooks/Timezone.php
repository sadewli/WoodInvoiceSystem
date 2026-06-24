<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Timezone {
    public function set() {
        // Sri Lanka Time
        date_default_timezone_set('Asia/Colombo'); // UTC+05:30
    }
}
