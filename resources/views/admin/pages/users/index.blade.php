@extends('admin.layouts.app')

@section('title')
  {{ $module_name }}
@endsection
@section('content-header')
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      {{ $module_name }}
      <a class="btn btn-sm btn-warning pull-right hidden" href="{{ route(Request::segment(2) . '.create') }}"><i
          class="fa fa-plus"></i>
        @lang('add_new')</a>
    </h1>
  </section>
@endsection

@section('content')

  <!-- Main content -->
  <section class="content">
    <div class="box">
      <form action="{{ route(Request::segment(2) . '.index') }}" method="GET">
        <div class="box-header">
		
          <h3 class="box-title">@lang('list')</h3>

          <div class="box-tools">
            <div class="input-group input-group-sm">
              <input type="text" name="keyword" class="form-control pull-right" placeholder="Tìm theo tên hoặc email..."
                value="{{ $keyword }}">

              <div class="input-group-btn">
                <button type="submit" class="btn btn-default" data-toggle="tooltip" title="@lang('search')">
                  <i class="fa fa-search"></i>
                </button>
                <a class="btn btn-primary" href="{{ route(Request::segment(2) . '.index') }}" data-toggle="tooltip"
                  title="@lang('refresh')">
                  <i class="fa fa-refresh"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </form>

      <div class="box-body table-responsive">
        <div class="box-header">
			<div class="row" style="padding: 0 10px;">
				<div class="col-md-4">
					<h3 class="box-title">@lang('list')</h3>
				</div>
				<div class="col-md-8">
					<button class="pull-right" style="padding: 5px 10px; ">
						<a href="{{ route('user.export') }}">
							 Xuất danh sách người dùng
						</a>
					</button>
				</div>
			</div>
		  
        </div>
        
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
                <th>ID</th>
				<th>@lang('Full name')</th>
                <th>Username</th>
                <th>@lang('email')</th>
                <th>@lang('Phone')</th>
                <th>@lang('Địa chỉ')</th>
                <th>@lang('updated_at')</th>
                <th>@lang('status')</th>
                <th>@lang('action')</th>
              </tr>
            </thead>
            <tbody>

              @foreach ($rows as $row)
                <form action="{{ route(Request::segment(2) . '.destroy', $row->id) }}" method="POST"
                  onsubmit="return confirm('@lang('confirm_action')')">
                  <tr class="valign-middle">
                    <td>
                      {{ $row->id }}
                    </td>
					<td>
                      {{ $row->name }}
                    </td>
                    
                    <td>
                      {{ $row->username }}
                    </td>
                    <td>
                      {{ $row->email }}
                    </td>
                    <td>
                      {{ $row->phone }}
                    </td>
                    <td>
                      {{ $row->address }}, {{ $row->json_params->ward_name ?? "" }}, {{ $row->json_params->district_name ?? "" }}, {{ $row->json_params->province_name ?? "" }}
                    </td>
                    <td>
                      {{ $row->updated_at }}
                    </td>
                    <td>
                      @lang($row->status)
                    </td>
                    <td>
                      <a class="btn btn-sm btn-warning" data-toggle="tooltip" title="@lang('update')"
                        data-original-title="@lang('update')"
                        href="{{ route(Request::segment(2) . '.edit', $row->id) }}">
                        <i class="fa fa-pencil-square-o"></i>
                      </a>
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger" type="submit" data-toggle="tooltip" title="@lang('delete')"
                        data-original-title="@lang('delete')">
                        <i class="fa fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                </form>
              @endforeach

            </tbody>
          </table>
      </div>

      
        <div class="box-footer clearfix">
          {{ $rows->withQueryString()->links('admin.pagination.default') }}
        </div>
      
    </div>
  </section>
@endsection
