<?php  /* Template Name: Firma Bilgilerim  */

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

$author_key= "user_".$author_id;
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
			<div class="loading style-2" id="loading" style="display:none">
                        <div class="loading-wheel"></div>
                    </div>
            <div class="col-lg-8 sidebar-content">
                <form method="POST" id="person-information-form">
					<input type="hidden" name="action" value="updateinformation" />
                    <div class="title-company mt-15">Firma Bilgilerim</div>
                    <div class="uyari-bildiri mb-36 mt-05 relative">
                        Genel bilgilerinizi aşağıda yer alan formdan düzenliyebilirsiniz. Diğer bilgilerinizde değişiklik yapmak için SÜSBİR ile iletişime geçiniz.
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> Firma Adı </p>
                                <input disabled="disabled" class="disabled company-input" name="company-name" type="text" placeholder="<?php echo get_field('user_title', $author_key );?>" required="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> Yetkili Kişi </p>
                                <input disabled="disabled" class="disabled company-input" name="person-name" type="text" placeholder="<?php echo get_field('authorized_officer', $author_key );?>" required="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> Yetkili Kişi Telefon </p>
                                <input disabled="disabled" class="disabled company-input" name="person-tel" type="text" placeholder="<?php echo get_field('authorized_officer_phone', $author_key );?>" required="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> Yetkili Sabit Telefon </p>
                                <input disabled="disabled" class="disabled company-input" name="person-email" type="text" placeholder="<?php echo get_field('authorized_officer_phone_s', $author_key );?>" type="tel" name="telphone" pattern="[0-9]{10}" title="Number" required="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> Şehir </p>
                                <input disabled="disabled" class="disabled company-input" name="person-country" type="text" placeholder="<?php echo get_field('user_city', $author_key )->name;?>"  required="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> İlçe </p>
                                <input disabled="disabled" class="disabled company-input" name="person-district" type="text" placeholder="<?php echo get_field('user_district', $author_key )->name;?>" required="required">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="company-box">
                                <p class="for-name"> Adres </p>
                                <input disabled="disabled" class="disabled company-input" name="address" type="text" placeholder="<?php echo strip_tags(get_field('user_address', $author_key ));?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box special-blue">
                                <p class="for-name"> Websitesi </p>
                                <input disabled="disabled" class="disabled company-input" name="website" type="text" placeholder="<?php echo get_field('user_website', $author_key );?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> Yetkili Kişi E-posta </p>
                                <input disabled="disabled" class="disabled company-input" name="person-email" type="text" placeholder="<?php echo get_field('authorized_officer_email', $author_key );?>" type="tel" name="telphone" pattern="[0-9]{10}" title="Number" required="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box special-blue">
                                <p class="for-name"> İkincil Yetkili E-posta Adresi </p>
                                <input  class="company-input" name="secondary_email" type="text" value="<?php echo get_field('secondary_email', $author_key );?>">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="company-box">
                                <p class="for-name"> Genel Bilgilerim </p>
								<?php
								$settings = array('editor_class' => 'mt-25 down-textarea', 'textarea_rows' => 7, 'textarea_name' => 'user_information', 'media_buttons' => false);
								wp_editor(get_field("user_information", $author_key), "user_information", $settings);
								?>
                            </div>
                        </div>
                         <div class="col-md-6">
                            <div class="company-box special-blue">
                                <p class="for-name"> Türkçe Firma Video Youtube Linki </p>
                                <input  class=" company-input" name="tr-video" type="text" value="<?php echo get_field('tr_video', $author_key );?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box special-blue">
                                <p class="for-name"> Türkçe Firma Video Başlık </p>
                                <input  class="company-input" name="tr-video-baslik" type="text" value="<?php echo get_field('tr_video-baslik', $author_key );?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> İngilizce Firma Video Youtube Linki </p>
                                <input  class=" company-input" name="en-video" type="text" value="<?php echo get_field('en_video', $author_key );?>" >
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="company-box">
                                <p class="for-name"> İngilizce Firma Video Başlık </p>
                                <input  class=" company-input" name="en-video-baslik" type="text" value="<?php echo get_field('en_video-baslik', $author_key );?>" >
                            </div>
                        </div>
                        
						<div class="col-md-12">
                            <div class="company-box">
								<input type="submit" class="urun-ekle-yesil button" value="Değişiklikleri Güncelle"/>
							</div>
						</div>
                    </div>
                </form>
            </div>
            <div class="col-md-1"></div>
        </div>
    </div>
</section>

<?php get_footer(); ?>