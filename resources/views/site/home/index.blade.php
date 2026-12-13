<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> &mdash; Sgschool</title>
  <meta name="description" content="Free Bootstrap Theme by uicookies.com">
  <meta name="keywords"
    content="free website templates, free bootstrap themes, free template, free bootstrap, free website template">

  <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,500,700|Open+Sans" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('site/css/vendor/bootstrap.min.css')}}">
  <link rel="stylesheet" href=" {{ asset('site/css/style.min.css')}}">
  <link rel="stylesheet" href="{{ asset('site/css/icomoon.css')}}">
  <link rel="stylesheet" href="{{ asset('site/css/template-bs5.css')}}">
  <link rel="stylesheet" href="{{ asset('site/css/custom.css')}}">
  <link href="{{ asset('site/css/enlight-modern.css')}}" rel="stylesheet">
</head>

<body>

  <div class="probootstrap-search" id="probootstrap-search">
    <a href="#" class="probootstrap-close js-probootstrap-close"><i class="icon-cross"></i></a>
    <form action="#">
      <input type="search" name="s" id="search" placeholder="Search a keyword and hit enter...">
    </form>
  </div>

  <div class="probootstrap-page-wrapper">
    <!-- Fixed navbar -->

    <div class="probootstrap-header-top">
      <div class="container">
        <div class="row">
          <div class="col-lg-9 col-md-9 col-sm-9 probootstrap-top-quick-contact-info">
            <span><i class="icon-location2"></i>Brooklyn, NY 10036, United States</span>
            <span><i class="icon-phone2"></i>+1-123-456-7890</span>
            <span><i class="icon-mail"></i>info@uicookies.com</span>
          </div>
          <div class="col-lg-3 col-md-3 col-sm-3 probootstrap-top-social">
            <ul>
              <li><a href="#"><i class="icon-twitter"></i></a></li>
              <li><a href="#"><i class="icon-facebook2"></i></a></li>
              <li><a href="#"><i class="icon-instagram2"></i></a></li>
              <li><a href="#"><i class="icon-youtube"></i></a></li>
              <li><a href="#" class="probootstrap-search-icon js-probootstrap-search"><i class="icon-search"></i></a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <nav class="navbar navbar-expand-md probootstrap-navbar">
      <div class="container">
        <a class="navbar-brand" href="index.html" title="uiCookies:Enlight">Enlight</a>
        <button type="button" class="navbar-toggler navbar-toggle collapsed" data-bs-toggle="collapse"
          data-bs-target="#navbar-collapse" aria-expanded="false" aria-controls="navbar-collapse"
          aria-label="Toggle navigation">
          <span class="visually-hidden">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>

        <div id="navbar-collapse" class="navbar-collapse collapse">
          <ul class="nav navbar-nav ms-auto">
            <li class="active"><a href="index.html">Home</a></li>
            <li><a href="courses.html">Courses</a></li>
            <li><a href="teachers.html">Teachers</a></li>
            <li><a href="events.html">Events</a></li>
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
            <li><a href="contact.html">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <section class="flexslider">
      <ul class="slides">
        <li style="background-image: url('{{ asset('site/img/slider_1.jpg')}}')" class="overlay">
          <div class="container">
            <div class="row">
              <div class="col-md-8 offset-md-2">
                <div class="probootstrap-slider-text text-center">
                  <h1 class="probootstrap-heading probootstrap-animate">Your Bright Future is Our Mission</h1>
                </div>
              </div>
            </div>
          </div>
        </li>
        <li style="background-image: url('{{ asset('site/img/slider_2.jpg') }}')" class="overlay">
          <div class="container">
            <div class="row">
              <div class="col-md-8 offset-md-2">
                <div class="probootstrap-slider-text text-center">
                  <h1 class="probootstrap-heading probootstrap-animate">Education is Life</h1>
                </div>
              </div>
            </div>
          </div>

        </li>
        <li style="background-image: url('{{ asset('site/img/slider_3.jpg')}}')" class="overlay">
          <div class="container">
            <div class="row">
              <div class="col-md-8 offset-md-2">
                <div class="probootstrap-slider-text text-center">
                  <h1 class="probootstrap-heading probootstrap-animate">Helping Each of Our Students Fulfill the
                    Potential</h1>
                </div>
              </div>
            </div>
          </div>
        </li>
      </ul>
    </section>

    <section class="probootstrap-section probootstrap-section-colored">
      <div class="container">
        <div class="row">
          <div class="col-md-12 text-start section-heading probootstrap-animate">
            <h2>Welcome to School of Excellence</h2>
          </div>
        </div>
      </div>
    </section>

    <section class="probootstrap-section">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="probootstrap-flex-block">
              <div class="probootstrap-text probootstrap-animate">
                <h3>About School</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis explicabo veniam labore ratione illo
                  vero voluptate a deserunt incidunt odio aliquam commodi blanditiis voluptas error non rerum temporibus
                  optio accusantium!</p>
                <p><a href="#" class="btn btn-primary">Learn More</a></p>
              </div>
              <div class="probootstrap-image probootstrap-animate"
                style="background-image: url('{{ asset('site/img/slider_3.jpg')}}')">
                <a href="https://vimeo.com/45830194" class="btn-video popup-vimeo"><i class="icon-play3"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="probootstrap-section" id="probootstrap-counter">
      <div class="container">

        <div class="row">
          <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">
            <div class="probootstrap-counter-wrap">
              <div class="probootstrap-icon">
                <i class="icon-users2"></i>
              </div>
              <div class="probootstrap-text">
                <span class="probootstrap-counter">
                  <span class="js-counter" data-from="0" data-to="20203" data-speed="5000"
                    data-refresh-interval="50">1</span>
                </span>
                <span class="probootstrap-counter-label">Students Enrolled</span>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">
            <div class="probootstrap-counter-wrap">
              <div class="probootstrap-icon">
                <i class="icon-user-tie"></i>
              </div>
              <div class="probootstrap-text">
                <span class="probootstrap-counter">
                  <span class="js-counter" data-from="0" data-to="139" data-speed="5000"
                    data-refresh-interval="50">1</span>
                </span>
                <span class="probootstrap-counter-label">Certified Teachers</span>
              </div>
            </div>
          </div>
          <div class="clearfix visible-sm-block d-block d-sm-none-block"></div>
          <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">
            <div class="probootstrap-counter-wrap">
              <div class="probootstrap-icon">
                <i class="icon-library"></i>
              </div>
              <div class="probootstrap-text">
                <span class="probootstrap-counter">
                  <span class="js-counter" data-from="0" data-to="99" data-speed="5000"
                    data-refresh-interval="50">1</span>%
                </span>
                <span class="probootstrap-counter-label">Passing to Universities</span>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">

            <div class="probootstrap-counter-wrap">
              <div class="probootstrap-icon">
                <i class="icon-smile2"></i>
              </div>
              <div class="probootstrap-text">
                <span class="probootstrap-counter">
                  <span class="js-counter" data-from="0" data-to="100" data-speed="5000"
                    data-refresh-interval="50">1</span>%
                </span>
                <span class="probootstrap-counter-label">Parents Satisfaction</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    @include('layouts._site.footer')

  </div>
  <!-- END wrapper -->

  <script src="{{ asset('site/js/vendor/bootstrap.bundle.min.js')}}"></script>
  <script src="{{ asset('site/js/custom.js')}}"></script>

</body>

</html>