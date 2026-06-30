<?php  /* Template Name: Login */ 
if(is_user_logged_in()){
	header("location: ".site_url());
	exit;
}
get_header(); 
?>

<section>
    <div class="container">
        <div class="row">
            <div class="col-md-6  for-header-push">
                <div class="account-title-all">
                    <ul>
                        <li> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#">Giriş Yap </a></li>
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
            <div class="col-md-6 text-left" style="position: relative; top: 10px;">
                <h3 class="all-h3"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Giriş Yap</h3>
            </div>
            <div class="col-md-6 p-0 text-right p-0">
            </div>

        </div>
    </div>
</section>
<section id="green-tik">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
			<?php
			$action  = (isset($_GET["action"]) ? $_GET['action']:'');
			if($action=="lostpassword"):
			
			?>
			
			    <form id="login-form" method="POST" action="<?php echo home_url("wp-login.php");?>">
                    <div class="entry-make">
                        <h2>Parola Sıfırlama Merkezi</h2>
                        <p class="text pb-25">
                            Parola Sıfırlamak için Lütfen E-Posta Hesabınızı Giriniz
                        </p>
						
						</div>
						
				</form>
			
			
			<?php
				else:
			?>
			
			    <form id="login-form" method="POST" action="<?php echo home_url("wp-login.php");?>">
                    <div class="entry-make">
                        <h2>Hoşgeldiniz</h2>
						<?php
						
							$login  = (isset($_GET["login"]) ? $_GET['login']:'');
							if ( $login === "disabled" ) {
							  echo '<p class="text pb-25"><strong>Hata:</strong> Üyeliğiniz Askıdadır Lütfen Destek Kısmından İletişime Geçiniz.</p>';
							} elseif ( $login === "failed" ) {
							  echo '<p class="text pb-25"><strong>Hata:</strong> Parola Veya Kullanıcı Adı Hatalı.</p>';
							} elseif ( $login === "empty" ) {
							  echo '<p class="text pb-25"><strong>Hata:</strong> Kullanıcı Adı Veya Parolanız Boş.</p>';
							} elseif ( $login === "false" ) {
							  echo '<p class="text pb-25">Çıkış Yaptınız.</p>';
							}
						?>
                        <div class="company-box">
                            <p class="for-name text-left"> E-Posta veya Kullanıcı Adı</p>
                            <input class="company-input" name="log" id="email" type="text" placeholder="E-Posta veya Kullanıcı Adı Yazınız" required="required">
                        </div>
                        <div class="company-box mb-20">
                            <p class="for-name text-left"> Parola </p>
                            <input class="company-input" type="password" name="pwd" id="password" placeholder="Parolanızı Yazınz" required="required">
                        </div>
                        <div class="row">
                            <div class="col-md-6  text-left half-content">
                                <div class="squaredThree">
                                    <input type="checkbox" name="rememberme" id="rememberme" value="forever">
                                    <label for="rememberme"></label>
                                </div>
                                <a href="#" class="inline-block ml-0"> <a class="beni-hatirla pl-0 p-relative-r-5"> Beni Hatırla</a> </a>
                            </div>
                            <div class="col-md-6 text-right half-content">
                                <a href="<?php echo site_url(); ?>/parolami-unuttum" class="sifremi-unuttum"> <u> Parolamı Unuttum? </u> </a>
                            </div>
                            <div class="clearfix"></div>
                            <button type="submit" name="wp-submit" class="mesaj-gonder mt-14 mb-150 m-auto none-underline">Giriş Yap</button>
                        </div>
                    </div>
					<input type="hidden" name="redirect_to" value="<?php echo site_url();?>" />
                </form>
			<?php endif;?>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>