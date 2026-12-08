<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}"><i class="bi bi-car-front-fill"></i> {{ config('app.name') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('home','cars.show')) active @endif" href="{{ route('home') }}">Katalog</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('galeri')) active @endif" href="{{ route('galeri') }}">Galeri</a></li>

                {{-- Menu berbeda sesuai peran (BAB 7: role-based access) --}}
                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle @if(request()->routeIs('admin.*')) active @endif" href="#" data-bs-toggle="dropdown">Admin</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.cars.index') }}">Data Mobil</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.brands.index') }}">Merek</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}">Pesanan</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Pengguna</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('buyer.*')) active @endif" href="{{ route('buyer.orders.index') }}">Pesanan Saya</a></li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2 text-white">
                @auth
                    @php($belumDibaca = auth()->user()->unreadNotifications()->count())
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light position-relative" title="Notifikasi">
                        <i class="bi bi-bell"></i>
                        @if ($belumDibaca)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $belumDibaca }}</span>
                        @endif
                    </a>
                    @if (auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" class="rounded-circle" width="30" height="30" alt="avatar" referrerpolicy="no-referrer">
                    @endif
                    <span class="small">{{ auth()->user()->name }}
                        <span class="badge bg-light text-primary">{{ auth()->user()->role }}</span></span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-light">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-light">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
