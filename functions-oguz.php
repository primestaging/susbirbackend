<?php
function my_relationship_query($args, $field, $post)
{
    // get posts for current logged in user
    $args['author'] = get_current_user_id();

    return $args;
}
//add_filter('acf/fields/relationship/query/key=<field_key>', 'my_relationship_query', 10, 3);

function get_author_role()
{
    global $authordata;

    $author_roles = $authordata->roles;
    $author_role = array_shift($author_roles);
    if ($author_role == 'administrator') {
        $author_role = 'Yönetici';
    } elseif ($author_role == 'belediye') {
        $author_role = 'Belediye';
    } elseif ($author_role == 'tedarikci') {
        $author_role = 'Tedarikçi';
    } elseif ($author_role == 'ozelfirma') {
        $author_role = 'Kamu ve Özel Firmalar';
    } elseif ($author_role == 'susbiruye') {
        $author_role = 'SÜSBİR Üyesi';
    }

    return $author_role;
}

function get_authorphp_role()
{
    global $wp_query;
    $curauth = $wp_query->get_queried_object();
    $author_roles = $curauth->roles;
    $author_role = array_shift($author_roles);
    if ($author_role == 'administrator') {
        $author_role = 'Yönetici';
    } elseif ($author_role == 'belediye') {
        $author_role = 'Belediye';
    } elseif ($author_role == 'tedarikci') {
        $author_role = 'Tedarikçi';
    } elseif ($author_role == 'ozelfirma') {
        $author_role = 'Kamu ve Özel Firmalar';
    } elseif ($author_role == 'susbiruye') {
        $author_role = 'SÜSBİR Üyesi';
    } elseif ($author_role == 'pasif') {
        $author_role = 'Pasif';
    }

    return $author_role;
}
//attach our function to the wp_pagenavi filter
add_filter('wp_pagenavi', 'ik_pagination', 10, 2);

//customize the PageNavi HTML before it is output
function ik_pagination($html)
{
    $out = '';

    //wrap a's and span's in li's
    $out = str_replace("<div", "", $html);
    $out = str_replace("class='wp-pagenavi' role='navigation'>", "", $out);
    $out = str_replace("<a", "<li><a", $out);
    $out = str_replace("</a>", "</a></li>", $out);
    $out = str_replace("<span aria-current='page' class='current'>", "<li class='active'>", $out);
    $out = str_replace("</span>", "</li>", $out);
    $out = str_replace("</div>", "", $out);

    return '<div class="pagination-here">
            <ul>' . $out . '</ul>
        </div>';
}


function category_set_post_types($query)
{
    if ($query->is_category) :

        $query->set('post_type', 'urun');
    endif;
    if ($query->is_author) :

        $query->set('post_type', 'urun');
        $query->set('posts_per_page', '12');
    endif;
    return $query;
}
add_action('pre_get_posts', 'category_set_post_types');


function users_events_column($cols)
{
    $cols['urun'] = 'Ürünler';
    return $cols;
}

function user_events_column_value($value, $column_name, $id)
{
    if ($column_name == 'urun') {
        global $wpdb;
        $count = (int) $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(ID) FROM $wpdb->posts WHERE 
         post_type = 'urun' AND post_status = 'publish' AND post_author = %d",
            $id
        ));
        return $count;
    }
}

add_filter('manage_users_custom_column', 'user_events_column_value', 10, 3);
add_filter('manage_users_columns', 'users_events_column');



add_action('login_enqueue_scripts', function () {
    wp_dequeue_script('password-strength-meter');
    wp_dequeue_script('user-profile');
    wp_deregister_script('user-profile');

    $suffix = SCRIPT_DEBUG ? '' : '.min';
    wp_enqueue_script('user-profile', "/wp-admin/js/user-profile$suffix.js", array('jquery', 'wp-util'), false, 1);
});

add_filter('show_admin_bar', '__return_false');

