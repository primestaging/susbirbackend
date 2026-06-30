<?php

function getSubPages($limit=1, $post_id=null){
	if($post_id==null){
		$post_id=get_the_ID();
	}
	return get_posts( array(
		  'post_type' 	  =>  "page",
		  'orderby'       =>  'post_date',
		  'order'         =>  'ASC',
		  'post_status'   =>  "publish",
		  'posts_per_page' => $limit,
		  'parent_id'	  => $post_id,
		  'post_parent'	  => $post_id,
	) );
	
}

function getUserCountByRole($role="susbiruye"){
	$result = count_users();
	if(isset($result["avail_roles"][$role])){return $result["avail_roles"][$role];}
	return 0;
}

function disable_users_list_ids() {
        $ids = get_users(array('role' => 'pasif' ,'fields' => 'ID'));
        return $ids;
}



if(is_user_logged_in()){
	$user = wp_get_current_user();
		$roles = (array) $user->roles;
		if(in_array("pasif",$roles)){
			wp_clear_auth_cookie();
			$login_url = site_url( 'login', 'login' );
			$login_url = add_query_arg( 'login', 'disabled', $login_url );
			wp_redirect( $login_url );	
		}	
}	


function getUnreadMessageCount(){
	
	$author_id = get_current_user_id();
	if(!$author_id){
		if(!is_user_logged_in()){
			header("location: ".site_url());
			exit;
		}	
	}
	
	$args = array(
	'post_type' 	  =>  "messages",
	'orderby'       =>  'post_date',
	'order'         =>  'ASC',
	'post_status'   =>  "publish",
	'posts_per_page' => -1,	
	'meta_query'	=> array(
						'relation'		=> 'AND',
						array(
							'key'	 	=> 'receiver',
							'value'	  	=> array($author_id),
							'compare' 	=> 'IN',
						),
						array(
							'key'	  	=> 'readed',
							'value'	  	=> false,
							'compare' 	=> '=',
						),
					)
	);
	$current_user_posts = get_posts( $args );
	return count($current_user_posts);
}

function getWaitingPosts($type="urun",$status="draft",$params = array()){
	global $current_user;                     
	if(!$current_user){return 0;}

	$args = array(
	  'post_type' 	  =>  $type,
	  'author'        =>  $current_user->ID,  
	  'orderby'       =>  'post_date',
	  'order'         =>  'ASC',
	  'post_status'   =>  $status,
	  'posts_per_page' => -1,
	);
	$args = array_merge($args,$params);
	


	$current_user_posts = get_posts( $args );
	return count($current_user_posts);
}

function sb_scripts() {
    wp_register_script( 'susbir-upload', get_stylesheet_directory_uri(). '/js/susbir-upload.js', array('jquery'), "4", true );
	$script_data_array = array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
    );
    wp_localize_script( 'susbir-upload', 'sb', $script_data_array );
	wp_enqueue_script( 'susbir-upload' );
}
 
add_action( 'wp_enqueue_scripts', 'sb_scripts' );

function resetpasswordsms_callback() {
	
	header("Content-type:application/json");
	if(!isset($_POST["tel"])){
		exit(json_encode(array("error"=>true,"message"=>"Geçersiz telefon numarası")));
	}
	
	$phone_number = trim($_POST["tel"]);
	
	 global $wpdb;
	 $userrow = $wpdb->get_row("SELECT * FROM wp_usermeta where meta_value='$phone_number'");
	 if(!isset($userrow->user_id)){
		 exit(json_encode(array("error"=>true,"message"=>"üyeliğiniz bulunamadı")));
	 }
	 $user_id = $userrow->user_id;
	 $user_code = rand(1000,9999);
	 update_field("user_code",$user_code,"user_".$user_id);
	 
	   $username   = '5337478202';
		$password   = 'MerhabaSusbir';
		$orgin_name = 'SUSBIR PRTL';
		
		$senmessage = $user_code. "  onay kodu ile parola degisikliginizi saglayabilirsiniz. SUSBIR uyeliginizde parola yenileme islemini siz yapmiyorsaniz bu mesaji dikkate almayiniz.";

		$xml = "<request>
					 <authentication>
						 <username>$username</username>
						 <password>$password</password>
					 </authentication>

					 <order>
						 <sender>$orgin_name</sender>
						 <sendDateTime>01/01/2020 18:00</sendDateTime>
						 <message>
							 <text>$senmessage</text>
							 <receipents>
								 <number>$phone_number</number>
							 </receipents>
						 </message>
					 </order>
				 </request>";

		$result = sendSmsRequest('http://api.iletimerkezi.com/v1/send-sms',$xml,array('Content-Type: text/xml'));
		$data = xml2array($result);
		$response = $data["response"]["status"]["code"];
		if($response==200){
			 exit(json_encode(array("error"=>false,"message"=>"Sms Gönderildi")));
		}else{
			$message = $data["response"]["status"]["message"];
			$error=true;
			 exit(json_encode(array("error"=>true,"message"=>"Sms Gönderilemedi daha sonra deneyiniz")));
		}

	 
exit(json_encode(array("error"=>false,"message"=>" Sms Gönderildi")));
	 

	

exit;
}

add_action( 'wp_ajax_resetpasswordsms', 'resetpasswordsms_callback' );
add_action( 'wp_ajax_nopriv_resetpasswordsms', 'resetpasswordsms_callback' );

function smsconfirmation_callback() {
	global $wpdb;
	header("Content-type:application/json");
	if(!isset($_GET["smscode"])){
		exit(json_encode(array("error"=>false,"message"=>"Kod Yanlış")));
	}
	
	$smscode = addslashes($_GET["smscode"]);
	
	$userrow = $wpdb->get_row("SELECT * FROM wp_usermeta where meta_key='user_code' and meta_value='$smscode'");
	 if(!isset($userrow->user_id)){
		 exit(json_encode(array("error"=>true,"message"=>"Kod yanlış")));
	 }
	 
	 $user_id= $userrow->user_id;
	 
	 $userrow = $wpdb->get_row("SELECT * FROM wp_usermeta where meta_key='authorized_officer_phone' and user_id='$user_id'");
	 if(!isset($userrow->user_id)){
		 exit(json_encode(array("error"=>true,"message"=>"üyeliğiniz bulunamadı")));
	 }
	 $user_id = $userrow->user_id;
	 $phone_number = $userrow->meta_value;
	 
	$newPassword = rand(111111,999999);;
	$senmessage = "Yeni Parolanız : ".$newPassword;
	
	$user_id = $userrow->user_id;
	
	wp_set_password( $newPassword, $user_id );
		$username   = '5337478202';
		$password   = 'MerhabaSusbir';
		$orgin_name = 'SUSBIR PRTL';
		


	$xml = "<request>
			 <authentication>
				 <username>$username</username>
				 <password>$password</password>
			 </authentication>

			 <order>
				 <sender>$orgin_name</sender>
				 <sendDateTime>01/01/2020 18:00</sendDateTime>
				 <message>
					 <text>$senmessage</text>
					 <receipents>
						 <number>$phone_number</number>
					 </receipents>
				 </message>
			 </order>
		 </request>";
	 $result = sendSmsRequest('http://api.iletimerkezi.com/v1/send-sms',$xml,array('Content-Type: text/xml'));
	 
	exit(json_encode(array("error"=>false,"message"=>"Parolanız Sms Olarak Gönderilmiştir")));

}
add_action( 'wp_ajax_smsconfirmation', 'smsconfirmation_callback' );
add_action( 'wp_ajax_nopriv_smsconfirmation', 'smsconfirmation_callback' );

