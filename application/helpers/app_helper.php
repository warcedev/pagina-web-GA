<?php

// ------------------------------------------------------------------------

if ( ! function_exists('backend_assets'))
{
    /**
     * Backend assets path
     *
     * @return	string
     */
    function backend_assets()
    {
        $config = get_instance()->config;
        return $config->item('base_url')."/".$config->item('assets_backend');
    }
}

if ( ! function_exists('assets'))
{
    /**
     * assets path
     *
     * @return	string
     */
    function assets()
    {
        $config = get_instance()->config;
        return $config->item('base_url')."/".$config->item('assets');
    }
}

if ( ! function_exists('media'))
{
    /**
     * media assets path
     *
     * @return	string
     */
    function media()
    {
        $config = get_instance()->config;
        return $config->item('base_url')."/".$config->item('media');
    }
}

if ( ! function_exists('frontend_assets'))
{
    /**
     * Frontend assets path
     *
     * @return	string
     */
    function frontend_assets()
    {
        $config = get_instance()->config;
        return $config->item('base_url')."/".$config->item('assets_front_end');
    }
}

if ( ! function_exists('checkPermisoCrear'))
{
    /**
     * Check module access permission
     *
     * @return  string
     */
    function checkPermisoCrear($current)
    {
        $permisos = get_instance()->session->userdata('permisos');
        if($permisos === null){
            return false;
        } else if (isset($permisos[$current])) {
            $permiso = $permisos[$current];
            if ($permiso['crear']==='S') {
                return true;
            }
            return false;
        }else{
            return false;
        }
    }
}

if ( ! function_exists('checkPermisoEliminar'))
{
    /**
     * Check module access permission
     *
     * @return  boolean
     */
    function checkPermisoEliminar($current)
    {
        $permisos = get_instance()->session->userdata('permisos');
        if($permisos === null){
            return false;
        } else if (isset($permisos[$current])) {
            $permiso = $permisos[$current];
            if ($permiso['borrar']==='S') {
                return true;
            }
            return false;
        }else{
            return false;
        }
    }
}

if ( ! function_exists('checkPermiso'))
{
    /**
     * Check module access permission
     *
     * @return	string
     */
    function checkPermiso($current)
    {
        $permisos = get_instance()->session->userdata('permisos');
        $data = array('ref'=>current_url());
        get_instance()->session->set_flashdata($data);
        if ($permisos == null) {
            redirect(base_url('admin'));
        } else if (isset($permisos[$current])) {
            $permiso = $permisos[$current];
            if ($permiso['leer'] === 'S') {
                return true;
            } else {
                redirect(base_url() . 'cms/main');
            }
        } else {

            redirect(base_url() . 'cms/main');
        }
    }
}

