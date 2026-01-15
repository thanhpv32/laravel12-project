@extends('admin.layouts.app')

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
      <div class="box-header with-border">
        <h3 class="box-title">@lang('Update form')</h3>
      </div>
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
                  <h5>
                    @lang('General information')
                    <span class="text-danger">*</span>
                  </h5>
                </a>
              </li>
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
                      <label>@lang('Parent element')</label>
                      <select name="parent_id" id="parent_id" class="form-control select2" style="width: 100%">
                        <option value="">@lang('Please select')</option>
                        @foreach ($parents as $item)
                          @if ($item->parent_id == 0 || $item->parent_id == null)
                            <option value="{{ $item->id }}" {{ $detail->parent_id == $item->id ? 'selected' : '' }}>
                              {{ $item->title }}</option>

                            @foreach ($parents as $sub)
                              @if ($item->id == $sub->parent_id)
                                <option value="{{ $sub->id }}"
                                  {{ $detail->parent_id == $sub->id ? 'selected' : '' }}>- -
                                  {{ $sub->title }}</option>

                                @foreach ($parents as $sub_child)
                                  @if ($sub->id == $sub_child->parent_id)
                                    <option value="{{ $sub_child->id }}"
                                      {{ $detail->parent_id == $sub_child->id ? 'selected' : '' }}>
                                      - - - - {{ $sub_child->title }}</option>
                                  @endif
                                @endforeach
                              @endif
                            @endforeach
                          @endif
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group">
                      <label>
                        @lang('Block type')
                        <small class="text-red">*</small>
                      </label>
                      <select name="block_code" id="block_code" class="form-control select2" style="width: 100%" required>
                        <option value="">@lang('Please select')</option>
                        @foreach ($blocks as $item)
                          <option value="{{ $item->block_code }}"
                            {{ $item->block_code == $detail->block_code ? 'selected' : '' }}>{{ $item->name }}
                          </option>
                        @endforeach
                      </select>
                    </div>
				            <div class="form-group">
                      <label>
                        @lang('Title')
                        <small class="text-red">*</small>
                      </label>
                      <input type="text" class="form-control" name="title" placeholder="@lang('Title')"
                        value="{{ old('title') ?? $detail->title }}" required>
                    </div>
					          <div class="form-group">
                      <label>@lang('Brief')</label>
                      <textarea name="brief" id="brief" class="form-control" rows="5">{{ old('brief') ?? $detail->brief }}</textarea>
                    </div>
					          <div class="form-group">
                      <label>@lang('Url redirect')</label>
                      <input type="text" class="form-control" name="url_link" placeholder="@lang('Url redirect')"
                        value="{{ old('url_link') ?? $detail->url_link }}">
                    </div>
					          <div class="form-group">
                      <label>@lang('Url redirect title')</label>
                      <input type="text" class="form-control" name="url_link_title"
                        placeholder="@lang('Url redirect title')"
                        value="{{ old('url_link_title') ?? $detail->url_link_title }}">
                    </div>

                    <div class="form-group">
                      <label>@lang('Status')</label>
                      <div class="form-control">
                        @foreach (App\Consts::STATUS as $key => $value)
                          <label>
                            <input type="radio" name="status" value="{{ $key }}"
                              {{ $detail->status == $key ? 'checked' : '' }}>
                            <small class="mr-15">{{ __($value) }}</small>
                          </label>
                        @endforeach
                      </div>
                    </div>
                    
                    <div class="form-group">
                      <label>@lang('Order')</label>
                      <input type="number" class="form-control" name="iorder" placeholder="@lang('Order')"
                        value="{{ old('iorder') ?? $detail->iorder }}">
                    </div>

                    <div class="form-group">
                      <label>@lang('Danh mục')</label>
                      <select name="taxonomy[]" id="taxonomy" class="form-control select2" multiple="multiple" style="width: 100%">
                        <option value="">-Vui lòng chọn danh mục-</option>
                        <option value="-1" {{ in_array('-1',explode(',',$detail->taxonomy)) ? 'selected' : '' }}>-Home (Trang chủ)-</option>
                        @foreach ($taxonomy as $dm)
                          @if ($dm->parent_id == 0 || $dm->parent_id == null)
                            <option value="{{ $dm->id }}" {{ in_array($dm->id,explode(',',$detail->taxonomy)) ? 'selected' : '' }}>
                              {{ $dm->title }}</option>

                            @foreach ($taxonomy as $sub_dm)
                              @if ($dm->id == $sub_dm->parent_id)
                                <option value="{{ $sub_dm->id }}"
                                  {{ in_array($sub_dm->id,explode(',',$detail->taxonomy)) ? 'selected' : '' }}>- - {{ $sub_dm->title }}
                                </option>

                                @foreach ($taxonomy as $sub_child)
                                  @if ($sub_dm->id == $sub_child->parent_id)
                                    <option value="{{ $sub_child->id }}" {{ in_array($sub_child->id,explode(',',$detail->taxonomy)) ? 'selected' : '' }}>- - - -
                                      {{ $sub_child->title }}</option>
                                  @endif
                                @endforeach
                              @endif
                            @endforeach
                          @endif
                        @endforeach
                        <option value="-2" {{ in_array('-2',explode(',',$detail->taxonomy)) ? 'selected' : '' }}>-Detail Visa-</option>
                      </select>
                    </div>
                    {{--
                    <?php if($detail->image !=""){ ?>
					          <div class="form-group">
                      <label>Hình ảnh</label>
                      <button type="button" id="add-image-btn" onclick="initImageUploader()" class="btn btn-success mb-15">
                          <i class="fa fa-plus"></i> Thêm ảnh
                      </button>

                      <!-- Container chứa danh sách ảnh -->
                      <div id="image-list" class="sortable">
                          <?php $txt_image =$detail->image;
                            $array_image = explode(',', $txt_image);
                            $index = 0;
                            foreach ($array_image as $image) {
                              if($image!=''){
                             ?>
                            <div class="image-item d-flex align-items-center mb-15">
                                <div class="img-thumbnail image-preview" id="image-preview-{{ $index }}" style="float: left;">
                                    <img src="{{ $image }}" style="max-height: 5rem;max-width: 5rem">
                                </div>

                                <a class="btn btn-primary btn-sm lfm mb-15"
                                    data-input="image-input-{{ $index }}"
                                    data-preview="image-preview-{{ $index }}">
                                    <i class="fa fa-picture-o"></i>
                                </a>
                                <a class="btn btn-danger btn-sm ml-2 remove-image"> <i class="fa fa-trash-o"></i></a>
                                
                                <input type="hidden" class="form-control image-input ml-2"
                                    id="image-input-{{ $index }}"
                                    name="list_image[]" value="{{ $image }}"
                                    readonly>
                                
                            </div>
                          <?php $index++; }} ?>
                      </div>
                    </div>
					          <?php }else{ ?>
				            
                    <?php } ?>
                    --}}
					           <div class="form-group">
                      <label>@lang('Image')</label>
                      <div class="input-group">
                        <span class="input-group-btn">
                          <a data-input="image" data-preview="image-holder" class="btn btn-primary lfm"
                            data-type="other">
                            <i class="fa fa-picture-o"></i> @lang('Select')
                          </a>
                        </span>
                        <input id="image" class="form-control" type="text" name="image"
                          placeholder="@lang('Image source')" value="{{ $detail->image ?? old('image') }}">
                      </div>
                      <div id="image-holder" style="margin-top:15px;max-height:100px;">
                        @if ($detail->image != '')
                          <img id="view_image" style="height: 5rem;" src="{{ $detail->image ?? old('image') }}">
                        @endif
                      </div>
                    </div>
                  </div>
				  
                  <div class="col-md-6">
                    
					          <div class="form-group">
                      <label>@lang('Content')</label>
                      <textarea name="content" id="content" class="form-control"
                        rows="5">{{ old('content') ?? $detail->content }}</textarea>
                    </div>

                    <?php if($detail->image_background !=""){ ?>

                    <div class="form-group">
                      <label>Ảnh nền</label>
                      <button type="button" id="add-image-btn" onclick="initImageUploaderVideo()" class="btn btn-success mb-15">
                          <i class="fa fa-plus"></i> Thêm ảnh
                      </button>

                      <!-- Container chứa danh sách ảnh -->
                      <div id="image-list-video" class="sortable">
                          <?php $txt_video =$detail->image_background;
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
                                    name="list_video[]" value="{{ $video }}"
                                    readonly>
                                
                            </div>
                          <?php $index++; }} ?>
                      </div>
                    </div>
                    <?php }else{ ?>
                    <div class="form-group">
                      <label>@lang('Background image')</label>
                      <div class="input-group">
                        <span class="input-group-btn">
                          <a data-input="image_background" data-preview="image_background-holder" data-type="other"
                            class="btn btn-primary lfm">
                            <i class="fa fa-picture-o"></i> @lang('Select')
                          </a>
                        </span>
                        <input id="image_background" class="form-control" type="text" name="image_background"
                          placeholder="@lang('Image source')" value="{{ old('image_background') }}">
                      </div>
                      <div id="image_background-holder" style="margin-top:15px;max-height:100px;">
                        @if (old('image_background') != '')
                          <img id="view_image_background" style="height: 5rem;" src="{{ old('image_background') }}">
                        @endif
                      </div>
                    </div>
                    <?php } ?>
                  </div>
				  
                </div>
              </div>

            </div>
          </div>

        </div>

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

