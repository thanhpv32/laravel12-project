@extends('frontend.layouts.default')
@section('content')
@php
    $user = '';
    if (Auth::check()) {
        $user = Auth::user();
    }
@endphp
    <div class="tg-innerbanner tg-haslayout tg-parallax tg-bginnerbanner" data-z-index="-100" data-appear-top-offset="600"
        data-parallax="scroll" data-image-src="">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <h2 style="text-align: center; margin-bottom: 30px;">Thông tin cá nhân</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="container container-fluid">
        <div class="">
            <div class="row">
                <!-- Menu bên trái -->
                <div class="col-md-3">
                    <div class="sidebar">
                        <ul class="list-group" style="max-height: max-content;overflow-y: unset;">
                            <li class="list-group-item active" data-category="form1">Thông Tin Cá Nhân</li>
                            <li class="list-group-item" data-category="form2">Thay đổi mật khẩu</li>
							
                            <li class="list-group-item" data-category="form3">Theo dõi đơn hàng</li>
							{{----}}
                        </ul>
                    </div>
                </div>
                <!-- Menu phải -->
                <div class="col-md-9 border-right">
                    <div id="infoContainer">
                        <form class="form-container" id="form1">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Tên:</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ auth()->user()->name ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Số điện thoại:</label>
                                        <input type="text" class="form-control" id="phone" name="phone"
                                            value="{{ auth()->user()->phone ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email:</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{ auth()->user()->email ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                      <label for="customer_note">Ghi chú khách hàng:</label>
                                      <input type="text" class="form-control" id="customer_note" name="customer_note"
                                          value="{{ auth()->user()->customer_note ?? '' }}">
                                  </div>
                                </div>
                                <div class="col-md-12">
                                    <label for="address">Địa chỉ:<small class="text-red">*</small></label>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group" >
                                        <select name="tinhthanh" id="tinhthanh" class="form-control select2" required>
                                            <option value="">-Chọn tỉnh/thành phố-</option>
                                            <?php foreach($listProvince as $province){ ?>
                                            <option value="{{ $province->s_code }}"
                                                {{ isset($user->json_params->province_id) && $province->s_code == $user->json_params->province_id ? 'selected' : ''}}>
                                                {{ $province->name }}</option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group" >
                                        <select name="quanhuyen" id="quanhuyen" class="form-control select2" required>
                                            @if (isset($user->json_params->district_id))
                                                <option value="{{ $user->json_params->district_id }}">{{ $user->json_params->district_name }}</option>
                                            @else
                                                <option value="">-Chọn quận/huyện-</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group" >
                                        <select name="xaphuong" id="xaphuong" class="form-control select2" required>
                                            @if (isset($user->json_params->ward_id))
                                                <option value="{{ $user->json_params->ward_id }}">{{ $user->json_params->ward_name }}</option>
                                            @else
                                                <option value="">-Chọn xã/ phường-</option>
                                            @endif
                                            {{-- <option value="">-Chọn xã/ phường-</option>
                                            @foreach ($listWard as $item)
                                                <option value="{{ $item->s_code }}"
                                                    {{ $item->s_code == $user->json_params->ward_id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="txt_xaphuong" id="txt_xaphuong" value="{{ $user->json_params->ward_name ?? '' }}">
                                <input type="hidden" name="txt_quanhuyen" id="txt_quanhuyen" value="{{ $user->json_params->district_name ?? '' }}">
                                <input type="hidden" name="txt_tinhthanh" id="txt_tinhthanh" value="{{ $user->json_params->provice_name ?? '' }}">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">Chi tiết:</label>
                                        <input type="text" class="form-control" id="address" name="address"
                                            value="{{ auth()->user()->address ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary btn-submit" onclick="submitInfor()">Lưu</button>
                        </form>
                        <form class="form-container" id="form2">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="old-password">Mật khẩu cũ:</label>
                                        <input type="password" class="form-control" id="old-password" name="old-password">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="new-password">Mật khẩu mới:</label>
                                        <input type="password" class="form-control" id="new-password" name="new-password">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="confirm-password">Nhập lại mật khẩu:</label>
                                        <input type="password" class="form-control" id="confirm-password"
                                            name="confirm-password">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-submit">Lưu</button>
                        </form>
						
                        <div class="form-container" id="form3">
                            <div class="btn-group" role="group" style="display: flex; justify-content: space-between;">
                                
								<button type="button" class="btn-order click" onclick="loadOrders('all')">Tất cả</button>
                                <button type="button" class="btn-order" onclick="loadOrders('pending')">Chờ duyệt</button>
                                <button type="button" class="btn-order" onclick="loadOrders('reject')">Hủy đơn</button>
                                
                                <button type="button" class="btn-order" onclick="loadOrders('delivery')">Đang giao</button>
								<button type="button" class="btn-order" onclick="loadOrders('complete')">Hoàn thành</button>
                            </div>

                            <div id="orders-table" class="mt-3">
                                @include('frontend.pages.user.partials_order_tracking', ['details', $details])
                            </div>
                        </div>
						
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<style>
    /* CSS tùy chỉnh */
	
	.select2.select2-container{width: 100%!important;}
	
    .border-right {
      border-left: 1px solid #ccc;
    }

    #infoContainer {
      height: fit-content;
    }

    .list-group-item {
        background-color: unset;
        cursor: pointer;
    }

    .btn-submit {
        padding: 10px 35px;
        width: 20%;
        background-color: var(--primary-color) !important;
        border-color: unset;
    }

    .active {
        background-color: var(--primary-color) !important;
        color: #fff;
    }

    .form-container {
        display: none;
    }

    .block {
        display: block;
    }

    .form-container.block {
        display: block;
    }

    .btn-order {
        border: 1px solid #fafafa !important; 
        background: #ccc;
        color: #000;
        width: 100%;
    }

    .btn-order.click {
        background: var(--primary-color);
        color: #fff !important;
    }

    #orders-table {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 550px;
        -webkit-overflow-scrolling: touch;
        white-space: nowrap;
        border: 1px solid #ccc;
        scrollbar-width: thin;
    }

    @media (max-width: 991px) {
      .sidebar {
          height: fit-content;
      }

      .border-right {
        border-left: unset;
      }
    }
</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


{{-- submit form --}}
<script>
    // sửa thông tin
    function submitInfor() {
        name = $('#name').val();
        phone = $('#phone').val();
        email = $('#email').val();
        address = $('#address').val();

        tinhthanh = $('#tinhthanh').val();
        txt_tinhthanh = $('#txt_tinhthanh').val();
        quanhuyen = $('#quanhuyen').val();
        txt_quanhuyen = $('#txt_quanhuyen').val();
        xaphuong = $('#xaphuong').val();
        txt_xaphuong = $('#txt_xaphuong').val();

        customer_note = $('#customer_note').val();
        token = '{{ csrf_token() }}';

        $.ajax({
            url: '{{ route('frontend.edit.infor') }}',
            method: 'POST',
            data: {
                _token: token,
                name: name,
                phone: phone,
                email: email,
                address: address,
                customer_note: customer_note,
                tinhthanh: tinhthanh,
                txt_tinhthanh: txt_tinhthanh,
                quanhuyen: quanhuyen,
                txt_quanhuyen: txt_quanhuyen,
                xaphuong: xaphuong,
                txt_xaphuong: txt_xaphuong
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    location.reload();
                }
            },
            error: function(xhr, status, error) {
                // Toastify({
                //     text: "Có lỗi xảy ra. Vui lòng thử lại.",
                //     duration: 4000, 
                //     gravity: "top", 
                //     position: "right", 
                //     backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                //     close: true 
                // }).showToast();
                location.reload();
            }
        })
    }

    $('document').ready(function() {
        $('#form2').on('submit', function(e) {
            e.preventDefault();

            const oldPassword = $('#old-password').val();
            const newPassword = $('#new-password').val();
            const confirmPassword = $('#confirm-password').val();
            const token = '{{ csrf_token() }}';

            if (newPassword != confirmPassword) {
                alert('Xác nhận lại mật khẩu không khớp!');
                return;
            }

            $.ajax({
                url: '{{ route('frontend.change.password') }}',
                method: 'POST',
                data: {
                    _token: token,
                    oldPassword: oldPassword,
                    newPassword: newPassword,
                },
                success: function(response) {
                    alert(response.message);
                    $('#form2')[0].reset();
                },
                error: function(xhr, status, error) {
                    console.log(error.responseText);
                    alert('Đã có lỗi xảy ra, vui lòng thử lại sau!');
                }
            })
        })
    })

    // địa chỉ
    $(document).ready(function() {
        $('.select2').select2();

        $('#tinhthanh').change( function() {
            
            $('#quanhuyen').empty().append('<option value="">Chọn huyện</option>');
            $('#xaphuong').empty().append('<option value="">Chọn xã</option>');
    
            var p = $('#tinhthanh').val();
            var f = "?id=" + p;
            
            var n = $("#tinhthanh option:selected").text().trim();
            $('#txt_tinhthanh').val(n);
            jQuery.ajax({
                type: "GET",
                url: "{{ route('frontend.load_district') }}" + f,
                data: f,
                cache: false,
                context: document.body,
                success: function(response) {
                    //alert(response);
                    $('#quanhuyen').append(response);
                    // Đóng Select2 sau khi chọn tỉnh
                    setTimeout(function() {
                        $('#tinhthanh').select2('close'); 
                    }, 100);
                }
            });
        })

        $('#quanhuyen').change( function() {
            $('#xaphuong').empty().append('<option value="">Chọn xã</option>');

            var p = $('#quanhuyen').val();
            var f = "?id=" + p;
            //alert(p);
            var n = $("#quanhuyen option:selected").text();
            $('#txt_quanhuyen').val(n);
            jQuery.ajax({
                type: "GET",
                url: "{{ route('frontend.load_ward') }}" + f,
                data: f,
                cache: false,
                context: document.body,
                success: function(response) {
                    $('#xaphuong').append(response);
                    setTimeout(function() {
                        $('#quanhuyen').select2('close'); 
                    }, 100);
                }
            });
        })

        $('#xaphuong').change (function() {
            var p = $('#xaphuong').val();
            var n = $("#xaphuong option:selected").text();
            $('#txt_xaphuong').val(n);
            if(p !=""){
                $('#address').attr('readonly',false);
            }else{
                $('#address').attr('readonly',true);
            }
            setTimeout(function() {
                $('#xaphuong').select2('close'); 
            }, 100);
        })
    });
</script>

{{-- click danh mục yêu thích --}}
<script>
    function initializeCategorySelection() {
        // Thiết lập sự kiện click cho các nút danh mục
        document.querySelectorAll('.list-group-item').forEach(button => {
            button.addEventListener('click', function () {
                let category = this.getAttribute('data-category');
                localStorage.setItem('selectedCategory', category);
                updateCategorySelection(category);
            });
        });

        // Kiểm tra nếu không có selectedCategory trong localStorage thì mặc định chọn danh mục đầu tiên
        let selectedCategory = localStorage.getItem('selectedCategory');
        if (!selectedCategory) {
            let firstCategoryElement = document.querySelector('.list-group-item');
            let firstCategory = firstCategoryElement ? firstCategoryElement.getAttribute('data-category') : null;
            if (firstCategory) {
                localStorage.setItem('selectedCategory', firstCategory);
                selectedCategory = firstCategory;
                updateCategorySelection(selectedCategory);
            }
        } else {
            updateCategorySelection(selectedCategory);
        }
    }

    function updateCategorySelection(category) {
        // Reset tất cả các nút
        document.querySelectorAll('.list-group-item').forEach(button => {
            button.classList.remove('active');
        });
        $('.form-container').removeClass('block');

        // Đổi background của nút được chọn
        let selectedButton = document.querySelector(`.list-group-item[data-category="${category}"]`);
        if (selectedButton) {
            selectedButton.classList.add('active');
        }
        $('#' + category).addClass('block');
    }

    $(document).ready(function () {
        initializeCategorySelection();
    });
</script>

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
