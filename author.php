<?php

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!is_user_logged_in()) {
    if (get_authorphp_role() == "Belediye" or get_authorphp_role() == "Kamu ve Özel Firmalar") {
        wp_redirect('https://susbirportal.com/uyelere-ozel-sayfa/', 301);
        exit;
    }
} else {

    $user = wp_get_current_user();
    $roles = (array) $user->roles;
    if ((!in_array("susbiruye", $roles) && !in_array("administrator", $roles)) && (get_authorphp_role() == "Belediye" || get_authorphp_role() == "Kamu ve Özel Firmalar")) {
        $yetki = home_url() . "/yetki";
        wp_redirect($yetki, 301);
        exit();
    }
}

if (get_authorphp_role() == 'Pasif') {
    $home = home_url();
    wp_redirect('$home', 301);
    exit;
} 



get_header();

global $wp_query, $query_string;
$author_id = get_query_var( 'author' );
$author_name = get_query_var("author_name");
//echo $author_name;exit;
$author_data = get_user_by('login', $author_name);
$author_data = get_user_by('id', $author_id);
// gelmiyor buraya print_r($author_data);exit;
$author_id = $author_data->data->ID;


$user_logo = get_field('user_logo', "user_" . $author_id);
if (is_array($user_logo) and isset($user_logo["url"])) {
    $user_logo_image = $user_logo["url"];
}
$user_cover = get_field('user_cover_image', "user_" . $author_id);

if (is_array($user_cover) and isset($user_cover["url"])) {
    $user_cover_image = $user_cover["url"];
}

$user_address  = get_field("user_address", "user_" . $author_id);
$user_address_map = get_field("user_address_map", "user_" . $author_id);
$authorized_officer = get_field("authorized_officer", "user_" . $author_id);
$authorized_officer_phone = get_field("authorized_officer_phone_s", "user_" . $author_id);
$authorized_officer_fax = get_field("authorized_officer_fax", "user_" . $author_id);
$site = get_field('user_website',"user_" . $author_id);
$site = str_replace(array('http://', 'https://'), '', $site);
$site = rtrim($site, '/');
$authorized_officer_email = get_field("authorized_officer_email", "user_" . $author_id);

?>



<section>
    <div class="container for-header-push">
        <div class="row">
            <div class="col-md-3">
                <div class="account-title-all pb-10">
                    <ul>
                        <li> <a href="<?php echo home_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#"><?php echo get_authorphp_role(); ?></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-9"></div>
        </div>
    </div>
</section>
<div class="loading style-2" id="loading" style="display:none">
    <div class="loading-wheel"></div>
</div>

<section id="sayfam">
    <div class="container pt-20">
        <div class="row ">
            <div class="col-md-12">
                <div class="sayfam-bg-here" style="background: url(<?php echo ($user_cover_image ? $user_cover_image : home_url() . '/default-cover.jpg'); ?>) no-repeat center center;">
                    <div class="clearfix"></div>
                </div>
                <div class="bg-sub-title shadow-here my-page-content">
                    <div class="logo-img shadow-here">
                        <img src="<?php echo ($user_logo_image ? $user_logo_image : home_url() . '/default.jpg'); ?>" alt="">
                    </div>
                    <div class="detail">
                        <h3><?php echo get_field('user_full_name', "user_" . $author_id); ?></h3>
                        <p> <img src="<?php echo get_theme_file_uri('images/svg/crown.svg'); ?>" alt=""> <?php echo get_authorphp_role(); ?></p>
                        <?php 
                        if(get_field('uye_urun_kategorileri',"user_" . $author_id)): 
                        $category_ids = get_field('uye_urun_kategorileri', "user_" . $author_id);
                        ?>
                        <div style="margin-top: 20px;" class="uye-cat-new">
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
                    </div>
                    <div class="button">
                        <a href="#iletisim">Mesaj Gönder</a>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="loading style-2" id="loading" style="display:none">
	<div class="loading-wheel"></div>
