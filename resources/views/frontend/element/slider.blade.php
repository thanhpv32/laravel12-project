<div class="slider-wrapper relative slider-section" id="slider-2100467744">
    <div class="slider slider-nav-dots-simple slider-nav-simple slider-nav-normal slider-nav-light slider-style-normal"
    data-flickity-options='{
    "cellAlign": "center",
    "imagesLoaded": true,
    "lazyLoad": 1,
    "freeScroll": false,
    "wrapAround": true,
    "autoPlay": 6000,
    "pauseAutoPlayOnHover" : true,
    "prevNextButtons": false,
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
      <?php foreach ($home_slide as $slide) { ?>
      <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_{{$slide->id}}">
        <div class="img-inner dark">
          <img decoding="async" width="2560" height="934" src="{{$slide->image}}"
          class="attachment-original size-original" alt="{{$slide->title}}" srcset="{{$slide->image}} 2560w, {{$slide->image}} 300w, {{$slide->image}} 1024w, {{$slide->image}} 768w, {{$slide->image}} 1536w, {{$slide->image}} 2048w, {{$slide->image}} 600w"
          sizes="auto" title="{{$slide->title}}" loading="lazy" fetchpriority="low">
        </div>
        <style>
          #image_1216363920 { width: 100%; }
        </style>
      </div>
      <?php } ?>
    </div>
    <div class="loading-spin dark large centered">
    </div>
</div>