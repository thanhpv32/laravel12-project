@extends('frontend.layouts.default')

@php
$title_detail = $detail->title ?? null;
$brief = $detail->brief ?? null;
$content = $detail->content ?? null;
$image = $detail->image != '' ? $detail->image : null;

$date = date('H:i d/m/Y', strtotime($detail->created_at));

$taxonomy = $detail->getTaxonomy;

// For taxonomy

$taxonomy_title = $taxonomy->title ?? null;
$image_background = $taxonomy->image ?? $web_information->image->background_breadcrumbs;

$taxonomy_alias = $taxonomy->url_part;

$taxonomy_url_link = route('frontend.service_category', ['alias' => $taxonomy_alias]) . '.html';

$seo_title = $detail->seo_title ?? $title_detail;
$seo_keyword = $detail->seo_keyword ?? null;
$seo_description = $detail->seo_description ?? $brief;
$seo_image = $image ?? null;

$url_current = url()->current();

$url_link = route('frontend.service_detail', $detail->url_part ?? 'aaa').'.html';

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
      
      <div id="col-526786999" class="col medium-12 small-12 large-12">
        <div class="col-inner text-right">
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
                {{$title_detail}}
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


<div class="row row-divided ">
  <div class="large-9 col">
    <article id="post-3728" class="post-3728 post type-post status-publish format-standard has-post-thumbnail hentry category-tin-tuc">
      <div class="article-inner ">
        <header class="entry-header">
          <div class="entry-image relative">
            <a href="#">
              <img width="1020" height="536" src="{{$image}}"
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
    {{--
    <div id="comments" class="comments-area">
      <div id="respond" class="comment-respond">
        <p id="reply-title" class="comment-reply-title">
          Để lại một bình luận
          <small>
            <a rel="nofollow" id="cancel-comment-reply-link" href="/nhat-tin-vinh-danh/#respond"
            style="display:none;">
              Hủy
            </a>
          </small>
        </p>
        <form action="https://nt-tech.vn/wp-comments-post.php" method="post" id="commentform"
        class="comment-form">
          <p class="comment-notes">
            <span id="email-notes">
              Email của bạn sẽ không được hiển thị công khai.
            </span>
            <span class="required-field-message">
              Các trường bắt buộc được đánh dấu
              <span class="required">
                *
              </span>
            </span>
          </p>
          <p class="comment-form-comment">
            <label for="comment">
              Bình luận
              <span class="required">
                *
              </span>
            </label>
            <textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525"
            required="">
            </textarea>
          </p>
          <p class="comment-form-author">
            <label for="author">
              Tên
              <span class="required">
                *
              </span>
            </label>
            <input id="author" name="author" type="text" value="" size="30" maxlength="245"
            autocomplete="name" required="">
          </p>
          <p class="comment-form-email">
            <label for="email">
              Email
              <span class="required">
                *
              </span>
            </label>
            <input id="email" name="email" type="email" value="" size="30" maxlength="100"
            aria-describedby="email-notes" autocomplete="email" required="">
          </p>
          <p class="comment-form-url">
            <label for="url">
              Trang web
            </label>
            <input id="url" name="url" type="url" value="" size="30" maxlength="200"
            autocomplete="url">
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
          value="0cAFcWeA750-82sfjaPkE4GbX4JQ4orB7dn8kPzFMC_5Jrkq3vI0cjkKGNPFjDW-ta04Ey7XoxegDHD2y0iZi5PuJH6QOHLSqRUgfyJ1prBVV9rwg2JMBNTgB60c5cc1f-E_JRnp6ElpDnZFWxWdJcqs9rmKO--PF-qQbeErW5y6KkrRKT_YpX58JNcXlBAjuvH6-r7t3fyO6eszhnfab8M6NYUfurKFePBl6KdaS9PF-UCyy71dNip_dsdgF73JnrzQSyU2Nuh4MHrtXG87_EVaqHXLiOw1Qf5dPQLiqBxNJtgDEz7d_78MOYc2ms2SOwJG8X6yj-8L7Y7F7_Y8Ow8hk_Kq3rQ45IGM3OKweXwaSKYguM8ccDAr8BJ1NOX1pTV0NvF-cNyMkomTpz4NC6oOaWQ6H-GoUaOUrH-BovRLek8fkDtxZr6R8FL4AufswqoHDMJqFXwxmUXaj7yWj3mr0RJQNxg-m3yrQYggM8JrDE4qqLiQ81PQVNtaJgZuRP_gM-wJp8WjgVj-9Aqopv9NHcjzA2LYtwdezEceKF-goBLQIE1Sng3QKOKsyqiQ0qyoxCinqFovCd5LsITjSPh7hmzZTWN6S8N3Am6bir3fy4lMsRbR7bDpshGSAzCB8yIKiWRcLxEX8EdD-d6uVkZ8rL8vVssGBwfwDpKXwU-xdbasb1eyT1m0i5xLqTa0dm8VKPWuHbzP1IDoAkyr4RoyASNZ6WJAPzcd_6udiNDSSX5HlasyEzLcXWuABIYVEpqfqbIh1PU-QHV8NlKcizGqrDvo2LVnhjkWMmC7PCSAJsnwMcRoY50mIquBn2SyGdKcRRocfvLpEAkxKVMTQc1hCVwZhkRdkcT16gUTcZB0o7vYIloeO63SFokLlcirN9rdISONA5FCw1EgqryerktKJUw45TRwUA4WWHD0hWv9aXcuQrTbLzjlGauuqmv6p0t_UlxtlRWxa7_7amsthGf5AB8tcEwORULedZ2aThjae5-rcZhb3LqCn6u_DjTAdrDjXOkJc6vQ-0XcXbWCvieQq6jlTqsmglH3bj72Q_UCqoXxevjLtqfh_gPM7aodN79M0nmxoEz7Pn7euQIlRufH0hLklbza9BQwuXv95eqgkaCQVhBRXUX6uVN0pANusKb-qbudiSWxrqW4bCjb8OxW6Aqhe2qJQGgJTG73CHx52LQTnPhwuqcX0KA1V9Kk7sclV8ZZjVReZ6Mi2uKmK9wzk4srzEZtsQUuyYzdHyTXuT69PQNt4ylC9W03HdcPznrvE_Vi2VL6cmo73N70yfTOfS5J17Hu5Aj2M6Wb7CqBun0bymNXzCCGPFcAtvfQoGUt5Nca-3WlbuLb5WxD3Jx9ASo1WjU5mRzzKwiT2f99GzutgmKnuVKVggT3x4BkUviSAo0sCDWDlTtot1T9iyaNkfcPBUMSwWrLt0EogjiO6Fuz_gIUXYkpsIXSloWVsIzWgAb27G52YP-I7uJBXicfW3K5_RMVDk_jdzCxg39PhRoSvjmV8nU6Txm4nU1UUxUqUMgFFJaa_tyy2DAEDifGA5bRfa5GDLLscqLQlm5SzO7H61hS1b7YC8x9CnumtC-JAHpD9Z3WCtaLy8row-UeTBWGDf0wneFvtiFOXZ12b6Wmr9pxu7A1E">
          <script data-loading-method="user-interaction" data-src="data:text/javascript,function%20wpcaptcha_captcha%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20grecaptcha.execute%28%226Lfi1aQrAAAAAO0V0rhCmtxu9pf41pmGfuBTYYvl%22%2C%20%7Baction%3A%20%22submit%22%7D%29.then%28function%28token%29%20%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20var%20captchas%20%3D%20document.querySelectorAll%28%22.agr-recaptcha-response%22%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20captchas.forEach%28function%28captcha%29%20%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20captcha.value%20%3D%20token%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D">
          </script>
          <script data-loading-method="user-interaction" data-src="data:text/javascript,jQuery%28%22form.woocommerce-checkout%22%29.on%28%22submit%22%2C%20function%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20setTimeout%28function%28%29%7B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20wpcaptcha_captcha%28%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C100%29%3B%0D%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%7D%29%3B">
          </script>
          <script id="wpcaptcha-recaptcha-js" data-loading-method="user-interaction"
          data-src="https://www.google.com/recaptcha/api.js?onload=wpcaptcha_captcha&amp;render=6Lfi1aQrAAAAAO0V0rhCmtxu9pf41pmGfuBTYYvl&amp;ver=1.31">
          </script>
          <p class="form-submit">
            <input name="submit" type="submit" id="submit" class="submit" value="Gửi bình luận">
            <input type="hidden" name="comment_post_ID" value="3728" id="comment_post_ID">
            <input type="hidden" name="comment_parent" id="comment_parent" value="0">
          </p>
        </form>
      </div>
      <!-- #respond -->
    </div>
    --}}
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

  <div class="row align-center">
    <h2 class="section-title section-title-center">
      <b>
      </b>
      <span class="section-title-main">
        {{ $array_translate[strtolower('Dự án liên quan')] ?? 'Dự án liên quan' }}
      </span>
      <b>
      </b>
    </h2>
    <div class="large-12 col">
      <div class="row large-columns-4 medium-columns- small-columns-1">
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
  </div>

</div>

@endsection
