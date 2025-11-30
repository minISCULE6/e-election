
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} | @yield('title')</title>

        <!-- FAVICON -->
	    <link rel="icon" href="{{ asset('build/assets/img/ivoryCoastLow.png') }}"/>
        <!-- Fonts -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/font/font.css') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <style>
        .linkblc:hover {
            box-shadow: rgba(0, 0, 0, 0.08) 0px 8px 32px 0px;
        }
        .linkblc.active {
            border-color: rgb(255, 92, 87)!important;
        }
    </style>
    <body>
        <!-- Spinning for form -->
        <section class="section" id="section">
            <span class="loader loader-quart">
            </span>
        </section>
        <!-- End Spinning -->
         <!-- Page Heading -->
         <div class="collapse" id="navbarToggleExternalContent" data-bs-theme="primary">
             <div class="bg-primary p-4">
                 <div class="navbar-nav d-flex">
                    <div class="nav-item text-nowrap d-block">
                        @if(Auth::user()->roles()->where('libelle', 'superadmin')->exists())
                        <a href="{{ route('users') }}" class="nav-link text-light me-2">
                            gestion admins
                        </a>
                        @endif
                        <a href="{{ route('statistiques') }}" class="nav-link text-light me-2">
                            statistiques
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="">
                            @csrf
        
                            <button type="submit" class="px-3 btn btn-danger me-4">
                                Me déconnecter
                            </button>
                        </form>
                    </div>
                </div>
             </div>
         </div>
        <header class="header navbar navbar-dark bg-primary flex-md-nowrap py-2 z-1">
            <a href="{{ route('dashboard') }}" class="navbar-brand col-md-3 col-lg-2 me-0 px-3">🗳️ E-Election</a>
            <div class="navbar-nav d-flex me-4">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </header>
        <!-- Page Content -->
        @yield('content')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    </body>
</html>