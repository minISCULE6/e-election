@extends('layouts.app')

@section('title', 'Gestion des agents')

@section('content')
<div class="container-fluid">
    <div class="row">
        <main class="col-md-12 ms-sm-auto col-lg-12 px-md-4">
            <div class="d-flex justify-content-center flex-column pt-3 pb-2 mb-3">
                <div class="container px-4 py-5">
                    <div class="row" style="padding: 0px 20px; margin: 80px 0px;">
                        @if (session('success'))
                            <div class="alert alert-primary" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif
                        <div class="col-md-5 col-lg-4 order-md-last">
                            <h4 class="mb-3">Ajouter un agent</h4>
                            <form method="POST" action="{{ route('register') }}" class="needs-validation">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-sm-12">
                                        <label for="">Nom</label>
                                        <input type="text" name="name" value="{{ old('name', '') }}" class="form-control" id="name" required>
                                         @error("name")
                                             <div id="error" class="invalid-feedback input-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12">
                                        <label for="">E-mail</label>
                                        <input type="email" name="email" placeholder="you@example.com" value="{{ old('email', '') }}" class="form-control" id="email" required>
                                        @error("email")
                                             <div id="error" class="invalid-feedback input-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-sm-12">
                                        <label for="password" >Mot de passe</label>
                                        <input type="password" name="password" class="form-control" id="password"  required>
                                        @error("password")
                                             <div id="error" class="invalid-feedback input-errors text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-lg btn-primary">
                                            Ajouter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-7 col-lg-8">
                            <h4 class="mb-3">Liste d'agents</h4>
                            <table class="table">
                                <thead>
                                    <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">First</th>
                                    <th scope="col">Last</th>
                                    <th scope="col">Handle</th>
                                    <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                    <tr>
                                        <th scope="row"></th>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>@agent</td>
                                        <td>
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $user->id }}">
                                                Bannir
                                            </button>
                                            <!-- Modal -->
                                            <div class="modal fade" id="exampleModal{{ $user->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Alerte bannissement</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    souhaitez vous définitivemnt bannir l'utilisateur {{ $user->name }}. cette action sera définitive
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">retour</button>
                                                    <a href="{{ route('users.bannissement', ['id' => $user->id]) }}">
                                                    <button type="button" class="btn btn-danger">confirmer</button>
                                                    </a>
                                                </div>
                                                </div>
                                            </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection