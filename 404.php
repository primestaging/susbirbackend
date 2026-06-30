<?php 
get_header(); ?>



<section>
    <div class="container">
        <div class="row">
            <div class="col-md-6  for-header-push">
                <div class="account-title-all">
                    <ul>
                        <li> <a href="<?php echo site_url(); ?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#">404 Sayfa Bulunamadı </a></li>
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
                <h3 class="all-h3"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg'); ?>" alt=""> 404 Sayfa Bulunamadı</h3>
            </div>
            <div class="col-md-6 p-0 text-right p-0">
            </div>

        </div>
</section>
<section id="green-tik">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center page-content-padding">
                <div class="error-page-title">404</div>
                <div class="error-page-subtitle">Sayfa Bulunamadı</div>
                <a class="mesaj-gonder mt-14 mb-150 m-auto none-underline" href="<?php echo site_url(); ?>">Anasayfa'ya Dön</a>
            </div>
        </div>
    </div>
    </div>
</section>

<?php 
get_footer(); ?>


