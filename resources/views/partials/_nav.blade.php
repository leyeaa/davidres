<nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
    <a href="/" class="navbar-brand p-0">
        <h1 class="m-0">
<!--                <i class="fa fa-user-tie me-2"></i>    -->
        <img src="{{asset('img/david_rex1.png')}}" style="max-height: 90px;" />
            DavidRex Tutor
        </h1>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="fa fa-bars"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0">
            <a href="/" class="nav-item nav-link 
            @if ($header=="Home")
                active 
            @endif
            ">Home</a>
            <a href="/about" class="nav-item nav-link 
            @if ($header=="About Me")
                active 
            @endif
            ">About</a>
            <a href="/tutoring-model" class="nav-item nav-link
            @if ($header=="Our Tutoring Model")
                active 
            @endif
            ">Training Models</a>
            <a href="/book-a-session" class="nav-item nav-link
            @if ($header=="Book a Session")
                active 
            @endif
            ">Book a Session</a>
            <a href="/testimonial" class="nav-item nav-link
            @if ($header=="Testimonial")
                active 
            @endif
            ">Testimonial</a>
            <a href="/contact-us" class="nav-item nav-link
            @if ($header=="Contact Us")
                active 
            @endif
            ">Contact</a>
        </div>
        {{-- <butaton type="button" class="btn text-primary ms-3" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fa fa-search"></i></butaton> --}}
    </div>
</nav>