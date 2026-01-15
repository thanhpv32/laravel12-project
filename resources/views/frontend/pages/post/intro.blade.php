@extends('frontend.layouts.default')
<?php
$content = '';
if($detail){

  $title_detail = $detail->title ?? '';
  $brief_detail = $detail->brief ?? null;
  $content = $detail->content ?? null;
  $image = $detail->image ?? $taxonomy->image ?? null;
  $image_thumb = $detail->image_thumb ?? null;

}else{
  $title_detail = $taxonomy->title ?? '';
  $brief_detail = $taxonomy->brief ?? null;
  $content = null;
  $image = $taxonomy->image ?? null;
  $image_thumb = null;
}

// For taxonomy
$taxonomy_title = $taxonomy->title ?? null;
$image_background = $taxonomy->image_background ?? $web_information->image->background_breadcrumbs;

$seo_title = $detail->meta_title ?? $title_detail;
$seo_keyword = $detail->meta_keyword ?? null;
$seo_description = $detail->meta_description ?? $brief_detail;
$seo_image = $image ?? null;

$url_current = url()->current();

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
        
        <div id="col-526786999" class="col medium-12 small-12 large-12">
          <div class="col-inner">
            <nav aria-label="breadcrumbs" class="rank-math-breadcrumb">
              <p>
                <a href="/">
                  {{ $array_translate[strtolower('Trang chủ')] ?? 'Trang chủ' }}
                </a>
                <span class="separator">
                  /
                </span>
                <span class="last">
                  {{$taxonomy_title}}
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

  <?php if($content!=""){ ?>
  <div class="row row-divided ">
    <div class="large-9 col">
      <article id="post-3728" class="post-3728 post type-post status-publish format-standard has-post-thumbnail hentry category-tin-tuc">
        <div class="article-inner ">
          <header class="entry-header">
            <?php if($image !=""){ ?>
            <div class="entry-image relative">
              <a href="#">
                <img style="max-width: 100%" src="{{$image}}"
                class="attachment-large size-large wp-post-image" alt=""
                decoding="async" loading="lazy" 
                sizes="auto" title="{{$title_detail}}"
                fetchpriority="low">
              </a>
              <div class="badge absolute top post-date badge-square">
                <div class="badge-inner">
                  <span class="post-date-day">
                    {{date('d',strtotime($detail->created_at))}}
                  </span>
                  <br>
                  <span class="post-date-month is-small">
                    Th{{date('m',strtotime($detail->created_at))}}
                  </span>
                </div>
              </div>
            </div>
            <?php } ?>
            <div class="entry-header-text entry-header-text-top text-left">
              <h1 class="entry-title">
                {{$title_detail}}
              </h1>
              <div class="entry-divider is-divider small">
              </div>
            </div>
          </header>
          <div class="entry-content single-page">
            
            {!! $content !!}

            <div class="blog-share text-center">
              <div class="is-divider medium">
              </div>
              <div class="social-icons share-icons share-row relative">
              </div>
            </div>
          </div>
          
        </div>
      </article>
      
    </div>
    <div class="post-sidebar large-3 col">
      <div class="is-sticky-column">
        <div class="is-sticky-column__inner">
          <div id="custom_html-3" class="widget_text widget widget_custom_html">
            <div class="widget-title">
              Liên hệ tư vấn
            </div>
            <div class="textwidget custom-html-widget">
              <div class="wpcf7 js" id="wpcf7-f2957-o1" lang="vi" dir="ltr" data-wpcf7-id="2957">
                <div class="screen-reader-response">
                  <p role="status" aria-live="polite" aria-atomic="true">
                  </p>
                  <ul>
                  </ul>
                </div>
                <form action="{{ route('frontend.contact.store') }}" method="post" class="wpcf7-form init"
                aria-label="Form liên hệ" >
                  <fieldset class="hidden-fields-container">
                    <input type="hidden" name="post_id" value="">
                    @csrf
                  </fieldset>
                  <div class="form-lien-he row">
                    <div class="col large-12">
                      <p>
                        <span class="wpcf7-form-control-wrap" data-name="name-981">
                          <input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text"
                          aria-required="true" aria-invalid="false" placeholder="Nhập tên của bạn ..."
                          value="" type="text" name="fname">
                        </span>
                        <br>
                        <span class="wpcf7-form-control-wrap" data-name="tel-334">
                          <input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel"
                          aria-required="true" aria-invalid="false" placeholder="Số điện thoại" value=""
                          type="tel" name="fphone">
                        </span>
                        <br>
                        <span class="wpcf7-form-control-wrap" data-name="company-677">
                          <input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text"
                          aria-invalid="false" placeholder="Tên công ty" value="" type="text" name="fsubject">
                        </span>
                        <br>
                        <span class="wpcf7-form-control-wrap" data-name="msg-680">
                          <textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea"
                          aria-invalid="false" placeholder="Nhập câu hỏi của bạn..." name="fcontent"></textarea>
                        </span>
                        <br>
                        <button type="submit" class="button primary expand">
                          Gửi
                        </button>
                      </p>
                    </div>
                  </div>
                  <div class="wpcf7-response-output" aria-hidden="true">
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
  <?php } ?>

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

  @if($home_forms)
    @include('frontend.element.b11_dangky', [
      'home_forms' => $home_forms,
    ])
  @endif
  
  @if($list_partner!="")
    @include('frontend.element.b10_doitac', [
      'list_partner' => $list_partner,
      'home_partner' => $home_partner
    ])
  @endif

@endsection
