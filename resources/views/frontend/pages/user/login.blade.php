@extends('frontend.layouts.default')

@section('content')
    <section id="content">

        <div class="breadcrumb full-width">
            <div class="background-breadcrumb"></div>
            <div class="background">
                <div class="shadow"></div>
                <div class="pattern">
                    <div class="container">
                        <div class="clearfix">
                            <ul class="breadcrumb" itemscope="" itemtype="http://data-vocabulary.org/Breadcrumb">
                                <li class="item"><a itemprop="url" title="Trang chủ"
                                        href="{{ route('frontend.home') }}"><span itemprop="title">Trang chủ</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="main-content full-width inner-page">
            <div class="background-content"></div>
            <div class="background">
                <div class="shadow"></div>
                <div class="pattern">
                    <div class="container">
                        @if (session('errorMessage'))
                          <div class="alert alert-danger alert-dismissible">
                              <button type="button" class="close" data-dismiss="alert"
                                  aria-hidden="true">&times;</button>
                              {{ session('errorMessage') }}
                          </div>
                        @endif
                        @if (session('successMessage'))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert"
                                    aria-hidden="true">&times;</button>
                                {{ session('successMessage') }}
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

                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <!-- Form Đăng nhập -->
                                <form action="{{ route('frontend.login.post') }}" method="POST" id="loginForm" class="form ">
                                    @csrf

                                    <h3 class="text-center mb-4">Đăng nhập</h3>
                                    <div class="form-group">
                                        <label for="loginEmail">Email/ Số điện thoại</label>
                                        <input type="text" class="form-control" id="loginEmail" name="email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="loginPassword">Mật khẩu</label>
                                        <input type="password" class="form-control" id="loginPassword" name="password"
                                            required>
                                    </div>
                                    <a href="#" class="pull-right" id="showForgotForm"
                                        onclick="showForm('forgotForm')">Quên mật khẩu?</a>
                                    <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
                                    <p class="text-center mt-3">Chưa có tài khoản? 
                                        <a href="#" onclick="showForm('registerForm')">Đăng ký ngay</a></p>
                                </form>

                                <!-- Form Đăng ký -->
                                <form action="{{ route('frontend.register.post') }}" method="POST"
                                    id="registerForm" class="form hidden">
                                    @csrf

                                    <h3 class="text-center mb-4">Đăng ký</h3>
                                    <div class="form-group">
                                        <label for="registerName">Họ và tên</label>
                                        <input type="text" class="form-control" id="registerName" name="name"
                                            required>
                                    </div>
									
                                    <div class="form-group">
                                        <label for="registerEmail">Email</label>
                                        <input type="email" class="form-control" id="registerEmail" name="email"
                                            required>
                                    </div>
									
									<div class="form-group">
                                        <label for="registerEmail">Số điện thoại (username)</label>
                                        <input type="phone" class="form-control" id="registerPhone" name="phone"
                                            required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="registerPassword">Mật khẩu</label>
                                        <input type="password" class="form-control" id="registerPassword" name="password"
                                            required>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-block">Đăng ký</button>
                                    <p class="text-center mt-3">Đã có tài khoản? 
                                        <a href="#" onclick="showForm('loginForm')">Đăng nhập ngay</a></p>
                                </form>

                                <!-- Form Quên mật khẩu-->
                                <form action="{{ route('frontend.send.email.password') }}" method="POST"
                                    id="forgotForm" class="form hidden">
                                    @csrf

                                    <h3 class="text-center mb-4">Quên mật khẩu</h3>
                                    {{--
									<div class="form-group">
                                        <label for="registerName">Username</label>
                                        <input type="text" class="form-control" name="username" required>
                                    </div>
									--}}
                                    <div class="form-group">
                                        <label for="registerEmail">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-block">Gửi</button>
                                    <p class="pull-left mt-3">Đã có tài khoản? <a href="#" onclick="showForm('loginForm')">Đăng
                                        nhập ngay</a></p>
                                    <p class="pull-right mt-3 ">Chưa có tài khoản? 
                                        <a href="#" onclick="showForm('registerForm')">Đăng ký ngay</a></p>
                                </form>
                            </div>

                            <div class="col-md-6 offset-md-3">
                                <h3 style="text-align: center;">Hoặc</h3>

                                <div class="login-form">
                                    <a href="{{ route('login.facebook') }}?redirect={{ urlencode(url()->full()) }}" class="login-facebook">
                                        <i class="fa-brands fa-facebook-f"></i>
                                        <span>Đăng nhập bằng Facebook</span>
                                    </a>

                                    <a href="{{ route('login.google') }}?redirect={{ urlencode(url()->full()) }}" class="login-google">
                                        <i class="fa-brands fa-google"></i>
                                        <span>Đăng nhập bằng Google</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <style>
        .btn:hover {
            opacity: 0.8 !important;
            background-color: #2368CF !important;
        }

        .login-form {
            flex-direction: column;
            display: flex;
        }

        .login-facebook,
        .login-google {
            padding: 10px 10px;
            border-radius: 30px;
            text-align: center;
            font-size: 18px;
            color: #fff;
        }

        .login-facebook:hover,
        .login-google:hover {
            cursor: pointer;
            color: #000;
        }

        .login-facebook {
            background-color: blue;
            margin: 20px;
        }

        .login-google {
            background-color: chocolate;
            margin: 0 20px;
        }

        .form.hidden {
            display: none;
        }

        .form.active {
            display: block;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Show login form
            showForm('loginForm');
        });

        function showForm(formId) {
            // Hide all forms
            var forms = document.querySelectorAll('.form');
            forms.forEach(function(form) {
                form.classList.remove('active');
                form.classList.add('hidden');
            });

            // Show the selected form
            var formToShow = document.getElementById(formId);
            if (formToShow) {
                formToShow.classList.remove('hidden');
                formToShow.classList.add('active');
            }
        }
    </script>
@endsection