</div>
<section id="acco" class="pt-15">
    <?php if (get_authorphp_role() == 'SÜSBİR Üyesi' || get_authorphp_role() == 'Tedarikçi') : ?>
        <div class="container sayfam-genel-bilgiler">
            <div class="row">
                <div class="col-12 for-line">
                    <div class="list-group up inline-block sayfam-after-efect" id="list-tab" role="tablist">

                        <a class="chance-menu pointer-2 ToogleGreen-sayfam" id="toggleText-1" data-toggle="list" href="#list-home" role="tab" aria-controls="home"> Genel Bilgiler</a>
                        <?php
                            $user_post_count = count_user_posts($author_id, $post_type = 'urun', true);
                            if ($user_post_count > 0) :
                                ?>
                            <a class="chance-menu pointer-2" id="toggleText-2" href="#urunler"> Ürünler </a>
                        <?php
                            endif;
                            ?>

                        <a class="chance-menu pointer-2" id="toggleText-3" href="#iletisim">İletişim Bilgileri</a>
                    <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (get_authorphp_role() == 'SÜSBİR Üyesi' || get_authorphp_role() == 'Tedarikçi') : ?>
                <div class="down tab-pane fade show active" id="list-home" role="tabpanel" aria-labelledby="list-home-list">
                    <h3> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Genel Bilgiler</h3>
                    <div class="pl-25">
                        <p class="sayfam-paragraf"><?php echo get_field('user_information', "user_" . $author_id); ?>
                        </p>
                        <div class="pagi">
            <div class="row">
                        <?php 
                        if(get_field('tr_video', "user_" . $author_id)):
                        ?>
                        <div class="col-lg-4 col-md-6 col-12 detail-item-list">
                            <div class="detay-box-all" style="min-height: 200px;">
                                <div class="img">
                                    <a data-fancybox href="<?php echo get_field('tr_video', "user_".$author_id); ?>"> <img src="<?php echo get_youtube_thumbnail_url(get_field('tr_video', "user_".$author_id)); ?>" alt=""><div class="play-icon2" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                    <i class="fa fa-play-circle" aria-hidden="true" style="font-size: 48px; color: #31CB72; opacity: 1;"></i>
                </div> </a>
                                </div>
                                <div class="text">
                                <a>
                                    <p class="birinci"><?php echo get_field('tr_video-baslik', "user_".$author_id); ?></p>
                                </a>
                            </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php 
                        if(get_field('en_video', "user_" . $author_id)):
                        ?>
                        <div class="col-lg-4 col-md-6 col-12 detail-item-list">
                            <div class="detay-box-all" style="min-height: 200px;">
                                <div class="img">
                                    <a data-fancybox href="<?php echo get_field('en_video', "user_".$author_id); ?>"> <img src="<?php echo get_youtube_thumbnail_url(get_field('en_video', "user_".$author_id)); ?>" alt=""> <div class="play-icon2" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                    <i class="fa fa-play-circle" aria-hidden="true" style="font-size: 48px; color: #31CB72; opacity: 1;"></i>
                </div></a>
                                </div>
                                <div class="text">
                                <a>
                                    <p class="birinci"><?php echo get_field('en_video-baslik', "user_".$author_id); ?></p>
                                </a>
                            </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        </div>
                </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <div class="container urunlerliste" id="urunlerliste">
            <?php
            // $paged = ( get_query_var('paged') ? get_query_var('paged') : 1);
			
            
            if (have_posts()) : ?>
                <div class="row pb-50">
                    <div class="col-md-12">
                        <h3 class="border-sayfam-here"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Ürünler</h3>
                        <div id="urunler"></div>
                    </div>
                </div>
                <div class="row mypage-product-list">
                    <?php
                        while (have_posts()) : the_post();
                            $postID = get_the_ID();

                            ?>
                        <div class="col-md-3 col-6 text-center product-list" >
                            <div class="urun-box-all">
                                <div class="img">
                                    <a href="<?php echo get_permalink($postID); ?>">
                                        <?php
                                                if (has_post_thumbnail($postID)) {
                                                    echo get_the_post_thumbnail($postID, "thumbnail");
                                                }

                                                ?>
                                    </a>
                                </div>
                                <div class="text fs-15">
                                    <p class="first"><?php echo get_field('latince_isim', $postID) ?></p>
                                    <p class="second"><?php echo  get_field('turkce_isim', $postID) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    

                </div>
				<div class="col-md-12 text-center" style="margin-bottom:50px;">

                <?php wp_pagenavi(); ?>
					</div>
            <?php endif; ?>
            
            <div class="row pb-40">
                <div class="col-md-12">
                    <?php if (get_authorphp_role() == 'SÜSBİR Üyesi' || get_authorphp_role() == 'Tedarikçi') : ?>

                        <div id="iletisim"> </div>
                    <?php endif; ?>
                    <h3 class="border-sayfam-here pt-77 pb-10">
                        <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> İletişim Bilgileri
                    </h3>
                </div>
            </div>
            <div class="row sayfam-page">
                <div class="col-md-7">
                    <form id="contact-form" class="sendmessage">
                        <div class="contact-sayfam">
                            <h3 class="kucuk-pembe-yazi">Yetkili</h3>
                            <p class="title-down">Ad Soyad: <?php echo $authorized_officer; ?></p>
                            <?php if( get_field("authorized_officer_phone_s", "user_" . $author_id)): ?>
                            <p class="title-down">Telefon: <?php echo  NumarayiFormatla($authorized_officer_phone); ?></p>
                            <?php endif; ?>
                            <?php if( get_field("authorized_officer_fax", "user_" . $author_id)): ?>
                            <p class="title-down">Fax: <?php echo  NumarayiFormatla($authorized_officer_fax); ?></p>
                            <?php endif; ?>
                            <p class="title-down">E-Posta Adresi: <?php echo $authorized_officer_email; ?></p>
                            <?php if( get_field("user_website", "user_" . $author_id)): ?>
                            <p class="title-down">Web Sitesi: <a class="adresim" href="http://<?php echo $site; ?>" target="_blank">
                            <?php endif; ?>
                                <?php echo $site; ?></a></p>
 

                            <?php if (!is_user_logged_in()) : ?>
                                <input type="hidden" name="sender" value="visitor" />
                                <div class="row pt-35">
                                    <div class="col-md-6">
                                        <ul class="list-sayfam">
                                            <li>
                                                <p class="info">Adınız</p>
                                                <input class="company-input" name="name" id="name" type="text" placeholder="Lütfen Adınızı Yazın" required="required">
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-sayfam">
                                            <li>
                                                <p class="info">Soyadınız</p>
                                                <input class="company-input" type="text" name="surname" id="surname" placeholder="Lütfen Soyadınızı Yazın" required="required">
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row up-20">
                                    <div class="col-md-6">
                                        <ul class="list-sayfam">
                                            <li>
                                                <p class="info">E postanız</p>
                                                <input class="company-input" type="text" name="email" id="email" placeholder="Lütfen E-Postanızı Yazın" required="required">
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-sayfam">
                                            <li>
                                                <p class="info">Telefon</p>
                                                <input class="company-input" type="number" name="tel" id="tel" placeholder="(____) ____ __ __" required="required">
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <input type="hidden" name="receiver_id" value="<?php echo $author_id; ?>" />
                            <input type="hidden" name="action" value="answermessage" />
                            <div class="row up-20">
                                <div class="col-md-12">
                                    <ul class="list-sayfam">
                                        <li>
                                            <p class="info">Konu</p>
                                            <input class="company-input" type="text" name="subject" id="subject" placeholder="Lütfen Konu Yazın" required="required">
                                        </li>
                                        <li>
                                            <textarea class="mt-25" name="message" id="message" rows="7" placeholder="Mesajınızı Yazınız"></textarea>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-12 pt-15">
                                    <div class="squaredThree">
                                        <input type="checkbox" name="optionsRadios" id="checkOther" value="other" checked>
                                        <label for="checkOther"></label>
                                    </div>
                                    <a href="#" class="inline-block sozlesme-metni ml-0"> </a>
                                    <a class="sozlesme-metni-2 pl-0" target="_blank" href="https://susbirportal.com/kisisel-veri-acik-riza-metni">Kişisel Veri Açık Rıza Metni</a>'ni okudum ve onaylıyorum.
                                    <div class="clearfix"></div>
                                    <button class="mesaj-gonder button button1 mt-15 pointer relative" type="submit">Mesaj Gönder</button>
                                    <div id="paragraph">
                                        <div class="thanks-text pt-25">Teşekkürler mesajınız tarafımıza gönderildi. En kısa sürede dönüş sağlanacaktır. </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-5 adresim">
                <h3 class="kucuk-pembe-yazi">Adres</h3>
                    <p class="title-down"><?php echo $user_address; ?></p>
                    <div class="map pt-13">
                        <?php $map = get_field("user_address_map", "user_" . $author_id);
                        $map = preg_replace(array('/width="\d+"/i', '/height="\d+"/i'), array('width="100%"', 'height="450"'), $map);

                        echo $map; ?>
                    </div>
                </div>
            </div>
        </div>
</section>



<?php get_footer(); ?>