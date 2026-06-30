<?php
 require($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');
global $wpdb;
header("Content-type:application/json");

$json = file_get_contents('php://input');
if(!$json){    exit(json_encode(array("error" => true, "message" => "Geçersiz kod")));
}
$data = json_decode($json);

$smscode = $data->smscode;
if (!isset($smscode)) {
    exit(json_encode(array("error" => false, "message" => "Kod Yanlış")));
}

$smscode = addslashes($smscode);

$userrow = $wpdb->get_row("SELECT * FROM wp_usermeta where meta_key='user_code' and meta_value='$smscode'");
if (!isset($userrow->user_id)) {
    exit(json_encode(array("error" => true, "message" => "Kod yanlış")));
}

$user_id = $userrow->user_id;

$userrow = $wpdb->get_row("SELECT * FROM wp_usermeta where meta_key='authorized_officer_phone' and user_id='$user_id'");
if (!isset($userrow->user_id)) {
    exit(json_encode(array("error" => true, "message" => "üyeliğiniz bulunamadı")));
}
$user_id = $userrow->user_id;
$phone_number = $userrow->meta_value;

$newPassword = rand(111111, 999999);;
$senmessage = "Yeni Parolanız : " . $newPassword;

$user_id = $userrow->user_id;

wp_set_password($newPassword, $user_id);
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
$result = sendSmsRequest('http://api.iletimerkezi.com/v1/send-sms', $xml, array('Content-Type: text/xml'));

exit(json_encode(array("error" => false, "message" => "Parolanız Sms Olarak Gönderilmiştir")));