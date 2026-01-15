@php
    $seo_title = $seo_title ?? ($web_information->information->seo_title ?? '');
    $seo_keyword = $seo_keyword ?? ($web_information->information->seo_keyword ?? '');
    $seo_description = $seo_description ?? ($web_information->information->seo_description ?? '');
    $seo_image = $seo_image ?? ($web_information->image->seo_og_image ?? '');
@endphp
<!DOCTYPE html>
<html lang="vi" prefix="og: https://ogp.me/ns#" class="loading-site no-js">
  <head>
    <meta charset="UTF-8" />
    <link rel="profile" href="http://gmpg.org/xfn/11" />
    <link rel="pingback" href="https://nt-tech.vn/xmlrpc.php" />
    <script data-loading-method="user-interaction" data-src="data:text/javascript,%28function%28html%29%7Bhtml.className%20%3D%20html.className.replace%28%2F%5Cbno-js%5Cb%2F%2C%27js%27%29%7D%29%28document.documentElement%29%3B">
    </script>
    <style>
      img:is([sizes="auto" i], [sizes^="auto," i]) { contain-intrinsic-size:
      3000px 1500px }
    </style>
    <!-- Google Tag Manager for WordPress by gtm4wp.com -->
    <script data-cfasync="false" data-pagespeed-no-defer data-loading-method="user-interaction"
    data-src="data:text/javascript,var%20gtm4wp_datalayer_name%20%3D%20%22dataLayer%22%3B%0A%09var%20dataLayer%20%3D%20dataLayer%20%7C%7C%20%5B%5D%3B">
    </script>
    <!-- End Google Tag Manager for WordPress by gtm4wp.com -->
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Tối ưu hóa công cụ tìm kiếm bởi Rank Math - https://rankmath.com/
    -->
    <title>
      {{$seo_title}}
    </title>
    <style>
      .flying-press-lazy-bg{background-image:none!important;}
    </style>
    <meta name="description" content="{{$seo_description}}"
    />
    <meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large"
    />
    <link rel="canonical" href="{{ url('/') }}" />
    <meta property="og:locale" content="vi_VN" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{$seo_title}}"/>
    <meta property="og:description" content="{{$seo_description}}"
    />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:site_name" content="{{$web_information->information->site_name ?? ''}}" />
    <meta property="og:updated_time" content="2025-11-25T10:08:59+00:00" />
    <meta property="og:image" content="{{$seo_image}}"/>
    <meta property="og:image:secure_url" content="{{$seo_image}}"/>
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="quan trắc môi trường" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="article:published_time" content="2023-01-16T08:21:31+00:00"/>
    <meta property="article:modified_time" content="2025-11-25T10:08:59+00:00"/>
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{$seo_title}}"/>
    <meta name="twitter:description" content="{{$seo_description}}"/>
    <meta name="twitter:image" content="{{$seo_image}}"/>
    
    <link rel="alternate" type="application/rss+xml" title="{{$seo_title}}" href="https://nt-tech.vn/feed/" />
    <link rel="alternate" type="application/rss+xml" title="{{$seo_title}}" href="https://nt-tech.vn/comments/feed/" />
    <link rel="alternate" type="application/rss+xml" title="{{$seo_title}}" href="https://nt-tech.vn/trang-chu/feed/" />


    <link rel='stylesheet' id='font-awesome-css' href="{{ asset('themes/assets/css/all.min.css') }}"
    type='text/css' media='all' data-origin-href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />
    <link rel='stylesheet' id='contact-form-7-css' href="{{ asset('themes/assets/css/styles.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='aio-tools-css' href="{{ asset('themes/assets/css/aio-tools-public.css') }}"
    type='text/css' media='all' />
    <style id='woocommerce-inline-inline-css' type='text/css'>
      .woocommerce form .form-row .required { visibility: visible; }
    </style>
    <link rel='stylesheet' id='brands-styles-css' href="{{ asset('themes/assets/css/brands.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='flatsome-swatches-frontend-css' href="{{ asset('themes/assets/css/flatsome-swatches-frontend.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='flatsome-main-css' href="{{ asset('themes/assets/css/flatsome.css') }}"
    type='text/css' media='all' />
    <style id='flatsome-main-inline-css' type='text/css'>
      
    </style>
    <link rel='stylesheet' id='flatsome-shop-css' href="{{ asset('themes/assets/css/flatsome-shop.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='flatsome-style-css' href="{{ asset('themes/assets/css/style.css') }}"
    type='text/css' media='all' />
    <script type="text/javascript" id="jquery-core-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/jquery.min.js') }}">
    </script>
    <script type="text/javascript" id="jquery-migrate-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/jquery-migrate.min.js') }}">
    </script>
    <script type="text/javascript" id="aio-tools-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/aio-tools-public.js') }}">
    </script>
    <script type="text/javascript" id="jquery-blockui-js" data-wp-strategy="defer"
    data-loading-method="user-interaction" data-src="{{ asset('themes/assets/js/jquery.blockUI.min.js') }}">
    </script>
    <script type="text/javascript" id="wc-add-to-cart-js-extra" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Avar%20wc_add_to_cart_params%20%3D%20%7B%22ajax_url%22%3A%22%5C%2Fwp-admin%5C%2Fadmin-ajax.php%22%2C%22wc_ajax_url%22%3A%22%5C%2F%3Fwc-ajax%3D%25%25endpoint%25%25%22%2C%22i18n_view_cart%22%3A%22Xem%20gi%5Cu1ecf%20h%5Cu00e0ng%22%2C%22cart_url%22%3A%22https%3A%5C%2F%5C%2Fnt-tech.vn%5C%2Fgio-hang%5C%2F%22%2C%22is_cart%22%3A%22%22%2C%22cart_redirect_after_add%22%3A%22no%22%7D%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <script type="text/javascript" id="wc-add-to-cart-js" defer="defer" data-wp-strategy="defer"
    data-loading-method="user-interaction" data-src="{{ asset('themes/assets/js/add-to-cart.min.js') }}">
    </script>
    <script type="text/javascript" id="js-cookie-js" data-wp-strategy="defer"
    data-loading-method="user-interaction" data-src="{{ asset('themes/assets/js/js.cookie.min.js') }}">
    </script>

    <meta name="generator" content="Laravel" />
    <link rel='shortlink' href="{{url('/')}}" />

    <link rel="icon" href="{{ $web_information->image->favicon ?? '' }}" sizes="32x32" />
    <link rel="icon" href="{{ $web_information->image->favicon ?? '' }}" sizes="192x192" />
    <link rel="apple-touch-icon" href="{{ $web_information->image->favicon ?? '' }}" />

    <style id="custom-css" type="text/css">
      :root {
        --primary-color: #019237;
        --accent-color: #c71434;
        --text-color-bottom: #fff;
        --fs-color-primary: #019237;
        --fs-color-secondary:rgb(2, 2, 2);
        --fs-color-success: #7a9c59;
        --fs-color-alert: #b20000;
        --fs-experimental-link-color:#019237;
        --fs-experimental-link-color-hover: rgb(2, 2, 2);
      }
      #section_1987588161 { padding-top: 40px; padding-bottom: 40px; background-color:var(--fs-color-secondary); } 
      @media (min-width:550px) { 
        #section_1987588161 { padding-top: 60px; padding-bottom: 40px; } 
      }
      .tooltipster-base
      {--tooltip-color: #fff;--tooltip-bg-color: #000;}.off-canvas-right .mfp-content,
      .off-canvas-left .mfp-content {--drawer-width: 300px;}.off-canvas .mfp-content.off-canvas-cart
      {--drawer-width: 360px;}.container-width, .full-width .ubermenu-nav, .container,
      .row{max-width: 1200px}.row.row-collapse{max-width: 1170px}.row.row-small{max-width:
      1192.5px}.row.row-large{max-width: 1230px}.header-main{height: 124px}#logo
      img{max-height: 124px}#logo{width:200px;}.header-bottom{min-height: 80px}.header-top{min-height:
      41px}.transparent .header-main{height: 90px}.transparent #logo img{max-height:
      90px}.has-transparent + .page-title:first-of-type,.has-transparent + #main
      > .page-title,.has-transparent + #main > div > .page-title,.has-transparent
      + #main .page-header-wrapper:first-of-type .page-title{padding-top: 140px;}.header.show-on-scroll,.stuck
      .header-main{height:70px!important}.stuck #logo img{max-height: 70px!important}.header-bg-color
      {background-color: #ffffff}.header-bottom {background-color: var(--primary-color);}.top-bar-nav
      > li > a{line-height: 16px }.header-main .nav > li > a{line-height: 16px
      }.stuck .header-main .nav > li > a{line-height: 50px }.header-bottom-nav
      > li > a{line-height: 59px }@media (max-width: 549px) {.header-main{height:
      70px}#logo img{max-height: 70px}}.nav-dropdown{border-radius:3px}.nav-dropdown{font-size:100%}.header-top{background-color:#1d5995!important;}body{color:
      #1d5995}h1,h2,h3,h4,h5,h6,.heading-font{color: var(--accent-color);}body{font-size:
      100%;}@media screen and (max-width: 549px){body{font-size: 100%;}}body{font-family:
      Poppins, sans-serif;}body {font-weight: 400;font-style: normal;}.nav >
      li > a {font-family: Poppins, sans-serif;}.mobile-sidebar-levels-2 .nav
      > li > ul > li > a {font-family: Poppins, sans-serif;}.nav > li > a,.mobile-sidebar-levels-2
      .nav > li > ul > li > a {font-weight: 600;font-style: normal;}h1,h2,h3,h4,h5,h6,.heading-font,
      .off-canvas-center .nav-sidebar.nav-vertical > li > a{font-family: Montserrat,
      sans-serif;}h1,h2,h3,h4,h5,h6,.heading-font,.banner h1,.banner h2 {font-weight:
      700;font-style: normal;}.alt-font{font-family: Poppins, sans-serif;}.alt-font
      {font-weight: 500!important;font-style: normal!important;}.header:not(.transparent)
      .top-bar-nav > li > a {color: #ffffff;}.header:not(.transparent) .header-nav-main.nav
      > li > a {color: #ffffff;}.header:not(.transparent) .header-nav-main.nav
      > li > a:hover,.header:not(.transparent) .header-nav-main.nav > li.active
      > a,.header:not(.transparent) .header-nav-main.nav > li.current > a,.header:not(.transparent)
      .header-nav-main.nav > li > a.active,.header:not(.transparent) .header-nav-main.nav
      > li > a.current{color: #fcca03;}.header-nav-main.nav-line-bottom > li
      > a:before,.header-nav-main.nav-line-grow > li > a:before,.header-nav-main.nav-line
      > li > a:before,.header-nav-main.nav-box > li > a:hover,.header-nav-main.nav-box
      > li.active > a,.header-nav-main.nav-pills > li > a:hover,.header-nav-main.nav-pills
      > li.active > a{color:#FFF!important;background-color: #fcca03;}.header:not(.transparent)
      .header-bottom-nav.nav > li > a{color: var(--text-color-bottom);}.widget:where(:not(.widget_shopping_cart))
      a{color: #f9ae31;}.widget:where(:not(.widget_shopping_cart)) a:hover{color:
      #1d5995;}.widget .tagcloud a:hover{border-color: #1d5995; background-color:
      #1d5995;}.has-equal-box-heights .box-image {padding-top: 100%;}.shop-page-title.featured-title
      .title-bg{background-image: url('');}@media
      screen and (min-width: 550px){.products .box-vertical .box-image{min-width:
      247px!important;width: 247px!important;}}.absolute-footer, html{background-color:
      #0a0a0a}.nav-vertical-fly-out > li + li {border-top-width: 1px; border-top-style:
      solid;}/* Custom CSS */.slider-custom {padding: 0 50px;bottom: 120px;transform:
      translateX(23%);overflow: hidden; /* Chặn tràn */}.slider-custom .flickity-slider
      {display: flex;}.slider-custom {max-width: 1180px; /* hoặc 100% */margin:
      0 auto;}.label-new.menu-item > a:after{content:"Mới";}.label-hot.menu-item
      > a:after{content:"Nổi bật";}.label-sale.menu-item > a:after{content:"Giảm giá";}.label-popular.menu-item > a:after{content:"Phổ biến";}
    </style>
    <style type="text/css" id="wp-custom-css">
      .taxonomy-description { padding-left: 10px; padding-right: 10px; }
    </style>
    <style id="flatsome-swatches-css">
      .variations_form .ux-swatch.selected {box-shadow: 0 0 0 2px var(--fs-color-secondary);}.ux-swatches-in-loop
      .ux-swatch.selected {box-shadow: 0 0 0 2px var(--fs-color-secondary);}
    </style>
    <style id="flatsome-variation-images-css">
      .ux-additional-variation-images-thumbs-placeholder {max-height: 0;opacity:
      0;visibility: hidden;transition: visibility .1s, opacity .1s, max-height
      .2s ease-out;}.ux-additional-variation-images-thumbs-placeholder--visible
      {max-height: 1000px;opacity: 1;visibility: visible;transition: visibility
      .2s, opacity .2s, max-height .1s ease-in;}
    </style>
    
    <script type="speculationrules">
      {
        "prefetch": [{
          "source": "document",
          "where": {
            "and": [{
              "href_matches": "\/*"
            },
            {
              "not": {
                "href_matches": ["\/*.php", "\/wp-(admin|includes|content|login|signup|json)(.*)?", "\/*\\?(.+)", "\/(cart|checkout|logout)(.*)?"]
              }
            }]
          },
          "eagerness": "moderate"
        }]
      }
    </script>
  </head>
  
  <body class="home wp-singular page-template page-template-page-blank page-template-page-blank-php page page-id-2 wp-theme-flatsome wp-child-theme-company theme-flatsome woocommerce-no-js lightbox nav-dropdown-has-shadow mobile-submenu-slide mobile-submenu-slide-levels-2">
    
    <div id="wrapper">
      
      @include('frontend.element.header')

      <main id="main" class="">
        <div id="content" role="main" class="content-area">

          @yield('content')

        </div>
      </main>
      
      @include('frontend.element.footer')

    </div>

    <div id="main-menu" class="mobile-sidebar no-scrollbar mfp-hide mobile-sidebar-slide mobile-sidebar-levels-1 mobile-sidebar-levels-2"
    data-levels="2">
      <div class="sidebar-menu no-scrollbar ">
        <ul class="nav nav-sidebar nav-vertical nav-uppercase nav-slide" data-tab="1">
          <li class="header-search-form search-form html relative has-icon">
            <div class="header-search-form-wrapper">
              <div class="searchform-wrapper ux-search-box relative is-normal">
                <form role="search" method="get" class="searchform" action="">
                  <div class="flex-row relative">
                    <div class="flex-col flex-grow">
                      <label class="screen-reader-text" for="woocommerce-product-search-field-2">
                        Tìm kiếm:
                      </label>
                      <input type="search" id="woocommerce-product-search-field-2" class="search-field mb-0"
                      placeholder="Tìm kiếm&hellip;" value="" name="s" />
                      <input type="hidden" name="post_type" value="product" />
                    </div>
                    <div class="flex-col">
                      <button type="submit" value="Tìm kiếm" class="ux-search-submit submit-button secondary button  icon mb-0"
                      aria-label="Gửi">
                        <i class="icon-search">
                        </i>
                      </button>
                    </div>
                  </div>
                  <div class="live-search-results text-left z-top">
                  </div>
                </form>
              </div>
            </div>
          </li>
          <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-2 current_page_item menu-item-3007">
            <a href="/" aria-current="page">
              {{ $array_translate[strtolower('Trang chủ')] ?? 'Trang chủ' }}
            </a>
          </li>

          <?php foreach($taxonomy_all as $taxonomy){
          $hienthi = trim($taxonomy->hienthi,';');
          $vitrihienthi = explode(';',$hienthi); // chuyển về mảng

          $url =  url('').'/'.$taxonomy->taxonomy.'/'.$taxonomy->url_part.'.html';
          $active = $url == url()->current() ? 'current-menu-ancestor current-menu-parent current_page_parent current_page_ancestor' : '';

          if(in_array('0',$vitrihienthi)){

          if(in_array($taxonomy->id,$array_category)){
          ?>

          <li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-{{ $taxonomy->id }}">
            <a href="#">
              {{ $taxonomy->title }}
            </a>
            <ul class="sub-menu nav-sidebar-ul children">
              <?php 
              foreach($taxonomy_all as $sub_taxonomy){ 
                if($sub_taxonomy->parent_id == $taxonomy->id){
                  $url_sub = '/'.$sub_taxonomy->taxonomy.'/'.$sub_taxonomy->url_part.'.html';
                  $active_sub = $url_sub == url()->current() ? "current-menu-item page_item current_page_item" : "";
              ?>
              <li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-{{$sub_taxonomy->id}}">
                <a href="{{$url_sub}}">
                  {{$sub_taxonomy->title}}
                </a>
              </li>
              <?php }} ?>
              
            </ul>
          </li>
          <?php }else{ ?>
          <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-{{ $taxonomy->id }}">
            <a href="{{$url}}">
              {{ $taxonomy->title }}
            </a>
          </li>
          <?php }}} ?>
        </ul>
      </div>
    </div>

    <style>
      .w2w-pinkBg { background-image: linear-gradient(90deg, , ); }
    </style>
    @php
      $phone = str_replace([' ','-','.',','],'',$web_information->information->phone);
    @endphp
    <div id="w2w-widget-flyout" class=" w2w-pos-fixed w2w-pinkBg">
      <div id="button-contact-vr" class=" pos-right">
        <div id="gom-all-in-one">
          <!-- v3 -->
          <!-- tiktok -->
          <!-- end tiktok -->
          <!-- youtube -->
          <!-- end youtube -->
          <!-- zalo -->
          <div id="zalo-vr" class="button-contact">
            <div class="phone-vr">
              <div class="phone-vr-circle-fill">
              </div>
              <div class="phone-vr-img-circle">
                <a target="_blank" href="https://zalo.me/{{ $phone }}">
                  <img alt="zalo" src="/themes/assets/images/icon-zalo.png"
                  width="46" height="46" loading="lazy" fetchpriority="low" />
                </a>
              </div>
            </div>
          </div>
          <!-- end zalo -->
          <!-- Phone -->
          <div id="phone-vr" class="button-contact">
            <div class="phone-vr">
              <div class="phone-vr-circle-fill">
              </div>
              <div class="phone-vr-img-circle">
                <a target="_blank" href="tel:{{ $phone }}">
                  <img alt="phone1" src="/themes/assets/images/phone.png"
                  width="50" height="50" loading="lazy" fetchpriority="low">
                </a>
              </div>
            </div>
          </div>
          <!-- end phone -->
        </div>
        <!-- end v3 class gom-all-in-one -->
      </div>
    </div>
    <div id="login-form-popup" class="lightbox-content mfp-hide">
      <div class="woocommerce">
        <div class="woocommerce-notices-wrapper">
        </div>
        <div class="account-container lightbox-inner">
          <div class="account-login-inner">
            <p class="uppercase">
              Đăng nhập
            </p>
            <form class="woocommerce-form woocommerce-form-login login" method="post"
            novalidate>
              <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                <label for="username">
                  Tên tài khoản hoặc địa chỉ email&nbsp;
                  <span class="required" aria-hidden="true">
                    *
                  </span>
                  <span class="screen-reader-text">
                    Bắt buộc
                  </span>
                </label>
                <input type="text" class="woocommerce-Input woocommerce-Input--text input-text"
                name="username" id="username" autocomplete="username" value="" required
                aria-required="true" />
              </p>
              <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                <label for="password">
                  Mật khẩu&nbsp;
                  <span class="required" aria-hidden="true">
                    *
                  </span>
                  <span class="screen-reader-text">
                    Bắt buộc
                  </span>
                </label>
                <input class="woocommerce-Input woocommerce-Input--text input-text" type="password"
                name="password" id="password" autocomplete="current-password" required
                aria-required="true" />
              </p>
              <input type="hidden" name="g-recaptcha-response" class="agr-recaptcha-response"
              value="" />
              <script data-loading-method="user-interaction" data-src="data:text/javascript,function%20wpcaptcha_captcha%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20grecaptcha.execute%28%226Lfi1aQrAAAAAO0V0rhCmtxu9pf41pmGfuBTYYvl%22%2C%20%7Baction%3A%20%22submit%22%7D%29.then%28function%28token%29%20%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20var%20captchas%20%3D%20document.querySelectorAll%28%22.agr-recaptcha-response%22%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20captchas.forEach%28function%28captcha%29%20%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20captcha.value%20%3D%20token%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D">
              </script>
              <script data-loading-method="user-interaction" data-src="data:text/javascript,jQuery%28%22form.woocommerce-checkout%22%29.on%28%22submit%22%2C%20function%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20setTimeout%28function%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20wpcaptcha_captcha%28%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C100%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B">
              </script>
              <script id='wpcaptcha-recaptcha-js' data-loading-method="user-interaction"
              data-src="https://www.google.com/recaptcha/api.js">
              </script>
              <p class="form-row">
                <label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
                  <input class="woocommerce-form__input woocommerce-form__input-checkbox"
                  name="rememberme" type="checkbox" id="rememberme" value="forever" />
                  <span>
                    Ghi nhớ mật khẩu
                  </span>
                </label>
                <input type="hidden" id="woocommerce-login-nonce" name="woocommerce-login-nonce"
                value="736fc1bb0f" />
                <input type="hidden" name="_wp_http_referer" value="/" />
                <button type="submit" class="woocommerce-button button woocommerce-form-login__submit"
                name="login" value="Đăng nhập">
                  Đăng nhập
                </button>
              </p>
              <p class="woocommerce-LostPassword lost_password">
                <a href="https://nt-tech.vn/tai-khoan/lost-password/">
                  Quên mật khẩu?
                </a>
              </p>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script type='text/javascript' data-loading-method="user-interaction"
    data-src="data:text/javascript,%28function%20%28%29%20%7B%0A%09%09%09var%20c%20%3D%20document.body.className%3B%0A%09%09%09c%20%3D%20c.replace%28%2Fwoocommerce-no-js%2F%2C%20%27woocommerce-js%27%29%3B%0A%09%09%09document.body.className%20%3D%20c%3B%0A%09%09%7D%29%28%29%3B">
    </script>
    <link rel='stylesheet' id='wc-blocks-style-css' href="{{ asset('themes/assets/css/wc-blocks.css') }}"
    type='text/css' media='all' />
    <style id='global-styles-inline-css' type='text/css'>
      :root{--wp--preset--aspect-ratio--square: 1;--wp--preset--aspect-ratio--4-3:
      4/3;--wp--preset--aspect-ratio--3-4: 3/4;--wp--preset--aspect-ratio--3-2:
      3/2;--wp--preset--aspect-ratio--2-3: 2/3;--wp--preset--aspect-ratio--16-9:
      16/9;--wp--preset--aspect-ratio--9-16: 9/16;--wp--preset--color--black:
      #000000;--wp--preset--color--cyan-bluish-gray: #abb8c3;--wp--preset--color--white:
      #ffffff;--wp--preset--color--pale-pink: #f78da7;--wp--preset--color--vivid-red:
      #cf2e2e;--wp--preset--color--luminous-vivid-orange: #ff6900;--wp--preset--color--luminous-vivid-amber:
      #fcb900;--wp--preset--color--light-green-cyan: #7bdcb5;--wp--preset--color--vivid-green-cyan:
      #00d084;--wp--preset--color--pale-cyan-blue: #8ed1fc;--wp--preset--color--vivid-cyan-blue:
      #0693e3;--wp--preset--color--vivid-purple: #9b51e0;--wp--preset--color--primary:
      #f9ae31;--wp--preset--color--secondary: #1d5995;--wp--preset--color--success:
      #7a9c59;--wp--preset--color--alert: #b20000;--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple:
      linear-gradient(135deg,rgba(6,147,227,1) 0%,rgb(155,81,224) 100%);--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan:
      linear-gradient(135deg,rgb(122,220,180) 0%,rgb(0,208,130) 100%);--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange:
      linear-gradient(135deg,rgba(252,185,0,1) 0%,rgba(255,105,0,1) 100%);--wp--preset--gradient--luminous-vivid-orange-to-vivid-red:
      linear-gradient(135deg,rgba(255,105,0,1) 0%,rgb(207,46,46) 100%);--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray:
      linear-gradient(135deg,rgb(238,238,238) 0%,rgb(169,184,195) 100%);--wp--preset--gradient--cool-to-warm-spectrum:
      linear-gradient(135deg,rgb(74,234,220) 0%,rgb(151,120,209) 20%,rgb(207,42,186)
      40%,rgb(238,44,130) 60%,rgb(251,105,98) 80%,rgb(254,248,76) 100%);--wp--preset--gradient--blush-light-purple:
      linear-gradient(135deg,rgb(255,206,236) 0%,rgb(152,150,240) 100%);--wp--preset--gradient--blush-bordeaux:
      linear-gradient(135deg,rgb(254,205,165) 0%,rgb(254,45,45) 50%,rgb(107,0,62)
      100%);--wp--preset--gradient--luminous-dusk: linear-gradient(135deg,rgb(255,203,112)
      0%,rgb(199,81,192) 50%,rgb(65,88,208) 100%);--wp--preset--gradient--pale-ocean:
      linear-gradient(135deg,rgb(255,245,203) 0%,rgb(182,227,212) 50%,rgb(51,167,181)
      100%);--wp--preset--gradient--electric-grass: linear-gradient(135deg,rgb(202,248,128)
      0%,rgb(113,206,126) 100%);--wp--preset--gradient--midnight: linear-gradient(135deg,rgb(2,3,129)
      0%,rgb(40,116,252) 100%);--wp--preset--font-size--small: 13px;--wp--preset--font-size--medium:
      20px;--wp--preset--font-size--large: 36px;--wp--preset--font-size--x-large:
      42px;--wp--preset--spacing--20: 0.44rem;--wp--preset--spacing--30: 0.67rem;--wp--preset--spacing--40:
      1rem;--wp--preset--spacing--50: 1.5rem;--wp--preset--spacing--60: 2.25rem;--wp--preset--spacing--70:
      3.38rem;--wp--preset--spacing--80: 5.06rem;--wp--preset--shadow--natural:
      6px 6px 9px rgba(0, 0, 0, 0.2);--wp--preset--shadow--deep: 12px 12px 50px
      rgba(0, 0, 0, 0.4);--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0,
      0, 0.2);--wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255,
      255, 1), 6px 6px rgba(0, 0, 0, 1);--wp--preset--shadow--crisp: 6px 6px
      0px rgba(0, 0, 0, 1);}:where(body) { margin: 0; }.wp-site-blocks > .alignleft
      { float: left; margin-right: 2em; }.wp-site-blocks > .alignright { float:
      right; margin-left: 2em; }.wp-site-blocks > .aligncenter { justify-content:
      center; margin-left: auto; margin-right: auto; }:where(.is-layout-flex){gap:
      0.5em;}:where(.is-layout-grid){gap: 0.5em;}.is-layout-flow > .alignleft{float:
      left;margin-inline-start: 0;margin-inline-end: 2em;}.is-layout-flow > .alignright{float:
      right;margin-inline-start: 2em;margin-inline-end: 0;}.is-layout-flow >
      .aligncenter{margin-left: auto !important;margin-right: auto !important;}.is-layout-constrained
      > .alignleft{float: left;margin-inline-start: 0;margin-inline-end: 2em;}.is-layout-constrained
      > .alignright{float: right;margin-inline-start: 2em;margin-inline-end:
      0;}.is-layout-constrained > .aligncenter{margin-left: auto !important;margin-right:
      auto !important;}.is-layout-constrained > :where(:not(.alignleft):not(.alignright):not(.alignfull)){margin-left:
      auto !important;margin-right: auto !important;}body .is-layout-flex{display:
      flex;}.is-layout-flex{flex-wrap: wrap;align-items: center;}.is-layout-flex
      > :is(*, div){margin: 0;}body .is-layout-grid{display: grid;}.is-layout-grid
      > :is(*, div){margin: 0;}body{padding-top: 0px;padding-right: 0px;padding-bottom:
      0px;padding-left: 0px;}a:where(:not(.wp-element-button)){text-decoration:
      none;}:root :where(.wp-element-button, .wp-block-button__link){background-color:
      #32373c;border-width: 0;color: #fff;font-family: inherit;font-size: inherit;line-height:
      inherit;padding: calc(0.667em + 2px) calc(1.333em + 2px);text-decoration:
      none;}.has-black-color{color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-color{color:
      var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-color{color:
      var(--wp--preset--color--white) !important;}.has-pale-pink-color{color:
      var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-color{color:
      var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-color{color:
      var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-color{color:
      var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-color{color:
      var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-color{color:
      var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-color{color:
      var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-color{color:
      var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-color{color:
      var(--wp--preset--color--vivid-purple) !important;}.has-primary-color{color:
      var(--wp--preset--color--primary) !important;}.has-secondary-color{color:
      var(--wp--preset--color--secondary) !important;}.has-success-color{color:
      var(--wp--preset--color--success) !important;}.has-alert-color{color: var(--wp--preset--color--alert)
      !important;}.has-black-background-color{background-color: var(--wp--preset--color--black)
      !important;}.has-cyan-bluish-gray-background-color{background-color: var(--wp--preset--color--cyan-bluish-gray)
      !important;}.has-white-background-color{background-color: var(--wp--preset--color--white)
      !important;}.has-pale-pink-background-color{background-color: var(--wp--preset--color--pale-pink)
      !important;}.has-vivid-red-background-color{background-color: var(--wp--preset--color--vivid-red)
      !important;}.has-luminous-vivid-orange-background-color{background-color:
      var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-background-color{background-color:
      var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-background-color{background-color:
      var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-background-color{background-color:
      var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-background-color{background-color:
      var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-background-color{background-color:
      var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-background-color{background-color:
      var(--wp--preset--color--vivid-purple) !important;}.has-primary-background-color{background-color:
      var(--wp--preset--color--primary) !important;}.has-secondary-background-color{background-color:
      var(--wp--preset--color--secondary) !important;}.has-success-background-color{background-color:
      var(--wp--preset--color--success) !important;}.has-alert-background-color{background-color:
      var(--wp--preset--color--alert) !important;}.has-black-border-color{border-color:
      var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-border-color{border-color:
      var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-border-color{border-color:
      var(--wp--preset--color--white) !important;}.has-pale-pink-border-color{border-color:
      var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-border-color{border-color:
      var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-border-color{border-color:
      var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-border-color{border-color:
      var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-border-color{border-color:
      var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-border-color{border-color:
      var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-border-color{border-color:
      var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-border-color{border-color:
      var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-border-color{border-color:
      var(--wp--preset--color--vivid-purple) !important;}.has-primary-border-color{border-color:
      var(--wp--preset--color--primary) !important;}.has-secondary-border-color{border-color:
      var(--wp--preset--color--secondary) !important;}.has-success-border-color{border-color:
      var(--wp--preset--color--success) !important;}.has-alert-border-color{border-color:
      var(--wp--preset--color--alert) !important;}.has-vivid-cyan-blue-to-vivid-purple-gradient-background{background:
      var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;}.has-light-green-cyan-to-vivid-green-cyan-gradient-background{background:
      var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;}.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background{background:
      var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange)
      !important;}.has-luminous-vivid-orange-to-vivid-red-gradient-background{background:
      var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;}.has-very-light-gray-to-cyan-bluish-gray-gradient-background{background:
      var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;}.has-cool-to-warm-spectrum-gradient-background{background:
      var(--wp--preset--gradient--cool-to-warm-spectrum) !important;}.has-blush-light-purple-gradient-background{background:
      var(--wp--preset--gradient--blush-light-purple) !important;}.has-blush-bordeaux-gradient-background{background:
      var(--wp--preset--gradient--blush-bordeaux) !important;}.has-luminous-dusk-gradient-background{background:
      var(--wp--preset--gradient--luminous-dusk) !important;}.has-pale-ocean-gradient-background{background:
      var(--wp--preset--gradient--pale-ocean) !important;}.has-electric-grass-gradient-background{background:
      var(--wp--preset--gradient--electric-grass) !important;}.has-midnight-gradient-background{background:
      var(--wp--preset--gradient--midnight) !important;}.has-small-font-size{font-size:
      var(--wp--preset--font-size--small) !important;}.has-medium-font-size{font-size:
      var(--wp--preset--font-size--medium) !important;}.has-large-font-size{font-size:
      var(--wp--preset--font-size--large) !important;}.has-x-large-font-size{font-size:
      var(--wp--preset--font-size--x-large) !important;}
    </style>
    <script type="text/javascript" id="wp-hooks-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/hooks.min.js') }}">
    </script>
    <script type="text/javascript" id="wp-i18n-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/i18n.min.js') }}">
    </script>
    <script type="text/javascript" id="wp-i18n-js-after" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Awp.i18n.setLocaleData%28%20%7B%20%27text%20direction%5Cu0004ltr%27%3A%20%5B%20%27ltr%27%20%5D%20%7D%20%29%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <script type="text/javascript" id="swv-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/index.js') }}">
    </script>
    <script type="text/javascript" id="contact-form-7-js-translations" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0A%28%20function%28%20domain%2C%20translations%20%29%20%7B%0A%09var%20localeData%20%3D%20translations.locale_data%5B%20domain%20%5D%20%7C%7C%20translations.locale_data.messages%3B%0A%09localeData%5B%22%22%5D.domain%20%3D%20domain%3B%0A%09wp.i18n.setLocaleData%28%20localeData%2C%20domain%20%29%3B%0A%7D%20%29%28%20%22contact-form-7%22%2C%20%7B%22translation-revision-date%22%3A%222024-08-11%2013%3A44%3A17%2B0000%22%2C%22generator%22%3A%22GlotPress%5C%2F4.0.1%22%2C%22domain%22%3A%22messages%22%2C%22locale_data%22%3A%7B%22messages%22%3A%7B%22%22%3A%7B%22domain%22%3A%22messages%22%2C%22plural-forms%22%3A%22nplurals%3D1%3B%20plural%3D0%3B%22%2C%22lang%22%3A%22vi_VN%22%7D%2C%22This%20contact%20form%20is%20placed%20in%20the%20wrong%20place.%22%3A%5B%22Bi%5Cu1ec3u%20m%5Cu1eabu%20li%5Cu00ean%20h%5Cu1ec7%20n%5Cu00e0y%20%5Cu0111%5Cu01b0%5Cu1ee3c%20%5Cu0111%5Cu1eb7t%20sai%20v%5Cu1ecb%20tr%5Cu00ed.%22%5D%2C%22Error%3A%22%3A%5B%22L%5Cu1ed7i%3A%22%5D%7D%7D%2C%22comment%22%3A%7B%22reference%22%3A%22includes%5C%2Fjs%5C%2Findex.js%22%7D%7D%20%29%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <script type="text/javascript" id="contact-form-7-js-before" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Avar%20wpcf7%20%3D%20%7B%0A%20%20%20%20%22api%22%3A%20%7B%0A%20%20%20%20%20%20%20%20%22root%22%3A%20%22https%3A%5C%2F%5C%2Fnt-tech.vn%5C%2Fwp-json%5C%2F%22%2C%0A%20%20%20%20%20%20%20%20%22namespace%22%3A%20%22contact-form-7%5C%2Fv1%22%0A%20%20%20%20%7D%2C%0A%20%20%20%20%22cached%22%3A%201%0A%7D%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <!-- <script type="text/javascript" id="contact-form-7-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/index2.js') }}">
    </script> -->
    <script type="text/javascript" id="woocommerce-js-extra" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Avar%20woocommerce_params%20%3D%20%7B%22ajax_url%22%3A%22%5C%2Fwp-admin%5C%2Fadmin-ajax.php%22%2C%22wc_ajax_url%22%3A%22%5C%2F%3Fwc-ajax%3D%25%25endpoint%25%25%22%2C%22i18n_password_show%22%3A%22Hi%5Cu1ec3n%20th%5Cu1ecb%20m%5Cu1eadt%20kh%5Cu1ea9u%22%2C%22i18n_password_hide%22%3A%22%5Cu1ea8n%20m%5Cu1eadt%20kh%5Cu1ea9u%22%7D%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <script type="text/javascript" id="woocommerce-js" data-wp-strategy="defer"
    data-loading-method="user-interaction" data-src="{{ asset('themes/assets/js/woocommerce.min.js') }}">
    </script>
    <script type="text/javascript" id="flatsome-instant-page-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/flatsome-instant-page.js') }}">
    </script>
    <script type="text/javascript" id="sourcebuster-js-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/sourcebuster.min.js') }}">
    </script>
    <script type="text/javascript" id="wc-order-attribution-js-extra" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Avar%20wc_order_attribution%20%3D%20%7B%22params%22%3A%7B%22lifetime%22%3A1.0e-5%2C%22session%22%3A30%2C%22base64%22%3Afalse%2C%22ajaxurl%22%3A%22https%3A%5C%2F%5C%2Fnt-tech.vn%5C%2Fwp-admin%5C%2Fadmin-ajax.php%22%2C%22prefix%22%3A%22wc_order_attribution_%22%2C%22allowTracking%22%3Atrue%7D%2C%22fields%22%3A%7B%22source_type%22%3A%22current.typ%22%2C%22referrer%22%3A%22current_add.rf%22%2C%22utm_campaign%22%3A%22current.cmp%22%2C%22utm_source%22%3A%22current.src%22%2C%22utm_medium%22%3A%22current.mdm%22%2C%22utm_content%22%3A%22current.cnt%22%2C%22utm_id%22%3A%22current.id%22%2C%22utm_term%22%3A%22current.trm%22%2C%22utm_source_platform%22%3A%22current.plt%22%2C%22utm_creative_format%22%3A%22current.fmt%22%2C%22utm_marketing_tactic%22%3A%22current.tct%22%2C%22session_entry%22%3A%22current_add.ep%22%2C%22session_start_time%22%3A%22current_add.fd%22%2C%22session_pages%22%3A%22session.pgs%22%2C%22session_count%22%3A%22udata.vst%22%2C%22user_agent%22%3A%22udata.uag%22%7D%7D%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <script type="text/javascript" id="wc-order-attribution-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/order-attribution.min.js') }}">
    </script>
    <script type="text/javascript" id="hoverIntent-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/hoverIntent.min.js') }}">
    </script>
    <script type="text/javascript" id="flatsome-js-js-extra" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Avar%20flatsomeVars%20%3D%20%7B%22theme%22%3A%7B%22version%22%3A%223.19.15%22%7D%2C%22ajaxurl%22%3A%22https%3A%5C%2F%5C%2Fnt-tech.vn%5C%2Fwp-admin%5C%2Fadmin-ajax.php%22%2C%22rtl%22%3A%22%22%2C%22sticky_height%22%3A%2270%22%2C%22stickyHeaderHeight%22%3A%220%22%2C%22scrollPaddingTop%22%3A%220%22%2C%22assets_url%22%3A%22https%3A%5C%2F%5C%2Fnt-tech.vn%5C%2Fwp-content%5C%2Fthemes%5C%2Fflatsome%5C%2Fassets%5C%2F%22%2C%22lightbox%22%3A%7B%22close_markup%22%3A%22%3Cbutton%20title%3D%5C%22%25title%25%5C%22%20type%3D%5C%22button%5C%22%20class%3D%5C%22mfp-close%5C%22%3E%3Csvg%20xmlns%3D%5C%22http%3A%5C%2F%5C%2Fwww.w3.org%5C%2F2000%5C%2Fsvg%5C%22%20width%3D%5C%2228%5C%22%20height%3D%5C%2228%5C%22%20viewBox%3D%5C%220%200%2024%2024%5C%22%20fill%3D%5C%22none%5C%22%20stroke%3D%5C%22currentColor%5C%22%20stroke-width%3D%5C%222%5C%22%20stroke-linecap%3D%5C%22round%5C%22%20stroke-linejoin%3D%5C%22round%5C%22%20class%3D%5C%22feather%20feather-x%5C%22%3E%3Cline%20x1%3D%5C%2218%5C%22%20y1%3D%5C%226%5C%22%20x2%3D%5C%226%5C%22%20y2%3D%5C%2218%5C%22%3E%3C%5C%2Fline%3E%3Cline%20x1%3D%5C%226%5C%22%20y1%3D%5C%226%5C%22%20x2%3D%5C%2218%5C%22%20y2%3D%5C%2218%5C%22%3E%3C%5C%2Fline%3E%3C%5C%2Fsvg%3E%3C%5C%2Fbutton%3E%22%2C%22close_btn_inside%22%3Afalse%7D%2C%22user%22%3A%7B%22can_edit_pages%22%3Afalse%7D%2C%22i18n%22%3A%7B%22mainMenu%22%3A%22Menu%20ch%5Cu00ednh%22%2C%22toggleButton%22%3A%22Chuy%5Cu1ec3n%20%5Cu0111%5Cu1ed5i%22%7D%2C%22options%22%3A%7B%22cookie_notice_version%22%3A%221%22%2C%22swatches_layout%22%3Afalse%2C%22swatches_disable_deselect%22%3Afalse%2C%22swatches_box_select_event%22%3Afalse%2C%22swatches_box_behavior_selected%22%3Afalse%2C%22swatches_box_update_urls%22%3A%221%22%2C%22swatches_box_reset%22%3Afalse%2C%22swatches_box_reset_limited%22%3Afalse%2C%22swatches_box_reset_extent%22%3Afalse%2C%22swatches_box_reset_time%22%3A300%2C%22search_result_latency%22%3A%220%22%7D%2C%22is_mini_cart_reveal%22%3A%221%22%7D%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <script type="text/javascript" id="flatsome-js-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/flatsome.js') }}">
    </script>
    <script type="text/javascript" id="flatsome-swatches-frontend-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/flatsome-swatches-frontend.js') }}">
    </script>
    <script type="text/javascript" id="flatsome-variation-images-frontend-js"
    data-loading-method="user-interaction" data-src="{{ asset('themes/assets/js/flatsome-variation-images-frontend.js') }}">
    </script>
    <script type="text/javascript" id="google-recaptcha-js" data-loading-method="user-interaction"
    data-src="https://www.google.com/recaptcha/api.js">
    </script>
    <script type="text/javascript" id="wp-polyfill-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/wp-polyfill.min.js') }}">
    </script>
    <script type="text/javascript" id="wpcf7-recaptcha-js-before" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Avar%20wpcf7_recaptcha%20%3D%20%7B%0A%20%20%20%20%22sitekey%22%3A%20%226LfTLTIrAAAAAPnXausfSmoI9Gu6X-vXJ3QbZ-vd%22%2C%0A%20%20%20%20%22actions%22%3A%20%7B%0A%20%20%20%20%20%20%20%20%22homepage%22%3A%20%22homepage%22%2C%0A%20%20%20%20%20%20%20%20%22contactform%22%3A%20%22contactform%22%0A%20%20%20%20%7D%0A%7D%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <script type="text/javascript" id="wpcf7-recaptcha-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/index.js') }}">
    </script>

    {{----}}
    <script type="text/javascript" id="googlesitekit-events-provider-contact-form-7-js"
    defer data-loading-method="user-interaction" data-src="{{ asset('themes/assets/js/googlesitekit-events-provider-contact-form-7-4ce15f19b39e8d338e84.js') }}">
    </script>
    <script type="text/javascript" id="googlesitekit-events-provider-woocommerce-js-before"
    data-loading-method="user-interaction" data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Awindow._googlesitekit.wcdata%20%3D%20window._googlesitekit.wcdata%20%7C%7C%20%7B%7D%3B%0Awindow._googlesitekit.wcdata.products%20%3D%20%5B%5D%3B%0Awindow._googlesitekit.wcdata.add_to_cart%20%3D%20null%3B%0Awindow._googlesitekit.wcdata.currency%20%3D%20%22VND%22%3B%0Awindow._googlesitekit.wcdata.eventsToTrack%20%3D%20%5B%22add_to_cart%22%2C%22purchase%22%5D%3B%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    <script type="text/javascript" id="googlesitekit-events-provider-woocommerce-js"
    defer data-loading-method="user-interaction" data-src="{{ asset('themes/assets/js/googlesitekit-events-provider-woocommerce-45c7b122796412f75851.js') }}">
    </script>

    <script type="text/javascript" id="flatsome-pjax-js-before" data-loading-method="user-interaction"
    data-src="data:text/javascript,%2F%2A%20%3C%21%5BCDATA%5B%20%2A%2F%0Avar%20flatsomePjax%20%3D%20%7B%22cache_bust%22%3Afalse%2C%22elements%22%3A%5B%22%23wrapper%22%5D%2C%22entries%22%3A%5B%7B%22selectors%22%3A%5B%22.product-brands-in-cat%20a%22%5D%2C%22processing_elements%22%3A%5B%22.shop-container%22%5D%2C%22scroll_to%22%3A%22.shop-container%22%7D%5D%2C%22scroll_to%22%3A%22%22%2C%22timeout%22%3A5000%7D%0A%2F%2A%20%5D%5D%3E%20%2A%2F">
    </script>
    

    <script type="text/javascript" id="flatsome-pjax-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/flatsome-pjax.js') }}">
    </script>
    <script type="text/javascript" id="flatsome-theme-woocommerce-js-js" data-loading-method="user-interaction"
    data-src="{{ asset('themes/assets/js/woocommerce.js') }}">
    </script>

    {{--
    <script type="text/javascript" id="gt_widget_script_32825730-js-before">
      /* <![CDATA[ */
      window.gtranslateSettings =
      /* document.write */
      window.gtranslateSettings || {};
      window.gtranslateSettings['32825730'] = {
        "default_language": "vi",
        "languages": ["en", "vi"],
        "url_structure": "none",
        "flag_style": "3d",
        "flag_size": 24,
        "alt_flags": [],
        "flags_location": "\/wp-content\/plugins\/gtranslate\/flags\/"
      };
      /* ]]> */
      
    </script>
    <script src="{{ asset('themes/assets/js/base.js') }}"
    data-no-optimize="1" data-no-minify="1" data-gt-orig-url="/" data-gt-orig-domain="nt-tech.vn"
    data-gt-widget-id="32825730" defer>
    </script>
    --}}


    <script>
      !
      function(e) {
        "function" == typeof define && define.amd ? define(e) : e()
      } (function() { !
        function() {
          var e, t = !1,
          n = !1,
          r = Array.from(document.querySelectorAll("script[data-loading-method][data-src]")),
          o = r.filter(function(e) {
            return "idle" === e.dataset.loadingMethod
          }),
          a = r.filter(function(e) {
            return "user-interaction" === e.dataset.loadingMethod
          }),
          i = document.querySelectorAll("link[data-href]");
          if (r.length || i.length) {
            var c = ["readystatechange", "DOMContentLoaded", "load"],
            u = {
              readystatechange: [],
              DOMContentLoaded: [],
              load: []
            },
            l = !1,
            d = EventTarget.prototype.addEventListener;
            EventTarget.prototype.addEventListener = function(e, t, n) {
              if (!l || !c.includes(e)) return d.call(this, e, t, n);
              u[e].push({
                target: this,
                listener: t,
                options: n
              })
            };
            var s = [{
              event: "click",
              target: document
            },
            {
              event: "mousemove",
              target: document
            },
            {
              event: "keydown",
              target: document
            },
            {
              event: "touchstart",
              target: document
            },
            {
              event: "touchmove",
              target: document
            },
            {
              event: "scroll",
              target: window
            }],
            f = function(e) {
              s.forEach(function(t) {
                return t.target.addEventListener(t.event, e, {
                  passive: !0
                })
              })
            },
            v = function(e) {
              s.forEach(function(t) {
                return t.target.removeEventListener(t.event, e)
              })
            };
            window.requestIdleCallback = window.requestIdleCallback ||
            function(e) {
              return setTimeout(function() {
                var t = Date.now();
                e({
                  didTimeout: !1,
                  timeRemaining: function() {
                    return Math.max(0, 50 - (Date.now() - t))
                  }
                })
              },
              1)
            };
            var g = [],
            h = function(e) {
              return g.push(e)
            };
            document.addEventListener("click", h, {
              passive: !0
            }),
            o.length && window.requestIdleCallback(function() {
              return m(o)
            }),
            a.length && (f(y), e = setTimeout(y, 5e3)),
            f(function e() {
              i.forEach(function(e) {
                e.href = e.getAttribute("data-href"),
                e.removeAttribute("data-href")
              }),
              v(e)
            })
          }
          function m(e) {
            e.forEach(function(e) {
              var t = e.getAttribute("data-src");
              if (!t.includes("data:")) {
                var n = document.createElement("link");
                n.rel = "preload",
                n.as = "script",
                n.href = t,
                document.head.appendChild(n)
              }
            }),
            function r(o) {
              if (o > e.length - 1) n || (window.jQuery && t && window.jQuery.holdReady(!1), c.forEach(function(e) {
                u[e].forEach(function(t) {
                  var n = t.target,
                  r = t.listener;
                  try {
                    var o = new Event(e, {
                      bubbles: !0,
                      cancelable: !0
                    });
                    r.call(n, o)
                  } catch(t) {
                    console.error("Error executing " + e + " listener:", t)
                  }
                }),
                u[e].length = 0
              }), document.removeEventListener("click", h), g.forEach(function(e) {
                var t;
                return null == (t = e.target) ? void 0 : t.dispatchEvent(new MouseEvent("click", {
                  bubbles: !0,
                  cancelable: !0,
                  clientX: e.clientX,
                  clientY: e.clientY
                }))
              }), g.length = 0, n = !0);
              else {
                var a = e[o].getAttribute("data-src");
                window.jQuery && "function" == typeof window.jQuery.holdReady && !t && (window.jQuery.holdReady(!0), t = !0),
                window.requestIdleCallback(function() {
                  var e = document.createElement("script");
                  l = !0;
                  var t = setTimeout(function() {
                    l && (l = !1, r(o + 1))
                  },
                  1500);
                  e.onload = function() {
                    clearTimeout(t),
                    l = !1,
                    r(o + 1)
                  },
                  e.onerror = function() {
                    clearTimeout(t),
                    l = !1,
                    r(o + 1)
                  },
                  e.src = a,
                  document.head.appendChild(e)
                })
              }
            } (0)
          }
          function y() {
            e && clearTimeout(e),
            v(y),
            m(a)
          }
        } (),
        [{
          selector: "video[data-lazy-src],iframe[data-lazy-src]",
          callback: function(e) {
            return function(t) {
              if (t.isIntersecting) {
                var n = t.target.getAttribute("data-lazy-src");
                t.target.setAttribute("src", n),
                e.unobserve(t.target)
              }
            }
          }
        },
        {
          selector: ".flying-press-lazy-bg",
          callback: function(e) {
            return function(t) {
              t.isIntersecting && (t.target.classList.remove("flying-press-lazy-bg"), e.unobserve(t.target))
            }
          }
        },
        {
          selector: '[style*="content-visibility"]',
          callback: function(e) {
            return function(t) {
              t.isIntersecting && (t.target.style.removeProperty("content-visibility"), t.target.style.removeProperty("contain-intrinsic-size"), e.unobserve(t.target))
            }
          }
        }].forEach(function(e) {
          var t = e.selector,
          n = e.callback,
          r = new IntersectionObserver(function(e) {
            e.forEach(n(r))
          },
          {
            rootMargin: "300px"
          });
          document.querySelectorAll(t).forEach(function(e) {
            return r.observe(e)
          })
        })
      });
    </script>

    <style>
      /* Ẩn toàn bộ dropdown Google Translate + logo */
      #google_translate_element, 
      #google_translate_element *, 
      .goog-te-gadget, 
      .goog-te-gadget *,
      .goog-te-banner-frame.skiptranslate,
      .VIpgJd-ZVi9od-l4eHX-hSRGPd,
      .VIpgJd-ZVi9od-l4eHX-hSRGPd * {
        display: none !important;
      }

      /* Fix push layout */
      body { top: 0 !important; }

      /* Style nút EN/FR */
      .gt-btn {
        display: inline-block;
        background: #f2f2f2;
        padding: 6px 12px;
        border-radius: 6px;
        margin-left: 5px;
        font-size: 14px;
        text-decoration: none;
        color: #333;
        border: 1px solid #ccc;
        font-weight: 500;
        transition: 0.2s;
      }

      .gt-btn:hover {
        background: #e5e5e5;
        border-color: #888;
      }

      .gt-btn.gt-current {
        background: #4799b7;
        color: #fff !important;
        border-color: #4799b7;
      }

      .skiptranslate{display: none !important;}

      </style>

    <div id="google_translate_element" style="display:none;"></div>

    <script>
    function googleTranslateElementInit2() {
        new google.translate.TranslateElement(
            {
                pageLanguage: 'vi',
                includedLanguages: 'vi,en',
                autoDisplay: false
            },
            'google_translate_element'
        );
    }

    // GTranslate custom click handler
    document.addEventListener("click", function(e) {
        if (e.target.classList.contains("gt-btn")) {
            e.preventDefault();
            const lang = e.target.getAttribute("data-gt-lang");

            const select = document.querySelector(".goog-te-combo");
            if (select) {
                select.value = lang;
                select.dispatchEvent(new Event("change"));

                document.querySelectorAll(".gt-btn").forEach(btn => btn.classList.remove("gt-current"));
                e.target.classList.add("gt-current");
            }
        }
    });
    </script>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit2"></script>

  </body>
</html>