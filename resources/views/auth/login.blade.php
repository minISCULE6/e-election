<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<title>{{ config('app.name', '') }} | Connexion</title>
	<!-- CSS -->
	<link rel="stylesheet" href="{{ asset('build/assets/CSS/style.css') }}">
	<!-- FAVICON -->
	<link rel="icon" href="{{ asset('build/assets/img/ivoryCoastLow.png') }}"/>
    <!-- Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<!-- NAVBAR -->

<body>
	<div class="main">
		<div class="background"></div>
		<!-- BODY -->

		<section class="welcome">
            <div class="mb-2">
                    <h1 style="font-size: 20px; font-weight: 600; font-family: 'Open Sans', sans-serif; width: 500px;">🏛️ Plateforme interne de collecte de données pour les législatives</h1>
                </div>
			<div class="bg-white px-5 py-4 rounded text-dark">
                <div class="text-center pb-0">
                    <h3 class="pb-0">Me connecter</h3>
                </div>
                <form method="POST" action="{{ route('login') }}" class="">
                    @csrf

                    <!-- Password -->
                    <div class="mt-4">
                        <div class="col-sm-12 text-start mb-2">
                            <label for="exampleFormControlInput1" class="form-label text-start">E-mail</label>
                            <input type="email" class="form-control" value="{{ old('email', '') }}" name="email" id="email" placeholder="Votre adresse e-mail">
                            @error("email")
                                <div id="error" class="input-errors text-danger">
                                {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-sm-12 text-start">
                            <label for="password" class="form-label text-start">Mot de passe</label>
                            <div class="input-group mb-3">
                                <input type="password" name="password" class="form-control" id="password" value="{{ old('password', '') }}" placeholder="Votre mot de passe">
                            </div>
                            @error("password")
                                    <div id="error" class="input-errors text-danger">
                                        {{ $message }}
                                    </div>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                            <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                        </label>

                        <x-primary-button class="ms-3 bg-primary">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                </form>
			</div>
		</section>
	</div>
</body>