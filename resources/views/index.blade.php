<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="keywords" content="burger, makanan cepat saji, restoran, gvn burger" />
  <meta name="description" content="Sajian burger terbaik dengan bahan premium di GVN Burger." />
  <meta name="author" content="GVN Burger" />
  <link rel="shortcut icon" href="{{ asset('landing_page/images/favicon.png') }}" type="">

  <title>{{ env('APP_NAME', 'GVN Burger') }}</title>

  <link rel="stylesheet" type="text/css" href="{{ asset('landing_page/css/bootstrap.css') }}" />

  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <link href="{{ asset('landing_page/css/font-awesome.min.css') }}" rel="stylesheet" />

  <link href="{{ asset('landing_page/css/style.css') }}" rel="stylesheet" />
  <link href="{{ asset('landing_page/css/responsive.css') }}" rel="stylesheet" />

 <style>
   
    .bg-box .slider-bg-image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0; 
      transition: opacity 0.8s ease-in-out; 
      filter: brightness(0.4);
    }
    

    .bg-box .slider-bg-image.active {
      opacity: 1; 
    }
  </style>
</head>

<body>

  <div class="hero_area">
    
    <div class="bg-box">
        @foreach($sliders as $key => $slider)
            <img src="{{ asset('storage/' . $slider->image) }}" class="slider-bg-image {{ $key == 0 ? 'active' : '' }}" alt="Background Slider {{ $key }}">
        @endforeach
    </div>

    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="index.html">
            <span>GVN Burger</span>
          </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  mx-auto ">
              <li class="nav-item active">
                <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#menu">Menu</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/about">About</a>
              </li>

            </ul>
            <div class="user_option">
              <a href="" class="user_link">
                <i class="fa fa-user" aria-hidden="true"></i>
              </a>
              <a class="cart_link" href="#">
                <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;" xml:space="preserve">
                  <g><g><path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" /></g></g>
                  <g><g><path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4C457.728,97.71,450.56,86.958,439.296,84.91z" /></g></g>
                  <g><g><path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" /></g></g>
                </svg>
              </a>
              <form class="form-inline">
                <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit">
                  <i class="fa fa-search" aria-hidden="true"></i>
                </button>
              </form>
              <a href="" class="order_online">
                Order Online
              </a>
            </div>
          </div>
        </nav>
      </div>
    </header>
    <section class="slider_section ">
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          @foreach($sliders as $key => $slider)
          <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <div class="container">
              <div class="row">
                <div class="col-md-7 col-lg-6">
                  <div class="detail-box">
                    <h1>{{ $slider->title }}</h1>
                    <p>{{ $slider->description }}</p>
                    <div class="btn-box">
                      <a href="{{ $slider->button_link }}" class="btn1">{{ $slider->button_text }}</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>

        <div class="container">
          <ol class="carousel-indicators">
            @foreach($sliders as $key => $slider)
              <li data-target="#customCarousel1" data-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></li>
            @endforeach
          </ol>
        </div>
      </div>
    </section>
    </div>

  <section class="offer_section layout_padding-bottom">
    <div class="offer_container">
      <div class="container ">
        <div class="row">
        @foreach($offers as $offer)
        <div class="col-md-6">
            <div class="box">
            <div class="img-box">
                <img src="{{ asset('storage/' . $offer->image) }}" alt="{{ $offer->title }}">
            </div>
            <div class="detail-box">
                <h5>
                {{ $offer->title }}
                </h5>
                <h6>
                <span>{{ $offer->discount }}</span> Off
                </h6>
                <a href="#">
                Order Now
                <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;" xml:space="preserve">
                  <g><g><path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" /></g></g>
                </svg>
                </a>
            </div>
            </div>
        </div>
        @endforeach
        </div>
      </div>
    </div>
  </section>
  <section class="food_section layout_padding-bottom" id="menu">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Our Menu
        </h2>
      </div>

      <ul class="filters_menu">
        <li class="active" data-filter="*">All</li>
        @foreach($categories as $category)
        <li data-filter=".{{ $category->slug }}">
            {{ $category->name }}
        </li>
        @endforeach
      </ul>

      <div class="filters-content">
        <div class="row grid">
            @foreach($menus as $menu)
            <div class="col-sm-6 col-lg-4 all {{ $menu->category->slug }}">
            <div class="box">
                <div>
                <div class="img-box">
                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}">
                </div>
                <div class="detail-box">
                    <h5>
                    {{ $menu->name }}
                    </h5>
                    <p>
                    {{ $menu->description }}
                    </p>
                    <div class="options">
                    <h6>
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </h6>
                    <a href="https://wa.me/6281234567890?text=Halo,%20saya%20mau%20pesan%20{{ urlencode($menu->name) }}" target="_blank" style="background-color: #25D366; width: auto; padding: 5px 15px; border-radius: 20px;">
                        <i class="fa fa-whatsapp" style="color: white; font-size: 18px; margin-right: 5px;"></i> <span style="color:white; font-size:14px;">Pesan</span>
                    </a>
                    </div>
                </div>
                </div>
            </div>
            </div>
            @endforeach
        </div>
      </div>
      <div class="btn-box">
        <a href="">
          View More
        </a>
      </div>
    </div>
  </section>
  <section class="about_section layout_padding">
    <div class="container  ">
      <div class="row">
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="{{ asset('landing_page/images/about-img.png') }}" alt="About GVN Burger">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
                We Are GVN Burger
              </h2>
            </div>
            <p>
              Berawal dari kecintaan kami terhadap cita rasa otentik, GVN Burger hadir untuk menyajikan pengalaman makan burger yang berbeda. Kami hanya menggunakan bahan-bahan segar berkualitas tinggi, daging patty yang dipanggang sempurna, serta roti bun super lembut yang dipanggang setiap hari.
              <br><br>
              Setiap gigitan adalah perpaduan rasa yang diracik dengan penuh semangat. Kami percaya bahwa makanan cepat saji tidak harus mengorbankan kualitas. Rasakan bedanya di GVN Burger hari ini!
            </p>
            <a href="">
              Read More
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="book_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
          Book A Table
        </h2>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form_container">
            <form action="">
              <div>
                <input type="text" class="form-control" placeholder="Nama Lengkap" />
              </div>
              <div>
                <input type="text" class="form-control" placeholder="Nomor Telepon / WhatsApp" />
              </div>
              <div>
                <input type="email" class="form-control" placeholder="Email Anda" />
              </div>
              <div>
                <select class="form-control nice-select wide">
                  <option value="" disabled selected>
                    Berapa Orang?
                  </option>
                  <option value="">1 - 2 Orang</option>
                  <option value="">3 - 4 Orang</option>
                  <option value="">5 - 6 Orang</option>
                  <option value="">Lebih dari 6 Orang</option>
                </select>
              </div>
              <div>
                <input type="date" class="form-control">
              </div>
              <div class="btn_box">
                <button>
                  Konfirmasi Reservasi
                </button>
              </div>
            </form>
          </div>
        </div>
       <div class="col-md-6">
        <div class="map_container">
            <div id="googleMap">
            <iframe 
                src="https://maps.google.com/maps?q=Monumen%20Nasional%20Jakarta&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                width="100%" 
                height="100%" 
                style="border:0; border-radius: 5px;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
            </div>
        </div>
        </div>
      </div>
    </div>
  </section>
  <section class="client_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container heading_center psudo_white_primary mb_45">
        <h2>
          Apa Kata Pelanggan Kami
        </h2>
      </div>
      <div class="carousel-wrap row ">
        <div class="owl-carousel client_owl-carousel">
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <p>
                  "Rasa burgernya benar-benar juara! Dagingnya juicy banget dan rotinya super empuk. Saus rahasianya bikin nagih. Fix bakal jadi tempat nongkrong favorit baru buat akhir pekan!"
                </p>
                <h6>
                  Budi Santoso
                </h6>
                <p>
                  Local Guide
                </p>
              </div>
              <div class="img-box">
                <img src="{{ asset('landing_page/images/client2.jpg') }}" alt="" class="box-img">
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <p>
                  "Tempatnya cozy, pelayanannya cepat dan ramah. Menu kentang gorengnya juga renyah sempurna. Sangat direkomendasikan buat makan siang bareng teman kantor."
                </p>
                <h6>
                  Siti Aminah
                </h6>
                <p>
                  Food Blogger
                </p>
              </div>
              <div class="img-box">
                <img src="{{ asset('landing_page/images/client1.jpg') }}" alt="" class="box-img">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <footer class="footer_section">
    <div class="container">
      <div class="row">
        <div class="col-md-4 footer-col">
          <div class="footer_contact">
            <h4>
              Hubungi Kami
            </h4>
            <div class="contact_link_box">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>
                  Jl. Kuliner Raya No. 123, Jakarta
                </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>
                  +62 812-3456-7890
                </span>
              </a>
              <a href="">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span>
                  halo@gvnburger.com
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <div class="footer_detail">
            <a href="" class="footer-logo">
              GVN Burger
            </a>
            <p>
              Menyajikan burger premium dengan bahan segar pilihan untuk memuaskan selera Anda. Kami bangga menjadi bagian dari momen bersantap terbaik Anda.
            </p>
            <div class="footer_social">
              <a href="">
                <i class="fa fa-facebook" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-twitter" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-instagram" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <h4>
            Jam Operasional
          </h4>
          <p>
            Setiap Hari
          </p>
          <p>
            10.00 Pagi - 10.00 Malam
          </p>
        </div>
      </div>
      <div class="footer-info">
        <p>
          &copy; <span id="displayYear"></span> Hak Cipta Dilindungi Oleh GVN Burger.<br><br>
        </p>
      </div>
    </div>
  </footer>
  <script src="{{ asset('landing_page/js/jquery-3.4.1.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <script src="{{ asset('landing_page/js/bootstrap.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <script src="{{ asset('landing_page/js/custom.js') }}"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY_HERE&callback=myMap"></script>

  <script>
    $(document).ready(function() {
      $('#customCarousel1').on('slide.bs.carousel', function (e) {
        var nextSlideIndex = e.to;
        $('.slider-bg-image').removeClass('active');
        $('.slider-bg-image').eq(nextSlideIndex).addClass('active');
      });
    });
  </script>
</body>
</body>

</html>