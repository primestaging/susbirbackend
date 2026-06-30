<?php /* Template Name: JSON-Uye  */

$countuye = count_users();
$countroller = $countuye['avail_roles'];
$susbiruyesayisi = $countroller['susbiruye'];
$belediyesayisi =  $countroller['belediye'];
$tedarikcisayisi = $countroller['tedarikci'];
$kamusayisi = $countroller['ozelfirma'];

if($tedarikcisayisi==null): $tedarikcisayisi = 0;  endif;

if($kamusayisi==null): $kamusayisi = 0;  endif;

$fields = array(
    "susbiruyesayisi" => $countroller['susbiruye'],
    "belediyesayisi" => $countroller['belediye'],
    "tedarikcisayisi" => $tedarikcisayisi,
    "kamusayisi" => $kamusayisi,
);
header("X-Robots-Tag: noindex, nofollow", true);
header('Content-Type: application/json');
echo json_encode($fields, JSON_UNESCAPED_UNICODE, JSON_FORCE_OBJECT);
