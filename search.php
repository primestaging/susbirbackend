<?php  /* Template Name: Search */

get_header();
global $wp_query;
$current_query = $wp_query->query_vars;
$current_query["post_type"] = array("urun","alimistek");
query_posts($current_query);




 ?>

<section>
    <div class="container">
        <div class="row for-header-push">
            <div class="col-md-6">
                <div class="account-title-all pt-26">
                    <ul>
                        <li class="list-responsive"> <a href="<?php echo home_url(); ?>"> Anasayfa</a></li>
                        <li class="list-responsive"> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li class="list-responsive"> <a class="active" href="#"> Arama </a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>

<section id="all-urunler">
    <div class="container content">
        <div class="row pb-50">
            <div class="col-md-4 text-left">
                <h3 class="all-h3 md-center"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Arama Yap</h3>
            </div>

            <div class="col-md-12">
			<?php 
				$total_posts = 0;
			if(have_posts()):
				global $wp_query;
				$total_posts    = $wp_query->found_posts;
			endif;
			?>
                <h4 class="fs-20"> <span class="pembe fs-20 semibold search-text"><?php echo get_query_var('s') ?></span> Araması İçin <?php echo ($total_posts>0 ? ''.$total_posts.' sonuç bulundu':'Hiç Sonuç Bulunamadı') ?></h4>
            </div>

            <div class="col-md-12 text-center pt-30">
                <div class="search-input-wrapper">
				<form method="get" action="<?php echo site_url();?>">
                    <input name="s" class="ürün-input relative fs-15 gri search-input" type="text" placeholder="Arama Yapınız">
					<div class="for-search"> <button type="submit" style="background: transparent;border: 0px;">Ara</button> </div>

					
					</form>
                </div>
            </div>
        </div>

        <section>
            <div class="row">
                <div class="col-md-12 search-result-wrapper">
                    <?php if (have_posts()) : ?>
                       <?php while (have_posts()) : the_post(); ?>
                            <div class="search-result-item">
                               <a href="<?php the_permalink(); ?>"><p><?php the_title(); ?></p></a> 
                            </div>
                <?php endwhile; else: ?>
                    <p>Sonuç Bulunamadı!</p>
                    <?php 
                    endif;
                 ?>
                </div>
                <div class="col-md-12 text-center">
                    <?php wp_pagenavi();  ?>
                </div>
            </div>
        </section>
    </div>
</section>

<?php get_footer(); ?>