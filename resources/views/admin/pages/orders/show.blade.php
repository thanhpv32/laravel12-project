<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>In Đơn Hàng</title>
	<link rel="stylesheet" href="/themes/admin/css/bootstrap.min.css">
	<script src="/themes/admin/js/bootstrap.min.js"></script>
</head>
<body>
  <!-- Main content -->
  <section class="content">
    
	<div class="row">
      
      <div class="col-md-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">@lang('Order product detail')</h3>
          </div>
			
          <div class="box-body">
			
            <table class="table table-hover table-bordered">
              <thead>
                <tr>
                  <th class="text-center">@lang('#')</th>
                  <th class="">@lang('Product')</th>
                  <th class="text-center">@lang('Price')</th>
                  <th class="text-center">@lang('Quantity')</th>
                  <th class="text-center">@lang('Total')</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($rows as $row)
                  @php
                    $alias_detail = Str::slug($row->post_title);
                    // $url_link = route('frontend.cms.product', ['alias_category' => 'chi-tiet', 'alias_detail' => $alias_detail]) . '.html?id=' . $row->id;
                    $url_link = '';
                  @endphp
                 
                    <tr class="valign-middle">
                      <td>
                        {{ $loop->index + 1 }}
                      </td>
                      <td>
                        {{ $row->post_title }} {{ $row->customer_note !="" ? "( ".$row->customer_note." )" : "" }}
                        
                      </td>
                      <td class="text-right">
                        {{ number_format($row->price) }}
                      </td>
                      <td class="text-center">
                        {{ $row->quantity }}
                      </td>
                      <td class="text-right">
                        {{ number_format($row->price * $row->quantity) }}
                      </td>
                    </tr>
                @endforeach
				<tr>
					<td colspan="3" rowspan="4">
						<p><b>{{ $detail->name ?? '' }} - {{ $detail->phone ?? '' }}</b></p>
						<p>{{ $detail->address }}</p>
						<p><b>{{ $array_payment_method[$detail->payment_method] }}</b> : 
						{{ $array_payment_staus[$detail->payment_status] }}</p>
						<p><b>Ghi chú:</b> {{ $detail->customer_note }}</p>
					</td>
					<td class="text-right">Tổng đơn hàng</td>
					<td class="text-right">{{ number_format($detail->total_payment) }}</td>
				</tr>
				<tr>
					<td class="text-right">Chiết khấu</td>
					<td class="text-right">{{ number_format($detail->discount) }}</td>
				</tr>
				<tr>
					<td class="text-right">Phí vận chuyển</td>
					<td class="text-right">{{ number_format($detail->ship) }}</td>
				</tr>
				<tr>
					<td class="text-right">Tổng tiền</td>
					<td class="text-right">{{ number_format($detail->payment) }}</td>
				</tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
	</div>
  </section>
</body>
</html>  	
<script>
	window.print();
</script>
