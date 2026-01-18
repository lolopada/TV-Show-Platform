<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function isSession(){
    $CI =& get_instance();
    $CI->load->library('session');
    if($CI->session->userdata('id') === NULL){
        return FALSE;
    }
    return TRUE;
}