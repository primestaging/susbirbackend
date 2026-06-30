<?php  /* Template Name: Ürünler */
get_header();

global $wp;
$filter_form_action = home_url(add_query_arg(array(), $wp->request));
$child_cats = (array) get_term_children(117, 'category');
$child_cats[] = 117;
$args = array(
    'post_type' => 'urun',
    'paged' => (get_query_var('paged') ? get_query_var('paged') : 1),
    'category__not_in' => $child_cats,

);
$args["orderby"] = "date";
$args["order"] = "DESC";
$sehir_id = null;
if (null !== get_query_var('il') and !empty(get_query_var('il'))) {

    $sehir_id = get_query_var('il');
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'sehir',
            'field'    => 'term_id',
            'terms'    => $sehir_id,
        ),
    );
}

$search_query = (null !== get_query_var("q") ? get_query_var("q") : '');
if ($search_query) {
    $args['meta_query'] =
        array(
            'relation'        => 'OR',
            array(
                'key'        => 'turkce_isim',
                'value'        => $search_query,
                'compare'    => 'LIKE'
            ),
            array(
                'key'        => 'latince_isim',
                'value'        => $search_query,
                'compare'    => 'LIKE'
            ),
            array(
                'key'        => 'aciklama',
                'value'        => $search_query,
                'compare'    => 'LIKE'
            )
        );
}


$sirala_id = null;
if (null !== get_query_var('sirala') and !empty(get_query_var('sirala'))) {
    $sirala_id = get_query_var('sirala');
    if (in_array($sirala_id, array("az", "za", "newest"))) {

        if ($sirala_id == "az") {
            $args["orderby"] = "title";
            $args["order"] = "ASC";
        } elseif ($sirala_id == "za") {
            $args["orderby"] = "title";
            $args["order"] = "DESC";
        } elseif ($sirala_id == "newest") {
            $args["orderby"] = "date";
            $args["order"] = "DESC";
        }
    }
}
global $wp_query;




$search_query = (null !== get_query_var("q") ? get_query_var("q") : '');
if ($search_query) {
    $args['meta_query'] =
        array(
            'relation'        => 'OR',
            array(
                'key'        => 'turkce_isim',
                'value'        => $search_query,
                'compare'    => 'LIKE'
            ),
            array(
                'key'        => 'latince_isim',
                'value'        => $search_query,
                'compare'    => 'LIKE'
            ),
            array(
                'key'        => 'aciklama',
                'value'        => $search_query,
                'compare'    => 'LIKE'
            )
        );
}

$disable_users_list = disable_users_list_ids();
$args["author__not_in"] = $disable_users_list;
?>



<section>
    <div class="container">
        <div class="row">
            <div class="col-md-6 for-header-push">
                <div class="account-title-all">
                    <ul>
                        <li> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#">Ürünler </a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>

