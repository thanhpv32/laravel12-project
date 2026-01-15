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
                                            <label>@lang('Product category') <small class="text-red">*</small></label>
                                            <select name="taxonomy_id" id="taxonomy_id" class="form-control select2"
                                                style="width:100%">
                                                <option value="">@lang('Please select')</option>
                                                @foreach ($parents as $item)
                                                    @if ($item->parent_id == 0 || $item->parent_id == null)
                                                        <option value="{{ $item->id }}"
                                                            {{ $detail->taxonomy_id == $item->id ? 'selected' : '' }}>
                                                            {{ $item->title }}</option>

                                                        @foreach ($parents as $sub)
                                                            @if ($item->id == $sub->parent_id)
                                                                <option value="{{ $sub->id }}"
                                                                    {{ $detail->taxonomy_id == $sub->id ? 'selected' : '' }}>
                                                                    - - {{ $sub->title }}
                                                                </option>

                                                                @foreach ($parents as $sub_child)
                                                                    @if ($sub->id == $sub_child->parent_id)
                                                                        <option value="{{ $sub_child->id }}"
                                                                            {{ $detail->taxonomy_id == $sub_child->id ? 'selected' : '' }}>
                                                                            - - - -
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
                                            <input type="text" class="form-control" maxlength="255" id="txtTitle"
                                                onchange="demKytu('txtTitle','remainingInput_text');getUrlPart('txtTitle','txtUrlPart')"
                                                onclick="demKytu('txtTitle','remainingInput_text');getUrlPart('txtTitle','txtUrlPart')"
                                                onblur="demKytu('txtTitle','remainingInput_text');getUrlPart('txtTitle','txtUrlPart')"
                                                name="title" placeholder="@lang('Title')" value="{{ $detail->title }}"
                                                required>
                                            <span id='remainingInput_text'
                                                class="note pull-right">{{ mb_strlen($detail->title) }}/255</span>
                                        </div>

                                        <div class="form-group hidden">
                                            <label>@lang('alias') <small class="text-red">*</small></label>
                                            <input type="text" class="form-control" id="txtUrlPart"
                                                onchange="getUrlPart('txtUrlPart','txtUrlPart')"
                                                onclick="getUrlPart('txtUrlPart','txtUrlPart')"
                                                onblur="getUrlPart('txtUrlPart','txtUrlPart')" name="alias"
                                                placeholder="@lang('Alias')" value="{{ $detail->alias }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label>@lang('Mã sản phẩm') <small class="text-red">*</small></label>
                                            <input type="text" class="form-control" name="masanpham"
                                                placeholder="@lang('Mã sản phẩm')" value="{{ $detail->masanpham }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label>@lang('Mô tả')</label>
                                            <textarea name="mota" id="mota" maxlength="255" onkeyup="demKytu('mota','remainingInput_textarea');"
                                                onblur="demKytu('mota','remainingInput_textarea');"
                                                onclick="demKytu('mota','remainingInput_textarea');" class="form-control" rows="5">{{ $detail->mota }}</textarea>
                                            <span id='remainingInput_textarea'
                                                class="note pull-right">{{ mb_strlen($detail->mota) }}/255</span>
                                        </div>

                                        @php
                                            $hienthi = explode(';', trim($detail->hienthi, ';'));
                                        @endphp
                                        <div class="form-group">
                                            <label>Vị trí hiển thị</label>
                                            <div class="form-control">
                                                <input type="checkbox" id="hienthi_0" name="hienthi[]"
                                                    <?php if (in_array('0', $hienthi)) {
                                                        echo 'checked';
                                                    } ?> value="0">
                                                <label for="vehicle1"> SP Flash Sale</label>
                                                <input type="checkbox" class="ml-15" id="hienthi_1" name="hienthi[]"
                                                    value="1" <?php if (in_array('1', $hienthi)) {
                                                        echo 'checked';
                                                    } ?>>
                                                <label for="vehicle1"> SP nổi bật</label>
                                                <input type="checkbox" class="ml-15" id="hienthi_2" name="hienthi[]"
                                                    value="2" <?php if (in_array('2', $hienthi)) {
                                                        echo 'checked';
                                                    } ?>>
                                                <label for="vehicle1"> SP nổi bật trang trong</label>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-xs-6">
                                                    <label>Giá bán</label>
                                                    <input type="text" class="form-control" name="gia" placeholder="Giá" value="{{ $detail->gia }}">
                                                </div>
                                                <div class="col-xs-6">
                                                    <label>@lang('Status')</label>
                                                    <div class="form-control">
                                                        <label>
                                                            <input type="radio" name="status" value="1"
                                                                {{ $detail->status == '1' ? 'checked' : '' }}>
                                                            <small>@lang('active')</small>
                                                        </label>
                                                        <label>
                                                            <input type="radio" name="status" value="0"
                                                                class="ml-15"
                                                                {{ $detail->status == '0' ? 'checked' : '' }}>
                                                            <small>@lang('deactive')</small>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        

                                        <div class="form-group">
                                            <label>Ảnh đại diện sản phẩm</label>
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a data-input="image"
                                                        data-preview="image-holder" class="btn btn-primary lfm"
                                                        data-type="other">
                                                        <i class="fa fa-picture-o"></i> @lang('choose')
                                                    </a>
                                                </span>
                                                <input id="image" class="form-control" type="text" name="image" value="{{ $detail->image }}" placeholder="@lang('image_link')...">
                                            </div>
                                            <div id="image-holder" style="margin-top:15px;max-height:100px;">
                                                @if ($detail->image != '')
                                                    <img id="view_image" style="height: 5rem;" src="{{ $detail->image }}">
                                                @else
                                                    <img id="view_image" style="height: 5rem;">
                                                @endif
                                            </div>

                                        </div>
										
										<div class="form-group">
										  <div class="input-group">
											<span class="input-group-btn">
											  <a data-input="image_list" onclick="openPopupMultiImg()" data-preview="image_list-holder" class="btn btn-warning"
												data-type="other">
												<i class="fa fa-picture-o"></i> Thêm hình ảnh liên quan
											  </a>
											</span>
										  </div>
										</div>
										<?php $key = $index = 0; ?>
										<div class="" id="frames">
											<?php 
											if(isset($detail->json_params->image)){
											foreach($detail->json_params->image as $key=>$list_image){ 
											if($list_image!=""){
											?>
											<div class="input-group" id="row_{{ $index }}">
												<span class="input-group-btn">
													<a data-input="json_image_{{ $index }}" class="btn btn-primary lfm" data-type="other">
														<i class="fa fa-picture-o"></i> @lang('choose')
													</a>
												</span>
												<input id="json_image_{{ $index }}" class="form-control" type="text" name="json_params[image][]" value="{{ $list_image }}" placeholder="@lang('image_link')...">
												<span class="input-group-btn">
													<a onclick="deleteImage({{ $index }})" class="btn btn-danger">
														<i class="fa fa-trash-o"></i> Xóa
													</a>
												</span>
											</div>
											<?php $index++; } } } ?>
											<?php $key = $index; for($key; $key <= 10; $key++){ ?>
											<div class="input-group" id="row_{{ $key }}" style="display: none">
												<span class="input-group-btn">
													<a data-input="json_image_{{ $key }}" class="btn btn-primary lfm" data-type="other">
														<i class="fa fa-picture-o"></i> @lang('choose')
													</a>
												</span>
												<input id="json_image_{{ $key }}" disabled class="form-control" type="text" name="json_params[image][]" value="" placeholder="@lang('image_link')...">
												<span class="input-group-btn">
													<a onclick="deleteImage({{ $key }})" class="btn btn-danger">
														<i class="fa fa-trash-o"></i> Xóa
													</a>
												</span>
											</div>
											<?php } ?>
										</div>
										
										<input type="hidden" id="number_image" value="{{$index}}" />
										
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Chi tiết</label>
                                            <textarea name="chitiet" class="form-control" id="chitiet">{{ $detail->chitiet }}</textarea>
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-md-12">
                                        <hr style="border-top: dashed 2px #a94442; margin: 10px 0px;">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('seo_title')</label>
                                            <input name="meta_title" maxlength="255" id="meta_title"
                                                class="form-control" value="{{ $detail->meta_title }}"
                                                onchange="demKytu('meta_title','remainingInput_meta_title')"
                                                onclick="demKytu('meta_title','remainingInput_meta_title')"
                                                onblur="demKytu('meta_title','remainingInput_meta_title')">
                                            <span id='remainingInput_meta_title'
                                                class="note pull-right">{{ mb_strlen($detail->meta_title) }}/255</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('seo_keyword')</label>
                                            <input name="meta_keyword" maxlength="255" class="form-control"
                                                id="meta_keyword" value="{{ $detail->meta_keyword }}"
                                                onchange="demKytu('meta_keyword','remainingInput_meta_keyword')"
                                                onclick="demKytu('meta_keyword','remainingInput_meta_keyword')"
                                                onblur="demKytu('meta_keyword','remainingInput_meta_keyword')">
                                            <span id='remainingInput_meta_keyword'
                                                class="note pull-right">{{ mb_strlen($detail->meta_keyword) }}/255</span>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>@lang('seo_description')</label>
                                            <input name="meta_description" maxlength="255" id="meta_description"
                                                class="form-control" value="{{ $detail->meta_description }}"
                                                onchange="demKytu('meta_description','remainingInput_meta_description')"
                                                onclick="demKytu('meta_description','remainingInput_meta_description')"
                                                onblur="demKytu('meta_description','remainingInput_meta_description')">
                                            <span id='remainingInput_meta_description'
                                                class="note pull-right">{{ mb_strlen($detail->meta_description) }}/255</span>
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
@endsection
<style>
    div.ck-editor__editable {
        height: 305px !important;
</style>
@section('script')
    <script>
        CKEDITOR.replace('chitiet', ck_options);
		
		function deleteImage(id){
			if(confirm("Bạn có muốn xóa")){
				  $("#row_"+id).remove();
				  document.getElementById('remove').value  += ","+id;
			}
		}
		
		function openPopupMultiImg() {
			var num = $('#number_image').val();
			
			if(num == ''){
				num = 0;
			}
			
			if(num > 10){
				$("#frames").append(
					'<div class="input-group" id="row_'+num+'">'+
						'<span class="input-group-btn">'+
							'<a data-input="json_image_'+num+'" onclick="openLfm('+num+')" class="btn btn-primary lfm" data-type="other">'+
								'<i class="fa fa-picture-o"></i> choose'+
							'</a>'+
						'</span>'+
						'<input id="json_image_'+num+'" class="form-control" type="text" name="json_params[image][]" value="" placeholder="@lang('image_link')...">'+
						'<span class="input-group-btn">'+
							'<a onclick="deleteImage('+num+')" class="btn btn-danger">'+
								'<i class="fa fa-trash-o"></i> Xóa'+
							'</a>'+
						'</span>'+
					'</div>');
			}else{
				$('#row_'+num).css('display','table');
				$('#json_image_'+num).attr('disabled',false);
			}
			num = Number(num) +1;
			$('#number_image').val(num);
			
		}
		
		function openLfm(id){
			// alert(id);
		}
		
    </script>
@endsection
