<?php 

$menuLocations = get_nav_menu_locations();
$menuID = $menuLocations['menu-1'];
$menuitems = wp_get_nav_menu_items($menuID);

print_r($menuitems);
// if($tedarikcisayisi==null): $tedarikcisayisi = 0;  endif;

// if($kamusayisi==null): $kamusayisi = 0;  endif;


//header("X-Robots-Tag: noindex, nofollow", true);
//header('Content-Type: application/json');
//echo json_encode($menuitems, JSON_UNESCAPED_UNICODE, JSON_FORCE_OBJECT);
