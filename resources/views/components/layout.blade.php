<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{$header}} :: DavidRex Tutoring - Expert Tutor Online and In-Person</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="DavidRex Tutoring, Online Tutor, Biochemistry, Metabolic Pathways, Chemical Structures, Molecular Biology, Signal Transduction, Enzyme Kinetics" name="keywords">
    <meta content="DavidRex Tutoring, Online Tutor, Biochemistry, Metabolic Pathways, Chemical Structures, Molecular Biology, Signal Transduction, Enzyme Kinetics" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        .text-red-500{
            color: #FF0000;
        }
        li {padding-left: 1ch;}
        /* ✷ ✲✸✷❈❄❂❈ */
        .first li::marker{
            content: "⇒";
            color:white;
            font-size: 20px;
        }

        .second li::marker{
            content: "❈";
            color:#091E3E;
            font-size: 20px;
        }
    </style>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
    
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    @include('partials._top-bar')
    <!-- Topbar End -->
    
    <div class="container-fluid position-relative p-0">
        @include('partials._nav')
        @if ($header=="Home")
            @include('partials._home-slider')
        @else
            <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
                <div class="row py-5">
                    <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-4 text-white animated zoomIn">{{$header}}</h1>
                        <a href="/" class="h5 text-white">Home</a>
                        <i class="far fa-circle text-white px-2"></i>
                        <a href="" class="h5 text-white">{{$header}}</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
    {{$slot}}

    <!-- Footer Start -->
    @include('partials._footer')
    <!-- Footer End -->
    <x-flash-message />

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>