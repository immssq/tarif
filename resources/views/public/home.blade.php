<!DOCTYPE html>
<html lang="id">
<!--Start of Tawk.to Script-->
<!-- <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/5e2e5eef8e78b86ed8ab316d/default';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
    </script> -->
<!--End of Tawk.to Script-->



<head>
  <!-- Required meta tags -->
  <meta name="google-site-verification" content="WZ-YbIAfunWTzaS0vhMTp6QZjjSk3DybnPJiwjtoplE" />
  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src =
        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-NTKVDFJN');
  </script>
  <!-- End Google Tag Manager -->
  <meta name="facebook-domain-verification" content="wclwqcp8gkm88xhwd640dwljlgvqto" />
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="{{asset('/css/style.css')}}">
  <script src="https://code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

  <title>{{config('app.name')}}</title>


</head>

<body>
  <!-- Start of Qontak Webchat Script -->
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NTKVDFJN"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <script>
    const qchatInit = document.createElement('script');
    qchatInit.src = "https://webchat.qontak.com/qchatInitialize.js";
    const qchatWidget = document.createElement('script');
    qchatWidget.src = "https://webchat.qontak.com/js/app.js";
    document.head.prepend(qchatInit);
    document.head.prepend(qchatWidget);
    qchatInit.onload = function() {
      qchatInitialize({
        id: '064565df-036e-41ce-9bf5-3b664c1c3dc9',
        code: 'iWXWBGZStORc_39esprdYQ'
      })
    };
  </script>
  <!-- End of Qontak Webchat Script -->


  <!-- Accesibility Site -->
  <script src="https://website-widgets.pages.dev/dist/sienna.min.js" defer></script>
  <!-- End of Accesibility Site -->