function answermessage_callback() {
	
	header("Content-type:application/json");
	
	if(isset($_POST["sender"]) and $_POST["sender"]=="visitor"){
		if(!isset($_POST["name"]) or empty($_POST["name"])){
			exit(json_encode(array("error"=>true,"message"=>"Lütfen Adınızı Giriniz")));
		}
		if(!isset($_POST["surname"]) or empty($_POST["surname"])){
			exit(json_encode(array("error"=>true,"message"=>"Lütfen Soyadınızı Giriniz")));
		}
		if(!isset($_POST["email"]) or empty($_POST["email"])){
			exit(json_encode(array("error"=>true,"message"=>"Lütfen Eposta Adresinizi Giriniz")));
		}
		if(!isset($_POST["tel"]) or empty($_POST["tel"])){
			exit(json_encode(array("error"=>true,"message"=>"Lütfen Telefon Numaranızı Girininiz")));
		}
        
    
		
		$adsoyad = $_POST["name"]." ".$_POST["surname"];
		$telefon_numarasi = $_POST["tel"];
		$eposta = $_POST["email"];
		
		$author_id = null;
		
	}else{
		$author_id = get_current_user_id();
		if(!$author_id){
			exit(json_encode(array("error"=>true,"message"=>"Üye Girişi Yapmadınız")));
			wp_die();
		}
	}
	
	
	
	/* buraya resim gerçek mi hack mi etmeye çalışıyor onu test etcez */
	if(!isset($_POST["message"])){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Geçerli Bir Mesaj Giriniz")));
	}
	if(!isset($_POST["receiver_id"])){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Gönderilecek Kullanıcı Seçin")));
	}
	$parent_id = 0;
	$post_title = "";
	if(isset($author_id)){
		$gonderici_adi_new =  get_field('user_full_name', "user_".$author_id );
	}else{
        $gonderici_adi_new = $_POST["name"].' '.$_POST["surname"];
    }
	
	if(isset($_POST["parent_id"])){
		$parent_id = $_POST["parent_id"];
        update_field( 'answered', true, $parent_id );
	}
	$message = $_POST["message"];
	$receiver_id = $_POST["receiver_id"];
	$post_title = !empty($_POST["subject"]) ? $_POST["subject"] : "message";

	$insert_post_data = array(
			//'post_title' => 'Gonderici: '.$gonderici_adi_new.' Alıcı: '. get_field('user_full_name', "user_".$receiver_id),
            'post_title' => $post_title,
			'post_status' => 'publish',
			'post_type' => 'messages',
			'post_author' => $receiver_id,
			'post_parent' => $parent_id,
			
	);
	$postID = wp_insert_post($insert_post_data);
	if(!$postID){
		exit(json_encode(array("error"=>true,"message"=>"Mesajınız İletilemedi Lütfen Tekrar Deneyin")));
	}
	
	update_field( 'sender', $author_id, $postID );
	update_field( 'receiver', $receiver_id, $postID );
	update_field( 'parent_message', $parent_id, $postID );
    
	update_field( 'message', $message, $postID );
	update_field( 'readed', false, $postID );
    update_field( 'konu', $_POST["subject"], $postID );
    update_field( 'ad_soyad', $_POST["name"].' '.$_POST["surname"], $postID );
    
    $alimistek_notification_data = get_field('notification_post_id',"post_".$postID);
        
    if(isset($alimistek_notification_data->ID)){
        $alimistek_notification_id = $alimistek_notification_data->ID;
        $receivers = get_field("receiver","post_".$alimistek_notification_id);
        foreach($receivers as $receiver_info){
            $receiver_user_id = $receiver_info["ID"];
            $user_notifications = get_field("all_notify","user_".$receiver_user_id);
            if(!is_array($user_notifications)){
                $user_notifications = array();
            }
            
            $user_notifications[]=$alimistek_notification_id;
            
            update_field('all_notify',$user_notifications,"user_".$receiver_user_id);
        }
    }
	
	if($adsoyad){
		update_field( 'adsoyad', $adsoyad, $postID );
	}
	
	if($telefon_numarasi){
		update_field( 'telefon_numarasi', $telefon_numarasi, $postID );
	}
	
	if($eposta){
		update_field( 'eposta', $eposta, $postID );
	}
	
	
	
	$arr_img_ext = array('image/png', 'image/jpeg', 'image/jpg', 'image/gif');
	$arr_img_ext = array(
		"tmb"=>"image/bmp",
		"doc"=>"application/msword",
		"docx"=>"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
		"epub"=>"application/epub+zip",
		"gif"=>"image/gif",
		"jpg"=>"image/jpeg",
		"jpeg"=>"image/jpeg",
		"png"=>"image/png",
		"pdf"=>"application/pdf",
		"ppt"=>"application/vnd.ms-powerpoint",
		"pptx"=>"application/vnd.openxmlformats-officedocument.presentationml.presentation",
		"rtf"=>"application/rtf",
		"txt"=>"text/plain",
		"xls"=>"application/vnd.ms-excel",
		"xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
	);
    if (in_array($_FILES['file']['type'], $arr_img_ext)) {
		$xfiles = array_flip($arr_img_ext);
		$extension = $xfiles[$_FILES['file']['type']];
		$seo = sanitize_title(basename($_FILES["file"]["name"]));
		$mirror = wp_upload_bits($seo.'.'.$extension, null, file_get_contents($_FILES['file']['tmp_name']));
		
		$attachment = array(
			'post_title'=> $baslik,
			'post_mime_type' => $type
		);
						
		$attach_id = wp_insert_attachment( $attachment, $mirror['file'], $postID );
		update_field( 'attachments', $attach_id, $postID );
		$attach_data = wp_generate_attachment_metadata( $attach_id, $mirror['file'] );
		wp_update_attachment_metadata( $attach_id, $attach_data );
		
		
		
        //$upload_data = wp_upload_bits($seo, null, file_get_contents($_FILES["file"]["tmp_name"]));
		//print_r($upload_data);
    }

	if($receiver_id and $receiver_id!=$author_id){
		$receiver_phone = get_field("authorized_officer_phone","user_".$receiver_id);
		if($receiver_phone){
		
		$username   = '5337478202';
		$password   = 'MerhabaSusbir';
		$orgin_name = 'SUSBIR PRTL';
		
		$senmessage = "Süsbir Portal'dan size gönderilen yeni bir mesajınız var.";

		$xml = "<request>
					 <authentication>
						 <username>$username</username>
						 <password>$password</password>
					 </authentication>

					 <order>
						 <sender>$orgin_name</sender>
						 <sendDateTime>01/01/2020 18:00</sendDateTime>
						 <message>
							 <text>$senmessage</text>
							 <receipents>
								 <number>$receiver_phone</number>
							 </receipents>
						 </message>
					 </order>
				 </request>";

		$result = sendSmsRequest('http://api.iletimerkezi.com/v1/send-sms',$xml,array('Content-Type: text/xml'));
		}
	}
	
	
	
	 
	   
	exit(json_encode(array("error"=>false,"message"=>"Mesajınız Gönderildi")));
    wp_die();
}
add_action( 'wp_ajax_answermessage', 'answermessage_callback' );
add_action( 'wp_ajax_nopriv_answermessage', 'answermessage_callback' );

add_filter('upload_mimes','remove_mime_types');
	function remove_mime_types($mimes){
		
		$mimetypes = array(
			"tmb"=>"image/bmp",
			"doc"=>"application/msword",
			"docx"=>"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
			"epub"=>"application/epub+zip",
			"gif"=>"image/gif",
			"jpg"=>"image/jpeg",
			"jpeg"=>"image/jpeg",
			"png"=>"image/png",
			"pdf"=>"application/pdf",
			"ppt"=>"application/vnd.ms-powerpoint",
			"pptx"=>"application/vnd.openxmlformats-officedocument.presentationml.presentation",
			"rtf"=>"application/rtf",
			"txt"=>"text/plain",
			"xls"=>"application/vnd.ms-excel",
			"xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
		);
		foreach($mimetypes as $key=>$val){
			if(!isset($mimes[$key])){
				$mimes[$key]=$val;
			}
			//unset( $mimes[$key] );
		}
		return $mimes;
	}


