<?php  /* Template Name: MEsajlarım  */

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
get_header(); 

	
	$subPage = getSubPages();
	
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
            <div class="col-lg-9 pt-10 sidebar-content">
                <div class="all-title extra-size">
                    <h3 class="inline-block semibold pb-20 fs-25">Mesajlarım</h3>
                    <div class="button-wrapper right button-mother">
                        <a href="<?php echo (isset($subPage[0]->ID) ? get_permalink($subPage[0]->ID):'')?>">Mesaj Gönder</a>
                    </div>
                    <div class="clearfix"></div>
                </div>
				<div class="loading style-2" id="loading" style="display:none">
					<div class="loading-wheel"></div>
				</div>
                <div class="accordion" id="hizmetListesi">
                    <div class="service-aside-menu-2" id="mesaj-gonder-al">
                        <div class="service-menu-header-2 tab-scroll-bar" id="headingOne">
                            <h2 class="mb-0 fs-18 tabs-wrapper">
                                <div class="pointer-2 tab-link inline-block pembe first-title img-text-content-2 toggledBorder-2" data-ranking="1" id="togglePointer1" data-toggle="collapse" data-target="#incoming-message-area" aria-expanded="true" aria-controls="incoming-message-area">
                                    <a href="#" class="gelen-kutusu-3 inline-block">
                                        Gelen Kutusu
                                    </a>
                                </div>
                                <div class="pointer-2  tab-link pr-r-05 inline-block collapsed img-text-content-2" data-ranking="2" id="togglePointer2" data-toggle="collapse" data-target="#send-message-area" aria-expanded="false" aria-controls="send-message-area">
                                    <a href="#" class="gelen-kutusu-3 inline-block">
                                        Gönderilen Kutusu
                                    </a>
                                </div>
                            </h2>
                        </div>
                        <div id="incoming-message-area" class="horizantal-detay-2 pt-10 mb-50 collapse show" aria-labelledby="headingOne" data-parent="#hizmetListesi" style="">
                            <div class="incoming-message-list message-list">
							<?php 
							
								
								
								$args = array(
									'numberposts'	=> 20,
									'post_type'		=> 'messages',
									'meta_query'	=> array(
										'relation'		=> 'AND',
										array(
											'key'	 	=> 'receiver',
											'value'	  	=> array($author_id),
											'compare' 	=> 'IN',
										),
										array(
											'key'	  	=> 'parent_message',
											'value'	  	=> 0,
											'compare' 	=> '=',
										),
									),
								);


