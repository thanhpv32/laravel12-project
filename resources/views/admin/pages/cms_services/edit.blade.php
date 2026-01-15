@extends('admin.layouts.app')
@php
$array_location = APP\Consts::POST_POSITION;
@endphp
@section('title')
  {{ $module_name }}
@endsection

@section('content')
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      {{ $module_name }}
      <a class="btn btn-sm btn-warning pull-right" href="{{ route(Request::segment(2) . '.create') }}"><i
          class="fa fa-plus"></i> @lang('Add')</a>
    </h1>
  </section>

  <!-- Main content -->
  <section class="content">
    @if (session('errorMessage'))
      <div class="alert alert-warning alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        {{ session('errorMessage') }}
      </div>
    @endif
    @if (session('successMessage'))
      <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        {{ session('successMessage') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>

        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach

      </div>
    @endif

    <div class="box box-primary">
      
      <!-- /.box-header -->
      <!-- form start -->
      <form role="form" action="{{ route(Request::segment(2) . '.update', $detail->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="box-body">
          <!-- Custom Tabs -->
          <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active">
                <a href="#tab_1" data-toggle="tab">
                  <h5>Thông tin chính <span class="text-danger">*</span></h5>
                </a>
              </li>

              <button type="submit" class="btn btn-primary btn-sm pull-right">
                <i class="fa fa-floppy-o"></i>
                @lang('Save')
              </button>
            </ul>

            <div class="tab-content">
              <div class="tab-pane active" id="tab_1">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>@lang('Service category') <small class="text-red">*</small></label>
                      <select name="taxonomy_id" id="taxonomy_id" class="form-control select2" style="width:100%">
                        <option value="">@lang('Please select')</option>
                        @foreach ($parents as $item)
                          @if ($item->parent_id == 0 || $item->parent_id == null)
                            <option value="{{ $item->id }}"
                              {{ $detail->taxonomy_id == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>

                            @foreach ($parents as $sub)
                              @if ($item->id == $sub->parent_id)
                                <option value="{{ $sub->id }}"
                                  {{ $detail->taxonomy_id == $sub->id ? 'selected' : '' }}>- - {{ $sub->title }}
                                </option>

                                @foreach ($parents as $sub_child)
                                  @if ($sub->id == $sub_child->parent_id)
                                    <option value="{{ $sub_child->id }}"
                                      {{ $detail->taxonomy_id == $sub_child->id ? 'selected' : '' }}>- - - -
                                      {{ $sub_child->title }}</option>
                                  @endif
                                @endforeach
                              @endif
                            @endforeach
                          @endif
                        @endforeach
                      </select>

                    </div>

                    <div class="form-group">
                      <label>@lang('Title') <small class="text-red">*</small></label>
                      <input type="text" class="form-control" name="title" placeholder="@lang('Title')"
                        value="{{ $detail->title }}" id="txtTitle" onchange="demKytu('txtTitle','remainingInput_text');getUrlPart('txtTitle','txtUrlPart')" onclick="demKytu('txtTitle','remainingInput_text');getUrlPart('txtTitle','txtUrlPart')" onblur="demKytu('txtTitle','remainingInput_text');getUrlPart('txtTitle','txtUrlPart')" required>
                        <input type="hidden" class="form-control" id="txtUrlPart" onchange="getUrlPart('txtUrlPart','txtUrlPart')" onclick="getUrlPart('txtUrlPart','txtUrlPart')" onblur="getUrlPart('txtUrlPart','txtUrlPart')" name="url_part" placeholder="@lang('Alias')"
                        value="{{ $detail->url_part }}">
                    </div>
                    <div class="form-group">
                      <label>@lang('Description')</label>
                      <textarea name="brief" class="form-control" rows="4">{{ isset($detail->brief) ? $detail->brief : old('brief') }}</textarea>
                    </div>
                    
                    <div class="form-group">
                      <label>@lang('Order')</label>
                      <input type="number" class="form-control" name="iorder" placeholder="@lang('Order')"
                        value="{{ $detail->iorder }}">
                    </div>
                    @php 
                    $hienthi = explode(';',trim($detail->hienthi,';'));
                    @endphp
                    <div class="form-group">
                      <label>Vị trí hiển thị</label>
                      <div class="form-control">
                        @foreach($array_location as $key=>$position_text)
                        <input type="checkbox" id="hienthi_{{ $key }}" name="hienthi[]" <?php if(in_array($key,$hienthi)) echo 'checked'; ?> value="{{ $key }}">
                        <label for="vehicle1"> {{$position_text}}</label>
                        @endforeach
                      </div>
                    </div>
                    <div class="form-group">
                      <label>@lang('Status')</label>
                      <div class="form-control">
                        <label>
                          <input type="radio" name="status" value="active"
                            {{ $detail->status == 'active' ? 'checked' : '' }}>
                          <small>@lang('active')</small>
                        </label>
                        <label>
                          <input type="radio" name="status" value="deactive"
                            {{ $detail->status == 'deactive' ? 'checked' : '' }} class="ml-15">
                          <small>@lang('deactive')</small>
                        </label>
                      </div>
                    </div>
                    <div class="form-group">
                      <label>@lang('Image')</label>
                      <div class="input-group">
                        <span class="input-group-btn">
                          <a data-input="image" data-thumb="image_thumb" data-preview="image-holder" class="btn btn-primary lfm"
                            data-type="other">
                            <i class="fa fa-picture-o"></i> @lang('choose')
                          </a>
                        </span>
                        <input id="image" class="form-control" type="text" name="image"
                          placeholder="@lang('image_link')..." value="{{ $detail->image }}">
                          <input type="hidden" name="image_thumb" id="image_thumb" value="{{ $detail->image_thumb }}">
                      </div>
                      <div id="image-holder" style="margin-top:15px;max-height:100px;">
                        @if ($detail->image_thumb != '')
                          <img style="height: 5rem;" src="{{ $detail->image_thumb }}">
                        @endif
                      </div>
                    </div>

                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <div class="form-group">
                        <label>Nội dung</label>
                        <textarea name="content" class="form-control" id="content_vi">{{ isset($detail->content) ? $detail->content : old('content') }}</textarea>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-12">

                    <?php if($detail->list_image !=""){ ?>

                    <div class="form-group">
                      <label>Danh sách ảnh</label>
                      <button type="button" id="add-image-btn" onclick="initImageUploaderVideo()" class="btn btn-success mb-15">
                          <i class="fa fa-plus"></i> Thêm ảnh
                      </button>

                      <!-- Container chứa danh sách ảnh -->
                      <div id="image-list-video" class="sortable">
                          <?php $txt_video =$detail->list_image;
                            $array_video = explode(',', $txt_video);
                            $index = 0;
                            foreach ($array_video as $video) {
                              if($video!=''){
                             ?>
                            <div class="image-item-video d-flex align-items-center mb-15">
                                <div class="img-thumbnail image-preview" id="video-preview-{{ $index }}" style="float: left;">
                                    <img src="{{ $video }}" style="max-height: 5rem;max-width: 5rem">
                                </div> 

                                <a class="btn btn-primary btn-sm lfm mb-15"
                                    data-input="video-input-{{ $index }}"
                                    data-preview="video-preview-{{ $index }}">
                                    <i class="fa fa-picture-o"></i>
                                </a>
                                <a class="btn btn-danger btn-sm ml-2 remove-video"> <i class="fa fa-trash-o"></i></a>
                                
                                <input type="hidden" class="form-control image-input ml-2"
                                    id="video-input-{{ $index }}"
                                    name="list_image[]" value="{{ $video }}"
                                    readonly>
                                
                            </div>
                          <?php $index++; }} ?>
                      </div>
                    </div>
                    <?php }else{ ?>
                    <div class="form-group">
                      <label>Danh sách ảnh (Chọn nhiều)</label>
                      <div class="input-group">
                        <span class="input-group-btn">
                          <a data-input="list_image" data-preview="list_image-holder" data-type="other"
                            class="btn btn-primary lfm">
                            <i class="fa fa-picture-o"></i> @lang('Select')
                          </a>
                        </span>
                        <input id="list_image" class="form-control" type="text" name="list_image"
                          placeholder="@lang('Image source')" value="{{ old('list_image') }}">
                      </div>
                      <div id="list_image-holder" style="margin-top:15px;max-height:100px;">
                        @if (old('image_background') != '')
                          <img id="view_list_image" style="height: 5rem;" src="{{ old('list_image') }}">
                        @endif
                      </div>
                    </div>
                    <?php } ?>

                  </div>

                  <div class="col-md-12">
                    <hr style="border-top: dashed 2px #a94442; margin: 10px 0px;">
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>@lang('seo_title')</label>
                      <input name="seo_title" class="form-control"
                        value="{{ $detail->seo_title ?? old('seo_title') }}">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>@lang('seo_keyword')</label>
                      <input name="seo_keyword" class="form-control" value="{{ $detail->seo_keyword ?? old('seo_keyword') }}">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>@lang('seo_description')</label>
                      <input name="seo_description" class="form-control"
                        value="{{ $detail->seo_description ?? old('seo_description') }}">
                    </div>
                  </div>
                </div>

              </div>

            </div><!-- /.tab-content -->
          </div><!-- nav-tabs-custom -->

        </div>
        <!-- /.box-body -->

        <div class="box-footer">
          <a class="btn btn-success btn-sm" href="{{ route(Request::segment(2) . '.index') }}">
            <i class="fa fa-bars"></i> @lang('List')
          </a>
          <button type="submit" class="btn btn-primary pull-right btn-sm"><i class="fa fa-floppy-o"></i>
            @lang('Save')</button>
        </div>
      </form>
    </div>
  </section>
<style type="text/css">
  #cke_1_contents{height: 300px!important}
</style>
 <style>
  .sortable .image-item,
  .sortable .image-item-video {
      cursor: move;
      padding: 5px;
      border: 1px solid #ddd;
      border-radius: 4px;
      background: #fff;
      width: 16.33%;
      float: left;
  }

  .sortable .image-item.ui-sortable-helper,
  .sortable .image-item-en.ui-sortable-helper {
      opacity: 0.7;
  }

  .image-input,
  .image-input-en {
      flex-grow: 1;
  }
</style>
@endsection

@section('script')
<script>
    CKEDITOR.replace('content_vi', ck_options);

    function addItineraryTour() {
      // Lấy tbody
      let tbody = document.getElementById("itinerary-body");

      // Lấy tất cả các row
      let rows = tbody.querySelectorAll("tr");

      // Xác định key mới
      let newKey = rows.length ? (rows.length + 1) : 1;

      let lastRow = rows[rows.length - 1];

      // Clone row
      let newRow = lastRow.cloneNode(true);

      // Đặt lại id của row mới
      newRow.id = "row-" + newKey;

      newRow.innerHTML = `
        <td><textarea rows="5" class="form-control" name="hanhtrinh[${newKey}][title]"></textarea></td>
        <td><textarea class="form-control tinymce-editor" name="hanhtrinh[${newKey}][note]"></textarea></td>
        <td class="text-center"><a onclick="removeItineraryTour(this)"><i class="fa fa-trash-o"></i></a></td>
      `;

      // Thêm row vào bảng
      tbody.appendChild(newRow);

      // Khởi tạo lại TinyMCE cho textarea mới
      initTinyMCE();
    }

    function removeItineraryTour(el) {
      let row = el.closest("tr");
      let tbody = document.getElementById("itinerary-body");

      if (tbody.querySelectorAll("tr").length <= 1) {
          alert("Không thể xóa hết tất cả các dòng!");
          return;
      }

      // Xóa TinyMCE instance trước khi remove row
      row.querySelectorAll("textarea.tinymce-editor").forEach(function(txt) {
          if (txt.id) {
              tinymce.execCommand("mceRemoveEditor", true, txt.id);
          }
      });

      row.remove();
    }

    function initTinyMCE() {
        tinymce.init({
          height : 300,
          selector : '.tinymce-editor',
          indentation : '14px',
          relative_urls : false,
          remove_script_host : false,
          convert_urls : true,
          plugins : [
                  'advlist autolink lists link image media charmap print preview hr anchor pagebreak',
                  'searchreplace wordcount visualblocks visualchars code fullscreen',
                  'insertdatetime media nonbreaking save table contextmenu directionality',
                  'emoticons template paste textcolor colorpicker textpattern imagetools' ],
          toolbar1 : 'undo redo | fontselect | fontsizeselect | styleselect | bold italic | forecolor backcolor | table | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat link image media | preview | code',
          font_formats : 'Roboto=roboto, Andale Mono=andale mono,times;Arial=arial,helvetica,sans-serif;Arial Black=arial black,avant garde;Book Antiqua=book antiqua,palatino;Comic Sans MS=comic sans ms,sans-serif;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Impact=impact,chicago;Symbol=symbol;Tahoma=tahoma,arial,helvetica,sans-serif;Terminal=terminal,monaco;Times New Roman=times new roman,times;Trebuchet MS=trebuchet ms,geneva;Verdana=verdana,geneva;Webdings=webdings;Wingdings=wingdings,zapf dingbats',
          fontsize_formats : '8px 9px 10px 11px 12px 13px 14px 15px 16px 17px 18px 19px 20px 21px 22px 23px 24px 26px 28px 30px 32px 34px 36px',
          fullpage_default_font_family : "Roboto,Helvetica,Verdana,Georgia, Serif;",
          content_style: 'body {font-size:14px }',
          
          // Upload file với laravel-filemanager
          relative_urls: false,
          file_picker_types: 'file image media',
          file_picker_callback : function(callback, value, meta) {
              var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
              var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

              var cmsURL = '/admin/filemanager?editor=' + meta.fieldname;
              cmsURL = cmsURL + "&type=other";

              tinyMCE.activeEditor.windowManager.openUrl({
                  url : cmsURL,
                  title : 'Filemanager',
                  width : x * 0.8,
                  height : y * 0.8,
                  resizable : "yes",
                  close_previous : "no",
                  onMessage: (api, message) => {
                  callback(message.content);
                  }
              });
          },

          // Cấu hình bổ sung
          language: 'vi', // Ngôn ngữ tiếng Việt (cần tải file ngôn ngữ)
          branding: false, // Ẩn logo TinyMCE
          automatic_uploads: true,
          paste_data_images: true, // Dán ảnh vào vị trí con trỏ
          default_link_target: '_blank', // Liên kết mở tab mới
          paste_as_text: true, // Dán dạng văn bản thuần
          // images_upload_url: '/upload-image', // URL upload ảnh (nếu dùng thay file_picker_callback)
          images_upload_handler: function (blobInfo, success, failure) {
              var xhr, formData;
              xhr = new XMLHttpRequest();
              xhr.withCredentials = false;
              xhr.open('POST', window.appConfig.uploadImageUrl);
              var token = document.querySelector('meta[name="csrf-token"]').content;
              xhr.setRequestHeader("X-CSRF-Token", token);
              xhr.onload = function () {
                  var json;
                  if (xhr.status !== 200) {
                      failure('HTTP Error: ' + xhr.status);
                      return;
                  }
                  json = JSON.parse(xhr.responseText);
                  if (!json || typeof json.location !== 'string') {
                      failure('Invalid JSON: ' + xhr.responseText);
                      return;
                  }
                  success(json.location);
              };
              formData = new FormData();
              formData.append('file', blobInfo.blob(), blobInfo.filename());
              xhr.send(formData);
          },
          setup: function (editor) {
              editor.on('change', function () {
                  console.log('Nội dung đã thay đổi!');
              });
          }
        });
    }

    function addRowInput() {
        const group = document.getElementById('highlight-group');

        // Tạo dòng mới
        const div = document.createElement('div');
        div.className = 'input-group mb-15';

        div.innerHTML = `
            <input type="text" class="form-control" name="noibat[]" placeholder="">
            <a onclick="removeRowInput(this)" class="input-group-addon" style="cursor:pointer;">
                <i class="fa fa-trash-o"></i>
            </a>
        `;

        group.appendChild(div);
    }

    function removeRowInput(el) {
        const row = el.parentNode;

        // Không cho xoá hết – giữ lại ít nhất 1 dòng
        const total = document.querySelectorAll('#highlight-group .input-group').length;
        if (total <= 1) {
            alert("Cần ít nhất 1 nội dung!");
            return;
        }

        row.remove();
    }


    function addRowInputAll(tableId,rowname) {
        const group = document.getElementById(tableId);

        // Tạo dòng mới
        const div = document.createElement('div');
        div.className = 'input-group mb-15';

        div.innerHTML = `
            <input type="text" class="form-control" name="${rowname}[]" placeholder="">
            <a onclick="removeRowInputAll(this,'${tableId}')" class="input-group-addon" style="cursor:pointer;">
                <i class="fa fa-trash-o"></i>
            </a>
        `;

        group.appendChild(div);
    }

    function removeRowInputAll(el,tableId) {
        const row = el.parentNode;

        // Không cho xoá hết – giữ lại ít nhất 1 dòng
        const total = document.querySelectorAll(`#${tableId} .input-group`).length;
        if (total <= 1) {
            alert("Cần ít nhất 1 nội dung!");
            return;
        }

        row.remove();
    }


    function addRowInputQuestion() {
        const container = document.getElementById("frequently_question");

        // Lấy tất cả dòng hiện tại
        let rows = container.querySelectorAll(".input-group");
        let rowCount = rows.length + 1;

        let newRow;

        if (rows.length === 0) {
            // Nếu KHÔNG có dòng mẫu → tạo mới hoàn toàn
            newRow = document.createElement("div");
            newRow.className = "input-group mb-15";
            newRow.innerHTML = `
                <input type="text" class="form-control" name="cauhoithuonggap[${rowCount}][Question]" placeholder="Question">
                <input type="text" class="form-control" name="cauhoithuonggap[${rowCount}][Answer]" placeholder="Answer">
                <a onclick="removeRowInputQuestion(this)" class="input-group-addon" style="cursor:pointer;">
                    <i class="fa fa-trash-o"></i>
                </a>
            `;
        } else {
            // Nếu có dòng mẫu → clone dòng cuối
            const lastRow = rows[rows.length - 1];
            newRow = lastRow.cloneNode(true);

            // Cập nhật name cho từng input
            newRow.querySelectorAll("input").forEach(input => {
                let name = input.getAttribute("name");
                name = name.replace(/cauhoithuonggap\[\d+\]/, `cauhoithuonggap[${rowCount}]`);
                input.setAttribute("name", name);
                input.value = "";
            });

            // Cập nhật sự kiện xoá
            newRow.querySelector("a").setAttribute("onclick", "removeRowInputQuestion(this)");
        }

        container.appendChild(newRow);
    }


    function removeRowInputQuestion(el) {
        const container = document.getElementById("frequently_question");
        const rows = container.querySelectorAll(".input-group");

        if (rows.length <= 1) {
            alert("Cần ít nhất 1 câu hỏi!");
            return;
        }

        el.closest(".input-group").remove();
    }


    // Xóa dòng ảnh
    $(document).on('click', `#image-list-video .image-item-video`, function() {
        $(this).closest(`.image-item-video`).remove();
    });

    function renderImageUploader(config) {
      let counter = $(`#${config.listId} .image-item, #${config.listId} .image-item-video`).length || 0;
      // console.log(counter);
      // Khởi tạo filemanager cho các nút hiện có
      $(`#${config.listId} .lfm`).filemanager('other', {
          prefix: '/admin/filemanager'
      });

      // Thêm dòng mới
      counter++;
      var newItem = `
              <div class="${config.itemClass} d-flex align-items-center mb-15">
                  <div class="img-thumbnail image-preview${config.suffix ? '-' + config.suffix : ''}" id="image-preview-${counter}-${config.suffix}" style="max-width: 100px; max-height: 100px;float:left">
                  </div>
                  <a class="btn btn-primary btn-sm lfm" data-input="image-input-${counter}-${config.suffix}" data-preview="image-preview-${counter}-${config.suffix}">
                      <i class="fa fa-picture-o"></i> ${config.chooseText}
                  </a>
                  <a class="btn btn-danger btn-sm ml-2 ${config.removeClass}">${config.removeText}</a>
                  <input type="hidden" class="form-control image-input ml-2" id="image-input-${counter}-${config.suffix}" name="${config.inputName}" readonly>
                  
              </div>`;
      $(`#${config.listId}`).append(newItem);

      $(`#${config.listId} .lfm:last`).filemanager('other', {
          prefix: '/admin/filemanager'
      });

      // Xóa dòng ảnh
      $(document).on('click', `#${config.listId} .${config.removeClass}`, function() {
          $(this).closest(`.${config.itemClass}`).remove();
      });

      // Kích hoạt sortable
      $(`#${config.listId}`).sortable({
          placeholder: 'sortable-placeholder',
          update: function(event, ui) {
              // Không cần cập nhật JSON vì dùng mảng input
          }
      }).disableSelection();

      // Hiển thị preview ban đầu
      $(`#${config.listId} .image-input`).each(function() {
          var url = $(this).val();
          if (url) {
              $(this).siblings('.image-preview, .image-preview-en').attr('src', url).show();
          }
      });
    }


    function initImageUploaderVideo(){
        // Khởi tạo cho video
        var config = {
            btnId: 'add-image-btn-video',
            listId: 'image-list-video',
            inputName: 'list_image[]',
            itemClass: 'image-item-video',
            removeClass: 'remove-video',
            chooseText: '',
            removeText: '<i class="fa fa-trash-o"></i>',
            suffix: ''
        };
        renderImageUploader(config);
    }


</script>
@endsection
