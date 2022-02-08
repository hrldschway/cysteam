<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
  <base href="">
  <meta charset="utf-8" />
  <title>{{ env('APP_NAME') }}</title>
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

  <link rel="shortcut icon" href="{{ env("COMPANY_ICON") }}" />

</head>
<!--end::Head-->

<!--begin::Body-->

<body id="kt_body"
  class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">

  <!--begin::Main-->
  <div class="d-flex flex-column flex-root">
    <!--begin::Login-->
    <div class="login login-6 login-signin-on login-signin-on d-flex flex-column-fluid" id="kt_login">
      <div class="d-flex flex-column flex-lg-row flex-row-fluid text-center"
        style="background-image: url(metronic/media/bg/bg-3.jpg);">
        <!--begin:Aside-->
        <div class="d-flex w-100 flex-center p-15">
          <div class="login-wrapper">
            <!--begin:Aside Content-->
            <div class="text-dark-75">
              <a href="#">
                <img src="images/logo/SD/CYSTEAM - Logo 265x55.png" alt="" />
              </a>
            </div>
            <!--end:Aside Content-->
          </div>
        </div>
        <!--end:Aside-->

        <!--begin:Divider-->
        <div class="login-divider">
          <div></div>
        </div>
        <!--end:Divider-->

        <!--begin:Content-->
        <div class="d-flex w-100 flex-center p-15 position-relative overflow-hidden">
          <div class="login-wrapper p-5 rounded bg-success-o-10">
            <!--begin:Sign In Form-->
            <div class="login-signin">
              <div class="text-center mb-10 mb-lg-20">
                <h2 class="font-weight-bold">Sign In</h2>
                <p class="text-gray-500 font-weight-bold">Enter your email and password</p>
              </div>
                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                    </div>
                @endif
                <x-jet-validation-errors/>

                <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group py-2 m-0">
                    <input class="form-control h-auto border-0 px-0 placeholder-dark-75 bg-transparent" 
                        placeholder="Email" type="email" name="email" :value="old('email')" required autofocus />
                </div>

                <div class="form-group py-2 border-top m-0">
                    <input class="form-control h-auto border-0 px-0 placeholder-dark-75 bg-transparent" 
                        placeholder="Password" type="password" name="password" required autocomplete="current-password" />
                </div>

                <div class="form-group d-flex flex-wrap justify-content-between align-items-center mt-5">
                    <div class="checkbox-inline">
                      <label class="checkbox m-0 text-gray-500 font-weight-bold">
                        <input type="checkbox" name="remember" />
                        <span></span>
                        Remember me
                      </label>
                    </div>
                </div>

                <div class="flex items-center justify-center mt-4">
                    <button class="btn btn-primary btn-pill shadow-sm py-4 px-9 font-weight-bold">
                        Sign In
                    </button>
                </div>
                </form>
            </div>
            <!--end:Sign In Form-->
          </div>
        </div>
        <!--end:Content-->
      </div>
    </div>
    <!--end::Login-->
  </div>
  <!--end::Main-->

  <script>
    var HOST_URL = "https://preview.keenthemes.com/metronic/theme/html/tools/preview";
  </script>
</body>
<!--end::Body-->

</html>
