<?php get_header();

while (have_posts()) : the_post(); ?>
    ?>


    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-3 for-header-push">
                    <div class="account-title-all">
                        <ul>
                            <li> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                            <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                            <li> <a class="active" href="#">Ürün Bilgileri </a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-9"></div>
            </div>
        </div>
    </section>

    <section id="all-urunler">
        <div class="container">
            <div class="row pb-50">
                <div class="col-5 text-left">
                    <h3 class="all-h3"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Ürün Bilgileri</h3>
                </div>
                <div class="col-7 text-right">
                    <div class="right-all-button-urun-bilgilerim">
                        <a href="<?php echo get_author_posts_url($post->post_author); ?>">Mesaj Gönder</a>
                    </div>
                </div>

            </div>
    </section>

    <section id="gallery">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="up-img detail-image-popup-gallery">
                        <?php if ($attachments = get_children(array(
                                'post_type' => 'attachment',
                                'numberposts' => 15,
                                'post_mime_type' => 'image',
                                'post_status' => 'inherit',
                                'post_parent' => $id

                            )));
                            foreach ($attachments as $attachment) : ?>
                            <a href="<?php echo wp_get_attachment_url($attachment->ID) ?>" class="detail-image-popup-gallery__item">
                                <img src="<?php echo wp_get_attachment_url($attachment->ID) ?>" style="width: 100%;  ">
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <div class="row">
                        <div class="col-9">
                            <div class="right-and-left-4 relative">
                                <div class="slick-left-4 inline-block"> <img src="<?php echo get_theme_file_uri('images/svg/left-pink.svg'); ?>" alt="">
                                </div>
                                <div class="slick-right-4 inline-block"> <img src="<?php echo get_theme_file_uri('images/svg/right-pink.svg'); ?>" alt="">
                                </div>
                            </div>
                            <div class="down-img text-center">
                                <ul class="pt-20">
                                    <div class="slick-move-4 detail-image-thumb-gallery">
                                        <!--  Kucuk resımler burda -->
                                        <?php if ($attachments = get_children(array(
                                                'post_type' => 'attachment',
                                                'numberposts' => 15,
                                                'post_mime_type' => 'image',
                                                'post_status' => 'inherit',
                                                'post_parent' => $id

                                            )));
                                            $sira = 0;
                                            foreach ($attachments as $attachment) : ?>
                                            <li><a data-index="<?php echo $sira; ?>"><img src="<?php echo wp_get_attachment_image_src($attachment->ID)[0] ?>" style="width: 100%;"></a>
                                            </li>
                                        <?php $sira++;
                                            endforeach; ?>
                                    </div>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="flover-information">
                        <div class="title">
                            <?php if (get_field('latince_isim')) : ?>
                                <h3><?php the_field('latince_isim') ?></h3>
                                <p><?php the_field('turkce_isim') ?></p>
                            <?php else : ?>
                                <h3><?php the_field('turkce_isim') ?></h3>
                            <?php endif; ?>
                        </div>
                        <ul>
                            <li>
                                <p class="left-item"> Eklenme Tarihi:</p>
                                <p class="right-item"><?php the_date() ?></p>
                            </li>
                            <li>
                                <p class="left-item"> Son Güncellenme Tarihi:</p>
                                <p class="right-item"><?php the_modified_date() ?></p>
                            </li>
                            <?php if (get_field('saksi_durumu')) : ?>
                                <li>
                                    <p class="left-item"> Ürün Durumu:</p>
                                    <p class="right-item"><?php the_field('saksi_durumu') ?></p>
                                </li>
                            <?php endif; ?>
                            <?php if (get_field('saksi_capi_cm')) : ?>
                                <li>
                                    <p class="left-item"> Saksı Çapı:</p>
                                    <p class="right-item"><?php the_field('saksi_capi_cm') ?> </p>
                                </li>
                            <?php endif; ?>
                            <?php if (get_field('saksi_hacmi')) : ?>
                                <li>
                                    <p class="left-item"> Saksı Hacmi:</p>
                                    <p class="right-item"><?php the_field('saksi_hacmi') ?></p>
                                </li>
                            <?php endif; ?>
                            <?php if (get_field('sepet_hacmi_litre')) : ?>
                                <li>
                                    <p class="left-item"> Sepet Hacmi:</p>
                                    <p class="right-item"><?php the_field('sepet_hacmi_litre') ?></p>
                                </li>
                            <?php endif; ?>
                            <?php if (get_field('ebat_cm')) : ?>
                                <li>
                                    <p class="left-item"> Poşet Ebatı:</p>
                                    <p class="right-item"><?php the_field('ebat_cm') ?></p>
                                </li>
                            <?php endif; ?>
                            <?php if (get_field('govde_cevresi')) : ?>
                                <li>
                                    <p class="left-item"> Gövde Çevresi:</p>
                                    <p class="right-item"><?php the_field('govde_cevresi') ?></p>
                                </li>
                            <?php endif; ?>
                            <?php if (get_field('bitki_boyutu')) : ?>
                                <li>
                                    <p class="left-item"> Bitki Boyu:</p>
                                    <p class="right-item"><?php the_field('bitki_boyutu') ?></p>
                                </li>
                            <?php endif; ?>
							<?php if (get_field('tac_yuksekligi')) : ?>
                                <li>
                                    <p class="left-item"> Taç Yüksekliği(Saksı Hariç):</p>
                                    <p class="right-item"><?php the_field('tac_yuksekligi') ?></p>
                                </li>
                            <?php endif; ?>
                            <?php if (get_field('bitki_capi')) : ?>
                                <li>
                                    <p class="left-item"> Bitki Çapı:</p>
                                    <p class="right-item"><?php the_field('bitki_capi') ?></p>
                                </li>
                            <?php endif; ?>
                            <?php

                                $user = wp_get_current_user();
                                $roles = (array) $user->roles;
                                if (is_user_logged_in() && (in_array("susbiruye", $roles) || in_array("administrator", $roles))) :

                                    ?>
                                <?php if (get_field('urun_fiyat')) : ?>
                                    <li>
                                        <p class="left-item"> Ürün Fiyatı:</p>
                                        <p class="right-item"><?php the_field('urun_fiyat') ?> <?php the_field('fiyat_birim') ?></p>
                                    </li>
                            <?php
                                    endif;
                                endif;  ?>
                            <?php if (get_field('stok')) : ?>
                                <li>
                                    <p class="left-item"> Stok:</p>
                                    <p class="right-item"><?php the_field('stok') ?> <?php the_field('stok_birim') ?></p>
                                </li>
                            <?php endif; ?>
                            <li class="border-none">
                                <p class="text-left"> Açıklama:</p><br>
                                <p class="sag-yukarı text-left"><?php $aciklama =  nl2br(get_field('aciklama'));
                                                                    echo $aciklama =  strip_tags($aciklama, '<br><p>'); ?></p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="for-line pt-40 mb-15"></div>
        </div>
    </section>
    <!-- gostereyım ınclude ozellgıı kullnadım o yuzden funcbox burda  -->
    <section id="all-urunler">
        <div class="container">
            <div class="row pb-50">
                <div class="col-5">
                    <h3 class="md-center all-h3"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Firma Bilgileri</h3>
                </div>
                <div class="col-7">
                    <div class="firma-profiline-git-box">
                        <a class="md-center firma-profiline-git" href="<?php echo get_author_posts_url($post->post_author); ?>">Firma Profiline Git</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-2 text-center urun-bilgileri-img">
                    <a href="<?php echo get_author_posts_url($post->post_author); ?>"> <img style="width:138px;height: 138px;" src="<?php $user_imagedata = get_field("user_logo", "user_" . $post->post_author);
                                                                                                        echo (isset($user_imagedata["url"]) ? $user_imagedata["url"] : '/default.jpg') ?>" class="urun-bilgileri-main-image" alt=""> </a>
                </div>
                <div class="col-lg-10 col-md-12">
                    <div class="sanver-info sanver-info-2 pl-10">
                        <h3> <a class="siyah" href="<?php echo get_author_posts_url($post->post_author); ?>"><?php the_field('user_full_name', "user_" . $post->post_author); ?></a> </h3>
                        <p class="pb-10"> <a href="<?php echo get_author_posts_url($post->post_author); ?>"> <?php the_field('authorized_officer', "user_" . $post->post_author); ?> </a></p>
                        <div class="for-line"></div>
                        <ul class="pt-10">
                            <li> <a class="disabled" href="<?php echo get_author_posts_url($post->post_author); ?>"> <img src="<?php echo get_theme_file_uri('images/svg/green-location.svg'); ?>" alt=""> <?php $sehir = get_field('user_city', "user_" . $post->post_author);
                                                                                                                                                                                                                echo $sehir->name; ?> <?php //the_field('user_district',"user_".$post->post_author);
                                                                                                                                                                                                                                            ?> </a> </li>
                            <li> <a class="disabled" href="<?php echo get_author_posts_url($post->post_author); ?>"> <img src="<?php echo get_theme_file_uri('images/svg/green-message.svg'); ?>" alt="">
                                    <?php the_field('authorized_officer_email', "user_" . $post->post_author); ?> </a> </li>
                            <li> <a class="disabled" href="<?php echo get_author_posts_url($post->post_author); ?>"> <img src="<?php echo get_theme_file_uri('images/svg/green-phone.svg'); ?>" alt=""><?php $authorized_officer_phone2 = get_field('authorized_officer_phone_s', "user_" . $post->post_author); echo  NumarayiFormatla($authorized_officer_phone2);?>
                                </a> </li>
                            
                            <?php if (get_field('user_website', "user_" . $post->post_author)) :
                                    $site = get_field('user_website', "user_" . $post->post_author);
                                    $site = str_replace(array('http://', 'https://'), '', $site);
                                    $site = rtrim($site, '/'); ?>
                                <li> <a href="http://<?php echo $site; ?>" target="_blank"> <img src="<?php echo get_theme_file_uri('images/svg/green-world.svg'); ?>" alt=""> <?php echo $site; ?> </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php
endwhile;
get_footer();
?>