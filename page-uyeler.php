<?php  /* Template Name: Üye Firmalar  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if ((!is_user_logged_in() && get_field('tip') == "belediye") || (!is_user_logged_in() && get_field('tip') == "ozelfirma")) {
    wp_redirect('https://susbirportal.com/uyelere-ozel-sayfa/', 301);
    exit;
}

// $author_id = get_current_user_id();
// if (!$author_id) {
//     header("location: " . site_url());
//     exit;
// }

$user = wp_get_current_user();
$roles = (array) $user->roles;
if ((!in_array("susbiruye", $roles) && !in_array("administrator", $roles)) && (get_field('tip') == "belediye" || get_field('tip') == "ozelfirma")) {
    wp_redirect('https://susbirportal.com/404', 301);
    exit();
}

get_header();
global $wp;
global $wp_query;
$filter_form_action = home_url(add_query_arg(array(), $wp->request));

$role = get_field('tip');
$args = array(
    'role' => $role,
    'orderby' => 'user_full_name',
    'order' => 'ASC',
    'fields' => 'all_with_meta',
);

// Şehir ID'sini al
$sehir_id = null;
if (null !== get_query_var('il') && !empty(get_query_var('il'))) {
    $sehir_id = get_query_var('il');
}

// Kategori ID'sini al
$kategori_id = null;
if (null !== get_query_var('kategori') && !empty(get_query_var('kategori'))) {
    $kategori_id = get_query_var('kategori');
}

// Meta query ayarları
$meta_query = array('relation' => 'AND');

if ($sehir_id) {
    $meta_query[] = array(
        'key' => 'user_city',
        'compare' => '=',
        'value' => $sehir_id,
    );
}

if ($kategori_id) {
     $meta_query[] = array(
        'key' => 'uye_urun_kategorileri',
        'compare' => 'LIKE',
        'value' => $kategori_id,
    );
}

if (!empty($meta_query)) {
    $args['meta_query'] = $meta_query;
}

$current_page = get_query_var('paged') ? (int) get_query_var('paged') : 1;
$users_per_page = 10;
$args['number'] = $users_per_page;
$args['paged'] = $current_page;

?>



<section>
    <div class="container">
        <div class="row">
            <div class="col-md-6 for-header-push">
                <div class="account-title-all">
                    <ul>
                        <li> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#"> <?php wp_title(''); ?> </a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>

<section id="">
    <div class="container">
        <div class="row pt-28">
            <div class="col-md-6 text-left" style="position: relative; top: 10px;">
                <h3 class="all-h3"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> <?php wp_title(''); ?></h3>
            </div>
            <div class="col-md-6 text-right-m">

 
            <form method="GET" action="<?php echo $filter_form_action; ?>">
    <div class="company-box inline-block pl-05 btn-mobile">
        <select name="il" id="il" data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." data-live-search-normalize="true" class="selectpicker relative" onchange="this.form.submit()">
            <option value="">Tüm Şehirler</option>
            <?php
            $sehirler = get_terms('sehir', array('hide_empty' => false));
            if (!empty($sehirler)) :
                foreach ($sehirler as $sehir) :
                    ?>
                    <option <?php if ($sehir_id == $sehir->term_id) : ?> selected <?php endif; ?> value="<?php echo $sehir->term_id; ?>"><?php echo $sehir->name; ?></option>
            <?php
                endforeach;
            endif;
            ?>
        </select>
        </div>
<?php if(get_field('tip') == "susbiruye"): ?>
        <div class="company-box inline-block pl-05 btn-mobile">
        <select name="kategori" id="kategori" data-live-search="true" class="selectpicker relative" onchange="this.form.submit()">
            <option value="">Tüm Kategoriler</option>
            <?php
            $kategoriler = get_terms('category', array('hide_empty' => false, 'parent' => 0)); // 'kategori' teriminin taxonomi adı doğru olmalıdır
            if (!empty($kategoriler)) :
                foreach ($kategoriler as $kategori) :
                    ?>
                    <option <?php if ($kategori_id == $kategori->term_id) : ?> selected <?php endif; ?> value="<?php echo $kategori->term_id; ?>"><?php echo $kategori->name; ?></option>
            <?php
                endforeach;
            endif;
            ?>
        </select>
    </div>
<?php endif; ?>
</form>

            </div>
        </div>
</section>


<section id="uye-firmalar-list" class="pt-0">
    <div class="container">

        <!-- DÖNGÜ -->
        <?php

        //$authors = get_users($args);
        $authors = new WP_User_Query($args);
        $total_users = $authors->get_total();
        $num_pages = ceil($total_users / $users_per_page);

        if ($total_users < $users_per_page) {
            $users_per_page = $total_users;
        }
        if ($authors->get_results()) :
            foreach ($authors->get_results() as $user) :
                //foreach ($authors as $user) :

                $user_id = 'user_' . esc_html($user->ID);
                $user_logo = get_field('user_logo', $user_id);
                $user_logo_image = $user_logo["url"]; ?>
                <div class="row horizontal-list-item">
                    <div class="col-md-2">
                        <div class="img-box">
                            <a href="<?php echo get_author_posts_url($user->ID); ?>">
                                <img class="bg-white" src="<?php echo ($user_logo_image ? $user_logo_image : home_url() . '/default.jpg'); ?>" alt="">
                            </a>
                        </div>
                    </div>
                    <div class="horizontal-list-item__content col-md-10">
                        <h3>
                            <a href="<?php echo get_author_posts_url($user->ID); ?>" class="horizontal-list-item__title"> <?php $firma_name = get_field('user_full_name', $user_id); echo mb_strtoupper_tr($firma_name); ?></a>
                        </h3>
                        <p class="horizontal-list-item__description">
                            <?php $yetkililer = get_userdata($user->ID);
                                    $yetkililer = $user->roles;
                                    if (in_array('susbiruye', $yetkililer, true)) : the_field('authorized_officer', $user_id);
                                    else : the_field('user_title', $user_id);
                                    endif;  ?><br><br>
                            <?php the_field('kisa_aciklama', $user_id); ?>
                        </p>
                        <?php 
                        if(get_field('uye_urun_kategorileri',$user_id)): 
                        $category_ids = get_field('uye_urun_kategorileri', $user_id);
                        ?>
                        <div class="uye-cat-new">
                            <?php 
                            if (!empty($category_ids)) {
                                $links = array();
                                foreach ($category_ids as $id) {
                                    $category = get_term($id, 'category');
                                    if ($category) {
                                        $link = get_term_link($category);
                                        $links[] = '<a href="' . esc_url($link) . '">' . esc_html($category->name) . '</a>';
                                    }
                                }
                                echo implode(' | ', $links);  // Linkleri ' | ' ile ayırarak göster
                            }
                            ?>
                        </div>
                        <?php endif;
                        ?>
                        <ul class="pt-10">
                            <li>
                                <a href="#" class="disabled"><img src="<?php echo get_theme_file_uri('images/svg/green-location.svg'); ?>" alt="" style="width: 11px; height: 15px;">
                                    <span class="horizontal-list-item__address"><?php $sehir = get_field('user_city', $user_id);
                                                                                        echo $sehir->name; ?></span>
                                </a>
                            </li>
							<?php if(get_field('ulke', $user_id)): ?>
							<li>
                                <a href="#" class="disabled"><img src="<?php echo get_theme_file_uri('images/svg/green-location.svg'); ?>" alt="" style="width: 11px; height: 15px;">
                                    <span class="horizontal-list-item__address"><?php echo get_field('ulke', $user_id); ?></span>
                                </a>
                            </li>
							<?php endif; ?>
                            <li>
                                <a href="<?php echo get_author_posts_url($user->ID); ?>"> <img src="<?php echo get_theme_file_uri('images/svg/green-message.svg'); ?>" alt="">
                                    <span class="horizontal-list-item__mail"><?php the_field('authorized_officer_email', $user_id) ?> </span>
                                </a>
                            </li>
                            <?php if (get_field('authorized_officer_phone_s', $user_id)) : ?>
                                <li>
                                    <a href="tel://<?php the_field('authorized_officer_phone_s', $user_id) ?>" target="_blank"> <img src="<?php echo get_theme_file_uri('images/svg/green-phone.svg'); ?>" alt="">
                                        <span class="horizontal-list-item__tel"><?php echo  NumarayiFormatla(get_field('authorized_officer_phone_s', $user_id)) ?></span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (get_field('user_website', $user_id)) :
                                        $site = get_field('user_website', $user_id);
                                        $site = str_replace(array('http://', 'https://'), '', $site);
                                        $site = rtrim($site, '/'); ?>
                                <li>
                                    <a href="http://<?php echo $site ?>" target="_blank"> <img src="<?php echo get_theme_file_uri('images/svg/green-world.svg'); ?>" alt="">
                                        <span class="horizontal-list-item__siteurl"><?php echo $site ?></span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="col-md-12 text-center">
                <?php



                    $out = paginate_links(array(
                        'base' => preg_replace('/\?.*/', '', get_pagenum_link(1)) . '%_%',
                        'format' => '/page/%#%/',
                        'prev_text' => __('&laquo;'), // text for previous page
                        'next_text' => __('&raquo;'), // text for next page
                        'current' => max(1, get_query_var('paged')),
                        'total' => $num_pages,
                        "type" => "list"
                    ));
                    $out = str_replace("class='page-numbers'", "", $out);
                    $out = str_replace('><span aria-current="page" class="page-numbers current"', " class='active'", $out);
                    $out = str_replace('</span>', "", $out);
                    $out = str_replace('class="page-numbers"', 'class="page larger"', $out);
                    $out = str_replace('class="next page-numbers"', 'class="nextpostslink" rel="next"', $out);


                    echo '<div class="pagination-here">
                            ' . $out . '
                            </div>';
                    ?>
            </div>

        <?php endif; ?>
        <!-- DÖNGÜ -->
    </div>

</section>


<?php get_footer(); ?>