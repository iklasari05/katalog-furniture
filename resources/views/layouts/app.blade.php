<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Furniture</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#121212;
            color:white;
        }

        .container{
            max-width:1200px;
        }

        .navbar{
            background:linear-gradient(to right,#000,#434343);
            box-shadow:0 3px 10px rgba(0,0,0,.5);
            padding:15px;
        }

        .navbar-brand{
            color:#ff6600 !important;
            font-weight:bold;
            font-size:25px;
        }

        .nav-link{
            color:white !important;
            margin-right:10px;
            font-size:17px;
        }

        .nav-link:hover{
            color:#ff6600 !important;
        }

        .card{
            background:#1e1e1e;
            color:white;
            border:1px solid #333;
            border-radius:15px;
            transition:.3s;
        }

        .card:hover{
            transform:scale(1.03);
            box-shadow:0 0 20px rgba(255,255,255,.2);
        }

        h2,h3,h4,h5{
            color:#ff6600;
        }

        .btn-login{
            background:#ff6600;
            color:white;
            border:none;
            border-radius:8px;
            padding:8px 18px;
            font-weight:bold;
        }

        .btn-login:hover{
            background:#ff8533;
            color:white;
        }

        .btn-logout{
            background:#dc3545;
            color:white;
            border:none;
            border-radius:8px;
            padding:8px 18px;
            font-weight:bold;
        }

        .btn-logout:hover{
            background:#bb2d3b;
            color:white;
        }

        footer{
            color:white;
        }

    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="/">
            🛋 Furniture Store
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/jenis-furniture">
                        Jenis Furniture
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/profil">
                        Profil
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/kontak">
                        Kontak
                    </a>
                </li>

                @if(session('login'))

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('furniture.index') }}">
                            Kelola Furniture
                        </a>
                    </li>

                    <li class="nav-item ms-2">
                        <a href="{{ route('logout') }}" class="btn btn-logout">
                            Logout
                        </a>
                    </li>

                @else

                    <li class="nav-item ms-2">
                        <a href="{{ route('login') }}" class="btn btn-login">
                            Login Admin
                        </a>
                    </li>

                @endif

            </ul>

        </div>

    </div>

</nav>

<div class="container mt-4">

    @yield('content')

</div>

<footer class="text-center mt-5 p-4">

    <hr style="border-color:#444;">

    <h5>🛋 Furniture Store</h5>

    <p>Website katalog furniture dibuat menggunakan Laravel dan Bootstrap.</p>

    <p>© 2026 Furniture | UTS Rekayasa Web</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>