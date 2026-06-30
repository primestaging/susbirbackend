<?php /* Template Name: JSON  */

$saksi = findCustomFieldsDefaultData("Saksı Durumu");

$ebat = findCustomFieldsDefaultData("Ebat (cm.)");

$latince =  findCustomFieldsDefaultData("Latince İsim");

$govde = findCustomFieldsDefaultData("Gövde Çevresi - Kutur Cm.");

$fiyat = findCustomFieldsDefaultData("Fiyat Birim");

$stok = findCustomFieldsDefaultData("Stok Birim");

// $fields = array($saksi,$ebat,$latince,$govde,$stok,$fiyat);

function convertToRealArray($field) {
	$temp = [];
	foreach($field as $f) {
		$x = [];
		$x['id'] = $f;
		if (strpos($f, '|||') !== false) {
			$s = explode('|||', $f);
			$x['latinName'] = $s[0];
			$x['turkishName'] = $s[1];
		}
		else {
			$x['name'] = $f;
		}
		$temp[] = $x;
	}
	return $temp;
}

$fields = array(
    "saksi" => convertToRealArray($saksi),
    "ebat" => convertToRealArray($ebat),
    "latince" => convertToRealArray($latince),
    "govde" => convertToRealArray($govde),
    "stok" => convertToRealArray($stok),
    "fiyat" => convertToRealArray($fiyat),
);
header("X-Robots-Tag: noindex, nofollow", true);
header('Content-Type: application/json');
echo json_encode($fields, JSON_UNESCAPED_UNICODE, JSON_FORCE_OBJECT);

?>