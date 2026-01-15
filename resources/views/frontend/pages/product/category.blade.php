@extends('frontend.layouts.default')

<?php 
$page_title = $taxonomy->title ?? ($page->title ?? $page->name);

$parent_id = $taxonomy->parent_id;

$danhmuc_id = $taxonomy_id = $taxonomy->id;

$image_background = $taxonomy->image ?? $web_information->image->background_breadcrumbs;

$title = $taxonomy->title ?? ($taxonomy->title ?? null);
$image = $taxonomy->image ?? null;
$seo_title = $taxonomy->meta_title ?? $title;
$seo_keyword = $taxonomy->meta_keyword ?? null;
$seo_description = $taxonomy->meta_description ?? null;
$seo_image = $image ?? null;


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


<div class="row category-page-row">
  <div class="col large-12">
    <div id="gap-163684122" class="gap-element clearfix" style="display:block; height:auto;">
      <style>
        #gap-163684122 { padding-top: 10px; } @media (min-width:850px) { #gap-163684122
        { padding-top: 30px; } }
      </style>
    </div>
    {{--
    <div class="row row-collapse" style="max-width:800px" id="row-711912570">
      <div id="col-1997590102" class="col small-12 large-12">
        <div class="col-inner">
          <div class="row row-collapse" id="row-624514871">
            <div id="col-1725716139" class="col small-12 large-12">
              <div class="col-inner">
                <div class="row image-none title-h2 large-columns-2 medium-columns-2 small-columns-2 row-small">
                  <div class="product-category col">
                    <div class="col-inner">
                      <a aria-label="Truy cập danh mục sản phẩm Bộ truyền dữ liệu (Datalogger)"
                      href="https://nt-tech.vn/bo-truyen-du-lieu-datalogger/">
                        <div class="box box-category has-hover box-default ">
                          <div class="box-image">
                            <div class="">
                              <img src="https://nt-tech.vn/wp-content/uploads/2025/06/nhattin-bo-truyen-du-lieu-datalogger-381-200-j-300x200.jpg"
                              alt="Bộ truyền dữ liệu (Datalogger)" width="300" height="300" loading="lazy"
                              fetchpriority="low" srcset="https://nt-tech.vn/wp-content/uploads/2025/06/nhattin-bo-truyen-du-lieu-datalogger-381-200-j.jpg 381w, https://nt-tech.vn/wp-content/uploads/2025/06/nhattin-bo-truyen-du-lieu-datalogger-381-200-j-300x157.jpg 300w"
                              sizes="auto">
                            </div>
                          </div>
                          <div class="box-text text-center">
                            <div class="box-text-inner">
                              <h2 class="uppercase header-title">
                                Bộ truyền dữ liệu (Datalogger)
                              </h2>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                  <div class="product-category col">
                    <div class="col-inner">
                      <a aria-label="Truy cập danh mục sản phẩm Phần mềm giám sát &amp; quản lý dữ liệu môi trường"
                      href="https://nt-tech.vn/phan-mem-tiep-nhan-quan-ly-du-lieu-moi-truong/">
                        <div class="box box-category has-hover box-default ">
                          <div class="box-image">
                            <div class="">
                              <img src="https://nt-tech.vn/wp-content/uploads/2025/06/phan-mem-giam-sat-va-quan-ly-du-lieu-moi-truong-nhat-tin-370-200-j-300x200.jpg"
                              alt="Phần mềm giám sát &amp; quản lý dữ liệu môi trường" width="300" height="300"
                              loading="lazy" fetchpriority="low" srcset="https://nt-tech.vn/wp-content/uploads/2025/06/phan-mem-giam-sat-va-quan-ly-du-lieu-moi-truong-nhat-tin-370-200-j.jpg 370w, https://nt-tech.vn/wp-content/uploads/2025/06/phan-mem-giam-sat-va-quan-ly-du-lieu-moi-truong-nhat-tin-370-200-j-300x162.jpg 300w"
                              sizes="auto">
                            </div>
                          </div>
                          <div class="box-text text-center">
                            <div class="box-text-inner">
                              <h2 class="uppercase header-title">
                                Phần mềm giám sát &amp; quản lý dữ liệu môi trường
                              </h2>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                  <div class="product-category col">
                    <div class="col-inner">
                      <a aria-label="Truy cập danh mục sản phẩm Thiết bị quan trắc khí" href="https://nt-tech.vn/thiet-bi-quan-trac-khi-thai-lien-tuc/">
                        <div class="box box-category has-hover box-default ">
                          <div class="box-image">
                            <div class="">
                              <img src="https://nt-tech.vn/wp-content/uploads/2025/04/b1f5cb02962725797c361-247x296.png"
                              alt="Thiết bị quan trắc khí" width="300" height="300" loading="lazy" fetchpriority="low"
                              srcset="https://nt-tech.vn/wp-content/uploads/2025/04/b1f5cb02962725797c361-300x300.png 300w, https://nt-tech.vn/wp-content/uploads/2025/04/b1f5cb02962725797c361-150x150.png 150w, https://nt-tech.vn/wp-content/uploads/2025/04/b1f5cb02962725797c361-768x768.png 768w, https://nt-tech.vn/wp-content/uploads/2025/04/b1f5cb02962725797c361-600x600.png 600w, https://nt-tech.vn/wp-content/uploads/2025/04/b1f5cb02962725797c361-100x100.png 100w, https://nt-tech.vn/wp-content/uploads/2025/04/b1f5cb02962725797c361.png 1000w"
                              sizes="auto">
                            </div>
                          </div>
                          <div class="box-text text-center">
                            <div class="box-text-inner">
                              <h2 class="uppercase header-title">
                                Thiết bị quan trắc khí
                              </h2>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                  <div class="product-category col">
                    <div class="col-inner">
                      <a aria-label="Truy cập danh mục sản phẩm Thiết bị quan trắc nước, nước thải"
                      href="https://nt-tech.vn/thiet-bi-quan-trac-nuoc-thai/">
                        <div class="box box-category has-hover box-default ">
                          <div class="box-image">
                            <div class="">
                              <img src="https://nt-tech.vn/wp-content/uploads/woocommerce-placeholder-247x296.png"
                              alt="Thiết bị quan trắc nước, nước thải" width="300" height="300" loading="lazy"
                              fetchpriority="low" srcset="https://nt-tech.vn/wp-content/uploads/woocommerce-placeholder-300x300.png 300w, https://nt-tech.vn/wp-content/uploads/woocommerce-placeholder-100x100.png 100w, https://nt-tech.vn/wp-content/uploads/woocommerce-placeholder-600x600.png 600w, https://nt-tech.vn/wp-content/uploads/woocommerce-placeholder-1024x1024.png 1024w, https://nt-tech.vn/wp-content/uploads/woocommerce-placeholder-150x150.png 150w, https://nt-tech.vn/wp-content/uploads/woocommerce-placeholder-768x768.png 768w, https://nt-tech.vn/wp-content/uploads/woocommerce-placeholder.png 1200w"
                              sizes="auto">
                            </div>
                          </div>
                          <div class="box-text text-center">
                            <div class="box-text-inner">
                              <h2 class="uppercase header-title">
                                Thiết bị quan trắc nước, nước thải
                              </h2>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div id="gap-1074217633" class="gap-element clearfix" style="display:block; height:auto;">
      <style>
        #gap-1074217633 { padding-top: 10px; } @media (min-width:850px) { #gap-1074217633
        { padding-top: 30px; } }
      </style>
    </div>--}}
    <div class="shop-container">
	  {{--
      <div class="product-brands-in-cat">
        <div class="product-brands-title">
          Hãng cung cấp
        </div>
        <ul class="brand-list">
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/">
              <span>
                Tất cả
              </span>
            </a>
          </li>
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/?brand=dr-fodisch" style="display:block;text-decoration:none;">
              <span>
                Dr. Födisch
              </span>
            </a>
          </li>
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/?brand=siemens" style="display:block;text-decoration:none;">
              <span>
                Siemens
              </span>
            </a>
          </li>
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/?brand=advantech" style="display:block;text-decoration:none;">
              <span>
                Advantech
              </span>
            </a>
          </li>
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/?brand=delta-phase" style="display:block;text-decoration:none;">
              <span>
                Delta Phase
              </span>
            </a>
          </li>
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/?brand=fives-pillard" style="display:block;text-decoration:none;">
              <span>
                Fives Pillard
              </span>
            </a>
          </li>
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/?brand=madur-eu" style="display:block;text-decoration:none;">
              <span>
                Madur (EU)
              </span>
            </a>
          </li>
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/?brand=china" style="display:block;text-decoration:none;">
              <span>
                China
              </span>
            </a>
          </li>
          <li>
            <a href="https://nt-tech.vn/thiet-bi-quan-trac/?brand=cac-hang-khac" style="display:block;text-decoration:none;">
              <span>
                Các hãng khác
              </span>
            </a>
          </li>
        </ul>
      </div>
      --}}
      <div class="woocommerce-notices-wrapper">
      </div>
      <div class="products row row-small large-columns-4 medium-columns-3 small-columns-2 has-equal-box-heights equalize-box">
        <?php foreach($posts as $product){ 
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
      <!-- row -->
      <div class="container">

      	{{ $posts->withQueryString()->links('frontend.pagination.index') }}

      </div>
    </div>
    <!-- shop container -->
    <div class="page-description">
      {!! $taxonomy->content ?? '' !!}
    </div>
  </div>
</div>

@endsection
