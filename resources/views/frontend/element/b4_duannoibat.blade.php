@foreach($home_duannoibat as $project)
<?php
$hienthi = 2;
$limit = $project->iorder ?? 6;

$params = array('status'=>'active','hienthi'=>$hienthi,'limit'=>$limit,'order_by'=>array('iorder' => 'asc'));
$dichVuNoiBat = App\Http\Services\ContentService::getCmsService($params)->get();

?>
<section class="section section2 dark" id="section_1860493546">
    <div class="section-bg fill">
    </div>
    <div class="section-content relative">
      <div id="gap-1964485819" class="gap-element clearfix" style="display:block; height:auto;">
        <style>
          #gap-1964485819 { padding-top: 30px; }
        </style>
      </div>
      <div class="row row-large" id="row-859570583">
        <div id="col-1883698598" class="col medium-6 small-12 large-6">
          <div class="col-inner">
            <div class="tieu-de">
              <h2>
                {{$project->title}}
              </h2>
            </div>
            <div id="text-3314250804" class="text">
              <div style="text-align: justify;">
                {{$project->brief}}
              </div>
              <div>
              </div>
              <style>
                #text-3314250804 { line-height: 1.6; color: rgb(255,255,255); } #text-3314250804
                > * { color: rgb(255,255,255); }
              </style>
            </div>
            <a href="{{$project->url_link}}" target="_blank" class="button primary is-shade is-large box-shadow-4 box-shadow-5-hover lowercase"
            rel="nofollow noopener" style="border-radius:10px;">
              <span>
                {{$project->url_link_title}}
              </span>
            </a>
          </div>
          <style>
            #col-1883698598 > .col-inner { padding: 0px 5px 0px 5px; }
          </style>
        </div>

        <div id="col-771153223" class="col medium-6 small-12 large-6">
          <div class="col-inner">
            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1420448873">
              <div class="img-inner dark">
                <img loading="lazy" decoding="async" width="1020" height="536" src="{{$project->image}}"
                class="attachment-large size-large" alt="{{$project->title}}"
                srcset="{{$project->image}} 1024w, {{$project->image}} 300w, {{$project->image}} 768w, {{$project->image}} 600w, {{$project->image}} 1200w"
                sizes="auto" fetchpriority="low">
              </div>
              <style>
                #image_1420448873 { width: 100%; }
              </style>
            </div>
          </div>
        </div>
      </div>
      <div id="gap-2074818160" class="gap-element clearfix" style="display:block; height:auto;">
        <style>
          #gap-2074818160 { padding-top: 30px; }
        </style>
      </div>
      <div class="row" id="row-2041209950">
        <div id="col-1971597675" class="col small-12 large-12">
          <div class="col-inner">
            <div class="slider-wrapper relative gap-3 show-all-items" id="slider-284091597">
              <div class="slider slider-nav-circle slider-nav-large slider-nav-light slider-style-normal"
              data-flickity-options='{
              "cellAlign": "center",
              "imagesLoaded": true,
              "lazyLoad": 1,
              "freeScroll": false,
              "wrapAround": true,
              "autoPlay": 3000,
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
                <?php foreach($dichVuNoiBat as $dichvu){ 
                  $title = $dichvu->title;
                  $brief = $dichvu->brief;
                  $image = $dichvu->image;
                  $image_thumb = $dichvu->image_thumb;
                  $url_link = route('frontend.service_detail', $dichvu->url_part ?? 'aaa').'.html';
                  ?>
                <div class="row row-collapse" style="max-width:25%" id="row-1631700656{{$dichvu->id}}">
                  <div id="col-508197798{{$dichvu->id}}" class="col small-12 large-12">
                    <div class="col-inner">
                      <div class="box has-hover   has-hover box-text-bottom">
                        <div class="box-image">
                          <a href="{{$url_link}}">
                            <div class="image-cover" style="padding-top:56.25%;">
                              <img loading="lazy" decoding="async" width="1200" height="630" src="{{ $image_thumb ?? $image }}"
                              class="attachment- size-" alt="{{$title}}">
                            </div>
                          </a>
                        </div>
                        <div class="box-text text-center is-small">
                          <div class="box-text-inner">
                            <div id="text-910480908" class="text">
                              <h3>
                                {{$title}}
                              </h3>
                              <style>
                                #text-910480908 { font-size: 0.75rem; }
                              </style>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php } ?>

              </div>
              <div class="loading-spin dark large centered">
              </div>
              <style>
                #slider-284091597 .flickity-slider > * { max-width: 70%!important; } @media
                (min-width:550px) { #slider-284091597 .flickity-slider > * { max-width:
                33.34%!important; } } @media (min-width:850px) { #slider-284091597 .flickity-slider
                > * { max-width: 25%!important; } }
              </style>
            </div>
          </div>
        </div>
      </div>
    </div>
    <style>
      #section_1860493546 { padding-top: 10px; padding-bottom: 10px; } @media
      (min-width:550px) { #section_1860493546 { padding-top: 20px; padding-bottom:
      20px; } } @media (min-width:850px) { #section_1860493546 { padding-top:
      50px; padding-bottom: 50px; } }
    </style>
  </section>
@endforeach