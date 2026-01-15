@extends('frontend.layouts.default')

@php
    $page_title = $taxonomy->title ?? ($page->title ?? ($page->name ?? ''));
    $image_background =
        $taxonomy->json_params->image_background ?? ($web_information->image->background_breadcrumbs ?? '');

    $order_detail_status = App\Consts::ORDER_DETAIL_STATUS;
@endphp

@section('content')
    <section id="content">
        <div class="breadcrum container" style="font-size: 17px;">
            <a href="{{ route('frontend.home') }}">{{ $array_translate[strtolower('Trang chủ')]->$locale ?? 'Trang chủ' }}</a>
            <span> / {{ $array_translate[strtolower('Danh sách đơn hàng')]->$locale ?? 'Danh sách đơn hàng' }}</span>
        </div>

        @if (Auth::check())
            <div class="main-content full-width inner-page">
                <div class="background-content"></div>
                <div class="background">
                    <div class="shadow"></div>
                    <div class="pattern">
                        <div class="container">

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert"
                                        aria-hidden="true">&times;</button>
                                    {{ session('success') }}
                                </div>

                                <script>
                                    var linearGradient = getComputedStyle(document.documentElement).getPropertyValue('--linear-gradient');
                                    document.addEventListener("DOMContentLoaded", function() {
                                        Toastify({
                                            text: "Hủy đơn thành công!",
                                            duration: 4000, 
                                            gravity: "top", 
                                            position: "right", 
                                            backgroundColor: linearGradient,
                                            close: true
                                        }).showToast();
                                    });
                                </script>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert"
                                        aria-hidden="true">&times;</button>
                                    {{ session('error') }}
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert"
                                        aria-hidden="true">&times;</button>

                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach

                                </div>
                            @endif

                            <div class="btn-group" role="group" style="display: flex; justify-content: space-between;">
                                <button type="button" class="btn-order click" onclick="loadOrders('all')">Tất cả</button>
								<button type="button" class="btn-order" onclick="loadOrders('pending')">Chờ duyệt</button>
                                <button type="button" class="btn-order" onclick="loadOrders('reject')">Hủy</button>
								<button type="button" class="btn-order" onclick="loadOrders('delivery')">Đang giao</button>
								<button type="button" class="btn-order" onclick="loadOrders('complete')">Hoàn thành</button>
                                
                            </div>

                            <div id="orders-table" style="margin-top: 10px;">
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
														<?php if($detail->status == 'pending'){ ?>
														<form action="{{ route('frontend.order.cancel', $detail->id) }}" method="POST" style="display:inline;">
															@csrf
															<button type="submit" class="btn btn-danger btn-xs" style="background: #f16945;">{{ $array_translate[strtolower('Hủy đơn')]->$locale ?? 'Hủy đơn' }}</button>
														</form>
														<?php } ?>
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
                                                        <td style="text-align: center;">{{ $item->quantity }}</td>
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
    </section>
@endsection

<style>
    table {
        width: 100%;
    }

    th {
        text-align: center !important;
    }

    .breadcrum {
        padding: 20px 0;
    }

    th {
        background-color: #f2f2f2;
    }

    .btn-order {
        border: 1px solid #fafafa !important; 
        background: #ccc;
        width: 100%;
    }

    .btn-order.click {
        background: var(--primary-color);
        color: #fff !important;
    }

    @media (max-width: 991px) {
        #header-right {
            position: relative;
            z-index: 999;
            margin-top: 15px !important;
        }

        #orders-table {
            overflow-x: scroll;
            overflow-y: scroll;
            max-height: 550px;
            -webkit-overflow-scrolling: touch;
            white-space: nowrap;
            border: 1px solid #ccc;
            scrollbar-width: thin;
        }
    }

    @media (max-width: 768px) {
        .pattern {
            overflow-x: auto; 
            -webkit-overflow-scrolling: touch; 
            white-space: nowrap; 
            border: 1px solid #ccc;
        } 
    }
</style>

{{-- click danh mục order --}}
<script>
    function loadOrders(status) 
    {
        //đổi background nút được click
        document.querySelectorAll('.btn-order').forEach(function (btn) {
            btn.classList.remove('click');
        })
        event.target.classList.add('click');

        $.ajax({
            url: "{{ route('frontend.status.order') }}",
            data: {
                status: status
            },
            success: function (data) {
                $('#orders-table').html(data);
            },
            error: function (xhr, status, error) {
                console.log('AJAX ERROR:' + status + error);
            }
        })
    }
</script>


