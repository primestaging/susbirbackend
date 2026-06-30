<?php  /* Template Name: Şifre İşlemlerim */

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
            </div>
            <div class="col-md-8 sidebar-content">
                <div class="all-title mt-10 pt-100 pt-100-mobile">
                    <h3 class="inline-block semibold pb-30 passowrd">Parola İşlemlerim</h3>

                    <div class="clearfix"></div>
                </div>
                <div class="contact-sayfam">
                    <div class="row">
                        <div class="col-md-12 sayfam-page">
							<div id="changepasswordformloading"></div>
                            <div class="loading style-2" id="loading" style="display:none">
								<div class="loading-wheel"></div>
							</div>
							<form method="POST" class="changepasswordform" id="changepasswordform" enctype="multipart/form-data">
								<input type="hidden" name="action" value="changepasswordform"/>
                                <h4 class="pembe fs-20 pb-30">Parola Değiştir</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="info semibold">Eski Parolanız</p>
                                        <input class="company-input" id="old-password" name="old-password" type="text" placeholder="Lütfen Eski Parolanızı Yazın" required="required">
                                        <p class="info semibold pt-30">Yeni Parolanız</p>
                                        <input class="company-input" id="new-password" name="new-password" type="text" placeholder="Lütfen Yeni Parolanızı Yazın" required="required">
                                    </div>
                                    <div class="col-md-6 relative">
                                        <div class="for-location-down mt-07">
                                            <p class="info semibold">Yeni Parolanız Tekrar</p>
                                            <input class="company-input" id="again-password" name="again-password" type="text" placeholder="Lütfen Yeni Parolanızı Tekrar Yazın" required="required">
                                        </div>
                                    </div>
                                </div>
                                <button class="kaydet-button mt-30 button" id="btngonder" type="submit">Kaydet</button>
                            </form>
                        </div>
                        <div id="paragraph-2" class="pl-15">
                            <div class="thanks-text pt-25">Parolanız Değiştirilmiştir. </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-1"></div>
    </div>
    </div>
</section>



<?php get_footer(); ?>