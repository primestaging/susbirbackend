<?php get_header(); 

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!is_user_logged_in()){
	wp_redirect( 'https://susbirportal.com/uyelere-ozel-sayfa/', 301 ); 
  exit;
}

 while ( have_posts() ) : the_post(); ?>
 <section>
    <div class="container">
        <div class="row">
            <div class="col-md-6 for-header-push">
                <div class="account-title-all">
                    <ul>
                        <li> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#">Alım - İstek Bilgileri</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>
<section id="all-urunler">
    <div class="container">
        <div class="row pb-50">
            <div class="col-md-6">
                <h3 class="all-h3"> <img class="mr-10" src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt="">Alım - İstek Bilgileri
                </h3>
            </div>
            <div class="col-md-6 text-right">
                <div class="right-all-button-urun-bilgilerim">
                    <a href="#iletisim">Mesaj Gönder</a>
                </div>
            </div>

        </div>
</section>

<section id="uye-firma">
    <div class="container">
        <div class="row">
            <div class="col-lg-2">
                <div class="img-white-box">
                    <img src="<?php $user_imagedata=get_field("user_logo","user_".$post->post_author); echo (isset($user_imagedata["url"]) ? $user_imagedata["url"]:'/default.jpg')?>" />
                </div>
            </div>
            <div class="col-lg-10">
                <div class="member-box">
                    <h2 class="mb-15"><?php the_field('user_full_name',"user_".$post->post_author);?></h2>
                    <p class="first mb-15"><?php the_field('user_title',"user_".$post->post_author);?></p>
                    <p class="second"> <span> Tarih:</span> <?php echo get_the_date('d-m-Y');?> 
                    <!-- <span class="pl-30"> Belediye Tipi:</span> <?php the_field("municipality_type");?></p> -->
                </div>
            </div>
            <div class="col-md-12 pt-30 mt-17">
                <div class="uye-firma-information">
                    <h4>Açıklama</h4>
                    <p><?php the_content();?></p>
                </div>
                <?php
				 $attachments = get_posts( array(
					'post_type' => 'attachment',
					'posts_per_page' => -1,
					'post_status'    => 'any',
					'post_parent' => $post->ID
				) );
				
				
				
				if ( $attachments ):
					echo '<div class="uye-firma-information">
                    <h4>Dosyalar</h4>';
					foreach ( $attachments as $attachment ) :
						//$thumbimg = wp_get_attachment_image_src( $attachment->ID, 'full', true );
						$thumbimg = wp_get_attachment_url( $attachment->ID);
						?>
						<p class="atac-after relative">
							<?php echo '<img style=" cursor: pointer; padding-right:5px; position: relative; bottom:3px;" src="'. get_theme_file_uri('images/svg/green-atac.svg') .'" alt="">' ?>
							<a target="_blank" class="gri" href="<?php echo $thumbimg;?>"><?php echo $attachment->post_title;?></a>
						</p>
						<?php
					endforeach;
					echo '</div>';
				endif;
			
				
				?>
				
                    
                
                <div class="uye-firma-information">
                    <h4>Yetkili</h4>
                    <p class="person"><?php the_field('authorized_officer',"user_".$post->post_author);?></p>
                    <p class="atac-after relative pointer">
						<img style=" cursor: pointer; padding-right:5px; position: relative; bottom:3px;" src="<?php echo get_theme_file_uri('images/svg/green-message.svg'); ?>" alt=""> 
						<a class="gri" href="mailto:<?php the_field('authorized_officer_email',"user_".$post->post_author);?>">
							<?php the_field('authorized_officer_email',"user_".$post->post_author);?>
						</a>
                    </p>
                </div>
				
				<?php
                    $eskiAlimIstek = get_posts(array("author"=>$post->post_author,"post_status"=>"publish","post_type"=>"alimistek"));
                    // ,"post__not_in"=>array($post->ID) bulunduğun sayfadaki gösterilmesin
					if(count($eskiAlimIstek)>0):
					
				?>
                <div class="uye-firma-information border-none">
                    <h4>Alım - İstek Geçmişi</h4>
                    <div class="pl-20">
						<?php 
							$pclass = "";
						foreach($eskiAlimIstek as $alimistek):?>
                        <p class="person <?php echo $pclass;?> circle-here relative"> 
						<b class="siyah"> Tarih:</b> <?php echo get_the_date('d-m-y',$alimistek->ID);?></p>
                        <p class="relative semibold"> <?php the_field('user_full_name',"user_".$alimistek->post_author);?></p>
                        <p class="info line-here relative"><?php echo strip_tags($alimistek->post_content);?> </p>
                        <div class="for-border-solid"></div>
						<?php $pclass = "mt-20"; endforeach;?>
                        
                    </div>
                    <div class="for-line pt-20"></div>
                </div>
				
				<?php endif;?>
            </div>
        </div>
    </div>
</section>

<div class="container sayfam-page"  id="iletisim">
    <div class="row">
        <div class="col-md-6">
            <div class="contact-sayfam pt-10">
                <h3 class="kucuk-pembe-yazi">Yetkili</h3>
                <p class="title-down mb-20"><?php the_field('authorized_officer',"user_".$post->post_author);?></p>
                <div class="row">
					<div id="istek-bilgileri-form-cevap"></div>
					<div id="paragraph">
						<div class="thanks-text pt-25" id="paragraphmsg">Teşekkürler mesajınız gönderildi. </div>
					</div>
                    <div class="col-md-12">
                        <form id="istek-bilgileri-formx" method="POST">
							<input type="hidden" name="action" value="profilemessage"/>
							<input type="hidden" name="receiver" value="<?php echo $post->post_author;?>"/>
                            <ul>
                                <li class="mb-20">
                                    <p class="info">Konu</p>
                                    <input class="company-input fs-13" type="text" name="subject" id="subject" value="<?php the_title();?>" placeholder="Lütfen Konu Yazın" required="required">
                                </li>
                                <li>
                                    <div class="company-box mb-05">
                                        <p class="flor-name"> Mesajınız </p>
                                        <textarea class="mt-05 down-textarea" name="message" id="message" required rows="7" placeholder="Lütfen Mesaj Yazın"></textarea>
                                    </div>
                                </li>
                            </ul>
                            <div class="col-md-12 pt-15 pl-0">
                                <div class="squaredThree">
                                    <input type="checkbox" name="optionsRadios" required id="checkOther" name = "checkOther" value="1">
                                    <label for="checkOther"></label>
                                </div>
                                <a href="#" class="sozlesme-metni-2 pl-0 inline-block sozlesme-metni ml-0"> Ticari Elektronik İletiler Bilgilendirme Metni’ni okuduğunuzu ve kabul
                                    <br> ettiğinizi onaylıyorsunuz. </a>
                                <div class="clearfix"></div>
                                <button class="mesaj-gonder button button1 mt-15 pointer" type="submit" id="btngonder">Mesaj Gönder</button>
                                
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
endwhile;
get_footer();
?>