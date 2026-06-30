<?php get_header(); 

 while ( have_posts() ) : the_post(); ?>
<section>
    <div class="container">
        <div class="row for-header-push">
            <div class="col-md-6">
                <div class="account-title-all pt-26">
                    <ul>
                        <li class="list-responsive"> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li class="list-responsive"> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li class="list-responsive"> <a class="active" href="#"> <?php the_title(); ?></a></li>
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
                <h3 class="all-h3 md-center mb-50"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> <?php the_title(); ?></h3>
            </div>
            <div class="col-md-6 text-right"> </div>
        </div>
    </div>
</section>
<section>
    <div class="container detay-baslik-parent">
        <div class="row">
            <div class="col-md-12">
                <div class="detay-baslik-content">
                    <div class="big-img detail-image">
                    </div>
                    <div class="text-content w-100 mt-10">
                        <ul>
                            <li class="text-left semibold detail-date" style="float:left">
                                <?php the_date(); ?>
                            </li>
                        </ul>
                    </div>
                    <div class="clearfix"></div>
                    <p><?php the_content(); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
endwhile;
get_footer();
?>