<!-- Maklumat Pelayanan -->

  <!-- <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModal" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content bg">
        <div class="modal-header">
          <h1 class="modal-title" id="exampleModalLabel" style="margin: 0 auto; font-size:60px;"><b><u>Maklumat Pelayanan</u></b></h1>
        </div>
        <div class="modal-body">
          <h4 style="font-family:roboto;">
            <ul>
              <li>Sanggup menyelenggarakan pelayanan sesuai standar pelayanan yang telah ditetapkan.</li>
              <li>Memberikan pelayanan sesuai dengan kewajiban dan akan melakukan perbaikan secara terus menerus.</li>
              <li>Siap menerima sanksi, dan/ atau kompensasi apabila pelayanan yang diberikan tidak sesuai standar.</li>
            </ul>
            <br>
            <button type="button" style="margin-left:100px" class="btn btn-primary cntr" data-dismiss="modal"><b>Lanjutkan</b> <i class="fas fa-check-circle"></i></button>

            <img align="center" src="{{asset('/img/ino.png')}}" id="logo-ino" />
            <br>
          </h4>
        </div>
      </div>
    </div>
  </div> -->



  <!--Header-->
  <header>
    <div class="container">
      <div class="header-top">
        <div class="search-box">
          <form action="{{url('/search')}}" method="GET">
            <div class="input-group mb-3 custom-search-box">
              <input type="text" name="q" class="form-control" placeholder="Search..." aria-label="Recipient's username" aria-describedby="basic-addon2">
              <div class="input-group-append">
                <button class="btn btn-outline-success" type="submit"><i class="fas fa-search"></i></button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="languages">
        <div id=""></div>
        <a href="#googtrans(id|id)" class="lang-id lang-select" data-lang="id"><img src="{{asset('/img/indo.png')}}" /></a>
        <a href="#googtrans(id|en)" class="lang-en lang-select " data-lang="en"><img src="{{asset('/img/uk.png')}}" /></a>
      </div>
      <div class="header-bottom">
        <a href="{{url('/')}}"><img src="{{asset('/img/zonaintegritas.png')}}" id="logo-zonaintegritas" /></a>
        <a href="{{url('/')}}"><img src="{{asset('/img/blu_speed.png')}}" id="logo-zonaintegritas" height="80"></a>
        <a href="{{url('/')}}"><img src="{{asset('/img/bisby.png')}}" id="logo-baristand" /></a>
        <a href="http://kemenperin.go.id"><img src="{{asset('/img/kemen.png')}}" id="logo-kemenperin" /></a>

      </div>
    </div>
  </header>
  <!-- end header -->

  <!-- navbar start -->
  <?php echo $navbar; ?>
  <!-- navbar end -->

  <!-- main container -->
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12 col-lg-8">
        <div class="row">
          <div class="col-md-12">
            <div id="carouselExampleControls" class="carousel slide custom-carousel" data-ride="carousel">
              <div class="carousel-inner">

                @foreach($promotions as $i => $promotion)
                <div class="carousel-item {{($i == 0) ? 'active' : ''}}">
                  <img class="d-block w-100" src="{{url('/uploaded_images/promotions/'.$promotion->promo_img)}}" alt="First slide">
                  <a href="{{url('/promo/'.$promotion->id)}}">
                    <div class="carousel-caption" style="background-color:rgba(0,0,0,0.8);padding:0.5rem;">
                      <h5>{{$promotion->promo_title}}</h5>
                      <p>{{$promotion->promo_short_desc}}</p>
                    </div>
                  </a>

                </div>
                @endforeach
                <!-- <div class="carousel-item">
                  <img class="d-block w-100" src="img/blog1.jpg" alt="Second slide">
                  <div class="carousel-caption">
                      <h5>Making Indonesia 4.0: Strategi RI Masuki Revolusi Industri Ke-4</h5>
                      <p>...</p>
                    </div>
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="img/blog1.jpg" alt="Third slide">
                    <div class="carousel-caption">
                      <h5>Making Indonesia 4.0: Strategi RI Masuki Revolusi Industri Ke-4</h5>
                      <p>...</p>
                    </div>
                </div> -->
              </div>
              <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="" aria-hidden="true"></span>
                <i class="fas fa-arrow-alt-circle-left fa-3x" style="color: black"><span class="sr-only">Previous</span></i>
              </a>
              <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="" aria-hidden="true"></span>
                <i class="fas fa-arrow-alt-circle-right fa-3x" style="color: black"><span class="sr-only">Next</span></i>
              </a>
            </div>
          </div>
        </div>
        <div class="row pt-3">
          <div class="title-line">
            <div class="text">
              <h4><b>BSPJI Surabaya News</b></h4>
            </div>
            <div class="lines">
              <hr class="line-1" />
              <hr class="line-2" />
            </div>
          </div>
        </div>
        <div class="row">
          @foreach($news as $i => $new)
          <div class="col-md-12">
            <div class="newscard-box">
              <div class="newscard-img">
                <a href="{{url('/news/'.$new->id)}}"><img src="{{url('/uploaded_images/news/'.$new->news_img)}}"></a>
              </div>
              <div class="newscard-content">
                <a href="{{url('/news/'.$new->id)}}">
                  <h5 class="newscard-title"><b>{{$new->news_title}}</b></h5>
                </a>
                <p class="newscard-desc">
                <h6>date posted {{$new->news_string_date}}<br></h6>
                {!! substr(strip_tags($new->news_content), 0,280)!!}<a href="{{url('/news/'.$new->id)}}">...<i class="fas fa-angle-double-right"></i></a>
                </p>
              </div>
            </div>
          </div>
          @endforeach
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            <div class="news-others">
              <a href="{{url('/news')}}">Baca Berita Lainnya&nbsp;<i class="fas fa-angle-double-right"></i></a>
            </div>

          </div>

        </div>

      </div>

      <div class="col-md-12 col-sm-12 col-xs-12 col-lg-4">

        <div class="row pt-2">
          <div class="title-line">
            <div class="text">
              <h4><b>BSPJI Surabaya Apps</b></h5>
            </div>
            <div class="lines">
              <hr class="line-1" />
              <hr class="line-2" />
            </div>
          </div>
        </div>

        <div class="row">

          @foreach($apps as $i => $app)
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12 mt-2">
            <a href="{{$app->url}}" style="text-decoration:none; color:inherit;" target="_blank">
              <div class="appcard-box" style="margin-top:0;">
                <div class="appcard-img">
                  <img src="{{url('/uploaded_images/apps/'.$app->logo)}}" />
                </div>
                <div class="appcard-content">
                  <h6><b>{{$app->app_name}}</b></h6>
                  <p>{{$app->app_desc}}</p>
                </div>
              </div>
            </a>
          </div>
          @endforeach

        </div>



        <!-- penambahan untuk Gambar IKM
 
        <div class="row pt-3">
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            <div class="title-line">
              <div class="text">
                <h4><b>Indeks Kepuasan Masyarakat</b></h4>
              </div>
              <div class="lines">
                <hr class="line-1" />
                <hr class="line-2" />
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            <img src="http://bspjisurabaya.kemenperin.go.id/uploaded_images/downloadimage/ikm-ipak-2022.png" width="100%" height="100%" frameborder="0">

          </div>

        </div> -->






        <div class="row pt-3">
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            <div class="title-line">
              <div class="text">
                <h4><b>Youtube</b></h4>
              </div>
              <div class="lines">
                <hr class="line-1" />
                <hr class="line-2" />
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            <iframe width="100%" height="250" src="https://www.youtube.com/embed/5cms2anAFik?si=kRkPDUbWZQkcrg2d" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            <iframe width="100%" height="250" src="https://www.youtube.com/embed/etydjvLRe9Y?si=N_Hq3s6nuDMCzrZn" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
          </div>
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            <iframe width="100%" height="250" src="https://www.youtube.com/embed/JFd8b9PI5EQ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
          </div>
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            <iframe width="100%" height="250" src="https://www.youtube.com/embed/logzbX-8c3k" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            </div>
            <div class="row pt-1">
              <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                <div class="title-line">
                  <div class="text">
                    <h4><b>Facebook</b></h4>
                  </div>
                  <div class="lines">
                    <hr class="line-1" />
                    <hr class="line-2" />
                  </div>
                </div>
              </div>
            </div>

            <div id="fb-root">

            </div>
            <script async defer crossorigin="anonymous" src="https://connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v13.0" nonce="XK9r8GKk">

            </script>

            <div class="fb-page" data-tabs="timeline,messages" data-href="https://www.facebook.com/bspjisurabaya" data-width="380" data-hide-cover="false"></div>

            <div class="row pt-1">
              <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                <div class="title-line">
                  <div class="text">
                    <h4><b>Lokasi</b></h4>
                  </div>
                  <div class="lines">
                    <hr class="line-1" />
                    <hr class="line-2" />
                  </div>
                </div>
              </div>
            </div>

            <div class="row pt-1">
              <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2387.3237969013076!2d112.75911906618435!3d-7.306397284362777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fba6bdd17477%3A0xe869fe9454ad6517!2sBalai+Riset+Dan+Standarisasi+Industri!5e0!3m2!1sid!2sid!4v1532921272508" width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
              </div>
            </div>

            <div class="row pt-1">
              <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                <div class="tab-box">
                  <div class="menus">
                    <div class="menu-1" id="menu-1">
                      <div class="label label-active">Sering dikunjungi</div>
                    </div>
                    <div class="menu-2" id="menu-2">
                      <div class="label ">Terbaru</div>
                    </div>
                  </div>

                  <div class="contents">
                    <div class="content-1">

                      @foreach($topnews as $i => $ln)
                      <div class="content-li">
                        <div class="number-cont">
                          <div class="number-circle">{{$i+1}}</div>
                        </div>
                        <a href="{{url('/news/'.$ln->id)}}">
                          <div class="title-cont">
                            <p>{{$ln->news_title}}</p>
                        </a>
                      </div>
                    </div>

                    @endforeach

                  </div>

                  <div class="content-2" style="display:none;">

                    @foreach($latestnews as $i => $ln)
                    <div class="content-li">
                      <div class="number-cont">
                        <div class="number-circle">{{$i+1}}</div>
                      </div>
                      <a href="{{url('/news/'.$ln->id)}}">
                        <div class="title-cont">
                          <p>{{$ln->news_title}}</p>
                      </a>
                    </div>
                  </div>

                  @endforeach

                </div>
              </div>
            </div>

            <div class="row pt-1">
              <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                <div class="title-line">
                  <div class="text">
                    <h4><b>Visitor Statistic</b></h4>
                  </div>
                  <div class="lines">
                    <hr class="line-1" />
                    <hr class="line-2" />
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                <!-- Default Statcounter code for Baristand Website https://baristandsurabaya.kemenperin.go.id/ -->
                <script type="text/javascript">
                  var sc_project = 12186589;
                  var sc_invisible = 0;
                  var sc_security = "2f2c0e8c";
                  var sc_https = 1;
                  var scJsHost = "https://";
                  document.write("<sc" + "ript type='text/javascript' src='" +
                    scJsHost +
                    "statcounter.com/counter/counter.js'></" + "script>");
                </script>
                <noscript>
                  <div class="statcounter"><a title="Web Analytics" href="https://statcounter.com/" target="_blank"><img class="statcounter" src="https://c.statcounter.com/12186589/0/2f2c0e8c/0/" alt="Web Analytics"></a></div>
                </noscript><br>
                <!-- End of Statcounter Code -->
                <a href="https://statcounter.com/p12186589/?guest=1">View My
                  Stats..>></a>
                <br>
                <br>
                <a href="https://info.flagcounter.com/EC3K"><img src="https://s11.flagcounter.com/count2/EC3K/bg_FFFFFF/txt_000000/border_CCCCCC/columns_3/maxflags_12/viewers_0/labels_0/pageviews_0/flags_0/percent_0/" alt="Flag Counter" border="0"></a>

              </div>
            </div>

            <div class="row pt-3">
              <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                <div class="title-line">
                  <div class="text">
                    <h4><b>SP4N Lapor</b></h4>
                  </div>
                  <div class="lines">
                    <hr class="line-1" />
                    <hr class="line-2" />
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
              <a href="https://www.lapor.go.id/"><img src="http://bspjisurabaya.kemenperin.go.id/uploaded_images/span-lapor.png" width="100%" height="100%" frameborder="0"></a>

            </div>
          </div>




        </div>
        <br>
        <br>

      </div>







    </div>
  </div>


  <!-- main container end-->

  <footer>
    <div class="container">
      <div class="row table-layout:fixed">
        <!-- seputar-->
        <div class="col-md-4 footer-col">
          <h4>
            <font face="Arial"> Seputar BSPJI Surabaya</font>
          </h4>
          <hr class="line-1" />
          <ul class="list-group custom-lg">
            @foreach($footer_seputar as $i => $fs)
            <li class="list-group-item">
              <a href="{{url('/page/'.$fs->page->id)}}">{{$fs->page->page_title}}</a>
            </li>
            @endforeach
          </ul>
        </div>
        <!-- kontak -->
        <div class="col-md-8 footer-col">
          <h4>
            <font face="Arial">Kontak</font>
          </h4>
          <hr class="line-1" />
          <ul class="list-group custom-lg">
            @foreach($footer_info as $i => $fi)
            <li class="list-group-item">
              <div class="row">
                <div class="col-md-4">
                  <i class="{{$fi->info_fa_icon}}"></i>
                  &nbsp;&nbsp;{{$fi->info_name}}
                </div>
                <div class="col-md-8">
                  @if($fi->info_href != null)
                  <a href="{{$fi->info_href}}"> : {{$fi->info_content}}</a>
                  @else
                  {{$fi->info_content}}
                  @endif
                </div>
              </div>
            </li>
            @endforeach
          </ul>
        </div>
      </div>
      <!-- plan kontak 
      <div class="row table-layout:fixed">
        <div class="col-md-12 footer-col">
          <h4>
            <font face="Arial"> Seputar BSPJI Surabaya</font>
          </h4>
          <hr class="line-1" />
          <ul class="list-group custom-lg">
            @foreach($footer_seputar as $i => $fs)
            <li class="list-group-item">
              <a href="{{url('/page/'.$fs->page->id)}}">{{$fs->page->page_title}}</a>
            </li>
            @endforeach
          </ul>
        </div> -->
    </div>


    </div>
  </footer>


  <!-- jquery for tab menus -->
  <script type="text/javascript">
    $(document).ready(function() {
      $(".menu-1").click(function() {
        $(this).find('.label').addClass('label-active');
        $('.menu-2').find('.label').removeClass('label-active');
        $('.content-2').hide();
        $('.content-1').fadeIn('slow');
      });

      $(".menu-2").click(function() {

        $(this).find('.label').addClass('label-active');
        $('.menu-1').find('.label').removeClass('label-active');
        $('.content-1').hide();
        $('.content-2').fadeIn('slow');
      });
    });
  </script>

  <!-- jquery for tab menus end -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
