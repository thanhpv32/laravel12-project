@extends('frontend.layouts.default')
@php

$page_title = $taxonomy->title ?? null;

$title = $taxonomy->title ?? null;
$image = $taxonomy->image ?? null;
$seo_title = $taxonomy->json_params->seo_title ?? $title;
$seo_keyword = $taxonomy->json_params->seo_keyword ?? null;
$seo_description = $taxonomy->json_params->seo_description ?? null;
$seo_image = $image ?? null;

$taxonomy_title = $taxonomy->title ?? null;
$image_background = $taxonomy->image ?? $web_information->image->background_breadcrumbs ;


$danhmuc_id = $taxonomy->id;

$home_slide = $home_intro = $home_lydo = $home_noibat = $home_partner = $home_customer = $home_banner = $home_news = $home_giaiphap = $home_dichvu = $home_duannoibat = $home_forms = [];

$list_partner = $list_customer = '';

foreach ($blocksContent as $banner){
  $array_danhmuc = $banner->taxonomy != '' ? explode(',', $banner->taxonomy) : [];

  if ($banner->block_code === 'slider' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_slide[] = $banner;
  }

  if ($banner->block_code === 'banner' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_banner[] = $banner;
  }

  if ($banner->block_code === 'intro' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_intro[] = $banner;
  }

  if ($banner->block_code === 'noibat' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_noibat[] = $banner;
  }

  if ($banner->block_code === 'news' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_news[] = $banner;
  }

  if ($banner->block_code === 'giaiphap' && $banner->parent_id=="" && (in_array($danhmuc_id, $array_danhmuc))){
    $home_giaiphap[] = $banner;
  }

  if ($banner->block_code === 'service' && $banner->parent_id=="" && (in_array($danhmuc_id, $array_danhmuc))){
    $home_dichvu[] = $banner;
  }

  if ($banner->block_code === 'projects' && $banner->parent_id=="" && (in_array($danhmuc_id, $array_danhmuc))){
    $home_duannoibat[] = $banner;
  }

  if ($banner->block_code === 'lydo' && $banner->parent_id=="" && (in_array($danhmuc_id, $array_danhmuc))){
    $home_lydo[] = $banner;
  }

  if ($banner->block_code === 'forms' && $banner->parent_id=="" && (in_array($danhmuc_id, $array_danhmuc))){
    $home_forms = $banner;
  }

  if ($banner->block_code === 'partner' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_partner = $banner;
    $list_partner .= $banner->image_background;
  }
  if ($banner->block_code === 'customer' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_customer = $banner;
    $list_customer .= $banner->image_background;
  }
}

@endphp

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

<div class="row align-center">
  <div class="large-12 col">
    <div class="row large-columns-3 medium-columns- small-columns-1">
      <?php foreach ($posts as $post){
          $title = $post->title;
          $brief = $post->brief;
          $image = $post->image;
          $date = date('H:i d/m/Y', strtotime($post->created_at));
          $url_link = route('frontend.cms.post', ['alias_detail' => $post->url_part]) . '.html';
       ?>
      <div class="col post-item">
        <div class="col-inner">
          <div class="box box-text-bottom box-blog-post has-hover">
            <div class="box-image">
              <div class="image-cover" style="padding-top:56%;">
                <a href="{{$url_link}}" class="plain" aria-label="{{$title}}">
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
                <h2 class="post-title is-large ">
                  <a href="{{$url_link}}" class="plain">
                    {{$title}}
                  </a>
                </h2>
                <div class="is-divider">
                </div>
                <p class="from_the_blog_excerpt ">
                  {{$brief}}
                </p>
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
    {{ $posts->withQueryString()->links('frontend.pagination.index') }}

    {{--
    <ul class="page-numbers nav-pagination links text-center">
      <li>
        <span aria-current="page" class="page-number current">
          1
        </span>
      </li>
      <li>
        <a class="page-number" href="https://nt-tech.vn/tin-tuc/page/2/">
          2
        </a>
      </li>
      <li>
        <a class="page-number" href="https://nt-tech.vn/tin-tuc/page/3/">
          3
        </a>
      </li>
      <li>
        <a class="page-number" href="https://nt-tech.vn/tin-tuc/page/4/">
          4
        </a>
      </li>
      <li>
        <span class="page-number dots">
          …
        </span>
      </li>
      <li>
        <a class="page-number" href="https://nt-tech.vn/tin-tuc/page/6/">
          6
        </a>
      </li>
      <li>
        <a aria-label="Tiếp theo" class="next page-number" href="https://nt-tech.vn/tin-tuc/page/2/">
          <i class="icon-angle-right">
          </i>
        </a>
      </li>
    </ul>
    --}}
  </div>
</div>


  @if(count($home_slide) > 0)
    @include('frontend.element.slider', [
      'home_slide' => $home_slide
    ])
  @endif

  @if(count($home_intro) > 0)
    @include('frontend.element.b1_gioithieu', [
      'home_intro' => $home_intro
    ])
  @endif

  @if(count($home_giaiphap) > 0)
    @include('frontend.element.b2_giaiphap', [
      'home_giaiphap' => $home_giaiphap
    ])
  @endif

  @if(count($home_dichvu) > 0)
    @include('frontend.element.b3_dichvu', [
      'home_dichvu' => $home_dichvu
    ])
  @endif

  @if(count($home_duannoibat) > 0)
    @include('frontend.element.b4_duannoibat', [
      'home_duannoibat' => $home_duannoibat
    ])
  @endif
  
  @if(count($home_lydo) > 0)
    @include('frontend.element.b5_lydo', [
      'home_lydo' => $home_lydo
    ])
  @endif

  @if(count($home_noibat) > 0)
    @include('frontend.element.b6_consonoibat', [
      'home_noibat' => $home_noibat
    ])
  @endif

  @if($list_customer!="")
    @include('frontend.element.b7_khachhang', [
      'list_customer' => $list_customer,
      'home_customer' => $home_customer
    ])
  @endif

  @if(count($home_banner) > 0)
    @include('frontend.element.b8_banner', [
      'home_banner' => $home_banner
    ])
  @endif

  @if(count($home_news) > 0)
    @include('frontend.element.b9_tintuc', [
      'home_news' => $home_news
    ])
  @endif

  @if($list_partner!="")
    @include('frontend.element.b10_doitac', [
      'list_partner' => $list_partner,
      'home_partner' => $home_partner
    ])
  @endif

  @if($home_forms)
    @include('frontend.element.b11_dangky', [
      'home_forms' => $home_forms,
    ])
  @endif

@endsection
