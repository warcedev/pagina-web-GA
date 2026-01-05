<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); ?>
<?php
class Email_model extends CI_Model {
	
	/**
	 * File: email_model.php
	 * Version: 0.1
	 * Author: Carlos Martínez para Kanvas
	 * Descripci�n: Modelo para los EMAIL
	 */
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();
		$this->load->library('email');
		$this->load->library('php_mailer');
    }
	
	function send_mail($to,$name,$from,$subject,$msg)
	{
		$bcc =  array(
			'Development'	=>'karlos@kanvaslab.com'
		);
		$logo	= realpath(str_replace("\\", "/", APPPATH). '../assets/cms/images/cms/logo_email.png');
		try{
			$mail = new PHPMailer(TRUE); 								
			$body = $msg;
			$mail->IsSMTP();
			$mail->SMTPAuth   	= true;								
			$mail->SMTPSecure 	= "ssl";
			$mail->Host 		= "nippon.websitewelcome.com";
			$mail->Username 	= "desa@kanvaslab.com";
			$mail->Password 	= "TTWm3kKdhlLo";
			$mail->Port 		= 465;
			$mail->From       	= "desa@kanvaslab.com";
			$mail->FromName   	= $from;
			$mail->Subject		= $subject;
			$mail->AddEmbeddedImage($logo,'logo',$logo);
			$mail->AddAddress($to,$name);
			foreach($bcc as $key => $value){ $mail->AddBCC($value,$key); }
			$mail->MsgHTML($body);
			$mail->IsHTML(true);
			$mail->Send();
			$result	= array(
				'status'	=> TRUE,
				'e'			=> 'Notificado'
			);
		}catch (phpmailerException $e) {
			$result = array(
				'status'	=> FALSE,
				'e'			=> $e->errorMessage()
			);
		}
		return $result;
	}

	function send_mail_intranet($destination,$data,$msg)
	{
		$to = $destination->to;
		$cc = $destination->cc;
		$bcc = $destination->bcc;
		$logo	= realpath(str_replace("\\", "/", APPPATH). '../assets/cms/images/cms/logo_email.png');
		try{
			$mail = new PHPMailer(TRUE);
			$body = $msg;
			$mail->IsSMTP();
			$mail->SMTPAuth   	= true;
			$mail->SMTPSecure 	= "ssl";
			$mail->Host 		= "nippon.websitewelcome.com";
			$mail->Username 	= "desa@kanvaslab.com";
			$mail->Password 	= "TTWm3kKdhlLo";
			$mail->Port 		= 465;
			$mail->From       	= "desa@kanvaslab.com";
			$mail->FromName   	= $data->from;
			$mail->Subject		= $data->subject;
			$mail->AddEmbeddedImage($logo,'logo',$logo);
			foreach($to as $item){ $mail->AddAddress($item->email,$item->name); }
			foreach($cc as $item){ $mail->AddCC($item->email,$item->name); }
			foreach($bcc as $item){ $mail->AddBCC($item->email,$item->name); }
			$mail->MsgHTML($body);
			$mail->IsHTML(true);
			$mail->Send();
			$result	= array(
				'status'	=> TRUE,
				'msg'		=> 'Notificado'
			);
		}catch (phpmailerException $e) {
			$result = array(
				'status'	=> FALSE,
				'msg'		=> $e->errorMessage()
			);
		}
		return array2Object($result);
	}
		
}

?>