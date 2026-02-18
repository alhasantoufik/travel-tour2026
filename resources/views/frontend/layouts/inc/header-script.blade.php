   <!-- Place favicon.ico in the root directory -->
   <link rel="shortcut icon" type="frontend/image/x-icon" href="frontend/images/favicon.ico">


   <!-- All css files are included here. -->
   <!-- Bootstrap fremwork main css -->
   <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
   <!-- This core.css file contents all plugings css file. -->
   <link rel="stylesheet" href="{{ asset('frontend/css/core.css') }}">
   <!-- Template shortcodes/elements style -->
   <link rel="stylesheet" href="{{ asset('frontend/css/shortcode/shortcodes.css') }}">
   <!-- Template main style -->
   <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">
   <!-- Responsive css -->
   <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
   <!-- User style -->
   <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}">

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
   <!-- Modernizr JS -->
   <script src="{{ asset('frontend/js/vendor/modernizr-2.8.3.min.js') }}"></script>

   {!! Toastr::message() !!}
