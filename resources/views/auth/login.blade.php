<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
  <base href="">
  <meta charset="utf-8" />
  <title>{{ config('app.name') }}</title>
  <meta name="description" content="Login page" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <!--begin::Fonts-->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
  <!--end::Fonts-->

  <link rel="stylesheet" href="{{ asset('css/main.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  <!--begin::Page Custom Styles(used by this page)-->
  <link href="{{ asset('metronic/css/pages/login/classic/login-6.css') }}" rel="stylesheet" type="text/css" />
  <!--end::Page Custom Styles-->

  <!--begin::Global Theme Styles(used by all pages)-->
  <link href="{{ asset('metronic/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('metronic/plugins/custom/prismjs/prismjs.bundle.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('metronic/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
  <!--end::Global Theme Styles-->

  <!--begin::Layout Themes(used by all pages)-->
  <link href="{{ asset('metronic/css/themes/layout/header/base/light.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('metronic/css/themes/layout/header/menu/light.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('metronic/css/themes/layout/brand/dark.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('metronic/css/themes/layout/aside/dark.css') }}" rel="stylesheet" type="text/css" />
  <!--end::Layout Themes-->

  <link rel="shortcut icon" href="{{ config('company.icon') }}" />

</head>
<!--end::Head-->

<!--begin::Body-->

<body id="kt_body"
    class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
    <div class="d-flex flex-column flex-root">
        <div class="login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-white">
            <div class="login-aside d-flex flex-column flex-row-auto" style="background-color: #F2C98A;">
                <div class="d-flex align-items-center p-10 px-15 pb-0 flex-column-auto flex-column pt-xxl-40 pt-15">
                    <a href="#" class="text-center mb-10">
                        <img src="images/logo/SD/CYSTEAM-official.png" class="max-h-100px">
                    </a>
                    <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="color: #986923; width: 350px">
                        YOUR OFFICE IN<br/>
                        ONE SYSTEM
                    </h3>
                </div>
                <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center" style="background-image: url('metronic/media/svg/illustrations/login-visual-1.svg')"></div>
            </div>
            <div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
                <div class="d-flex flex-column-fluid flex-center">
                    <div class="w-100 login-form login-signin d-flex flex-center">
                        <form  method="POST" action="{{ route('login') }}" class="w-lg-50 form fv-plugins-bootstrap fv-plugins-framework" novalidate="novalidate" id="kt_login_signin_form">
                            @csrf
                            <div class="w-100 pb-5 pt-lg-0 pt-5 line-height-sm">
                                <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg line-height-md mb-0" style="color: #986923;">{{ companyDetails('Name') }}</h3>
                            </div>
                            @if (session('status'))
                                <span class="label label-danger label-inline font-weight-bold mb-4">
                                    {{ session('status') }}
                                </span>
                            @endif
                            <x-jet-validation-errors/>
                            <div class="w-100 form-group fv-plugins-icon-container">
                                <label class="font-size-h6 font-weight-bolder text-dark">Email</label>
                                <input class="w-100 form-control form-control-solid h-auto py-6 px-6 rounded-lg" type="text" 
                                    name="email" :value="old('email')" placeholder="Enter email">
                            <div class="fv-plugins-message-container"></div></div>
                            <div class="form-group fv-plugins-icon-container">
                                <div class="d-flex justify-content-between mt-n5">
                                    <label class="font-size-h6 font-weight-bolder text-dark pt-5">Password</label>
                                </div>
                                <input class="form-control form-control-solid h-auto py-6 px-6 rounded-lg" 
                                    type="password" name="password" autocomplete="off" placeholder="Enter password">
                            <div class="fv-plugins-message-container"></div></div>
                            <div class="form-group d-flex flex-wrap justify-content-between align-items-center mt-5">
                                <div class="checkbox-inline">
                                <label class="checkbox checkbox-square checkbox-lg m-0 text-gray-500 font-weight-bold">
                                    <input type="checkbox" name="remember" />
                                    <span></span>
                                    <div class="text-lg">Remember me</div>
                                </label>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end pb-lg-0 pb-5">
                                <button class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3">Sign In</button>
                            </div>
                        <input type="hidden"><div></div></form>
                    </div>
                </div>
                <div class="d-flex justify-content-lg-start justify-content-center align-items-end py-7 py-lg-0">
                    <div class="text-dark-50 font-size-lg font-weight-bolder mr-10">
                        <span class="mr-1">{{ date('Y') }}©</span>
                        <a href="http://sprintydigital.com" target="_blank" class="text-dark-75 text-hover-primary">SprintyDigital</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
