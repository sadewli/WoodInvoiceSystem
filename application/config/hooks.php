<?php defined('BASEPATH') OR exit('No direct script access allowed');

$hook['pre_system'][] = [
    'class'    => 'Timezone',
    'function' => 'set',
    'filename' => 'Timezone.php',
    'filepath' => 'hooks',
    'params'   => []
];

$hook['post_controller_constructor'][] = [
    'class'    => 'DbTimezone',
    'function' => 'set',
    'filename' => 'DbTimezone.php',
    'filepath' => 'hooks',
    'params'   => []
];
