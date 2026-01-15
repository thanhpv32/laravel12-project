@extends('frontend.layouts.default')
<?php
$image_background = $web_information->image->background_breadcrumbs ?? '';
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
                {{ $array_translate[strtolower('Tìm kiếm')] ?? 'Tìm kiếm' }}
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
                {{ $array_translate[strtolower('Tìm kiếm')] ?? 'Tìm kiếm' }}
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
    .section-bg.bg-loaded { background-image: url('{{$image_background ?? ""}}');
    } #section_320154646 .ux-shape-divider--top svg { height: 150px; --divider-top-width:
    100%; } #section_320154646 .ux-shape-divider--bottom svg { height: 150px;
    --divider-width: 100%; }
  </style>
</section>

<div class="row align-center">
  <h2 class="section-title section-title-center">
    <b>
    </b>
    <span class="section-title-main">
      {{ $array_translate[strtolower('Kết quả tìm kiếm Tin tức')] ?? 'Kết quả tìm kiếm Tin tức' }}
    </span>
    <b>
    </b>
  </h2>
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
  </div>

  <h2 class="section-title section-title-center">
    <b>
    </b>
    <span class="section-title-main">
      {{ $array_translate[strtolower('Kết quả tìm kiếm Dự án')] ?? 'Kết quả tìm kiếm Dự án' }}
    </span>
    <b>
    </b>
  </h2>
  <div class="large-12 col">
    <div class="row large-columns-3 medium-columns- small-columns-1">
      <?php foreach ($services as $item){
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
  </div>

  <h2 class="section-title section-title-center">
    <b>
    </b>
    <span class="section-title-main">
      {{ $array_translate[strtolower('Kết quả tìm kiếm sản phẩm')] ?? 'Kết quả tìm kiếm sản phẩm' }}
    </span>
    <b>
    </b>
  </h2>
  <div class="products row-small large-columns-4 medium-columns-3 small-columns-2 has-equal-box-heights equalize-box">
    <?php foreach($products as $product){ 
    $url_link = route('frontend.cms.product', ['alias_detail'=>$product->alias]) . '.html';
    ?>
    <div class="product-small col has-hover product type-product post-2437 status-publish first instock product_cat-thiet-bi-quan-trac-khi-thai-lien-tuc product_tag-quan-trac-moi-truong-nhat-tin product_tag-thiet-bi-phan-tich-khi product_tag-tpf300 has-post-thumbnail shipping-taxable product-type-simple">
      <div class="col-inner">
        <div class="badge-container absolute left top z-1">
        </div>
        <div class="product-small box ">
          <div class="box-image">
            <div class="image-none">
              <a href="{{$url_link}}"
              aria-label="{{$product->title}}">
                <img width="247" height="296" src="{{$product->image}}"
                class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="{{$product->title}}"
                decoding="async" loading="lazy" fetchpriority="low">
              </a>
            </div>
            <div class="image-tools is-small top right show-on-hover">
            </div>
            <div class="image-tools is-small hide-for-small bottom left show-on-hover">
            </div>
            <div class="image-tools grid-tools text-center hide-for-small bottom hover-slide-in show-on-hover">
            </div>
          </div>
          <div class="box-text box-text-products" style="height: 178.406px;">
            <div class="title-wrapper">
              
              <h3 class="name product-title woocommerce-loop-product__title" style="height: 82px;">
                <a href="{{$url_link}}"
                class="woocommerce-LoopProduct-link woocommerce-loop-product__link">
                  {{$product->title}}
                </a>
              </h3>

            </div>
            <div class="price-wrapper" style="height: 21.5859px;">
              <span class="price">
                <span class="amount">
                  <a href="tel:{{ $web_information->information->phone }}">
                    {{ $array_translate[strtolower('Liên hệ')] ?? 'Liên hệ' }}
                  </a>
                </span>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>
  </div>

</div>
@endsection