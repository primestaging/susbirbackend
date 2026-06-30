<?php  /* Template Name: Üyelik Tipleri */
get_header(); ?>
<section>
    <div class="container">
        <div class="row">
            <div class="col-md-6 for-header-push">
                <div class="account-title-all">
                    <ul>
                        <li> <a href="<?php echo home_url();?>"> Anasayfa</a></li>
                        <li> <a href="#" style="cursor: auto !important;"> > </a> </li>
                        <li> <a class="active" href="#">Başvuru Tipini Seçin </a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>

<section id="all-urunler">
    <div class="container">
        <div class="row pb-20">
            <div class="col-md-6 text-left">
                <h3 class="all-h3"> <img src="<?php echo get_theme_file_uri('images/svg/pink-right.svg');?>" alt=""> Başvuru Tipini Seçin</h3>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>

<section id="üyelik">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="uyari-bildiri mb-36 mt-05 relative">
                    Lütfen Kuruluşunuza Uygun Üyelik Tipini Seçiniz.
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="accordion" id="hizmetListesi">
                    <div class="service-aside-menu-2">
                        <div class="service-menu-header-2 tab-scroll-bar" id="headingOne">
                            <h2 class="mb-0 fs-0 tabs-wrapper">
                                <div data-ranking="1" class="pointer border-bottom-none inline-block title-size pembe first-title tab-image-content img-text-content toggledBorder" id="togglePointer1" data-toggle="collapse" data-target="#hizmetMenu" aria-expanded="true" aria-controls="hizmetMenu">
                                    <div class="img">
                                        <img src="<?php echo get_theme_file_uri('images/svg/uye-firma.svg');?>" alt="">
                                    </div>
                                    <h3 class="uye-ol-title active">SÜSBİR Üye Firmalar</h3>
                                </div>
                                <div data-ranking="2" class="pointer border-bottom-none inline-block title-size collapsed tab-image-content img-text-content" id="togglePointer2" data-toggle="collapse" data-target="#headingTwo" aria-expanded="false" aria-controls="headingTwo">
                                    <div class="img">
                                        <img src="<?php echo get_theme_file_uri('images/svg/belediye.svg');?>" alt="">
                                    </div>
                                    <h3 class="uye-ol-title">Belediyeler</h3>
                                </div>
                                <div data-ranking="3" class="pointer border-bottom-none inline-block title-size tab-image-content img-text-content" id="togglePointer3" data-toggle="collapse" data-target="#headingThree" aria-expanded="true" aria-controls="headingThree">
                                    <div class="img">
                                        <img src="<?php echo get_theme_file_uri('images/svg/tedarikci.svg');?>" alt="">
                                    </div>
                                    <h3 class="uye-ol-title">Tedarikçiler</h3>
                                </div>
                                <div data-ranking="4" class="pointer border-bottom-none inline-block title-size tab-image-content img-text-content" id="togglePointer4" data-toggle="collapse" data-target="#headingFour" aria-expanded="true" aria-controls="headingFour">
                                    <div class="img">
                                        <img src="<?php echo get_theme_file_uri('images/svg/kamu-ozel.svg');?>" alt="">
                                    </div>
                                    <h3 class="uye-ol-title">Kamu ve Özel Firmalar</h3>
                                </div>
                            </h2>
                        </div>
                        <div id="hizmetMenu" class="horizantal-detay-2 pt-30 pl-30 mb-100 collapse show" aria-labelledby="headingOne" data-parent="#hizmetListesi" style="">
                            <div class="card-body uye-olun">
                                <ul class="text-left gri">
                                    <li> <a> <span> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> </span>
                                            SÜSBİR üyeliği bulunan firmalar, SÜSBİR PORTAL üye olmak için SÜSBİR ofisi ile iletişime geçmelidir.</a>
                                    </li>
                                    <li> <a> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> Gerekli işlemler tamamlandıktan sonra kullanıcı adı ve şifresi tarafınıza iletilecektir </a></li>
                                    <li class="mb-02"> <a><img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> İletişim: </a></li>
                                    <li class="mb-02"> <a> Telefon: <a href="tel:0312-287-21-53"> (0312) 287 21 53 - 54</a></a></li>
                                    <li class="mb-02"> <a> Mail: <a target="_blank" href="mailto:susbir@susbir.org.tr"> susbir@susbir.org.tr</a></a></li>
                                    <li class="mb-02"> <a> Web: <a target="_blank" href="http://www.susbir.org.tr"> www.susbir.org.tr</a></a></li>
                                    <li class="mb-02"> <a> Ehlibeyt Mah. Tekstilciler Cad. 1271. Sk. Libra Kule No:21/5 Balgat Çankaya/ANKARA</a></li>
                                </ul>

                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div id="headingTwo" class="horizantal-detay-2 pt-30 pl-30 mb-100 collapse" aria-labelledby="headingTwo" data-parent="#hizmetListesi" style="">
                            <div class="card-body uye-olun">
                                <ul class="gri text-left">
                                    <li> <a> <span> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> </span>
                                            Belediyelerimiz SÜSBİR PORTAL’a üye olmak için aşağıda yer alan “SÜSBİR Portal Belediye Görevlendirme Belgesi” doldurup SÜSBİR ofisine iletmelidir.</a>
                                    </li>
                                    <li> <a> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> Gerekli işlemler tamamlandıktan sonra kullanıcı adı ve şifresi tarafınıza iletilecektir.
                                        </a></li>
                                    <li> <a> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt="">Belge İndirmek İçin <a href="<?php echo site_url(); ?>/portal_belediye_gorevlendirme_belgesi.docx"> <u> TIKLAYINIZ </u> </a> </a></li>
                                    <li class="mb-02"> <a><img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> İletişim: </a></li>
                                    <li class="mb-02"> <a> Telefon: <a href="tel:0312-287-21-53"> (0312) 287 21 53 - 54</a></a></li>
                                    <li class="mb-02"> <a> Mail: <a target="_blank" href="mailto:susbir@susbir.org.tr"> susbir@susbir.org.tr</a></a></li>
                                    <li class="mb-02"> <a> Web: <a target="_blank" href="http://www.susbir.org.tr"> www.susbir.org.tr</a></a></li>
                                    <li class="mb-02"> <a> Ehlibeyt Mah. Tekstilciler Cad. 1271. Sk. Libra Kule No:21/5 Balgat Çankaya/ANKARA</a></li>
                                </ul>
                            </div>
                            <div class="clearfix"></div>
                        </div>


                        <div id="headingThree" class="collapse horizantal-detay-2 pt-30 pl-30 mb-100" aria-labelledby="headingThree" data-parent="#hizmetListesi" style="">
                            <div class="card-body uye-olun">
                                <ul class="gri text-left">
                                    <li> <a> <span> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> </span>
                                            Torf, Toprak, Saksı, İlaç, Gübre, Makine v.b. ekipman gibi satışını yaptığınız ürünleri SÜSBİR Portal’a yükleyerek satışını yapmak ve firmanızı tüm sektöre ulaşabilecek bir reklam alanı oluşturmak için lütfen SÜSBİR ofisi ile iletişime geçiniz. </a>
                                    </li>
                                    <li> <a> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt="">Gerekli işlemler tamamlandıktan sonra kullanıcı adı ve şifresi tarafınıza iletilecektir
                                        </a></li>
                                    <li class="mb-02"> <a><img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> İletişim: </a></li>
                                    <li class="mb-02"> <a> Telefon: <a href="tel:0312-287-21-53"> (0312) 287 21 53 - 54</a></a></li>
                                    <li class="mb-02"> <a> Mail: <a target="_blank" href="mailto:susbir@susbir.org.tr"> susbir@susbir.org.tr</a></a></li>
                                    <li class="mb-02"> <a> Web: <a target="_blank" href="http://www.susbir.org.tr"> www.susbir.org.tr</a></a></li>
                                    <li class="mb-02"> <a> Ehlibeyt Mah. Tekstilciler Cad. 1271. Sk. Libra Kule No:21/5 Balgat Çankaya/ANKARA</a></li>
                                </ul>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div id="headingFour" class="collapse horizantal-detay-2 pt-30 pl-30 mb-100" aria-labelledby="headingFour" data-parent="#hizmetListesi" style="">
                            <div class="card-body uye-olun">
                                <ul class="gri text-left">
                                    <li> <a> <span> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> </span>
                                            Kamu ve Özel firmalar SÜSBİR PORTAL’a üye olmak için aşağıda yer alan “SÜSBİR Portal Kamu ve Özel Firma Belgesi” doldurup SÜSBİR ofisine iletmelidir.</a>
                                    </li>
                                    <li> <a> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt="">Gerekli işlemler tamamlandıktan sonra kullanıcı adı ve şifresi tarafınıza iletilecektir </a></li>
                                    <li> <a> <img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> Belge İndirmek İçin <a href="<?php echo site_url(); ?>/kamuveozel_uye.DOCX"> <u>TIKLAYINIZ</u> </a> </a></li>
                                    <li class="mb-02"> <a><img src="<?php echo get_theme_file_uri('images/svg/yesil-tik.svg');?>" alt=""> İletişim: </a></li>
                                    <li class="mb-02"> <a> Telefon: <a href="tel:0312-287-21-53"> (0312) 287 21 53 - 54</a></a></li>
                                    <li class="mb-02"> <a> Mail: <a target="_blank" href="mailto:susbir@susbir.org.tr"> susbir@susbir.org.tr</a></a></li>
                                    <li class="mb-02"> <a> Web: <a target="_blank" href="http://www.susbir.org.tr"> www.susbir.org.tr</a></a></li>
                                    <li class="mb-02"> <a> Ehlibeyt Mah. Tekstilciler Cad. 1271. Sk. Libra Kule No:21/5 Balgat Çankaya/ANKARA</a></li>
                                </ul> 
                            </div>
                            <div class="clearfix"></div>
                        </div>  
                    </div>
                </div> 
            </div> 
        </div>
    </div>
</section>

<?php get_footer(); ?>