//parent_message

							// query
							$the_query = new WP_Query( $args );
                           // print_r($the_query->have_posts());
							?>
							<?php if( $the_query->have_posts() ): ?>
								<?php while( $the_query->have_posts() ) : $the_query->the_post(); 
									$sender_id = get_field("sender")['ID'];
									$receiver_id = get_field("receiver")['ID'];
									$yanitla = true;
								
								?>
									<div id="message<?php echo $post->ID;?>" class="incoming-message-list__item message-item <?php echo (get_field("readed") ? '' : 'gri-bg') ?>">
										<?php if($sender_id):?>
										<p class="title"><?php echo get_field('user_full_name', "user_".get_field("sender")["ID"] );?></p>
										<?php else:?>
										<p class="title">Ziyaretçi : <?php echo get_field('adsoyad' );?></p>
										<?php $yanitla = false; endif;?>
										
										<p class="title">Konu: <?php the_field("konu");?></p>
										<p class="history"><?php echo get_the_date("d.m.Y"); ?></p>
										<?php if($yanitla==false):?>
											<p class="info"> Telefon : <?php the_field("telefon_numarasi");?> | E-Posta : <?php the_field("eposta");?></p>
										<?php endif;?>
										<p class="info"><?php the_field("message");?></p>
										
										<?php if($yanitla):?><a class="answer" href="#answerform<?php echo $post->ID;?>" data-id="<?php echo $post->ID;?>">Yanıtla</a><?php endif;?>
										<?php if($receiver_id == $author_id): ?> <?php if(!get_field("readed")): ?> <?php  if($yanitla): echo '| '; endif;?>  <a class="markasread" data-id="<?php echo $post->ID;?>"> Okundu Say</a><?php endif; endif;?>
										<?php
											if($attachment=get_field("attachments")){
												echo '<a class="message-item__file" href="'.$attachment["url"].'" target="_blank" download="download">'.$attachment["filename"].'</a>';
											}
										?>
										
										<?php
										 $childMessages = get_posts(array(
																	'post_type'		=> 'messages',
																	'numberposts'	=> -1,
																	'post_status'		=> 'publish',
																	'orderby'          => 'date',
																	'order'            => 'ASC',
																	'meta_query'	=> array(
																		'relation'		=> 'AND',
																		array(
																			'key'	  	=> 'parent_message',
																			'value'	  	=> $post->ID,
																			'compare' 	=> '=',
																		),
																	)
																)
															);
										 
										 if(count($childMessages)>0):
										 
										 foreach($childMessages as $childMessage):
											$postAuthor = get_field("receiver","post_".$childMessage->ID);
											$sender_id = get_field("sender","post_".$childMessage->ID)['ID'];
											$receiver_id = get_field("receiver","post_".$childMessage->ID)['ID'];
										
										?>
										
										<div id="message<?php echo $childMessage->ID;?>" class="message-item__answer <?php echo ((get_field("readed","post_".$childMessage->ID) or $receiver_id != $author_id) ? 'white-bg' : 'gri-bg') ?>">
											<p class="title"><?php echo get_field('user_full_name', "user_".$childMessage->post_author );?></p>
											<p class="history"><?php echo get_the_date('d-m-Y',$childMessage->ID);?></p>
											<p class="info"><?php echo get_field('message', "post_".$childMessage->ID );?></p>
											<?php if($yanitla):?><a class="answer" href="#answerform<?php echo $post->ID;?>" data-id="<?php echo $post->ID;?>">Yanıtla</a><?php endif;?>
											<?php if($receiver_id == $author_id): if($yanitla): echo '| '; endif;?>  <a class="markasread" data-id="<?php echo $childMessage->ID;?>">Okundu Say</a><?php endif;?>
											<?php
												
												if($attachment=get_field("attachments",$childMessage->ID)){
													echo '<a class="message-item__file" href="'.$attachment["url"].'" target="_blank" download="download">'.$attachment["filename"].'</a>';
												}
											?>
										</div>
										<?php endforeach; endif;?>
										
										<div class="message-write-box pl-30" style="display:none;" id="answerform<?php echo $post->ID;?>">
											<form class="message-answer" id="answerformdata<?php echo $post->ID;?>" enctype="multipart/form-data">
												<p class="info" id="answerformdata<?php echo $post->ID;?>status"></p>
												<input type="hidden" name="action" value="answermessage" />
												<input type="hidden" name="parent_id" value="<?php echo $post->ID;?>" />
												<input type="hidden" name="receiver_id" value="<?php echo get_field("sender")['ID'];?>" />
												<p class="message-write-box__title" style="margin-bottom:-16px"> Mesajınız </p>
												<textarea class="mt-25 message-write-box__textarea" name="message" rows="7" placeholder="Lütfen Mesaj Yazın"></textarea>
												<div class="message-write-box__button-wrapper pt-20">
                                                <div class="col-md-8 message-write-button-wrapper">														<input class="urun-ekle real-file-area" type="file" hidden="hidden" name="file">                                										<button class="file-upload-btn urun-ekle-mesaj message-write-box__button-wrapper--item custom-button-area" type="button">Dosya Seç</button><span class="custom-text-area" style="padding-left:10px"></span>													</div>
													<button data-sendform="answerformdata<?php echo $post->ID;?>" class="gönder message-write-box__button-wrapper--item sendbutton"> Gönder</a>
												</div>
											</form>
											<div class="clearfix"></div>
										</div>
										
										
									</div>
								<?php endwhile; ?>
                                <?php else: ?>
                                                <p>Hiç Gelen Mesajınız Bulunmamaktadır.</p>
                                            <?php endif; ?>

							<?php wp_reset_query();?>
                                
                            </div>
                        </div>
                        <div id="send-message-area" class="horizantal-detay-2 pt-10 mb-50 collapse" aria-labelledby="headingTwo" data-parent="#hizmetListesi" style="">
                            <div class="send-message-list message-list">
							
								<?php 

								$args = array(
									'numberposts'	=> 10,
									//'author'        =>  $current_user->ID,  
									'post_type'		=> 'messages',
									'meta_key'		=> 'receiver',//sender
									'meta_value'	=> $author_id,
									'post_parent'	=> 0,
								);
								
								
								$args = array(
									'numberposts'	=> 10,
									'post_type'		=> 'messages',
									'meta_query'	=> array(
										'relation'		=> 'AND',
										array(
											'key'	 	=> 'sender',
											'value'	  	=> array($author_id),
											'compare' 	=> 'IN',
										),
										array(
											'key'	  	=> 'parent_message',
											'value'	  	=> 0,
											'compare' 	=> '=',
										),
									),
								);


