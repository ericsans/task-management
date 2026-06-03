<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    data-layout="horizontal"
    data-topbar="light"
    data-sidebar="dark"
    data-sidebar-size="lg"
    data-sidebar-image="none"
    data-preloader="disable"
    data-theme="default"
    data-theme-colors="default"
    data-bs-theme="light"
    data-layout-width="fluid"
    data-layout-position="fixed"
    data-layout-style="default"
    data-body-image="none"
    data-sidebar-visibility="show"
>
    <head>
        <meta charset="utf-8" />
        <title>@yield('title')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="{{ URL::asset('images/favicon.ico')}}">
        <script src="{{ URL::asset('js/layout.js') }}"></script>
        <link href="{{ URL::asset('css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://code.jquery.com/ui/1.14.2/jquery-ui.js"></script>
    </head>
    <body>
        <div id="layout-wrapper">
            <div class="main-content">
                <div class="page-content">
                    <div class="container-fluid">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ URL::asset('libs/bootstrap/bootstrap.min.js') }}"></script>
    </body>
</html>
@yield('js-script')
