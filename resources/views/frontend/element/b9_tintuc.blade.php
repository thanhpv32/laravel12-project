@foreach($home_news as $new)
<?php
$limit = $new->iorder ?? 6;
$url_link_new = $new->url_link ?? '';

$params = array('status'=>'active','news_position'=>1,'limit'=>$limit,'order_by'=>array('iorder' => 'asc'));
$rows = App\Http\Services\ContentService::tinNoiBat($params)->get();

?>
<section class="section section6 pb-0" id="section_896672360">
    <div class="section-bg fill">
    </div>
    <div class="section-content relative">
      <div class="row" id="row-2083878109">
        <div id="col-1902050816" class="col small-12 large-12">
          <div class="col-inner">
            <div class="tieu-de">
              <h2 style="text-align: center;">
                {{$new->title}}
              </h2>
              <p style="text-align: center;">
                {{$new->brief}}
              </p>
            </div>
            <div id="text-4183711462" class="text">
              {!!$new->content!!}
            </div>
          </div>
          <style>
            #col-1902050816 > .col-inner { padding: 0px 10px 0px 10px; }
          </style>
        </div>
        <div id="col-1625672054" class="col cot3 small-12 large-12">
          <div class="col-inner text-center">
            <div class="row title-h3 large-columns-3 medium-columns- small-columns-1 slider row-slider slider-nav-reveal slider-nav-push"
            data-flickity-options='{&quot;imagesLoaded&quot;: true, &quot;groupCells&quot;: &quot;100%&quot;, &quot;dragThreshold&quot; : 5, &quot;cellAlign&quot;: &quot;left&quot;,&quot;wrapAround&quot;: true,&quot;prevNextButtons&quot;: true,&quot;percentPosition&quot;: true,&quot;pageDots&quot;: false, &quot;rightToLeft&quot;: false, &quot;autoPlay&quot; : false}'>
              <?php foreach ($rows as $post){
                $title = $post->title;
                $brief = $post->brief;
                $image = $post->image;
                $image_thumb = $post->image;
                $date = date('H:i d/m/Y', strtotime($post->created_at));
                $url_link = route('frontend.cms.post', ['alias_detail' => $post->url_part]) . '.html';
             ?>
              <div class="col post-item">
                <div class="col-inner">
                  <div class="box box-default box-text-bottom box-blog-post has-hover">
                    <div class="box-image">
                      <div class="image-zoom image-cover" style="padding-top:55%;">
                        <a href="{{$url_link}}" class="plain"
                        aria-label="{{$title}}">
                          <img loading="lazy" decoding="async" width="800" height="450" src="{{$image_thumb ?? $image}}"
                          class="attachment-original size-original wp-post-image" alt="{{$title}}"
                          srcset="{{$image_thumb ?? $image}} 800w, {{$image_thumb ?? $image}} 300w, {{$image_thumb ?? $image}} 768w, {{$image_thumb ?? $image}} 510w"
                          sizes="auto" title="{{$title}}"
                          fetchpriority="low">
                        </a>
                      </div>
                    </div>
                    <div class="box-text text-center">
                      <div class="box-text-inner blog-post-inner">
                        <h3 class="post-title is-large ">
                          <a href="{{$url_link}}" class="plain">
                            {{$title}}
                          </a>
                        </h3>
                        <div class="is-divider">
                        </div>
                      </div>
                    </div>
                    <div class="badge absolute top post-date badge-square">
                      <div class="badge-inner">
                        <span class="post-date-day">
                          {{date('d', strtotime($post->created_at))}}
                        </span>
                        <br>
                        <span class="post-date-month is-xsmall">
                          Th{{date('m', strtotime($post->created_at))}}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <?php } ?>
              
            </div>
            <?php if($url_link_new !=""){ ?>
            <a href="{{$url_link_new}}" target="_blank" class="button primary is-shade is-larger box-shadow-4 box-shadow-5-hover lowercase"
            rel="nofollow noopener" style="border-radius:10px;">
              <span>
                {{ $array_translate[strtolower('Xem thêm')] ?? 'Xem thêm' }}
              </span>
              <i class="icon-angle-right" aria-hidden="true"></i>
            </a>
            <?php } ?>
          </div>
          <style>
            #col-1625672054 > .col-inner { padding: 0px 10px 0px 10px; }
          </style>
        </div>
      </div>
    </div>
    <style>
      #section_896672360 { padding-top: 30px; padding-bottom: 30px; }
    </style>
  </section>
@endforeach