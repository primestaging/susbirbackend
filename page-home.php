<?php  /* Template Name: Anasayfa */
get_header(); ?>

<section id="homepage-slider">
    <div class="c-full-slider">
        <?php
        wp_reset_postdata();
        wp_reset_query();
        $query = new WP_Query('post_type=slider');
        if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post();  ?>
                <div class="c-full-slider__item" style="background-image: url(<?php the_post_thumbnail_url() ?>),url(<?php the_post_thumbnail_url() ?>)">
                    <div class="c-full-slider__content">
                        <h3 class="c-full-slider__title"><?php the_title(); ?></h3>
                        <p class="c-full-slider__description"><?php the_field('aciklama'); ?></p>
                        <a href="<?php the_field('buton_link'); ?>" class="c-full-slider__button"><?php the_field('buton_yazi'); ?></a>
                    </div>
                </div>
        <?php endwhile;
        endif;
        wp_reset_postdata();
        wp_reset_query(); ?>

    </div>
</section>
<section class="" id="homepage-group">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 fs-0 p-0 text-center">
                <div class="w-20 mb-15 mb-xl-0 h-100 besli-kategori">
                    <div class="group-box shadow-here pr-10">
                        <?php
                        wp_reset_postdata();
                        wp_reset_query();
                        $urunsayisi = wp_count_posts('urun')->publish;
                        $countuye = count_users();
                        $countroller = $countuye['avail_roles'];
                        $susbiruyesayisi = $countroller['susbiruye'];
                        $belediyesayisi =  $countroller['belediye'];
                        $tedarikcisayisi = $countroller['tedarikci'];
                        $kamusayisi = $countroller['ozelfirma']; ?>
                        <div class="icon">
                            <a href="<?php echo site_url(); ?>/urunler"> <img src="<?php echo get_theme_file_uri('images/svg/green-1.svg'); ?>" alt=""> </a>
                        </div>
                        <div class="group-text-left"><a class="first pr-30 none-underline" href="<?php echo site_url(); ?>/urunler"> Ürün Çeşit<br> Sayısı </a></div>
                        <!-- <div class="group-text">
                            <a class="second none-underline" href="<?php echo site_url(); ?>/urunler"> <?php echo $urunsayisi  ?> </a>
                        </div> -->
                    </div>
                </div>
                <div class="w-20 mb-15 mb-xl-0 h-100 besli-kategori">
                    <div class="group-box shadow-here pr-10">
                        <div class="icon">
                            <a href="<?php echo site_url(); ?>/susbir-uye-firmalar"><img src="<?php echo get_theme_file_uri('images/svg/green-2.svg'); ?>" alt=""></a>
                        </div>
                        <div class="group-text-left"> <a class="first pr-30 none-underline problem-padding" href="<?php echo site_url(); ?>/susbir-uye-firmalar">SÜSBİR Portal<br>Üye Firmalar </a> </div>
                        <!-- <div class="group-text">
                            <a class="second none-underline" href="<?php echo site_url(); ?>/susbir-uye-firmalar"> <?php echo $susbiruyesayisi ?> </a>
                        </div> -->
                    </div>
                </div>
                <div class="w-20 mb-15 mb-xl-0 h-100 besli-kategori">
                    <div class="group-box shadow-here pr-10">
                        <div class="icon">
                            <a href="<?php echo site_url(); ?>/belediyeler"><img src="<?php echo get_theme_file_uri('images/svg/green-3.svg'); ?>" alt=""></a>
                        </div>
                        <div class="group-text-left"> <a class="first pr-30 none-underline" href="<?php echo site_url(); ?>/belediyeler"> Üye <br>Belediyeler </a> </div>
                        <!-- <div class="group-text">
                            <a class="second none-underline" href="<?php echo site_url(); ?>/belediyeler"> <?php echo $belediyesayisi ?> </a>
                        </div> -->
                    </div>
                </div>
                <div class="w-20 mb-15 mb-xl-0 h-100 besli-kategori">
                    <div class="group-box shadow-here pr-10">
                        <div class="icon">
                            <a href="<?php echo site_url(); ?>/tedarikciler"><img src="<?php echo get_theme_file_uri('images/svg/green-4.svg'); ?>" alt=""></a>
                        </div>
                        <div class="group-text-left"><a class="first pr-30 none-underline fs-12" href="<?php echo site_url(); ?>/tedarikciler"> Üye Tedarikçi<br> Firmalar </a></div>
                        <!-- <div class="group-text">
                            <a class="second none-underline" href="<?php echo site_url(); ?>/tedarikciler"> <?php echo $tedarikcisayisi ?></a>
                        </div> -->
                    </div>
                </div>
                <div class="w-20 mb-15 mb-xl-0 h-100 besli-kategori">
                    <div class="group-box shadow-here pr-10">
                        <div class="icon">
                            <a class="cursor-none"><img src="<?php echo get_theme_file_uri('images/svg/green-5.svg'); ?>" alt=""></a>
                        </div>
                        <div class="group-text-left"> <a class="first pr-30 cursor-none none-underline">Üye Kamu ve <br> Özel Firmalar </a> </div>
                        <!-- <div class="group-text">
                            <a class="second none-underline"> <?php echo $kamusayisi ?></a>
                        </div> -->

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="vizyon">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="vizyon-left-box pt-15">
                    <h3 class="mb-12">SÜSBİR Portal'ın Amacı Nedir?</h3>
                    <p class="fs-15">SÜSBİR Portal, SÜSBİR üyesi firmaların ticaretini geliştirmek <br> için
                        kurulmuş bir ürün anons ve satış portalıdır.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row align-items-stretch border-media-style">
                    <div class="col-4 after-circle">
                        <div class="vizyon-icon-box h-100 text-center">
                            <div class="img-box">
                                <img src="<?php echo get_theme_file_uri('images/svg/portal-1.svg'); ?>" alt="">
                            </div>
                            <div class="text pt-15 fs-15 relative">
                                Üye Olun
                            </div>
                        </div>
                    </div>
                    <div class="col-4 after-circle">
                        <div class="vizyon-icon-box h-100 text-center relative">
                            <div class="img-box">
                                <img src="<?php echo get_theme_file_uri('images/svg/portal-2.svg'); ?>" alt="">
                            </div>
                            <div class="text pt-15 fs-15 relative">
                                Potansiyel Müşteri<br> Bulun
                            </div>
                        </div>
                        <div class="for-border-dashed"></div>
                    </div>
                    <div class="col-4 after-circle">
                        <div class="vizyon-icon-box h-100 text-center">
                            <div class="img-box">
                                <img src="<?php echo get_theme_file_uri('images/svg/portal-3.svg'); ?>" alt="">
                            </div>
                            <div class="text pt-15 fs-15 relative">
                                Ticaretiniz Artsın
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="lacivert-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title">
                    <h3 class="pembe">Ürünler</h3>
                </div>
                <div class="search-input-wrapper text-center">
                    <form method="get" action="urunler/">
                        <input class="ürün-input relative border-none" autocomplete="off" name="q" type="text" value="<?php echo $search_query; ?>" placeholder="Ürünlerde Arayın...">
                        <div class="for-search"> <button type="submit" class="search-submit-button">Ara</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row mt-40 homepage-product-wrapper">
            <?php
            wp_reset_postdata();
            wp_reset_query();
            $onecikanlar = get_field('one_cikan_urunler');

            foreach ($onecikanlar as $onecikan) :
                $postid = $onecikan->ID;
                $category_detay = get_the_category($postid);
                $soncat = array_reverse($category_detay); ?>
                <div class="col-xl-3 col-lg-6 col-md-6 homepage-product-item">
                    <div class="white-box pointer" <?php if (get_field('latince_isim', $onecikan->ID)) : ?> onclick="location.href=('<?php echo home_url(); ?>/urunler?q=<?php the_field('latince_isim', $onecikan->ID); ?>')" <?php else : ?> onclick="location.href=('<?php echo get_category_link($soncat[0]->cat_ID); ?>')" <?php endif; ?>>
                        <div class="left-text">
                            <p class="first"> <?php the_field('latince_isim', $onecikan->ID) ?></p>
                            <p class="second"><?php the_field('turkce_isim', $onecikan->ID); ?></p>
                        </div>
                        <div class="icon-right">
                            <img src="<?php echo get_theme_file_uri('images/svg/right.svg'); ?>" alt="">
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            <?php endforeach;
            wp_reset_postdata();
            wp_reset_query(); ?>
        </div>
        <div class="row">
            <div class="col-md-12 text-center pt-50 pb-50">
                <a class="button none-underline" href="<?php echo site_url(); ?>/urunler">Tüm Ürünler</a>
            </div>
        </div>
    </div>
