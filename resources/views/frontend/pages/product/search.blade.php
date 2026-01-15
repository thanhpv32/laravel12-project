@extends('frontend.layouts.default')

@php
$page_title = 'Tìm kiếm sản phẩm';
$title = 'Kết quả tìm kiếm';
$image = '';

$category_id = $paramPost['category'] ?? '';
$listSearch = App\Http\Services\ContentService::getSearch(['status'=>'true'])->get();
$searchDetail = App\Http\Services\ContentService::getSearchDetail(['status'=>'true'])->get();

$arr_group_search = $_REQUEST['group_search'] ?? array();

$array_category = [];
foreach ($taxonomy_all as $category) {
	if ($category->parent_id != '') {
		$array_category[$category->parent_id] = $category->parent_id;
	}
}
@endphp

@section('content')
  
	<section id="content">

		<div class="breadcrumb full-width">
			<div class="background-breadcrumb"></div>
			<div class="background">
				<div class="shadow"></div>
				<div class="pattern">
					<div class="container">
						<div class="clearfix">
							<ul class="breadcrumb" itemscope="" itemtype="http://data-vocabulary.org/Breadcrumb">
							   <li class="item"><a itemprop="url" title="Trang chủ" href="{{ route('frontend.home') }}">
							   <span itemprop="title">Trang chủ</span></a></li>
							   <li class="item" itemprop="title"><a itemprop="url">{{ $page_title }}</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>


		<div class="main-content full-width inner-page">
			<div class="background-content"></div>
			<div class="background">
				<div class="shadow"></div>
				<div class="pattern">
					<div class="container">
						<div class="row">
							
							<div class="col-md-3 hidden-xs hidden-sm" id="column_left">

								<div class="hst fadeIn" style="margin-bottom: 20px;">
									<div class="panel-group" id="menu_left2">
										<?php 
										foreach($taxonomy_all as $taxonomy){
										$hienthi = trim($taxonomy->hienthi,';');
										$vitrihienthi = explode(';',$hienthi); // chuyển về mảng
										if(in_array('1',$vitrihienthi)){
											if(in_array($taxonomy->id,$array_category)){
										?>
										<div class="panel panel-default">
											<div class="panel-heading">
											  <h4 class="panel-title">
												<a href='/{{ $taxonomy->taxonomy }}/{{ $taxonomy->url_part }}.html'>
												<img style="width: 30px; max-height: 30px; height: auto;" src="{{ $taxonomy->json_params->image_background }}" /> {{ $taxonomy->title }}
												</a>
												<a data-toggle="collapse" data-parent="#accordion" href="#collapse{{ $taxonomy->id }}">
												<span style="float:right;font-size: 12px;line-height: 22px;"><i class="fa fa-plus"></i></span>
												</a>
												
											  </h4>
											</div>
											<div id="collapse{{ $taxonomy->id }}" class="panel-collapse collapse">
												<div class="panel-body">
													
													<?php 
													$i=0;
													foreach($taxonomy_all as $sub_taxonomy){ 
														if($sub_taxonomy->parent_id == $taxonomy->id){
														if(in_array($sub_taxonomy->id,$array_category)){?>
														
														<p>
															<a href="/{{ $sub_taxonomy->taxonomy }}/{{ $sub_taxonomy->url_part }}.html">
															 {{ $sub_taxonomy->title }}
															</a>
															<a data-toggle="collapse" data-parent="#accordion" href="#collapse{{ $sub_taxonomy->id }}">
															<span style="float:right;font-size: 12px;line-height: 22px;"><i class="fa fa-plus"></i></span>
															</a>
														</p>
														
														<div id="collapse{{ $sub_taxonomy->id }}" class="panel-collapse collapse">
															<div class="panel-body">
																<?php 
																$i=0;
																foreach($taxonomy_all as $sub){ 
																	if($sub->parent_id == $sub_taxonomy->id){ $i++; ?>
																<p>
																	<a href='/{{ $sub->taxonomy }}/{{ $sub->url_part }}.html'>
																	 {{ $sub->title }}
																	</a>
																</p>
																<?php }} ?>
															</div>
														</div>
														<?php }else{?>
														<p>
															<a href='/{{ $sub_taxonomy->taxonomy }}/{{ $sub_taxonomy->url_part }}.html'>
															 {{ $sub_taxonomy->title }}
															</a>
														</p>
													<?php } } } ?>
													
												</div>
											</div>
										</div>
										<?php }else{ ?>
										<div class="panel panel-default">
											<div class="panel-heading">
											  <h4 class="panel-title">
												
												<a href='/{{ $taxonomy->taxonomy }}/{{ $taxonomy->url_part }}.html'>
												<img style="width: 30px; max-height: 30px; height: auto;" src="{{ $taxonomy->json_params->image_background }}" /> {{ $taxonomy->title }}
												</a>
												
											  </h4>
											</div>
										</div>
										<?php } } } ?>
											
									</div>
								</div>
								
								<div class="panel-group" id="accordion">
									<form action="{{ route('frontend.cms.product_search') }}" id='form-search' method="get">
										<?php foreach($listSearch as $key=> $lssearch){ ?>
										<div class="panel panel-default">
											<div class="panel-heading">
											  <h4 class="panel-title">
												<a data-toggle="collapse" data-parent="#accordion" href="#collapses{{ $lssearch->id }}">
												{{ $lssearch->title }}</a>
											  </h4>
											</div>
											<div id="collapses{{ $lssearch->id }}" class="panel-collapse collapse in <?php //if($key==0) echo 'in'; ?>">
											  <div class="panel-body">
												<?php foreach($searchDetail as $sdetail){ if($sdetail->group_id == $lssearch->id){ ?>
												<p>
													<label>
													<input onclick="groupSearch({{ $sdetail->id }})" type="checkbox" name="group_search[]" value="{{ $sdetail->id }}" <?php if(in_array($sdetail->id,$arr_group_search)) { echo 'checked';} ?> /> {{ $sdetail->title }}
													</label>
												</p>
												<?php } } ?>
											  </div>
											</div>
										</div>
										<?php } ?>
										<input type="hidden" name="category" value="{{$category_id}}" />
										<button class="btn" type="submit" style="background: #4a984c;margin-top: 10px;"><i class="fa fa-search"></i> {{ $array_translate[strtolower('Tìm kiếm')] ?? 'Tìm kiếm' }}</button>
									</form>
								</div>
								
							</div>

							<div class="col-md-9">
								<div class="row">
									<div class="col-md-12 center-column " id="content">
										<div id="mfilter-content-container">
											<div class="posts ">
												<h1 class="title_cat"><span>{{ $title }}</span></h1>
											</div>
											<div class="product-grid active">
												<div class="row">
													
													@foreach ($posts as $spnoibat)
													@php
													$title = $spnoibat->title;
													$mota = $spnoibat->mota ?? $spnoibat->mota;
													$image = $spnoibat->image ?? ($spnoibat->image ?? null);
													// Viet ham xu ly lay alias bai viet
													$url_link = route('frontend.cms.product', ['alias_detail'=>$spnoibat->alias]) . '.html';
													@endphp
													<div class="block col-sm-3 col-xs-6 col-mobile-12  ">
																<!-- Product -->
														<div id="idpr_5" class="product product_wg clearfix product-hover">
															<div class="left">
																<div class="image ">
																	<a class="sss zoomIn" href="{{ $url_link }}" title="{{ $spnoibat->title }}">
																		<img src="{{ $spnoibat->image }}" title="{{ $spnoibat->title }}" alt="{{ $spnoibat->title }}" class="">
																	</a>
																	<?php if($spnoibat->danhdau !=""){ ?>
																	<div class="tag"><span class="gifts">{{$spnoibat->danhdau}}</span></div> <?php } ?>
																	<div class="button-group cartinfo--right">
																		<button onclick="addToCart({{ $spnoibat->id }})" class="btn-button addToCart" title="{{ $array_translate[strtolower('Thêm vào giỏ')] ?? 'Thêm vào giỏ' }}" type="button">
																			<i class="fa fa-shopping-cart"></i>
																		</button>
																		<a href="{{ $url_link }}" class="btn-button compare" type="button" title="Chi tiết sản phẩm" >
																			<i class="fa fa-eye"></i>
																		</a>
																	</div>
																</div>
															</div>
															<div class="right">
																<div class="name product-name" style="height: 48px;">
																	<div class="label-discount green saleclear"></div>
																	<a href="{{ $url_link }}" title="{{ $spnoibat->title }}">{{ $spnoibat->title }}</a>
																</div>
																<p style="width: 100%;">
																	<?php if($spnoibat->gia > 0){ ?>
																	<span class="product-price"><?php echo number_format($spnoibat->gia, 0, ',', '.'); ?> </span>
																	<span class="money">đ</span>
																	<?php }else{ ?>
																	<span class="product-price"> Liên hệ </span>
																	<?php } ?>
																	<?php if($spnoibat->giakm > 0){ ?>
																	<span class="product-price-km"><?php echo number_format($spnoibat->giakm, 0, ',', '.'); ?> </span>
																	<span class="money">đ</span>
																	<?php } ?>
																</p>
																
																<div class="shopping-cart" style="width: 100%; /*float: left;*/ " onclick="addToCart({{ $spnoibat->id }})">
																	<i class="fa-solid fa-shopping-cart"></i> {{ $array_translate[strtolower('Thêm vào giỏ')] ?? 'Thêm vào giỏ' }}
																</div>
																
															</div>
														</div>
													</div>
													@endforeach
												</div>
											</div>
											<div class="phantrang text-center">
												{{ $posts->withQueryString()->links('frontend.pagination.default') }}
											</div>
											
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
    </section>
@endsection
