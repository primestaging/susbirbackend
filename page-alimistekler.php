<?php  /* Template Name: Alım İstekler  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!is_user_logged_in()) {
    wp_redirect('https://susbirportal.com/uyelere-ozel-sayfa/', 301);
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
$filter_form_action = get_the_permalink();
$args = array(
                    'post_type' => 'alimistek',
                    // 'orderby'   => 'meta_value',
                    'post_status' => 'publish',
                    'orderby'   => 'publish_date',
                    'order' => 'DESC',
                    'posts_per_page' => 10,
                    'paged' => get_query_var('paged'),

                );
$search_query = (null !== get_query_var("q") ? get_query_var("q") : '');
if ($search_query) {
    $args['s'] = $search_query;
    $args['meta_query'] =
    array(
            'key'        => 'kisa_aciklama',
            'value'        => $search_query,
            'compare'    => 'LIKE'
        );
} ?>

<section>
    <div class="container">
        <div class="row">
            <div class="col-md-6 for-header-push">
                <div class="account-title-all">
                    <ul>
                        <li> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#">Alım - İstekler </a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>

<section id="all-urunler">
    <div class="container">
        <div class="row pb-50">
            <div class="col-md-6 text-left md-center">
                <h3 class="all-h3"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Alım - İstekler</h3>
            </div>
            <div class="col-md-6 text-right-m">
                <div class="right-all-button-small center-mobile">
                    <a target="_blank" href="<?php echo site_url(); ?>/?exportxls=xlsx&type=alimistek">excel</a>
                </div>
            </div>
            <div class="col-md-12 text-center pt-68 mb-18">
                <form method="get" action="<?php echo $filter_form_action; ?>">
                    <div class="input-box search-input-wrapper"><input class="alim-istek-input relative" autocomplete="off" name="q" type="text" value="<?php echo $search_query;?>" placeholder="Alım-İstekler de Arayın...">
                        <div class="for-search"><button type="submit" class="search-submit-button">Ara</button></div>
                    </div>
                </form>
            </div>
        </div>
        <table id="alim-istek-table" class="table table-striped table-sm table-default" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th class="th-sm" width="25%">Sahibi
                    </th>
                    <th class="th-sm" width="10%">Tip
                    </th>
                    <th class="th-sm" width="10%">Tarih
                    </th>
                    <th class="th-sm" width="30%">Başlık
                    </th>
                    <th class="th-sm" width="25%">Açıklama
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php 
                global $wp_query;
                query_posts($args);
                if (have_posts()) : while (have_posts()) : the_post();
                        $day = get_the_date('d');
                        $month = get_the_date('m');
                        $year = get_the_date('Y');
                        $author_id = get_the_author_meta('ID');
                        $user_obj = get_userdata($author_id);
                        $tip = $user_obj->roles[0]; ?>
                        <tr onclick="location.href='<?php the_permalink(); ?>';">
                            <td data-th="Sahibi"><?php the_field('user_full_name', 'user_' . $author_id); ?></td>
                            <td data-th="Tip"><?php echo get_author_role(); ?></td>
                            <td data-th="Tarih"><?php echo $day . "." . $month . "." . $year; ?></td>
                            <td data-th="Başlık"><?php the_title(); ?></td>
                            <td data-th="Açıklama"><?php the_excerpt(); ?></td>
                        </tr>
                    <?php endwhile;
                        endif;
						?>
            </tbody>
			
            
        </table>
        <div class="row pt-20">
            <div class="col-md-12 text-center">
            <?php wp_pagenavi();?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>