</section>

<section id="referanslar">
    <div class="container">
        <div class="row pt-70">
            <div class="col-md-12 relative">
                <div class="slick-title inline-block">
                    <h3 class="fs-20 pl-12">En Aktif SÜSBİR Portal Üye Firmaları</h3>
                </div>
                <div class="right-and-left pr-12 inline-block float-right">
                    <div class="slick-left"> <img src="<?php echo get_theme_file_uri('images/svg/left-icon.svg'); ?>" alt=""> </div>
                    <div class="slick-right"> <img src="<?php echo get_theme_file_uri('images/svg/right-icon.svg'); ?>" alt=""> </div>
                </div>

                <div class="clearfix"></div>
                <div class="latest-members-slider slick-move-1 pt-20 align-items-stretch">

                    <?php

                    $user_lists = getUsersByProductsCount();
                    $i = 0;
                    foreach ($user_lists as $user_id => $post_count) :


                        $author_id =  $user_id;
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
                    <?php $i++;
                        if ($i == 5) break;
                    endforeach;
                    wp_reset_postdata();
                    wp_reset_query();
                    ?>

                </div>
                <div class="text-center pt-51"><a class="none-underline tum-ozel-uyeler" href="<?php echo site_url(); ?>/susbir-uye-firmalar">Tüm Üyeler</a></div>
            </div>
        </div>
    </div>
