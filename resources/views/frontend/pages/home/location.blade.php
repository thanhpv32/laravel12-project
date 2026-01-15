@extends('frontend.layouts.default')
@section('content')

<?php
$page_title = "Hệ thống cửa hàng";
 ?>

<style>
.section-news2{margin-bottom: 30px;}
.section-news2 .box-no-advanced img{border-radius: 8px;}
.locations {margin-bottom: 30px;}


.tab-content {
	display: none;
}

.tab-content:target {
	display: block;
}

.tab-content.active {
	display: block;
}
.htabs a {background-color: unset;border-bottom: none; font-size: 16px;color: #000!important;line-height: 20px;padding: 0;}
.htabs a.selected{font-size: 16px;background: none; color: #4a984c!important}

</style>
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
							<div class="col-md-4">
								<div id="tabs" class="htabs">
									@foreach($blocksContent as $banner)
									@if($banner->block_code == 'locations')
									<div class="panel-group" id="accordion">
										<div class="panel panel-default">
											<div class="panel-heading">
											  <h4 class="panel-title">
												<a href="#tab-{{$banner->id}}">
												{{$banner->title}}</a>
											  </h4>
											  <p>{{$banner->brief}}</p>
											</div>
								
										</div>
									</div>
									
								
								
										{{--
										<a href="#tab-{{$banner->id}}" class="selected">
										<span>{{$banner->title}}</span>
										<span>{{$banner->brief}}</span>
										</a>
										--}}
									@endif
									@endforeach
								</div>
							</div>
							
							<div class="col-md-8">
								@foreach($blocksContent as $banner)
								@if($banner->block_code == 'locations')
								<div id="tab-{{$banner->id}}" class="tab-content">
									<div class="meta-row">
										{!! $banner->content !!}
									</div>
								</div>
								@endif
								@endforeach
								
						</div>
					</div>
				</div>
			</div>
		</div>
		{{--
		<div class="main-content full-width inner-page">
			<div class="background-content"></div>
			<div class="background">
				<div class="shadow"></div>
				<div class="pattern">
					<div class="container">
						<div class="row">
							@include('frontend.element.menuleft2')
							<div class="col-md-9 padding-left-0">
								
								<div class="box-content products">
									<div class="box-product">
										<div id="myCarousel30733470">
											<!-- Carousel items -->
											<div class="carousel-inner">
												<div class="active item">
													<div class="product-grid">
														<div class="row">
															@foreach($blocksContent as $banner)
															@if($banner->block_code == 'locations')
																<div class="col-md-6 col-xs-12">
																	<div class="locations">
																	{!! $banner->content !!}
																	
																	</div>
																</div>
															@endif
															@endforeach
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
				</div>
			</div>
		</div>
		--}}
	</section>
	
	<script>
        // Chọn tất cả các tab
        var tabs = document.querySelectorAll('.htabs a');
        var tabContents = document.querySelectorAll('.tab-content');

        tabs.forEach(function(tab, index) {
            tab.addEventListener('click', function(e) {
                e.preventDefault(); 

                tabs.forEach(function(tab) {
                    tab.classList.remove('selected');
                });

                tabContents.forEach(function(content) {
                    content.classList.remove('active');
                });

                this.classList.add('selected');
                tabContents[index].classList.add('active');
            });
            tabs[0].click();
        });
    </script>
@yield('content')


@endsection
