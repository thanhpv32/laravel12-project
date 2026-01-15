<div class="slider-wrapper relative" id="slider-967750235">
    <div class="slider slider-nav-circle slider-nav-large slider-nav-light slider-style-normal"
    data-flickity-options='{
    "cellAlign": "center",
    "imagesLoaded": true,
    "lazyLoad": 1,
    "freeScroll": false,
    "wrapAround": true,
    "autoPlay": 6000,
    "pauseAutoPlayOnHover" : true,
    "prevNextButtons": true,
    "contain" : true,
    "adaptiveHeight" : true,
    "dragThreshold" : 10,
    "percentPosition": true,
    "pageDots": true,
    "rightToLeft": false,
    "draggable": true,
    "selectedAttraction": 0.1,
    "parallax" : 0,
    "friction": 0.6        }'>
      <?php foreach($home_banner as $_banner){ ?>
      <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_926159395">
        <div class="img-inner dark">
          {!! $_banner->content !!}
        </div>

        <style>
          #image_926159395 { width: 100%; }
        </style>
      </div>
      <?php } ?>

    </div>
    <div class="loading-spin dark large centered">
    </div>
  </div>