<?php  /* Template Name: Yazılar Sayfası */
get_header(); ?>


<section>
    <div class="container">
        <div class="row for-header-push">
            <div class="col-md-6">
                <div class="account-title-all pt-26">
                    <ul>
                        <li class="list-responsive"> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li class="list-responsive"> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li class="list-responsive"> <a class="active" href="#"> Başarı Hikayeleri</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>

<section id="all-urunler" class="">
    <div class="container content">
        <div class="row">
            <div class="col-md-6 text-left">
                <h3 class="all-h3 md-center mb-40"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Başarı Hikayeleri</h3>
            </div>
            <div class="col-md-6 text-right"> </div>
        </div>

        <div class="pagi">
            <div class="row">
                <?php
                $query = new WP_Query(array(
                    'post_type' => 'post',
                    'posts_per_page' => -1,
                ));
                if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post();  ?>
                        <div class="col-lg-4 col-md-6 col-12 detail-item-list">
                            <div class="detay-box-all">
                                <div class="img">
                                    <a href="<?php the_permalink() ?>"> <img src="<?php the_post_thumbnail_url(); ?>" alt=""> </a>
                                </div>
                                <div class="text">
                                <a href="<?php the_permalink() ?>"> <p class="birinci"><?php the_title(); ?></p></a>
                                    <p class="ikinci"><?php the_date(); ?></p>
                                    <a href="<?php the_permalink() ?>"> <p class="üçüncü"><?php the_excerpt(); ?></p></a>
                                </div>
                            </div>
                        </div>
                <?php endwhile;
                endif;
                wp_reset_query(); ?>
                <div class="col-md-12 text-center">

            <?php wp_pagenavi(); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>






<?php get_footer(); ?>