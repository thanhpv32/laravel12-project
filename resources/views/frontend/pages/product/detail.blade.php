@extends('frontend.layouts.default')

<?php 

  $title = $detail->title ?? $detail->title;
  $brief = $detail->mota ?? null;
  $content = $detail->chitiet ?? null;
  $image = $detail->image != '' ? $detail->image : null;
  $image_thumb = $detail->image_thumb != '' ? $detail->image_thumb : null;
  $date = date('H:i d/m/Y', strtotime($detail->created_at));

  $taxonomy_alias = $taxonomy->url_part;
  $taxonomy_title = $taxonomy->title ?? null;
  $image_background = $taxonomy->image ?? $web_information->image->background_breadcrumbs;

  $url_taxonomy = route('frontend.cms.product_category', ['alias' => $detail->url_part]) . '.html';
  $taxonomy_url_link = route('frontend.service_category', ['alias' => $taxonomy_alias]) . '.html';

  $title_taxonomy = $detail->taxonomy_title ?? $detail->taxonomy_title;

  $seo_title = $detail->meta_title ?? $title;
  $seo_keyword = $detail->meta_keyword ?? null;
  $seo_description = $detail->meta_description ?? $brief;
  $seo_image = $image ?? ($image_thumb ?? null);
	
	$parent_id = $taxonomy->parent_id;
	
  $listImage = $detail->json_params->image;

  array_unshift($listImage,$image);

  // dd($listImage);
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
              <a href="{{$taxonomy_url_link}}">
                {{$taxonomy_title}}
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

