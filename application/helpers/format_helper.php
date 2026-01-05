<?php

if (!function_exists('formatoFecha')) {
    /***************************
     * @name formatoFecha
     * @description formatea la fecha yyyy-mm-dd a dd/mm/yyyy
     * @param $date
     * @return string
     */
    function formatoFecha($date, $truncar = false) {
        $output = "";
        $CI =& get_instance();
        $baseArr = explode(' ',$date);
        if(count($baseArr)>1){
            $auxArr = explode('-',$baseArr[0]);
            if(count($auxArr) > 1){
                $output = implode('/',array_reverse($auxArr));
            }else{
                $auxArr = explode('/',$baseArr[0]);
                if(count($auxArr)> 1){
                    $output = implode('/',array_reverse($auxArr));
                }
            }
            if(!$truncar){
                $output.=" ".$baseArr[1];
            }
        }else{
            $auxArr = explode('-',$date);
            if(count($auxArr) > 1){
                $output = implode('/',array_reverse($auxArr));
            }else{
                $auxArr = explode('/',$date);
                if(count($auxArr)> 1){
                    $output = implode('/',array_reverse($auxArr));
                }
            }
        }

        return $output;
    }
}

if (!function_exists('formatoFechaDB')) {
    /****************************
     * @name formatoFechaDB
     * @description formatea la fecha dd/mm/yyyy a yyyy-mm-dd
     * @param $date
     * @return string
     */
    function formatoFechaDB($date){
        $output = "";
        $auxArr = explode('-',$date);
        if(count($auxArr) > 1){
            $output = implode('-',array_reverse($auxArr));
        }else{
            $auxArr = explode('/',$date);
            if(count($auxArr)> 1){
                $output = implode('-',array_reverse($auxArr));
            }
        }
        return $output;
    }
}

if (!function_exists('formatoMoneda')) {
    /****************************
     * @name formatoMoneda
     * @description formatea numeros a monedas
     * @param $amount
     * @return float
     */
    function formatoMoneda($amount){
        $output = number_format($amount,2,',','.');
        $output = rtrim($output,'0');
        $output = rtrim($output,',');
        return $output;
    }
}

if (!function_exists('clearFont')) {
    function clearFont($string){
        $output = str_replace('Arial','MetaPro-Norm',$string);
        return str_replace('font-size: 10pt','font-size: 12pt',$output);
    }
}

if (!function_exists('formatoDecimal')) {
    /****************************
     * @param $number
     * @param int $pres
     * @return float
     * @internal param $formatoDecimal
     * @description formatea numeros decimales
     */
    function formatoDecimal($number,$pres = 2){
        $output = number_format($number,$pres,',','.');
        $output = rtrim($output,'0');
        return rtrim($output,',');
    }
}

if (!function_exists('formatoNumeroDB')) {
    /****************************
     * @param $number
     * @param $pres
     * @return float
     * @internal param $formatoNumeroDB
     * @description formatea numeros para guardar en la base de datos
     */
    function formatoNumeroDB($number,$pres = 2){
        $comma_pos = (!strpos($number,','))?-1:strpos($number,',');
        $dot_pos = (!strpos($number,'.'))?-1:strpos($number,'.');
        if(!is_numeric($number)){
            if($comma_pos < $dot_pos){
                if($comma_pos < 0 ):
                    $r = str_replace('.','',$number);
                else:
                    $r = str_replace(',','',$number);
                endif;
            }else{
                if($dot_pos < 0):
                    $r = str_replace(',','.',$number);
                else:
                    $r = str_replace('.','',$number);
                    $r = str_replace(',','.',$r);
                endif;
            }
        }else{
            if($comma_pos < $dot_pos){
                if($comma_pos < 0 ):
                    $r = str_replace('.','',$number);
                else:
                    $r = str_replace(',','',$number);
                endif;
            }else{
                if($dot_pos < 0):
                    $r = str_replace(',','.',$number);
                else:
                    $r = str_replace('.','',$number);
                    $r = str_replace(',','.',$r);
                endif;
            }
        }

        $output =  number_format($r,$pres,'.','');
        $output = rtrim($output,'0');
        $output = rtrim($output,'.');
        return $output;
    }
}

if (!function_exists('array2Object')) {
    /****************************
     * @name array2Object
     * @description convierte un array asociativo a un objeto de php
     * @param $dataArr
     * @return stdClass
     */
    function array2Object($dataArr){
        $output = array();
        if(is_array($dataArr)){
            $output = $dataArr;
        }
        return json_decode(json_encode($output));
    }
}

if (!function_exists('json2Object')) {
    /****************************
     * @name json2Object
     * @description convierte una cadena json a un objeto de php
     * @param $dataString
     * @return stdClass
     */
    function json2Object($dataString){
        $output = array();
        if(is_string($dataString)){
            $output = $dataString;
        }
        return json_decode($output);
    }
}

if (!function_exists('fileTypeByMime')) {
    /****************************
     * @name fileTypeByMime
     * @description
     * @param $dataString
     * @return string
     */
    function fileTypeByMime($dataString){
        switch($dataString){
            case "image/gif"                        :
            case "image/jpeg"                       :
            case "image/png"                        : $result = "image"; break;
            case "video/mp4"                        : $result = "video"; break;
            case "application/pdf"                  : $result = "pdf"; break;
            case "application/powerpoint"           :
            case "application/vnd.ms-powerpoint"    : $result = "office"; break;
            case "application/vnd.ms-excel"         : $result = "xls"; break;
            case "application/msword"               : $result = "office"; break;
            default                                 : $result = "file"; break;
        }
        return $result;
    }
}

