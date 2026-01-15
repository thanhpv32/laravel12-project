@extends('frontend.layouts.default')
@section('content')
<?php 
$danhmuc_id = '-1';
$home_slide = $home_intro = $home_lydo = $home_noibat = $home_partner = $home_customer = $home_banner = $home_news = $home_giaiphap = $home_dichvu = $home_duannoibat = [];

$home_forms = '';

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
  
  <div class="container section-title-container hidden">
    <h1 class="section-title section-title-normal">
      <b>
      </b>
      <span class="section-title-main">
        {{$web_information->information->site_name ?? ''}}
      </span>
      <b>
      </b>
    </h1>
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

  @if($home_forms!="")
    @include('frontend.element.b11_dangky', [
      'home_forms' => $home_forms,
    ])
  @endif






@endsection
