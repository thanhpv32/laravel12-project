@extends('frontend.layouts.default')

<?php

$page_title = $taxonomy->title ?? null;

$title = $taxonomy->title ?? null;
$image = $taxonomy->image ?? null;
$seo_title = $taxonomy->json_params->seo_title ?? $title;
$seo_keyword = $taxonomy->json_params->seo_keyword ?? null;
$seo_description = $taxonomy->json_params->seo_description ?? null;
$seo_image = $image ?? null;

$taxonomy_title = $taxonomy->title ?? null;
$image_background = $taxonomy->image ?? $web_information->image->background_breadcrumbs;


$danhmuc_id = $taxonomy->id;

?>

@section('content')


<section class="section dau-trang-section dark has-parallax" id="section_320154646">
  <div class="bg section-bg fill bg-fill parallax-active bg-loaded" data-parallax-container=".section"
  data-parallax-background="" data-parallax="-7" style="height: 270.923px; transform: translate3d(0px, -109.88px, 0px); backface-visibility: hidden;">
    <div class="section-bg-overlay absolute fill">
    </div>
  </div>
  <div class="section-content relative">
    <div class="row align-middle" id="row-1345272763">
      <div id="col-914956584" class="col medium-6 small-12 large-6">
        <div class="col-inner">
          <div class="tieu-de">
            <h1 class="page-title is-large uppercase">
              <span>
                {{$title}}
              </span>
            </h1>
          </div>
        </div>
      </div>
      <div id="col-526786999" class="col medium-6 small-12 large-6">
        <div class="col-inner text-right">
          <nav aria-label="breadcrumbs" class="rank-math-breadcrumb">
            <p>
              <a href="/">
                {{ $array_translate[strtolower('Trang chủ')] ?? 'Trang chủ' }}
              </a>
              <span class="separator">
                /
              </span>
              <span class="last">
                {{$title}}
              </span>
            </p>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <style>
    #section_320154646 { padding-top: 60px; padding-bottom: 60px; } #section_320154646
    .section-bg-overlay { background-color: rgba(0, 0, 0, 0.924); } #section_320154646
    .section-bg.bg-loaded { background-image: url('{{$image_background}}');
    } #section_320154646 .ux-shape-divider--top svg { height: 150px; --divider-top-width:
    100%; } #section_320154646 .ux-shape-divider--bottom svg { height: 150px;
    --divider-width: 100%; }
  </style>
</section>

<div class="taxonomy-description">
  
</div>
<div class="row align-center">
  <div class="large-12 col">
    <div class="row large-columns-3 medium-columns- small-columns-1">
      <?php foreach ($posts as $item){
      $title = $item->title;
      $brief = $item->brief;
      $image = $item->image;
      $image_thumb = $item->image_thumb;
      $cms_tag = $item->cms_tag;
      $array_tag = explode(',', $cms_tag);

      $text_address = $item->address;
      $array_address = explode(',',$text_address);

      $url_link = route('frontend.service_detail', $item->url_part ?? 'aaa').'.html';
      ?>
      <div class="col post-item">
        <div class="col-inner">
          <div class="box box-text-bottom box-blog-post has-hover">
            <div class="box-image">
              <div class="image-cover" style="padding-top:56%;">
                <a href="{{$url_link}}"
                class="plain" aria-label="{{$title}}">
                  <img width="300" height="158" src="{{$image}}"
                  class="attachment-medium size-medium wp-post-image" alt=""
                  decoding="async" loading="lazy"
                  sizes="auto" title="{{$title}}"
                  fetchpriority="low">
                </a>
              </div>
            </div>
            <div class="box-text text-left">
              <div class="box-text-inner blog-post-inner">
                <h3 class="post-title is-large ">
                  <a href="{{$url_link}}"
                  class="plain">
                    {{$title}}
                  </a>
                </h3>
                <div class="is-divider">
                </div>
                <p class="from_the_blog_excerpt ">
                  {!!$brief!!}
                </p>
              </div>
            </div>
            <div class="badge absolute top post-date badge-square">
              <div class="badge-inner">
                <span class="post-date-day">
                  {{date('d', strtotime($item->created_at))}}
                </span>
                <br>
                <span class="post-date-month is-xsmall">
                  Th{{date('m', strtotime($item->created_at))}}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
    {{ $posts->withQueryString()->links('frontend.pagination.index') }}
  </div>
</div>


@endsection
