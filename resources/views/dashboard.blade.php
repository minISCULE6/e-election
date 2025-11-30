@extends('layouts.app')

@section('title', 'Dashboard agent')

@section('content')
<div class="container-fluid">
    <div class="row">
        <main class="col-md-12 ms-sm-auto col-lg-12 px-md-4">
            <div class="d-flex justify-content-center flex-column pt-3 pb-2 mb-3">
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
                        <div class="tab-pane fade @if($index == 0) show active @endif" id="pills-{{ $sp->id }}" role="tabpanel" aria-labelledby="pills-{{ $sp->id }}-tab">
                            <h4 class="mb-3">Lieux de vote – {{ $sp->intitule }}</h4>
                            <div class="d-flex justify-content-between align-items-center w-100">
                                {{-- Bouton pour ouvrir le modal --}}
                                <div class="w-100">
                                    <table class="table w-100">
                                        <thead>
                                            <tr>
                                                <th scope="col">N</th>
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
                                            @if($lv->user_id == Auth::user()->id)
                                            <tr>
                                                <th scope="row">#</th>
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
                                                <span>Informations déja envoyées...</span>
                                                @endif
                                                </td>
                                            </tr>
                                            <!-- Modal Bootstrap d'affichage des résultats de lieux de vote -->
                                            <div class="modal fade" id="modalStats{{ $lv->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $lv->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 shadow-lg">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title" id="modalLabel{{ $lv->id }}">
                                                            Enregistrement des voix – {{ $lv->intitule }}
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
                                                                                {{ $vote->vote  }}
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
                                            <!-- End modal Bootstrap d'affichage des résultats de lieux de vote -->

                                            <!-- Modal Bootstrap d'enregistrement des votes -->
                                            <div class="modal fade" id="modalEnregistrer{{ $lv->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $lv->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 shadow-lg">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title" id="modalLabel{{ $lv->id }}">
                                                            Enregistrement des voix – {{ $lv->intitule }}
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                        </div>
                                                        <!-- formulaire d'enregistrement des votes -->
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
                                                                        <label class="form-label fw-bold">Vote blanc</label>
                                                                        <input type="number" name="voiteblanc" class="form-control" placeholder="Nombre blanc" min="0" required>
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
                                            <!-- End modal Bootstrap d'enregistrement des votes -->
                                            @endif
                                            @endforeach
                                        </tbody>
                                    </table>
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