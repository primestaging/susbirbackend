<?php  /* Template Name: Reklam */
get_header(); ?>



<section>
    <div class="container">
        <div class="row for-header-push">
            <div class="col-md-6">
                <div class="account-title-all pt-26">
                    <ul>
                        <li class="list-responsive"> <a href="<?php echo home_url();?>"> Anasayfa</a></li>
                        <li class="list-responsive"> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li class="list-responsive"> <a class="active" href="#"> Reklam Verin</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>
<div class="loading style-2" id="loading" style="display:none">
					<div class="loading-wheel"></div>
				</div>
<section id="all-urunler" class="pt-30">
    <div class="container content">
        <div class="row">
            <div class="col-md-6 text-left">
                <h3 class="all-h3 md-center mb-33"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg');?>" alt=""> Reklam Verin </h3>
                <div class="uyari-bildiri mb-36 mt-05 relative">
                Reklam verme şartları ile ilgili SÜSBİR ile iletişime geçebilirsiniz.


                    </div>
            </div>
            <div class="col-md-6 text-right"> </div>

        </div>
        <section>
            <form id="reklam-verme-formu" class="destek" method="post" novalidate="novalidate" action="<?php echo admin_url( 'admin-ajax.php' ); ?>">
                <div class="row">
                    <div class="col-md-6">
                        <div class="company-box">
                            <p class="for-name"> Ad Soyad </p>
                            <input class="company-input onuc-phaceholder" id="name" name="name" type="text" placeholder="Lütfen Ad Soyad Yazın">
                        </div>
                        <div class="company-box">
                            <p class="for-name"> Telefon Numarası </p>
                            <input class="company-input" type="text" name="tel" id="tel" placeholder="(___) ___ __ __">
                        </div>

                        <div class="company-box" style="margin-bottom:5px !important;">
                            <p class="for-name"> Mesajınız </p>
                            <textarea class="mt-05 down-textarea" name="message" id="message" rows="7" placeholder="Lütfen Mesaj Yazın"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-12 pt-15">
                                <div class="squaredThree">
                                <input type="checkbox" name="optionsKVKK" id="checkKVKK" checked required>
                                <label for="checkKVKK"></label>
                                </div>
                                <a class="sozlesme-metni-2 pl-0" target="_blank" href="https://susbirportal.com/kisisel-veri-acik-riza-metni"><strong>Kişisel Veri Açık Rıza Metni</strong></a>'ni okudum ve onaylıyorum
                                <div class="clearfix"></div>
                                <div class="squaredThree">
                                    <input type="checkbox" name="optionsRadios" id="checkOther" value="other" checked>
                                    <label for="checkOther"></label>
                                </div>
                                Süs Bitkileri Üreticileri Alt Birliği (SÜSBİR) ile ilgili olarak yapılacak tüm <br/>bilgilendirme ve memnuniyet anketlerinden haberdar olmayı kabul<br/> ediyorum
                                <div class="clearfix"></div>
                                <button class="mesaj-gonder button button1 mt-15 pointer" type="submit">Mesaj Gönder</button>
                                <div id="paragraph">
                                    <div class="thanks-text pt-25">Teşekkürler mesajınız tarafımıza gönderildi. En kısa sürede dönüş sağlanacaktır. </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-right">
                        <img class="blue-man" src="<?php echo get_theme_file_uri('images/svg/blue-man.svg');?>" alt="">
                    </div>
                </div>
                <input type="hidden" name="action" value="reklam">
	    <?php wp_nonce_field( 'destek_nonce', 'destek_nonce' ); ?>
            </form>
        </section>
    </div>
</section>




<?php get_footer(); ?>