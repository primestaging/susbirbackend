<?php  /* Template Name: Genel Bilgiler  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!is_user_logged_in()){
	wp_redirect( 'https://susbirportal.com/uyelere-ozel-sayfa/', 301 ); 
  exit;
}
$author_id = get_current_user_id();
	if(!$author_id){
		if(!is_user_logged_in()){
			header("location: ".site_url());
			exit;
		}	
	}
get_header(); ?>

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
                        <li> <a class="account-a" href="<?php echo wp_logout_url(home_url("/"));?>">Çıkış </a> </li>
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
                        <option value="<?php echo wp_logout_url(home_url("/"));?>">Çıkış </option>
                    </select>
                </div>
                <div class="pb-40"></div>
            </div>
            <div class="col-md-9 pt-10 sidebar-content">
                <div class="all-title pt-100 pt-100-mobile">
                    <h3 class="inline-block bold">Genel Bilgilerim</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <h3 class="genel-istatistikler fs-15 siyah inline-block bold pt-25 pb-20">Genel İstatistikler</h3>
                        <br>
                    </div>
                    <div class="col-lg-4 h-100">
                    <a href="<?php echo site_url();?>/urunler">
                        <div class="genel-i-box urun-1">
                            <div class="img urun-1-1">
                                <img src="<?php echo get_theme_file_uri('images/svg/profil-urun.svg'); ?>" alt="">
                            </div>
                            <p><b><?php echo wp_count_posts("urun")->publish;?></b> Ürün</p>
                            <div class="right-ok"><img src="<?php echo get_theme_file_uri('images/svg/right-white.svg'); ?>" alt=""></div>
                            <div class="clearfix"></div>
                        </div>
                        </a>
                    </div>
                    <div class="col-lg-4 h-100">
                    <a href="<?php echo site_url();?>/alim-istekler">
                        <div class="genel-i-box urun-2">
                            <div class="img urun-2-2">
                                <img src="<?php echo get_theme_file_uri('images/svg/profil-alim-istek.svg'); ?>" alt="">
                            </div>
                            <p class="fs-14"><b> <?php echo wp_count_posts("alimistek")->publish;?> </b> Alım - İstek</p>
                            <div class="right-ok"><img src="<?php echo get_theme_file_uri('images/svg/right-white.svg'); ?>" alt=""></div>
                            <div class="clearfix"></div>
                        </div>
                        </a>
                    </div>
                    <div class="col-lg-4 h-100">
                    <a href="<?php echo site_url();?>/belediyeler">
                        <div class="genel-i-box urun-3">
                            <div class="img urun-3-3">
                                <img src="<?php echo get_theme_file_uri('images/svg/profil-belediye.svg'); ?>" style="position: relative; bottom: 5px;" alt="">
                            </div>
                            <p><b><?php echo (getUserCountByRole("belediye"));?></b> Belediye</p> 
                            <div class="right-ok"><img src="<?php echo get_theme_file_uri('images/svg/right-white.svg'); ?>" alt=""></div>
                            <div class="clearfix"></div>
                        </div>
                        </a>
                    </div>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-12">
                        <h3 class="genel-istatistikler fs-15 siyah inline-block bold pt-25 pb-20">Benim
                            İstatistiklerim</h3>
                        <br>
                    </div>
                    <div class="col-md-4 h-100">
                        <div class="bilgilendirme">
                            <h1><?php echo getWaitingPosts();?></h1>
                            <p>Güncellenmesi <br> Gereken Ürünün Var</p>
                        </div>
                    </div>
                    <div class="col-md-4 h-100">
                        <div class="bilgilendirme">
                            <h1><?php echo getWaitingPosts($type="alimistek",$status="publish");?></h1>
                            <p>Oluşturduğum <br> Alım - İsteklerim</p>
                        </div>
                    </div>
                    <div class="col-md-4 h-100">
                        <div class="bilgilendirme">
                            <h1><?php echo getUnreadMessageCount();;?></h1>
                            <p>Okunmamış<br> Mesaj </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>