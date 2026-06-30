<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php wp_title(''); ?> <?php if (wp_title(' ', false)) {
                                        echo ' | ';
                                    } ?> <?php bloginfo('name'); ?></title>
    <link rel="icon" href="<?php echo get_theme_file_uri('favicon.ico.png'); ?>" type="image/x-icon" />
    <?php wp_head(); ?>
    <!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-156490450-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-156490450-1');
</script>

</head>

<body class="relative">
    <div class="secret-bg-here"></div>
    <?php if (is_user_logged_in()) :
        $currentUserInfo = wp_get_current_user();
        $author_id = get_current_user_id();
        $user_logo = get_field('user_logo', "user_" . $author_id);
        $user_title = get_field('user_title', "user_" . $author_id);
        $belediye = get_field('user_full_name', "user_" . $author_id);
        if (is_array($user_logo) and isset($user_logo["url"])) {
            $user_logo_image = $user_logo["url"];
        } ?>
        <section id="header">
            <div class="container">
                <div class="row">
                    <div class="col-xl-1 col-6">
                        <div class="logo-box">
                            <a href="<?php echo site_url(); ?>"><img src="<?php echo get_theme_file_uri('susbir_logo.png'); ?>" alt=""></a>
                            <span class="logo-title">PORTAL</span>
                        </div>
                    </div>
                    <div class="col-xl-11 col-6 p-0 text-right">
                        <div class="most-big-box d-none d-lg-none d-xl-block">
                            <div class="menu-up">
                                <ul class="mb-0">
                                    <ul class="mb-0">
                                        <?php
                                            $menuLocations = get_nav_menu_locations();
                                            $menuID = $menuLocations['menu-1'];
                                            $menuitems = wp_get_nav_menu_items($menuID);
                                            //print_r($menuitems);
                                            foreach ($menuitems as $item) :
                                                $link = $item->url;
                                                $title = $item->title;
                                                $target = $item->target;
                                                ?>
                                            <li><a class="none-underline" href="<?php echo $link; ?>" target="<?php echo $target ?>"><?php echo $title; ?></a></li>
                                            <li> | </li>
                                        <?php
                                            endforeach; ?>

                                        <li class="menu-top-right"><a href="javascript:void(0)" class="js-open-search-wrapper"><img src="<?php echo get_theme_file_uri('images/svg/search-up.svg'); ?>" alt=""> </a>
                                        </li>

                                        <div class="green-box green-box-2 yesil">
                                            <img class="ml-20 greenbox-arrow" src="<?php echo get_theme_file_uri('images/svg/little-down.svg'); ?>" alt="">
                                            <div class="header-icon-user-2 header-icon-user-3"> <img src="<?php echo ($user_logo_image ? $user_logo_image : home_url() . '/default.jpg'); ?>" alt=""></div>
                                            <div class="header-icon-text header-icon-text-2 hoverzone"> <a class="member-a fs-10 text-left" href="#">
                                                   HESABIM

                                            </div>
                                            <ul class="secret-menu-2">
                                                <li> <a href="#"> Üye ol </a></li>
                                                <li class="mr-15"> <a href="#"> Giriş yap </a> </li>
                                            </ul>
                                            <div class="dropdown-menu dropdown-menu-2" aria-labelledby="dropdownMenuButton">
                                                <?php
                                                    $menuLocations = get_nav_menu_locations();
                                                    $menuID = $menuLocations['menu-3'];
                                                    $menuitems = wp_get_nav_menu_items($menuID);
                                                    foreach ($menuitems as $item) :
                                                        $link = $item->url;
                                                        $title = $item->title;
                                                        $id = $item->object_id;
                                                        ?>
                                                    <a class="pointer dropdown-item" href="<?php echo $link; ?>" onclick='location.href="<?php echo $link; ?>";'><?php echo $title; ?></a>
                                                <?php endforeach; ?>
                                                <a class="dropdown-item" onclick='location.href="<?php echo wp_logout_url(home_url("/")); ?>";'>Güvenli Çıkış</a>
                                            </div>

                                        </div>
                                    </ul>
                                    <div class="main-search-wrapper">
                                        <div class="main-search-wrapper__content">
                                            <div class="main-search-wrapper__title">
                                                Detaylı Arama
                                            </div>
                                            <div class="main-search-wrapper__input">
                                                <input class="ürün-input relative" id="allsite-search" type="text" placeholder="Arama yapmak için birşeyler yazınız...">
                                                <div class="for-search" id="js-find-main-search"> <img src="<?php echo get_theme_file_uri('images/svg/search-down.svg'); ?>" alt=""> Ara </div>
                                            </div>

                                        </div>
                                        <button class="gizlen" id="close-search-wrapper"><img src="<?php echo get_theme_file_uri('images/svg/close.svg'); ?>" alt=""> </button>
                                    </div>
                            </div>
                            <div class="menu-down menu-down-h">
                                <div class="menu-drop-d menu-drop-h inline-block relative">
                                    <li class="import-li specila-right-left"> <a href="<?php echo site_url(); ?>/alim-istekler"> <img src="<?php echo get_theme_file_uri('images/svg/Group3174.svg'); ?>" alt="">
                                            Alım - İstek
                                        </a></li>
                                </div>
                                <div class="menu-drop-d inline-block">
                                    <li class="import-li"><img class="p-relative-r-5" src="<?php echo get_theme_file_uri('images/svg/sm-kategoriler.svg'); ?>" alt="">
                                        <a class="none-underline" href="" style="cursor: default;">Kategoriler</a>
                                    </li>
                                    <ul class="menu-dropdown-wrapper">

                                        <?php

                                            $menuLocations = get_nav_menu_locations();
                                            $menuID = $menuLocations['menu-4'];
                                            $menudata = wp_get_menu_array($menuID);
                                            foreach ($menudata as $menu) :
                                                if (!$menu["title"]) continue;
                                                ?>
                                            <li class="item <?php if(count($menu["children"])):  echo 'has-submenu'; endif; ?>"> 
                                                <a href="<?php  if(count($menu["children"])): echo "javascript:void(0)"; else: echo $menu["url"]; endif; ?>"><?php echo $menu["title"]; ?></a>

                                                <?php
                                                        if (count($menu["children"])) :
                                                            ?>
                                                    <ul class="subdropdown-menu">
                                                        <?php

                                                                    foreach ($menu["children"] as $childkey => $altmenu) :
                                                                        ?>

                                                            <li class="subdropdown-menu__item <?php if (isset($menudata[$childkey]) and count($menudata[$childkey]["children"]) > 0) : echo "has-submenu-2"; endif; ?>">
                                                                <a  href="<?php if (isset($menudata[$childkey]) and count($menudata[$childkey]["children"]) > 0) : echo "javascript:void(0)"; else: echo $altmenu["url"];  endif; ?>"><?php echo $altmenu["title"]; ?></a>
                                                                <?php
                                                                                if (isset($menudata[$childkey]) and count($menudata[$childkey]["children"]) > 0) :


                                                                                    ?>
                                                                    <ul class="third-submenu">
                                                                        <?php
                                                                                            foreach ($menudata[$childkey]["children"] as $altaltmenu) :
                                                                                                ?>
                                                                            <li class="third-submenu__item"><a onclick='location.href="<?php echo  $altaltmenu["url"]; ?>";' href="<?php echo $altaltmenu["url"]; ?>"><?php echo $altaltmenu["title"]; ?></a></li>
                                                                        <?php
                                                                                            endforeach;
                                                                                            ?>
                                                                    </ul>
                                                                <?php
                                                                                    unset($menudata[$childkey]);
                                                                                endif;
                                                                                ?>
                                                            </li>
                                                        <?php
                                                                    endforeach;
                                                                    ?>
                                                    </ul>
                                                <?php
                                                        endif;

                                                        ?>
                                            </li>
                                        <?php
                                            endforeach;
                                            ?>


                                    </ul>
                                </div>
                                <div class="menu-drop-d menu-drop-h inline-block relative">
                                    <li class="import-li"> <a href="<?php echo site_url(); ?>/urunler"><img src="<?php echo get_theme_file_uri('images/svg/Group3175.svg'); ?>" alt="">
                                            Ürünler
                                            <?php if (get_posts_count_from_last_24h() > 0) : ?>
                                                <span class="kirmizibalon"><?php echo get_posts_count_from_last_24h(); ?></span>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                </div>

                                <div class="menu-drop-d menu-drop-h inline-block relative">
                                    <li class="import-li"> <a href="<?php echo site_url(); ?>/susbir-uye-firmalar"><img src="<?php echo get_theme_file_uri('images/svg/sm-uye-firmalar.svg'); ?>" alt="">
                                            SÜSBİR Portal Üye Firmalar </a></li>
                                </div>

                                <div class="menu-drop-d menu-drop-h inline-block relative">
                                    <li class="import-li"><a href="<?php echo site_url(); ?>/belediyeler"> <img src="<?php echo get_theme_file_uri('images/svg/sm-belediyeler.svg'); ?>" alt="">
                                            Belediyeler </a></li>
                                </div>

                                <div class="menu-drop-d menu-drop-h inline-block relative">
                                    <li class="import-li"> <a href="<?php echo site_url(); ?>/tedarikciler"><img src="<?php echo get_theme_file_uri('images/svg/sm-tedarikciler.svg'); ?>" alt="">
                                            Tedarikçiler </a></li>
                                </div>

                                <div class="menu-drop-d menu-drop-h inline-block relative">
                                    <li class="import-li"><a href="<?php echo site_url(); ?>/profil"><img src="<?php echo get_theme_file_uri('images/svg/sm-sayfam.svg'); ?>" alt="">
                                            Sayfam </a></li>
                                </div>

                                <div class="menu-drop-d menu-drop-h inline-block relative">
                                    <li class="import-li "> <a href="<?php echo site_url(); ?>/mesajlarim"> <img src="<?php echo get_theme_file_uri('images/svg/sm-mesaj.svg'); ?>" alt="">
                                            Mesajlarım
                                            
                                            <?php   if ($messageCount = getUnreadMessageCount() > 0) : ?>
                                                <!-- <span class="kirmizibalon"><?php echo $messageCount; ?></span> -->
                                            <?php endif; ?>
                                        </a>

                                    </li>
                                </div>
                            </div>
                        </div>
                        <!-- Responsive start -->
                        <div class="father-menu d-lg-block d-xl-none text-center">
                            <div class="nav-menu-button">
                                <span></span><span></span><span></span>
                            </div>
                            <div class="mobile-wrap-fixed">
                                <div class="mobile-category-menu">
                                    <input type="text" class="mobile-search" placeholder="Arama Yapınız" />
                                    <ul class="mobile-menu-wrapper">
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/alim-istekler">Alım-İstek</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="javascript:void(0)" class="js-open-mobile-menu">Kategoriler</a>
                                            <ul class="mobile-submenu-wrapper">
                                                <li class="mobile-submenu-item">
                                                    <a href="javascript:void(0)" class="js-open-mobile-menu">Dış Mekan</a>
                                                    <ul class="mobile-thirdsubmenu-wrapper">
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="javascript:void(0)" class="js-open-mobile-menu">Ağaçlar</a>
                                                            <ul class="mobile-fourthsubmenu-wrapper">
                                                                <li class="mobile-fourthsubmenu-wrapper-item">
                                                                    <a href="<?php echo site_url(); ?>\kategori\dis-mekan\agaclar\yapraklilar">Yapraklılar</a>
                                                                </li>
                                                                <li class="mobile-fourthsubmenu-wrapper-item">
                                                                    <a href="<?php echo site_url(); ?>\kategori\dis-mekan\agaclar\ibreliler">İbreliler</a>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\calilar">Çalılar</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\cim-ve-yer-ortuculer">Çim ve Yer Örtücüler</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\guller">Güller</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\mevsimlik-ve-cok-yillik-cicekler">Mevsimlik ve Çok Yıllık Bitkiler</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\palmiyeler-ve-tropikal-bitkiler">Palmiyeler ve Tropikal Bitkiler</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\sarilici-tirmanici-sarkici">Sarılıcı, Tırmanıcı, Sarkıcı</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\tibbi-aromatik-bitkiler">Tıbbi Aromatik Bitkiler</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\ic-mekan">İç Mekan</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="javascript:void(0)" class="js-open-mobile-menu">Soğanlı, Yumrulu, Rizomlu</a>
                                                    <ul class="mobile-thirdsubmenu-wrapper">
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\soganli-yumrulu-rizomlu\cicekler">Çiçekler</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\soganli-yumrulu-rizomlu\soganlar">Soğanlar</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\kaktusler-ve-sukkulentler">Kaktüsler ve Sukkulentler</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\sucul-bitkiler">Sucul Bitkiler</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\bonsai-ve-sekil-verilmis-bitkiler">Bonsai ve Şekil Verilmiş Bitkiler</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\kesme-cicek">Kesme Çiçek</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="javascript:void(0)" class="js-open-mobile-menu">Tedarikçi Ürünleri</a>
                                                    <ul class="mobile-thirdsubmenu-wrapper">
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\baglama-malzemeleri">Bağlama Malzemeleri</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\bambu">Bambu</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\bitki-dikim-cantasi">Bitki Dikim Çantası</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\bitki-filesi">Btiki Filesi</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\bitki-ortuleri">Bitki Örtüleri</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\cocodisk">Cocodisk</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\cocopeat">Cocopeat</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\gubre">Gübre</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\ilac">İlaç</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\makine">Makine</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\pot">Pot</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\rootball-malzemeleri">Rootball Malzemeleri</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\saksi">Saksı</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\toprak">Toprak</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\torf">Torf</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\viyol">Viyol</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>


                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/urunler">Ürünler</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/susbir-uye-firmalar">SÜSBİR Portal Üye Firmalar</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/belediyeler">Belediyeler</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/tedarikciler">Tedarikçiler</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/profil">Sayfam</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/mesajlarim">Mesajlarım</a>
                                        </li>
                                        <li class="mobile-menu-item mobile-menu-item-sub mobile-menu-item--green">
                                            <a href="<?php echo site_url(); ?>/genel-bilgiler">Hesabım</a>
                                        </li>
                                        <?php
                                            $menuLocations = get_nav_menu_locations();
                                            $menuID = $menuLocations['menu-1'];
                                            $menuitems = wp_get_nav_menu_items($menuID);
                                            foreach ($menuitems as $item) :
                                                $link = $item->url;
                                                $title = $item->title;
                                                $id = $item->object_id;
                                                ?>
                                            <li class="mobile-menu-item">
                                                <a href="<?php echo $link; ?>"><?php echo $title; ?></a>
                                            </li>
                                        <?php endforeach; ?>
                                        <li class="mobile-menu-item mobile-menu-item-sub mobile-menu-item--green">
                                            <a href="<?php echo wp_logout_url(home_url("/")); ?>">Güvenli Çıkış</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- Contaıner kapanıs burda-->
        </section>
    <?php else : ?>
        <section id="header">
            <div class="container">
                <div class="row">
                    <div class="col-xl-1 col-6 relative">
                        <div class="logo-box">
                            <a href="<?php echo site_url(); ?>"><img src="<?php echo get_theme_file_uri('images/svg/Logo.png'); ?>" alt=""></a>
                            <span class="logo-title">PORTAL</span>
                        </div>
                    </div>
                    <div class="col-xl-11 col-6 p-0 text-right">
                        <div class="most-big-box d-none d-lg-none d-xl-block">
                            <div class="menu-up">
                                <ul class="mb-0">
                                    <?php
                                        $menuLocations = get_nav_menu_locations();
                                        $menuID = $menuLocations['menu-1'];
                                        $menuitems = wp_get_nav_menu_items($menuID);
                                        //print_r($menuitems);
                                        foreach ($menuitems as $item) :
                                            $link = $item->url;
                                            $title = $item->title;
                                            $target = $item->target;
                                            ?>
                                        <li><a class="none-underline" href="<?php echo $link; ?>" target="<?php echo $target ?>"><?php echo $title; ?></a></li>
                                        <li> | </li>
                                    <?php
                                        endforeach; ?>

                                    <li class="menu-top-right"><a href="javascript:void(0)" class="js-open-search-wrapper"><img src="<?php echo get_theme_file_uri('images/svg/search-up.svg'); ?>" alt=""> </a>
                                    </li>
                                    <div class="green-box yesil">
                                        <img class="ml-20 greenbox-arrow" src="<?php echo get_theme_file_uri('images/svg/little-down.svg'); ?>" alt="">
                                        <div class="header-icon-user-2 default-person-icon"> <img src="<?php echo get_theme_file_uri('images/svg/user.svg'); ?>" alt=""></div>
                                        <div class="header-icon-text hoverzone"> <a class="member-a" href="<?php echo site_url(); ?>/login"> Giriş Yap </a> <br>
                                            <a class="member-a" href="<?php echo site_url(); ?>/uyelik-tipleri"> <span class="member">veya Üye Ol</span> </a> </div>
                                        <ul class="secret-menu-2">
                                            <li> <a href="#"> Üye ol </a></li>
                                            <li class="mr-15"> <a href="#"> Giriş yap </a> </li>
                                        </ul>

                                    </div>
                                </ul>
                                <div class="main-search-wrapper">
                                    <div class="main-search-wrapper__content">
                                        <div class="main-search-wrapper__title">
                                            Detaylı Arama
                                        </div>
                                        <div class="main-search-wrapper__input">
                                            <input class="ürün-input relative" id="allsite-search" type="text" placeholder="Arama yapmak için birşeyler yazınız...">
                                            <div class="for-search" id="js-find-main-search"> <img src="<?php echo get_theme_file_uri('images/svg/search-down.svg'); ?>" alt=""> Ara </div>
                                        </div>

                                    </div>
                                    <button class="gizlen" id="close-search-wrapper"><img src="<?php echo get_theme_file_uri('images/svg/close.svg'); ?>" alt=""> </button>
                                </div>
                            </div>
                            <div class="menu-down">
                                <div class="menu-drop-d inline-block relative">
                                    <li class="import-li specila-right-left"><a class="none-underline" href="<?php echo site_url(); ?>/uyelere-ozel-sayfa"> <img src="<?php echo get_theme_file_uri('images/svg/Group3174.svg'); ?>" alt="">
                                            Alım - İstek
                                        </a></li>
                                </div>
                                <div class="menu-drop-d inline-block">
                                    <li class="import-li"><img class="p-relative-r-5" src="<?php echo get_theme_file_uri('images/svg/sm-kategoriler.svg'); ?>" alt=""><a class="none-underline" href="" style="cursor: default;">Kategoriler</a> </li>
                                    <ul class="menu-dropdown-wrapper">

                                        <?php

                                            $menuLocations = get_nav_menu_locations();
                                            $menuID = $menuLocations['menu-4'];
                                            $menudata = wp_get_menu_array($menuID);
                                            foreach ($menudata as $menu) :
                                                if (!$menu["title"]) continue;
                                                ?>
                                            <li class="item <?php if(count($menu["children"])):  echo 'has-submenu'; endif; ?>"> 
                                                <a href="<?php  if(count($menu["children"])): echo "javascript:void(0)"; else: echo $menu["url"]; endif; ?>"><?php echo $menu["title"]; ?></a>

                                                <?php
                                                        if (count($menu["children"])) :
                                                            ?>
                                                    <ul class="subdropdown-menu">
                                                        <?php

                                                                    foreach ($menu["children"] as $childkey => $altmenu) :
                                                                        ?>

                                                            <li class="subdropdown-menu__item <?php if (isset($menudata[$childkey]) and count($menudata[$childkey]["children"]) > 0) : echo "has-submenu-2"; endif; ?>">
                                                                <a  href="<?php if (isset($menudata[$childkey]) and count($menudata[$childkey]["children"]) > 0) : echo "javascript:void(0)"; else: echo $altmenu["url"];  endif; ?>"><?php echo $altmenu["title"]; ?></a>
                                                                <?php
                                                                                if (isset($menudata[$childkey]) and count($menudata[$childkey]["children"]) > 0) :


                                                                                    ?>
                                                                    <ul class="third-submenu">
                                                                        <?php
                                                                                            foreach ($menudata[$childkey]["children"] as $altaltmenu) :
                                                                                                ?>
                                                                            <li class="third-submenu__item"><a onclick='location.href="<?php echo  $altaltmenu["url"]; ?>";' href="<?php echo $altaltmenu["url"]; ?>"><?php echo $altaltmenu["title"]; ?></a></li>
                                                                        <?php
                                                                                            endforeach;
                                                                                            ?>
                                                                    </ul>
                                                                <?php
                                                                                    unset($menudata[$childkey]);
                                                                                endif;
                                                                                ?>
                                                            </li>
                                                        <?php
                                                                    endforeach;
                                                                    ?>
                                                    </ul>
                                                <?php
                                                        endif;

                                                        ?>
                                            </li>
                                        <?php
                                            endforeach;
                                            ?>


                                    </ul>
                                </div>
                                <div class="menu-drop-d inline-block relative red">
                                    <li class="import-li"> <a class="none-underline" href="<?php echo site_url(); ?>/urunler"> <img src="<?php echo get_theme_file_uri('images/svg/Group3175.svg'); ?>" alt=""> Ürünler </a></li>
                                </div>

                                <div class="menu-drop-d inline-block relative">
                                    <li class="import-li"><a class="none-underline" href="<?php echo site_url(); ?>/susbir-uye-firmalar"><img src="<?php echo get_theme_file_uri('images/svg/Group3172.svg'); ?>" alt="">
                                            SÜSBİR Portal Üye Firmalar </a></li>
                                </div>

                                <div class="menu-drop-d inline-block relative">
                                    <li class="import-li"> <a class="none-underline" href="<?php echo site_url(); ?>/uyelere-ozel-sayfa"><img src="<?php echo get_theme_file_uri('images/svg/Group3171.svg'); ?>" alt="">
                                            Belediyeler </a></li>
                                </div>

                                <div class="menu-drop-d inline-block relative">
                                    <li class="import-li"><a class="none-underline" href="<?php echo site_url(); ?>/tedarikciler"><img src="<?php echo get_theme_file_uri('images/svg/Group3171.svg'); ?>" alt="">
                                            Tedarikçiler
                                        </a></li>
                                </div>

                            </div>
                        </div>
                        <!-- Responsive start -->
                        <div class="father-menu d-lg-block d-xl-none text-center">
                            <div class="nav-menu-button">
                                <span></span><span></span><span></span>
                            </div>
                            <div class="mobile-wrap-fixed">
                                <div class="mobile-category-menu">
                                    <input type="text" class="mobile-search" placeholder="Arama Yapınız" />
                                    <ul class="mobile-menu-wrapper">
                                        <li class="mobile-menu-item mobile-menu-item-sub mobile-menu-item--green">
                                            <span style="display: inline-block"><a href="<?php echo site_url(); ?>/login">Giriş Yap</a></span> <span style="color: #fff">veya</span><span style="display: inline-block"><a href="<?php echo site_url(); ?>/uyelik-tipleri">Üye Ol</a></span>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/alim-istekler">Alım-İstek</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="javascript:void(0)" class="js-open-mobile-menu">Kategoriler</a>
                                            <ul class="mobile-submenu-wrapper">
                                                <li class="mobile-submenu-item">
                                                    <a href="javascript:void(0)" class="js-open-mobile-menu">Dış Mekan</a>
                                                    <ul class="mobile-thirdsubmenu-wrapper">
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="javascript:void(0)" class="js-open-mobile-menu">Ağaçlar</a>
                                                            <ul class="mobile-fourthsubmenu-wrapper">
                                                                <li class="mobile-fourthsubmenu-wrapper-item">
                                                                    <a href="<?php echo site_url(); ?>\kategori\dis-mekan\agaclar\yapraklilar">Yapraklılar</a>
                                                                </li>
                                                                <li class="mobile-fourthsubmenu-wrapper-item">
                                                                    <a href="<?php echo site_url(); ?>\kategori\dis-mekan\agaclar\ibreliler">İbreliler</a>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\calilar">Çalılar</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\cim-ve-yer-ortuculer">Çim ve Yer Örtücüler</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\guller">Güller</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\mevsimlik-ve-cok-yillik-cicekler">Mevsimlik ve Çok Yıllık Bitkiler</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\palmiyeler-ve-tropikal-bitkiler">Palmiyeler ve Tropikal Bitkiler</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\sarilici-tirmanici-sarkici">Sarılıcı, Tırmanıcı, Sarkıcı</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\dis-mekan\tibbi-aromatik-bitkiler">Tıbbi Aromatik Bitkiler</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\ic-mekan">İç Mekan</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="javascript:void(0)" class="js-open-mobile-menu">Soğanlı, Yumrulu, Rizomlu</a>
                                                    <ul class="mobile-thirdsubmenu-wrapper">
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\soganli-yumrulu-rizomlu\cicekler">Çiçekler</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\soganli-yumrulu-rizomlu\soganlar">Soğanlar</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\kaktusler-ve-sukkulentler">Kaktüsler ve Sukkulentler</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\sucul-bitkiler">Sucul Bitkiler</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\bonsai-ve-sekil-verilmis-bitkiler">Bonsai ve Şekil Verilmiş Bitkiler</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="<?php echo site_url(); ?>\kategori\kesme-cicek">Kesme Çiçek</a>
                                                </li>
                                                <li class="mobile-submenu-item">
                                                    <a href="javascript:void(0)" class="js-open-mobile-menu">Tedarikçi Ürünleri</a>
                                                    <ul class="mobile-thirdsubmenu-wrapper">
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\baglama-malzemeleri">Bağlama Malzemeleri</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\bambu">Bambu</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\bitki-dikim-cantasi">Bitki Dikim Çantası</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\bitki-filesi">Btiki Filesi</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\bitki-ortuleri">Bitki Örtüleri</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\cocodisk">Cocodisk</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\cocopeat">Cocopeat</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\gubre">Gübre</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\ilac">İlaç</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\makine">Makine</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\pot">Pot</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\rootball-malzemeleri">Rootball Malzemeleri</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\saksi">Saksı</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\toprak">Toprak</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\torf">Torf</a>
                                                        </li>
                                                        <li class="mobile-thirdsubmenu-item">
                                                            <a href="<?php echo site_url(); ?>\kategori\tedarikci-urunleri\viyol">Viyol</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>


                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/urunler">Ürünler</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/susbir-uye-firmalar">SÜSBİR Portal Üye Firmalar</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/belediyeler">Belediyeler</a>
                                        </li>
                                        <li class="mobile-menu-item">
                                            <a href="<?php echo site_url(); ?>/tedarikciler">Tedarikçiler</a>
                                        </li>
                                        <?php
                                            $menuLocations = get_nav_menu_locations();
                                            $menuID = $menuLocations['menu-1'];
                                            $menuitems = wp_get_nav_menu_items($menuID);
                                            foreach ($menuitems as $item) :
                                                $link = $item->url;
                                                $title = $item->title;
                                                $id = $item->object_id;
                                                ?>
                                            <li class="mobile-menu-item mobile-menu-item-sub">
                                                <a href="<?php echo $link; ?>"><?php echo $title; ?></a>
                                            </li>
                                        <?php endforeach; ?>

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- Contaıner kapanıs burda-->
        </section>
    <?php endif; ?>