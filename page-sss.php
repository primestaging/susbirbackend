<?php  /* Template Name: SSS */
get_header(); ?>


<section>
    <div class="container">
        <div class="row for-header-push">
            <div class="col-md-6">
                <div class="account-title-all pt-26">
                    <ul>
                        <li class="list-responsive"> <a href="<?php echo home_url(); ?>">Anasayfa</a></li>
                        <li class="list-responsive"> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li class="list-responsive"> <a class="active" href="#"> Sıkça Sorulan Sorular</a></li>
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
                <h3 class="all-h3 md-center"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Sıkça Sorulan Sorular
                </h3>
            </div>
            <div class="col-md-6 text-right"> </div>

        </div>

        <section>
            <div class="row pt-30">
                <div class="col-md-12">
                    <div class="c-accordion-list">
                        <div class="c-accordion">
                            <?php
                            $query = new WP_Query('post_type=sss');
                            if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post();  ?>
                                    <div class="c-accordion__item">
                                        <div class="c-accordion__title-wrapper js-trigger-accordion">
                                            <div class="c-accordion__title"><?php the_title(); ?></div>
                                        </div>
                                        <div class="c-accordion__content">
                                            <p><?php the_field('aciklama') ?></p>
                                        </div>
                                    </div>
                            <?php endwhile;
                            endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>





<?php get_footer(); ?>