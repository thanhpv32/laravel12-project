<header id="header" class="header has-sticky sticky-jump">
  <div class="header-wrapper">
    <div id="masthead" class="header-main hide-for-sticky nav-dark">
      <div class="header-inner flex-row container logo-left medium-logo-center"
      role="navigation">
        <!-- Logo -->
        <div id="logo" class="flex-col logo">
          <!-- Header logo -->
          <a href="/" title="{{ $web_information->information->site_name ?? '' }}" rel="home">
            <img width="692" height="283" src="{{ $web_information->image->logo ?? '' }}"
            class="header_logo header-logo" alt="{{ $web_information->information->site_name ?? '' }}" loading="lazy"
            fetchpriority="low" />
            <img width="692" height="283" src="{{ $web_information->image->logo ?? '' }}"
            class="header-logo-dark" alt="{{ $web_information->information->site_name ?? '' }}" loading="lazy"
            fetchpriority="low" />
          </a>
        </div>
        <!-- Mobile Left Elements -->
        <div class="flex-col show-for-medium flex-left">
          <ul class="mobile-nav nav nav-left ">
            <li class="nav-icon has-icon">
              <a href="#" data-open="#main-menu" data-pos="left" data-bg="main-menu-overlay"
              data-color="dark" class="is-small" aria-label="Menu" aria-controls="main-menu"
              aria-expanded="false">
                <i class="icon-menu">
                </i>
              </a>
            </li>
          </ul>
        </div>
        <!-- Left Elements -->
        <div class="flex-col hide-for-medium flex-left
        flex-grow">
          <ul class="header-nav header-nav-main nav nav-left  nav-size-large nav-spacing-large nav-uppercase">
          </ul>
        </div>
        <!-- Right Elements -->
        <div class="flex-col hide-for-medium flex-right">
          <ul class="header-nav header-nav-main nav nav-right  nav-size-large nav-spacing-large nav-uppercase">
            <li class="header-block">
              <div class="header-block-block-1">
                <div class="row header-block" id="row-1623326767">
                  <div id="col-719042930" class="col medium-6 small-12 large-6">
                    <div class="col-inner">
                      <div class="icon-box featured-box icon-box-left text-left is-xsmall">
                        <div class="icon-box-img" style="width: 52px">
                          <div class="icon">
                            <div class="icon-inner">
                              <img width="300" height="300" src="{{$web_information->image->hotline ?? ''}}"
                              class="attachment-medium size-medium" alt="" decoding="async" fetchpriority="low" />
                            </div>
                          </div>
                        </div>
                        <div class="icon-box-text last-reset">
                          <div id="text-4069048855" class="text">
                            <p>
                              <strong>
                                {{$web_information->information->phone ?? ''}}
                              </strong>
                            </p>
                            <style>
                              #text-4069048855 { font-size: 1.4rem; color: rgb(29, 89, 149); } #text-4069048855
                              > * { color: rgb(29, 89, 149); }
                            </style>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div id="col-2010477320" class="col medium-6 small-12 large-6">
                    <div class="col-inner">
                      <div class="icon-box featured-box icon-box-left text-left is-xsmall">
                        <div class="icon-box-img" style="width: 39px">
                          <div class="icon">
                            <div class="icon-inner">
                              <img width="219" height="300" src="{{$web_information->image->location ?? ''}}"
                              class="attachment-medium size-medium" alt="" decoding="async"/>
                            </div>
                          </div>
                        </div>
                        <div class="icon-box-text last-reset">
                          <p style="color: #1d5995;">
                            <span style="color: #333333;">
                              {{$web_information->information->address ?? ''}}
                            </span>
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>
        <!-- Mobile Right Elements -->
        <div class="flex-col show-for-medium flex-right">
          <ul class="mobile-nav nav nav-right ">
            <li class="header-search header-search-dropdown has-icon has-dropdown menu-item-has-children">
              <a href="javascript:;" aria-label="Tìm kiếm" class="is-small">
                <i class="icon-search">
                </i>
              </a>
              <ul class="nav-dropdown nav-dropdown-simple">
                <li class="header-search-form search-form html relative has-icon">
                  <div class="header-search-form-wrapper">
                    <div class="searchform-wrapper ux-search-box relative is-normal">
                      <form role="search" method="post" class="searchform" action="{{ route('frontend.cms.product_search') }}">
                        @csrf
                        <div class="flex-row relative">
                          <div class="flex-col flex-grow">
                            <label class="screen-reader-text" for="woocommerce-product-search-field-0">
                              Tìm kiếm:
                            </label>
                            <input type="search" id="woocommerce-product-search-field-0" class="search-field mb-0"
                            placeholder="Tìm kiếm&hellip;" value="" name="keyword" />
                          </div>
                          <div class="flex-col">
                            <button type="submit" value="Tìm kiếm" class="ux-search-submit submit-button secondary button  icon mb-0"
                            aria-label="Gửi">
                              <i class="icon-search">
                              </i>
                            </button>
                          </div>
                        </div>
                        <div class="live-search-results text-left z-top">
                        </div>
                      </form>
                    </div>
                  </div>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div id="wide-nav" class="header-bottom wide-nav hide-for-medium">
      <div class="flex-row container">
        <div class="flex-col hide-for-medium flex-left">
          <ul class="nav header-nav header-bottom-nav nav-left  nav-size-medium nav-spacing-xlarge nav-uppercase">
            <li id="menu-item-3007" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-2 current_page_item menu-item-3007 active menu-item-design-default">
              <a href="/" aria-current="page" class="nav-top-link">
                {{ $array_translate[strtolower('Trang chủ')] ?? 'Trang chủ' }}
              </a>
            </li>

            <?php foreach($taxonomy_all as $taxonomy){
            $hienthi = trim($taxonomy->hienthi,';');
            $vitrihienthi = explode(';',$hienthi); // chuyển về mảng

            $url =  url('').'/'.$taxonomy->taxonomy.'/'.$taxonomy->url_part.'.html';
            $active = $url == url()->current() ? 'current-menu-ancestor current-menu-parent current_page_parent current_page_ancestor' : '';

            if(in_array('0',$vitrihienthi)){

            if(in_array($taxonomy->id,$array_category)){
            ?>

            <li id="menu-item-3004" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-3004 menu-item-design-default has-dropdown">
              <a href="#" class="nav-top-link" aria-expanded="false" aria-haspopup="menu">
                {{ $taxonomy->title }}
                <i class="icon-angle-down">
                </i>
              </a>
              <ul class="sub-menu nav-dropdown nav-dropdown-simple">
                <?php 
                foreach($taxonomy_all as $sub_taxonomy){ 
                  if($sub_taxonomy->parent_id == $taxonomy->id){
                    $url_sub = '/'.$sub_taxonomy->taxonomy.'/'.$sub_taxonomy->url_part.'.html';
                    $active_sub = $url_sub == url()->current() ? "current-menu-item page_item current_page_item" : "";
                ?>
                <li id="menu-item-{{$taxonomy->id}}" class="menu-item menu-item-type-post_type menu-item-object-post menu-item-{{$taxonomy->id}}">
                  <a href="{{$url_sub}}">
                    {{ $sub_taxonomy->title }}
                  </a>
                </li>
                <?php }} ?>
              </ul>
            </li>
            <?php }else{ ?>
            <li id="menu-item-{{$taxonomy->id}}" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-{{$taxonomy->id}} menu-item-design-default">
              <a href="{{$url}}" class="nav-top-link">
                {{ $taxonomy->title }}
              </a>
            </li>
            <?php }}} ?>

            <li class="menu-item menu-item-gtranslate menu-item-has-children notranslate">
              <a href="#" data-gt-lang="vi" class="gt-current-wrapper notranslate">
                <img src="/themes/assets/images/vi.png"
                width="24" height="24" alt="vi" loading="lazy" fetchpriority="low">
                <span>
                  VI
                </span>
              </a>
              <ul class="dropdown-menu sub-menu">
                <li class="menu-item menu-item-gtranslate-child">
                  <a href="#" data-gt-lang="en" class="notranslate">
                    <img src="/themes/assets/images/en.png"
                    width="24" height="24" alt="en" loading="lazy" fetchpriority="low">
                    <span>
                      EN
                    </span>
                  </a>
                </li>
                <li class="menu-item menu-item-gtranslate-child">
                  <a href="#" data-gt-lang="vi" class="gt-current-lang notranslate">
                    <img src="/themes/assets/images/vi.png"
                    width="24" height="24" alt="vi" loading="lazy" fetchpriority="low">
                    <span>
                      VI
                    </span>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="flex-col hide-for-medium flex-right flex-grow">
          <ul class="nav header-nav header-bottom-nav nav-right  nav-size-medium nav-spacing-xlarge nav-uppercase">
            <li class="header-search header-search-dropdown has-icon has-dropdown menu-item-has-children">
              <a href="javascript:;" aria-label="Tìm kiếm" class="is-small">
                <i class="icon-search">
                </i>
              </a>
              <ul class="nav-dropdown nav-dropdown-simple">
                <li class="header-search-form search-form html relative has-icon">
                  <div class="header-search-form-wrapper">
                    <div class="searchform-wrapper ux-search-box relative is-normal">
                      <form role="search" method="post" class="searchform" action="{{ route('frontend.cms.product_search') }}">
                        @csrf
                        <div class="flex-row relative">
                          <div class="flex-col flex-grow">
                            <label class="screen-reader-text" for="woocommerce-product-search-field-1">
                              Tìm kiếm:
                            </label>
                            <input type="search" id="woocommerce-product-search-field-1" class="search-field mb-0"
                            placeholder="Tìm kiếm&hellip;" value="" name="keyword" />
                          </div>
                          <div class="flex-col">
                            <button type="submit" value="Tìm kiếm" class="ux-search-submit submit-button secondary button  icon mb-0"
                            aria-label="Gửi">
                              <i class="icon-search">
                              </i>
                            </button>
                          </div>
                        </div>
                        <div class="live-search-results text-left z-top">
                        </div>
                      </form>
                    </div>
                  </div>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="header-bg-container fill">
      <div class="header-bg-image fill">
      </div>
      <div class="header-bg-color fill">
      </div>
    </div>
  </div>
</header>