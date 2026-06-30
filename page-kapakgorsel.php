<?php  /* Template Name: Logo Kapak Gorselim  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!is_user_logged_in()){
	wp_redirect( 'http://susbir.projemtest.com/uyelere-ozel-sayfa/', 301 ); 
  exit;
}

$author_id = get_current_user_id();
	if(!$author_id){
		if(!is_user_logged_in()){
			header("location: ".site_url());
			exit;
		}	
	}


get_header(); 

		$user_logo = get_field( 'user_logo', "user_".$author_id );
		if(is_array($user_logo) and isset($user_logo["url"])){
			$user_logo_image = $user_logo["url"];
		}
		$user_cover = get_field( 'user_cover_image', "user_".$author_id );
		if(is_array($user_cover) and isset($user_cover["url"])){
			$user_cover_image = $user_cover["url"];
			
		}
	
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
            <div class="col-md-8 pt-15 sidebar-content">
			<div class="loading style-2" id="loading" style="display:none">
				<div class="loading-wheel"></div>
			</div>
			<form class="changecoverform" method="POST" id="changecoverform">
				<input type="hidden" name="action" value="changecoverform"/>

				<input type="hidden" name="yuklex" value="1"/>
				<input type="hidden" name="logobase64" id="logobase64" value=""/>
				<input type="hidden" name="coverbase64" id="coverbase64" value=""/>
                <div class="title-company">Logo & Kapak Görselim</div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="company-box">
                            <p class="for-name"> Firma Logosu </p>

                            <p class="input-info light"> <img src="<?php echo get_theme_file_uri('images/svg/exclamation.svg'); ?>" alt=""> Dosya
                                yükleme
                                boyutu 5mb’tı aşmamalıdır.</p>
                            <div class="buttons w-100 inline-block">
                                <button type="button" class="urun-ekle-mesaj left mt-0" onclick="document.getElementById('file_logo').click();return false;"> Dosya Seç</button>
                                <label class="upload-image-area cabinetlogo center-block <?php echo (isset($user_logo_image)? '':'d-none') ;?>">
									<figure>
										<img src="<?php echo (isset($user_logo_image)? $user_logo_image:'') ;?>" class="gambar img-responsive img-thumbnail" id="item-img-output-logo" />
									</figure>
									<input type="file" class="item-img-logo file center-block" id="file_logo" />
								</label>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="company-box">
                            <p class="for-name"> Firma Kapak Fotoğrafı </p>
                            <p class="input-info light"> <img src="<?php echo get_theme_file_uri('images/svg/exclamation.svg'); ?>" alt=""> Dosya
                                yükleme
                                boyutu 5mb’tı aşmamalıdır.</p>
                            <div class="buttons w-100 inline-block">
								<button type="button" class="urun-ekle-mesaj left mt-0" onclick="document.getElementById('file_cover').click();return false;"> Dosya Seç</button>
								<label class="upload-image-area cabinet center-block <?php echo (isset($user_cover_image)? '':'d-none') ;?>">
									<figure>
										<img src="<?php echo (isset($user_cover_image)? $user_cover_image:'') ;?>" class="gambar img-responsive img-thumbnail" id="item-img-output" />
									</figure>
									<input type="file" class="item-img file center-block" id="file_cover" />
								</label>
							</div>
                            
                        </div>
                    </div>
					<input class="company-button pointer" type="submit" value="Kaydet">
					
                </div>
				</form>
            </div>
            <div class="col-md-1"></div>
        </div>
    </div>
</section>
<style>
label.cabinetilabel.cabinetlogo{
	display: block;
	cursor: pointer;
}
label.cabinet input.file,label.cabinetlogo input.file{
	position: relative;
	height: 100%;
	width: auto;
	opacity: 0;
	-moz-opacity: 0;
  filter:progid:DXImageTransform.Microsoft.Alpha(opacity=0);
  margin-top:-30px;
}

#upload-cover{
  height: 350px;
  padding-bottom:25px;
}


figure figcaption {
    position: absolute;
    bottom: 0;
    color: #fff;
    width: 100%;
    padding-left: 9px;
    padding-bottom: 5px;
    text-shadow: 0 0 10px #000;
}
</style>




<div class="modal fade" id="cropImagePop" tabindex="-1" role="dialog" aria-labelledby="uploadcoverlabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div id="upload-cover" class="center-block"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Kapat</button>
                <button type="button" id="cropImageBtn" class="btn btn-primary">Kırp</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="cropImagePopLogo" tabindex="-1" role="dialog" aria-labelledby="uploadlogolbel" aria-hidden="true">
    <div class="modal-dialog modal-lg	">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
				<div id="upload-logo" class="center-block"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Kapat</button>
                <button type="button" id="cropImageBtnLogo" class="btn btn-primary">Kırp</button>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>