<?php foreach($home_lydo as $lydo){ 
  $image_text = $lydo->image;
  $image_background =  $lydo->image_background;  
?>
<section class="section section3" id="section_844178820">
    <div class="section-bg fill">
    </div>
    <div class="section-content relative">
      <div class="row row-large" id="row-181972779">
        <div id="col-1726876683" class="col medium-4 small-12 large-4">
          <div class="col-inner">
            <div class="tieu-de">
              <h2 style="text-align: center; line-height: 1.2;">
                {!! $lydo->title !!}
              </h2>
              <p style="text-align: center;">
                {!! $lydo->brief !!}
            </div>
            <div id="text-2351201211" class="text">
              <div style="text-align: justify;">
                {!! $lydo->content !!}
              </div>
              <style>
                #text-2351201211 { color: rgb(0,0,0); } #text-2351201211 > * { color:
                rgb(0,0,0); }
              </style>
            </div>
          </div>
          <style>
            #col-1726876683 > .col-inner { padding: 0px 10px 0px 10px; }
          </style>
        </div>
        
        <div id="col-1760942361" class="col medium-8 small-12 large-8">
          <div class="col-inner row row-large">
            <?php if(count($lydo->blockChilds) > 0){ 
            foreach($lydo->blockChilds as $index_=> $subWhy){
            ?>
            <div class="col medium-6 small-12 large-6 icon-box featured-box icon-box-left text-left">
              <div class="icon-box-img" style="width: 60px">
                <div class="icon">
                  <div class="icon-inner">
                    <img src="{{$subWhy->image}}">
                  </div>
                </div>
              </div>
              <div class="icon-box-text last-reset">
                <div id="text-3666250480" class="text">
                  <h3>
                    {!!$subWhy->title!!}
                  </h3>
                  <div style="text-align: justify;">
                    {!!$subWhy->brief!!}
                  </div>
                  <style>
                    #text-3666250480 { color: rgb(0,0,0); } #text-3666250480 > * { color:
                    rgb(0,0,0); }
                  </style>
                </div>
              </div>
            </div>
            <?php }} ?>
          </div>
          <style>
            #col-1760942361 > .col-inner { padding: 0px 5px 0px 5px; }
          </style>
        </div>
      
      </div>
    </div>
    <style>
      #section_844178820 { padding-top: 40px; padding-bottom: 40px; } @media
      (min-width:550px) { #section_844178820 { padding-top: 100px; padding-bottom:
      100px; } }
    </style>
  </section>
<?php } ?>