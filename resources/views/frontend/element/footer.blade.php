<footer id="footer" class="footer-wrapper">
    <section class="section footer-section dark" id="section_1687203426">
      <div class="section-bg fill">
        <img width="1906" height="764" src="/themes/assets/images/pattern.png"
        class="bg attachment-original size-original" alt="" />
      </div>
      <div class="section-content relative">
        <div class="row" id="row-1823263258">
          <?php $i=0; foreach($blocksContent as $banner_footer){
          if($banner_footer->block_code == 'footer'){ ?>
          <div id="col-1152609215" class="col medium-4 small-6 large-4">
            <div class="col-inner">
              
              <div id="text-3354794489{{$banner_footer->id}}" class="text">
                {!! $banner_footer->content !!}
                <style>
                  #text-3354794489 { color: rgb(255,255,255); } #text-3354794489 > * { color:
                  rgb(255,255,255); }
                </style>
              </div>
              <div id="gap-1061539853{{$banner_footer->id}}" class="gap-element clearfix" style="display:block; height:auto;">
                <style>
                  #gap-1061539853 { padding-top: 15px; }
                </style>
              </div>
              <?php if($i==0){ ?>
              <div class="social-icons follow-icons full-width text-left">
                <a href="{{ $web_information->social->facebook ?? '' }}" target="_blank"
                data-label="Facebook" class="icon primary button circle facebook tooltip"
                title="Theo dõi trên Facebook" aria-label="Theo dõi trên Facebook" rel="noopener nofollow">
                  <i class="icon-facebook">
                  </i>
                </a>
                <a href="mailto:{{ $web_information->social->gmail ?? '' }}" data-label="E-mail" target="_blank" class="icon primary button circle email tooltip"
                title="Gửi email cho chúng tôi" aria-label="Gửi email cho chúng tôi" rel="nofollow noopener">
                  <i class="icon-envelop">
                  </i>
                </a>
                <a href="tel:{{ $web_information->social->hotline ?? '' }}" data-label="Phone" target="_blank" class="icon primary button circle phone tooltip"
                title="Gọi cho chúng tôi" aria-label="Gọi cho chúng tôi" rel="nofollow noopener">
                  <i class="icon-phone">
                  </i>
                </a>
                <a href="{{ $web_information->social->youtube ?? '' }}" data-label="YouTube" target="_blank"
                class="icon primary button circle youtube tooltip" title="Theo dõi trên YouTube"
                aria-label="Theo dõi trên YouTube" rel="noopener nofollow">
                  <i class="icon-youtube">
                  </i>
                </a>
              </div>
              <?php $i++; } ?>
            </div>
          </div>
          <?php } } ?>
          
        </div>
      </div>
      <style>
        #section_1687203426 { padding-top: 50px; background-color:
        rgb(2, 2, 2); }
      </style>
    </section>
    <div class="absolute-footer dark medium-text-center text-center">
      <div class="container clearfix">
        <div class="footer-primary pull-left">
          <div class="copyright-footer">
            <strong>
              {{ $web_information->information->copyright ?? '' }}
            </strong>
          </div>
        </div>
      </div>
    </div>
    <a href="#top" class="back-to-top button icon invert plain fixed bottom z-1 is-outline left hide-for-medium circle"
    id="top-link" aria-label="Lên đầu trang">
      <i class="icon-angle-up">
      </i>
    </a>
  </footer>