function destek()
{

    header("Content-type:application/json");


    if (!isset($_POST["name"]) or empty($_POST["name"])) {
        exit(json_encode(array("error" => true, "message" => "İsim giriniz")));
    }
    if (!isset($_POST["tel"]) or empty($_POST["tel"])) {
        exit(json_encode(array("error" => true, "message" => "Telefon numarası giriniz")));
    }
    if (!isset($_POST["subject"]) or empty($_POST["subject"])) {
        exit(json_encode(array("error" => true, "message" => "Konu Seçiniz")));
    }
    if (!isset($_POST["message"]) or empty($_POST["message"])) {
        exit(json_encode(array("error" => true, "message" => "Mesaj giriniz")));
    }
    if (!isset($_POST["optionsKVKK"]) or empty($_POST["optionsKVKK"])) {
        exit(json_encode(array("error" => true, "message" => "Kişisel Veri Açık Rıza Metni'ni onaylamanız gerekmektedir.")));
    }

    $my_post     = array(
        'post_title' => stripslashes(strip_tags(trim($_POST["name"]))),
        'post_status' => 'publish',
        'post_type' => 'desteks',
    );
    $the_post_id = wp_insert_post($my_post);
    if (isset($_POST['optionsKVKK'])) {
        $kvkk = "Onaylandı";
    } else {
        $kvkk = "Onaylanmadı";
    }
    if (isset($_POST['optionsRadios'])) {
        $tanitim = "Onaylandı";
    } else {
        $tanitim = "Onaylanmadı";
    }
    update_field('ad_soyad', $_POST['name'], $the_post_id);
    update_field('telefon_numarasi', $_POST['tel'], $the_post_id);
    update_field('konu', $_POST['subject'], $the_post_id);
    update_field('mesaj', $_POST['message'], $the_post_id);
    update_field('kvkk_onayi', $kvkk, $the_post_id);
    update_field('tanitim_bilgilendirmeleri', $tanitim, $the_post_id);
    if (!$the_post_id) {
        exit(json_encode(array("error" => true, "message" => "Mesajınız İletilemedi Lütfen Tekrar Deneyin")));
    }
    /*
	
	//burayı aktif ederken $receiver_id=1; yapacaksın ki admin idsi 1 olsun
	// sendmessage kısmını değiştirebilirsin
	
	if($receiver_id and $receiver_id!=$author_id){
		$receiver_phone = get_field("authorized_officer_phone","user_".$receiver_id);
		if($receiver_phone){
		
		$username   = '5072700122';
		$password   = 'RF6389kjd';
		$orgin_name = 'SUSBIR PRTL';
		
		$senmessage = "Yeni Mesajnız Var ";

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
	}*/


    exit(json_encode(array("error" => false, "message" => "Mesajınız Gönderildi")));
    wp_die();
}


add_action('wp_ajax_destek', 'destek');
add_action('wp_ajax_nopriv_destek', 'destek');

function reklam()
{
    header("Content-type:application/json");
    if (!isset($_POST["name"]) or empty($_POST["name"])) {
        exit(json_encode(array("error" => true, "message" => "İsim giriniz")));
    }
    if (!isset($_POST["tel"]) or empty($_POST["tel"])) {
        exit(json_encode(array("error" => true, "message" => "Telefon giriniz")));
    }
    if (!isset($_POST["message"]) or empty($_POST["message"])) {
        exit(json_encode(array("error" => true, "message" => "Mesaj giriniz")));
    }
    if (!isset($_POST["optionsKVKK"]) or empty($_POST["optionsKVKK"])) {
        exit(json_encode(array("error" => true, "message" => "Kişisel Veri Açık Rıza Metni'ni onaylamanız gerekmektedir.")));
    }

    $my_post     = array(
        'post_title' => $_POST["name"],
        'post_status' => 'publish',
        'post_type' => 'reklams',
    );
    $the_post_id = wp_insert_post($my_post);
    if (isset($_POST['optionsKVKK'])) {
        $kvkk = "Onaylandı";
    } else {
        $kvkk = "Onaylanmadı";
    }
    if (isset($_POST['optionsRadios'])) {
        $tanitim = "Onaylandı";
    } else {
        $tanitim = "Onaylanmadı";
    }

    update_field('ad_soyad', $_POST['name'], $the_post_id);
    update_field('telefon_numarasi', $_POST['tel'], $the_post_id);
    update_field('mesaj', $_POST['message'], $the_post_id);
    update_field('kvkk_onayi', $kvkk, $the_post_id);
    update_field('tanitim_bilgilendirmeleri', $tanitim, $the_post_id);
    if (!$the_post_id) {
        exit(json_encode(array("error" => true, "message" => "Mesajınız İletilemedi Lütfen Tekrar Deneyin")));
    }
    exit(json_encode(array("error" => false, "message" => "Mesajınız Gönderildi")));
    wp_die();
}


