<?php /* Template Name: Parolamı Unuttum SMS  */
if(is_user_logged_in()){
	header("location: ".site_url());
	exit;
}
get_header(); ?>



<section>
    <div class="container">
        <div class="row for-header-push">
            <div class="col-md-6">
                <div class="account-title-all pt-26">
                    <ul>
                        <li class="list-responsive"> <a href="<?php echo home_url();?>"> Anasayfa</a></li>
                        <li class="list-responsive"> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li class="list-responsive"> <a class="active" href="#"> Parola Sıfırla</a></li>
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
                <h3 class="all-h3 md-center mb-33"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg');?>" alt=""> Parola Sıfırla </h3>
            </div>
            <div class="col-md-6 text-right"> </div>

        </div>
        <section>
            <form id="paroladegistir" method="post" action="<?php echo admin_url( 'admin-ajax.php' ); ?>">
				<input type="hidden" name="action" value="resetpasswordsms" />
                <div class="entry-make">
                <div class="uyari-bildiri mb-36 mt-05 relative">
                Parola sıfırlama kodunu almak için üyeliğinizin kayıtlı olduğu telefon numarasını giriniz.

                    </div>
                        <div class="company-box">
                            <p class="for-name"> Telefon Numarası </p>
                            <input class="company-input" type="text" onkeypress='return event.charCode>= 48 &&event.charCode<= 57' name="tel" id="tel" placeholder="5XX1234567" maxlength="10" required>
                            <p class="for-gsm">*GSM no başında 0 olmadan 10 haneli olarak girilmelidir. ÖR: 5XX1234567</p>
                        </div>

                        <div class="row">
                                <div class="clearfix"></div>
                                <button class="mesaj-gonder mt-14 mb-150 m-auto none-underline" type="submit">Kod Gönder</button>
                        </div>
                
                </div>
                
	    <?php wp_nonce_field( 'destek_nonce', 'destek_nonce' ); ?>
            </form>
        </section>
    </div>
</section>




<?php get_footer(); ?>