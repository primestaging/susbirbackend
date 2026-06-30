<?php  /* Template Name: Alım İstek Oluştur  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!is_user_logged_in()){
	wp_redirect( 'https://susbirportal.com/uyelere-ozel-sayfa/', 301 ); 
  exit;
}
$user = wp_get_current_user();
$roles = ( array ) $user->roles;
if(in_array("tedarikci",$roles)){
    $yetki = home_url()."/yetki";
	wp_redirect( $yetki, 301 ); 
	exit();
}
 get_header(); 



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
				<div class="all-title pt-50">
					<h3 class="inline-block semibold pb-40 fs-25">Alım - İsteklerim Oluştur</h3>
					<div class="clearfix"></div>
				</div>
				<div class="contact-sayfam">
					<div id="yeni-alim-istek-formu-cevap"></div>
					<div class="loading style-2" id="loading" style="display:none">
						<div class="loading-wheel"></div>
					</div>
					<form id="yeni-alim-istek-formu" enctype="multipart/form-data" method="post">
						<input type="hidden" name="action" value="alimistekolustur"/>
						<div class="row">
							<div class="col-md-12 sayfam-page">
								<ul>
									<li class="mb-15">
										<p class="info semibold">Konu</p>
										<input class="company-input" type="text" name="subject" id="subject" placeholder="Lütfen Konu Yazın" required="required">
									</li>
								</ul>
								
								<ul>
									<li class="mb-15">
										<p class="info semibold">Kısaca Açıklama</p>
										<input class="company-input" type="text" name="excerpt" id="excerpt" placeholder="Birkaç kelime ile açıklayın" required="required">
									</li>
								</ul>
							</div>
							<div class="col-md-12 sayfam-page pt-15">
								<p class="info">Detaylı Bilgiler</p>
								<textarea name="message" id="message" rows="7" placeholder="Lütfen konuyu yazın"></textarea>
							</div>
							<div class="col-md-12  pt-11">
								<div class="col-md-12 pl-0">      
                                <input class="urun-ekle real-file-area" type="file"  hidden="hidden" multiple name="file[]">
                                <button class="custom-form-submit-button custom-button-area" type="button" >Dosya Seç</button><span class="custom-text-area" style="padding-left:10px"></span></div>
								<!-- <input class="relative urun-ekle btn btn-small" type="file" multiple name="file[]"> -->
								
								<button class="gönder pr-82 pl-82 block mt-40 button btngonder" id="btngonder" type="submit">Gönder</button>
							</div>
							<div id="paragraph-2" class="pl-15">
								<div class="thanks-text pt-25">Teşekkürler Alım İsteğiniz Alınmıştır. </div>
							</div>
						</div>
					</form>
				</div>
			</div>
        </div>
    </div>
</section>
<?php get_footer(); ?>