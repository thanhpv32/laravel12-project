<?php foreach($home_giaiphap as $giaiphap){ 
  $image_text = $giaiphap->image;
  $image_background =  $giaiphap->image_background;  
?>
<section class="section section1" id="section_1834640402">
    <div class="section-bg fill">
    </div>
    <div class="section-content relative">
      <div class="row align-center" id="row-43480315">
        <div id="col-967437613" class="col small-12 large-12">
          <div class="col-inner">
            
            <div class="container section-title-container">
              <h2 class="section-title section-title-center">
                <b>
                </b>
                <span class="section-title-main">
                  {{$giaiphap->title}}
                </span>
                <b>
                </b>
              </h2>
            </div>
            <div id="text-1764943834" class="text">
              {!!$giaiphap->content!!}
              <style>
                #text-1764943834 { font-size: 0.95rem; text-align: center; color: rgb(119,
                108, 108); } #text-1764943834 > * { color: rgb(119, 108, 108); }
              </style>
            </div>
            <div class="row" id="row-1504510463">
              <?php if(count($giaiphap->blockChilds) > 0){ 
              foreach($giaiphap->blockChilds as $index_=> $subWhy){
              ?>
              <div id="col-1147770493{{$subWhy->id}}" class="col medium-3 small-12 large-3">
                <div class="col-inner">
                  <div class="box has-hover   has-hover box-text-bottom">
                    <div class="box-image">
                      <div class="">
                        <img loading="lazy" decoding="async" width="900" height="900" src="{{$subWhy->image}}"
                        class="attachment- size-" alt="{{$subWhy->title}}"
                        srcset="{{$subWhy->image}} 900w, {{$subWhy->image}} 100w, {{$subWhy->image}} 510w, {{$subWhy->image}} 300w, {{$subWhy->image}} 150w, {{$subWhy->image}} 768w"
                        sizes="auto" title="{{$subWhy->title}}" fetchpriority="low">
                      </div>
                    </div>
                    <div class="box-text text-center" style="background-color:var(--primary-color);">
                      <div class="box-text-inner">
                        <div id="text-948352535" class="text">
                          <h3>
                            <span>
                              <a style="color: var(--text-color-bottom);" href="{{$subWhy->url_link}}"
                              target="_blank" rel="noopener">
                                {{$subWhy->title}}
                              </a>
                            </span>
                          </h3>
                          <style>
                            #text-948352535 { font-size: 0.85rem; }
                          </style>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <style>
                  #col-1147770493 > .col-inner { padding: 0px 15px 0px 15px; } @media (min-width:550px)
                  { #col-1147770493 > .col-inner { padding: 0px 0px 0px 0px; } }
                </style>
              </div>
              <?php } } ?>
            </div>
            
          </div>
          <style>
            #col-967437613 > .col-inner { padding: 0px 5px 0px 5px; }
          </style>
        </div>
      </div>
    </div>
    <style>
      #section_1834640402 { padding-top: 30px; padding-bottom: 30px; }
    </style>
  </section>
<?php } ?>