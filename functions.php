<?php
/**
 * CSS - JS DOSYALARI
 */
function susbir_scripts()
{

    wp_enqueue_style('style', get_theme_file_uri('css/style.css'), array(), time());
    wp_enqueue_style('custom', get_theme_file_uri('css/custom.css'), array(), time());
    wp_enqueue_style('bsstyle', get_theme_file_uri('css/bootstrap.min.css'), array(), time());
    wp_enqueue_style('global', get_theme_file_uri('css/global.css?ver=1.1'), array(), time());
    wp_enqueue_style('pb', get_theme_file_uri('css/bootsrap-pb-min.css'), array(), time());
    wp_enqueue_style('select', get_theme_file_uri('js/bootstrap-select/css/bootstrap-select.min.css'), array(), time());
    wp_enqueue_style('table', get_theme_file_uri('css/datatables.min.css'), array(), time());
    wp_enqueue_style('croppie', get_theme_file_uri('css/croppie.css'), array(), time());
    wp_enqueue_style('popup', get_theme_file_uri('css/magnific-popup.css'), array(), time());
    wp_enqueue_style('slick', get_theme_file_uri('slick-1.8.1/slick/slick.css'), array(), time());
    wp_enqueue_style('fa', get_theme_file_uri('fontawesome/css/all.css'), array(), time());
    wp_enqueue_style('fancy', 'https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css');

    wp_enqueue_script('jquery');
    wp_enqueue_script('jq', get_theme_file_uri('js/jquery.js'),  array(),time(), true);
    wp_enqueue_script('flex', get_theme_file_uri('js/jquery-flexdatalist-2.2.4/jquery.flexdatalist.min.js'),  array(),time(), true);
    wp_enqueue_script('popper', get_theme_file_uri('js/popper.min.js'),  array(),time(), true);
    wp_enqueue_script('boot', get_theme_file_uri('js/bootstrap.min.js'),  array(),time(), true);
    wp_enqueue_script('fancys', get_theme_file_uri('js/jquery.fancybox.min.js'),  array(),time(), true);
    wp_enqueue_script('texts', get_theme_file_uri('slick-1.8.1/slick/slick.min.js'),  array(),time(), true);
    wp_enqueue_script('selects', get_theme_file_uri('js/bootstrap-select/js/bootstrap-select.min.js'),  array(),time(), true);
    wp_enqueue_script('tables', get_theme_file_uri('js/datatables.min.js'),  array(),time(), true);
    // wp_enqueue_script('croppi', get_theme_file_uri('js/croppie.min.js'),  array(),time(), true);
    wp_enqueue_script('croppiejs', get_theme_file_uri('js/croppie.js'),  array(), time(), true);
    wp_enqueue_script('pop', get_theme_file_uri('js/jquery.magnific-popup.min.js'),  array(),time(), true);
    //wp_enqueue_script('index', get_theme_file_uri('js/index.js'),  array(),time(), true);
    wp_enqueue_script('index', get_theme_file_uri('js/index.js'),  array(), time(), true);
    wp_enqueue_script('sweetalert', 'https://cdn.jsdelivr.net/npm/sweetalert2@9',  array(), false, true);
}
add_action('wp_enqueue_scripts', 'susbir_scripts');

/**
 *  Menüler
 */
add_action('init', 'theme_menus');
function theme_menus()
{
    register_nav_menus(
        array(
            'menu-1' => __('Top Menu'),
            'menu-2' => __('Header Menu'),
            'menu-3' => __('Sol Menu'),
            'menu-4' => __('Ürün Kategorileri'),


        )
    );
}

add_action('init', function () {
    register_meta('user', 'user_city', [
        'type'         => 'integer',
        'single'       => true,
        'show_in_rest' => true,
        'auth_callback'=> '__return_true',
    ]);

    register_meta('user', 'uye_urun_kategorileri', [
        'type'         => 'string', // serialized / comma list ise string bırak
        'single'       => true,
        'show_in_rest' => true,
        'auth_callback'=> '__return_true',
    ]);
});