<section id="all-urunler" class="pt-10">

    <div class="container content">
        <div class="row pt-10">
            <div class="col-md-4 text-left">
                <h3 class="all-h3 md-center pt-10"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Ürünler</h3>
            </div>

            <div class="col-md-8 text-right-m button-wrapper">
                <form method="GET" action="<?php echo $filter_form_action; ?>">
                    <div class="company-box inline-block pl-05 btn-mobile">
                        <select name="il" id="il" class="selectpicker max-w" onchange="this.form.submit()">
                            <option value="">Tüm Şehirler</option>
                            <?php
                            $sehirler = get_terms('sehir', array());
                            if (isset($sehirler)) :
                                foreach ($sehirler as $sehir) :
                                    ?>
                                    <option <?php if ($sehir_id == $sehir->term_id) : echo "selected";
                                                    endif; ?> value="<?php echo $sehir->term_id; ?>"><?php echo $sehir->name; ?></option>
                            <?php
                                endforeach;
                            endif;
                            ?>

                        </select>
                    </div>
                    <div class="company-box inline-block pl-05 btn-mobile">
                        <select name="sirala" id="sirala" class="selectpicker max-w" onchange="this.form.submit()">
                            <?php
                            $optionList = array("newest" => "En Yeniler", "az" => "A-Z’den Sırala", "za" => "Z-A’ya Sırala");
                            foreach ($optionList as $optKey => $optVal) {
                                ?>
                                <option <?php if ($sirala_id == $optKey) : echo "selected";
                                            endif; ?> value="<?php echo $optKey; ?>"><?php echo $optVal; ?></option>
                            <?php
                            }

                            ?>
                        </select>
                    </div>
                    <input type="hidden" name="q" value="<?php echo $search_query; ?>">
                    <!-- <input class="custom-form-submit-button" type="submit" /> -->
                </form>
            </div>
            <div class="col-md-12 text-center pt-18">
                <div class="input-box fs-15 search-input-wrapper">
                    <form method="get" action="<?php echo $filter_form_action; ?>">
                        <input type="hidden" name="sirala" value="<?php echo $sirala_id; ?>" />
                        <input type="hidden" name="il" value="<?php echo $il; ?>" />

                        <input autocomplete="off" class="urunlerim-search-input relative" name="q" type="text" value="<?php echo $search_query; ?>" placeholder="Ürünlerde Ara...">
                        <div class="for-search"> <button class="search-submit-button" type="submit">Ara</button> </div>
                    </form>
                </div>

            </div>

            <div class="col-md-12">
                <h2 class="fs-20 semi-bold pt-50 mb-05 pembe text-left">Portalda Bulanan Ürünler</h2>
            </div>
        </div>
        <div class="product-search-list">
            <?php

            global $wp_query;
            query_posts($args);
            if (have_posts()) : while (have_posts()) : the_post();
                    /*if ($attachments = get_children(array(
                'post_type' => 'attachment',
                'numberposts' => 15,
                'post_mime_type' => 'image',
                'post_status' => 'inherit',
                'post_parent' => $id

            )));
            $ilk = array_shift($attachments); */ ?>
                    <div class="row horizontal-list-item">
                        <div class="col-md-2">
                            <div class="img-box">
                                <a href="<?php echo get_permalink() ?>">
                                    <?php
                                            if (has_post_thumbnail()) : the_post_thumbnail("thumbnail");
                                            else :
                                                ?>
                                        <img class="bg-white" src="defaultimage.jpg" alt="">
                                    <?php
                                            endif; ?>

                                </a>
                            </div>
                        </div>
                        <div class="horizontal-list-item__content col-md-10">
                            <?php $post_date = get_the_time('U');
                                    $zaman = time() - $post_date;
                                    if ($zaman < (24 * 60 * 60)) : ?> <span class="badge badge-pill badge-success">Yeni Eklenen</span> <?php endif; ?>
                            <h3>
                                <?php if (get_field('latince_isim')) : ?>
                                    <a href="<?php echo get_permalink() ?>" class="horizontal-list-item__title"><?php the_field('latince_isim'); ?></a>
                                <?php else : ?>
                                    <a href="<?php echo get_permalink() ?>" class="horizontal-list-item__title"><?php the_field('turkce_isim'); ?></a>
                                <?php endif; ?>
                            </h3>
                            <?php if (get_field('latince_isim')) : ?>
                                <h4>
                                    <a href="<?php echo get_permalink() ?>" class="horizontal-list-item__subtitle"><?php the_field('turkce_isim') ?></a>
                                </h4>
                            <?php endif; ?>

                            <p class="horizontal-list-item__description">
                                <?php $aciklama = get_field('aciklama');
                                        $aciklama = strip_tags($aciklama);
                                        echo kisalt($aciklama); ?>

                            </p>
                            <p>
                                <ul>
                                    <li>
                                        <?php $author_id = get_the_author_meta('ID'); ?>
                                        <a href="<?php echo get_author_posts_url($author_id); ?>">
                                            <span class="horizontal-list-item__firma"><strong>Firma: </strong><?php the_field('user_full_name', 'user_' . $author_id); ?></span>
                                        </a>
                                    </li>
                                    <li>
                                        <?php $category_detay = get_the_category($post->ID);
                                                $soncat = array_reverse($category_detay); ?>
                                        <a href="<?php echo get_category_link($soncat[0]->cat_ID) ?>">
                                            <span class="horizontal-list-item__firma"><strong>Kategoriler: </strong>
                                                <?php echo $soncat[0]->name  ?></span>
                                        </a>
                                    </li>
                                </ul>
                            </p>
                            <ul class="pt-10">
                                <span class="horizontal-list-item__firma"><strong>Üretim Yeri: </strong>
                                    <?php
                                            $sehirler = wp_get_post_terms($post->ID, 'sehir');
                                            if (isset($sehirler)) :
                                                foreach ($sehirler as $sehir) :
                                                    $sehir_url = get_term_link($sehir);
                                                    $sehir_adi = $sehir->name;
                                                    ?>
                                            <li>
                                                <a href="<?php echo $sehir_url ?>">
                                                    <img src="<?php echo get_theme_file_uri('images/svg/green-location.svg'); ?>" alt="" style="width: 11px; height: 15px;">
                                                    <span class="horizontal-list-item__address"><?php echo $sehir_adi; ?></span>
                                                </a>
                                            </li>
                                    <?php

                                                endforeach;
                                            endif;
                                            ?>
									 <?php
                                            $ulke = get_field('ulke',$post->ID);
                                            if ($ulke) :
                                             
                                                    ?>
									<li>
                                                <a>
                                                    <img src="<?php echo get_theme_file_uri('images/svg/green-location.svg'); ?>" alt="" style="width: 11px; height: 15px;">
                                                    <span class="horizontal-list-item__address"><?php echo $ulke; ?></span>
                                                </a>
                                            </li>
									<?php endif; ?>
                            </ul>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
        <div class="col-md-12 text-center">
            <?php

            wp_pagenavi(); ?>
        </div>
    </div>
</section>



<?php get_footer(); ?>