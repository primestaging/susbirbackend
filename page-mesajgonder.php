<?php  /* Template Name: Mesaj Gonder  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!is_user_logged_in()){
	wp_redirect( 'https://susbirportal.com/uyelere-ozel-sayfa/', 301 ); 
  exit;
}
$author_id = get_current_user_id();
if (!$author_id) {
    if (!is_user_logged_in()) {
        header("location: " . site_url());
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
            <div class="col-lg-9 sidebar-content pr-b-10">
                <div class="all-title extra-size">
                    <h3 class="inline-block semibold pb-20 fs-25">Mesajlarım</h3>
                    <div class="clearfix"></div>
                </div>
				<div class="loading style-2" id="loading" style="display:none">
					<div class="loading-wheel"></div>
				</div>
                <section id="üyelik">
                    <div class="row pt-10">
                        <div class="col-md-12">
                            <div class="accordion" id="hizmetListesi">
                                <div class="service-aside-menu-2">
                                    <div class="service-menu-header-2 tab-scroll-bar" id="headingOne">
                                        <h2 class="mb-0 fs-18 tabs-wrapper">
                                            <div class="pointer-2 tab-link inline-block pembe first-title img-text-content-2 toggledBorder-2" data-ranking="1" id="togglePointer1" data-toggle="collapse" data-target="#hizmetMenu" aria-expanded="true" aria-controls="hizmetMenu">
                                                <a href="#" class="gelen-kutusu-3 inline-block">
                                                    SÜSBİR Üye Firmalar
                                                </a>
                                            </div>
                                            <div class="pointer-2 tab-link inline-block collapsed img-text-content-2" id="togglePointer2" data-ranking="2" data-toggle="collapse" data-target="#headingTwo" aria-expanded="false" aria-controls="headingTwo">
                                                <a href="#" class="gelen-kutusu-3 inline-block">
                                                    Belediyeler
                                                </a>
                                            </div>

                                            <div class="pointer-2 tab-link inline-block img-text-content-2" id="togglePointer3" data-ranking="3" data-toggle="collapse" data-target="#headingThree" aria-expanded="true" aria-controls="headingThree">
                                                <a href="#" class="gelen-kutusu-3 inline-block">
                                                    Tedarikçiler
                                                </a>
                                            </div>

                                            <div class="pointer-2 tab-link inline-block img-text-content-2" id="togglePointer4" data-ranking="4" data-toggle="collapse" data-target="#headingFour" aria-expanded="true" aria-controls="headingFour">
                                                <a href="#" class="gelen-kutusu-3 inline-block">
                                                    Kamu ve Özel Firmalar
                                                </a>
                                            </div>
                                        </h2>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div id="hizmetMenu" class="horizantal-detay-2 pt-10 mb-50 collapse show" aria-labelledby="headingOne" data-parent="#hizmetListesi" style="">
                                        <form id="susbir-uye-firma-form" class="sendmessage">
										<input type="hidden" name="action" value="answermessage" />
                                            <div class="message-content-wrapper">
                                                <div class="company-box">
                                                    <p class="for-name"> Üye Firmalar Seçin </p>
                                                    <select name="receiver_id" id="receiver_id" class="selectpicker" style="width:30px;-webkit-appearance: none;">
                                                        <option class="fs-13" value="">Lütfen Üye Firmalar Seçin</option>
                                                        <?php
                                                        $args = array(
                                                            'role' => 'susbiruye',
                                                            'orderby' => 'user_full_name',
                                                            'order' => 'ASC'
                                                        );
                                                        $authors = get_users($args);
                                                        foreach ($authors as $user) :?>
                                                            <option value="<?php echo $user->ID ?>"><?php echo get_field('user_title', "user_".$user->ID) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
												<div class="company-box mb-0 pb-40">
                                                    <p class="for-name"> Mesaj Konusu </p>
                                                    <input class="mt-05 down-textarea fs-13" name="post_title" required placeholder="Lütfen Başlık Yazınız"></textarea>
                                                </div>
                                                <div class="company-box mb-0">
                                                    <p class="for-name"> Mesajınız </p>
                                                    <textarea class="mt-05 down-textarea pb-40 fs-13" name="message"  rows="7" placeholder="Lütfen Mesaj Yazın"></textarea>
                                                </div>
												<div class="message-write-box__button-wrapper pt-20">
                                                <div class="col-md-8 message-write-button-wrapper">
													<input class="urun-ekle real-file-area" type="file" hidden="hidden" name="file">
													<button class="file-upload-btn urun-ekle-mesaj message-write-box__button-wrapper--item custom-button-area" type="button" >Dosya Seç</button>
													<span class="custom-text-area" style="padding-left:10px"></span>
												</div>
                                                    
													<button class="urun-ekle-yesil button mobile-center right mb-33" type="submit" >Mesaj Gönder</button>
												</div>
                                                
                                            </div>
                                        </form>
                                        <div class="clearfix"></div>
                                        <div id="paragraph-2" class="pl-15">
                                            <div class="thanks-text pt-25">Teşekkürler ürününüz yüklenmiştir. </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div id="headingTwo" class="horizantal-detay-2 pt-10 mb-50 collapse" aria-labelledby="headingTwo" data-parent="#hizmetListesi" style="">
                                        <form class="sendmessage"  id="belediyeler-form">
										<input type="hidden" name="action" value="answermessage" />
                                            <div class="message-content-wrapper">
                                                <div class="company-box">
                                                    <p class="for-name"> Belediyeler Seçin </p>
                                                    <select name="receiver_id" id="belediye-select" class="selectpicker" style="width:30px;-webkit-appearance: none;">
                                                        <option value="">Belediyeler Seçin</option>
                                                        <?php
                                                        $args = array(
                                                            'role' => 'belediye',
                                                            'orderby' => 'user_full_name',
                                                            'order' => 'ASC'
                                                        );
                                                        $authors = get_users($args);
                                                        foreach ($authors as $user) : ?>
                                                            <option value="<?php echo $user->ID ?>"><?php echo get_field('user_full_name', "user_".$user->ID) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="company-box mb-0 pb-40">
                                                    <p class="for-name"> Mesaj Konusu </p>
                                                    <input class="mt-05 down-textarea fs-13" name="post_title" required placeholder="Lütfen Başlık Yazınız"></textarea>
                                                </div>
                                                <div class="company-box mb-0">
                                                    <p class="for-name"> Mesajınız </p>
                                                    <textarea class="mt-05 down-textarea pb-40 fs-13" name="message"  rows="7" placeholder="Lütfen Mesaj Yazın"></textarea>
                                                </div>
												<div class="message-write-box__button-wrapper pt-20">
                                                <div class="col-md-8 message-write-button-wrapper">														<input class="urun-ekle real-file-area" type="file" hidden="hidden" name="file">                                										<button class="file-upload-btn urun-ekle-mesaj message-write-box__button-wrapper--item custom-button-area" type="button" >Dosya Seç</button><span class="custom-text-area" style="padding-left:10px"></span>													</div>
													<button class="urun-ekle-yesil button right mb-33" type="submit" >Mesaj Gönder</button>
												</div>
                                                
                                            </div>
                                        </form>
										
                                        <div class="clearfix"></div>
                                        <div id="paragraph-2" class="pl-15">
                                            <div class="thanks-text pt-25">Teşekkürler ürününüz yüklenmiştir. </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div id="headingThree" class="collapse horizantal-detay-2 pt-10  mb-50" aria-labelledby="headingThree" data-parent="#hizmetListesi" style="">
                                        <form class="sendmessage"  id="tedarikciler-form">
										<input type="hidden" name="action" value="answermessage" />
                                            <div class="message-content-wrapper uye-olun">
                                                <div class="company-box">
                                                    <p class="for-name"> Tedarikçiler Seçin </p>
                                                    <select name="receiver_id" id="tedarikci-select" class="selectpicker" style="width:30px;-webkit-appearance: none;">
                                                        <option value="">Tedarikçiler Seçin</option>
                                                        <?php
                                                        $args = array(
                                                            'role' => 'tedarikci',
                                                            'orderby' => 'user_full_name',
                                                            'order' => 'ASC'
                                                        );
                                                        $authors = get_users($args);
                                                        foreach ($authors as $user) : ?>
                                                            <option value="<?php echo $user->ID ?>"><?php echo get_field('user_title', "user_".$user->ID) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="company-box mb-0 pb-40">
                                                    <p class="for-name"> Mesaj Konusu </p>
                                                    <input class="mt-05 down-textarea fs-13" name="post_title" required placeholder="Lütfen Başlık Yazınız"></textarea>
                                                </div>
                                                <div class="company-box mb-0">
                                                    <p class="for-name"> Mesajınız </p>
                                                    <textarea class="mt-05 down-textarea pb-40 fs-13" name="message"  rows="7" placeholder="Lütfen Mesaj Yazın"></textarea>
                                                </div>
												<div class="message-write-box__button-wrapper pt-20">
                                                <div class="col-md-8 message-write-button-wrapper">														<input class="urun-ekle real-file-area" type="file" hidden="hidden" name="file">                                										<button class="file-upload-btn urun-ekle-mesaj message-write-box__button-wrapper--item custom-button-area" type="button" >Dosya Seç</button><span class="custom-text-area" style="padding-left:10px"></span>													</div>
													<button class="urun-ekle-yesil button right mb-33" type="submit" >Mesaj Gönder</button>
												</div>
                                                
                                            </div>
                                        </form>
										
                                        <div class="clearfix"></div>
                                        <div id="paragraph-2" class="pl-15">
                                            <div class="thanks-text pt-25">Teşekkürler ürününüz yüklenmiştir. </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div id="headingFour" class="collapse horizantal-detay-2 pt-10 mb-50" aria-labelledby="headingFour" data-parent="#hizmetListesi" style="">
                                        <form class="sendmessage"  id="kamu-ozel-firma-form">
										<input type="hidden" name="action" value="answermessage" />
                                            <div class="message-content-wrapper uye-olun">
                                                <div class="company-box">
                                                    <p class="for-name"> Kamu ve Özel Firma Seçin </p>
                                                    <select name="receiver_id" id="kamu-ve-ozel-firma-select" class="selectpicker" style="width:30px;-webkit-appearance: none;">
                                                        <option value="">Kamu ve Özel Firma Seçin</option>
                                                        <?php
                                                        $args = array(
                                                            'role' => 'ozelfirma',
                                                            'orderby' => 'user_full_name',
                                                            'order' => 'ASC'
                                                        );
                                                        $authors = get_users($args);
                                                        foreach ($authors as $user) : ?>
                                                            <option value="<?php echo $user->ID ?>"><?php echo get_field('user_title', "user_".$user->ID) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="company-box mb-0 pb-40">
                                                    <p class="for-name"> Mesaj Konusu </p>
                                                    <input class="mt-05 down-textarea fs-13" name="post_title" required placeholder="Lütfen Başlık Yazınız"></textarea>
                                                </div>
                                                <div class="company-box mb-0">
                                                    <p class="for-name"> Mesajınız </p>
                                                    <textarea class="mt-05 down-textarea pb-40 fs-13" name="message"  rows="7" placeholder="Lütfen Mesaj Yazın"></textarea>
                                                </div>
												<div class="message-write-box__button-wrapper pt-20">
                                                <div class="col-md-8 message-write-button-wrapper">														<input class="urun-ekle real-file-area" type="file" hidden="hidden" name="file">                                										<button class="file-upload-btn urun-ekle-mesaj message-write-box__button-wrapper--item custom-button-area" type="button" >Dosya Seç</button><span class="custom-text-area" style="padding-left:10px"></span>													</div>
													<button class="urun-ekle-yesil button right mb-33" type="submit" >Mesaj Gönder</button>
                                                    
												</div>
                                                
                                            </div>
                                        </form>
										
                                        <div class="clearfix"></div>
                                        <div id="paragraph-2" class="pl-15">
                                            <div class="thanks-text pt-25">Teşekkürler ürününüz yüklenmiştir. </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    </div>
</section>
</div>
</div>
</div>
</section>

<?php get_footer(); ?>