// /wp-json/wp/v2/users?roles=susbiruye&user_city=102&per_page=10&page=1
add_filter('rest_user_query', function ($args, WP_REST_Request $request) {
    $user_city = $request->get_param('user_city');
    $kategori  = $request->get_param('uye_urun_kategorileri'); // istersen kategori için de

    if (!empty($user_city)) {
        $args['meta_query'][] = [
            'key'     => 'user_city',
            'value'   => $user_city,
            // ACF taxonomy field bazen serialized array olarak kaydedilir:
            // Tekil ID ise '=' daha hızlıdır; sonuç alamazsan 'LIKE' deneyebilirsin.
            'compare' => 'LIKE'
        ];
    }

    if (!empty($kategori)) {
        $args['meta_query'][] = [
            'key'     => 'uye_urun_kategorileri',
            'value'   => $kategori,
            'compare' => 'LIKE', // bu alan çoğunlukla çoklu ID listesi olur
        ];
    }

    if (!empty($args['meta_query'])) {
        // Birden fazla koşul olursa ilişkiyi belirt
        $args['meta_query']['relation'] = 'AND';
    }

    return $args;
}, 10, 2);


add_filter('rest_user_query', function ($args, WP_REST_Request $request) {
    // Core’un enjekte ettiği "yayınlanmış içeriği olsun" filtresini kaldır
    if (isset($args['has_published_posts'])) {
        unset($args['has_published_posts']);
    }
    // Bazı kurulumlarda 'who' => 'authors' da gelebilir; onu da sıfırla
    if (isset($args['who'])) {
        unset($args['who']);
    }

    // Senin mevcut filtrelerin:
    $user_city = $request->get_param('user_city');
    if (!empty($user_city)) {
        // ACF taxonomy alanın tek ID tutuyorsa '=' daha hızlıdır.
        // Serialized/çoklu ise 'LIKE' yap.
        $args['meta_query'][] = [
            'key'     => 'user_city',
            'value'   => $user_city,
            'compare' => '=', // işe yaramazsa 'LIKE' yap
        ];
    }

    // Örnek: kategori de filtrelenecekse
    if ($kategori = $request->get_param('uye_urun_kategorileri')) {
        $args['meta_query'][] = [
            'key'     => 'uye_urun_kategorileri',
            'value'   => $kategori,
            'compare' => 'LIKE',
        ];
    }

    if (!empty($args['meta_query'])) {
        $args['meta_query']['relation'] = 'AND';
    }

    return $args;
}, 10, 2);

/**
 *  Menü Array Yapı
 */
function wp_get_menu_array($current_menu)
{

    $array_menu = wp_get_nav_menu_items($current_menu);
    $menu = array();
    foreach ($array_menu as $m) {
        if (empty($m->menu_item_parent)) {
            $menu[$m->ID] = array();
            $menu[$m->ID]['ID'] = $m->ID;
            $menu[$m->ID]['title'] = $m->title;
            $menu[$m->ID]['url'] = $m->url;
            $menu[$m->ID]['children'] = array();
        }
    }
    $submenu = array();
    foreach ($array_menu as $m) {
        if ($m->menu_item_parent) {
            $submenu[$m->ID] = array();
            $submenu[$m->ID]['ID'] = $m->ID;
            $submenu[$m->ID]['title'] = $m->title;
            $submenu[$m->ID]['url'] = $m->url;
            $menu[$m->menu_item_parent]['children'][$m->ID] = $submenu[$m->ID];
        }
    }
    return $menu;
}

/**
 * Navigation 
 */