function alimistekolustur_callback() {
	header("Content-type:application/json");
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	
	
	$mimetypes = array(
		"tmb"=>"image/bmp",
		"doc"=>"application/msword",
		"docx"=>"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
		"epub"=>"application/epub+zip",
		"gif"=>"image/gif",
		"jpg"=>"image/jpeg",
		"jpeg"=>"image/jpeg",
		"png"=>"image/png",
		"pdf"=>"application/pdf",
		"ppt"=>"application/vnd.ms-powerpoint",
		"pptx"=>"application/vnd.openxmlformats-officedocument.presentationml.presentation",
		"rtf"=>"application/rtf",
		"txt"=>"text/plain",
		"xls"=>"application/vnd.ms-excel",
		"xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
	);
	
	
	
	//exit(json_encode(array("error"=>true,"message"=>"Alım İstek oluşturma yetkiniz yok!")));
	
	if(!isset($_POST["subject"]) or !isset($_POST["excerpt"]) or !isset($_POST["message"])){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Tüm Gerekli Alanları Doldurunuz")));
	}
	$message = trim(strip_tags($_POST["message"]));
	$subject = trim(strip_tags($_POST["subject"]));
	$excerpt = trim(strip_tags($_POST["excerpt"]));
	$my_post = array();
	$my_post["author_id"]=$author_id;
	$my_post["post_type"]="alimistek";
	$my_post["post_title"]=$subject;
	$my_post["post_status"]="pending";
	$my_post["post_name"]=sanitize_title($subject);
	$my_post["post_excerpt"]=$excerpt;
	$my_post["post_content"]=$message;
	
	$duzenle=false;
	if(isset($_POST["duzenle"])){
		$duzenle=true;
		$postID=$_POST["postID"];
		$my_post["ID"]=$postID;
		wp_update_post($my_post);
	}else{
        $postID = wp_insert_post($my_post);
        
        $alimistek_notification_data = get_field('notification_post_id',"post_".$postID);
        
        if(isset($alimistek_notification_data->ID)){
            $alimistek_notification_id = $alimistek_notification_data->ID;
            $receivers = get_field("receiver","post_".$alimistek_notification_id);
            foreach($receivers as $receiver_info){
                $receiver_user_id = $receiver_info["ID"];
                $user_notifications = get_field("all_notify","user_".$receiver_user_id);
                if(!is_array($user_notifications)){
                    $user_notifications = array();
                }
                
                $user_notifications[]=$alimistek_notification_id;
                
                update_field('all_notify',$user_notifications,"user_".$receiver_user_id);
            }
        }
	}
	if(!$postID){
		exit(json_encode(array("error"=>true,"message"=>"Bir Sorun Oluştu Lütfen Yöntici İle görüşün")));
	}
	update_field( 'kisa_aciklama', $excerpt, $postID );	
	update_field( 'durum', "true", $postID );	
	
	if(isset($_FILES['file'])){
        $length = sizeof($_FILES['file']['name']);
 
        for ($i=0; $i < $length; $i++) { 
		
			$filename = $_FILES['file']['name'][$i];
			$getExt = end(explode('.',trim($filename)));
			if(!isset($mimetypes[$getExt])){
				continue;
			}			
			$extension = key($mimetypes[$getExt]);
			$filetype2 = $mimetypes[$getExt];
				
			
            $mirror = wp_upload_bits($filename, null, file_get_contents($_FILES['file']['tmp_name'][$i]));
			
			$attachment = array(
							'post_title'=> $_FILES['file']['name'][$i],
							'post_mime_type' => $filetype2
						);
							
			$attach_id = wp_insert_attachment( $attachment, $mirror['file'], $postID );
			if(strpos($filetype2,'image/')!==false){
				$attach_data = wp_generate_attachment_metadata( $attach_id, $mirror['file'] );
				wp_update_attachment_metadata( $attach_id, $attach_data );
			}
        }
    }
	
	
	add_post_meta($postID,'mailsended','0');
	if($duzenle):
		exit(json_encode(array("error"=>false,"message"=>"Alım & İstek Başarı İle Düzenlendi.")));
	endif;
	
	exit(json_encode(array("error"=>false,"message"=>"Alım & İstek başarıyla oluşturuldu. Moderatör tarafından onaylandıktan sonra yayınlanacaktır.")));
	
}

add_action( 'wp_ajax_alimistekolustur', 'alimistekolustur_callback' );
add_action( 'wp_ajax_nopriv_alimistekolustur', 'alimistekolustur_callback' );



function validate_youtube_url($url) {
    $pattern = '/^((?:https?:)?\/\/)?((?:www|m)\.)?((?:youtube(-nocookie)?\.com|youtu.be))(\/(?:[\w\-]+\?v=|embed\/|v\/)?)([\w\-]+)(\S+)?$/';

    if (preg_match($pattern, $url, $matches)) {
        // Video ID, matches dizisinin 3. indeksinde yer alıyor
        return $matches[3];
    }
    return false; // Eğer URL geçersizse, false döndür
}



function updateinformation_callback() {
    header("Content-type:application/json");
    $author_id = get_current_user_id();
    if (!$author_id) {
        exit(json_encode(array("error" => true, "message" => "Lütfen Üye Girişi Yapınız")));
    }

    // Kullanıcıdan gelen verileri al
    $user_information = trim(strip_tags($_POST["user_information"]));
    $tr_video = isset($_POST['tr-video']) ? trim($_POST['tr-video']) : '';
    $en_video = isset($_POST['en-video']) ? trim($_POST['en-video']) : '';
    $tr_video_baslik = isset($_POST['tr-video-baslik']) ? trim($_POST['tr-video-baslik']) : '';
    $en_video_baslik = isset($_POST['en-video-baslik']) ? trim($_POST['en-video-baslik']) : '';
    $secondary_email = isset($_POST['secondary_email']) ? trim($_POST['secondary_email']) : '';

    $errors = [];

    if (!empty($secondary_email)) {
        update_field('secondary_email', $secondary_email, "user_" . $author_id);
}else{
   update_field('secondary_email', '', "user_" . $author_id);
}

    // Genel bilgileri güncelle
    if (!empty($user_information)) {
        update_field('user_information', $user_information, "user_" . $author_id);
        
    }

    // TR video URL'sini kontrol et ve güncelle
    if (!empty($tr_video)) {
        $tr_video_id = validate_youtube_url($tr_video);
        if ($tr_video_id) {
            update_field('tr_video', $tr_video, "user_" . $author_id);
            
        } else {
            $errors[] = "Geçersiz TR YouTube URL.";
        }
    }else{
        $update_en = update_field('tr_video', '', "user_" . $author_id);
    }

    if (!empty($tr_video_baslik)) {
            update_field('tr_video-baslik', $tr_video_baslik, "user_" . $author_id);
    }else{
       update_field('tr_video-baslik', '', "user_" . $author_id);
    }

    // EN video URL'sini kontrol et ve güncelle
    if (!empty($en_video)) {
        $en_video_id = validate_youtube_url($en_video);
        if ($en_video_id) {
            $update_en = update_field('en_video', $en_video, "user_" . $author_id);
            
        } else {
            $errors[] = "Geçersiz EN YouTube URL.";
        }
    }else{
        $update_en = update_field('en_video', '', "user_" . $author_id);
    }

    if (!empty($en_video_baslik)) {
        update_field('en_video-baslik', $en_video_baslik, "user_" . $author_id);
}else{
   update_field('en_video-baslik', '', "user_" . $author_id);
}

    // Geri dönüş mesajını oluştur
    if (empty($errors)) {
        exit(json_encode(array("error" => false, "message" => "Bilgileriniz Güncellendi")));
    } else {
        $message = !empty($errors) ? implode(' ', $errors) : "Bir Hata Oluştu";
        exit(json_encode(array("error" => true, "message" => $message)));
    }
}

add_action('wp_ajax_updateinformation', 'updateinformation_callback');
add_action('wp_ajax_nopriv_updateinformation', 'updateinformation_callback');





function markasread_callback() {
	header("Content-type:application/json");
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	if(!isset($_POST["post_id"]) or !is_numeric($_POST["post_id"])){
		exit(json_encode(array("error"=>true,"message"=>"hatalı bir işlem yapıyorsunuz")));
	}
	$post_id = intval($_POST["post_id"]);
	
	$receiver_id = get_field("receiver","post_".$post_id)["ID"];
	
	if($receiver_id!=$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Bu Mesaj Size Gönderilmemiş")));
	}

	
	update_field("readed",true,"post_".$post_id);
	
	exit(json_encode(array("error"=>false,"message"=>"İşlem Başarılı")));
	exit;
}

add_action( 'wp_ajax_markasread', 'markasread_callback' );
add_action( 'wp_ajax_nopriv_markasread', 'markasread_callback' );

