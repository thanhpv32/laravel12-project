@php
    $order_detail_status = App\Consts::ORDER_DETAIL_STATUS;
@endphp
@if (Auth::check())
    <div class="main-content full-width inner-page">
        <div class="background-content"></div>
        <div class="background">
            <div class="shadow"></div>
            <div class="pattern">
                <div class="">

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Mã đơn hàng</th>
                                <th>Tổng tiền</th>
                                <th>Vận chuyển</th>
                                <th>Voucher</th>
                                <th>Tên sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Giá</th>
                                <th>Tạm tính</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($details as $detail)
                                @if ($detail->orderDetails->count() > 0)
                                    <tr>
                                        <td rowspan="{{ $detail->orderDetails->count() }}" style="text-align: left;">
										#{{ $detail->order_info ?? $detail->id }}<br>
										{{ $detail->order_date }}
										<?php  if ($detail->status == 'pending'){ ?>
                                            <form action="{{ route('frontend.order.cancel', $detail->id) }}" method="POST" style="display:inline;">
												@csrf
												<button type="submit" class="btn btn-danger btn-xs">Hủy đơn</button>
											</form>
                                        <?php }?>
                                        </td>
                                        
                                        <td rowspan="{{ $detail->orderDetails->count() }}" style="text-align: right;">
                                            {{ number_format($detail->payment) }}&#8363</td>
                                        <td rowspan="{{ $detail->orderDetails->count() }}" style="text-align: right;">
                                            {{  isset($detail->ship) ? number_format($detail->ship) : 0 }}&#8363</td>
                                        <td rowspan="{{ $detail->orderDetails->count() }}" style="text-align: right;">
                                            {{ isset($detail->discount) ? number_format($detail->discount) : 0 }}&#8363</td>

                                        @foreach ($detail->orderDetails as $key => $item)
                                            @if ($key > 0)
                                                </tr><tr>
                                            @endif
                                            <td style="text-align: left;">{{ $item->product->title }} {{ $item->customer_note !="" ? "( ".$item->customer_note." )" : "" }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td style="text-align: right;">{{ number_format($item->price) }}&#8363</td>
                                            <td style="text-align: right;">{{ number_format($item->quantity * $item->price) }}&#8363</td>
                                        @endforeach
                                        
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="main-content full-width inner-page">
        <div class="background-content"></div>
        <div class="background">
            <div class="shadow"></div>
            <div class="pattern">
                <div class="container">

                    <div class="container">
                        <h3 class="alert alert-warning" style="text-align: center">Vui lòng đăng nhập để xem chi tiết!
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<style>
    table {
        width: 100%;
    }

    th,
    td {
        text-align: center;
    }
	
    .breadcrum {
        padding: 20px 0;
    }

    th {
        background-color: #f2f2f2;
    }

    .button, .le-button, .btn {
        background: #d9534f;
    }
</style>