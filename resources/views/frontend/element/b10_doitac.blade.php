<?php
$array_image = explode(',',$list_partner);
?>
<section class="section section9" id="section_1424505413">
    <div class="section-bg fill">
    </div>
    <div class="section-content relative">
      <div class="row" id="row-1015501694">
        <div id="col-23957640" class="col small-12 large-12">
          <div class="col-inner">
            <div class="tieu-de">
              <h2 style="text-align: center;">
                {!!$home_partner->title!!}
              </h2>
            </div>
          </div>
          <style>
            #col-23957640 > .col-inner { padding: 0px 10px 0px 10px; }
          </style>
        </div>
      </div>
      <div class="row" id="row-292526405">
        <div id="col-1489223182" class="col small-12 large-12">
          <div class="col-inner">
            <div class="slider-wrapper relative" id="slider-1945070932">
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
                <div class="ux-logo has-hover align-middle ux_logo inline-block" style="max-width: 100%!important; width: 187.5px!important">
                  <div class="ux-logo-link block image-" title="" href="" style="padding: 15px;">
                    <img decoding="async" src="{{$_image}}"
                    title="Trang chủ 56" alt="logo abb e1746409959786" class="ux-logo-image block"
                    style="height:70px;" width="198" height="88" loading="lazy" fetchpriority="low">
                  </div>
                </div>
                <?php } ?>
                
              </div>
              <div class="loading-spin dark large centered">
              </div>
            </div>
          </div>
          <style>
            #col-1489223182 > .col-inner { padding: 0px 5px 0px 5px; }
          </style>
        </div>
      </div>
    </div>
    <style>
      #section_1424505413 { padding-top: 40px; padding-bottom: 40px; background-color:
      rgb(255,255,255); }
    </style>
  </section>