function profilemessage_callback() {
	header("Content-type:application/json");
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	
	if(!isset($_POST["subject"]) or !isset($_POST["receiver"]) or !isset($_POST["message"])){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Tüm Gerekli Alanları Doldurunuz")));
	}
	$message = trim(strip_tags($_POST["message"]));
	$subject = trim(strip_tags($_POST["subject"]));
	$receiver = trim(strip_tags($_POST["receiver"]));
	if($receiver==$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Kendinize Mesaj Gönderemezsiniz")));
	}
	$parent_id = 0;
	
	$insert_post_data = array(
			'post_title' => $subject,
			'post_status' => 'publish',
			'post_type' => 'messages',
			'post_author' => $author_id,
			'post_parent' => $parent_id,
			
	);
	$postID = wp_insert_post($insert_post_data);
	if(!$postID){
		exit(json_encode(array("error"=>true,"message"=>"Mesajınız İletilemedi Lütfen Tekrar Deneyin")));
	}
	
	update_field( 'sender', $author_id, $postID );
	update_field( 'receiver', $receiver, $postID );
	update_field( 'parent_message', 0, $postID );
	update_field( 'message', $message, $postID );
	update_field( 'readed', false, $postID );

	
	
	
	exit(json_encode(array("error"=>false,"message"=>"mesaj gönderildi")));
	
}

add_action( 'wp_ajax_profilemessage', 'profilemessage_callback' );
add_action( 'wp_ajax_nopriv_profilemessage', 'profilemessage_callback' );

function changepasswordform_callback() {
	header("Content-type:application/json");
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	if(!isset($_POST["old-password"]) or !isset($_POST["new-password"]) or !isset($_POST["again-password"])){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Tüm Gerekli Alanları Doldurunuz")));
	}
	
	$old_password = trim(strip_tags($_POST["old-password"]));
	$new_password = trim(strip_tags($_POST["new-password"]));
	$again_password = trim(strip_tags($_POST["again-password"]));
	if($new_password!=$again_password){
		exit(json_encode(array("error"=>true,"message"=>"Yeni Parolanız Uyuşmuyor")));
	}
	
	$current_user_data = wp_get_current_user();
	$current_user_pass = $current_user_data->data->user_pass;
	
	if(!wp_check_password( $old_password, $current_user_pass, $author_id )){
		exit(json_encode(array("error"=>true,"message"=>"Eski Parolanızı Yanlış Girdiniz")));
	}
	
	wp_set_password( $new_password, $author_id );

	
	
	exit(json_encode(array("error"=>false,"message"=>"Parolanız Değiştirilmiştir")));
	
}

add_action( 'wp_ajax_changepasswordform', 'changepasswordform_callback' );
add_action( 'wp_ajax_nopriv_changepasswordform', 'changepasswordform_callback' );

function changecoverform_callback() {
	
	header("Content-type:application/json");
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	$current_user = wp_get_current_user();
	$current_user_name = $current_user->user_login;
	if(!isset($_POST["logobase64"]) and !isset($_POST["coverbase64"])){
		exit(json_encode(array("error"=>true,"message"=>"Herhangi bir resim yüklemediniz")));
	}
	$upload_path = wp_get_upload_dir()["path"];
	$logobase64 = trim(strip_tags($_POST["logobase64"]));
	$coverbase64 = trim(strip_tags($_POST["coverbase64"]));
	
	$message= "";
	if($logobase64){
		if(isset($_POST["logobase64"])){
			$data = $_POST['logobase64'];
			
			

			list($type, $data) = explode(';', $data);
			list(, $data)      = explode(',', $data);
			$data = base64_decode($data);
			
			$im = imageCreateFromString($data);
			if (!$im) {
			  	wp_delete_post($postID,true);
				exit(json_encode(array("error"=>true,"message"=>"Geçersiz bir resim gönderiyorsunuz")));
			}

			$tempFilename = $upload_path."/logo_".$current_user_name.".jpg";
			imagejpeg($im, $tempFilename, 100);
			
			$filename = "logo".$current_user_name.".jpg";
			$getExt = end(explode('.',trim($filename)));
			$extension = key($mimetypes[$getExt]);
			$filetype2 = $mimetypes[$getExt];
				
			
            $mirror = wp_upload_bits($filename, null, file_get_contents($tempFilename));
			unlink($tempFilename);
			
			$attachment = array(
							'post_title'=> $current_user_name." Logo",
							'post_mime_type' => "image/jpeg"
						);
							
			$attach_id = wp_insert_attachment( $attachment, $mirror['file'], $postID );
				$attach_data = wp_generate_attachment_metadata( $attach_id, $mirror['file'] );
				wp_update_attachment_metadata( $attach_id, $attach_data );
			
			update_field( 'user_logo', $attach_id, "user_".$author_id );
			$message.="Logo ";
			
			
		}
		
	}
	
		
	
	if($coverbase64){
		if(isset($_POST["coverbase64"])){
			$data = $_POST['coverbase64'];
			
			

			list($type, $data) = explode(';', $data);
			list(, $data)      = explode(',', $data);
			$data = base64_decode($data);
			
			$im = imageCreateFromString($data);
			if (!$im) {
			  	wp_delete_post($postID,true);
				exit(json_encode(array("error"=>true,"message"=>"Geçersiz bir resim gönderiyorsunuz")));
			}

			$tempFilename = $upload_path."/cover_".$current_user_name.".jpg";
			imagejpeg($im, $tempFilename, 100);
			
			$filename = "cover".$current_user_name.".jpg";
			$getExt = end(explode('.',trim($filename)));
			$extension = key($mimetypes[$getExt]);
			$filetype2 = $mimetypes[$getExt];
				
			
            $mirror = wp_upload_bits($filename, null, file_get_contents($tempFilename));
			unlink($tempFilename);
			
			$attachment = array(
							'post_title'=> $current_user_name." Cover",
							'post_mime_type' => "image/jpeg"
						);
							
			$attach_id = wp_insert_attachment( $attachment, $mirror['file'], $postID );
				$attach_data = wp_generate_attachment_metadata( $attach_id, $mirror['file'] );
				wp_update_attachment_metadata( $attach_id, $attach_data );
			
			update_field( 'user_cover_image', $attach_id, "user_".$author_id );
			if($message){
				$message.="ve ";
			}
				$message.="Kapak ";
			
			
			
		}
		
	}
	
	
	$message.= " Yüklendi";
	
	
	

	
	
	exit(json_encode(array("error"=>false,"message"=>$message)));
	
}

add_action( 'wp_ajax_changecoverform', 'changecoverform_callback' );
add_action( 'wp_ajax_nopriv_cchangecoverform', 'changecoverform_callback' );




function getcategories_callback() {
	
	header("Content-type:application/json");
	
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	$current_user = wp_get_current_user();
	$current_user_name = $current_user->user_login;
	$parent_id=0;
	if(isset($_GET["parent_id"]) and is_numeric($_GET["parent_id"])){$parent_id=intval($_GET["parent_id"]);}
	$categories = get_categories(array("hide_empty"=>false,"parent"=>$parent_id));
	if(count($categories)>0){
		exit(json_encode(array("error"=>false,"categories"=>$categories)));
	}
	exit(json_encode(array("error"=>true)));
	
}

add_action( 'wp_ajax_getcategories', 'getcategories_callback' );
add_action( 'wp_ajax_nopriv_getcategories', 'getcategories_callback' );

