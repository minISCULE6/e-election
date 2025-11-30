@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <div class="row">
        <main class="col-md-12 ms-sm-auto col-lg-12 px-md-5">
            <div class="d-flex justify-content-center flex-column pt-4 pb-2 mb-3">
                <section class="container px-4 py-5">
                    @if (session('success'))
                        <div class="alert alert-primary" role="alert">
                            {{ session('success') }}
                         </div>
                    @endif
                     @if (session('error'))
                        <div class="alert alert-primary" role="alert">
                            {{ session('error') }}
                         </div>
                    @endif
                    <div class="d-flex justify-content-between align-items-center p-0 px-md-20">
                        <h5 class="pb-2" style="font-size: 24px; font-weight: 400; line-height: 48px; color: rgb(38, 40, 46); text-align: start;">Lieux de vote par sous-préfecture</h5>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCandidat">Ajouter un candidat</button>
                    </div>
                    <div class="modal fade" id="addCandidat" tabindex="-1" aria-labelledby="addCandidatLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addCandidatlLabel">Ajouter un candidat</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="{{ route('candidats.store') }}" class="needs-validation" enctype="multipart/form-data">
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
                                            <label for="">Parti / Slogan</label>
                                            <input type="text" name="parti" placeholder="Ex: NEPB" value="{{ old('parti', '') }}" class="form-control" id="parti" required>
                                            @error("parti")
                                                <div id="error" class="invalid-feedback input-errors text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12">
                                            <label for="photo" >Photo</label>
                                            <input type="file" name="photo" class="form-control" id="photo" value="{{ old('photo', '') }}"  required>
                                            @error("photo")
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
                        </div>
                    </div>
                    </div>
                    <div class="row p-0 px-md-20">
                        @if($candidats)
                            @for ($i = 0; $i < count($candidats); $i++)
                            <div class="card mx-auto shadow-sm" style="max-width: 200px;">
                                <div>
                                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $candidats[$i]['id'] }}">x</button>
                                    <div class="modal fade" id="exampleModal{{ $candidats[$i]['id'] }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Alerte suppression</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                souhaitez vous définitivemnt suprimer le lieu de vote ainsi que les résultats liés {{ $candidats[$i]['name'] }}. cette action sera définitive
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">retour</button>
                                                <a href="{{ route('candidats.delete', ['id' => $candidats[$i]['id']]) }}">
                                                <button type="button" class="btn btn-danger">confirmer</button>
                                                </a>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body text-center d-flex flex-column align-items-center justify-content-center">
                                    <img src="{{ $candidats[$i]['photo'] }}" class="mb-3 position-relative d-block ui-w-100 rounded-circle text-center" style="max-width: 130px;" alt="Avatar">
                                    <h5 class="card-title">{{ $candidats[$i]['name'] }}</h5>
                                    <p class="card-text text-muted">{{ $candidats[$i]['parti'] }}</p>
                                </div>
                            </div>
                            @endfor
                        @else
                        <div class="alert alert-secondary" role="alert">
                            Aucuns candidats enregistré pour l'instant
                        </div>
                        @endif
                    </div>
                </section>
                <section class="container px-4 py-5">
                    {{-- Header et onglets --}}
                    <div class="d-flex justify-content-between align-items-center p-0 px-md-20">
                        <h4 class="pb-2" style="font-size: 24px; font-weight: 400; line-height: 48px; color: rgb(38, 40, 46); text-align: start;">
                            {{ $event->intitule }}
                        </h4>

                        {{-- Onglets (sous-préfectures) --}}
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            @foreach ($event->sps as $index => $sp)
                                <li class="nav-item" role="presentation">
                                    <button
                                        class="nav-link @if($index == 0) active @endif"
                                        id="pills-{{ $sp->id }}-tab"
                                        data-bs-toggle="pill"
                                        data-bs-target="#pills-{{ $sp->id }}"
                                        type="button"
                                        role="tab"
                                        aria-controls="pills-{{ $sp->id }}"
                                        aria-selected="{{ $index == 0 ? 'true' : 'false' }}"
                                    >
                                        {{ $sp->intitule }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <hr>
                    {{-- Contenu des onglets --}}
                    <div class="tab-content p-0 px-md-20" id="pills-tabContent" style="overflow: auto">
                        @foreach ($event->sps as $index => $sp)
                        
                        <div
                        class="tab-pane fade @if($index == 0) show active @endif"
                        id="pills-{{ $sp->id }}"
                        role="tabpanel"
                        aria-labelledby="pills-{{ $sp->id }}-tab"
                        >
                        <h4 class="mb-3">Lieux de vote – {{ $sp->intitule }}</h4>
                        <div class="d-flex justify-content-between align-items-center">
                            {{-- Bouton pour ouvrir le modal --}}
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addLieuModal-{{ $sp->id }}">
                                Ajouter lieu de vote
                            </button>
                            </div>
                                <table class="table">
                                    <thead>
                                        <tr>
                                                <th scope="col">Lieux</th>
                                                <th scope="col">NB BV</th>
                                                <th scope="col">Population électorale</th>
                                                <th scope="col">Votants</th>
                                                <th scope="col">PA</th>
                                                <th scope="col">Suffrages exprimés</th>
                                                <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sp->lieuvotes as $lv)
                                        <tr>
                                             <td>{{ $lv->intitule }}</td>
                                                <td>{{ $lv->coins->count() }}</td>
                                                <td>{{ $lv->nbrelecteurs }}</td>
                                                <td>{{ $lv->votes->sum('vote') }}</td>
                                                <td>{{ $lv->astreintes }}</td>
                                                <td>
                                                    @php
                                                    $pe = null;
                                                        foreach ($lv->votes as $vote) {
                                                            if($vote->candidat_id == 200) {
                                                                $pe = $pe + $vote->vote;
                                                            }
                                                        }
                                                    @endphp
                                                            {{ $lv->votes->sum('vote') - $pe }}
                                                </td>
                                            <td class="">
                                            <button class="btn btn-success"  data-bs-toggle="modal" data-bs-target="#modalStats{{ $lv->id }}" style="font-size: 12px;"> voir les statistiques</button>
                                            @if ($lv->votes->sum('vote') == 0)
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEnregistrer{{ $lv->id }}" style="font-size: 12px;">Enregistrer les voix</button>
                                            @else
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $lv->id }}" style="font-size: 12px;">Editer les voix</button>
                                            @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-secondary" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#updateLieuModal-{{ $lv->id }}">
                                                    modifier
                                                </button>

                                                {{-- Modal d’ajout de lieu (un par sp) --}}
                                                <div class="modal fade" id="updateLieuModal-{{ $lv->id }}" tabindex="-1" aria-labelledby="updateLieuModalLabel-{{ $lv->id }}" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="addLieuModalLabel-{{ $lv->id }}">Modifier lieu de vote – {{ $lv->intitule }}</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                            </div>

                                                            <form method="POST" action="{{ route('lieuxV.update') }}" class="modal-body needs-validation">
                                                                @csrf
                                                                <div class="row g-3">
                                                                    <div class="col-sm-12">
                                                                        <label for="nbv-{{ $lv->id }}">Nombre de bureaux de vote</label>
                                                                        <input type="number" name="nbv" value="{{ $lv->coins->count() }}" class="form-control" id="nbv-{{ $lv->id }}" required>
                                                                        @error("nbv")
                                                                            <div class="invalid-feedback text-danger">
                                                                                {{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>


                                                                    <div class="col-sm-12">
                                                                        <label for="nbrelecteurs-{{ $lv->id }}">Nombre d'électeurs inscrits</label>
                                                                        <input type="number" name="nbrelecteurs" value="{{ $lv->nbrelecteurs }}" class="form-control" id="nbrelecteurs-{{ $lv->id }}" required>
                                                                        @error("nbrelecteurs")
                                                                            <div class="invalid-feedback text-danger">
                                                                                {{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>

                                                                    <div class="col-sm-12">
                                                                        <label for="astreintes-{{ $lv->id }}">Personnels d'astreinte</label>
                                                                        <input type="number" name="astreintes" value="{{ $lv->astreintes }}" class="form-control" id="astreintes-{{ $lv->id }}" required>
                                                                        @error("astreintes")
                                                                            <div class="invalid-feedback text-danger">
                                                                                {{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>

                                                                    <div class="col-sm-12">
                                                                        <label for="superviseur-{{ $lv->id }}">Nomer un autre superviseur</label>
                                                                        <select name="superviseur" id="superviseur-{{ $lv->id }}"  class="form-control" required>
                                                                            @foreach ($users as $user)
                                                                            <option  value="{{ $user->id }}">{{ $user->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error("superviseur")
                                                                            <div class="invalid-feedback text-danger">
                                                                                {{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>

                                                                    <div class="col-sm-12 d-none">
                                                                        <input type="hidden" name="lieuvote" value="{{ $lv->id }}">
                                                                    </div>

                                                                    <div class="col-md-12">
                                                                        <button type="submit" class="btn btn-primary">
                                                                            Modifier
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button type="button" class="btn btn-danger" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $lv->id }}">
                                                    Supprimer
                                                </button>
                                                <div class="modal fade" id="exampleModal{{ $lv->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Alerte suppression</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            souhaitez vous définitivemnt suprimer le lieu de vote ainsi que les résultats liés {{ $lv->intitule }}. cette action sera définitive
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">retour</button>
                                                            <a href="{{ route('votes.delete', ['id' => $lv->id]) }}">
                                                            <button type="button" class="btn btn-danger">confirmer</button>
                                                            </a>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="modalStats{{ $lv->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $lv->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title" id="modalLabel{{ $lv->id }}">
                                                        Visualisation des votes – {{ $lv->intitule }}
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                    </div>
                                                    <div>
                                                        @csrf
                                                        <div class="modal-body">
                                                        <p class="text-muted">Mes résultats de l'élection dans ce bureau de vote :</p>
                                                        <div class="row g-3">
                                                            @foreach ($candidats as $candidat)
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold">
                                                                    {{ $candidat->name }} :
                                                                    @foreach ($lv->votes as $vote)
                                                                        @if($vote->candidat_id == $candidat->id)
                                                                            {{ $vote->vote  }}
                                                                        @endif
                                                                    @endforeach
                                                                </label>
                                                            </div>
                                                            @endforeach
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold">
                                                                    Bulletins nuls :
                                                                    @foreach ($lv->votes as $vote)
                                                                        @if($vote->candidat_id == 200)
                                                                            {{ $vote->vote  }}
                                                                        @endif
                                                                    @endforeach
                                                                </label>
                                                            </div>
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold">
                                                                    Bulletins blanc :
                                                                    @foreach ($lv->votes as $vote)
                                                                        @if($vote->candidat_id == 300)
                                                                            {{ $vote->vote }}
                                                                        @endif
                                                                    @endforeach
                                                                </label>
                                                            </div>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="modalEnregistrer{{ $lv->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $lv->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title" id="modalLabel{{ $lv->id }}">
                                                        Enregistrement des voix – {{ $lv->intitule }}
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                    </div>
                                                    <form action="{{ route('votes.store') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="lieuvote_id" value="{{ $lv->id }}">
                                                        <input type="hidden" name="nbrelecteurs" value="{{ $lv->nbrelecteurs }}">
                                                        <div class="modal-body">
                                                        <p class="text-muted">Saisissez le nombre de voix pour chaque candidat :</p>
                                                        <div class="row g-3">
                                                            @foreach ($candidats as $candidat)
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold">{{ $candidat->name }}</label>
                                                            <input type="number" name="voix[{{ $candidat->id }}]" class="form-control" placeholder="Nombre de voix" min="0" required>
                                                            </div>
                                                            @endforeach
                                                                <div class="col-12">
                                                                    <label class="form-label fw-bold">Vote null</label>
                                                                    <input type="number" name="voix[0]" class="form-control" placeholder="Nombre de voix" min="0" required>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label class="form-label fw-bold">Vote blancs</label>
                                                                    <input type="number" name="voiteblanc" class="form-control" placeholder="Nombre de vote blanc" min="0" required>
                                                                </div>
                                                        </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="modalEdit{{ $lv->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $lv->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title" id="modalLabel{{ $lv->id }}">
                                                        Enregistrement des voix – {{ $lv->intitule }}
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                    </div>
                                                    <form action="{{ route('votes.update') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="lieuvote_id" value="{{ $lv->id }}">
                                                        <input type="hidden" name="nbrelecteurs" value="{{ $lv->nbrelecteurs }}">
                                                        <div class="modal-body">
                                                        <p class="text-muted">Changer les informations de chaque lieux de vote : </p>
                                                        <div class="row g-3">
                                                            @foreach ($candidats as $candidat)
                                                                @foreach ($lv->votes as $vote)
                                                                    @if ($vote->candidat_id == $candidat->id)
                                                                        <div class="col-12">
                                                                            <label class="form-label fw-bold">{{ $candidat->name }}</label>
                                                                            <input type="number" name="voix[{{ $candidat->id }}]" value="{{ $vote->vote }}" class="form-control" placeholder="Nombre de voix" min="0" required>
                                                                        </div>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                            @foreach ($lv->votes as $vote)
                                                                @if ($vote->candidat_id == 200)
                                                                    <div class="col-12">
                                                                        <label class="form-label fw-bold">Vote null</label>
                                                                        <input type="number" name="voix[200]" value="{{ $vote->vote }}" class="form-control" placeholder="Nombre de voix" min="0" required>
                                                                    </div>
                                                                @endif
                                                                  @if ($vote->candidat_id == 300)
                                                                <div class="col-12">
                                                                        <label class="form-label fw-bold">Vote blancs</label>
                                                                        <input type="number" name="voix[300]" value="{{ $vote->vote }}" class="form-control" placeholder="Nombre de vote blanc" min="0" required>
                                                                    </div>
                                                                    @endif
                                                            @endforeach
                                                        </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Modal d’ajout de lieu (un par sp) --}}
                            <div class="modal fade" id="addLieuModal-{{ $sp->id }}" tabindex="-1" aria-labelledby="addLieuModalLabel-{{ $sp->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addLieuModalLabel-{{ $sp->id }}">Ajouter un lieu de vote – {{ $sp->intitule }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                        </div>

                                        <form method="POST" action="{{ route('lieuxV.store') }}" class="modal-body needs-validation">
                                            @csrf
                                            <div class="row g-3">
                                                <div class="col-sm-12">
                                                    <label for="intitule-{{ $sp->id }}">Nom du lieu</label>
                                                    <input type="text" name="intitule" value="{{ old('intitule', '') }}" class="form-control" id="intitule-{{ $sp->id }}" required>
                                                    @error("intitule")
                                                        <div class="invalid-feedback text-danger">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>

                                                <div class="col-sm-12">
                                                    <label for="nbv-{{ $sp->id }}">Nombre de bureaux de vote</label>
                                                    <input type="number" name="nbv" value="{{ old('nbv', '') }}" class="form-control" id="nbv-{{ $sp->id }}" required>
                                                    @error("nbv")
                                                        <div class="invalid-feedback text-danger">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>


                                                <div class="col-sm-12">
                                                    <label for="nbrelecteurs-{{ $sp->id }}">Nombre d'électeurs inscrits</label>
                                                    <input type="number" name="nbrelecteurs" value="{{ old('nbrelecteurs', '') }}" class="form-control" id="nbrelecteurs-{{ $sp->id }}" required>
                                                    @error("nbrelecteurs")
                                                        <div class="invalid-feedback text-danger">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>

                                                <div class="col-sm-12">
                                                    <label for="astreintes-{{ $sp->id }}">Personnels d'astreinte</label>
                                                    <input type="number" name="astreintes" value="{{ old('astreintes', '') }}" class="form-control" id="astreintes-{{ $sp->id }}" required>
                                                    @error("astreintes")
                                                        <div class="invalid-feedback text-danger">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>

                                                <div class="col-sm-12">
                                                    <label for="superviseur-{{ $sp->id }}">Nomer un superviseur</label>
                                                    <select name="superviseur" id="superviseur-{{ $sp->id }}"  class="form-control" required>
                                                        @foreach ($users as $user)
                                                        <option  value="{{ $user->id }}">{{ $user->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error("superviseur")
                                                        <div class="invalid-feedback text-danger">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>

                                                <div class="col-sm-12 d-none">
                                                    <input type="hidden" name="sp" value="{{ $sp->id }}">
                                                </div>

                                                <div class="col-md-12">
                                                    <button type="submit" class="btn btn-primary">
                                                        Créer
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </main>
    </div>
</div>
@endsection