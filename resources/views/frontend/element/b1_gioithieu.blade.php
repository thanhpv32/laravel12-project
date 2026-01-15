<?php foreach($home_intro as $intro){ ?>
  <section class="section">
    <div class="section-content relative">
      <div class="row align-center" id="row-43480315">
        <div id="col-1732160586" class="col medium-4 small-7 large-4">
          <div class="col-inner text-center">
            <div class="tieu-de">
              <h2 style="text-align: center;">
                {!! $intro->title !!}
              </h2>
            </div>
          </div>
          <style>
            #col-1732160586 > .col-inner { padding: 10px 0px 0px 0px; margin: 0px
            0px -30px 0px; }
          </style>
        </div>
      </div>
      <div class="row" id="row-2044749730">
        <div id="col-1816421665" class="col hide-for-small medium-2 small-12 large-2">
          <div class="col-inner">
          </div>
        </div>
        <div id="col-988392820" class="col medium-8 small-12 large-8">
          <div class="col-inner">
            <div id="text-3595127188" class="text">
              {!! $intro->content !!}
              <style>
                #text-3595127188 { font-size: 0.95rem; text-align: center; color: rgb(119,
                108, 108); } #text-3595127188 > * { color: rgb(119, 108, 108); }
              </style>
            </div>
          </div>
        </div>
        <div id="col-1963374930" class="col hide-for-small medium-2 small-12 large-2">
          <div class="col-inner">
          </div>
        </div>
      </div>
    </div>
  </section>
<?php } ?>
