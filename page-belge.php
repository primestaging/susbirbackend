<?php
 /* Template Name: Belge*/

get_header(); 

 while ( have_posts() ) : the_post(); ?>
<section>
    <div class="container">
        <div class="row for-header-push">
            <div class="col-md-6">
                <div class="account-title-all pt-26">

                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>


<section>
    <div class="container detay-baslik-parent">
        <div class="row">
            <div class="col-md-12">

                        <h1 style="color: #F4346D;"><?php the_title(); ?></h1>

                    <p><?php the_content(); ?></p>

            </div>
        </div>
    </div>
</section>

<?php
endwhile;
get_footer();
?>