function wpbeginner_numeric_posts_nav()
{

    if (is_singular())
        return;

    global $wp_query;

    /** Stop execution if there's only 1 page */
    if ($wp_query->max_num_pages <= 1)
        return;

    $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;
    $max   = intval($wp_query->max_num_pages);

    /** Add current page to the array */
    if ($paged >= 1)
        $links[] = $paged;

    /** Add the pages around the current page to the array */
    if ($paged >= 3) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }

    if (($paged + 2) <= $max) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }

    echo '<div class="navigation"><ul>' . "\n";

    /** Previous Post Link */
    if (get_previous_posts_link())
        printf('<li>%s</li>' . "\n", get_previous_posts_link('<'));

    /** Link to first page, plus ellipses if necessary */
    if (!in_array(1, $links)) {
        $class = 1 == $paged ? ' class="active"' : '';

        printf('<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url(get_pagenum_link(1)), '1');

        if (!in_array(2, $links))
            echo '<li>…</li>';
    }

    /** Link to current page, plus 2 pages in either direction if necessary */
    sort($links);
    foreach ((array) $links as $link) {
        $class = $paged == $link ? ' class="active"' : '';
        printf('<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url(get_pagenum_link($link)), $link);
    }

    /** Link to last page, plus ellipses if necessary */
    if (!in_array($max, $links)) {
        if (!in_array($max - 1, $links))
            echo '<li>…</li>' . "\n";

        $class = $paged == $max ? ' class="active"' : '';
        printf('<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url(get_pagenum_link($max)), $max);
    }

    /** Next Post Link */
    if (get_next_posts_link())
        printf('<li>%s</li>' . "\n", get_next_posts_link('>'));

    echo '</ul></div>' . "\n";
}

/**
 * Breadcrumbs
 */
function get_breadcrumb()
{

    // Settings
    $separator          = '>';
    $breadcrums_id      = 'breadcrumbs';
    $breadcrums_class   = 'breadcrumbs';
    $home_title         = 'Anasayfa';

    // If you have any custom post types with custom taxonomies, put the taxonomy name below (e.g. product_cat)
    $custom_taxonomy    = 'product_cat';

    // Get the query & post information
    global $post, $wp_query;

    // Do not display on the homepage
    if (!is_front_page()) {

        // Build the breadcrums
        echo '<ul id="' . $breadcrums_id . '" class="' . $breadcrums_class . '">';

        // Home page
        echo '<li class="item-home"><a class="bread-link bread-home" href="' . get_home_url() . '" title="' . $home_title . '">' . $home_title . '</a></li>';
        //echo '<li class="separator separator-home"> ' . $separator . ' </li>';

        if (is_archive() && !is_tax() && !is_category() && !is_tag()) {

            echo '<li class="item-current item-archive"><strong class="bread-current bread-archive">' . post_type_archive_title($prefix, false) . '</strong></li>';
        } else if (is_archive() && is_tax() && !is_category() && !is_tag()) {

            // If post is a custom post type
            $post_type = get_post_type();

            // If it is a custom post type display name and link
            if ($post_type != 'post') {

                $post_type_object = get_post_type_object($post_type);
                $post_type_archive = get_post_type_archive_link($post_type);

                echo '<li class="item-cat item-custom-post-type-' . $post_type . '"><a class="bread-cat bread-custom-post-type-' . $post_type . '" href="' . $post_type_archive . '" title="' . $post_type_object->labels->name . '">' . $post_type_object->labels->name . '</a></li>';
                //echo '<li class="separator"> ' . $separator . ' </li>';

            }

            $custom_tax_name = get_queried_object()->name;
            echo '<li class="item-current item-archive"><strong class="bread-current bread-archive">' . $custom_tax_name . '</strong></li>';
        } else if (is_single()) {

            // If post is a custom post type
            $post_type = get_post_type();

            // If it is a custom post type display name and link
            if ($post_type != 'post') {

                $post_type_object = get_post_type_object($post_type);
                $post_type_archive = get_post_type_archive_link($post_type);

                echo '<li class="item-cat item-custom-post-type-' . $post_type . '"><a class="bread-cat bread-custom-post-type-' . $post_type . '" href="' . $post_type_archive . '" title="' . $post_type_object->labels->name . '">' . $post_type_object->labels->name . '</a></li>';
                //echo '<li class="separator"> ' . $separator . ' </li>';

            }

            // Get post category info
            $category = get_the_category();

            if (!empty($category)) {

                // Get last category post is in
                $last_category = end(array_values($category));

                // Get parent any categories and create array
                $get_cat_parents = rtrim(get_category_parents($last_category->term_id, true, ','), ',');
                $cat_parents = explode(',', $get_cat_parents);

                // Loop through parent categories and store in variable $cat_display
                $cat_display = '';
                foreach ($cat_parents as $parents) {
                    $cat_display .= '<li class="item-cat">' . $parents . '</li>';
                    //$cat_display .= '<li class="separator"> ' . $separator . ' </li>';
                }
            }

            // If it's a custom post type within a custom taxonomy
            $taxonomy_exists = taxonomy_exists($custom_taxonomy);
            if (empty($last_category) && !empty($custom_taxonomy) && $taxonomy_exists) {

                $taxonomy_terms = get_the_terms($post->ID, $custom_taxonomy);
                $cat_id         = $taxonomy_terms[0]->term_id;
                $cat_nicename   = $taxonomy_terms[0]->slug;
                $cat_link       = get_term_link($taxonomy_terms[0]->term_id, $custom_taxonomy);
                $cat_name       = $taxonomy_terms[0]->name;
            }

            // Check if the post is in a category
            if (!empty($last_category)) {
                echo $cat_display;
                echo '<li class="item-current item-' . $post->ID . '"><strong class="bread-current bread-' . $post->ID . '" title="' . get_the_title() . '">' . '<u>' . get_the_title() . '</u>' . '</strong></li>';

                // Else if post is in a custom taxonomy
            } else if (!empty($cat_id)) {

                echo '<li class="item-cat item-cat-' . $cat_id . ' item-cat-' . $cat_nicename . '"><a class="bread-cat bread-cat-' . $cat_id . ' bread-cat-' . $cat_nicename . '" href="' . $cat_link . '" title="' . $cat_name . '">' . $cat_name . '</a></li>';
                //echo '<li class="separator"> ' . $separator . ' </li>';
                echo '<li class="item-current item-' . $post->ID . '"><strong class="bread-current bread-' . $post->ID . '" title="' . get_the_title() . '">' . '<u>' . get_the_title() . '</u>' . '</strong></li>';
            } else {

                echo '<li class="item-current item-' . $post->ID . '"><strong class="bread-current bread-' . $post->ID . '" title="' . get_the_title() . '">' . '<u>' . get_the_title() . '</u>' . '</strong></li>';
            }
        } else if (is_category()) {

            // Category page
            echo '<li class="item-current item-cat"><strong class="bread-current bread-cat">' . '<u>' . single_cat_title('', false) . '</u>' . '</strong></li>';
        } else if (is_page()) {

            // Standard page
            if ($post->post_parent) {

                // If child page, get parents 
                $anc = get_post_ancestors($post->ID);

                // Get parents in the right order
                $anc = array_reverse($anc);

                // Parent page loop
                if (!isset($parents)) $parents = null;
                foreach ($anc as $ancestor) {
                    $parents .= '<li class="item-parent item-parent-' . $ancestor . '"><a class="bread-parent bread-parent-' . $ancestor . '" href="' . get_permalink($ancestor) . '" title="' . get_the_title($ancestor) . '">' . '<u>' . get_the_title($ancestor) . '</u>' . '</a></li>';
                    //$parents .= '<li class="separator separator-' . $ancestor . '"> ' . $separator . ' </li>';
                }

                // Display parent pages
                echo $parents;

                // Current page
                echo '<li class="item-current item-' . $post->ID . '"><strong title="' . get_the_title() . '"> ' . '<u>' . get_the_title() . '</u>' . '</strong></li>';
            } else {

                // Just display current page if not parents
                echo '<li class="item-current item-' . $post->ID . '"><strong class="bread-current bread-' . $post->ID . '"> ' . '<u>' . get_the_title() . '</u>' . '</strong></li>';
            }
        } else if (is_tag()) {

            // Tag page

            // Get tag information
            $term_id        = get_query_var('tag_id');
            $taxonomy       = 'post_tag';
            $args           = 'include=' . $term_id;
            $terms          = get_terms($taxonomy, $args);
            $get_term_id    = $terms[0]->term_id;
            $get_term_slug  = $terms[0]->slug;
            $get_term_name  = $terms[0]->name;

            // Display the tag name
            echo '<li class="item-current item-tag-' . $get_term_id . ' item-tag-' . $get_term_slug . '"><strong class="bread-current bread-tag-' . $get_term_id . ' bread-tag-' . $get_term_slug . '">' . '</u>' . $get_term_name . '</u>' . '</strong></li>';
        } elseif (is_day()) {

            // Day archive

            // Year link
            echo '<li class="item-year item-year-' . get_the_time('Y') . '"><a class="bread-year bread-year-' . get_the_time('Y') . '" href="' . get_year_link(get_the_time('Y')) . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</a></li>';
            //echo '<li class="separator separator-' . get_the_time('Y') . '"> ' . $separator . ' </li>';

            // Month link
            echo '<li class="item-month item-month-' . get_the_time('m') . '"><a class="bread-month bread-month-' . get_the_time('m') . '" href="' . get_month_link(get_the_time('Y'), get_the_time('m')) . '" title="' . get_the_time('M') . '">' . get_the_time('M') . ' Archives</a></li>';
            //echo '<li class="separator separator-' . get_the_time('m') . '"> ' . $separator . ' </li>';

            // Day display
            echo '<li class="item-current item-' . get_the_time('j') . '"><strong class="bread-current bread-' . get_the_time('j') . '"> ' . get_the_time('jS') . ' ' . get_the_time('M') . ' Archives</strong></li>';
        } else if (is_month()) {

            // Month Archive

            // Year link
            echo '<li class="item-year item-year-' . get_the_time('Y') . '"><a class="bread-year bread-year-' . get_the_time('Y') . '" href="' . get_year_link(get_the_time('Y')) . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</a></li>';
            //echo '<li class="separator separator-' . get_the_time('Y') . '"> ' . $separator . ' </li>';

            // Month display
            echo '<li class="item-month item-month-' . get_the_time('m') . '"><strong class="bread-month bread-month-' . get_the_time('m') . '" title="' . get_the_time('M') . '">' . get_the_time('M') . ' Archives</strong></li>';
        } else if (is_year()) {

            // Display year archive
            echo '<li class="item-current item-current-' . get_the_time('Y') . '"><strong class="bread-current bread-current-' . get_the_time('Y') . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</strong></li>';
        } else if (is_author()) {

            // Auhor archive

            // Get the author information
            global $author;
            $userdata = get_userdata($author);

            // Display author name
            echo '<li class="item-current item-current-' . $userdata->user_nicename . '"><strong class="bread-current bread-current-' . $userdata->user_nicename . '" title="' . $userdata->display_name . '">' . 'Author: ' . $userdata->display_name . '</strong></li>';
        } else if (get_query_var('paged')) {

            // Paginated archives
            echo '<li class="item-current item-current-' . get_query_var('paged') . '"><strong class="bread-current bread-current-' . get_query_var('paged') . '" title="Page ' . get_query_var('paged') . '">' . __('Page') . ' ' . get_query_var('paged') . '</strong></li>';
        } else if (is_search()) {

            // Search results page
            echo '<li class="item-current item-current-' . get_search_query() . '"><strong class="bread-current bread-current-' . get_search_query() . '" title="Arama Sonuçları: ' . get_search_query() . '">Arama Sonuçları: ' . get_search_query() . '</strong></li>';
        } elseif (is_404()) {

            // 404 page
            echo '<li>' . 'Error 404' . '</li>';
        }

        echo '</ul>';
    }
}

/**
 * P tagi - Excerpt - Devamı yazısı
 */
remove_filter('the_excerpt', 'wpautop');
function tn_custom_excerpt_length( $length ) {
    return 25;
    }
add_filter( 'excerpt_length', 'tn_custom_excerpt_length', 999 );

function new_excerpt_more( $more ) {
	return '';
}
add_filter('excerpt_more', 'new_excerpt_more');

/**
 * Thumbnail Ekleme
 */
if (function_exists('add_theme_support')) {

    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1568, 9999);
}

include("functions-oguz.php");
include("functions-resul.php");