//parent_message

							// query
							$the_query = new WP_Query( $args );

							?>
							<?php if( $the_query->have_posts() ): ?>
								<?php while( $the_query->have_posts() ) : $the_query->the_post(); 
									$receiver_id = get_field("receiver")['ID'];
									
									
								
								?>
									<div class="send-message-list__item message-item <?php echo (get_field("readed") ? '' : 'gri-bg') ?>">
									
										<p class="title"><?php echo get_field('user_full_name', "user_".$receiver_id);?></p>
										<p class="title"><?php the_title();?></p>
										<p class="history"><?php echo get_the_date("d.m.Y"); ?></p>
										<p class="info"><?php the_field("message");?></p>
										<a class="answer" href="#answerform<?php echo $post->ID;?>" data-id="<?php echo $post->ID;?>">Yanıtla</a>
										<?php
											if($attachment=get_field("attachments")){
												echo '<a class="message-item__file" href="'.$attachment["url"].'" target="_blank" download="download">'.$attachment["filename"].'</a>';
											}
										?>
										
										<?php
										 $childMessages = get_posts(array(
																	'numberposts'	=> -1,
																	'post_type'		=> 'messages',
																	'post_status'		=> 'publish',
																	'orderby'          => 'date',
																	'order'            => 'ASC',
																	'meta_query'	=> array(
																		'relation'		=> 'AND',
																		array(
																			'key'	  	=> 'parent_message',
																			'value'	  	=> $post->ID,
																			'compare' 	=> '=',
																		),
																	)
																)
															);
										 if(count($childMessages)>0):
										 foreach($childMessages as $childMessage):
										$postAuthor = get_field("sender","post_".$childMessage->ID);
										?>
										
										<div class="message-item__answer">
											<p class="title"><?php echo get_field('user_full_name', "user_".$childMessage->post_author );?></p>
											<p class="history"><?php echo get_the_date('d-m-Y',$childMessage->ID);?></p>
											<p class="info"><?php echo get_field('message', "post_".$childMessage->ID );?></p>
											<a class="answer" href="#answerform<?php echo $post->ID;?>" data-id="<?php echo $post->ID;?>">Yanıtla</a>
											<?php
												
												if($attachment=get_field("attachments",$childMessage->ID)){
													echo '<a class="message-item__file" href="'.$attachment["url"].'" target="_blank" download="download">'.$attachment["filename"].'</a>';
												}
											?>
										</div>
										<?php endforeach; endif;?>
										
										<div class="message-write-box pl-30 gri-bg" style="display:none;" id="answerform<?php echo $post->ID;?>">
											<form class="message-answer" id="answerformdata<?php echo $post->ID;?>" enctype="multipart/form-data">
												<p class="info" id="answerformdata<?php echo $post->ID;?>status"></p>
												<input type="hidden" name="action" value="answermessage" />
												<input type="hidden" name="parent_id" value="<?php echo $post->ID;?>" />
												<input type="hidden" name="receiver_id" value="<?php echo $sender_id;?>" />
												<p class="message-write-box__title" style="margin-bottom:-16px"> Mesajınız </p>
												<textarea class="mt-25 message-write-box__textarea" name="message" rows="7" placeholder="Lütfen Mesaj Yazın"></textarea>
												<div class="message-write-box__button-wrapper pt-20">
                                                <div class="col-md-8 message-write-button-wrapper">														<input class="urun-ekle real-file-area" type="file" hidden="hidden"  name="file">                                										<button class="file-upload-btn urun-ekle-mesaj message-write-box__button-wrapper--item custom-button-area" type="button">Dosya Seç</button><span class="custom-text-area" style="padding-left:10px"></span>													</div>
													<button data-sendform="answerformdata<?php echo $post->ID;?>" class="gönder message-write-box__button-wrapper--item sendbutton"> Gönder</a>
												</div>
											</form>
											<div class="clearfix"></div>
										</div>
										
										
									</div>
								<?php endwhile; ?>
                                            <?php else: ?>
                                                <p>Hiç Gönderilen Mesajınız Bulunmamaktadır.</p>
                                            <?php endif; ?>

							<?php wp_reset_query();?>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
