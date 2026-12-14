<div class="probootstrap-header-top">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-9 probootstrap-top-quick-contact-info">
                <span><i class="icon-location2"></i>Maianga, Rua Rui Mingas</span>
                <span><i class="icon-phone2"></i>+244 935 555 500</span>
                <span><i class="icon-mail"></i>info@sgschool.com</span>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3 probootstrap-top-social">
                <ul>
                    <li><a href="#"><i class="icon-twitter"></i></a></li>
                    <li><a href="#"><i class="icon-facebook2"></i></a></li>
                    <li><a href="#"><i class="icon-instagram2"></i></a></li>
                    <li><a href="#"><i class="icon-youtube"></i></a></li>
                    <li><a href="#" class="probootstrap-search-icon js-probootstrap-search"><i
                                class="icon-search"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-md probootstrap-navbar">
    <div class="container">

        <a href="{{ route('homePage') }}" class="sgschool-logo">
            <i class="icon-graduation-cap"></i>
            <span>SG<span class="school-text">SCHOOL</span></span>
        </a>

        <button type="button" class="navbar-toggler navbar-toggle collapsed" data-bs-toggle="collapse"
            data-bs-target="#navbar-collapse" aria-expanded="false" aria-controls="navbar-collapse"
            aria-label="Toggle navigation">
        </button>

        <div id="navbar-collapse" class="navbar-collapse collapse">
            <ul class="nav navbar-nav ms-auto align-items-center">

                {{-- <li class="active"><a href="{{ route('homePage')}}">Home</a></li> --}}

                <li>
                    <a href="{{ route('enrollmentsWeb.create') }}" class="btn btn-primary btn-inscricao">Inscrição</a>
                </li>

                <li>
                    <a href="{{ route('checkout') }}">Consultar Inscrição</a>
                </li>

                {{-- <li><a href="events.html">Events</a></li>
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="dropdown-toggle">Pages</a>
                    <ul class="dropdown-menu">
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="courses.html">Courses</a></li>
                        <li><a href="course-single.html">Course Single</a></li>
                        <li><a href="gallery.html">Gallery</a></li>
                        <li class="dropdown-submenu dropdown">
                            <a href="#" data-bs-toggle="dropdown" class="dropdown-toggle"><span>Sub Menu</span></a>
                            <ul class="dropdown-menu">
                                <li><a href="#">Second Level Menu</a></li>
                                <li><a href="#">Second Level Menu</a></li>
                                <li><a href="#">Second Level Menu</a></li>
                                <li><a href="#">Second Level Menu</a></li>
                            </ul>
                        </li>
                        <li><a href="news.html">News</a></li>
                    </ul>
                </li>
                <li><a href="contact.html">Contact</a></li> --}}

            </ul>
        </div>
    </div>
</nav>