add_action('wp_ajax_reklam', 'reklam');
add_action('wp_ajax_nopriv_reklam', 'reklam');

function wpb_hook_javascript()
{
    ?>
    <script>
        var searchactionurl = "<?php echo site_url(); ?>";
    </script>
<?php
}
add_action('wp_head', 'wpb_hook_javascript');

function get_posts_count_from_last_24h($post_type = 'urun')
{
    global $wpdb;

    $numposts = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(ID) " .
                "FROM {$wpdb->posts} " .
                "WHERE " .
                "post_status='publish' " .
                "AND post_type= %s " .
                "AND post_date> %s",
            $post_type,
            date('Y-m-d H:i:s', strtotime('-24 hours'))
        )
    );
    return $numposts;
}

function get_posts_count_from_last_24h_alimistek($post_type = 'alimistek')
{
    global $wpdb;

    $numposts = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(ID) " .
                "FROM {$wpdb->posts} " .
                "WHERE " .
                "post_status='publish' " .
                "AND post_type= %s " .
                "AND post_date> %s",
            $post_type,
            date('Y-m-d H:i:s', strtotime('-24 hours'))
        )
    );
    return $numposts;
}

function get_posts_count_from_today($post_type = 'urun')
{
    global $wpdb;

    $numposts = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(ID) " .
                "FROM {$wpdb->posts} " .
                "WHERE post_status='publish' " .
                "AND post_type= %s " .
                "AND DATE_FORMAT(post_date, '%Y-%m-%d') = %s",
            $post_type,
            date('Y-m-d', time())
        )
    );
    return $numposts;
}

function ace_block_wp_admin()
{
    if (is_admin() && !current_user_can('administrator') && !(defined('DOING_AJAX') && DOING_AJAX)) {
        wp_safe_redirect(home_url());
        exit;
    }
}
add_action('admin_init', 'ace_block_wp_admin');



