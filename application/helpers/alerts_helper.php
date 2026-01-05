<?php

if (!function_exists('showMessage')) {
    /***************************
     */
    function showMessage($pData) {
        $msg = '<div class="notify %s">
            <a href="javascript:;" class="close">&times;</a>
            <h3>Mensaje del sistema</h3>
            %s
        </div> <!-- .notify {msg}-->';
        $output = $alertClassMod = "";
        $ci =& get_instance();
        $data = array2Object($pData);
        if(isset($data->tipo)){
            switch($data->tipo){
                case 1: $alertClassMod = "notify-error"; break;
                case 2: $alertClassMod = "notify-success"; break;
            }
            $output = sprintf($msg,$alertClassMod,$data->msg);
        }else if($ci->session->flashdata('tipo')){
            switch($ci->session->flashdata('tipo')){
                case 1: $alertClassMod = "notify-error"; break;
                case 2: $alertClassMod = "notify-success"; break;
            }
            $output = sprintf($msg,$alertClassMod,$ci->session->flashdata('msg'));
        }        
        return $output;
    }
}
