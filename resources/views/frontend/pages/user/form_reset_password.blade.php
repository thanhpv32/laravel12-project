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
                        @if (session('error'))
                          <div class="alert alert-danger alert-dismissible">
                              <button type="button" class="close" data-dismiss="alert"
                                  aria-hidden="true">&times;</button>
                              {{ session('error') }}
                          </div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert"
                                    aria-hidden="true">&times;</button>
                                {{ session('success') }}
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
                                <!-- Form đặt lại mật khẩu -->
                                <form action="{{ route('frontend.reset.password.post') }}" method="POST" class="form" id="resetPasswordForm">
                                    @csrf

                                    <h3 class="text-center mb-4">Đặt lại mật khẩu</h3>
                                    <input type="hidden" name="token" value="{{ $token }}">
                                    <div class="form-group">
                                        <label for="registerEmail">Email</label>
                                        <input type="email" class="form-control" id="registerEmail" name="email"
                                            required>
                                    </div>
                                    <div class="form-group">
                                        <label for="registerPassword">Mật khẩu</label>
                                        <input type="password" class="form-control" id="registerPassword" name="password"
                                            required>
                                    </div>
                                    <div class="form-group">
                                        <label for="confirmPassword">Nhập lại mật khẩu</label>
                                        <input type="password" class="form-control" id="confirmPassword" name="password_confirmation"
                                            placeholder="Nhập lại mật khẩu" pattern=".{6,}" title="Mật khẩu phải có ít nhất 6 ký tự">
                                    </div>
                                    <span id="passwordError" class="error" style="font-style: italic; color: red;"></span>
                                    <button type="submit" class="btn btn-success btn-block">Gửi</button>
                                    <p class="text-center mt-3">Đã có tài khoản? <a href="#"
                                            onclick="showForm('loginForm')">Đăng
                                            nhập ngay</a></p>
                                </form>
                            </div>

                            <div class="col-md-6 offset-md-3">
                                <h3 style="text-align: center;">Hoặc</h3>

                                <div class="login-form">
                                    <a href="{{ route('login.facebook') }}" class="login-facebook">
                                        <i class="fa-brands fa-facebook-f"></i>
                                        <span>Đăng nhập bằng Facebook</span>
                                    </a>

                                    <a href="{{ route('login.google') }}" class="login-google">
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
        document.getElementById('resetPasswordForm').addEventListener('submit', function(e) {
            
            var password = $('#registerPassword').val();
            var confirmPassword = $('#confirmPassword').val();
            var passwordError = $('#passwordError');
    
            if (password !== confirmPassword) {
                passwordError.text('Mật khẩu không hợp lệ!');
                e.preventDefault();
                return;
            } else {
                passwordError.text('');
            }
        })
    </script>
@endsection
