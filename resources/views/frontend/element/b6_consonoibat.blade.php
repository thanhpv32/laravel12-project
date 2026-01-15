<section class="section gioi-thieu-section section4 dark" id="section_1987588161">
    <div class="section-bg fill">
    </div>
    <div class="section-content relative">
      <div class="row align-center" id="row-1914576161">
        <?php foreach($home_noibat as $noibat){?>
        <div id="col-1815624806{{$noibat->id}}" class="col cot1 medium-3 small-6 large-3">
          <div class="col-inner text-center">
            <p>
              <span id="count1" class="display-4">
                {{$noibat->url_link}}
              </span>
            </p>
            <div class="item-text">
              <p>
                {{$noibat->title}}
              </p>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </section>