</body>
<script type="text/javascript">
  $('#largeModal').modal('show');
</script>
<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'id',
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
      autoDisplay: false
    }, 'google_translate_element');
  }

  function triggerHtmlEvent(element, eventName) {
    var event;
    if (document.createEvent) {
      event = document.createEvent('HTMLEvents');
      event.initEvent(eventName, true, true);
      element.dispatchEvent(event);
    } else {
      event = document.createEventObject();
      event.eventType = eventName;
      element.fireEvent('on' + event.eventType, event);
    }
  }

  jQuery('.lang-select').click(function() {
    var theLang = jQuery(this).attr('data-lang');
    console.log(theLang);
    if (theLang == 'id') {
      var iframe = document.getElementsByClassName('goog-te-banner-frame')[0];
      if (!iframe) return;

      var innerDoc = iframe.contentDocument || iframe.contentWindow.document;
      var restore_el = innerDoc.getElementsByTagName("button");

      for (var i = 0; i < restore_el.length; i++) {
        if (restore_el[i].id.indexOf("restore") >= 0) {
          restore_el[i].click();
          var close_el = innerDoc.getElementsByClassName("goog-close-link");
          close_el[0].click();
          return;
        }
      }
    } else {
      jQuery('.goog-te-combo').val(theLang);
    }

    //alert(jQuery(this).attr('href'));
    window.location = jQuery(this).attr('href');
    location.reload();


  });
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<style type="text/css">
  .goog-te-banner-frame.skiptranslate {
    display: none !important;
  }

  body {
    top: 0px !important;
  }
</style>

</html>