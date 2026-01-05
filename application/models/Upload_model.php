<?php 
class Upload_model extends CI_Model{
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	upload_model.php
	 * Descripción:	Modelo del modulo de upload
	 */
	
	var $img_path 		= "";
	var $img_path_url	= "";
	var $folders		= array();
	var $config			= array();
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('class_upload');
		//$this->load->library('upload');
		$this->folders = array('90x90','150x150','216x216','slider','header','800xN','thumbs'); 
		$this->config = array(
			'allowed_types' => 'jpg|jpeg|gif|png',
			'upload_path' => '',
			'max_size' => 8000
		);
	}
	
	function proc_slider($file,$modulo,$size)
	{
		$data = array();
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$foo = new upload($_FILES[$file]);
		$file_name = uniqid();
		if ($foo->uploaded) {
			$d = explode('x',$size);
			// ---> GENERAMOS EL THUMBNAIL
			$foo->file_new_name_body	= 'cp_'.$file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
			$foo->image_ratio_crop     	= true;
			$foo->image_x              	= 150;
			$foo->image_y              	= 150;
			$foo->process(sprintf('%s/thumbs/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			// ---> GENERAMOS EL SLIDER
			$foo->file_new_name_body	= 'cp_'.$file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
			$foo->image_ratio_crop     	= true;
			$foo->image_x              	= $d[0];
			$foo->image_y              	= $d[1];
			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			$data = array('status' 	=> true,
						  'error' 	=> $status,
						  'file' 	=> $foo->file_dst_name);
		}else{
			$status[] = $foo->error;
			$data = array('status' 	=> false,
						  'error' 	=> $status,
						  'data'	=> $this->img_path.'/'.$file);
		}
		$foo->clean();
		return $data;
	}
	
	function proc_img_articulo($file,$modulo,$size)
	{
		$data = array();
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		//$foo = new upload($_FILES[$file]);
		$foo = new upload($file);
		$t = unserialize(ART_THUMB);
		$b = unserialize(ART_IMG);
		$file_name = 'cp_'.uniqid();
		if ($foo->uploaded) {

			// ---> GENERAMOS EL THUMBNAIL
			$foo->file_new_name_body	= $file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
			$foo->image_ratio_crop     	= true;
			$foo->image_x              	= $t['w'];
			$foo->image_y              	= $t['h'];
			$foo->process(sprintf('%s/thumbs/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			// ---> GENERAMOS LA IMAGEN DEL ARTÍCULO
			$foo->file_new_name_body	= $file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
			$foo->image_ratio_crop     	= true;
			$foo->image_x              	= $b['w'];
			$foo->image_y              	= $b['h'];

			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			$data = array(
				'status' 	=> true,
				'error' 	=> $status,
				'file' 	=> $foo->file_dst_name
			);
		}else{
			$status[]	= $foo->error;

			$data 		= array(
				'status' 	=> false,
				'error' 	=> $status,
				'data'		=> $this->img_path.'/'.$file_name
			);
		}
		$foo->clean();
		return $data;
	}

	function proc_img($file,$modulo,$size)
	{
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$foo = new upload($file);
		$t = $size->thumb;
		$b = $size->big;
		$file_name = 'cp_'.uniqid();
		if ($foo->uploaded) {

			// ---> GENERAMOS EL THUMBNAIL
			$foo->file_new_name_body	= $file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
            if($t->w == 0 and $t->h > 0){
                // calculamos el ancho a partir del alto y mantenemos el ratio
                $foo->image_ratio_x     = true;
                $foo->image_y           = $t->h;
            }else if($t->w > 0 and $t->h == 0){
                // calculamos el alto a partir del ancho y mantenemos el ratio
                $foo->image_ratio_y     = true;
                $foo->image_x           = $t->w;
            }else{
                // resize y crop según el ancho y alto del parametro
			    $foo->image_ratio_crop  = true;
                $foo->image_x           = $t->w;
                $foo->image_y           = $t->h;
            }
			$foo->process(sprintf('%s/thumbs/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;

			// ---> GENERAMOS LA IMAGEN DEL ARTÍCULO
			$foo->file_new_name_body	= $file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
            if($b->w == 0 and $b->h > 0){
                // calculamos el ancho a partir del alto y mantenemos el ratio
                $foo->image_ratio_x     = true;
                $foo->image_y           = $b->h;
            }else if($b->w > 0 and $b->h == 0){
                // calculamos el alto a partir del ancho y mantenemos el ratio
                $foo->image_ratio_y     = true;
                $foo->image_x           = $b->w;
            }else{
                // resize y crop según el ancho y alto del parametro
                $foo->image_ratio_crop  = true;
                $foo->image_x           = $b->w;
                $foo->image_y           = $b->h;
            }

			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			$data = array(
				'status' 	=> true,
				'error' 	=> $status,
				'file' 	=> $foo->file_dst_name
			);
		}else{
			$status[]	= $foo->error;
			$data 		= array(
				'status' 	=> false,
				'error' 	=> $status,
				'data'		=> $this->img_path.'/'.$file_name
			);
		}
		$foo->clean();
		return $data;
	}
	
	function proc_img_categoria($file,$modulo,$size)
	{
		$data = array();
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$foo = new upload($_FILES[$file]);
		$file_name = 'cp_'.uniqid();
		if ($foo->uploaded) {
			$d = explode('x',$size);
			
			// ---> GENERAMOS EL THUMBNAIL
			$foo->file_new_name_body	= $file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
			$foo->image_ratio_crop     	= true;
			$foo->image_x              	= $d[0];
			$foo->image_y              	= $d[1];
			$foo->process(sprintf('%s/thumbs/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			// ---> GENERAMOS LA IMAGEN DE LA CATEGORIA
			$foo->file_new_name_body	= 'cp_'.$file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
			$foo->image_ratio_crop     	= true;
			$foo->image_x              	= 980;
			$foo->image_y              	= 315;
			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			$data = array('status' 	=> true,
						  'error' 	=> $status,
						  'file' 	=> $foo->file_dst_name);
		}else{
			$status[] = $foo->error;
			$data = array('status' 	=> false,
						  'error' 	=> $status,
						  'data'	=> $this->img_path.'/'.$file);
		}
		$foo->clean();
		return $data;
	}
	
	function proc_img_categoria_1st($file,$modulo,$size)
	{
		$data = array();
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$foo = new upload($_FILES[$file]);
		if ($foo->uploaded) {
			$d = explode('x',$size);
			// ---> GENERAMOS LA IMAGEN DEL ARTÍCULO
			if(is_numeric($d[1])){
				$foo->image_resize         = true;
				$foo->image_ratio          = true;
				$foo->image_ratio_crop     = true;
				$foo->image_x              = $d[0];
				$foo->image_y              = $d[1];
			}else{
				$foo->image_resize          = true;
				$foo->image_ratio_y         = true;
				$foo->image_x              = $d[0];	
			}
			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			$data = array('status' 	=> true,
						  'error' 	=> $status,
						  'file' 	=> $foo->file_dst_name);
		}else{
			$status[] = $foo->error;
			$data = array('status' 	=> false,
						  'error' 	=> $status,
						  'data'	=> $this->img_path.'/'.$file);
		}
		$foo->clean();
		return $data;
	}
	
	function proc_img_galeria($file,$modulo,$size)
	{
		$data = array();
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$foo = new upload($_FILES[$file]);
		if ($foo->uploaded) {
			$d = explode('x',$size);
			// ---> GENERAMOS EL THUMBNAIL
			$foo->image_resize         = true;
			$foo->image_ratio          = true;
			$foo->image_ratio_crop     = true;
			$foo->image_x              = 150;
			$foo->image_y              = 150;
			$foo->process(sprintf('%s/thumbs/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			// ---> GENERAMOS EL SLIDER
			$foo->image_resize         = true;
			$foo->image_ratio          = true;
			$foo->image_ratio_crop     = true;
			$foo->image_x              = $d[0];
			$foo->image_y              = $d[1];
			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			$data = array('status' 	=> true,
						  'error' 	=> $status,
						  'file' 	=> $foo->file_dst_name);
		}else{
			$status[] = $foo->error;
			$data = array('status' 	=> false,
						  'error' 	=> $status,
						  'data'	=> $this->img_path.'/'.$file);
		}
		$foo->clean();
		return $data;
	}
	
	function proc_marca_logo($file,$modulo)
	{
		$data = array();
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$e = array('150x100','90x90');
		$foo = new upload($_FILES[$file]);
		if ($foo->uploaded) {
			foreach($e as $f){
				$foo->image_resize         = true;
				$foo->image_ratio          = true;
				$foo->image_ratio_crop     = true;
				$d = explode('x',$f);
				$foo->image_x              = $d[0];
				$foo->image_y              = $d[1];
				$foo->process(sprintf('%s/%s/',$this->img_path,$f));
				$status[$f] = ($foo->processed)?'ok':$foo->error;
			}
			$data = array('status' 	=> true,
						  'error' 	=> $status,
						  'file' 	=> $foo->file_dst_name);
		}else{
			$status[] = $foo->error;
			$data = array('status' 	=> false,
						  'error' 	=> $status,
						  'data'	=> $this->img_path.'/'.$file);
		}
		$foo->clean();
		return $data;
	}

	function proc_img_dpto($file,$modulo)
	{
		$data = array();
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$b = unserialize(DPTO_THUMB);
		$foo = new upload($_FILES[$file]);
		if ($foo->uploaded) {
			$foo->image_resize         = true;
			$foo->image_ratio          = true;
			$foo->image_ratio_crop     = true;
			$foo->image_x              = $b['w'];
			$foo->image_y              = $b['h'];
			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			$data = array('status' 	=> true,
				'error' 	=> $status,
				'file' 	=> $foo->file_dst_name);
		}else{
			$status[] = $foo->error;
			$data = array('status' 	=> false,
				'error' 	=> $status,
				'data'	=> $this->img_path.'/'.$file);
		}
		$foo->clean();
		return $data;
	}
	
	function proc_img_producto($file,$modulo,$size)
	{
		$data = array();
		$status = array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$foo = new upload($file);
		$file_name = uniqid();
		if ($foo->uploaded) {

			$t = unserialize(PROD_THUMB);
			$b = unserialize(PROD_IMG);

			// ---> GENERAMOS EL THUMBNAIL
			$foo->file_new_name_body	= 'cp_'.$file_name;
			$foo->image_resize         	= true;
			$foo->image_ratio          	= true;
			$foo->image_ratio_crop     	= true;
			$foo->image_x              	= $t['w'];
			$foo->image_y              	= $t['h'];
			$foo->process(sprintf('%s/thumbs/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			// ---> GENERAMOS LA IMAGEN
			$foo->file_new_name_body	= 'cp_'.$file_name;

			$foo->image_resize         = true;
			$foo->image_ratio          = true;
			$foo->image_ratio_crop     = true;
			$foo->image_x              = $b['w'];
			$foo->image_y              = $b['h'];

			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			
			$data = array('status' 	=> true,
						  'error' 	=> $status,
						  'file' 	=> $foo->file_dst_name);
		}else{
			$status[] = $foo->error;
			$data = array('status' 	=> false,
						  'error' 	=> $status,
						  'data'	=> NULL);
		}
		$foo->clean();
		return $data;
	}
	
	function proc_file_producto($file,$modulo)
	{
		$data			= array();
		$status 		= array();
		$this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
		$foo 			= new upload($file);
		$file_name 		= uniqid();
		if ($foo->uploaded) {
			// ---> PROCESAMOS EL ARCHIVO
			$foo->file_new_name_body = 'cp_'.$file_name;
			$foo->process(sprintf('%s/',$this->img_path));
			$status[] = ($foo->processed)?'ok':$foo->error;
			$data = array('status' 	=> true,
						  'error' 	=> $status,
						  'file' 	=> $foo->file_dst_name);
		}else{
			$status[] = $foo->error;
			$data = array('status' 	=> false,
						  'error' 	=> $status,
						  'data'	=> NULL);
		}
		$foo->clean();
		return $data;
	}

    function proc_file($file,$modulo)
    {
        $data			= array();
        $status 		= array();
        $this->img_path = realpath(APPPATH . '../assets/media/'.$modulo.'/');
        $foo 			= new upload($file);
        $file_name 		= uniqid();
        if ($foo->uploaded) {
            // ---> PROCESAMOS EL ARCHIVO
            $foo->file_new_name_body = 'cp_'.$file_name;
            $foo->process(sprintf('%s/',$this->img_path));
            $status[] = ($foo->processed)?'ok':$foo->error;
            $data = array('status' 	=> true,
                'error' 	=> $status,
                'file' 	=> $foo->file_dst_name);
        }else{
            $status[] = $foo->error;
            $data = array('status' 	=> false,
                'error' 	=> $status,
                'data'	=> NULL);
        }
        $foo->clean();
        return $data;
    }
	
	// ---> MISCELANEOS FX

	function fileArray()
	{
		$files = array();
		if(count($_FILES) > 0){
			foreach($_FILES as $f){
				$i=0;
				if(is_array($f['name'])){
					foreach($f['name'] as $v){
						$ext = explode('/',$f['type'][$i]);
						$files[] = array(
							'name'		=> $v,
							'type'		=> $f['type'][$i],
							'tmp_name'	=> $f['tmp_name'][$i],
							'error'		=> $f['error'][$i],
							'size'		=> $f['size'][$i],
							'mime'		=> (isset($ext[1]))?$ext[1]:NULL
						);
						$i++;
					}
				}
			} // ---> end files each
		}
		return $files;
	}
	
}