function remove_personal_options()
{
    echo '<script type="text/javascript">jQuery(document).ready(function($) {
  
$(\'form#your-profile > h2\').remove(); // remove the "Personal Options" title

  
$(\'form#your-profile tr.user-rich-editing-wrap\').remove(); // remove the "Visual Editor" field
  
$(\'form#your-profile tr.user-admin-color-wrap\').remove(); // remove the "Admin Color Scheme" field
  
$(\'form#your-profile tr.user-comment-shortcuts-wrap\').remove(); // remove the "Keyboard Shortcuts" field
  
$(\'form#your-profile tr.user-admin-bar-front-wrap\').remove(); // remove the "Toolbar" field
  
$(\'form#your-profile tr.user-language-wrap\').remove(); // remove the "Language" field
  
$(\'form#your-profile tr.user-first-name-wrap\').remove(); // remove the "First Name" field
  
$(\'form#your-profile tr.user-last-name-wrap\').remove(); // remove the "Last Name" field
  
$(\'form#your-profile tr.user-nickname-wrap\').hide(); // Hide the "nickname" field
  
$(\'table.form-table tr.user-display-name-wrap\').remove(); // remove the “Display name publicly as” field
  
$(\'table.form-table tr.user-url-wrap\').remove();// remove the "Website" field in the "Contact Info" section
  
$(\'h2:contains("About Yourself"), h2:contains("About the user")\').remove(); // remove the "About Yourself" and "About the user" titles
  
$(\'form#your-profile tr.user-description-wrap\').remove(); // remove the "Biographical Info" field
  
$(\'form#your-profile tr.user-profile-picture\').remove(); // remove the "Profile Picture" field
  
$(\'table.form-table tr.user-aim-wrap\').remove();// remove the "AIM" field in the "Contact Info" section
 
$(\'table.form-table tr.user-yim-wrap\').remove();// remove the "Yahoo IM" field in the "Contact Info" section
 
$(\'table.form-table tr.user-jabber-wrap\').remove();// remove the "Jabber / Google Talk" field in the "Contact Info" section
 
});</script>';
}

add_action('admin_head', 'remove_personal_options');

add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/users', [
        'methods' => 'GET',
        'callback' => 'get_users_by_uye_urun_kategorileri',
        'args' => [
            'category' => [
                'required' => true,
                'validate_callback' => function ($param, $request, $key) {
                    return is_string($param);
                },
            ],
        ],
    ]);
    register_rest_route('custom/v1', '/postcount', [
        'methods' => 'GET',
        'callback' => 'get_post_counts',
    ]);
    
});

function get_users_by_uye_urun_kategorileri($request) {
    $category = $request->get_param('category');

    $args = [
        'meta_query' => [
            [
                'key' => 'uye_urun_kategorileri',
                'value' => $category,
                'compare' => 'LIKE',
            ],
        ],
    ];

    $user_query = new WP_User_Query($args);
    $users = $user_query->get_results();

    if (empty($users)) {
        return new WP_Error('no_users', 'No users found', ['status' => 404]);
    }

    $response = [];
    foreach ($users as $user) {
        $response[] = [
            'id' => $user->ID,
            'name' => $user->display_name,
            'category' => get_user_meta($user->ID, 'uye_urun_kategorileri', true),
        ];
    }

    return new WP_REST_Response($response, 200);
}

function get_post_counts($request) {

    $urun_count = get_posts_count_from_last_24h();
    
    $alimistek_count = get_posts_count_from_last_24h_alimistek();

    $response = [
        'urun_count' => $urun_count,
        'alimistek_count' => $alimistek_count,
    ];

    return new WP_REST_Response($response, 200);
}

function kisalt($kelime, $str = 350)
{
    if (strlen($kelime) > $str) {
        if (function_exists("mb_substr")) $kelime = mb_substr($kelime, 0, $str, "UTF-8") . '...';
        else $kelime = substr($kelime, 0, $str) . '..';
    }
    return $kelime;
}

function NumarayiFormatla($TelefonNumarasi)
{
    if (strlen($TelefonNumarasi) == 10) {
        $TelefonNumarasi = preg_replace('/[^0-9]/', '', $TelefonNumarasi);
        $AlanKodu = substr($TelefonNumarasi, 0, 3);
        $UcHane = substr($TelefonNumarasi, 3, 3);
        $ikiHane = substr($TelefonNumarasi, 6, 2);
        $SonikiHane = substr($TelefonNumarasi, 8, 2);
        $TelefonNumarasi = '0 (' . $AlanKodu . ') ' . $UcHane . ' ' . $ikiHane . ' ' . $SonikiHane;
    }

    return $TelefonNumarasi;
}

add_action('wp_before_admin_bar_render', function () {
    global $wp_admin_bar;
    $wp_admin_bar->remove_menu('wp-logo');
}, 7);

add_action('rest_api_init', function () {
    add_filter('rest_user_query', 'filter_users_by_uye_urun_kategorileri', 10, 2);
});

function filter_users_by_uye_urun_kategorileri($args, $request) {
    $category = $request->get_param('uye_urun_kategorileri');
    
    if ($category) {
        $args['meta_query'] = [
            [
                'key' => 'uye_urun_kategorileri',
                'value' => $category,
                'compare' => 'LIKE',
            ],
        ];
    }
    
    return $args;
}

// function custom_dashboard_uyeler()
//  {
//     $countuye = count_users();
//     $countroller = $countuye['avail_roles'];
//     $susbiruyesayisi = $countroller['susbiruye'];
//     $belediyesayisi =  $countroller['belediye'];
//     $tedarikcisayisi = $countroller['tedarikci'];
//     $kamusayisi = $countroller['ozelfirma'];
//     $pasif = $countroller['pasif'];
//     $dataPoints = array(
//         array("label"=> "SÜSBİR Üye Sayısı", "y"=> $susbiruyesayisi),
//         array("label"=> "Belediye Sayısı", "y"=> $belediyesayisi),
//         array("label"=> "Tedarikçi Sayısı", "y"=> $tedarikcisayisi),
//         array("label"=> "Kamu - Özel Firmalar", "y"=> $kamusayisi),
//         array("label"=> "Pasif Üye Sayısı", "y"=> $pasif),

//     );


//     echo " <script>" ;
//     echo 'window.onload = function() {

//         var chart = new CanvasJS.Chart("chartContainer", {
//             theme: "light2", // "light1", "light2", "dark1", "dark2"
//             exportEnabled: true,
//             animationEnabled: true,
//             title: {
//                 text:  "SÜSBİR Üyeleri"
//             },
//             data: [{
//                 type: "pie",
//                 startAngle: 25,
//                 toolTipContent: "<b>{label}</b>: {y}%",
//                 showInLegend: "true",
//                 legendText: "{label}",
//                 indexLabelFontSize: 16,
//                 indexLabel: "{label} - {y}",
//                 dataPoints:'; 
//     echo json_encode($dataPoints, JSON_NUMERIC_CHECK); 
//     echo '
//             }]
//         });
//         chart.render();

//         }';
//     echo "</script>";
//     echo '<div id="chartContainer" style="height: 450px; width: 100%;"></div>';
// }

function remove_dashboard_widgets()
{
    global $wp_meta_boxes;

    unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press']);
    unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links']);
    unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_activity']);
    unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']);
    unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_plugins']);
    unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_drafts']);
    unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_comments']);
    unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_primary']);
    unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']);
}

add_action('wp_dashboard_setup', 'remove_dashboard_widgets');

// function custom_admin_js() {
//     $url = 'https://canvasjs.com/assets/script/canvasjs.min.js';
//     echo '<script type="text/javascript" src="'. $url . '"></script>';
// }
// add_action('admin_footer', 'custom_admin_js');

function change_dashboard_column_width()
{
    ?>
    <style>
        @media only screen and (min-width: 500px) {
            #dashboard-widgets .postbox-container {
                width: 33.3% !important;
            }
        }

        .not-active {


            text-decoration: none;
            color: black;
        }
    </style>
    <?php
    }
    add_action('admin_head', 'change_dashboard_column_width');

    remove_action('welcome_panel', 'wp_welcome_panel');

    add_action('wp_dashboard_setup', 'my_custom_dashboard_widgets');

    function my_custom_dashboard_widgets()
    {
        global $wp_meta_boxes;

        wp_add_dashboard_widget('custom_tumuye_widget', 'Toplam SÜSBİR Portal Üye Sayısı', 'custom_dashboard_tumuyeler');
        wp_add_dashboard_widget('custom_susbir_widget', 'Toplam SÜSBİR Portal Üye Firmalar Sayısı', 'custom_dashboard_uyeler');
        wp_add_dashboard_widget('custom_belediye_widget', 'Toplam Belediyeler Sayısı', 'custom_dashboard_belediye');
        wp_add_dashboard_widget('custom_tedarik_widget', 'Toplam Tedarikçiler Sayısı', 'custom_dashboard_tedarik');
        wp_add_dashboard_widget('custom_kamuozel_widget', 'Toplam Kamu ve Özel Firmalar Sayısı', 'custom_dashboard_kamuozel');
        wp_add_dashboard_widget('custom_pasif_widget', 'Toplam Pasif Üye Sayısı', 'custom_dashboard_pasif');
        wp_add_dashboard_widget('custom_urun_widget', 'Toplam Ürün Sayısı', 'custom_dashboard_urun');
        wp_add_dashboard_widget('custom_taslak_widget', 'Toplam Taslak Ürün Sayısı', 'custom_dashboard_taslak');
        wp_add_dashboard_widget('custom_alimistek_widget', 'Toplam Alım & istek Sayısı', 'custom_dashboard_alimistek');
    }

    function custom_dashboard_tumuyeler()
    {
        $countuye = count_users();
        $susbiruyesayisi = $countuye['total_users'];
        echo "<a href='https://susbirportal.com/wp-admin/users.php' class='not-active'><h1 style='font-size:80px'>" . $susbiruyesayisi . "</h1></a>";
        echo "<a href='https://susbirportal.com/?exportxls=xlsx&type=tumuyeler'>Excel olarak dışarı aktar</a>";
    }

    function custom_dashboard_uyeler()
    {
        $countuye = count_users();
        $countroller = $countuye['avail_roles'];
        $susbiruyesayisi = $countroller['susbiruye'];
        echo "<a href='https://susbirportal.com/wp-admin/users.php?role=susbiruye' class='not-active'><h1 style='font-size:80px'>" . $susbiruyesayisi . "</h1></a>";
        echo "<a href='https://susbirportal.com/?exportxls=xlsx&type=susbiruye'>Excel olarak dışarı aktar</a>";
    }

    function custom_dashboard_belediye()
    {
        $countuye = count_users();
        $countroller = $countuye['avail_roles'];
        $susbiruyesayisi = $countroller['belediye'];
        echo "<a href='https://susbirportal.com/wp-admin/users.php?role=belediye' class='not-active'><h1 style='font-size:80px'>" . $susbiruyesayisi . "</h1></a>";
        echo "<a href='https://susbirportal.com/?exportxls=xlsx&type=belediye'>Excel olarak dışarı aktar</a>";
    }

    function custom_dashboard_tedarik()
    {
        $countuye = count_users();
        $countroller = $countuye['avail_roles'];
        $susbiruyesayisi = $countroller['tedarikci'];
        if ($susbiruyesayisi == null) {
            $susbiruyesayisi = 0;
        }
        echo "<a href='https://susbirportal.com/wp-admin/users.php?role=tedarikci' class='not-active'><h1 style='font-size:80px'>" . $susbiruyesayisi . "</h1></a>";
        echo "<a href='https://susbirportal.com/?exportxls=xlsx&type=tedarikci'>Excel olarak dışarı aktar</a>";
    }

    function custom_dashboard_kamuozel()
    {
        $countuye = count_users();
        $countroller = $countuye['avail_roles'];
        $susbiruyesayisi = $countroller['ozelfirma'];
        echo "<a href='https://susbirportal.com/wp-admin/users.php?role=ozelfirma' class='not-active'><h1 style='font-size:80px'>" . $susbiruyesayisi . "</h1></a>";
        echo "<a href='https://susbirportal.com/?exportxls=xlsx&type=ozelfirma'>Excel olarak dışarı aktar</a>";
    }

    function custom_dashboard_pasif()
    {
        $countuye = count_users();
        $countroller = $countuye['avail_roles'];
        $susbiruyesayisi = $countroller['pasif'];
        echo "<a href='https://susbirportal.com/wp-admin/users.php?role=pasif' class='not-active'><h1 style='font-size:80px'>" . $susbiruyesayisi . "</h1></a>";
        echo "<a href='https://susbirportal.com/?exportxls=xlsx&type=pasif'>Excel olarak dışarı aktar</a>";
    }

    function custom_dashboard_urun()
    {
        $urunsayisi = wp_count_posts('urun')->publish;
        echo "<a href='https://susbirportal.com/wp-admin/edit.php?post_type=urun' class='not-active'><h1 style='font-size:80px'>" . $urunsayisi . "</h1></a>";
    }
    function custom_dashboard_taslak()
    {
        $urunsayisi = wp_count_posts('urun')->draft;
        echo "<a href='https://susbirportal.com/wp-admin/edit.php?post_status=draft&post_type=urun' class='not-active'><h1 style='font-size:80px'>" . $urunsayisi . "</h1></a>";
    }
    function custom_dashboard_alimistek()
    {
        $urunsayisi = wp_count_posts('alimistek')->publish;
        echo "<a href='https://susbirportal.com/wp-admin/edit.php?post_type=alimistek' class='not-active'><h1 style='font-size:80px'>" . $urunsayisi . "</h1></a>";
    }



    function wcr_list_users($atts) {
        // I don't use shortcode_atts because I want to have a dynamic number of attributes
        $query = new WP_User_Query($atts);
        $results = $query->get_results();

        // no results
        if (empty($results)) {
            return;
        }

        // when we have results
        ob_start();
        foreach ($results as $item) {
            $author_id = $item->ID;
            $user_id = 'user_' . esc_html($author_id);
            $user_logo = get_field('user_logo', $user_id);
            $user_logo_image = $user_logo["url"];
            ?>
        <div class="slide-content h-100">
            <div class="slide-content-img-box"> <a href="<?php echo get_author_posts_url($author_id); ?>"><img src="<?php echo ($user_logo_image ? $user_logo_image : home_url() . '/default.jpg'); ?>" alt=""></a> </div>
            <div class="text-slide">
                <a class="custom-color" href="<?php echo get_author_posts_url($author_id); ?>"> <?php echo get_field('user_title',   $user_id) ?></a>
            </div>
        </div>
<?php
    }
    return ob_get_clean();
}

add_shortcode('list_users', 'wcr_list_users');


function getUsersByProductsCount(){

    $authors = get_transient('susbir_all_authors');
if (empty($authors)){

    $user_args = array(
    'role__in'    => array('susbiruye'),
    'orderby' => 'DESC',
    'order'   => 'post_count',
    'count_total'  => true, 
    'has_published_posts' => array('urun'),
    );

    $authors = new WP_User_Query( $user_args );
    set_transient('susbir_all_authors', $authors, 1 * HOUR_IN_SECONDS );
}

$total= $authors->get_total();
$authors = $authors->results;
$userListByPostCount = array();

$user_lists = get_transient( "user_list_post_count" );
if(!$user_lists){
    foreach($authors as $author):
        $user_id = $author->data->ID;
        $user_post_count = count_user_posts( $user_id, 'urun', false);
        $userListByPostCount[$user_id]=$user_post_count;
    endforeach;
    
    $user_lists = $userListByPostCount;
    set_transient( "user_list_post_count", $user_lists,  1 * HOUR_IN_SECONDS );
}
arsort($user_lists);
return $user_lists;
}

// Enable the option show in rest
add_filter( 'acf/rest_api/field_settings/show_in_rest', '__return_true' );

// Enable the option edit in rest
add_filter( 'acf/rest_api/field_settings/edit_in_rest', '__return_true' );


function get_user_roles($object, $field_name, $request) {
    return get_userdata($object['id'])->roles;
  }
  
  add_action('rest_api_init', function() {
    register_rest_field('user', 'roles', array(
      'get_callback' => 'get_user_roles',
      'update_callback' => null,
      'schema' => array(
        'type' => 'array'
      )
    ));
  });

add_filter( 'rest_post_collection_params', 'big_json_change_post_per_page', 10, 1 );
function big_json_change_post_per_page( $params ) {
    if ( isset( $params['per_page'] ) ) {
        $params['per_page']['maximum'] = 10000;
    }
    return $params;
}

add_filter( 'rest_user_collection_params', 'big_json_change_user_per_page', 10, 1 );
function big_json_change_user_per_page( $params ) {
    if ( isset( $params['per_page'] ) ) {
        $params['per_page']['maximum'] = 10000;
    }
    return $params;
}

add_filter( 'rest_urun_collection_params', 'big_json_change_urun_per_page', 10, 1 );
function big_json_change_urun_per_page( $params ) {
    if ( isset( $params['per_page'] ) ) {
        $params['per_page']['maximum'] = 10000;
    }
    return $params;
}

add_filter( 'acf/rest_api/item_permissions/update', function( $permission, $request, $type ) {
    if ( 'user' == $type && method_exists( $request, 'get_param' ) && get_current_user_id() == $request->get_param( 'id' ) ) {
        return true;
    }
    return $permission;
}, 10, 3 );

function mb_strtoupper_tr($metin){
    //diğer karakterler de bu şekilde eklenebilir.
     $metin=str_replace('i', 'İ', $metin);
  
     //kalan karakteleri büyütüp geri çeviriyoruz.
     return mb_strtoupper($metin,'UTF8');
 }

 function user_query_count_post_type($args){
    $args->query_from = str_replace("post_type = post AND", "post_type IN ('post','urun') AND ", $args->query_from);
}

// Update CSS within admin area
function zi_admin_styles() {
    wp_enqueue_style('admin-styles', get_template_directory_uri().'/css/dashboard.css');
  }
  add_action('admin_enqueue_scripts', 'zi_admin_styles');

  function remove_core_updates(){
    global $wp_version;return(object) array('last_checked'=> time(),'version_checked'=> $wp_version,);
    }
    add_filter('pre_site_transient_update_core','remove_core_updates');
    add_filter('pre_site_transient_update_plugins','remove_core_updates');
    add_filter('pre_site_transient_update_themes','remove_core_updates');

function my_multiple_custom_post_type_notifications() {
    global $menu;

    // Define custom post types
    $post_types = array(
        'urun',
        'alimistek',
        'messages',
    );

    foreach ($post_types as $post_type) {
        // Last 24 hours posts count for each custom post type
        $args = array(
            'post_type'      => $post_type,
            'posts_per_page' => -1,
            'date_query'     => array(
                'after' => date('Y-m-d H:i:s', strtotime('-24 hours')),
            ),
        );

        $query = new WP_Query($args);
        $post_count = $query->found_posts;

        // Add the notification to the menu
        foreach ($menu as $key => $value) {
            if ($menu[$key][2] == 'edit.php?post_type=' . $post_type) {
                $menu[$key][0] .= ' <span class="awaiting-mod count-' . $post_count . '"><span class="pending-count">' . $post_count . '</span></span>';
            }
        }
    }
}
add_action('admin_menu', 'my_multiple_custom_post_type_notifications');