function addproduct_callback() {
	
	header("Content-type:application/json");
	
	
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	
	$post_id = null;
	$action = "new";
	if(isset($_POST["post_id"]) and is_numeric($_POST["post_id"])){
		$action="edit";
		$post_id = intval($_POST["post_id"]);
		$post_author_id = get_post_field( 'post_author', $post_id );
		//exit(json_encode(array("error"=>true,"message"=>$post_author_id." - ".$author_id)));
		if(empty($post_author_id) or $post_author_id!=$author_id){
			exit(json_encode(array("error"=>true,"message"=>"Sizin olmayan bir ürünü düzenlemeye çalışıyorsunuz")));
		}
		$postID = $post_id;
	}
	
	$categories = ($_POST["categories"]);
	$images = ($_POST["images"]);
	$post_status = "publish";
	if(isset($_POST["post_status"]) and strpos(sanitize_title($_POST["post_status"]),"taslak")!==false){
		$post_status="draft";
	}
	$saksi_durumu = (isset($_POST["saksi_durumu"])? $_POST["saksi_durumu"]:'');
	$saksi_capi_cm = (isset($_POST["saksi_capi_cm"])? $_POST["saksi_capi_cm"]:'');
	$saksi_hacmi = (isset($_POST["saksi_hacmi"])? $_POST["saksi_hacmi"]:'');
	$sepet_hacmi_litre = (isset($_POST["sepet_hacmi_litre"])? $_POST["sepet_hacmi_litre"]:'');
	$latince_isim = (isset($_POST["latince_isim"])? $_POST["latince_isim"]:'');
	$turkce_isim = (isset($_POST["turkce_isim"])? $_POST["turkce_isim"]:'');
	if(strpos($latince_isim,"|||")!==false){
		$nameBol = explode('|||',$latince_isim);
		$latince_isim = $nameBol[0];
		$turkce_isim = $nameBol[1];
	}
	
	$bitki_boyutu = (isset($_POST["bitki_boyutu"])? $_POST["bitki_boyutu"]:'');
	$bitki_capi = (isset($_POST["bitki_capi"])? $_POST["bitki_capi"]:'');
	$tac_yuksekligi = (isset($_POST["tac_yuksekligi"])? $_POST["tac_yuksekligi"]:'');
	$govde_cevresi = (isset($_POST["govde_cevresi"])? $_POST["govde_cevresi"]:array());
	$stok = (isset($_POST["stok"])? $_POST["stok"]:'');
	$stok_birim = (isset($_POST["stok_birim"])? $_POST["stok_birim"]:'');
	$urun_fiyat = (isset($_POST["urun_fiyat"])? $_POST["urun_fiyat"]:'');
	$fiyat_birim = (isset($_POST["fiyat_birim"])? $_POST["fiyat_birim"]:'');
	$aciklama = (isset($_POST["aciklama"])? $_POST["aciklama"]:'');
	$sehir = (isset($_POST["sehir"])? $_POST["sehir"]:array());
	$ulke = (isset($_POST["ulke"])? $_POST["ulke"]:'');
	
	
	
	$insert_post_data = array(
			'post_title' => $turkce_isim,
			'post_content' => $aciklama,
			'post_category' => $categories,
			'post_status' => $post_status,
			'post_type' => 'urun',
			'post_author' => $author_id
			
	);
	
 //NEW
 save_parent_category_to_user_profile($postID); 

	$expiredate = strtotime( "+3 month" );
	if($action=="new"){
		$postID = wp_insert_post($insert_post_data);
		update_field( 'expire_date', $expiredate, $postID );
	}else{
		$insert_post_data["ID"]=$postID;
		wp_update_post($insert_post_data);
		update_field( 'expire_date', $expiredate, $postID );
	}
	
	if(!$postID){
		exit(json_encode(array("error"=>true,"message"=>"Ürününüz Eklenemedi Lütfen Tekrar Deneyin")));
	}
	
	if(count($sehir)>0){
		wp_set_post_terms( $postID, $sehir, "sehir" );
	}
	update_field( 'ulke', $ulke, $postID );
	update_field( 'tac_yuksekligi', $tac_yuksekligi, $postID );
	update_field( 'saksi_durumu', $saksi_durumu, $postID );
	update_field( 'saksi_capi_cm', $saksi_capi_cm, $postID );
	update_field( 'saksi_hacmi', $saksi_hacmi, $postID );
	update_field( 'sepet_hacmi_litre', $sepet_hacmi_litre, $postID );
	update_field( 'latince_isim', $latince_isim, $postID );
	update_field( 'turkce_isim', $turkce_isim, $postID );
	update_field( 'bitki_boyutu', $bitki_boyutu, $postID );
	update_field( 'bitki_capi', $bitki_capi, $postID );
	update_field( 'govde_cevresi', $govde_cevresi, $postID );
	update_field( 'stok', $stok, $postID );
	update_field( 'stok_birim', $stok_birim, $postID );
	update_field( 'urun_fiyat', $urun_fiyat, $postID );
	update_field( 'fiyat_birim', $fiyat_birim, $postID );
	update_field( 'aciklama', $aciklama, $postID );
	$upload_path = wp_get_upload_dir()["path"];
	
	$postAttachments = get_children(array(
                                'post_type' => 'attachment',
                                'numberposts' => 4,
                                'post_mime_type' => 'image',
                                'post_status' => 'inherit',
                                'post_parent' => $postID

                            ));
	if(count($images)>0 and count($postAttachments)<4){
		$imgsira=0;
		foreach($images as $imagedata){
			$imgsira++;
			$data = $imagedata;
			$seflink = sanitize_title($turkce_isim)."-".$imgsira."-".wp_generate_password(10,false,false);
			

			list($type, $data) = explode(';', $data);
			list(, $data)      = explode(',', $data);
			$data = base64_decode($data);
			
			$im = imageCreateFromString($data);
			if (!$im) {
				wp_delete_post($postID,true);
			  	exit(json_encode(array("error"=>true,"message"=>"Geçersiz bir resim gönderiyorsunuz")));
			}

			$tempFilename = $upload_path."/".$seflink.".jpg";
			imagejpeg($im, $tempFilename, 100);
			
			$filename = $seflink.".jpg";
			$getExt = end(explode('.',trim($filename)));
			$extension = key($mimetypes[$getExt]);
			$filetype2 = $mimetypes[$getExt];
				
			
            $mirror = wp_upload_bits($filename, null, file_get_contents($tempFilename));
			unlink($tempFilename);
			
			$attachment = array(
							'post_title'=> $seflink,
							'post_mime_type' => "image/jpeg"
						);
							
			$attach_id = wp_insert_attachment( $attachment, $mirror['file'], $postID );
				$attach_data = wp_generate_attachment_metadata( $attach_id, $mirror['file'] );
				wp_update_attachment_metadata( $attach_id, $attach_data );
				
				if($imgsira==1){
					set_post_thumbnail($postID,$attach_id);
				}
			if(count($postAttachments)+$imgsira>3) break;
		}
	}
	
	if($action=="new"){
		exit(json_encode(array("error"=>false,"message"=>"Ürün Başarıyla Eklenmiştir")));
	}
	exit(json_encode(array("error"=>false,"message"=>"Ürün Düzenlenmiştir Eklenmiştir")));
	

}


add_action( 'wp_ajax_addproduct', 'addproduct_callback' );
add_action( 'wp_ajax_nopriv_addproduct', 'addproduct_callback' );



function deleteattachment_callback() {
	
	header("Content-type:application/json");
	
	
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	if(isset($_POST["attachment_id"]) and is_numeric($_POST["attachment_id"])){
		$attachment_id = intval($_POST["attachment_id"]);
		$post_author_id = get_post_field( 'post_author', $attachment_id );
		if(empty($post_author_id) or $post_author_id!=$author_id){
			exit(json_encode(array("error"=>true,"message"=>"Sizin olmayan bir şeyi silemezsiniz")));
		}
		
		$deleted =wp_delete_attachment($attachment_id,true);
		if(!$deleted){
			exit(json_encode(array("error"=>true,"message"=>"Bir hata oluştu. Lüfen sayfayı yenileyip tekrar deneyin.")));
		}
		exit(json_encode(array("error"=>false,"message"=>"Başarı ile silindi")));
		
	}
}
add_action( 'wp_ajax_deleteattachment', 'deleteattachment_callback' );
add_action( 'wp_ajax_nopriv_deleteattachment', 'deleteattachment_callback' );


