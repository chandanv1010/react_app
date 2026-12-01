<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
    <header class="header pt30 pb30">
        <div class="container container-center">
            <div class="flex flex-space-between flex-middle">
                <a href="" title="" class="inline-block max-w-100 h-80">
                    <img src="{{ asset('assets/img/logo.png') }}" class="w-full"  alt="">
                </a>
                @php
                    $menu = [
                        'Trang chủ',
                        'Giới thiệu',
                        'Sản phẩm',
                        'Dịch vụ hỗ trợ',
                        'Tin Tức',
                        'Liên Hệ'
                    ];
                @endphp
                <ul class="menu flex">
                    @foreach($menu as $key => $val)
                    <li class="{{ ($key + 1) !== count($menu) ? 'mr25' : '' }}">
                        <a class="weight-700 text-000 block p10" href="" title="">{{ $val }}</a>
                        @if($key === 3)
                        <ul class="menu-2 p10 shadow ">
                            <li>
                                <a class="p10 block text-000" href="" title="">Đại lý chính hãng</a>
                            </li>
                            <li>
                                <a class="p10 block text-000" href="" title="">Hỗ trợ bảo hành</a>
                            </li>
                            <li>
                                <a class="p10 block text-000" href="" title="">Linh Kiện</a>
                            </li>
                            <li>
                                <a class="p10 block text-000" href="" title="">BROCHURE SẢN PHẨM</a>
                            </li>
                        </ul>
                        @endif
                    </li>
                    @endforeach
                </ul>
                <a href="" title="" class="btn-primary p25 text-fff rounded-5">
                    <span class="mr25">Trở thành đại lý</span>
                    <span><img src="{{ asset('assets/img/arrow.png') }}" alt=""></span>
                </a>
            </div>

        </div>




    </header>

    <div id="homepage">
        <div class="panel-slide">
            <div class="panel-slide__image">
                <span class="img-cover">
                    <img src="{{ asset('assets/img/slide.png') }}" alt="">
                </span>
            </div>
            <div class="panel-slide__overlay">
                <h2 class="slide__overlay--heading mb25">NHÀ PHÂN PHỐI <br /> ĐỘC QUYỀN <span>WACO KOREA</span> <br /> TẠI VIỆT NAM</h2>
                <p class="slide__overlay--description mb25 mt0">Mang chuẩn sống Hàn Quốc đến gia đình Việt</p>
                @php
                    $gridItems = [
                        'Công nghệ Hàn Quốc',
                        'Nhập khẩu nguyên chiếc',
                        'Dịch vụ chuyên nghiệp',
                        'Bảo hành toàn quốc'
                    ];
                @endphp
                <div class="slide-grid mb25">
                    @foreach($gridItems as $key => $val)
                    <div class="grid-item">
                        <span class="img-scaledown image">
                            <img src="{{ asset('assets/img/slide-icon-'.($key + 1).'.png') }}" alt="">
                        </span>
                        <p>{{ $val }}</p>
                    </div>
                    @endforeach
                </div>
                <div class="slide-button">
                    <div class="button-item button-primary">
                        <a href="" title="" class="text-fff">Trở thành đại lý</a>
                    </div>
                    <div class="button-item">
                        <a href="" title="" class="text-000">Xem hồ sơ năng lực</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <footer>
            234
    </footer>  --}}

    <!--
        1. Margin dùng để tạo khoảng cách giữa các phần tử CÙNG CẤP VỚI NHAU
        2. Padding là dùng để tạo khoảng cách NHƯNG Giữa phần tử mẹ và các con trực tiếp của nó
    -->


    <script src="{{ asset('assets/function.js') }}"></script>
</body>
</html>
