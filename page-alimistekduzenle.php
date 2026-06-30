<?php  /* Template Name: Alım İstek Düzenle  */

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
            <div class="col-md-8 sidebar-content">
                <div class="all-title pt-50">
                    <h3 class="inline-block semibold pb-40 fs-25">Alım - İstek Düzenleme</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="contact-sayfam">
                    <div id="yeni-alim-istek-formu-cevap"></div>
                    <div class="loading style-2" id="loading" style="display:none">
                        <div class="loading-wheel"></div>
                    </div>
                    <form id="yeni-alim-istek-formu" enctype="multipart/form-data" method="post">
                        <input type="hidden" name="action" value="alimistekolustur" />
                        <input type="hidden" name="duzenle" value="true" />
						<input type="hidden" name="postID" value="<?php echo $postInfo->ID;?>" />
                        <div class="row">
                            <div class="col-md-12 sayfam-page">
                                <ul>
                                    <li class="mb-15">
                                        <p class="info semibold">Konu</p>
                                        <input class="company-input" type="text" name="subject" id="subject" value="<?php echo get_the_title($postInfo->ID) ?>" placeholder="Lütfen Konu Yazın" required="required">
                                    </li>
                                </ul>

                                <ul>
                                    <li class="mb-15">
                                        <p class="info semibold">Kısaca Açıklama</p>
                                        <input class="company-input" type="text" name="excerpt" id="excerpt" value="<?php echo get_field("kisa_aciklama", $postInfo->ID); ?>" placeholder="Bir kaç kelime ile açıklayın" required="required">
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-12 sayfam-page pt-15">
                                <p class="info">Detaylı Bilgiler</p>
                                    <textarea name="message" id="message" rows="7" placeholder="Lutfen konuyu yazın"><?php $icerik = get_post_field('post_content', $postInfo->ID); 
                                    $icerik = str_replace('<div id="tap-translate"></div>', "", $icerik);
                                    echo $icerik;
                                    ?></textarea>
                            </div>
							<div class="row">
                                <div class="col-md-12">
                                    
									<div class="relative" id="upload-image-wrapper">
                                        <?php
                                            $attachments = get_children(array(
                                                'post_type' => 'attachment',
                                                'numberposts' => -1,
                                                'post_status' => 'inherit',
                                                'post_parent' => $postInfo->ID

                                            ));
                                            if ($attachments) :
                                                foreach ($attachments as $attachment) :
													
                                                    ?>
                                                <div class="upload-item" id="attachment<?php echo $attachment->ID; ?>">
                                                    
													<?php 
														if(strpos($attachment->post_mime_type,"image")!==false):?>
													<img src="<?php echo wp_get_attachment_url($attachment->ID) ?>">	
													<?php else:
													$fullsize_path = wp_get_attachment_url( $attachment->ID);
													?>
													<span><a href="<?php echo $fullsize_path;?>" target="blank"><?php echo basename($fullsize_path);?></a></span>
													<?php endif;?>
													<button type="button" class="attachdelete" data-id="<?php echo $attachment->ID; ?>"> 
														<img src="<?php echo get_theme_file_uri("images/svg/close.svg"); ?>" alt=""> 
													</button>
                                                </div>

                                        <?php endforeach;
                                            endif; ?>

                                    </div>


                                </div>
                            </div>
                            <div class="col-md-12  pt-11">

                                <input class="relative urun-ekle btn btn-small" type="file" multiple name="file[]">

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