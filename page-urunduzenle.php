<?php  /* Template Name: Ürün Düzenle  */

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

global $wpdb;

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
$user = wp_get_current_user();
$roles = (array) $user->roles;
$editPostID = get_query_var("ID");
$postInfo = get_post($editPostID);
if (!$postInfo) {
    header("location: " . site_url());
    exit;
}
if ($postInfo->post_author != $author_id) {
    header("location: " . site_url());
    exit;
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
                        <li> <a class="active" href="#"> Ürün Düzenle</a></li>
                    </ul>
                </div>
                <div class="hesabim-baslik">
                    <h3>Ürün Düzenle</h3>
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
            <div class="col-lg-9 sidebar-content">
                <div class="all-title for-up-push">
                    <h3 class="inline-block semibold pb-20">Ürün Düzenle</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="urunlerım-aciklama mt-14 mt-05 relative pr-70">
                    <button class="gizlen" id="urunEkleUyariSil"> <img src="<?php echo get_theme_file_uri("images/svg/close.svg"); ?>" alt=""> </button>
                    Sisteme eklediğiniz ürün bilgilerini üç ay içinde en az 1 kere güncellemeniz gerekmektedir. En son güncelleme tarihinden itibaren 30 gün içerisinde bilgilerini güncellemediğiniz ürünler geçici olarak sistemde pasif duruma getirilecek ve arama sonuçlarında görüntülenmeyecektir.
                </div>
                <h4 class="pembe fs-20 pb-30 mt-35">Kategori Tanımlayın</h4>
                <div class="here-push for-right-push">
                    <div class="loading style-2" id="loading" style="display:none">
                        <div class="loading-wheel"></div>
                    </div>
                    <?php if (in_array("tedarikci", $roles)) : ?>
                        <form method="POST" id="added-new-product">
                            <input type="hidden" name="action" value="addproduct" />
                            <input type="hidden" name="post_id" value="<?php echo $postInfo->ID; ?>" />
                            <div class="row border-bottom-here">
                                <div class="col-md-12">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Üretim Yeri Seçiniz </p>
                                        <select name="sehir[]" multiple data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="sehir" data-none-selected-text="Üretim Yeri Seçiniz" class="selectpicker relative">
                                            <?php

                                                $post_sehirler = wp_get_post_terms($postInfo->ID, 'sehir', array("fields" => "ids"));
                                                $sehirler = get_terms('sehir', array("hide_empty" => false, "parent" => 0));
                                                if (isset($sehirler)) :
                                                    foreach ($sehirler as $sehir) :
                                                        ?>
                                                    <option <?php if (in_array($sehir->term_id, $post_sehirler)) : echo "selected";
                                                                        endif; ?> value="<?php echo $sehir->term_id; ?>"><?php echo $sehir->name; ?></option>
                                            <?php
                                                    endforeach;
                                                endif;
                                                ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
<div class="row border-bottom-here">
                                <div class="col-md-12">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Ülke (İthal Ürünse Giriniz) </p>
                                        <select name="ulke"  data-none-Results-Text="{0} şeklinde sonuç bulunamadı."  id="ulke" class="selectpicker relative">
										
											<option value="">Türkiye</option>
											<?php if (get_field("ulke", $postInfo->ID)) : ?>
											<option <?php if (get_field("ulke", $postInfo->ID)) : echo "selected";
                                                                        endif; ?> value="<?php echo get_field("ulke", $postInfo->ID); ?>"><?php echo get_field("ulke", $postInfo->ID); ?></option>
											<?php endif; ?>
<option value="ABD Virgin Adaları">ABD Virgin Adaları</option>
<option value="Almanya">Almanya</option>
<option value="Amerika Birleşik Devletleri">Amerika Birleşik Devletleri</option>
<option value="Andorra">Andorra</option>
<option value="Antigua ve Barbuda">Antigua ve Barbuda</option>
<option value="Arjantin">Arjantin</option>
<option value="Arnavutluk">Arnavutluk</option>
<option value="Aruba">Aruba</option>
<option value="Avustralya">Avustralya</option>
<option value="Avusturya">Avusturya</option>
<option value="Azerbaycan">Azerbaycan</option>
<option value="Bahama">Bahama</option>
<option value="Bahamas">Bahamas</option>
<option value="Bahreyn">Bahreyn</option>
<option value="Bangladeş">Bangladeş</option>
<option value="Barbados">Barbados</option>
<option value="Belçika">Belçika</option>
<option value="Belize">Belize</option>
<option value="Benin">Benin</option>
<option value="Beyaz Rusya">Beyaz Rusya</option>
<option value="Birleşik Arap Emirlikleri">Birleşik Arap Emirlikleri</option>
<option value="Bolivya">Bolivya</option>
<option value="Bosna Hersek">Bosna Hersek</option>
<option value="Brezilya">Brezilya</option>
<option value="Brunei">Brunei</option>
<option value="Bulgaristan">Bulgaristan</option>
<option value="Burma">Burma</option>
<option value="Cebelitarık">Cebelitarık</option>
<option value="Çek Cumhuriyeti">Çek Cumhuriyeti</option>
<option value="Çin">Çin</option>
<option value="Danimarka">Danimarka</option>
<option value="Dominik Cumhuriyeti">Dominik Cumhuriyeti</option>
<option value="Ekvator">Ekvator</option>
<option value="El Salvador">El Salvador</option>
<option value="Endonezya">Endonezya</option>
<option value="Eritre">Eritre</option>
<option value="Ermenistan">Ermenistan</option>
<option value="Estonya">Estonya</option>
<option value="Fas">Fas</option>
<option value="Fiji">Fiji</option>
<option value="Filipinler">Filipinler</option>
<option value="Finlandiya">Finlandiya</option>
<option value="Fransa">Fransa</option>
<option value="Fransız Polinezyası">Fransız Polinezyası</option>
<option value="Grenada">Grenada</option>
<option value="Guadalup">Guadalup</option>
<option value="Guam">Guam</option>
<option value="Guatemala">Guatemala</option>
<option value="Güney Afrika">Güney Afrika</option>
<option value="Gürcistan">Gürcistan</option>
<option value="Hırvatistan">Hırvatistan</option>
<option value="Hindistan">Hindistan</option>
<option value="Hollanda">Hollanda</option>
<option value="Hollanda Antilleri">Hollanda Antilleri</option>
<option value="Honduras">Honduras</option>
<option value="Hong Kong">Hong Kong</option>
<option value="İngiliz Virginia Adaları">İngiliz Virginia Adaları</option>
<option value="İngiltere">İngiltere</option>
<option value="İrlanda">İrlanda</option>
<option value="İspanya">İspanya</option>
<option value="İsrail">İsrail</option>
<option value="İsveç">İsveç</option>
<option value="İsviçre">İsviçre</option>
<option value="İtalya">İtalya</option>
<option value="İzlanda">İzlanda</option>
<option value="Jamaika">Jamaika</option>
<option value="Japonya">Japonya</option>
<option value="Kamboçya">Kamboçya</option>
<option value="Kanada">Kanada</option>
<option value="Katar">Katar</option>
<option value="Kayman Adaları">Kayman Adaları</option>
<option value="Kıbrıs">Kıbrıs</option>
<option value="Kolombiya">Kolombiya</option>
<option value="Kore">Kore</option>
<option value="Kosta Rika">Kosta Rika</option>
<option value="Kuveyt">Kuveyt</option>
<option value="Küba">Küba</option>
<option value="Letonya">Letonya</option>
<option value="Liechtenstein">Liechtenstein</option>
<option value="Litvanya">Litvanya</option>
<option value="Lübnan">Lübnan</option>
<option value="Lüksemburg">Lüksemburg</option>
<option value="Macaristan">Macaristan</option>
<option value="Makedonya">Makedonya</option>
<option value="Maldivler">Maldivler</option>
<option value="Malezya">Malezya</option>
<option value="Malta">Malta</option>
<option value="Mauritius">Mauritius</option>
<option value="Meksika">Meksika</option>
<option value="Mısır">Mısır</option>
<option value="Moldova">Moldova</option>
<option value="Monako">Monako</option>
<option value="Mozambik">Mozambik</option>
<option value="Nikaragua">Nikaragua</option>
<option value="Norveç">Norveç</option>
<option value="Özbekistan">Özbekistan</option>
<option value="Panama">Panama</option>
<option value="Paraguay">Paraguay</option>
<option value="Peru">Peru</option>
<option value="Polonya">Polonya</option>
<option value="Portekiz">Portekiz</option>
<option value="Porto Riko">Porto Riko</option>
<option value="Romanya">Romanya</option>
<option value="Rusya">Rusya</option>
<option value="Saint Kitts ve Nevis">Saint Kitts ve Nevis</option>
<option value="Saint Lucia">Saint Lucia</option>
<option value="San Marino">San Marino</option>
<option value="Senegal">Senegal</option>
<option value="Seyşel">Seyşel</option>
<option value="Singapur">Singapur</option>
<option value="Slovakya">Slovakya</option>
<option value="Slovenya">Slovenya</option>
<option value="Sri Lanka">Sri Lanka</option>
<option value="Suriye">Suriye</option>
<option value="Suudi Arabistan">Suudi Arabistan</option>
<option value="Şili">Şili</option>
<option value="Tayland">Tayland</option>
<option value="Tayvan">Tayvan</option>
<option value="Tunus">Tunus</option>
<option value="Turks ve Caicos Adaları">Turks ve Caicos Adaları</option>
<option value="Ukrayna">Ukrayna</option>
<option value="Umman">Umman</option>
<option value="Uruguay">Uruguay</option>
<option value="Ürdün">Ürdün</option>
<option value="Vanuatu">Vanuatu</option>
<option value="Venezuela">Venezuela</option>
<option value="Vietnam">Vietnam</option>
<option value="Yeni Zelanda">Yeni Zelanda</option>
										<option value="Yunanistan">Yunanistan</option></select>
                                    </div>
                                </div>
                            </div>
                            <?php $post_categories = wp_get_post_terms($postInfo->ID, 'category', array("fields" => "ids")); ?>
                            <div class="row border-bottom-here">
                                <div class="<?php echo (isset($post_categories[1]) ? 'col-md-6' : 'col-md-12'); ?> autoresize">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Ana Katagori </p>
                                        <select name="categories[]" data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="firstcategory" class="selectpicker relative">
                                            <option value="">Tedarikçi Ürünleri Kategorisi Seçiniz</option>
                                            <?php
                                                $parent_category = null;
                                                $categories = get_categories(array("hide_empty" => false, "parent" => 117));
                                                if (count($categories) > 0) {
                                                    foreach ($categories as $category_info) {
                                                        $selected = "";
                                                        if (in_array($category_info->cat_ID, $post_categories)) {
                                                            $parent_category_key = array_search($category_info->cat_ID, $post_categories);
                                                            if ($parent_category_key !== false) {
                                                                $parent_category = $post_categories[$parent_category_key];
                                                            }

                                                            $selected = "selected";
                                                        }
                                                        echo '<option ' . $selected . ' value="' . $category_info->cat_ID . '">' . $category_info->cat_name . '</option>';
                                                    }
                                                }
                                                ?>
                                        </select>
                                    </div>

                                </div>
                                <div class="col-md-6 autoresize <?php echo (isset($post_categories[1]) ? '' : 'd-none'); ?>">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Alt Katagori </p>
                                        <select name="categories[]" data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="subcategory" class="selectpicker relative">
                                            <option value="">Alt Kategori Seçiniz</option>
                                            <?php


                                                if (isset($parent_category)) :

                                                    $categories = get_categories(array("hide_empty" => false, "parent" => $parent_category));
                                                    $parent_category = null;
                                                    if (count($categories) > 0) {
                                                        foreach ($categories as $category_info) {
                                                            $selected = "";
                                                            if (in_array($category_info->cat_ID, $post_categories)) {
                                                                $parent_category_key = array_search($category_info->cat_ID, $post_categories);
                                                                if ($parent_category_key !== false) {
                                                                    $parent_category = $post_categories[$parent_category_key];
                                                                }

                                                                $selected = "selected";
                                                            }
                                                            echo '<option ' . $selected . ' value="' . $category_info->cat_ID . '">' . $category_info->cat_name . '</option>';
                                                        }
                                                    }
                                                endif; ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-6 autoresize <?php echo (isset($post_categories[2]) ? '' : 'd-none'); ?>">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Alt Katagori </p>
                                        <select name="categories[]" data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="lastcategory" class="selectpicker relative">
                                            <option value="">Alt Kategori Seçiniz</option>
                                            <?php

                                                if (isset($parent_category)) :

                                                    $categories = get_categories(array("hide_empty" => false, "parent" => $parent_category));
                                                    $parent_category = null;
                                                    if (count($categories) > 0) {
                                                        foreach ($categories as $category_info) {
                                                            $selected = "";
                                                            if (in_array($category_info->cat_ID, $post_categories)) {
                                                                $parent_category_key = array_search($category_info->cat_ID, $post_categories);
                                                                if ($parent_category_key !== false) {
                                                                    $parent_category = $post_categories[$parent_category_key];
                                                                }

                                                                $selected = "selected";
                                                            }
                                                            echo '<option ' . $selected . ' value="' . $category_info->cat_ID . '">' . $category_info->cat_name . '</option>';
                                                        }
                                                    }
                                                endif;
                                                ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="for-line mt-10 mb-50"></div>
                            <h4 class="pembe fs-20 pb-30">Genel Bilgiler</h4>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Başlık </p>
                                        <input class="company-input" id="turkce_isim" name="turkce_isim" value="<?php echo get_field("turkce_isim", $postInfo->ID); ?>" type="text" placeholder="Lütfen Türkçe Ad Yazın ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="company-box">
                                        <p class="for-name"> Stok Adet</p>
                                        <input class="company-input" id="stok" name="stok" value="<?php echo get_field("stok", $postInfo->ID); ?>" type="text" placeholder="Lütfen Stok Yazın ">
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Stok Birim </p>
                                        <select name="stok_birim" id="stok_birim" class="selectpicker relative">
                                            <option value="">Stok Birim Seçiniz</option>
                                            <?php $stok_birim = 'Adet\nKasa\nM2\nKg\nTorba-10kg\nTorba-25kg\nViyol';
                                                $stok_birim = explode('\n', $stok_birim);
                                                $the_stok_birim = get_field("stok_birim", $postInfo->ID);

                                                foreach ($stok_birim as $stok) {
                                                    echo '<option ' . ($the_stok_birim == $stok ? 'selected' : '') . ' >' . $stok . '</option>';
                                                }

                                                ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="company-box">
                                        <p class="for-name"> Fiyat </p>
                                        <input class="company-input" id="urun_fiyat" value="<?php echo get_field("urun_fiyat", $postInfo->ID); ?>" name="urun_fiyat" type="text" placeholder="Lütfen Fiyat Yazın ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Fiyat Birim </p>
                                        <select name="fiyat_birim" id="fiyat_birim" class="selectpicker relative">
                                            <option value="">Lütfen Fiyat Birim Seçiniz</option>
                                            <?php $fiyat_birim = 'Dolar\nTL\nEuro';
                                                $fiyat_birim = explode('\n', $fiyat_birim);
                                                $the_fiyat_birim = get_field("fiyat_birim", $postInfo->ID);

                                                foreach ($fiyat_birim as $fiyatbirm) {
                                                    echo '<option ' . ($the_fiyat_birim == $fiyatbirm ? 'selected' : '') . ' >' . $fiyatbirm . '</option>';
                                                }

                                                ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="company-box">
                                        <p class="for-name pb-0" style="margin-bottom:-16px"> Açıklama </p>
                                        <?php
                                            $settings = array('editor_class' => 'mt-25 down-textarea', 'textarea_rows' => 7, 'textarea_name' => 'aciklama', 'media_buttons' => false);
                                            wp_editor(get_field("aciklama", $postInfo->ID), "editpostaciklama", $settings);
                                            ?>
                                    </div>
                                </div>
                            </div>
                            <div class="for-line pt-15 mb-50"></div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h3 class="size"> <img src="<?php echo get_theme_file_uri("images/svg/red-exclamation.svg"); ?>" alt=""> Lütfen yüklediğiniz
                                        görseller kare formatı (Max: 1080x1080) uygun olsun</h3>
                                    <p class="input-info pt-03"> Ürün Fotoğrafları</p>
                                    <a class="file-upload-btn">
                                        <span>Dosya Seç</span>
                                        <input type="file" id="uploadImage" value="Choose a file" accept="image/*">
                                    </a>
                                    <input class="relative" id="imageUpload" type="file" multiple style="display:none;">
                                    <div class="relative" id="upload-image-wrapper">
                                        <?php
                                            $attachments = get_children(array(
                                                'post_type' => 'attachment',
                                                'numberposts' => -1,
                                                'post_mime_type' => 'image',
                                                'post_status' => 'inherit',
                                                'post_parent' => $postInfo->ID

                                            ));
                                            if ($attachments) :
                                                foreach ($attachments as $attachment) :
                                                    ?>
                                                <div class="upload-item" id="attachment<?php echo $attachment->ID; ?>">
                                                    <img src="<?php echo wp_get_attachment_url($attachment->ID) ?>">
                                                    <button type="button" class="attachdelete" data-id="<?php echo $attachment->ID; ?>"> <img src="<?php echo get_theme_file_uri("images/svg/close.svg"); ?>" alt=""> </button>
                                                </div>

                                        <?php endforeach;
                                            endif; ?>

                                    </div>

                                    <div class="crop-wrapper">

                                        <button class="rotateimg" type="button" data-deg="-90">Solda Döndür</button>
                                        <button class="rotateimg" type="button" data-deg="90">Sağa Döndür</button>
                                        <div id="crop-image"></div>
                                        <button class="urun-ekle-yesil js-crop-image-btn" type="button">Kaydet</button>
                                    </div>

                                </div>
                            </div>

                            <div class="row pb-50">
                                <div class="col-lg-2">
                                </div>
                                <div class="col-lg-4">
                                    <input class="urun-ekle-yesil button" name="post_status" value="Taslak Olarak Kaydet" type="submit" />
                                </div>
                                <div class="col-lg-4">
                                    <input class="urun-ekle-yesil button" name="post_status" value="Yayınla" type="submit" />
                                </div>
                                <div id="paragraph-2" class="pl-15">
                                    <div class="thanks-text pt-25" id="paragraphresponse">Teşekkürler ürününüz yüklenmiştir. </div>
                                </div>
                            </div>
                        </form>
                    <?php else : ?>
                        <form method="POST" id="added-new-product">
                            <input type="hidden" name="action" value="addproduct" />
                            <input type="hidden" name="post_id" value="<?php echo $postInfo->ID; ?>" />
                            <div class="row border-bottom-here">
                                <div class="col-md-12">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Üretim Yeri Seçiniz </p>
                                        <select name="sehir[]" multiple data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="sehir" data-none-selected-text="Üretim Yeri Seçiniz" class="selectpicker relative">
                                            <?php

                                                $post_sehirler = wp_get_post_terms($postInfo->ID, 'sehir', array("fields" => "ids"));
                                                $sehirler = get_terms('sehir', array("hide_empty" => false, "parent" => 0));
                                                if (isset($sehirler)) :
                                                    foreach ($sehirler as $sehir) :
                                                        ?>
                                                    <option <?php if (in_array($sehir->term_id, $post_sehirler)) : echo "selected";
                                                                        endif; ?> value="<?php echo $sehir->term_id; ?>"><?php echo $sehir->name; ?></option>
                                            <?php
                                                    endforeach;
                                                endif;
                                                ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
<div class="row border-bottom-here">
                                <div class="col-md-12">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Ülke (İthal Ürünse Giriniz!) </p>
                                        <select name="ulke"  data-none-Results-Text="{0} şeklinde sonuç bulunamadı."  id="ulke" class="selectpicker relative">
										
											<option value="">Türkiye</option>
											<?php if (get_field("ulke", $postInfo->ID)) : ?>
											<option <?php if (get_field("ulke", $postInfo->ID)) : echo "selected";
                                                                        endif; ?> value="<?php echo get_field("ulke", $postInfo->ID); ?>"><?php echo get_field("ulke", $postInfo->ID); ?></option>
									<?php endif; ?>		
<option value="ABD Virgin Adaları">ABD Virgin Adaları</option>
<option value="Almanya">Almanya</option>
<option value="Amerika Birleşik Devletleri">Amerika Birleşik Devletleri</option>
<option value="Andorra">Andorra</option>
<option value="Antigua ve Barbuda">Antigua ve Barbuda</option>
<option value="Arjantin">Arjantin</option>
<option value="Arnavutluk">Arnavutluk</option>
<option value="Aruba">Aruba</option>
<option value="Avustralya">Avustralya</option>
<option value="Avusturya">Avusturya</option>
<option value="Azerbaycan">Azerbaycan</option>
<option value="Bahama">Bahama</option>
<option value="Bahamas">Bahamas</option>
<option value="Bahreyn">Bahreyn</option>
<option value="Bangladeş">Bangladeş</option>
<option value="Barbados">Barbados</option>
<option value="Belçika">Belçika</option>
<option value="Belize">Belize</option>
<option value="Benin">Benin</option>
<option value="Beyaz Rusya">Beyaz Rusya</option>
<option value="Birleşik Arap Emirlikleri">Birleşik Arap Emirlikleri</option>
<option value="Bolivya">Bolivya</option>
<option value="Bosna Hersek">Bosna Hersek</option>
<option value="Brezilya">Brezilya</option>
<option value="Brunei">Brunei</option>
<option value="Bulgaristan">Bulgaristan</option>
<option value="Burma">Burma</option>
<option value="Cebelitarık">Cebelitarık</option>
<option value="Çek Cumhuriyeti">Çek Cumhuriyeti</option>
<option value="Çin">Çin</option>
<option value="Danimarka">Danimarka</option>
<option value="Dominik Cumhuriyeti">Dominik Cumhuriyeti</option>
<option value="Ekvator">Ekvator</option>
<option value="El Salvador">El Salvador</option>
<option value="Endonezya">Endonezya</option>
<option value="Eritre">Eritre</option>
<option value="Ermenistan">Ermenistan</option>
<option value="Estonya">Estonya</option>
<option value="Fas">Fas</option>
<option value="Fiji">Fiji</option>
<option value="Filipinler">Filipinler</option>
<option value="Finlandiya">Finlandiya</option>
<option value="Fransa">Fransa</option>
<option value="Fransız Polinezyası">Fransız Polinezyası</option>
<option value="Grenada">Grenada</option>
<option value="Guadalup">Guadalup</option>
<option value="Guam">Guam</option>
<option value="Guatemala">Guatemala</option>
<option value="Güney Afrika">Güney Afrika</option>
<option value="Gürcistan">Gürcistan</option>
<option value="Hırvatistan">Hırvatistan</option>
<option value="Hindistan">Hindistan</option>
<option value="Hollanda">Hollanda</option>
<option value="Hollanda Antilleri">Hollanda Antilleri</option>
<option value="Honduras">Honduras</option>
<option value="Hong Kong">Hong Kong</option>
<option value="İngiliz Virginia Adaları">İngiliz Virginia Adaları</option>
<option value="İngiltere">İngiltere</option>
<option value="İrlanda">İrlanda</option>
<option value="İspanya">İspanya</option>
<option value="İsrail">İsrail</option>
<option value="İsveç">İsveç</option>
<option value="İsviçre">İsviçre</option>
<option value="İtalya">İtalya</option>
<option value="İzlanda">İzlanda</option>
<option value="Jamaika">Jamaika</option>
<option value="Japonya">Japonya</option>
<option value="Kamboçya">Kamboçya</option>
<option value="Kanada">Kanada</option>
<option value="Katar">Katar</option>
<option value="Kayman Adaları">Kayman Adaları</option>
<option value="Kıbrıs">Kıbrıs</option>
<option value="Kolombiya">Kolombiya</option>
<option value="Kore">Kore</option>
<option value="Kosta Rika">Kosta Rika</option>
<option value="Kuveyt">Kuveyt</option>
<option value="Küba">Küba</option>
<option value="Letonya">Letonya</option>
<option value="Liechtenstein">Liechtenstein</option>
<option value="Litvanya">Litvanya</option>
<option value="Lübnan">Lübnan</option>
<option value="Lüksemburg">Lüksemburg</option>
<option value="Macaristan">Macaristan</option>
<option value="Makedonya">Makedonya</option>
<option value="Maldivler">Maldivler</option>
<option value="Malezya">Malezya</option>
<option value="Malta">Malta</option>
<option value="Mauritius">Mauritius</option>
<option value="Meksika">Meksika</option>
<option value="Mısır">Mısır</option>
<option value="Moldova">Moldova</option>
<option value="Monako">Monako</option>
<option value="Mozambik">Mozambik</option>
<option value="Nikaragua">Nikaragua</option>
<option value="Norveç">Norveç</option>
<option value="Özbekistan">Özbekistan</option>
<option value="Panama">Panama</option>
<option value="Paraguay">Paraguay</option>
<option value="Peru">Peru</option>
<option value="Polonya">Polonya</option>
<option value="Portekiz">Portekiz</option>
<option value="Porto Riko">Porto Riko</option>
<option value="Romanya">Romanya</option>
<option value="Rusya">Rusya</option>
<option value="Saint Kitts ve Nevis">Saint Kitts ve Nevis</option>
<option value="Saint Lucia">Saint Lucia</option>
<option value="San Marino">San Marino</option>
<option value="Senegal">Senegal</option>
<option value="Seyşel">Seyşel</option>
<option value="Singapur">Singapur</option>
<option value="Slovakya">Slovakya</option>
<option value="Slovenya">Slovenya</option>
<option value="Sri Lanka">Sri Lanka</option>
<option value="Suriye">Suriye</option>
<option value="Suudi Arabistan">Suudi Arabistan</option>
<option value="Şili">Şili</option>
<option value="Tayland">Tayland</option>
<option value="Tayvan">Tayvan</option>
<option value="Tunus">Tunus</option>
<option value="Turks ve Caicos Adaları">Turks ve Caicos Adaları</option>
<option value="Ukrayna">Ukrayna</option>
<option value="Umman">Umman</option>
<option value="Uruguay">Uruguay</option>
<option value="Ürdün">Ürdün</option>
<option value="Vanuatu">Vanuatu</option>
<option value="Venezuela">Venezuela</option>
<option value="Vietnam">Vietnam</option>
<option value="Yeni Zelanda">Yeni Zelanda</option>
										<option value="Yunanistan">Yunanistan</option></select>
                                    </div>
                                </div>
                            </div>
                            <?php $post_categories = wp_get_post_terms($postInfo->ID, 'category', array("fields" => "ids")); ?>
                            <div class="row border-bottom-here">
                                <div class="<?php echo (isset($post_categories[1]) ? 'col-md-6' : 'col-md-12'); ?> autoresize">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Ana Katagori </p>
                                        <select name="categories[]" data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="firstcategory" class="selectpicker relative">
                                            <option value="">Ana Kategori Seçiniz</option>
                                            <?php
                                                $parent_category = null;
                                                $categories = get_categories(array("hide_empty" => false, "parent" => 0));
                                                if (count($categories) > 0) {
                                                    foreach ($categories as $category_info) {
                                                        $selected = "";
                                                        if (in_array($category_info->cat_ID, $post_categories)) {
                                                            $parent_category_key = array_search($category_info->cat_ID, $post_categories);
                                                            if ($parent_category_key !== false) {
                                                                $parent_category = $post_categories[$parent_category_key];
                                                            }

                                                            $selected = "selected";
                                                        }
                                                        echo '<option ' . $selected . ' value="' . $category_info->cat_ID . '">' . $category_info->cat_name . '</option>';
                                                    }
                                                }
                                                ?>
                                        </select>
                                    </div>

                                </div>
                                <div class="col-md-6 autoresize <?php echo (isset($post_categories[1]) ? '' : 'd-none'); ?>">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Alt Katagori </p>
                                        <select name="categories[]" data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="subcategory" class="selectpicker relative">
                                            <option value="">Alt Kategori Seçiniz</option>
                                            <?php


                                                if (isset($parent_category)) :

                                                    $categories = get_categories(array("hide_empty" => false, "parent" => $parent_category));
                                                    $parent_category = null;
                                                    if (count($categories) > 0) {
                                                        foreach ($categories as $category_info) {
                                                            $selected = "";
                                                            if (in_array($category_info->cat_ID, $post_categories)) {
                                                                $parent_category_key = array_search($category_info->cat_ID, $post_categories);
                                                                if ($parent_category_key !== false) {
                                                                    $parent_category = $post_categories[$parent_category_key];
                                                                }

                                                                $selected = "selected";
                                                            }
                                                            echo '<option ' . $selected . ' value="' . $category_info->cat_ID . '">' . $category_info->cat_name . '</option>';
                                                        }
                                                    }
                                                endif; ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-6 autoresize <?php echo (isset($post_categories[2]) ? '' : 'd-none'); ?>">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Alt Katagori </p>
                                        <select name="categories[]" data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="lastcategory" class="selectpicker relative">
                                            <option value="">Alt Kategori Seçiniz</option>
                                            <?php

                                                if (isset($parent_category)) :

                                                    $categories = get_categories(array("hide_empty" => false, "parent" => $parent_category));
                                                    $parent_category = null;
                                                    if (count($categories) > 0) {
                                                        foreach ($categories as $category_info) {
                                                            $selected = "";
                                                            if (in_array($category_info->cat_ID, $post_categories)) {
                                                                $parent_category_key = array_search($category_info->cat_ID, $post_categories);
                                                                if ($parent_category_key !== false) {
                                                                    $parent_category = $post_categories[$parent_category_key];
                                                                }

                                                                $selected = "selected";
                                                            }
                                                            echo '<option ' . $selected . ' value="' . $category_info->cat_ID . '">' . $category_info->cat_name . '</option>';
                                                        }
                                                    }
                                                endif;
                                                ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="for-line mt-10 mb-50 pt-15"></div>
                            <h4 class="pembe fs-20 pb-30">Ürün Durumu Tanımlayın</h4>
                            <div class="row border-bottom-here">
                                <div class="col-md-6">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Ürün  Durumu </p>
                                        <select name="saksi_durumu" id="flowerpot-status" class="selectpicker relative">
                                            <option value="">Lütfen Ürün Durumu Seçin</option>
                                            <?php
                                                //$field = get_field_object( "saksi_durumu" );
                                                $fields = findCustomFieldsDefaultData("saksı durumu");
                                                $the_field = get_field("saksi_durumu", $postInfo->ID);

                                                if ($fields) {
                                                    foreach ($fields as $key => $val) {
                                                        echo '<option ' . ($the_field == $val ? 'selected' : '') . ' value="' . $key . '">' . $val . '</option>';
                                                    }
                                                }

                                                ?>
                                        </select>
                                    </div>
                                </div>
                                <?php $saksi_capi_cm = get_field("saksi_capi_cm", $postInfo->ID); ?>
                                <div class="col-md-6 flowerpotstatus <?php if (!$saksi_capi_cm) : echo 'd-none';
                                                                            endif; ?> flowerpotdiametercm">
                                    <div class="company-box">
                                        <p class="for-name"> Saksı Çapı (cm.) </p>
                                        <input class="company-input" id="flowerpot-diameter-cm" name="saksi_capi_cm" value="<?php echo $saksi_capi_cm; ?>" type="text" placeholder="Lütfen Saksı Çapı (cm.) Yazın">
                                    </div>
                                </div>

                                <?php $saksi_hacmi = get_field("saksi_hacmi", $postInfo->ID); ?>
                                <div class="col-md-6 flowerpotstatus <?php if (!$saksi_hacmi) : echo 'd-none';
                                                                            endif; ?>  flowerpotdiameterlt">
                                    <div class="company-box">
                                        <p class="for-name"> Saksı Hacmi (litre) </p>
                                        <input class="company-input" id="flowerpot-diameter-lt" name="saksi_hacmi" value="<?php echo $saksi_hacmi; ?>" type="text" placeholder="Lütfen Saksı Hacmi (litre) Yazın">
                                    </div>
                                </div>
                                <?php $ebatana = get_field("ebat", $postInfo->ID); ?>
                                <div class="col-md-6 flowerpotstatus <?php if (!$ebatana) : echo 'd-none';
                                                                            endif; ?> flowerpotdiameterebat">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Ebat (cm) </p>
                                        <select name="ebat" id="flowerpot-ebat" class="selectpicker relative">
                                            <option value="">Lütfen Ürün Ebat Seçin</option>
                                            <?php $ebatlar = '8 x 11 cm.\n9 x 11 cm.\n10 x 11 cm.\n10 x 20 cm.\n11 x 12 cm.\n11 x 13 cm.\n11 x 22 cm.\n12 x 12 cm.\n12 x 13 cm.\n13 x 27 cm.\n15 x 25 cm.\n15 x 28 cm.\n15 x 35 cm.\n17 x 30 cm.\n22 x 35 cm.\n22 x 40 cm.\n25 x 40 cm.\n25 x 50 cm.';
                                                $ebatlar = explode('\n', $ebatlar);


                                                foreach ($ebatlar as $ebat) {
                                                    echo '<option ' . ($ebatana == $ebat ? 'selected' : '') . ' >' . $ebat . '</option>';
                                                }

                                                ?>
                                        </select>
                                    </div>
                                </div>
                                <?php $sepet_hacmi_litre = get_field("sepet_hacmi_litre", $postInfo->ID); ?>
                                <div class="col-md-6 flowerpotstatus <?php if (!$sepet_hacmi_litre) : echo 'd-none';
                                                                            endif; ?> basketdiametercm">

                                    <div class="company-box">
                                        <p class="for-name"> Sepet Hacmi (cm.) </p>
                                        <input class="company-input" id="basket-diameter-cm" name="sepet_hacmi_litre" value="<?php echo $sepet_hacmi_litre; ?>" type="text" placeholder="Lütfen Saksı Çapı (cm.) Yazın">
                                    </div>
                                </div>

                            </div>
                            <div class="for-line mt-10 mb-50"></div>
                            <h4 class="pembe fs-20 pb-30">Ürün Adı Tanımlayın</h4>
                            <div class="row border-bottom-here">
                                <div class="col-md-6">

                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Latince Ad </p>
                                        <select required name="latince_isim" data-live-search="true" data-none-Results-Text="{0} şeklinde sonuç bulunamadı." id="latince_isim" class="selectpicker relative">
                                            <option value="">Lütfen Latince Ad Seçin</option>
                                            <?php
                                                //$field = get_field_object( "latince_isim", 128 );
                                                $fields = findCustomFieldsDefaultData("latince isim");
                                                if ($fields) {
                                                    $the_latince_isim = get_field("latince_isim", $postInfo->ID);
													foreach ($fields as $key => $val) {
                                                        $exName = explode('|||',$val);
														$latince = $exName[0];
														echo '<option ' . ($the_latince_isim == $latince ? 'selected' : '') . ' value="' . $val . '">' . $latince . '</option>';
                                                    }
                                                }
											?>
                                        </select>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="company-box">
                                        <p class="for-name"> Türkçe Ad</p>
                                        <input class="company-input" id="turkce_isim" disabled name="turkce_isim" value="<?php echo get_field("turkce_isim", $postInfo->ID); ?>" type="text" placeholder="Lütfen Türkçe Ad Yazın ">
                                    </div>
                                </div>
                            </div>
                            <div class="for-line mt-10 mb-50"></div>
                            <h4 class="pembe fs-20 pb-30">Ürün Boyutu Tanımlayın</h4>
                            <div class="row border-bottom-here">
                                <div class="col-md-6">
                                    <div class="company-box">
                                        <p class="for-name"> Bitki Boyu (cm.) </p>
                                        <input class="company-input" id="bitki_boyutu" name="bitki_boyutu" value="<?php echo get_field("bitki_boyutu", $postInfo->ID); ?>" type="text" placeholder="Lütfen Bitki Boyu Yazın">
                                    </div>
                                    <div class="company-box">
                                        <p class="for-name"> Bitki Çapı (cm.) </p>
                                        <input class="company-input" id="bitki_capi" name="bitki_capi" value="<?php echo get_field("bitki_capi", $postInfo->ID); ?>" type="number" placeholder="Bitki Çapı (cm.) Yazınız ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Gövde Çevresi - Kutur (cm.) </p>
                                        <select name="govde_cevresi" id="govde_cevresi" class="selectpicker relative">
                                            <option value="">Gövde Çevresi - Kutur (cm.) Seçiniz</option>
                                            <?php $govde_cevresi = '5 - 6 cm.\n6 - 8 cm.\n8 - 10 cm.\n10 - 12 cm.\n12 - 14 cm.\n14 - 16 cm.\n16 - 18 cm.\n18 - 20 cm.\n20 - 25 cm.\n25 - 30 cm.\n30 - 35 cm.\n35 - 40 cm.\n40 - 45 cm.\n45 - 50 cm.\n50 - 60 cm.\n60 - 70 cm.\n70 - 80 cm.';
                                                $govde_cevresi = explode('\n', $govde_cevresi);
                                                $the_govde_cevresi = get_field("govde_cevresi", $postInfo->ID);
                                                foreach ($govde_cevresi as $ebat) {
                                                    echo '<option ' . ($the_govde_cevresi == $ebat ? 'selected' : '') . ' >' . $ebat . '</option>';
                                                }

                                                ?>
                                        </select>
                                        </select>
                                    </div>
								<div class="company-box">
                                        <p class="for-name">Taç Yüksekliği(Saksı Hariç):</p>
                                        <input class="company-input" id="tac_yuksekligi" name="tac_yuksekligi" value="<?php echo get_field("tac_yuksekligi", $postInfo->ID); ?>" type="number" placeholder="Taç Yüksekliği(Saksı Hariç)">
                                    </div>
                                </div>
                            </div>
                            <div class="for-line mt-10 mb-50"></div>
                            <h4 class="pembe fs-20 pb-30">Ürün Stok Bilgisi Tanımlayın</h4>
                            <div class="row border-bottom-here">
                                <div class="col-md-6">
                                    <div class="company-box">
                                        <p class="for-name"> Stok Adet</p>
                                        <input class="company-input" id="stok" name="stok" value="<?php echo get_field("stok", $postInfo->ID); ?>" type="text" placeholder="Lütfen Stok Yazın ">
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Stok Birim </p>
                                        <select name="stok_birim" id="stok_birim" class="selectpicker relative">
                                            <option value="">Stok Birim Seçiniz</option>
                                            <?php $stok_birim = 'Adet\nKasa\nM2\nKg\nTorba-10kg\nTorba-25kg\nViyol';
                                                $stok_birim = explode('\n', $stok_birim);
                                                $the_stok_birim = get_field("stok_birim", $postInfo->ID);

                                                foreach ($stok_birim as $stok) {
                                                    echo '<option ' . ($the_stok_birim == $stok ? 'selected' : '') . ' >' . $stok . '</option>';
                                                }

                                                ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="for-line mt-10 mb-50"></div>
                            <h4 class="pembe fs-20 pb-30">Ürün Fiyat Bilgisi Tanımlayın</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="company-box">
                                        <p class="for-name"> Fiyat </p>
                                        <input class="company-input" id="urun_fiyat" value="<?php echo get_field("urun_fiyat", $postInfo->ID); ?>" name="urun_fiyat" type="text" placeholder="Lütfen Fiyat Yazın ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="company-box inline-block w-100">
                                        <p class="for-name"> Fiyat Birim </p>
                                        <select name="fiyat_birim" id="fiyat_birim" class="selectpicker relative">
                                            <option value="">Lütfen Fiyat Birim Seçiniz</option>
                                            <?php $fiyat_birim = 'Dolar\nTL\nEuro';
                                                $fiyat_birim = explode('\n', $fiyat_birim);
                                                $the_fiyat_birim = get_field("fiyat_birim", $postInfo->ID);

                                                foreach ($fiyat_birim as $fiyatbirm) {
                                                    echo '<option ' . ($the_fiyat_birim == $fiyatbirm ? 'selected' : '') . ' >' . $fiyatbirm . '</option>';
                                                }

                                                ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="company-box">
                                        <p class="for-name pb-0" style="margin-bottom:-16px"> Açıklama </p>
                                        <?php
                                            $settings = array('editor_class' => 'mt-25 down-textarea', 'textarea_rows' => 7, 'textarea_name' => 'aciklama', 'media_buttons' => false);
                                            wp_editor(get_field("aciklama", $postInfo->ID), "editpostaciklama", $settings);
                                            ?>
                                    </div>
                                </div>
                            </div>
                            <div class="for-line pt-15 mb-50"></div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h3 class="size"> <img src="<?php echo get_theme_file_uri("images/svg/red-exclamation.svg"); ?>" alt=""> Lütfen yüklediğiniz
                                        görseller kare formatı (Max: 1080x1080) uygun olsun</h3>
                                    <p class="input-info pt-03"> Ürün Fotoğrafları</p>
                                    <a class="file-upload-btn">
                                        <span>Dosya Seç</span>
                                        <input type="file" id="uploadImage" value="Choose a file" accept="image/*">
                                    </a>
                                    <input class="relative" id="imageUpload" type="file" multiple style="display:none;">
                                    <div class="relative" id="upload-image-wrapper">
                                        <?php
                                            $attachments = get_children(array(
                                                'post_type' => 'attachment',
                                                'numberposts' => -1,
                                                'post_mime_type' => 'image',
                                                'post_status' => 'inherit',
                                                'post_parent' => $postInfo->ID

                                            ));
                                            if ($attachments) :
                                                foreach ($attachments as $attachment) :
                                                    ?>
                                                <div class="upload-item" id="attachment<?php echo $attachment->ID; ?>">
                                                    <img src="<?php echo wp_get_attachment_url($attachment->ID) ?>">
                                                    <button type="button" class="attachdelete" data-id="<?php echo $attachment->ID; ?>"> <img src="<?php echo get_theme_file_uri("images/svg/close.svg"); ?>" alt=""> </button>
                                                </div>

                                        <?php endforeach;
                                            endif; ?>

                                    </div>

                                    <div class="crop-wrapper">

                                        <button class="rotateimg" type="button" data-deg="-90">Solda Döndür</button>
                                        <button class="rotateimg" type="button" data-deg="90">Sağa Döndür</button>
                                        <div id="crop-image"></div>
                                        <button class="urun-ekle-yesil js-crop-image-btn" type="button">Kaydet</button>
                                    </div>

                                </div>
                            </div>

                            <div class="row pb-50">
                                <div class="col-lg-2">
                                </div>
                                <div class="col-lg-4">
                                    <input class="urun-ekle-yesil button" name="post_status" value="Taslak Olarak Kaydet" type="submit" />
                                </div>
                                <div class="col-lg-4">
                                    <input class="urun-ekle-yesil button" name="post_status" value="Yayınla" type="submit" />
                                </div>
                                <div id="paragraph-2" class="pl-15">
                                    <div class="thanks-text pt-25" id="paragraphresponse">Teşekkürler ürününüz yüklenmiştir. </div>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>


<?php get_footer(); ?>