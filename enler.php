<?php

require($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

header("Content-type: application/json");

 $args = array(
                    'range' => 'last30days',
                    'post_type' => 'urun',
                    'limit' => 1,
                    'freshness' => 1
                );

                $popular = new WPP_query($args);
                $enpopulerurun = $popular->get_posts();

                $birayoncekitarih = date("Y-m-d", strtotime("-1 month", time()));

                $sql = "SELECT SQL_CALC_FOUND_ROWS wp_users.ID,post_count FROM wp_users RIGHT JOIN (SELECT post_author, COUNT(*) as post_count FROM wp_posts WHERE ( ( post_type = 'urun' AND ( post_status = 'publish' ) AND post_date> CURDATE() - INTERVAL 30 DAY) ) GROUP BY post_author) p ON (wp_users.ID = p.post_author)  ORDER BY post_count DESC LIMIT 1 ";

$result = $wpdb->get_results($sql, OBJECT);
$author_id =  $result[0]->ID;
$user_id = 'user_' . esc_html($author_id);
$user_logo = get_field('user_logo', $user_id);
$user_logo_image = $user_logo["url"];

$enler = array(
    "urun" => array(
        "id" => $enpopulerurun[0]->id,
        "gorsel" => get_the_post_thumbnail_url($enpopulerurun[0]->id),
        "baslik" => get_the_title($enpopulerurun[0]->id),
        "altbaslik" => "En Çok Görüntülenen Ürün",
    ),
    "uye" => array(
        "id" => $author_id,
        "gorsel" => $user_logo_image,
        "baslik" => get_field('user_title',   $user_id),
        "altbaslik" => "En Aktif Üye",
    )

);
header("X-Robots-Tag: noindex, nofollow", true);
header('Content-Type: application/json');
echo json_encode($enler, JSON_UNESCAPED_UNICODE, JSON_FORCE_OBJECT);