function deletepost_callback() {
	
	header("Content-type:application/json");
	
	
	$author_id = get_current_user_id();
	if(!$author_id){
		exit(json_encode(array("error"=>true,"message"=>"Lütfen Üye Girişi Yapınız")));
	}
	if(isset($_POST["post_id"]) and is_numeric($_POST["post_id"])){
		$post_id = intval($_POST["post_id"]);
		$post_author_id = get_post_field( 'post_author', $post_id );
		if(empty($post_author_id) or $post_author_id!=$author_id){
			exit(json_encode(array("error"=>true,"message"=>"Sizin olmayan bir şeyi silemezsiniz")));
		}
		
		$deleted =wp_delete_post($post_id,true);
		if(!$deleted){
			exit(json_encode(array("error"=>true,"message"=>"Bir hata oluştu. Lüfen sayfayı yenileyip tekrar deneyin.")));
		}
		exit(json_encode(array("error"=>false,"message"=>"Başarı ile silindi")));
		
	}
}
add_action( 'wp_ajax_deletepost', 'deletepost_callback' );
add_action( 'wp_ajax_nopriv_deletepost', 'deletepost_callback' );



function insertAttachment($resiminfo,$baslik,$postID){
	$mimetypes = array(
		"tmb"=>"image/bmp",
		"doc"=>"application/msword",
		"docx"=>"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
		"epub"=>"application/epub+zip",
		"gif"=>"image/gif",
		"jpg"=>"image/jpeg",
		"jpeg"=>"image/jpeg",
		"png"=>"image/png",
		"pdf"=>"application/pdf",
		"ppt"=>"application/vnd.ms-powerpoint",
		"pptx"=>"application/vnd.openxmlformats-officedocument.presentationml.presentation",
		"rtf"=>"application/rtf",
		"txt"=>"text/plain",
		"xls"=>"application/vnd.ms-excel",
		"xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
	);
	
}

function inserImageAttachment($resiminfo,$baslik,$postID){
		$seo = sanitize_title($baslik);
		$get = wp_remote_get( $resiminfo );
		$type = wp_remote_retrieve_header( $get, 'content-type' );
		$mirror = wp_upload_bits($seo.'.jpg', '', wp_remote_retrieve_body( $get ) );
		$yeniresim=$mirror["url"];
		
		
		
		$attachment = array(
			'post_title'=> $baslik,
			'post_mime_type' => $type
		);
						
		$attach_id = wp_insert_attachment( $attachment, $mirror['file'], $postID );

		$attach_data = wp_generate_attachment_metadata( $attach_id, $mirror['file'] );
		wp_update_attachment_metadata( $attach_id, $attach_data );
		return $attach_id;
}





/* login alanı burası*/

/* Main redirection of the default login page */
function redirect_login_page() {
	$login_page  = home_url('/login/');
	$page_viewed = basename($_SERVER['REQUEST_URI']);
	

	if(strpos(strtolower($_SERVER["REQUEST_URI"]),"lostpassword")===false and ($page_viewed == "wp-login.php" && $_SERVER['REQUEST_METHOD'] == 'GET')) {
		wp_redirect($login_page);
		exit;
	}
}
add_action('init','redirect_login_page');

/* Where to go if a login failed */
function custom_login_failed() {
	$login_page  = home_url('/login/');
	wp_redirect($login_page . '?login=failed');
	exit;
}
add_action('wp_login_failed', 'custom_login_failed');

/* Where to go if any of the fields were empty */
function verify_user_pass($user, $username, $password) {
	$login_page  = home_url('/login/');
	if($username == "" || $password == "") {
		wp_redirect($login_page . "?login=empty");
		exit;
	}
}
add_filter('authenticate', 'verify_user_pass', 1, 3);

/* What to do on logout */
function logout_redirect() {
	$login_page  = home_url('/login/');
	wp_redirect($login_page . "?login=false");
	exit;
}
add_action('wp_logout','logout_redirect');



function susbir_query_vars( $qvars ) {
    $qvars[] = 'ID';
    $qvars[] = 'sirala';
    $qvars[] = 'q';
    $qvars[] = 'il';
    $qvars[] = 'kategori';
    return $qvars;
}
add_filter( 'query_vars', 'susbir_query_vars' );


function findCustomFieldsDefaultData($fieldName="latince_isim"){
	$get_posts = new WP_Query(  );
	 
    $post_data = $get_posts->query( array( "posts_per_page"=>1,"title"=>$fieldName,"post_type"=>"acf-field","post_status"=>"publish" ) );
	if(!$post_data[0]){return false;}
	$unserialized = unserialize($post_data[0]->post_content);
	if($unserialized["type"]=="select"){
		
		return $unserialized["choices"];
	}
	
	return false;
	
}


function sendSmsRequest($site_name,$send_xml,$header_type) {

    	//die('SITENAME:'.$site_name.'SEND XML:'.$send_xml.'HEADER TYPE '.var_export($header_type,true));
    	$ch = curl_init();
    	curl_setopt($ch, CURLOPT_URL,$site_name);
    	curl_setopt($ch, CURLOPT_POST, 1);
    	curl_setopt($ch, CURLOPT_POSTFIELDS,$send_xml);
    	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,1);
    	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER,0);
    	curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
    	curl_setopt($ch, CURLOPT_HTTPHEADER,$header_type);
    	curl_setopt($ch, CURLOPT_HEADER, 0);
    	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    	curl_setopt($ch, CURLOPT_TIMEOUT, 120);

    	$result = curl_exec($ch);

    	return $result;
}


function xml2array($contents, $get_attributes=1, $priority = 'tag') { 
    if(!$contents) return array(); 

    if(!function_exists('xml_parser_create')) { 
        //print "'xml_parser_create()' function not found!"; 
        return array(); 
    } 

    //Get the XML parser of PHP - PHP must have this module for the parser to work 
    $parser = xml_parser_create(''); 
    xml_parser_set_option($parser, XML_OPTION_TARGET_ENCODING, "UTF-8"); # http://minutillo.com/steve/weblog/2004/6/17/php-xml-and-character-encodings-a-tale-of-sadness-rage-and-data-loss 
    xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, 0); 
    xml_parser_set_option($parser, XML_OPTION_SKIP_WHITE, 1); 
    xml_parse_into_struct($parser, trim($contents), $xml_values); 
    xml_parser_free($parser); 

    if(!$xml_values) return;//Hmm... 

    //Initializations 
    $xml_array = array(); 
    $parents = array(); 
    $opened_tags = array(); 
    $arr = array(); 

    $current = &$xml_array; //Refference 

    //Go through the tags. 
    $repeated_tag_index = array();//Multiple tags with same name will be turned into an array 
    foreach($xml_values as $data) { 
        unset($attributes,$value);//Remove existing values, or there will be trouble 

        //This command will extract these variables into the foreach scope 
        // tag(string), type(string), level(int), attributes(array). 
        extract($data);//We could use the array by itself, but this cooler. 

        $result = array(); 
        $attributes_data = array(); 
         
        if(isset($value)) { 
            if($priority == 'tag') $result = $value; 
            else $result['value'] = $value; //Put the value in a assoc array if we are in the 'Attribute' mode 
        } 

        //Set the attributes too. 
        if(isset($attributes) and $get_attributes) { 
            foreach($attributes as $attr => $val) { 
                if($priority == 'tag') $attributes_data[$attr] = $val; 
                else $result['attr'][$attr] = $val; //Set all the attributes in a array called 'attr' 
            } 
        } 

        //See tag status and do the needed. 
        if($type == "open") {//The starting of the tag '<tag>' 
            $parent[$level-1] = &$current; 
            if(!is_array($current) or (!in_array($tag, array_keys($current)))) { //Insert New tag 
                $current[$tag] = $result; 
                if($attributes_data) $current[$tag. '_attr'] = $attributes_data; 
                $repeated_tag_index[$tag.'_'.$level] = 1; 

                $current = &$current[$tag]; 

            } else { //There was another element with the same tag name 

                if(isset($current[$tag][0])) {//If there is a 0th element it is already an array 
                    $current[$tag][$repeated_tag_index[$tag.'_'.$level]] = $result; 
                    $repeated_tag_index[$tag.'_'.$level]++; 
                } else {//This section will make the value an array if multiple tags with the same name appear together 
                    $current[$tag] = array($current[$tag],$result);//This will combine the existing item and the new item together to make an array 
                    $repeated_tag_index[$tag.'_'.$level] = 2; 
                     
                    if(isset($current[$tag.'_attr'])) { //The attribute of the last(0th) tag must be moved as well 
                        $current[$tag]['0_attr'] = $current[$tag.'_attr']; 
                        unset($current[$tag.'_attr']); 
                    } 

                } 
                $last_item_index = $repeated_tag_index[$tag.'_'.$level]-1; 
                $current = &$current[$tag][$last_item_index]; 
            } 

        } elseif($type == "complete") { //Tags that ends in 1 line '<tag />' 
            //See if the key is already taken. 
            if(!isset($current[$tag])) { //New Key 
                $current[$tag] = $result; 
                $repeated_tag_index[$tag.'_'.$level] = 1; 
                if($priority == 'tag' and $attributes_data) $current[$tag. '_attr'] = $attributes_data; 

            } else { //If taken, put all things inside a list(array) 
                if(isset($current[$tag][0]) and is_array($current[$tag])) {//If it is already an array... 

                    // ...push the new element into that array. 
                    $current[$tag][$repeated_tag_index[$tag.'_'.$level]] = $result; 
                     
                    if($priority == 'tag' and $get_attributes and $attributes_data) { 
                        $current[$tag][$repeated_tag_index[$tag.'_'.$level] . '_attr'] = $attributes_data; 
                    } 
                    $repeated_tag_index[$tag.'_'.$level]++; 

                } else { //If it is not an array... 
                    $current[$tag] = array($current[$tag],$result); //...Make it an array using using the existing value and the new value 
                    $repeated_tag_index[$tag.'_'.$level] = 1; 
                    if($priority == 'tag' and $get_attributes) { 
                        if(isset($current[$tag.'_attr'])) { //The attribute of the last(0th) tag must be moved as well 
                             
                            $current[$tag]['0_attr'] = $current[$tag.'_attr']; 
                            unset($current[$tag.'_attr']); 
                        } 
                         
                        if($attributes_data) { 
                            $current[$tag][$repeated_tag_index[$tag.'_'.$level] . '_attr'] = $attributes_data; 
                        } 
                    } 
                    $repeated_tag_index[$tag.'_'.$level]++; //0 and 1 index is already taken 
                } 
            } 

        } elseif($type == 'close') { //End of tag '</tag>' 
            $current = &$parent[$level-1]; 
        } 
    } 
     
    return($xml_array); 
}  
/*
function catch_save_posts()
{
    global $post;
    if (!$post->post_type = 'alimistek') {
        $my_child = array(
            'post_title' => $this->_child_type,
            'post_content' => "test content",
            'post_status' => 'publish',
            'post_type' => "video",
            'post_parent' => 55
        );
        $nindex = wp_insert_post($my_child);
    }
}
add_action('save_post', "catch_save_posts");

*/