<div class="row content-row row-divided row-reverse">
  <div class="post-sidebar large-3 col">
    <div class="is-sticky-column">
      <div class="is-sticky-column__inner">
        <div id="custom_html-3" class="widget_text widget widget_custom_html">
          <div class="widget-title">
            {{ $array_translate[strtolower('Liên hệ tư vấn')] ?? 'Liên hệ tư vấn' }}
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
                        {{ $array_translate[strtolower('Gửi')] ?? 'Gửi' }}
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
  <div class="col large-9">
    <div class="product-main">
      <div class="row">
        <div class="product-gallery col large-5">
          <div class="product-images relative mb-half has-hover woocommerce-product-gallery woocommerce-product-gallery--with-images woocommerce-product-gallery--columns-4 images"
          data-columns="4" style="opacity: 1;">
            <div class="badge-container is-larger absolute left top z-1">
            </div>
            <div class="image-tools absolute top show-on-hover right z-3">
            </div>
            <div class="woocommerce-product-gallery__wrapper product-gallery-slider slider slider-nav-small mb-half is-draggable flickity-enabled"
            data-flickity-options="{
            &quot;cellAlign&quot;: &quot;center&quot;,
            &quot;wrapAround&quot;: true,
            &quot;autoPlay&quot;: false,
            &quot;prevNextButtons&quot;:true,
            &quot;adaptiveHeight&quot;: true,
            &quot;imagesLoaded&quot;: true,
            &quot;lazyLoad&quot;: 1,
            &quot;dragThreshold&quot; : 15,
            &quot;pageDots&quot;: false,
            &quot;rightToLeft&quot;: false       }" tabindex="0">
              <div class="flickity-viewport" style="height: 344.578px; touch-action: pan-y;">
                <div class="flickity-slider" style="left: 0px; transform: translateX(0%);">
                  <?php foreach($listImage as $_image){ ?>
                  <div data-thumb="{{$_image}}"
                  data-thumb-alt="Thiết bị phân tích lưu lượng, áp suất và nhiệt độ - TPF300"
                  data-thumb-srcset="{{$_image}} 100w, {{$_image}} 510w, {{$_image}} 300w, {{$_image}} 150w, {{$_image}} 600w"
                  data-thumb-sizes="(max-width: 100px) 100vw, 100px" class="woocommerce-product-gallery__image slide first is-selected"
                  style="position: absolute; left: 0%;">
                    <a href="{{$_image}}">
                      <img width="510" height="510" src="{{$_image}}"
                      class="wp-post-image ux-skip-lazy" alt="Thiết bị phân tích lưu lượng, áp suất và nhiệt độ - TPF300"
                      data-caption="" data-src="{{$_image}}"
                      data-large_image="{{$_image}}"
                      data-large_image_width="600" data-large_image_height="600" decoding="async"
                      loading="eager" srcset="{{$_image}} 510w, {{$_image}} 100w, {{$_image}} 300w, {{$_image}} 150w, {{$_image}} 600w"
                      sizes="auto, (max-width: 510px) 100vw, 510px" title="Thiết bị phân tích lưu lượng, áp suất và nhiệt độ - TPF300 1"
                      fetchpriority="high">
                    </a>
                  </div>
                  <?php } ?>

                </div>
              </div>
              <button class="flickity-button flickity-prev-next-button previous" type="button"
              aria-label="Previous">
                <svg class="flickity-button-icon" viewBox="0 0 100 100">
                  <path d="M 10,50 L 60,100 L 70,90 L 30,50  L 70,10 L 60,0 Z" class="arrow">
                  </path>
                </svg>
              </button>
              <button class="flickity-button flickity-prev-next-button next" type="button"
              aria-label="Next">
                <svg class="flickity-button-icon" viewBox="0 0 100 100">
                  <path d="M 10,50 L 60,100 L 70,90 L 30,50  L 70,10 L 60,0 Z" class="arrow"
                  transform="translate(100, 100) rotate(180) ">
                  </path>
                </svg>
              </button>
            </div>
            <div class="image-tools absolute bottom left z-3">
              <a href="#product-zoom" class="zoom-button button is-outline circle icon tooltip hide-for-small"
              title="Phóng to">
                <i class="icon-expand">
                </i>
              </a>
            </div>
          </div>
          <div class="product-thumbnails thumbnails slider-no-arrows slider row row-small row-slider slider-nav-small small-columns-4 is-draggable flickity-enabled"
          data-flickity-options="{
          &quot;cellAlign&quot;: &quot;left&quot;,
          &quot;wrapAround&quot;: false,
          &quot;autoPlay&quot;: false,
          &quot;prevNextButtons&quot;: true,
          &quot;asNavFor&quot;: &quot;.product-gallery-slider&quot;,
          &quot;percentPosition&quot;: true,
          &quot;imagesLoaded&quot;: true,
          &quot;pageDots&quot;: false,
          &quot;rightToLeft&quot;: false,
          &quot;contain&quot;: true
          }" tabindex="0">
            <div class="flickity-viewport" style="height: 80.3359px; touch-action: pan-y;">
              <div class="flickity-slider" style="left: 0px; transform: translateX(0%);">
                <?php foreach($listImage as $_image){ ?>
                <div class="col first is-selected is-nav-selected" style="position: absolute; left: 0%;">
                  <a>
                    <img src="{{$_image}}"
                    alt="" width="247" height="296" class="attachment-woocommerce_thumbnail"
                    loading="lazy" fetchpriority="low">
                  </a>
                </div>
                <?php } ?>
              </div>
            </div>
            <button class="flickity-button flickity-prev-next-button previous" type="button"
            disabled="" aria-label="Previous">
              <svg class="flickity-button-icon" viewBox="0 0 100 100">
                <path d="M 10,50 L 60,100 L 70,90 L 30,50  L 70,10 L 60,0 Z" class="arrow">
                </path>
              </svg>
            </button>
            <button class="flickity-button flickity-prev-next-button next" type="button"
            aria-label="Next">
              <svg class="flickity-button-icon" viewBox="0 0 100 100">
                <path d="M 10,50 L 60,100 L 70,90 L 30,50  L 70,10 L 60,0 Z" class="arrow"
                transform="translate(100, 100) rotate(180) ">
                </path>
              </svg>
            </button>
          </div>
        </div>
        <div class="product-info summary entry-summary col col-fit product-summary">
          <h1 class="product-title product_title entry-title">
            {{$title}}
          </h1>
          <div class="price-wrapper">
            <p class="price product-page-price ">
              <span class="amount">
                <a href="tel:{{ $web_information->information->phone }}">
                  {{ $array_translate[strtolower('Liên hệ')] ?? 'Liên hệ' }}
                </a>
              </span>
            </p>
          </div>
          <div class="product-short-description">
            <p style="white-space: pre-line;">{!! $brief !!}</p>
          </div>
          <div class="social-icons share-icons share-row relative">
          </div>
        </div>
      </div>
    </div>
    <div class="product-footer">
      <div class="product-page-sections">
        <div class="product-section">
          <div class="row">
            <div class="large-2 col pb-0 mb-0">
              <div class="uppercase mt">
                {{ $array_translate[strtolower('Trang chủ')] ?? 'Trang chủ' }}Mô tả
              </div>
            </div>
            <div class="large-10 col pb-0 mb-0">
              <div class="panel entry-content">
                {!! $content !!}
              </div>
            </div>
          </div>
        </div>
        {{--
        <div class="product-section">
          <div class="row">
            <div class="large-2 col pb-0 mb-0">
              <div class="uppercase mt">
                Đánh giá (0)
              </div>
            </div>
            <div class="large-10 col pb-0 mb-0">
              <div class="panel entry-content">
                <div id="reviews" class="woocommerce-Reviews row">
                  <div id="comments" class="col large-12">
                    <p class="woocommerce-Reviews-title normal">
                      Đánh giá
                    </p>
                    <p class="woocommerce-noreviews">
                      Chưa có đánh giá nào.
                    </p>
                  </div>
                  <div id="review_form_wrapper" class="large-12 col">
                    <div id="review_form" class="col-inner">
                      <div class="review-form-inner has-border">
                        <div id="respond" class="comment-respond">
                          <p id="reply-title" class="comment-reply-title" role="heading" aria-level="3">
                            Hãy là người đầu tiên nhận xét “Thiết bị phân tích lưu lượng, áp suất
                            và nhiệt độ – TPF300”
                            <small>
                              <a rel="nofollow" id="cancel-comment-reply-link" href="/thiet-bi-phan-tich-luu-luong-ap-suat-va-nhiet-do-tpf300/#respond"
                              style="display:none;">
                                Hủy
                              </a>
                            </small>
                          </p>
                          <form action="https://nt-tech.vn/wp-comments-post.php" method="post" id="commentform"
                          class="comment-form">
                            <div class="comment-form-rating">
                              <label for="rating" id="comment-form-rating-label">
                                Đánh giá của bạn&nbsp;
                                <span class="required">
                                  *
                                </span>
                              </label>
                              <p class="stars">
                                <span role="group" aria-labelledby="comment-form-rating-label">
                                  <a role="radio" tabindex="0" aria-checked="false" class="star-1" href="#">
                                    1 trên 5 sao
                                  </a>
                                  <a role="radio" tabindex="-1" aria-checked="false" class="star-2" href="#">
                                    2 trên 5 sao
                                  </a>
                                  <a role="radio" tabindex="-1" aria-checked="false" class="star-3" href="#">
                                    3 trên 5 sao
                                  </a>
                                  <a role="radio" tabindex="-1" aria-checked="false" class="star-4" href="#">
                                    4 trên 5 sao
                                  </a>
                                  <a role="radio" tabindex="-1" aria-checked="false" class="star-5" href="#">
                                    5 trên 5 sao
                                  </a>
                                </span>
                              </p>
                              <select name="rating" id="rating" required="" style="display: none;">
                                <option value="">
                                  Xếp hạng…
                                </option>
                                <option value="5">
                                  Rất tốt
                                </option>
                                <option value="4">
                                  Tốt
                                </option>
                                <option value="3">
                                  Trung bình
                                </option>
                                <option value="2">
                                  Không tệ
                                </option>
                                <option value="1">
                                  Rất tệ
                                </option>
                              </select>
                            </div>
                            <p class="comment-form-comment">
                              <label for="comment">
                                Đánh giá của bạn&nbsp;
                                <span class="required">
                                  *
                                </span>
                              </label>
                              <textarea id="comment" name="comment" cols="45" rows="8" required="">
                              </textarea>
                            </p>
                            <p class="comment-form-author">
                              <label for="author">
                                Tên&nbsp;
                                <span class="required">
                                  *
                                </span>
                              </label>
                              <input id="author" name="author" type="text" autocomplete="name" value=""
                              size="30" required="">
                            </p>
                            <p class="comment-form-email">
                              <label for="email">
                                Email&nbsp;
                                <span class="required">
                                  *
                                </span>
                              </label>
                              <input id="email" name="email" type="email" autocomplete="email" value=""
                              size="30" required="">
                            </p>
                            <p class="comment-form-cookies-consent">
                              <input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent"
                              type="checkbox" value="yes">
                              <label for="wp-comment-cookies-consent">
                                Lưu tên của tôi, email, và trang web trong trình duyệt này cho lần bình
                                luận kế tiếp của tôi.
                              </label>
                            </p>
                            <input type="hidden" name="g-recaptcha-response" class="agr-recaptcha-response"
                            value="0cAFcWeA5zqzi-8uVtYjubTkmZQ3wJbcauZB4dXwApQHXnUqs1WtBwbwDPpSru0J9DF4R101EkoSDKu9bcwu5Ipx6HdEt3RnuwqV8s9F5eUPhUBG93lnaaNyXDAOps4FcL7DuLBMCWrpMnrso11vv5gn9hYOYdmBiNW1zUezFXCrNt8Etpfpj5xNBRTCZDMQPdkmXcY6ynvFZH0ZVkBcxZOo0Toe-9fy4QhnyS9wHnIlzRjOIISdXqFOmMvzbNJ8sVv8t32OEuQ4eRtNQ-7OS4zIzSMAdUBGy5Eqc1E1_qfvwxnCTGlROW9gbM1snnObWYLUBV2QB0o1k8q8OtlCoGDNImy8ctxwuhMzOjM-LrFAhaDRI04lZEPtgeBCKmciEyvtQn6il-4QD3e0R0IUoTZEmQKwTYk8iDC0V-jOplFVlcNtE9yNpH_Qkpgy8nnxtbdZ66ydJRwZe3fgZNbZ9rQ6ZdUU5UWyU7qxWFxcoL3tlzWyw-FkodVIRpRa4lqvR--gvnTO2nXyvYd4DM3ojivvxClzDVlBiNsqwkd6MfqiV_MOqJ3HKMgVe-r-iRBgJEuSW8RuIyIvVgM_lwMzq2R4Y5DyLp5vXp2a0xcp4qgrYT7RWWgRznpoyv5RFHWMvah9XxKp7m5UGHoHsK4-nP95uHo5tUJMSdLkQ_G6eKXlTVdy6YOlygUPyC-_wNdvpSpUillXB_WNIrZvaka5MYKojVMVG109cn5M0Dh2HpQ6LeUEErQamgwhfi-ljHr7v7ZjTQ_1gzOhzW8V2-oaJGpDyIIrWtv9LHV_SeUuxrZ2q_4lrRpQnl09ru5icvArfPOf59O3XtIe4UPxZZApHx8_uWf3caUYrNvbR5IWG9ygDMMXQ1uw0viambs6NCcKzFGF2RKoxWoIIvKv2CmSlE12UGdbLKyjZ3mrE3j2smxsVK2K4bSvDjIvR8g4W9udL2pvFg9jokrXdEzMOzgxqsmTZu0QJ67DE6xeRc8lebdAxWsFmWwAKjwNP23xKhH2tkjeql-C8cSsnMLHGj5_Ixx38okph3TWvI1NS6I8ncCi6B9o2FtbfttY3zU8GmpOr2yrP1fy_K8dPGeCxKiF65f52aTjdr1GoSlUvef_WR19JDaEmKl-DQFCTjhGK8wBs7JoPHTy2ddSmOLVOGEJDZzzZXKEIoy65D0NpjmomGdogyaa_mxCAK-zhrYh8GXlhYDy6-zbbjwNAhUZECEjlBncPT_8iOA17LSsd-N0ONWmi90nsA7WhUkuoQDPr-UzaZ1hPuWhraAzVNI8Xc1eZkNRz-TfGn6kC2X0GOAgASab5FOz1pUimRMkcp9ovrgGz5SNSmNj7yDrqZxyGnQ7xKwme3zvx5xTE1BQsZRBlbf01JfhFOvM-vfz2RGRRpIk0yy4YDes0g8RTOSFVzbf1qdiq0E-NcVfMqkm1elG5iZUNSUvfvBv4yrbYfujT_Xpn1vHd3koQ5TfmEvXfkzEkzRFxZi6njCLgmHIb-Wl92rveq_24n_JKr_TSrIbIE8pWTFx8-1yla_k9m2XW1NL2CaCsIQZW3LOIouVffb7tfJlYICwJcj9NmtzeqTXEU1Od3eixM7-359pt69nwNZAjLazU_njcwcZjTKw9abfVRMCEnBiSiRFGp4LI">
                            <script data-loading-method="user-interaction" data-src="data:text/javascript,function%20wpcaptcha_captcha%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20grecaptcha.execute%28%226Lfi1aQrAAAAAO0V0rhCmtxu9pf41pmGfuBTYYvl%22%2C%20%7Baction%3A%20%22submit%22%7D%29.then%28function%28token%29%20%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20var%20captchas%20%3D%20document.querySelectorAll%28%22.agr-recaptcha-response%22%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20captchas.forEach%28function%28captcha%29%20%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20captcha.value%20%3D%20token%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D">
                            </script>
                            <script data-loading-method="user-interaction" data-src="data:text/javascript,jQuery%28%22form.woocommerce-checkout%22%29.on%28%22submit%22%2C%20function%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20setTimeout%28function%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20wpcaptcha_captcha%28%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C100%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B">
                            </script>
                            <script id="wpcaptcha-recaptcha-js" data-loading-method="user-interaction"
                            data-src="https://www.google.com/recaptcha/api.js?onload=wpcaptcha_captcha&amp;render=6Lfi1aQrAAAAAO0V0rhCmtxu9pf41pmGfuBTYYvl&amp;ver=1.31">
                            </script>
                            <p class="form-submit">
                              <input name="submit" type="submit" id="submit" class="submit" value="Gửi đi">
                              <input type="hidden" name="comment_post_ID" value="2437" id="comment_post_ID">
                              <input type="hidden" name="comment_parent" id="comment_parent" value="0">
                            </p>
                          </form>
                        </div>
                        <!-- #respond -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        --}}
      </div>
    </div>
  </div>
</div>


<div class="row align-center">
  <h2 class="section-title section-title-center">
    <b>
    </b>
    <span class="section-title-main">
      {{ $array_translate[strtolower('Sản phẩm liên quan')] ?? 'Sản phẩm liên quan' }}
    </span>
    <b>
    </b>
  </h2>
  <div class="large-12 col">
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
  </div>
</div>

@endsection
