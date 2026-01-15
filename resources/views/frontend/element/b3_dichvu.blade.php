@foreach($home_dichvu as $project)
<?php
$hienthi = $project->url_link_title ?? 1;
$limit = $project->url_link ?? 6;

$params = array('status'=>'active','hienthi'=>$hienthi,'limit'=>$limit,'order_by'=>array('iorder' => 'asc'));
$dichVuNoiBat = App\Http\Services\ContentService::getCmsService($params)->get();
?>
<section class="section section1" >
    <div class="row" id="row-1025758610">
      <div class="container section-title-container">
        <h2 class="section-title section-title-center">
          <b>
          </b>
          <span class="section-title-main">
            {{$project->title}}
          </span>
          <b>
          </b>
        </h2>
      </div>
      <?php foreach($dichVuNoiBat as $dichvu){ 
        $title = $dichvu->title;
        $brief = $dichvu->brief;
        $image = $dichvu->image;
        $image_thumb = $dichvu->image_thumb;
        $url_link = route('frontend.service_detail', $dichvu->url_part ?? 'aaa').'.html';
        ?>
      <div id="col-1965167937{{ $dichvu->id }}" class="col cot1 medium-4 small-12 large-4">
        <div class="col-inner">

          <div class="icon-box featured-box icon-box-center text-center">
            <div class="icon-box-img" style="width: 60px">
              <div class="icon">
                <div class="icon-inner" style="color:rgb(0, 0, 0);">
                  <img loading="lazy" decoding="async" width="300" height="300" src="{{ $image_thumb ?? $image }}"
                  class="attachment-medium size-medium" alt="Untitled design removebg preview"
                  srcset="{{ $image_thumb ?? $image }} 300w, {{ $image_thumb ?? $image }} 150w, {{ $image_thumb ?? $image }} 100w, {{ $image_thumb ?? $image }} 500w"
                  sizes="auto" title="Trang chủ 13" fetchpriority="low">
                </div>
              </div>
            </div>
            <div class="icon-box-text last-reset">
              <div id="text-2368612658" class="text">
                <h3 class="text-uppercase topmargin_25" style="text-align: center;">
                  {{$dichvu->title}}
                </h3>
                <p style="text-align: justify;">
                  {!!$dichvu->brief!!}
                </p>
                <style>
                  #text-2368612658 { color: rgb(0,0,0); } #text-2368612658 > * { color:
                  rgb(0,0,0); }
                </style>
              </div>
              <a href="{{$url_link}}"
              class="button primary lowercase nut-xem-them" rel="nofollow noopener">
                <span>
                  {{ $array_translate[strtolower('Xem thêm')] ?? 'Xem thêm' }}
                </span>
              </a>
            </div>
          </div>
        </div>
        <style>
          #col-1965167937 > .col-inner { padding: 0px 15px 0px 15px; } @media (min-width:550px)
          { #col-1965167937 > .col-inner { padding: 0px 0px 0px 0px; } }
        </style>
      </div>
      <?php } ?>
    </div>
  </section>
  @endforeach