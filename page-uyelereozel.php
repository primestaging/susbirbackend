<?php  /* Template Name: Üyelere özel Sayfa */

get_header(); ?>

<section>
    <div class="container">
        <div class="row">
            <div class="col-md-6  for-header-push">
                <div class="account-title-all">
                    <ul>
                        <li> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#">Üyelere Özel Sayfa</a></li>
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
                <h3 class="all-h3"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> Üyelere Özel Sayfa</h3>
            </div>
            <div class="col-md-6 p-0 text-right p-0">
            </div>

        </div>
</section>
<section id="green-tik">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center page-content-padding">
                <div class="member-page-desc">Bu sayfa üyelere özeldir lütfen <span class="member-page-bold-text">Üye Girişi Yapınız</span> veya <span class="member-page-bold-text">Üye Olunuz</span></div>
                <div class="center-button-wrapper">
                    <a class="mesaj-gonder mt-20 none-underline" href="<?php echo site_url(); ?>/login">Üye Girişi Yap</a>
                    <a class="mesaj-gonder mt-20 none-underline" href="<?php echo site_url(); ?>/uyelik-tipleri">Üye Ol</a>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>





<?php get_footer(); ?>