@endsection
<style>
div.ck-editor__editable {
    height: 300px !important;
</style>
 <style>
  .sortable .image-item,
  .sortable .image-item-video {
      cursor: move;
      padding: 5px;
      border: 1px solid #ddd;
      border-radius: 4px;
      background: #fff;
      width: 20%;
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

<style>
  .modal-lg {
      max-width: 800px;
  }

  .modal-content {
      border-radius: 8px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
  }

  .modal-header {
      background: #3c8dbc;
      color: #fff;
      border-radius: 8px 8px 0 0;
      padding: 15px;
  }

  .modal-title {
      font-size: 18px;
  }

  .modal-body {
      padding: 20px;
  }
</style>
@section('script')
  <script>
  

    // Xóa dòng ảnh
    $(document).on('click', `#image-list .image-item`, function() {
        $(this).closest(`.image-item`).remove();
    });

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



  function initImageUploader(){
      // Khởi tạo cho tiếng Việt
      var config = {
          btnId: 'add-image-btn',
          listId: 'image-list',
          inputName: 'list_image[]',
          itemClass: 'image-item',
          removeClass: 'remove-image',
          chooseText: '',
          removeText: '<i class="fa fa-trash-o"></i>',
          suffix: ''
      };
      renderImageUploader(config);
  }

  function initImageUploaderVideo(){
      // Khởi tạo cho video
      var config = {
          btnId: 'add-image-btn-video',
          listId: 'image-list-video',
          inputName: 'list_video[]',
          itemClass: 'image-item-video',
          removeClass: 'remove-video',
          chooseText: '',
          removeText: '<i class="fa fa-trash-o"></i>',
          suffix: ''
      };
      renderImageUploader(config);
  }


	CKEDITOR.replace('content', ck_options);
  
    $(document).ready(function() {
      $(document).on('change', '#block_code', function() {
        let block_code = $(this).val();
        var _targetLayout = $('#block_layout');
        var _targetStyle = $('#block_style');
        _targetLayout.html('');
        _targetStyle.html('');
        var url = "{{ route('blocks.params') }}/";
        $.ajax({
          type: "GET",
          url: url,
          data: {
            "block_code": block_code,
          },
          success: function(response) {
            var _optionListLayout = '<option value="">@lang("Please select")</option>';
            var _optionListStyle = '<option value="">@lang("Please select")</option>';
            if (response.data != null) {
              let json_params = JSON.parse(response.data);
              if (json_params.hasOwnProperty('layout')) {
                Object.entries(json_params.layout).forEach(([key, value]) => {
                  _optionListLayout += '<option value="' + value + '"> ' + value + ' </option>';
                });
              }
              _targetLayout.html(_optionListLayout);
              if (json_params.hasOwnProperty('style')) {
                Object.entries(json_params.style).forEach(([key, value]) => {
                  _optionListStyle += '<option value="' + value + '"> ' + value + ' </option>';
                });
              }
              _targetStyle.html(_optionListStyle);
            }
            $(".select2").select2();
          },
          error: function(response) {
            // Get errors
            var errors = response.responseJSON.message;
            console.log(errors);
          }
        });
      });
    });
  </script>
@endsection
