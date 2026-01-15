@php
    $seo_title = $seo_title ?? ($web_information->information->seo_title ?? '');
    $seo_keyword = $seo_keyword ?? ($web_information->information->seo_keyword ?? '');
    $seo_description = $seo_description ?? ($web_information->information->seo_description ?? '');
    $seo_image = $seo_image ?? ($web_information->image->seo_og_image ?? '');
@endphp
<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="pingback" href="https://gofly-wp.egenstheme.com/xmlrpc.php">
    <title>
      {{$seo_title}}
    </title>
    <meta name="description" content="{{$seo_description}}"/>
    <meta name="keyword" content="{{$seo_keyword}}"/>
    <meta property="og:image" content="{{$seo_image}}" />
    <meta property="og:image:secure_url" content="{{$seo_image}}" />
    <meta name='robots' content='max-image-preview:large' />
    <style>
      img:is([sizes="auto" i], [sizes^="auto," i]) { contain-intrinsic-size:
      3000px 1500px }
    </style>
    <link rel='dns-prefetch' href='//fonts.googleapis.com' />
    <link rel='dns-prefetch' href='//use.fontawesome.com' />
    <link rel="alternate" type="application/rss+xml" title="{{$seo_title}}"
    href="https://gofly-wp.egenstheme.com/feed/" />
    <!-- <link rel="alternate" type="application/rss+xml" title="{{$seo_title}}"
    href="https://gofly-wp.egenstheme.com/comments/feed/" /> -->
    <script type="text/javascript">
      /* <![CDATA[ */
      window._wpemojiSettings = {
        "baseUrl": "https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/72x72\/",
        "ext": ".png",
        "svgUrl": "https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/svg\/",
        "svgExt": ".svg",
        "source": {
          "concatemoji": "{{ asset('themes/travel/js/wp-emoji-release.min.js') }}"
        }
      };
      /*! This file is auto-generated */
      !
      function(s, n) {
        var o, i, e;
        function c(e) {
          try {
            var t = {
              supportTests: e,
              timestamp: (new Date).valueOf()
            };
            sessionStorage.setItem(o, JSON.stringify(t))
          } catch(e) {}
        }
        function p(e, t, n) {
          e.clearRect(0, 0, e.canvas.width, e.canvas.height),
          e.fillText(t, 0, 0);
          var t = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data),
          a = (e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(n, 0, 0), new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data));
          return t.every(function(e, t) {
            return e === a[t]
          })
        }
        function u(e, t) {
          e.clearRect(0, 0, e.canvas.width, e.canvas.height),
          e.fillText(t, 0, 0);
          for (var n = e.getImageData(16, 16, 1, 1), a = 0; a < n.data.length; a++) if (0 !== n.data[a]) return ! 1;
          return ! 0
        }
        function f(e, t, n, a) {
          switch (t) {
          case "flag":
            return n(e, "\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f", "\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f") ? !1 : !n(e, "\ud83c\udde8\ud83c\uddf6", "\ud83c\udde8\u200b\ud83c\uddf6") && !n(e, "\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f", "\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f");
          case "emoji":
            return ! a(e, "\ud83e\udedf")
          }
          return ! 1
        }
        function g(e, t, n, a) {
          var r = "undefined" != typeof WorkerGlobalScope && self instanceof WorkerGlobalScope ? new OffscreenCanvas(300, 150) : s.createElement("canvas"),
          o = r.getContext("2d", {
            willReadFrequently: !0
          }),
          i = (o.textBaseline = "top", o.font = "600 32px Arial", {});
          return e.forEach(function(e) {
            i[e] = t(o, e, n, a)
          }),
          i
        }
        function t(e) {
          var t = s.createElement("script");
          t.src = e,
          t.defer = !0,
          s.head.appendChild(t)
        }
        "undefined" != typeof Promise && (o = "wpEmojiSettingsSupports", i = ["flag", "emoji"], n.supports = {
          everything: !0,
          everythingExceptFlag: !0
        },
        e = new Promise(function(e) {
          s.addEventListener("DOMContentLoaded", e, {
            once: !0
          })
        }), new Promise(function(t) {
          var n = function() {
            try {
              var e = JSON.parse(sessionStorage.getItem(o));
              if ("object" == typeof e && "number" == typeof e.timestamp && (new Date).valueOf() < e.timestamp + 604800 && "object" == typeof e.supportTests) return e.supportTests
            } catch(e) {}
            return null
          } ();
          if (!n) {
            if ("undefined" != typeof Worker && "undefined" != typeof OffscreenCanvas && "undefined" != typeof URL && URL.createObjectURL && "undefined" != typeof Blob) try {
              var e = "postMessage(" + g.toString() + "(" + [JSON.stringify(i), f.toString(), p.toString(), u.toString()].join(",") + "));",
              a = new Blob([e], {
                type: "text/javascript"
              }),
              r = new Worker(URL.createObjectURL(a), {
                name: "wpTestEmojiSupports"
              });
              return void(r.onmessage = function(e) {
                c(n = e.data),
                r.terminate(),
                t(n)
              })
            } catch(e) {}
            c(n = g(i, f, p, u))
          }
          t(n)
        }).then(function(e) {
          for (var t in e) n.supports[t] = e[t],
          n.supports.everything = n.supports.everything && n.supports[t],
          "flag" !== t && (n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && n.supports[t]);
          n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && !n.supports.flag,
          n.DOMReady = !1,
          n.readyCallback = function() {
            n.DOMReady = !0
          }
        }).then(function() {
          return e
        }).then(function() {
          var e;
          n.supports.everything || (n.readyCallback(), (e = n.source || {}).concatemoji ? t(e.concatemoji) : e.wpemoji && e.twemoji && (t(e.twemoji), t(e.wpemoji)))
        }))
      } ((window, document), window._wpemojiSettings);
      /* ]]> */
      
    </script>
    <style id='wp-emoji-styles-inline-css' type='text/css'>
      img.wp-smiley, img.emoji { display: inline !important; border: none !important;
      box-shadow: none !important; height: 1em !important; width: 1em !important;
      margin: 0 0.07em !important; vertical-align: -0.1em !important; background:
      none !important; padding: 0 !important; }
    </style>
    <style id='classic-theme-styles-inline-css' type='text/css'>
      /*! This file is auto-generated */ .wp-block-button__link{color:#fff;background-color:#32373c;border-radius:9999px;box-shadow:none;text-decoration:none;padding:calc(.667em
      + 2px) calc(1.333em + 2px);font-size:1.125em}.wp-block-file__button{background:#32373c;color:#fff;text-decoration:none}
    </style>
    <style id='global-styles-inline-css' type='text/css'>
      :root{--wp--preset--aspect-ratio--square: 1;--wp--preset--aspect-ratio--4-3:
      4/3;--wp--preset--aspect-ratio--3-4: 3/4;--wp--preset--aspect-ratio--3-2:
      3/2;--wp--preset--aspect-ratio--2-3: 2/3;--wp--preset--aspect-ratio--16-9:
      16/9;--wp--preset--aspect-ratio--9-16: 9/16;--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple:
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
      0px rgba(0, 0, 0, 1);}:where(.is-layout-flex){gap: 0.5em;}:where(.is-layout-grid){gap:
      0.5em;}body .is-layout-flex{display: flex;}.is-layout-flex{flex-wrap: wrap;align-items:
      center;}.is-layout-flex > :is(*, div){margin: 0;}body .is-layout-grid{display:
      grid;}.is-layout-grid > :is(*, div){margin: 0;}:where(.wp-block-columns.is-layout-flex){gap:
      2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;}:where(.wp-block-post-template.is-layout-flex){gap:
      1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;}.has-vivid-cyan-blue-to-vivid-purple-gradient-background{background:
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
      var(--wp--preset--font-size--x-large) !important;} :where(.wp-block-post-template.is-layout-flex){gap:
      1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;} :where(.wp-block-columns.is-layout-flex){gap:
      2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;} :root :where(.wp-block-pullquote){font-size:
      1.5em;line-height: 1.6;}
      ul.elementor-icon-list-items{list-style: none;padding-left: 0;}
    </style>
    <link rel='stylesheet' id='contact-form-7-css' href="{{ asset('themes/travel/css/styles.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='review-rating-style-css' href="{{ asset('themes/travel/css/review-rating.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='woocommerce-layout-css' href="{{ asset('themes/travel/css/woocommerce-layout.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='woocommerce-smallscreen-css' href="{{ asset('themes/travel/css/woocommerce-smallscreen.css') }}"
    type='text/css' media='only screen and (max-width: 768px)' />
    <link rel='stylesheet' id='woocommerce-general-css' href="{{ asset('themes/travel/css/woocommerce.css') }}"
    type='text/css' media='all' />
    <style id='woocommerce-inline-inline-css' type='text/css'>
      .woocommerce form .form-row .required { visibility: visible; }
    </style>
    <link rel='stylesheet' id='brands-styles-css' href="{{ asset('themes/travel/css/brands.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='egns-fonts-css' href='https://fonts.googleapis.com/css2?family=Courgette&#038;family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&#038;family=Roboto:ital,wght@0,100..900;1,100..900&#038;display=swap'
    type='text/css' media='all' />
    <link rel='stylesheet' id='bootstrap-icons-css' href="{{ asset('themes/travel/css/bootstrap-icons.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='boxicons-css' href="{{ asset('themes/travel/css/boxicons.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='swiper-bundle-css' href="{{ asset('themes/travel/css/swiper-bundle.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='egns-nice-select-css' href="{{ asset('themes/travel/css/nice-select.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='dropzone-css' href="{{ asset('themes/travel/css/dropzone.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='egns-slick-theme-select-css' href="{{ asset('themes/travel/css/slick.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='egns-slick-select-css' href="{{ asset('themes/travel/css/slick-theme.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='egns-daterangepicker-css' href="{{ asset('themes/travel/css/daterangepicker.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='animate-css' href="{{ asset('themes/travel/css/animate.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='fancybox-css' href="{{ asset('themes/travel/css/jquery.fancybox.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='openstreetmap-css' href="{{ asset('themes/travel/css/leaflet.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='egns-ui-css' href="{{ asset('themes/travel/css/jquery-ui.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='calendar-css' href="{{ asset('themes/travel/css/calendar-css.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='bootstrap-css' href="{{ asset('themes/travel/css/bootstrap.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='blog-page-css' href="{{ asset('themes/travel/css/blog-and-pages.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='WooCommerce-css' href="{{ asset('themes/travel/css/woocommerce-custom.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='egns-style-css' href="{{ asset('themes/travel/css/style.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='egns-theme-css' href="{{ asset('themes/travel/css/style2.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='fa5-css' href="https://use.fontawesome.com/releases/v5.13.0/css/all.css"
    type='text/css' media='all' />
    <link rel='stylesheet' id='fa5-v4-shims-css' href="https://use.fontawesome.com/releases/v5.13.0/css/v4-shims.css"
    type='text/css' media='all' />
    <link rel='stylesheet' id='wp-blocks-library-css' href="{{ asset('themes/travel/css/style.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='gofly-widgets-css' href="{{ asset('themes/travel/css/el-widgets.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-frontend-css' href="{{ asset('themes/travel/css/frontend.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-9-css' href="{{ asset('themes/travel/css/post-9.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='widget-heading-css' href="{{ asset('themes/travel/css/widget-heading.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='widget-image-css' href="{{ asset('themes/travel/css/widget-image.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='widget-icon-box-css' href="{{ asset('themes/travel/css/widget-icon-box.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-66-css' href="{{ asset('themes/travel/css/post-66.css') }}" type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-80-css' href="{{ asset('themes/travel/css/post-80.css') }}" type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-82-css' href="{{ asset('themes/travel/css/post-82.css') }}" type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-3371-css' href="{{ asset('themes/travel/css/post-3371.css') }}" type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-3227-css' href="{{ asset('themes/travel/css/post-3227.css') }}" type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-4757-css' href="{{ asset('themes/travel/css/post-4757.css') }}" type='text/css' media='all' />

    <link rel='stylesheet' id='elementor-post-5536-css' href="{{ asset('themes/travel/css/post-5536.css') }}" type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-roboto-css' href="{{ asset('themes/travel/css/roboto.css') }}" type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-robotoslab-css' href="{{ asset('themes/travel/css/robotoslab.css') }}" type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-poppins-css' href="{{ asset('themes/travel/css/poppins.css') }}"
    type='text/css' media='all' />
    <script type="text/javascript" src="{{ asset('themes/travel/js/jquery.min.js') }}"
    id="jquery-core-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/jquery-migrate.min.js') }}"
    id="jquery-migrate-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/jquery.blockUI.min.js') }}"
    id="wc-jquery-blockui-js" defer="defer" data-wp-strategy="defer">
    </script>
    <script type="text/javascript" id="wc-add-to-cart-js-extra">
      /* <![CDATA[ */
      var wc_add_to_cart_params = {
        "ajax_url": "\/wp-admin\/admin-ajax.php",
        "wc_ajax_url": "\/?wc-ajax=%%endpoint%%",
        "i18n_view_cart": "View cart",
        "cart_url": "https:\/\/gofly-wp.egenstheme.com\/cart\/",
        "is_cart": "",
        "cart_redirect_after_add": "no"
      };
      /* ]]> */
      
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/add-to-cart.min.js') }}"
    id="wc-add-to-cart-js" defer="defer" data-wp-strategy="defer">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/js.cookie.min.js') }}"
    id="wc-js-cookie-js" defer="defer" data-wp-strategy="defer">
    </script>
    <script type="text/javascript" id="woocommerce-js-extra">
      /* <![CDATA[ */
      var woocommerce_params = {
        "ajax_url": "\/wp-admin\/admin-ajax.php",
        "wc_ajax_url": "\/?wc-ajax=%%endpoint%%",
        "i18n_password_show": "Show password",
        "i18n_password_hide": "Hide password"
      };
      /* ]]> */
      
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/woocommerce.min.js') }}"
    id="woocommerce-js" defer="defer" data-wp-strategy="defer">
    </script>

    <meta name="generator" content="Laravel" />

    <link rel="canonical" href="{{ url('/') }}"
    />
    <link rel='shortlink' href="{{ url('/') }}" />

    <noscript>
      <style>
        .woocommerce-product-gallery{ opacity: 1 !important; }
      </style>
    </noscript>
    <meta name="generator" content="">
    <style>
      .e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
      .e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload)
      * {  } @media screen and (max-height:
      1024px) { .e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
      .e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload)
      * {  } } @media screen and (max-height:
      640px) { .e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
      .e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload)
      * {  } }
    </style>
    <style>
      .image-icon{width: 50px;}
    </style>
    <style type="text/css">
      header.style-1 .company-logo img,header.style-2 .company-logo img,header.style-3
      .company-logo img,header.style-4 .company-logo img{width:160px!important;}header.style-1
      .mobile-logo-area .mobile-logo-wrap img{width:130px!important;}
    </style>
    <link rel="icon" href="{{ $web_information->image->favicon ?? '' }}"
    sizes="32x32" />
    <link rel="icon" href="{{ $web_information->image->favicon ?? '' }}"
    sizes="192x192" />
    <link rel="apple-touch-icon" href="{{ $web_information->image->favicon ?? '' }}"
    />
  </head>
  
  <body class="wp-singular page-template page-template-elementor_header_footer page page-id-66 wp-theme-gofly tt-magic-cursor industry-home theme-gofly woocommerce-no-js elementor-default elementor-template-full-width elementor-kit-9 elementor-page elementor-page-66 elementor-page-80 elementor-page-82 elementor-page-3371 elementor-page-5536 elementor-page-4757">
    <div id="magic-cursor">
      <div id="ball">
      </div>
    </div>
    
    <!-- start #app -->
    <div id="app">
      <div class="progress-wrap progress-header_two">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
          <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
        <svg class="arrow" width="22" height="25" viewBox="0 0 24 23" xmlns="http://www.w3.org/2000/svg">
          <path d="M0.556131 11.4439L11.8139 0.186067L13.9214 2.29352L13.9422 20.6852L9.70638 20.7061L9.76793 8.22168L3.6064 14.4941L0.556131 11.4439Z">
          </path>
          <path d="M23.1276 11.4999L16.0288 4.40105L15.9991 10.4203L20.1031 14.5243L23.1276 11.4999Z">
          </path>
        </svg>
      </div>
      
      @include('frontend.element.header')

      <div data-elementor-type="wp-page" data-elementor-id="66" class="elementor elementor-66 elementor-80 elementor-82 elementor-3371 elementor-5536 elementor-4757">
        
        @yield('content')

      </div>

      @include('frontend.element.footer')
      
    </div>
    <!-- close #app div from header.php -->
    <script data-cfasync="false" src="{{ asset('themes/travel/js/email-decode.min.js') }}">
    </script>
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
                "href_matches": ["\/wp-*.php", "\/wp-admin\/*", "\/wp-content\/uploads\/*", "\/wp-content\/*", "\/wp-content\/plugins\/*", "\/wp-content\/themes\/gofly\/*", "\/*\\?(.+)"]
              }
            },
            {
              "not": {
                "selector_matches": "a[rel~=\"nofollow\"]"
              }
            },
            {
              "not": {
                "selector_matches": ".no-prefetch, .no-prefetch a"
              }
            }]
          },
          "eagerness": "conservative"
        }]
      }
    </script>
    <script>
      const lazyloadRunObserver = () =>{
        const lazyloadBackgrounds = document.querySelectorAll(".e-con.e-parent:not(.e-lazyloaded)");
        const lazyloadBackgroundObserver = new IntersectionObserver((entries) =>{
          entries.forEach((entry) =>{
            if (entry.isIntersecting) {
              let lazyloadBackground = entry.target;
              if (lazyloadBackground) {
                lazyloadBackground.classList.add('e-lazyloaded');
              }
              lazyloadBackgroundObserver.unobserve(entry.target);
            }
          });
        },
        {
          rootMargin: '200px 0px 200px 0px'
        });
        lazyloadBackgrounds.forEach((lazyloadBackground) =>{
          lazyloadBackgroundObserver.observe(lazyloadBackground);
        });
      };
      const events = ['DOMContentLoaded', 'elementor/lazyload/observe', ];
      events.forEach((event) =>{
        document.addEventListener(event, lazyloadRunObserver);
      });
    </script>
    <script type='text/javascript'>
      (function() {
        var c = document.body.className;
        c = c.replace(/woocommerce-no-js/, 'woocommerce-js');
        document.body.className = c;
      })();
    </script>
    <link rel='stylesheet' id='wc-blocks-style-css' href="{{ asset('themes/travel/css/wc-blocks.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-5106-css' href="{{ asset('themes/travel/css/post-5106.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-16-css' href="{{ asset('themes/travel/css/post-16.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='e-animation-push-css' href="{{ asset('themes/travel/css/e-animation-push.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='widget-social-icons-css' href="{{ asset('themes/travel/css/widget-social-icons.min.css') }}"
    type='text/css' media='all' />
    <link rel='stylesheet' id='e-apple-webkit-css' href="{{ asset('themes/travel/css/apple-webkit.min.css') }}"
    type='text/css' media='all' />
    <script type="text/javascript" src="{{ asset('themes/travel/js/hooks.min.js') }}"
    id="wp-hooks-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/i18n.min.js') }}"
    id="wp-i18n-js">
    </script>
    <script type="text/javascript" id="wp-i18n-js-after">
      /* <![CDATA[ */
      wp.i18n.setLocaleData({
        'text direction\u0004ltr': ['ltr']
      });
      /* ]]> */
      
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/index.js') }}"
    id="swv-js">
    </script>

    <script type="text/javascript" src="{{ asset('themes/travel/js/index2.js') }}" id="contact-form-7-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/review-rating.js') }}"
    id="review-rating-script-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/bootstrap.min.js') }}"
    id="bootstrap-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/popper.min.js') }}"
    id="popper-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/moment.min.js') }}"
    id="moment-js">
    </script>
    <script type="text/javascript" id="moment-js-after">
      /* <![CDATA[ */
      moment.updateLocale('en_US', {
        "months": ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
        "monthsShort": ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        "weekdays": ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
        "weekdaysShort": ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
        "week": {
          "dow": 1
        },
        "longDateFormat": {
          "LT": "g:i a",
          "LTS": null,
          "L": null,
          "LL": "F j, Y",
          "LLL": "F j, Y g:i a",
          "LLLL": null
        }
      });
      /* ]]> */
      
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/daterangepicker.min.js') }}"
    id="daterangepicker-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/dropzone-min.js') }}"
    id="dropzone-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/swiper-bundle.min.js') }}"
    id="swiper-slider-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/slick.js') }}"
    id="slick-slider-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/waypoints.min.js') }}"
    id="waypoints-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/jquery.counterup.min.js') }}"
    id="counterup-min-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/wow.min.js') }}"
    id="wow-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/range-slider.js') }}"
    id="range-slider-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/gsap.min.js') }}"
    id="gsap-min-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/ScrollTrigger.min.js') }}"
    id="scroll-trigger-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/jquery.nice-select.min.js') }}"
    id="egns-nice-select-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/jquery.fancybox.min.js') }}"
    id="fancybox-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/leaflet.js') }}"
    id="openstreetmap-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/select-dropdown.js') }}"
    id="egns-select-dropdown-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/custom-calendar.js') }}"
    id="custom-calendar-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/custom-range-calendar.js') }}"
    id="custom-range-calendar-js">
    </script>
    <script type="text/javascript" id="custom-main-js-extra">
      /* <![CDATA[ */

      // var localize_params = {};

      // var localize_params = {
      //   "sticky_header": "1",
      //   "ajaxurl": "/",
      //   "posts_per_page": "6",
      //   "author_id": "1",
      //   "nonce": "cbe301eb67",
      //   "min": "380",
      //   "max": "750",
      //   "exp_min": "10",
      //   "exp_max": "666",
      //   "hotel_min": "39",
      //   "hotel_max": "300",
      //   "layout": "",
      //   "symbol": "$"
      // };
      /* ]]> */
      
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/custom.js') }}" id="custom-main-js"></script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/sourcebuster.min.js') }}"
    id="sourcebuster-js-js">
    </script>
    <script type="text/javascript" id="wc-order-attribution-js-extra">
      /* <![CDATA[ */
      var wc_order_attribution = {
        "params": {
          "lifetime": 1.0e-5,
          "session": 30,
          "base64": false,
          "ajaxurl": "/",
          "prefix": "wc_order_attribution_",
          "allowTracking": true
        },
        "fields": {
          "source_type": "current.typ",
          "referrer": "current_add.rf",
          "utm_campaign": "current.cmp",
          "utm_source": "current.src",
          "utm_medium": "current.mdm",
          "utm_content": "current.cnt",
          "utm_id": "current.id",
          "utm_term": "current.trm",
          "utm_source_platform": "current.plt",
          "utm_creative_format": "current.fmt",
          "utm_marketing_tactic": "current.tct",
          "session_entry": "current_add.ep",
          "session_start_time": "current_add.fd",
          "session_pages": "session.pgs",
          "session_count": "udata.vst",
          "user_agent": "udata.uag"
        }
      };
      /* ]]> */
      
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/order-attribution.min.js') }}"
    id="wc-order-attribution-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/webpack.runtime.min.js') }}"
    id="elementor-webpack-runtime-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/frontend-modules.min.js') }}"
    id="elementor-frontend-modules-js">
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/core.min.js') }}"
    id="jquery-ui-core-js">
    </script>
    <script type="text/javascript" id="elementor-frontend-js-before">
      /* <![CDATA[ */
      var elementorFrontendConfig = {
        "environmentMode": {
          "edit": false,
          "wpPreview": false,
          "isScriptDebug": false
        },
        "i18n": {
          "shareOnFacebook": "Share on Facebook",
          "shareOnTwitter": "Share on Twitter",
          "pinIt": "Pin it",
          "download": "Download",
          "downloadImage": "Download image",
          "fullscreen": "Fullscreen",
          "zoom": "Zoom",
          "share": "Share",
          "playVideo": "Play Video",
          "previous": "Previous",
          "next": "Next",
          "close": "Close",
          "a11yCarouselPrevSlideMessage": "Previous slide",
          "a11yCarouselNextSlideMessage": "Next slide",
          "a11yCarouselFirstSlideMessage": "This is the first slide",
          "a11yCarouselLastSlideMessage": "This is the last slide",
          "a11yCarouselPaginationBulletMessage": "Go to slide"
        },
        "is_rtl": false,
        "breakpoints": {
          "xs": 0,
          "sm": 480,
          "md": 768,
          "lg": 1025,
          "xl": 1440,
          "xxl": 1600
        },
        "responsive": {
          "breakpoints": {
            "mobile": {
              "label": "Mobile Portrait",
              "value": 767,
              "default_value": 767,
              "direction": "max",
              "is_enabled": true
            },
            "mobile_extra": {
              "label": "Mobile Landscape",
              "value": 880,
              "default_value": 880,
              "direction": "max",
              "is_enabled": false
            },
            "tablet": {
              "label": "Tablet Portrait",
              "value": 1024,
              "default_value": 1024,
              "direction": "max",
              "is_enabled": true
            },
            "tablet_extra": {
              "label": "Tablet Landscape",
              "value": 1200,
              "default_value": 1200,
              "direction": "max",
              "is_enabled": false
            },
            "laptop": {
              "label": "Laptop",
              "value": 1366,
              "default_value": 1366,
              "direction": "max",
              "is_enabled": false
            },
            "widescreen": {
              "label": "Widescreen",
              "value": 2400,
              "default_value": 2400,
              "direction": "min",
              "is_enabled": false
            }
          },
          "hasCustomBreakpoints": false
        },
        "version": "3.33.0",
        "is_static": false,
        "experimentalFeatures": {
          "e_font_icon_svg": true,
          "additional_custom_breakpoints": true,
          "container": true,
          "e_optimized_markup": true,
          "nested-elements": true,
          "home_screen": true,
          "global_classes_should_enforce_capabilities": true,
          "e_variables": true,
          "cloud-library": true,
          "e_opt_in_v4_page": true,
          "import-export-customization": true
        },
        "urls": {
          // "assets": "https:\/\/gofly-wp.egenstheme.com\/wp-content\/plugins\/elementor\/assets\/",
          "assets": "\/themes\/travel\/",
          // "ajaxurl": "https:\/\/gofly-wp.egenstheme.com\/wp-admin\/admin-ajax.php",
          "ajaxurl": "/",
          "uploadUrl": "\/public\/uploads"
        },
        "nonces": {
          "floatingButtonsClickTracking": "551b7567d0"
        },
        "swiperClass": "swiper",
        "settings": {
          "page": [],
          "editorPreferences": []
        },
        "kit": {
          "active_breakpoints": ["viewport_mobile", "viewport_tablet"],
          "global_image_lightbox": "yes",
          "lightbox_enable_counter": "yes",
          "lightbox_enable_fullscreen": "yes",
          "lightbox_enable_zoom": "yes",
          "lightbox_enable_share": "yes",
          "lightbox_title_src": "title",
          "lightbox_description_src": "description"
        },
        "post": {
          "id": 66,
          "title": "",
          "excerpt": "",
          "featuredImage": false
        }
      };
      /* ]]> */
      
    </script>
    <script type="text/javascript" src="{{ asset('themes/travel/js/frontend.min.js') }}"
    id="elementor-frontend-js">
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

  <!-- Google Translate container (ẩn hoàn toàn) -->
  <div id="google_translate_element" style="display:none;"></div>

  <script>
  function googleTranslateElementInit2() {
      new google.translate.TranslateElement(
          {
              pageLanguage: 'en',
              includedLanguages: 'en,fr,vi',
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