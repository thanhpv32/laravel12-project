@extends('frontend.layouts.default')
@section('content')

<?php
$danhmuc_id = '-1';
$background_noibat = $list_image_txt = '';
$customer_root = $service_gallery = $list_image = $banner_popup = '';
$home_slide = $home_infor = $consonoibat = $whychooseus = $workingprocess = $ourteam = $camnhankhachhang = [];
$customer_partner = $whatwedo = $duanmoinhat = $list_banner = $tintucnoibat = $array_subscribe = [];

$array_forms = $array_contacts = $dichvu4 = $list_gallery = $list_gallery2 = $home_infor2 = $list_aboutus = [];

foreach ($blocksContent as $banner){
	// echo $banner->taxonomy.'<br>';
  $array_danhmuc = $banner->taxonomy != '' ? explode(',', $banner->taxonomy) : [];

  if ($banner->block_code === 'banner' && (in_array($danhmuc_id, $array_danhmuc))){
    $list_banner[] = $banner;
  }

  if ($banner->block_code === 'subscribe' && (in_array($danhmuc_id, $array_danhmuc))){
    $array_subscribe[] = $banner;
  }
  
  if ($banner->block_code === 'slider' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_slide[] = $banner;
  }

  if ($banner->block_code === 'partner' && (in_array($danhmuc_id, $array_danhmuc))){
    //$customer_partner[] = $banner;
    if($banner->image!=""){
    	$list_image_txt .= $banner->image.',';
    }
    if($banner->image_background!=""){
    	$list_image_txt .= $banner->image_background;
    }
    
  }

  if ($banner->block_code === 'noibat' && in_array($danhmuc_id, $array_danhmuc)){
    $consonoibat[] = $banner;
    if($banner->image_background!=""){
    	$background_noibat = $banner->image_background;
    }
    
  }
  if ($banner->block_code === 'intro' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_infor[] = $banner;
  }

  if ($banner->block_code === 'lydo' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $whychooseus[] = $banner;
  }

  if ($banner->block_code === 'working' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $workingprocess[] = $banner;
  }

  if ($banner->block_code === 'ourteam' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $ourteam[] = $banner;
  }

  if ($banner->block_code === 'camnhan' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $camnhankhachhang[] = $banner;
  }

  if ($banner->block_code === 'whatwedo' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $whatwedo[] = $banner;
  }

  if ($banner->block_code === 'projects' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $duanmoinhat[] = $banner;
  }

  if ($banner->block_code === 'news' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $tintucnoibat[] = $banner;
  }

  if ($banner->block_code === 'forms' && (in_array($danhmuc_id, $array_danhmuc))){
    $array_forms[] = $banner;
  }

  if ($banner->block_code === 'contact' && (in_array($danhmuc_id, $array_danhmuc))){
    $array_contacts[] = $banner;
  }

  if ($banner->block_code === 'aboutus' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $list_aboutus[] = $banner;
  }

  if ($banner->block_code === 'intro2' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $home_infor2[] = $banner;
  }

  if ($banner->block_code === 'dichvu4' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $dichvu4[] = $banner;
  }

  $txt_image = '';
  if ($banner->block_code === 'gallery' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $txt_image .= $banner->image.','.$banner->image_background.',';
    $list_gallery = explode(',',trim($txt_image,','));
  }
  $txt_image2 = '';
  if ($banner->block_code === 'gallery2' && $banner->parent_id == '' && (in_array($danhmuc_id, $array_danhmuc))){
    $txt_image2 .= $banner->image.','.$banner->image_background.',';
    $list_gallery2 = explode(',',trim($txt_image2,','));
  }

}
// dd($home_slide);
?>

