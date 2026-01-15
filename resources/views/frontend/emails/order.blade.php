
@extends('frontend.layouts.email')

@section('content')

<?php 
$array_payment_method = array(0=>'COD',1=>'Ví',2=>'Chuyển khoản',3=>'VNPAY',4=>'Viettel money');
$array_payment_staus = array(0=>'Chưa thanh toán',1=>'Đã thanh toán');
?>

  <!-- Main content -->
  <section class="content">
    
	<div class="row">
      
      <div class="col-md-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Chi tiết đơn hàng</h3>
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
						<p><b>{{ $order->name ?? '' }} - {{ $order->phone ?? '' }}</b></p>
						<p>{{ $order->address }}</p>
						<p><b>{{ $array_payment_method[$order->payment_method] ?? '' }}</b> : 
						{{ $array_payment_staus[$order->payment_status] }}</p>
						<p><b>Ghi chú:</b> {{ $order->customer_note }}</p>
					</td>
					<td class="text-right">Tổng đơn hàng</td>
					<td class="text-right">{{ number_format($order->total_payment) }}</td>
				</tr>
				<tr>
					<td class="text-right">Chiết khấu</td>
					<td class="text-right">{{ number_format($order->discount) }}</td>
				</tr>
				<tr>
					<td class="text-right">Phí vận chuyển</td>
					<td class="text-right">{{ number_format($order->ship) }}</td>
				</tr>
				<tr>
					<td class="text-right">Tổng tiền</td>
					<td class="text-right">{{ number_format($order->payment) }}</td>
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
@endsection