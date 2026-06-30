<?php  /* Template Name: Alım İsteklerim  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!is_user_logged_in()){
	wp_redirect( 'https://susbirportal.com/uyelere-ozel-sayfa/', 301 ); 
  exit;
}
$author_id = get_current_user_id();
if (!$author_id) {
    if (!is_user_logged_in()) {
        header("location: " . site_url());
        exit;
    }
}
get_header();
$subPage = getSubPages(1037,130);
$editProductUrl = null;
if(isset($subPage[1])){
	$editProductUrl = get_permalink($subPage[1]->ID);
}
?>

<section id="account">
    <div class="container for-header-push">
        <div class="row">
            <div class="col-md-3">
                <div class="account-title-all pt-0 pb-30">
                    <ul>
                        <li> <a href="<?php echo home_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#"> Hesabım</a></li>
                    </ul>
                </div>
                <div class="hesabim-baslik">
                    <h3>Hesabım</h3>
                </div>
                <div class="hesap-tasiyici">
                    <ul>
                        <?php
                        $menuLocations = get_nav_menu_locations();
                        $menuID = $menuLocations['menu-3'];
                        $menuitems = wp_get_nav_menu_items($menuID);
                        foreach ($menuitems as $item) :
                            $link = $item->url;
                            $title = $item->title;
                            $id = $item->object_id;
                            ?>
                            <li <?php if ($id == $post->ID) echo 'class="hesap-tasiyici-active"' ?>><a class="account-a" href="<?php echo $link; ?>"><?php echo $title; ?></a> </li>

                        <?php endforeach; ?>
                        <li> <a class="account-a" href="<?php echo wp_logout_url(home_url("/")); ?>">Çıkış </a> </li>
                    </ul>
                </div>
                <div class="select-responsive-menu">
                    <select name="selectpage" id="selectPageUrl" class="selectpicker relative">
                        <?php
                        $menuLocations = get_nav_menu_locations();
                        $menuID = $menuLocations['menu-3'];
                        $menuitems = wp_get_nav_menu_items($menuID);
                        foreach ($menuitems as $item) :
                            $link = $item->url;
                            $title = $item->title;
                            $id = $item->object_id;
                            ?>
                            <option value="<?php echo $link; ?>"><?php echo $title; ?></option>

                        <?php endforeach; ?>
                        <option value="<?php echo wp_logout_url(home_url("/")); ?>">Çıkış </option>
                    </select>
                </div>
            </div>
            <div class="col-md-9 pt-10 mt-60 mt-60-mobile sidebar-content">
                <section id="all-urunler">
                    <div class="row pb-50">
                        <div class="col-md-6 text-left md-center">
                            <h3 class="all-title extra-size bold"> Alım - İstekler</h3>
                        </div>
                        <div class="col-md-6 text-right-m">
                            <a class="yeni-alim-istek-ekle bold center-mobile" href="<?php echo (isset($subPage[0]->ID) ? get_permalink($subPage[0]->ID) : '') ?>"> Alım İsteği Oluştur </a>
                        </div>
                    </div>
                    <?php $args = array(
                        'posts_per_page'    => 5,
                        'post_type'        => 'alimistek',
                        //'author'        => $author_id,
                        'author__in'        => array($author_id),
                        'post_status' => 'publish',
                        'paged' => get_query_var('paged'),
                        /*'meta_query'	=> array(
									'relation'		=> 'AND',
									array(
										'key'		=> 'location',
										'value'		=> 'Melbourne',
										'compare'	=> '='
									),
									array(
										'key'		=> 'attendees',
										'value'		=> 100,
										'type'		=> 'NUMERIC',
										'compare'	=> '>'
									)
								)*/
                    );
                    global $wp_query;
                    //$args = array_merge( $wp_query->query_vars, array( 'post_type' => 'product' ) );
                    query_posts($args);
                    $currentUserInfo = wp_get_current_user();
                   // $author_id = get_current_user_id();
                    $user_full_name = get_field('user_full_name', "user_" . $author_id);

                    if (have_posts()) :

                        ?>
                        <table id="alim-istek-table" class="table table-striped table-sm table-default" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th class="th-sm" width="10%">Sahibi</th>
                                    <th class="th-sm" width="10%">Tip</th>
                                    <th class="th-sm" width="10%">Tarih</th>
                                    <th class="th-sm" width="25%">Başlık</th>
                                    <th class="th-sm" width="25%">Açıklama</th>
                                    <!-- <th class="th-sm" width="10%">Durum</th> -->
                                    <th class="th-sm" width="10%">Düzenle</th>
                                    <th class="th-sm" width="10%">Sil</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php

                                    while (have_posts()) : the_post();



                                        ?>
                                    <tr >
                                        <td data-th="Sahibi" onclick="location.href='<?php the_permalink(); ?>';"><?php echo  $user_full_name; ?></td>
                                        <td data-th="Tip" onclick="location.href='<?php the_permalink(); ?>';">Belediye</td>
                                        <td data-th="Tarih" onclick="location.href='<?php the_permalink(); ?>';"><?php echo get_the_date("d.m.Y"); ?></td>
                                        <td data-th="Başlık" onclick="location.href='<?php the_permalink(); ?>';"><?php the_title(); ?></td>
                                        <td data-th="Açıklama" onclick="location.href='<?php the_permalink(); ?>';"><?php the_field("kisa_aciklama"); ?></td>
                                        <!-- <td data-th="Durum"><?php //echo (get_field("durum") ? 'Aktif' : 'Pasif'); ?></td> -->
                                        <td data-th="Düzenle"><a href=""><a class="düzenle-button" href="<?php echo $editProductUrl;?>?ID=<?php echo get_the_ID();?>">
												<img src="<?php echo get_theme_file_uri('images/svg/duzenle.svg'); ?>" alt="">Düzenle</a></a></td>
                                        <td data-th="Sil"><a href="">                                                <a class="sil-button postdelete" data-id="<?php echo get_the_ID();?>"> 
													<img src="<?php echo get_theme_file_uri('images/svg/sil.svg'); ?>" alt="">Sil</a> </a></td>
                                    </tr>

                                <?php


                                    endwhile;

                                    ?>

                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <?php wp_pagenavi(); ?>
                            </div>
                        </div>
                    <?php

                    else :

                        echo "Hiç Alım İstek Bulunamadı";

                    endif; ?>
                </section>
            </div>
        </div>
    </div>
</section>


<?php get_footer(); ?>