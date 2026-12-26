<!-- Header Area -->
<header class="header-style-five">
    <div id="sticky-header" class="main-header menu-area">
        <div class="container custom-container-two">
            <div class="row">
                <div class="col-12">
                    <div class="mobile-nav-toggler"><i class="fas fa-bars"></i></div>
                    <div class="menu-wrap">
                        <nav class="menu-nav show">
                            <div class="logo d-block d-lg-none">
                                <a href="{{ url('/') }}"><img src="img/logo/logo.png" alt="Logo"></a>
                            </div>
                            <div class="navbar-wrap main-menu d-none d-lg-flex">
                                <ul class="navigation left">
                                    <li>
                                        <a href="{{ url('/') }}">
                                            <h2>MONITORING DEVIASI HALAMAN III DIPA</h2>
                                        </a>
                                    </li>
                                </ul>
                                <!-- Menambahkan menu Login dan Profil di sebelah kanan -->
                                
                            </div>
                        </nav>
                        <ul class="navigation right ml-auto">
                        <li class="header-profile"><a href="{{ route('login') }}"><i class="flaticon-user" style="font-size: 30px;"></i></a></li>
       
                        </ul>
                    </div>
                    <!-- Mobile Menu -->
                    <div class="menu-backdrop"></div>
                    <!-- End Mobile Menu -->
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Header Area End -->