<body class="home page-template page-template-elementor_header_footer page page-id-11 page-id-15 page-id-1832 page-id-489 page-id-602 wp-embed-responsive no-sidebar elementor-default elementor-template-full-width elementor-kit-7 elementor-page elementor-page-489 elementor-page-15 elementor-page-11 elementor-page-1832 elementor-page-602">
    <!-- back to top start -->
    <div id="scroll-percentage">
      <span id="scroll-percentage-value">
      </span>
    </div>
    <!-- back to top end -->
    <!-- preloader area start -->
    <div id="preloader" data-preloader="active" data-loaded="doted">
      <div class="preloader-close">
        x
      </div>
      <div class="sk-three-bounce">
        <div class="sk-child sk-bounce1">
        </div>
        <div class="sk-child sk-bounce2">
        </div>
        <div class="sk-child sk-bounce3">
        </div>
      </div>
    </div>
	    <!-- pre loader area end -->
	    <!-- header start -->
	    <!-- Header area start -->
	    @include('frontend.element.header')
	    <!-- Header area end -->
	    @include('frontend.element.popup')

	    @if(count($home_slide) > 0)
	      @include('frontend.element.slider', [
	        'home_slide' => $home_slide
	      ])
	    @endif

	    @if(count($home_infor) > 0)
	      @include('frontend.element.gioithieu', [
	        'home_infor' => $home_infor
	      ])
	    @endif
      @if(count($home_infor2) > 0)
        @include('frontend.element.gioithieu2', [
          'home_infor2' => $home_infor2
        ])
      @endif
    	@if(count($whatwedo) > 0)
      @include('frontend.element.whatwedo', [
        'whatwedo' => $whatwedo
      ])
    	@endif
      @if(count($dichvu4) > 0)
      @include('frontend.element.dichvu4', [
        'dichvu4' => $dichvu4
      ])
      @endif
      @if(count($duanmoinhat) > 0)
      @include('frontend.element.dichvu', [
        'duanmoinhat' => $duanmoinhat
      ])
    	@endif

      @if(count($consonoibat) > 0)
      @include('frontend.element.consonoibat', [
        'consonoibat' => $consonoibat,
        'background_noibat' => $background_noibat
      ])
    	@endif

    	@if(count($whychooseus) > 0)
      @include('frontend.element.lydo', [
        'whychooseus' => $whychooseus
      ])
    	@endif

    	@if(count($list_banner) > 0)
      @include('frontend.element.banner', [
        'list_banner' => $list_banner
      ])
    	@endif

      @if(count($workingprocess) > 0)
      @include('frontend.element.working', [
        'workingprocess' => $workingprocess
      ])
    	@endif

    	@if(count($ourteam) > 0)
      @include('frontend.element.ourteam', [
        'ourteam' => $ourteam
      ])
    	@endif

    	@if(count($camnhankhachhang) > 0)
      @include('frontend.element.khachhang', [
        'camnhankhachhang' => $camnhankhachhang
      ])
    	@endif

    	@if($list_image_txt !="")
      @include('frontend.element.partner', [
        'list_image_txt' => $list_image_txt
      ])
    	@endif

    	@if(count($tintucnoibat) > 0)
      @include('frontend.element.news', [
        'tintucnoibat' => $tintucnoibat
      ])
    	@endif


      @if(count($array_contacts) > 0)
      @include('frontend.element.contact', [
        'array_contacts' => $array_contacts
      ])
      @endif

      @if(count($array_forms) > 0)
      @include('frontend.element.forms', [
        'array_forms' => $array_forms
      ])
      @endif
      
      @if(count($list_gallery) > 0)
      @include('frontend.element.hoatdong', [
        'list_gallery' => $list_gallery
      ])
      @endif
      @if(count($list_gallery2) > 0)
      @include('frontend.element.gallery2', [
        'list_gallery' => $list_gallery2
      ])
      @endif

      @if(count($array_subscribe) > 0)
      @include('frontend.element.subscribe', [
        'array_subscribe' => $array_subscribe
      ])
      @endif


      
    </div>
    
    @include('frontend.element.footer')
    
  </body>
@endsection
