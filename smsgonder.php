<?php

 require($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

header("Content-type: application/json");

$json = file_get_contents('php://input');
if(!$json){    exit(json_encode(array("error" => true, "message" => "Geçersiz telefon numarası")));
}

$data = json_decode($json);

$tel = $data->tel;

// $tel = $_GET['tel'];

// exit;

if (!isset($tel)) {
    exit(json_encode(array("error" => true, "message" => "Geçersiz telefon numarası")));
}

$phone_number = trim($tel);


global $wpdb;
$userrow = $wpdb->get_row("SELECT * FROM wp_usermeta where meta_value='$phone_number'");

if (!isset($userrow->user_id)) {
    exit(json_encode(array("error" => true, "message" => "üyeliğiniz bulunamadı")));
}
$user_id = $userrow->user_id;
$user_code = rand(1000, 9999);

update_field("user_code", $user_code, "user_" . $user_id);

$username   = '5337478202';
$password   = 'MerhabaSusbir';
$orgin_name = 'SUSBIR PRTL';

$senmessage = $user_code . "  onay kodu ile parola degisikliginizi saglayabilirsiniz. SUSBIR uyeliginizde parola yenileme islemini siz yapmiyorsaniz bu mesaji dikkate almayiniz.";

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

$result = sendSmsRequest('http://api.iletimerkezi.com/v1/send-sms', $xml, array('Content-Type: text/xml'));
$data = xml2array($result);
$response = $data["response"]["status"]["code"];
if ($response == 200) {
    exit(json_encode(array("error" => false, "message" => "Sms Gönderildi")));
} else {
    $message = $data["response"]["status"]["message"];
    $error = true;
    exit(json_encode(array("error" => true, "message" => "Sms Gönderilemedi daha sonra deneyiniz")));
}


exit(json_encode(array("error" => false, "message" => " Sms Gönderildi")));




exit;