function sendNotification($tokenList = [], $title, $body)
{

    
    $url = "https://exp.host/--/api/v2/push/send";
    if(count($tokenList)==0) return false;
    $toplamsayfa = ceil(count($tokenList)/100);
	
	for($i=0;$i<$toplamsayfa;$i++){
		$tokens = array();
		$sira =0;
		foreach($tokenList as $tokenlistkey=>$token){
			$sira++;
			if(!empty($token)){
				$tokens[]="ExponentPushToken[".$token."]";
			}
			unset($tokenList[$tokenlistkey]);
			if($sira>100){break;}
		}
		

		$data = [
			"to"=> $tokens,
			"title" => $title,
			"body" => $body,

			"data" => [
				"title" => $title,
				"body" => $body,
			]
		];
		
		$json_data = json_encode($data, JSON_UNESCAPED_UNICODE);



		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt(
			$ch,
			CURLOPT_HTTPHEADER,
			array(
				'Content-Type: application/json',
				'Content-Length: ' . strlen($json_data)
			)
		);

		$result = curl_exec($ch);
	}

};


add_action('save_post', 'add_notification_after_save_post', 10, 3);

function add_notification_after_save_post($post_id, $post, $update)
{
    // Only want to set if this is a new post!
    if ($update) {
        return;
    }

    if ('notifications' == $post->post_type) {

        /*
     // notification eklendiği anda burası çalısıyor eklendikten sonra ise receiver kısmı ekleniyor. biz receiver yokken receiver çekmeye çalısıyoruzhımm

       
       $receivers = get_field("receiver", $post->ID);
        
        $tokenList = array();
        foreach ($receivers as $receiver_user_data) {
            $notify_token = get_field('notify_token', 'user_' . $receiver_user_data["ID"]);
            if ($notify_token) $tokenList[] = $notify_token;
        }

        sendNotification($tokenList, $post->post_title, $post->post_content);

*/

        //wp_schedule_event( time(), '10sec', 'send_notification_to_users' ,array("post_id" => $post->ID));
        wp_schedule_single_event( time()+2, 'send_notification_to_users' ,array("post_id" => $post->ID));


        return;
    }

    if ('alimistek' !== $post->post_type) {
        if ('messages' !== $post->post_type) {
            return;
        }
    }

    $notificationData = array();

    $notificationData["post_author"] = $post->post_author;
    $notificationData["post_type"] = "notifications";
    $notificationData["post_status"] = "publish";


    if ($post->post_type == "alimistekss") {
        $notificationData["post_title"] = "Yeni Bir Alım & İstek Oluşturuldu";
        $notificationData["post_content"] = "SÜSBİR Portal'a yeni bir Alım&İstek eklenmiştir.";
    } elseif ($post->post_type == "messages") {
        $notificationData["post_title"] = "Yeni bir mesajınız var.";
        $notificationData["post_content"] = "Bir üyemiz size mesaj gönderdi";
    }


    $notification_id = wp_insert_post($notificationData);



    if ($post->post_type == "alimistek") {
        $xuser_query = new WP_user_query(array('role' => 'susbiruye'));
        $yuser_query = new WP_user_query(array('role' => 'tedarikci'));

        $susbir_uyeler = array_column((array) $xuser_query->results, 'ID');
        $tedarikci_uyeler = array_column((array) $yuser_query->results, 'ID');

        $tum_uyeler = array_merge($susbir_uyeler, $tedarikci_uyeler);


        update_field('receiver', $tum_uyeler, $notification_id);
        update_field('message', $notificationData["post_content"], $notification_id);
        update_field('unread', false, $notification_id);
        update_field('notification_post_id',$notification_id,$post_id);
    } elseif ($post->post_type == "messages") {
        if (isset($_POST["receiver_id"])) {
            $receiver_id = $_POST["receiver_id"];
        } else {
            $receiver_id = get_field('receiver', $post_id);
        }


        update_field('receiver', array($receiver_id), $notification_id);
        update_field('message', $notificationData["post_content"], $notification_id);
        update_field('unread', false, $notification_id);
        update_field('notification_post_id',$notification_id,$post_id);
    }
}






function my_cron_schedules($schedules){
    if(!isset($schedules["5min"])){
        $schedules["5min"] = array(
            'interval' => 5*60,
            'display' => __('Once every 5 minutes'));
    }

    if(!isset($schedules["10sec"])){
        $schedules["10sec"] = array(
            'interval' => 10,
            'display' => __('Once every 10 seconds'));
    }

    if(!isset($schedules["1min"])){
        $schedules["1min"] = array(
            'interval' => 60,
            'display' => __('Once every 1 minute'));
    }
    if(!isset($schedules["30min"])){
        $schedules["30min"] = array(
            'interval' => 30*60,
            'display' => __('Once every 30 minutes'));
    }
    return $schedules;
}
add_filter('cron_schedules','my_cron_schedules');

if (!wp_next_scheduled('send_notification_to_users')) {
	//wp_schedule_event( time(), '1min', 'send_notification_to_users' );
}
add_action ( 'send_notification_to_users', 'notification_sender' );

function notification_sender( $post_id = false ) {
    $post = get_post( $post_id );
    $receivers = get_field("receiver", $post->ID);

    $tokenList = array();
    foreach ($receivers as $receiver_user_data) {
        $notify_token = get_field('notify_token', 'user_' . $receiver_user_data["ID"]);
        if ($notify_token) $tokenList[] = $notify_token;
    }

    sendNotification($tokenList, $post->post_title, $post->post_content);
}

