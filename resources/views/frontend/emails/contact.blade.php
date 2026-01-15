@extends('frontend.layouts.email')

@section('content')
  <h1>Thông tin liên hệ từ website {{ url('') }}</h1>

  <p>Nội dung thử liên hệ: </p>

  <p>
    <strong>Họ tên</strong>: {{ $contact->name }}
  </p>
    <p>
    <strong>Điện thoại</strong>: {{ $contact->phone }}
  </p>
  <p>
    <strong>@lang('Email')</strong>: {{ $contact->email }}
  </p>
    <p>
    <strong>Dịch vụ</strong>: {{ $contact->subject }}
  </p>
  <p>
    <strong>Nội dung</strong>: {{ $contact->content }}
  </p>
@endsection
