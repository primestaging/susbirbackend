<?php  /* Template Name: Ürünlerim  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!is_user_logged_in()){
	wp_redirect( 'https://susbirportal.com/uyelere-ozel-sayfa/', 301 ); 
  exit;
}

$author_id = get_current_user_id();
if (!$author_id) {    
	header("location: " . site_url());
	exit;
}
$user = wp_get_current_user();
$roles = ( array ) $user->roles;
if(!in_array("susbiruye",$roles) && !in_array("administrator",$roles) && !in_array("tedarikci",$roles)){
    $yetki = home_url()."/yetki";
	wp_redirect( $yetki, 301 ); 
	exit();
}
get_header();
$subPage = getSubPages(2,140);
$editProductUrl = null;
if(isset($subPage[1])){
	$editProductUrl = get_permalink($subPage[1]->ID);
}
global $wp;
$filter_form_action = home_url(add_query_arg(array(), $wp->request));
?>

<section id="account">
    <div class="container for-header-push">
        <div class="row">
            <div class="col-md-3">
                <div class="account-title-all pt-0 pb-30">
                    <ul>
                        <li> <a href="<?php echo home_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#"> Hesabım</a></li>
                    </ul>
                </div>
                <div class="hesabim-baslik">
                    <h3>Hesabım</h3>
                </div>
                <div class="hesap-tasiyici">
                    <ul>
                        <?php
                        $menuLocations = get_nav_menu_locations();
                        $menuID = $menuLocations['menu-3'];
                        $menuitems = wp_get_nav_menu_items($menuID);
                        foreach ($menuitems as $item) :
                            $link = $item->url;
                            $title = $item->title;
                            $id = $item->object_id;
                            ?>
                            <li <?php if ($id == $post->ID) echo 'class="hesap-tasiyici-active"' ?>><a class="account-a" href="<?php echo $link; ?>"><?php echo $title; ?></a> </li>

                        <?php endforeach; ?>
                        <li> <a class="account-a" href="<?php echo wp_logout_url(home_url("/")); ?>">Çıkış </a> </li>
                    </ul>
                </div>
                <div class="select-responsive-menu">
                    <select name="selectpage" id="selectPageUrl" class="selectpicker relative">
                        <?php
                        $menuLocations = get_nav_menu_locations();
                        $menuID = $menuLocations['menu-3'];
                        $menuitems = wp_get_nav_menu_items($menuID);
                        foreach ($menuitems as $item) :
                            $link = $item->url;
                            $title = $item->title;
                            $id = $item->object_id;
                            ?>
                            <option value="<?php echo $link; ?>"><?php echo $title; ?></option>

                        <?php endforeach; ?>
                        <option value="<?php echo wp_logout_url(home_url("/")); ?>">Çıkış </option>
                    </select>
                </div>
            </div>
            <div class="col-md-9 pt-10 sidebar-content">
                <div class="all-title pt-100 pt-100-mobile lg-center">
                    <h3 class="inline-block "><?php the_title(); ?></h3>
                    <div class="button-wrapper">
                        <!-- <div class="company-box inline-block btn-mobile">
                            <select name="sirala" id="" class="selectpicker max-w">
                                <option disable value="">Şehir</option>
                                <option value="">A-Z'ye Sırala</option>
                                <option value="">Z-A'ya Sırala</option>
                                <option value="">En Yeniler</option>
                            </select>
                        </div> -->
                        <?php if($subPage[0]):?>
						<a href="<?php echo get_permalink($subPage[0]->ID); ?>" class="ürünlerim-button btn-mobile">Yeni Ürün Ekle</a>
						<?php endif;?>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="urunlerım-aciklama mt-14 mt-05 relative ">
                    <button class="gizlen" id="urunEkleUyariSil"> <img src="<?php echo get_theme_file_uri('images/svg/close.svg'); ?>" alt=""> </button>
                    <?php if(get_field('tip')=="Taslak"): ?>Pasif duruma düşen ürünlerinizi aşağıda görebilirsiniz. Yine aynı alanda yüklemesini yarım bıraktığınız ürünlerde yer almaktadır.
                    <?php  else: ?>Sisteme eklediğiniz ürün bilgilerini üç ay içerisinde az 1 kere güncellemeniz gerekmektedir. En son güncelleme tarihinden itibaren 90 gün içerisinde bilgilerini güncellemediğiniz ürünler geçici olarak sistemde pasif duruma getirilecek ve arama sonuçlarında görüntülenmeyecektir. Pasif duruma düşen ürünlerinize "Taslak Ürünlerim" sayfasınızdan ulaşabilirsiniz.
                    <?php endif; ?>
                </div>
                <div class="col-md-12 text-center pt-68 mb-18">
                    <div class="input-box search-input-wrapper">
						<form method="get" action="<?php echo $filter_form_action;?>">
                        <input class="urunlerim-search-input relative" name="q" type="text" placeholder="Kendi Ürünlerinde Ara...">
                        <div class="for-search"> <button type="submit" class="search-submit-button">Ara</button> </div>
						</form>
                    </div>
                </div>
                <div class="gallery-2 pt-35 pb-40">
                    <div class="row">

                        <?php
						global $wp_query;
                        $durum = get_field('durum');
                        $args = array(
                            'posts_per_page'    => 6,
                            'post_type'        => 'urun',
                            'author'        => $author_id,
                            'paged' => get_query_var('paged'),
                            'post_status' => $durum,
                        );
						$search_query = (null !==get_query_var("q") ? get_query_var("q"):'');
						if($search_query){
							$args['meta_query'] =  
								array(
									'relation'		=> 'OR',
									array(
										'key'		=> 'turkce_isim',
										'value'		=> $search_query,
										'compare'	=> 'LIKE'
									),
									array(
										'key'		=> 'latince_isim',
										'value'		=> $search_query,
										'compare'	=> 'LIKE'
									),
									array(
										'key'		=> 'aciklama',
										'value'		=> $search_query,
										'compare'	=> 'LIKE'
									)
								);
						}
                        
						
						
                        query_posts($args);
                        if (have_posts()) :
                            while (have_posts()) : the_post();
                            /*if ($attachments = get_children(array(
                                'post_type' => 'attachment',
                                'numberposts' => 3,
                                'post_mime_type' => 'image',
                                'post_status' => 'inherit',
                                'post_parent' => $id
                
                            )));
                            $ilk = array_shift($attachments); */?>
                                <!-- döngü -->

                                <div class="col-md-4 col-6" id="post<?php echo get_the_ID();?>">
                                    <div class="urun-box-all product-list">
                                        <div class="img">
                                            <?php if(has_post_thumbnail()){
												the_post_thumbnail("thumbnail");
											}else{
												echo '<img src="noimage.jpg" alt="">';
											}
											?>
                                            <div class="left-box">
                                                <a class="düzenle-button" href="<?php echo $editProductUrl;?>?ID=<?php echo get_the_ID();?>">
												<img src="<?php echo get_theme_file_uri('images/svg/duzenle.svg'); ?>" alt="">Düzenle</a>
                                            </div>
                                            <div class="right-box">
                                                <a class="sil-button postdelete" data-id="<?php echo get_the_ID();?>"> 
													<img src="<?php echo get_theme_file_uri('images/svg/sil.svg'); ?>" alt="">Sil</a> 
                                            </div>
                                        </div>
                                        <div class="text text-center fs-15">
                                            <p class="first"><?php the_field('latince_isim') ?></p>
                                            <p class="second"><?php the_field('turkce_isim') ?></p>
                                        </div>
                                    </div>
                                </div>
                                        <?php endwhile; else: ?>
                                        <p>Hiç Ürün Bulunamadı </p>
                        <?php 
                        endif;
                        wp_reset_postdata();  ?>

                        <!-- döngü bitiş -->

                    </div>
                    <div class="row">
        <div class="col-md-12 text-center">
            <?php wp_pagenavi(); ?>
        </div>
    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>