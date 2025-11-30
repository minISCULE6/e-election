<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} | @yield('title') </title>

        <!-- FAVICON -->
	    <link rel="icon" href="{{ asset('build/assets/img/ivoryCoastLow.png') }}"/>
        <!-- Fonts -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/font/font.css') }}">
        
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
        <header class="header navbar navbar-dark bg-primary flex-md-nowrap py-2 z-1">
            <button class="navbar-toggler d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a href="{{ route('dashboard') }}" class="navbar-brand col-md-3 col-lg-2 me-0 px-3">Legislatives.hso.ci</a>
 
            <div class="navbar-nav">
                <div class="nav-item text-nowrap">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="px-3">
                            Me déconnecter
                        </button>
                    </form>
                </div>
            </div>
        </header>
        <!-- Page Content -->
        @yield('content')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    </body>