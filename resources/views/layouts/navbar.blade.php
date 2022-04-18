<nav id="navbar-main" class="navbar navbar-expand-sm navbar-light shadow" style="background-color:#b8ffc9; border:none">
    <div class="container-fluid">
        <div>
            <a href="{{url('/')}}"><img style="max-height: 60px; margin-right:10px"
                    src="{{asset("mainweb/images/logo/ubaya_color.png")}}"></a>
            <a href="{{url('/')}}"><img style="max-height: 80px;"
                    src="{{asset("mainweb/images/logo/ceg_color_black.png")}}"></a>
        </div>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            <span class="navbar-toggler-icon"></span>
            <span class="navbar-toggler-icon"></span>
        </button>

        @guest

        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/')}}" class="nav-link"><span data-hover="Home">Home</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('aboutus')}}" class="nav-link"><span data-hover="About Us">About Us</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('registration')}}" class="nav-link"><span
                            data-hover="Registration">Registration</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('FAQ')}}" class="nav-link"><span data-hover="FAQ">FAQ</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('login')}}" class="nav-link"><span data-hover="Login">Login</span></a>
                </li>
            </ul>
        </div>

        @elseif(Auth::user()->role == 'peserta')
        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/')}}" class="nav-link"><span data-hover="Home">Home</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('aboutus')}}" class="nav-link"><span data-hover="About Us">About Us</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('FAQ')}}" class="nav-link"><span data-hover="FAQ">FAQ</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('announcement')}}" class="nav-link"><span
                            data-hover="Pengumuman">Pengumuman</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('/monopoly')}}" class="nav-link"><span data-hover="Monopoly">Monopoly</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('/shop')}}" class="nav-link"><span data-hover="Shop">Shop</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('/inventory')}}" class="nav-link"><span data-hover="Inventory">Inventory</span></a>
                </li>
                @if(Auth::user()->tim->status_peserta != 'inactive')
                <li class="nav-item">
                    <a href="{{url('activesession')}}" class="nav-link"><span data-hover="Active Session">Active
                            Session</span></a>
                </li>
                @endif

                <li class="nav-item dropdown">
                    <a class="nav-link"
                        onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        <span data-hover="Logout">{{ __('Logout') }}</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>

        </div>

        @elseif(Auth::user()->role == 'admin')

        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/admin/dashboard')}}" class="nav-link"><span
                            data-hover="Dashboard">Dashboard</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/peserta')}}" class="nav-link"><span data-hover="Peserta">Peserta</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/adduser')}}" class="nav-link"><span data-hover="Akses">Akses</span></a>
                </li>

                <!-- <li class="nav-item">

                   <a href="{{route('admin.rekapan')}}" class="nav-link"><span data-hover="Rekapan">Rekapan</span></a>

                </li> -->


                <!--<li class="nav-item">-->

                <!--    <a href="{{url('activesession')}}" class="nav-link"><span data-hover="Active Session">Active Session</span></a>-->

                <!--</li>-->


                <li class="nav-item dropdown">
                    <a class="nav-link"
                        onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        <span data-hover="Logout">{{ __('Logout') }}</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>

        </div>

        @elseif(Auth::user()->role == 'pubreg')

        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/admin/dashboard')}}" class="nav-link"><span
                            data-hover="Dashboard">Dashboard</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/peserta')}}" class="nav-link"><span data-hover="Data Peserta">Data
                            Peserta</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/kode_verifikasi')}}" class="nav-link"><span data-hover="Data Peserta">Kode
                            Verifikasi</span></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link"
                        onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        <span data-hover="Logout">{{ __('Logout') }}</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>

        @elseif(Auth::user()->role == 'acara')

        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/penpos/monopoly')}}" class="nav-link"><span data-hover="Penpos">Penpos</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('/quiz')}}" class="nav-link"><span data-hover="Gamebes">Gamebes</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('/acara/rekap')}}" class="nav-link"><span data-hover="Rekap Poin">Rekap Poin</span></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link"
                        onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        <span data-hover="Logout">{{ __('Logout') }}</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>

        @elseif(Auth::user()->role == 'acara')

        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/penpos/monopoly')}}" class="nav-link"><span data-hover="Penpos">Penpos</span></a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link"
                        onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        <span data-hover="Logout">{{ __('Logout') }}</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>

        @elseif(Auth::user()->role == 'penpos')

        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/penpos/monopoly')}}" class="nav-link"><span data-hover="Penpos">Penpos</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('/quiz')}}" class="nav-link"><span data-hover="Gamebes">Gamebes</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('/monopoly')}}" class="nav-link"><span data-hover="Monopoly">Monopoly</span></a>
                </li>
                
                <li class="nav-item">
                    <a href="{{route('penpos.detailtim')}}" class="nav-link"><span data-hover="Team Detail">Team
                            Detail</span></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link"
                        onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        <span data-hover="Logout">{{ __('Logout') }}</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

            </ul>
        </div>
        @elseif(Auth::user()->role == 'bph')

        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/admin/dashboard')}}" class="nav-link"><span
                            data-hover="Dashboard">Dashboard</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/peserta')}}" class="nav-link"><span data-hover="Data Peserta">Data
                            Peserta</span></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link"
                        onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        <span data-hover="Logout">{{ __('Logout') }}</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>

        @elseif(Auth::user()->role == 'keamanan')

        <div class="collapse navbar-collapse" id="navbarNav" style="background-color: transparent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="{{url('/admin/dashboard')}}" class="nav-link"><span
                            data-hover="Dashboard">Dashboard</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/peserta')}}" class="nav-link"><span data-hover="Data Peserta">Data
                            Peserta</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/add-pelanggaran')}}" class="nav-link"><span
                            data-hover="Pelanggaran">Pelanggaran</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{route('admin.rekapan')}}" class="nav-link"><span data-hover="Rekapan">Rekapan</span></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link"
                        onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        <span data-hover="Logout">{{ __('Logout') }}</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
        @endguest

        @guest

        @else

        <div>
            @if(Auth::user()->role == 'peserta')
            <a class="nav-link" href="{{url('profile')}}">
                <span> {{ Auth::user()->name }} - {{ ucwords(Auth::user()->role) }} </span>
            </a>
            @else
            <a class="nav-link" href="javascript:void(0)">
                <span> {{ Auth::user()->name }} - {{ ucwords(Auth::user()->role) }} </span>
            </a>
            @endif
        </div>
        @endguest
    </div>
</nav>