</section>

<section class="mt-85" id="portal">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 p-0">
                <div class="cicek-box">
                    <img src="<?php echo get_theme_file_uri('images/app-images.png'); ?>" alt="" style=" width:100%;">
                </div>
            </div>
            <div class="col-lg-6 p-0">
                <!-- <a data-fancybox id="hidden_link" href="https://www.youtube.com/watch?v=blMvyb4ruBk" frameborder="0" title=""> </a>-->

                <div class="col-md-12 portal-content text-center">
                    <h3 class="fs-25 mb-12">Süsbir Portal Mobil Uygulamaları Yayında!</h3>
                    <p class="fs-14">iPhone veya Android cihazına hemen indir, bu deneyimi sende yaşa. <br /> SÜSBİR Portal tek tık uzağında</p>
                    <div class="application-buttons-wrapper">
                        <a class="col-md-6" href="https://apps.apple.com/us/app/s%C3%BCsbi-r-portal/id1508624653?l=tr&ls=1" target="_blank">
                            <img src="<?php echo get_theme_file_uri('images/svg/app-store.svg'); ?>" alt="">
                        </a>
                        <a class="col-md-6" href="https://play.google.com/store/apps/details?id=com.susbir.neo" target="_blank">
                            <img src="<?php echo get_theme_file_uri('images/svg/google-play.svg'); ?>" alt="">
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="ayın-enleri">
    <div class="container">
        <div class="row pt-70 align-items-stretch">
            <div class="col-md-12 relative">
                <div class="slick-title inline-block">
                    <h3 class="fs-20 pl-12 semibold">SÜSBİR Portal Ayın Enleri</h3>
                </div>
                <div class="right-and-left pr-12 inline-block float-right">
                    <div class="slick-left-2"> <img src="<?php echo get_theme_file_uri('images/svg/left-icon.svg'); ?>" alt=""> </div>
                    <div class="slick-right-2"> <img src="<?php echo get_theme_file_uri('images/svg/right-icon.svg'); ?>" alt=""> </div>
                </div>
                <div class="clearfix"></div>

                <?php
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
                ?>
