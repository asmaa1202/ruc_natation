<style>
    /* Logo principal */
    .header-area .header-mid .logo img.ruc-header-logo {
        display: block;
        width: auto;
        height: clamp(64px, 7vw, 88px);
        max-width: min(100%, 180px);
        object-fit: contain;
        object-position: left center;
    }

    /* Logo du menu fixe */
    .header-area .sticky-logo img.ruc-header-logo {
        display: block;
        width: auto;
        height: 58px;
        max-width: 120px;
        object-fit: contain;
        object-position: left center;
    }

    /* Logo sur mobile */
    @media (max-width: 767px) {
        .header-area .sticky-logo img.ruc-header-logo {
            height: 52px;
        }
    }
</style>

<header>
    <div class="header-area">
        <div class="main-header">
            <div class="header-top black-bg d-none d-md-block">
                <div class="container">
                    <div class="col-xl-12">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="header-info-left">
                                <ul>
                                    <li>
                                        <img src="assets/img/icon/header_icon1.png" alt="">
                                        34ºc, Sunny
                                    </li>
                                    <li>
                                        <img src="assets/img/icon/header_icon1.png" alt="">
                                        Tuesday, 18th June, 2019
                                    </li>
                                </ul>
                            </div>
                            <div class="header-info-right">
                                <ul class="header-social">
                                    <li><a href="#" aria-label="Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                    <li><a href="#" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                    <li><a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p" aria-hidden="true"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-mid d-none d-md-block">
                <div class="container">
                    <div class="row d-flex align-items-center">
                        <div class="col-xl-3 col-lg-3 col-md-3">
                            <div class="logo">
                                <a href="{{ url('/') }}">
                                    <img class="ruc-header-logo"
                                         src="assets/img/logo/logo.png"
                                         alt="RUC Natation — Accueil">
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-9 col-lg-9 col-md-9">
                            <div class="header-banner f-right">
                                <img src="assets/img/hero/header_card.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-bottom header-sticky">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-10 col-lg-10 col-md-12 header-flex">
                            <div class="sticky-logo">
                                <a href="{{ url('/') }}">
                                    <img class="ruc-header-logo"
                                         src="assets/img/logo/logo.png"
                                         alt="RUC Natation — Accueil">
                                </a>
                            </div>

                            <div class="main-menu d-none d-md-block">
                                <nav aria-label="Navigation principale">
                                    <ul id="navigation">
                                        <li><a href="{{ url('/') }}">Accueil</a></li>
                                        <li><a href="{{ route('club') }}">Club</a></li>
                                        <li><a href="{{ route('activities') }}">Nos activités</a></li>
                                        <li><a href="{{ route('coaches') }}">Coachs sportifs</a></li>
                                        <li><a href="{{ route('formation') }}">Formation continue</a></li>
                                        <li><a href="{{ route('news') }}">Actualités &amp; médias</a></li>
                                        <li><a href="{{ route('registration') }}">Inscriptions</a></li>
                                        <li><a href="{{ route('contact') }}">Contact</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-4">
                            <div class="header-right-btn f-right d-none d-lg-block">
                                <i class="fas fa-search special-tag"></i>
                                <div class="search-box">
                                    <form action="#">
                                        <input type="search" placeholder="Rechercher" aria-label="Rechercher">
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mobile_menu d-block d-md-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>