<?php
$array_image = explode(',',$list_customer);
?>
<section class="section section9" id="section_759150861">
    <div class="section-bg fill">
    </div>
    <div class="section-content relative">
      <div class="row" id="row-169279734">
        <div id="col-39210598" class="col small-12 large-12">
          <div class="col-inner">
            <div class="tieu-de">
              <h2 style="text-align: center;">
                {!!$home_customer->title!!}
              </h2>
            </div>
            <div class="slider-wrapper relative" id="slider-714744365">
              <div class="slider slider-nav-simple slider-nav-large slider-nav-dark slider-nav-outside slider-style-normal slider-show-nav"
              data-flickity-options='{
              "cellAlign": "center",
              "imagesLoaded": true,
              "lazyLoad": 1,
              "freeScroll": true,
              "wrapAround": true,
              "autoPlay": 6000,
              "pauseAutoPlayOnHover" : true,
              "prevNextButtons": true,
              "contain" : true,
              "adaptiveHeight" : true,
              "dragThreshold" : 10,
              "percentPosition": true,
              "pageDots": false,
              "rightToLeft": false,
              "draggable": true,
              "selectedAttraction": 0.1,
              "parallax" : 0,
              "friction": 0.6        }'>
                <?php foreach($array_image as $_image){ ?>
                <div class="ux-logo has-hover align-middle ux_logo inline-block" style="max-width: 100%!important; width: 120px!important">
                  <div class="ux-logo-link block image-" title="" href="" style="padding: 15px;">
                    <img decoding="async" src="{{$_image}}"
                    title="Trang chủ 25" alt="18" class="ux-logo-image block" style="height:90px;"
                    width="160" height="160" loading="lazy" fetchpriority="low" srcset="{{$_image}} 160w, {{$_image}} 150w, {{$_image}} 100w"
                    sizes="auto">
                  </div>
                </div>
                <?php } ?>
                
              </div>
              <div class="loading-spin dark large centered">
              </div>
            </div>
          </div>
          <style>
            #col-39210598 > .col-inner { padding: 0px 10px 0px 10px; }
          </style>
        </div>
      </div>
    </div>
    <style>
      #section_759150861 { padding-top: 30px; padding-bottom: 30px; background-color:
      rgb(255,255,255); } @media (min-width:550px) { #section_759150861 { padding-top:
      40px; padding-bottom: 40px; } }
    </style>
  </section>