@extends('frontend.layouts.default')

<?php 
$image = $taxonomy->image;
$seo_title = $taxonomy->title;
$seo_keyword = $taxonomy->seo_keyword;
$seo_description = $taxonomy->seo_description;
$seo_image = $image ?? null;

?>

@section('content')

<div id="content" role="main" class="content-area">
  <div class="row align-middle align-center" id="row-551706395">
    <?php
  foreach($blocksContent as $banner){
    if($banner->block_code == 'contact'){ ?>
    <div id="col-1362928702" class="col medium-6 small-12 large-6" data-animate="fadeInUp"
    data-animate-transform="true" data-animate-transition="true" data-animated="true">
      <div class="col-inner text-center">
        {!! $banner->content !!}
      </div>
      <style>
        #col-1362928702 > .col-inner { padding: 0px 0px 0px 0px; }
      </style>
    </div>
  <?php }} ?>
    <div id="col-1583762662" class="col medium-6 small-12 large-6" data-animate="fadeInUp"
    data-animate-transform="true" data-animate-transition="true" data-animated="true">
      <div class="col-inner">
        <div id="gap-409694444" class="gap-element clearfix" style="display:block; height:auto;">
          <style>
            #gap-409694444 { padding-top: 40px; }
          </style>
        </div>
        <div class="text1">
          <p style="text-align: center;">
            <span style="font-size: 23px; color: #4cb5f5;">
              <span style="font-size: 24px;">
                <strong>
                  <span style="color: #93221d;">
                    {{ $array_translate[strtolower('Đăng Ký Nhận Thông Tin Tại Đây')] ?? 'Đăng Ký Nhận Thông Tin Tại Đây' }}
                  </span>
                </strong>
              </span>
              &nbsp;
            </span>
          </p>
        </div>
        <div class="wpcf7 js" id="wpcf7-f436-p207-o1" lang="vi" dir="ltr">
          <div class="screen-reader-response">
            <p role="status" aria-live="polite" aria-atomic="true">
            </p>
            <ul>
            </ul>
          </div>
          <form action="/gui-lien-he" method="post" class="wpcf7-form init" aria-label="Form liên hệ">
            @csrf
            <div style="display: none;">
              <input type="hidden" name="post_id" value="">
            </div>
            <div class="form-contact-twocol">
              <div id="info-left">
                <p>
                  <span class="wpcf7-form-control-wrap" data-name="your-name">
                    <input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required contact-input"
                    aria-required="true" aria-invalid="false" placeholder="{{ $array_traatnsle[strtolower('Họ tên *')] ?? 'Họ tên *' }}" value=""
                    type="text" name="name">
                  </span>
                  <i id="icon-form" class="icon-user">
                  </i>
                </p>
              </div>
              <div id="info-right">
                <p>
                  <span class="wpcf7-form-control-wrap" data-name="your-number">
                    <input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel contact-input"
                    aria-required="true" aria-invalid="false" placeholder="{{ $array_traatnsle[strtolower('Di động')] ?? 'Di động' }}" value=""
                    type="tel" name="phone">
                  </span>
                  <i id="icon-form" class="icon-phone">
                  </i>
                </p>
              </div>
            </div>
            <p>
              <span class="wpcf7-form-control-wrap" data-name="your-email">
                <input size="40" maxlength="400" class="wpcf7-form-control wpcf7-email wpcf7-text wpcf7-validates-as-email contact-input"
                aria-invalid="false" placeholder="Email" value="" type="email" name="email">
              </span>
              <i id="icon-form" class="icon-envelop">
              </i>
            </p>
            <p>
              <span class="wpcf7-form-control-wrap" data-name="your-subject">
                <input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text contact-input"
                aria-invalid="false" placeholder="{{ $array_traatnsle[strtolower('Dịch vụ cần tư vấn')] ?? 'Dịch vụ cần tư vấn' }}" value="" type="text" name="subject">
              </span>
              <i id="icon-form" class="icon-search">
              </i>
            </p>
            <p>
              <span class="wpcf7-form-control-wrap" data-name="your-message">
                <textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea contact-input"
                aria-invalid="false" placeholder="{{ $array_traatnsle[strtolower('Nội dung cần tư vấn')] ?? 'Nội dung cần tư vấn' }}" name="content"></textarea>
              </span>
              <i id="icon-form" class="icon-chat">
              </i>
            </p>
            <center>
              <p>
                <input class="wpcf7-form-control wpcf7-submit has-spinner mywebsite-custom-button"
                type="submit" value="Gửi Đi">
                <span class="wpcf7-spinner">
                </span>
              </p>
            </center>
            
            <div class="wpcf7-response-output" aria-hidden="true">
            </div>
          </form>
        </div>
      </div>
      <style>
        #col-1583762662 > .col-inner { padding: 0px 48px 0px 0px; }
      </style>
    </div>
    <div id="col-197537321" class="col small-12 large-12">
      <div class="col-inner">
        {!! $web_information->source_code->map !!}
      </div>
    </div>
  </div>
</div>

@endsection
