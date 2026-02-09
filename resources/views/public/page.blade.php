<!DOCTYPE html>
<html lang="id">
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

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="facebook-domain-verification" content="wclwqcp8gkm88xhwd640dwljlgvqto" />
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
        <a href="http://kemenperin.go.id"><img src="{{asset('/img/kemen.png')}}" id="logo-kemenperin" /></a>
        <a href="{{url('/')}}"><img src="{{asset('/img/zonaintegritas.png')}}" id="logo-zonaintegritas" /></a>
        <a href="{{url('/')}}"><img src="{{asset('/img/bisby.png')}}" id="logo-baristand" /></a>

      </div>
    </div>
  </header>
  <!-- end header -->

  <!-- navbar start -->
  <?php echo $navbar; ?>
  <!-- navbar end -->


  <!-- main container -->
  <div class="container">
    <div class="row mt-3">
      <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">

        <div class="title-line">
          <div class="lines">
            <hr class="line-1" />
            <hr class="line-2" />
          </div>
        </div>

      </div>
    </div>
    <!-- start new here -->
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12 col-lg-8" style="background-color:none;">
        <div class="row mt-3">
          <h1></h1>
        </div>
        <div class="row mt-1">
          <h1 style="font-size:20pt"><b>
              <div class="row mt-8">
                <div class="bread">
                  @if(count($breadcrumbArr) > 0)
                  @foreach($breadcrumbArr as $i => $brArr)
                  <span class="{{(count($breadcrumbArr)-1 == $i) ? 'active' : ''}}">{{$brArr}}</span>
                  @endforeach
                  @else
                  <span class="active">{{$page->page_title}}</span>
                  @endif
            </b></h1>
        </div>
        <div class="row mt-4 pr-4 pl-2">
          <?php echo $page->page_content; ?> <!-- <b></b> -->
        </div>

      </div>


      <div class="col-md-12 col-sm-12 col-xs-12 col-lg-4">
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

        <div class="row pt-1">
          <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
            <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fbaristandindustrisby%2F&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" width="340" height="500" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
          </div>
        </div>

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
                  <div class="title-cont">
                    <a href="{{url('/news/'.$ln->id)}}" style="text-decoration:none">
                      <p>{{$ln->news_title}}</p>
                    </a>
                  </div>
                </div>

                @endforeach

              </div>
            </div>
          </div>
        </div>
      </div>
      <br>
      <br>
      <h3><u><b> Statistic counter : </b></u></h3>
      <!-- Default Statcounter code for Baristand Website
https://baristandsurabaya.kemenperin.go.id/ -->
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


    <!-- end new here -->
  </div>

  </div>





  <!-- main container end-->

  <footer>
    <div class="container">
      <div class="lines">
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