<?php 

 require($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

$menuLocations = get_nav_menu_locations();
$menuID = $menuLocations['menu-4'];
$menuitems = wp_get_nav_menu_items($menuID);


header("X-Robots-Tag: noindex, nofollow", true);
header('Content-Type: application/json');
echo json_encode($menuitems, JSON_UNESCAPED_UNICODE, JSON_FORCE_OBJECT);
