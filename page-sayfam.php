<?php  /* Template Name: Sayfam*/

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

$user_logo = get_field('user_logo', "user_" . $author_id);
if (is_array($user_logo) and isset($user_logo["url"])) {
    $user_logo_image = $user_logo["url"];
}
$user_cover = get_field('user_cover_image', "user_" . $author_id);
if (is_array($user_cover) and isset($user_cover["url"])) {
    $user_cover_image = $user_cover["url"];
}



?>



<section>
    <div class="container for-header-push">
        <div class="row">
            <div class="col-md-3">
                <div class="account-title-all pb-10">
                    <ul>
                        <li> <a href="<?php echo home_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#"> Sayfam</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-9"></div>
        </div>
    </div>
</section>

<section id="sayfam">
    <div class="container pt-20">
        <div class="row ">
            <div class="col-md-12">
                <div class="uyari-bildiri mb-36 mt-05 relative">
                Diğer üyeler sizin Profil Özet sayfanızı bu şekilde görüyor. 
                Genel düzenlemelerinizi <a class="custom-color" href="<?php echo site_url(); ?>/genel-bilgiler"><strong>Hesabım</strong></a> bölümünden yapabilirsiniz.
                Logo & Kapak Görselini yine <a class="custom-color" href="<?php echo site_url(); ?>/logo-kapak-gorselim"><b>Hesabım>Logo & Kapak Görselim</b></a> bölümünden değiştirebilirsiniz.
                 Firma bilgilerinizde değişiklik yapmak için SÜSBİR ile iletişime geçiniz.
                </div>
                <div class="sayfam-bg-here" style="background: url(<?php echo ($user_cover_image ? $user_cover_image : home_url() . '/default-cover.jpg'); ?>) no-repeat center center;  ">
                    <div class="clearfix"></div>
                </div>
                <div class="bg-sub-title shadow-here my-page-content">
                    <div class="logo-img shadow-here">
                        <img src="<?php echo ($user_logo_image ? $user_logo_image : home_url() . '/default.jpg'); ?>" alt="" style="width:138px; height;138px">
                    </div>
                    <div class="detail">
                        <h3><?php the_field('user_full_name', "user_" . $author_id); ?></h3>
                        <p> <img src="<?php echo get_theme_file_uri('images/svg/crown.svg'); ?>" alt=""> SÜSBİR Üyesi Firma</p>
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

<section id="acco" class="pt-15">
    <div class="container sayfam-genel-bilgiler">
        <div class="row">
            <div class="col-12 for-line">
                <div class="list-group up inline-block sayfam-after-efect" id="list-tab" role="tablist">
                    <a class="chance-menu pointer-2 ToogleGreen-sayfam" id="toggleText-1" data-toggle="list" href="#list-home" role="tab" aria-controls="home"> Genel Bilgiler</a>
                    <?php 
					
					
					
					$args = array(
                'post_type'        => 'urun',
                'author'        => $author_id,
				'paged' =>  get_query_var( 'paged' )
            );
            global $wp_query;
            query_posts($args);
            if (have_posts()) : ?>
                    <a class="chance-menu pointer-2" id="toggleText-2" href="#urunler"> Ürünler </a>
            <?php endif; ?>
                    <a class="chance-menu pointer-2" id="toggleText-3" href="#iletisim">İletişim Bilgileri</a>
                </div>
            </div>
        </div>


        <div class="down tab-pane fade show active" id="list-home" role="tabpanel" aria-labelledby="list-home-list">
            <h3> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Genel Bilgiler</h3>
            <div class="pl-25">
                <p class="sayfam-paragraf"><?php the_field('user_information', "user_" . $author_id); ?>
                </p>
            </div>
        </div>

       

    </div>
    <div class="container urunlerliste" >
    <?php
			
            $args = array(
                
                'post_type'        => 'urun',
                'author'        => $author_id,
				'paged' =>  get_query_var( 'paged' )
            );
            global $wp_query;

            query_posts($args);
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
                    ?>
                    <div class="col-md-3 col-6 text-center product-list">
                        <div class="urun-box-all">
                            <div class="img">
                                <a href="<?php the_permalink() ?>"> 
									<?php 
										if(has_post_thumbnail()): the_post_thumbnail("thumbnail"); 
											else:  
										?>
									<img class="bg-white" src="defaultimage.jpg" alt="">
										<?php
									endif;?>
								</a>
                            </div>
                            <div class="text fs-15">
                                <p class="first"><?php the_field('latince_isim') ?></p>
                                <p class="second"><?php the_field('turkce_isim') ?></p>
                            </div>
                        </div>
                    </div>
            <?php endwhile; ?>
        </div>
        <div class="col-md-12 text-center " style="margin-bottom:50px;">
                <?php wp_pagenavi(); ?>
					</div>
        <?php 
            endif;
     ?>
        <div class="row pb-40">
            <div class="col-md-12">
                <div id="iletisim"> </div>
                <h3 class="border-sayfam-here pt-77 pb-10"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> İletişim Bilgileri
                </h3>
            </div>
        </div>
        <div class="row sayfam-page">
            <div class="col-md-7">
            
                    <div class="contact-sayfam">
                        <h3 class="kucuk-pembe-yazi">Yetkili</h3>
                        <p class="title-down">Ad Soyad: <?php the_field('authorized_officer', "user_" . $author_id); ?></p>
                        <?php if( get_field("authorized_officer_phone_s", "user_" . $author_id)): ?>
                        <p class="title-down">Telefon: <?php the_field('authorized_officer_phone_s', "user_" . $author_id); ?></p>
                        <?php endif; ?>
                        <?php if( get_field("authorized_officer_fax", "user_" . $author_id)): ?>
                        <p class="title-down">Fax: <?php the_field('authorized_officer_fax', "user_" . $author_id); ?></p>
                        <?php endif; ?>
                        <p class="title-down">E-Posta Adresi: <?php the_field('authorized_officer_email', "user_" . $author_id); ?></p>
                        <?php if( get_field("user_website", "user_" . $author_id)): ?>
                        <?php 
                        $site = get_field('user_website',"user_" . $author_id);
                        $site = str_replace(array('http://', 'https://'), '', $site);
                        $site = rtrim($site, '/');
                        ?>
                        <p class="title-down">Web Sitesi: <a class="adresim" href="http://<?php echo $site ?>" target="_blank">
                        <?php endif; ?>
                        <?php echo $site ?></a></p>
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
                                <a href="#" class="inline-block sozlesme-metni ml-0"> </a><a class="sozlesme-metni-2 pl-0" target="_blank" href="https://susbirportal.com/kisisel-veri-acik-riza-metni">Kişisel Veri Açık Rıza Metni</a>'ni okudum ve onaylıyorum.
                                <div class="clearfix"></div>
                                <button class="mesaj-gonder button button1 mt-15 pointer relative">Mesaj Gönder</button>
                                <div id="paragraph">
                                    <div class="thanks-text pt-25">Teşekkürler mesajınız tarafımıza gönderildi. En kısa sürede dönüş sağlanacaktır. </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="col-md-5 adresim">
                <h3 class="kucuk-pembe-yazi">Adres</h3>
                <p class="title-down"><?php the_field('user_address', "user_" . $author_id); ?></p>
                <div class="map pt-13">
                    <?php $map = get_field('user_address_map', "user_" . $author_id);
                        $map = preg_replace(array('/width="\d+"/i', '/height="\d+"/i'), array('width="100%"', 'height="450"'), $map);

                        echo $map; ?>

                </div>
            </div>
        </div>
</section>




<?php get_footer(); ?>