<div style="display:none" class=""checket><?php print_r($enpopulerurun); ?></div>

                <div class="slick-move-2 pt-20 homepage-company-list">

                    <div class="img h-100 fs-0 homepage-company-item">
                        <div class="hizala-yükseklik">
                            <a href="<?php the_permalink($enpopulerurun[0]->id) ?>"><img class="inline-block pr-07 ayin-enleri-img" src="<?php echo get_the_post_thumbnail_url($enpopulerurun[0]->id) ?>" alt=""></a>
                            <div class="enler-text inline-block relative">
                                <p class="birinci fs-20 pb-07 title"><a class="custom-color" href="<?php the_permalink($enpopulerurun[0]->id) ?>">En Çok Görüntülenen Ürün</a></p>
                                <p class="ikinci fs-18 gri"><a class="custom-color" href="<?php the_permalink($enpopulerurun[0]->id) ?>"><?php echo get_the_title($enpopulerurun[0]->id); ?></a></p>
                                <!-- <p class="üçüncü fs-15 pt-06 gri mb-0"><a class="custom-color" href="<?php //the_permalink() 
                                                                                                            ?>"><?php //the_field('kisa_aciklama') 
                                                                                                                                ?></a> -->
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="img h-100 fs-0 homepage-company-item">
                        <div class="hizala-yükseklik">
                            <a href="<?php echo get_author_posts_url($author_id); ?>"><img class="inline-block pr-07 ayin-enleri-img" src="<?php echo $user_logo_image; ?>" alt=""></a>
                            <div class="enler-text inline-block relative">
                                <p class="birinci fs-20 pb-07 title"><a class="custom-color" href="<?php echo get_author_posts_url($author_id); ?>">En Aktif Üye</a></p>
                                <p class="ikinci fs-18 gri"><a class="custom-color" href="<?php echo get_author_posts_url($author_id); ?>"> <?php echo get_field('user_title',   $user_id) ?></a></p>
                                <!-- <p class="üçüncü fs-15 pt-06 gri mb-0"><a class="custom-color" href="<?php //the_permalink() 
                                                                                                            ?>"><?php //the_field('kisa_aciklama') 
                                                                                                                                ?></a> -->
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- <div class="text-center pt-55"><a class="button" href="#">Tüm Özel Üyeler</a></div> -->
            </div>
        </div>
    </div>
</section>


<section id="basari">
    <div class="container">
        <div class="row pt-70">
            <div class="col-md-12 relative">
                <div class="slick-title inline-block">
                    <h3 class="fs-20 mb-20 pl-12 semibold">Başarı Hikayeleri</h3>
                </div>
                <div class="right-and-left pr-12 inline-block float-right">
                    <div class="slick-left-3"> <img src="<?php echo get_theme_file_uri('images/svg/left-icon.svg'); ?>" alt=""> </div>
                    <div class="slick-right-3"> <img src="<?php echo get_theme_file_uri('images/svg/right-icon.svg'); ?>" alt=""> </div>
                </div>
                <div class="clearfix"></div>
                <div class="slick-move-3 success-stories-wrapper">
                    <?php
                    wp_reset_postdata();
                    wp_reset_query();
                    $onecikanlar = get_field('one_cikan_hikayeler');
                    foreach ($onecikanlar as $onecikan) : ?>
                        <div class="img success-stories-item">
                            <ul>
                                <li>
                                    <div class="photo-here">
                                        <a class="custom-color" href="<?php the_permalink($onecikan->ID); ?>"><img src="<?php the_field('anasayfa_gorsel', $onecikan->ID) ?>" alt=""></a>
                                    </div>
                                </li>
                                <li>
                                    <div class="photo-text-here">
                                        <a class="custom-color" href="<?php the_permalink($onecikan->ID); ?>">
                                            <p class="success-stories-title mb-10"> <?php echo get_the_title($onecikan->ID) ?></p>
                                        </a>
                                        <a class="custom-color" href="<?php the_permalink($onecikan->ID); ?>">
                                            <p class="success-stories-subtitle fs-18 gri "><?php the_field('unvan', $onecikan->ID) ?></p>
                                        </a>
                                        <p class="success-stories-desc fs-15 pt-19 gri mb-0 "><a class="custom-color" href="<?php the_permalink($onecikan->ID); ?>"><?php echo get_the_excerpt($onecikan->ID) ?></a>
                                        </p>
                                    </div>
                                </li>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center home-page pt-40"><a class="button border-none none-underline" href="<?php echo home_url(); ?>/yazilar">
                        Tüm Başarı Hikayeleri</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- <div class="popupapp" id="hidden_link">
    <a href="http://susbir.app.link/5tJnzkPNI6"><img style="width:100%;" src="http://susbirportal.com/pop_up.jpg" onclick="window.open('http://susbir.app.link/5tJnzkPNI6')" alt=""></a>
</div> -->
<?php get_footer(); ?>