if ( ! function_exists('isGranted'))
{
    /**
     * Check module access permission
     *
     * @return	string
     */
    function isGranted($modulo)
    {
        $permisos = get_instance()->session->userdata('permisos');
        if (isset($permisos[$modulo])) {
            $permiso = $permisos[$modulo];
            if ($permiso['leer'] === 'S') {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}

if ( ! function_exists('isLogged'))
{
    /**
     * Check session status
     */
    function isLogged()
    {
        $isLooged = get_instance()->session->userdata('logged');
        if(!$isLooged):
            redirect(base_url().'cms/main');
        endif;
    }
}

if ( ! function_exists('setActionButtons'))
{
    /**
     * set datatable actions buttons
     * @param $base
     * @param $action
     * @param $id
     * @param $icon
     * @param $title
     * @param bool $items
     * @param string $type
     * @return string
     */
    function setActionButtons($base,$action,$id,$icon,$title,$items = false,$type = '')
    {
        $href = sprintf("%s/%s/%s",$base,$action,$id);
        if(strlen($type)>0){
            $href .= "/".$type;
        }
        $isDelete = ($icon === "fa-remove")?true:false;
        $isCancel = ($icon === "fa-ban")?true:false;
        $isModal = ($action === "modal")?true:false;
        if($items):
            $result = sprintf(
                '<a href="%s" class="btn btn-icon btn-xs btn-inverse btn-rounded m-r-5" title="%s"> <span class="badge">%s</span> <i class="fa %s"></i> </a>',
                $href,$title,$items,$icon
            );
        else:
            if($isDelete):
                $result = sprintf(
                    '<a href="Javascript:;" onclick="checkDelete(this);" data-url="%s" class="btn btn-icon btn-xs btn-inverse btn-rounded m-r-5 btn-delete" title="%s"> <i class="fa %s"></i> </a>',
                    $href,$title,$icon
                );
            elseif ($isCancel):
                $result = sprintf(
                    '<a href="Javascript:;" onclick="checkCancel(this);" data-url="%s" class="btn btn-icon btn-xs btn-inverse btn-rounded m-r-5 btn-delete" title="%s"> <i class="fa %s"></i> </a>',
                    $href,$title,$icon
                );
            else:
                $result = sprintf(
                    '<a href="%s" class="btn btn-icon btn-xs btn-inverse btn-rounded m-r-5" title="%s"> <i class="fa %s"></i> </a>',
                    $href,$title,$icon
                );
            endif;
        endif;
        if ($isModal) {
             $result = sprintf(
                    '<a href="%s" data-toggle="modal" id="modal-call" pid="%s" class="btn btn-icon btn-xs btn-inverse btn-rounded m-r-5" title="%s"> <i class="fa %s"></i> </a>',
                    $base,$id,$title,$icon
                );
        }
        return $result;
    }
}

if ( ! function_exists('renderGallery'))
{
    /**
     * render a gallery box with thumbnails
     *
     * @param $files 
     * @param bool $title
     * @param $module
     * @return html
     */
    function renderGallery($files,$title,$module,$showDelete = true)
    {
        $title = ($title != NULL)?"<hr/><h4> <span class=\"fa fa-paperclip m-r-10 m-b-10\"></span> $title <span>(".count($files).")</span> </h4>":"";
        $output = "$title
        <div class=\"knv-gallery\">";
        foreach($files as $f):

            $allowFancybox = array('image','pdf','video');

            $mime = get_mime_by_extension($f->src); 
            $type = (fileTypeByMime($mime));
            $path = media().$module."/".$f->src;
            $thumbPath = media().$module."/thumbs/".$f->src;
            $deleteUrl = base_url()."cms/galerias/eliminarObjeto/".$f->id."/".$module;

            // BOTONES DE ACCION
            $btnAbrir = "<a class=\"btn btn-xs btn-success pull-right btn-abrir\" href=\"$path\" title=\"Abrir archivo\"><i class=\"fa fa-eye\"></i></a>";
            $btnEliminar = ($showDelete)?"<a class=\"btn btn-xs btn-danger pull-right m-r-5\" href=\"$deleteUrl\" title=\"Eliminar archivo\"><i class=\"fa fa-trash\"></i></a>":"";

            $preview_content = "<a class=\"icon\"> <i class=\"fa fa-file-$type-o\"></i> </a>";
            if(in_array($type,$allowFancybox)){
                $btnAbrir = "<a class=\"btn btn-xs btn-success pull-right btn-abrir\" id=\"$f->id\" href=\"javascript:;\" title=\"Abrir archivo\"><i class=\"fa fa-eye\"></i></a>";
                if($type === 'image'):
                    $preview_content = "<a href=\"$path\" data-fancybox=\"gallery\" id=\"item-$f->id\"><img src=\"$thumbPath\" /></a>";
                else:
                    $preview_content = "<a href=\"$path\" data-fancybox=\"gallery\" id=\"item-$f->id\" class=\"icon\"> <i class=\"fa fa-file-$type-o\"></i> </a>";
                endif;
            }



            $output .= "
            <div class=\"file-box\">
                <div class=\"file-content\">
                    <div class=\"preview\">
                        $preview_content
                    </div>
                </div>
                <div class=\"file-footer\">
                    <div class=\"caption\">$f->src</div>
                    <div class=\"actions\">
                        $btnAbrir
                        $btnEliminar
                    </div>
                </div>
            </div>
            ";
        endforeach;
        $output .="
            <div class=\"clearfix\"></div>
        </div>
        ";
        return $output;
    }
}

if ( ! function_exists('renderMessages'))
{
    /**
     * render la grilla de mensajes
     *
     * @param $mensajes
     * @return string
     */
    function renderMessages($mensajes)
    {
        $output = "
        <table class=\"table table-hover mails\">
            <tbody>";

        foreach ($mensajes as $m ):
            $classRow = ($m->leido == NULL)?'active':'';
            $iconAttachments = (count($m->adjuntos) > 0)?'<i class="fa fa-paperclip"></i>':'';
            $urlMessage = base_url().'cms/mensajes/ver/'.$m->id;
            $dateMessage = (!$m->today)?$m->fecha.' '.$m->hora:$m->hora;
            $output.="<tr class=\"$classRow\">
                <td class=\"mail-select\"> <label class=\"cr-styled\"> <input type=\"checkbox\" name=\"mid[]\" value=\"$m->id\"><i class=\"fa\"></i> </label> </td>
                <td class=\"mail-rateing\">$iconAttachments</td>
                <td>".$m->de->nombre."</td>
                <td> <a href=\"$urlMessage\"></i>$m->asunto</a> </td>
                <td></td>
                <td class=\"text-right\"> $dateMessage </td>
            </tr>";
        endforeach;

        $output.="
            </tbody>
        </table>";

        return $output;
    }
}

if ( ! function_exists('happyBirthday'))
{
    /**
     * render a gallery box with thumbnails
     * @param $date
     * @return bool
     */
    function happyBirthday($date)
    {
        $curr_date=date("m-d");
        $the_date=substr($date, 5,5);
        
        return ($the_date === $curr_date)? true:false;
    }
}

if ( ! function_exists('isToday'))
{
    /**
     * render a gallery box with thumbnails
     * @param $date
     * @return bool
     */
    function isToday($date)
    {
        $curr_date=strtotime(date("Y-m-d H:i:s"));
        $the_date=strtotime($date);
        $diff=floor(($curr_date-$the_date)/(60*60*24));
        return ($diff == 0)?true:false;
    }
}

if ( ! function_exists('tagEstado'))
{
    /**
     * render tag estado seguimiento
     * @param $tag
     * @return string
     */
    function tagEstado($tag)
    {
        switch(strtoupper($tag)){
            case 'CANCELADO': $result = sprintf('<span class="label label-danger"><span>&nbsp;%s&nbsp;</span></span>',$tag); break;
            case 'CONFIRMADO': $result = sprintf('<span class="label label-success"><span>&nbsp;%s&nbsp;</span></span>',$tag); break;
            case 'PENDIENTE': $result = sprintf('<span class="label label-default"><span>&nbsp;%s&nbsp;</span></span>',$tag); break;
            case 'MODIFICADO': $result = sprintf('<span class="label label-warning"><span>&nbsp;%s&nbsp;</span></span>',$tag); break;
            default: $result = sprintf('<span class="label label-info"><span>&nbsp;%s&nbsp;</span></span>',$tag); break;
        }
        return $result;
    }
}

if ( ! function_exists('wrapUser'))
{
    /**
     * wrap user data (mensaes y notificaciones)
     * @param $user
     * @return string
     */
    function wrapUser($user)
    {
        return array(
            'id' => $user->id,
            'name' => $user->nombre,
            'email' => $user->email
        );
    }
}

if ( ! function_exists('getUsuario'))
{
    /**
     * @param $users
     * @return string
     */
    function getNombreUsuario($users,$uid)
    {
        $nombreUsuario = "";
        foreach($users as $user):
            if($user->id==$uid){
                $nombreUsuario = (is_null($user->prefijo))?$user->nombre:$user->prefijo.' '.$user->nombre;
                break;
            }
        endforeach;
        return $nombreUsuario;
    }
}

if ( ! function_exists('getAtributoUsuario'))
{
    /**
     * @param $users
     * @param $uid
     * @param $attr
     * @return string
     */
    function getAtributoUsuario($users, $uid, $attr)
    {
        $attrUsuario = false;
        foreach($users as $user):
            if($user->id==$uid){
                foreach($user->attr as $key => $value):
                    if($attr == $key):
                        $attrUsuario = $value; break;
                    endif;
                endforeach;
            }
        endforeach;
        return $attrUsuario;
    }
}

if ( ! function_exists('cleanMessage'))
{
    /**
     * remove breaks lines from html validations text
     * @param $msg
     * @return mixed
     */
    function cleanMessage($msg)
    {
        return str_replace("\n","",$msg);
    }
}

if ( ! function_exists('getAttributeName'))
{
    /**
     * remove breaks lines from html validations text
     * @param $name
     * @return mixed
     * @internal param $msg
     */
    function getAttrName($name)
    {
        return ucfirst(str_replace("_"," ",$name));
    }
}

if ( ! function_exists('getSerieTipo'))
{
    /**
     * remove breaks lines from html validations text
     * @param $tipo
     * @return stdClass
     */
    function getSerieTipo($tipo)
    {
        $series = array2Object(unserialize(SERIES));
        $r = [];
        foreach ($series as $key => $serie):
            if($serie->tipo_comprobante == $tipo):
                $r[] = array('value'=>$key,'option'=>$key);
            endif;
        endforeach;
        return $r;
    }
}

if ( ! function_exists('formatoNroComprobante'))
{
    /**
     * Formatea el nro de comprobante rellenando con 0s a la izquierda
     * @param $nro_comprobante
     * @return string
     */
    function formatoNroComprobante($nro_comprobante)
    {
        $r = str_pad((string)$nro_comprobante,7,"0",STR_PAD_LEFT);
        return $r;
    }
}

if ( ! function_exists('diferenciaFechas'))
{
    /**
     * Calcula la diferencia entre dos fechas segun el parametro especificado
     * @param $fromDate
     * @param $toDate
     * @param string $format
     * @return string
     */
    function diferenciaFechas($fromDate,$toDate,$format = '%a')
    {
        $datetime1 = new date_create($fromDate);
        $datetime2 = new date_create($toDate);
        $interval = date_diff($datetime1,$datetime2);
        return $interval->format($format);
    }
}

if ( ! function_exists('limpiarUbicacion'))
{
    /**
     * Limpia indice de matriz de ubicaciones
     */
    function limpiarUbicacion($valor)
    {
        if(is_numeric($valor)){
            $value = (int)$valor;
            $result = (($value-1)>=0)?($value-1):0;
        }else{
            $result = 0;
        }
        return $result;
    }
}

if ( ! function_exists('getUnidadMedida'))
{
    /**
     * Limpia indice de matriz de ubicaciones
     */
    function getUnidadMedida($unidades,$mid,$base = false)
    {
        $unidad = "";
        foreach ($unidades as $um):
            if ($um->id == $mid) {
                if(!$base){
                    $desc = explode(' ',$um->descripcion);
                    $unidad = ($desc[1]);
                    break;
                }else{
                    if((int)$um->factor == 1){
                        $desc = explode(' ',$um->descripcion);
                        $unidad = ($desc[1]);
                        break;
                    }
                }

            }
        endforeach;
        return $unidad;
    }
}

if ( ! function_exists('formatoEdad'))
{
    /**
     * Formatea edad del usuario en años, meses y dias
     */
    function formatoEdad($fnacimiento,$explode = false)
    {
        $interval = "";
        if(!$explode):
            $dateA = new DateTime($fnacimiento.' '.date('H:i:s'));
            $dateB = $dateA->diff(new DateTime(date('Y-m-d H:i:s')));
            $output = "$dateB->y año(s), $dateB->m mes(es), $dateB->d día(s)";
        else:
            $date_string = $fnacimiento;
            $dateArr = explode(', ',$date_string);
            $y = explode(' ',$dateArr[0]); $y = $y[0];
            $m = explode(' ',$dateArr[1]); $m = $m[0];
            $d = explode(' ',$dateArr[2]); $d = $d[0];
            $dateA = new DateTime(date('Y-m-d H:i:s'));
            $interval = "P".$y."Y".$m."M".$d."D";
            $dateB = $dateA->sub(new DateInterval($interval));
            $output = $dateB->format('Y-m-d');
        endif;

        return $output;
    }
}

if ( ! function_exists('contienePalabra'))
{
    /**
     * Formatea edad del usuario en años, meses y dias
     */
    function contienePalabra($string,$search)
    {
        $regex = "/$search/";
        preg_match($regex, $string, $matches);
        return (count($matches)>0);
    }
}