function set_custom_post_types_admin_order($query) {
    if (is_admin() && !isset($_GET['orderby'])) {
      // Sadece admin panelinde ve özel bir sıralama belirtilmemişse çalışacak
      $post_type = $query->get('post_type');
      if ($post_type == 'messages') {
        // Post type 'messages' ise sıralamayı ayarla
        $query->set('orderby', 'date'); // Tarihe göre sırala
        $query->set('order', 'DESC'); // Yeniden eskiye
      }
    }
  }
  add_action('pre_get_posts', 'set_custom_post_types_admin_order');
  
  add_action( 'restrict_manage_posts', 'admin_posts_filter_restrict_manage_posts_by_author' );
/**
 * Create the drop down
 *
 * @return void
 */
function custom_dropdown_users_with_post_counts_desc() {
    global $wpdb;
    if (isset($_GET['post_type']) && 'messages' == $_GET['post_type']){
        $authors = $wpdb->get_results("
            SELECT u.ID, u.display_name, COUNT(p.ID) as post_count
            FROM {$wpdb->users} u
            JOIN {$wpdb->posts} p ON u.ID = p.post_author
            WHERE p.post_type = 'messages' AND p.post_status = 'publish'
            GROUP BY u.ID, u.display_name
            ORDER BY COUNT(p.ID) DESC, u.display_name ASC
        ");

        // Create dropdown
        echo '<select name="bcust_id" class="postform">';
        echo '<option value="">' . __('Tüm Alıcılar', 'your-site') . '</option>'; // Default option to show all

        foreach ($authors as $author) {
            $selected = selected(isset($_GET['bcust_id']) ? $_GET['bcust_id'] : '', $author->ID, false);
            $display_name_with_count = sprintf('%s (%d)', $author->display_name, $author->post_count); // Display name with post count
            echo '<option value="' . esc_attr($author->ID) . '"' . $selected . '>' . esc_html($display_name_with_count) . '</option>';
        }
        echo '</select>';
    }
}

add_action('restrict_manage_posts', 'custom_dropdown_users_with_post_counts_desc');




add_filter( 'parse_query', 'modify_query_to_filter_by_author' );
/**
 * Filter by author
 * @param  (wp_query object) $query
 *
 * @return Void
 */
function modify_query_to_filter_by_author( $query ){
	global $pagenow;
	if ( isset($_GET['post_type']) 
	     && 'messages' == $_GET['post_type'] 
	     && is_admin() && 
	     $pagenow == 'edit.php' 
	     && isset($_GET['bcust_id']) 
	     && $_GET['bcust_id'] != '') {
		$query->query_vars['author'] = $_GET['bcust_id'];
	}
}

// Sütun eklemek için
add_filter('manage_messages_posts_columns', 'add_sender_column');
function add_sender_column($columns) {
    $columns['sender'] = __('Sender', 'your-text-domain'); // Sütun başlığı
    return $columns;
}



// Sütuna içerik eklemek için
add_action('manage_messages_posts_custom_column', 'add_sender_column_content', 10, 2);
function add_sender_column_content($column_name, $post_ID) {
    if ($column_name == 'sender') {
        $sender_value = get_field('sender', $post_ID);
        if ($sender_value) {
            echo  get_field('user_full_name', "user_".$sender_value["ID"] );
        } else {
            echo __('Misafir', 'your-text-domain'); // Değer yoksa gösterilecek mesaj
        }
    }
}


add_filter('manage_edit-messages_sortable_columns', 'add_acf_columns_sortable');
function add_acf_columns_sortable($columns) {
    $columns['sender'] = 'sender'; // Burada 'sender' sıralanabilir bir sütun olarak tanımlanır
    return $columns;
}

// Sıralama işlevselliği için gerekli olan sorgu modifikasyonu
add_action('pre_get_posts', 'sort_acf_columns_query');
function sort_acf_columns_query($query) {
    if(! is_admin() || ! $query->is_main_query()) {
        return;
    }

    if('sender' === $query->get('orderby')) {
        $query->set('meta_key', 'sender');
        $query->set('orderby', 'meta_value'); // Veya meta_value_num sayısal değerler için
    }
}

function add_answered_messages_filter() {
    global $typenow;
    if ($typenow == 'messages') { // Yalnızca 'messages' post type için çalışır
        $selected = isset($_GET['answered']) ? $_GET['answered'] : '';
        echo '<select name="answered">';
        echo '<option value="">Tüm Mesajlar</option>';
        echo '<option value="true"' . selected($selected, 'true', false) . '>Cevaplanmış Mesajlar</option>';
        echo '<option value="false"' . selected($selected, 'false', false) . '>Cevaplanmamış Mesajlar</option>';
        echo '</select>';
    }
}
add_action('restrict_manage_posts', 'add_answered_messages_filter');

function filter_messages_by_answered_status($query) {
    global $pagenow, $typenow;
    if ($typenow == 'messages' && is_admin() && $pagenow == 'edit.php' && isset($_GET['answered'])) {
        $answered_value = $_GET['answered'] === 'true' ? '1' : '0'; // URL'den gelen 'true' veya 'false' değerini '1' veya '0' olarak çevir

        $meta_query = array(
            array(
                'key' => 'answered',
                'value' => $answered_value,
                'compare' => '='
            )
        );
        $query->set('meta_query', $meta_query);
    }
}
add_action('pre_get_posts', 'filter_messages_by_answered_status');

/* function add_export_button_to_messages() {
    global $typenow;
    if ('messages' == $typenow) {
        // Nonce eklemek güvenlik için iyi bir uygulamadır.
        $nonce = wp_create_nonce('export_messages_nonce');
        echo '<input type="submit" name="export_messages" id="export_messages" class="button action" value="Excel\'e Aktar">';
        echo "<input type='hidden' name='export_nonce' value='{$nonce}' />";
    }
}
add_action('restrict_manage_posts', 'add_export_button_to_messages');
 */

function get_youtube_thumbnail_url($youtube_url) {
    // YouTube URL'sinden video ID'sini çıkarma
    preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $youtube_url, $matches);
    $video_id = $matches[1] ?? null;

    // Eğer video ID bulunursa, görsel URL'sini döndür
    if ($video_id) {
        return "https://img.youtube.com/vi/$video_id/hqdefault.jpg";
    }

    // Eğer video ID bulunamazsa, null döndür
    return null;
}

function save_parent_category_to_user_profile($post_id) {
    if (get_post_type($post_id) !== 'urun') {
        return;
    }

    $user_id = get_post_field('post_author', $post_id);
    $categories = wp_get_post_terms($post_id, 'category');

    $new_parent_ids = [];
    foreach ($categories as $category) {
        if ($category->parent == 0) {  // Yalnızca ana kategorileri al
            $new_parent_ids[] = $category->term_id;
        }
    }

    // Kullanıcının mevcut kategori ID'lerini al
    $existing_parent_ids = get_field('uye_urun_kategorileri', 'user_' . $user_id);
    if (!is_array($existing_parent_ids)) {
        $existing_parent_ids = [];  // Eğer mevcut değerler yoksa, boş bir dizi oluştur
    }
 // ID'lerin sadece sayısal olduğundan emin olun
 $existing_parent_ids = array_map('intval', $existing_parent_ids);
 $new_parent_ids = array_map('intval', $new_parent_ids);

    // Yeni ve mevcut ID'leri birleştir
    $updated_parent_ids = array_unique(array_merge($existing_parent_ids, $new_parent_ids));

    // Kullanıcıya ait ACF taksonomi alanını güncelle
    update_field('uye_urun_kategorileri', $updated_parent_ids, 'user_' . $user_id);
}
add_action('save_post', 'save_parent_category_to_user_profile');

// Özel kimlik doğrulama filtresi
add_filter('authenticate', 'allow_secondary_email_login', 20, 3);

function allow_secondary_email_login($user, $username, $password) {
    if (is_a($user, 'WP_User')) {
        return $user;
    }

    $user = get_users(array(
        'meta_key'     => 'secondary_email',
        'meta_value'   => $username,
        'number'       => 1,
        'count_total'  => false
    ));

    if (!empty($user) && wp_check_password($password, $user[0]->user_pass, $user[0]->ID)) {
        return $user[0];
    }

    return null;
}
