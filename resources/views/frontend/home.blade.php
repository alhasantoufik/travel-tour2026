<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', $website_setting->title ?? 'Nex Gen')</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @include('frontend.layouts.inc.header-script')
</head>

<body>
    @include('frontend.layouts.inc.header')

    @yield('content')

    @include('frontend.layouts.inc.bottom-script')
    @include('frontend.layouts.inc.footer')
</body>

</html>