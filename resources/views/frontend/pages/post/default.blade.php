@extends('frontend.layouts.default')
@php

$seo_title = "Tìm kiếm tin tức";
$seo_keyword = "Tìm kiếm, tin tức, tin nổi bật";
$seo_description = null;
$seo_image = null;

@endphp

@section('content')

<div id="content" class="blog-wrapper blog-archive page-wrapper">
  <div class="row row-large row-divided ">
    <div class="large-9 col">
        <div id="post-list">
            <div class="row large-columns-1 medium-columns- small-columns-1">
              <?php foreach ($posts as $item){
                  $title = $item->title;
                  $brief = $item->brief;
                  $image = $item->image;
                  $date = date('H:i d/m/Y', strtotime($item->created_at));
                  // Viet ham xu ly lay alias bai viet
                  //$alias_category = Str::slug($item->taxonomy_title);
                  $url_link = route('frontend.cms.post', ['alias_detail' => $item->url_part]) . '.html';
               ?>
              <div class="col post-item">
                <div class="col-inner">
                  <div class="box box-vertical box-text-bottom box-blog-post has-hover">
                    <div class="box-image" style="width:40%;">
                      <div class="image-cover" style="padding-top:56%;">
                        <a href="{{$url_link}}"
                        class="plain" aria-label="{{$title}}">
                          <img width="300" height="173" src="{{$image}}"
                          class="attachment-medium size-medium wp-post-image no-lazyload" alt="{{$title}}"
                          decoding="async" srcset="{{$image}} 300w, h{{$image}} 1024w, {{$image}} 768w, {{$image}} 1492w"
                          sizes="(max-width: 300px) 100vw, 300px">
                        </a>
                      </div>
                    </div>
                    <div class="box-text text-left">
                      <div class="box-text-inner blog-post-inner">
                        <h5 class="post-title is-large ">
                          <a href="{{$url_link}}"
                          class="plain">
                            {{$title}}
                          </a>
                        </h5>
                        <div class="is-divider">
                        </div>
                        <p class="from_the_blog_excerpt ">
                            {{$brief}}
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php } ?>
            <div class="phantrang">
                {{ $posts->withQueryString()->links('frontend.pagination.default') }}
            </div>
            
          </div>
        </div>
    </div>
    @include('frontend.element.right')
  </div>
</div>

@endsection
