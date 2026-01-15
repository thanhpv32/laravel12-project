@extends('admin.layouts.app')

@section('title')
    {{ $module_name }}
@endsection

@section('content-header')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            {{ $module_name }}
            <a class="btn btn-sm btn-warning pull-right" href="{{ route(Request::segment(2) . '.create') }}"><i
                    class="fa fa-plus"></i> @lang('Add')</a>
        </h1>
    </section>
@endsection

@section('content')

    <!-- Main content -->
    <section class="content">
        {{-- Search form --}}
        <div class="box box-default">

            <div class="box-header with-border">
                <h3 class="box-title">@lang('Filter')</h3>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <form action="{{ route(Request::segment(2) . '.index') }}" method="GET">
                <div class="box-body">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>@lang('Keyword') </label>
                                <input type="text" class="form-control" name="keyword" placeholder="@lang('keyword_note')"
                                    value="{{ isset($params['keyword']) ? $params['keyword'] : '' }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>@lang('Service category')</label>
                                <select name="taxonomy_id" id="taxonomy_id" class="form-control select2"
                                    style="width: 100%;">
                                    <option value="">@lang('Please select')</option>
                                    @foreach ($parents as $item)
                                        @if ($item->parent_id == 0 || $item->parent_id == null)
                                            <option value="{{ $item->id }}"
                                                {{ isset($params['taxonomy_id']) && $params['taxonomy_id'] == $item->id ? 'selected' : '' }}>
                                                {{ $item->title }}</option>
                                            @foreach ($parents as $sub)
                                                @if ($item->id == $sub->parent_id)
                                                    <option value="{{ $sub->id }}"
                                                        {{ isset($params['taxonomy_id']) && $params['taxonomy_id'] == $sub->id ? 'selected' : '' }}>
                                                        - -
                                                        {{ $sub->title }}
                                                    </option>
                                                    @foreach ($parents as $sub_child)
                                                        @if ($sub->id == $sub_child->parent_id)
                                                            <option value="{{ $sub_child->id }}"
                                                                {{ isset($params['taxonomy_id']) && $params['taxonomy_id'] == $sub_child->id ? 'selected' : '' }}>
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
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>@lang('Status')</label>
                                <select name="status" id="status" class="form-control select2" style="width: 100%;">
                                    <option value="">@lang('Please select')</option>
                                    @foreach ($postStatus as $key => $value)
                                        <option value="{{ $key }}"
                                            {{ isset($params['status']) && $key == $params['status'] ? 'selected' : '' }}>
                                            {{ __($value) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>@lang('Filter')</label>
                                <div>
                                    <button type="submit" class="btn btn-primary btn-sm mr-10">@lang('Submit')</button>
                                    <a class="btn btn-default btn-sm" href="{{ route(Request::segment(2) . '.index') }}">
                                        @lang('Reset')
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
            <br>
        </div>
        {{-- End search form --}}

        <div class="box">
            <div class="box-header">
                <div class="row" style="padding: 0 10px;">
					
					<div class="col-md-12">
						<form class="" action="{{ route('cms_product.import.excel') }}" method="POST" enctype="multipart/form-data">
							@csrf
							
							  <div class="col-md-6">
								<input type="file" name="file_excel" class="form-control" accept=".xls, .xlsx" required>
							  </div>
							  <div class="col-md-3">
								<button type="submit" class="btn btn-primary btn-sm mr-10"><i class="fa fa-cloud-upload"></i> Upload excel</button>
								<a href="/themes/admin/importProduct.xlsx" class="btn btn-sm btn-warning pull-right"><i class="fa fa-cloud-download"></i> Tải file mẫu </a>
							  </div>
							 <div class="col-md-3">
								<button class="pull-right" style="padding: 5px 10px; ">
									<i class="fa fa-file-excel-o" aria-hidden="true" style="color: green;"></i>
									<a href="{{ route('product.export') }}" style="margin-left: 5px; color: #000;">
										Xuất excel
									</a>
								</button>
							  </div>
						</form>
					</div>
				</div>
            </div>
			<form action="{{ route('cms_product.delete_product') }}" method="POST" onsubmit="return confirm('Xóa các mục đã chọn?')">
			@csrf
            <div class="box-body table-responsive">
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

				<table class="table table-hover table-bordered">
					<thead>
						<tr>
							<th>Ảnh</th>
							<th>@lang('Title')</th>
							<th>Danh mục</th>
							<th>Giá</th>
							<th>@lang('Order')</th>
							<th>@lang('Updated at')</th>
							<th>@lang('Action')</th>
							<th class="text-center"><input type="checkbox" onchange="checkAllProduct()" value="1" id="check_all" class="mr-15"></th>
						</tr>
					</thead>
					<tbody>
					
						@foreach ($rows as $row)
							@if ($row->parent_id == 0 || $row->parent_id == null)
								
								<tr class="valign-middle">
									<td>
										<img src="{{ $row->image }}" style="height: 5rem;">
									</td>
									<td>
										<input class="form-control" type="text" id="title_{{ $row->id }}" value="{{ $row->title }}" />
									</td>
									<td>
										{{ $row->taxonomy_title }}
									</td>
									<td>
										<input type="number" class="form-control"  style="width: 100px" id="price_{{ $row->id }}" value="{{ $row->gia }}" />
									</td>
									<td>
										<input type="number" class="form-control"  style="width: 80px" id="iorder_{{ $row->id }}" value="{{ $row->iorder }}" />
									</td>
									<td>
										{{ $row->updated_at }}
									</td>
									<td>
										<a class="btn btn-sm btn-primary" data-toggle="tooltip"
											title="@lang('save')" data-original-title="@lang('save')"
											onclick="saveService({{ $row->id }})" href="javascript:;">
											<i class="fa fa-floppy-o"></i>
										</a>
										<a class="btn btn-sm btn-warning" data-toggle="tooltip"
											title="@lang('update')" data-original-title="@lang('update')"
											href="{{ route(Request::segment(2) . '.edit', $row->id) }}">
											<i class="fa fa-pencil-square-o"></i>
										</a>
										<a class="btn btn-sm btn-danger" data-toggle="tooltip" onclick="return confirm('@lang('confirm_action')')"
											title="@lang('delete')" data-original-title="@lang('Xóa')"
											href="{{ route(Request::segment(2) . '.show', $row->id) }}">
											<i class="fa fa-trash"></i>
										</a>
									</td>
									<td>
										<input name="ids[]" type="checkbox" value="{{ $row->id }}"class="ml-15 check_action">
									</td>
								</tr>
                                
							@endif
						@endforeach
						</form>
					</tbody>
				</table>
            </div>

            <div class="box-footer clearfix">
                <div class="row">
                    <div class="col-sm-3">
                        Tìm thấy {{ $rows->total() }} kết quả
                    </div>
                    <div class="col-sm-6 text-center">
                        {{ $rows->withQueryString()->links('admin.pagination.default') }}
                    </div>
					<div class="col-sm-3">
                        <button class="btn btn-sm btn-danger pull-right" type="submit" data-toggle="tooltip"
							title="@lang('delete')" data-original-title="@lang('delete')">
							<i class="fa fa-trash"></i> Xóa
						</button>
                    </div>
                </div>
            </div>
			</form>
        </div>
    </section>
	
<script>
    function saveService(id) {
		//alert(id);
        var title = $('#title_' + id).val();
        var price = $('#price_' + id).val();
        var iorder = $('#iorder_' + id).val();
		
        $.ajax({
            url: '{{ route('cms_product.save_ajax') }}',
            type: 'POST',
            data: {
                '_token': '{{ csrf_token() }}',
                'title': title,
                'price': price,
                'iorder': iorder,
                'id': id
            },
            context: document.body,
        }).done(function(data) {
            //alert('Lưu dữ liệu thành công');
        });

    }
</script>	
<script>

  function checkAllProduct(){
    var menu_id = $('#check_all:checked').val();
    if(menu_id > 0){
      $('.check_action').prop('checked',true);
    }else{
      $('.check_action').prop('checked',false);
    }
  }
  </script>
	
@endsection
