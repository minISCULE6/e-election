@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<style>
    /* Style pour le conteneur d'icône (le carré vert foncé) */
    .icon-container {
        width: 40px;
        height: 40px;
        background-color: #00796B; /* Vert foncé/Teal pour reproduire l'image */
        border-radius: 8px; /* Coins légèrement arrondis */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Style pour la lettre 'G' dans l'icône */
    .icon-text {
        font-size: 1.5rem;
        font-weight: 600;
        line-height: 1;
    }

    /* S'assurer que le texte est bien aligné sur la carte */
    .quote-card .d-flex {
        flex-grow: 1;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <main class="col-md-12 ms-sm-auto col-lg-12 px-md-4">
            <div class="d-flex justify-content-center flex-column pt-3 pb-2 mb-3">
                <div class="mb-2">
                    <h1 style="font-size: 18px; font-weight: 600; font-family: 'Open Sans', sans-serif;">🏛️Recensement générale des votes au niveau de la commission électorale locale</h1>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="card border-0 py-2">
                        <div class="card-header bg-white border-0 mb-0 pb-0">
                            <h3 class="pb-0 mb-0" style="font-size: 20px; line-height: 33px; font-weight: 500; font-family: 'Open Sans', sans-serif;">Département de Bondoukou</h3>
                        </div>
                        <div class="card-body">
                            <div class="row flex-column ps-3 g-3">
                                <div class="col-md" style="">
                                    <div class="row">
                                        <div class="chart-wrap col-md-12">
                                            <div class="progress-ring">
                                                <div class="content">
                                                    <span class="score">{{ $statistiques['votants'] }}</span> 
                                                    <span class="label">Population électorale</span>
                                                </div>
                                            </div>

                                            <div class="legend">
                                                <div class="legend-item">
                                                    <div class="legend-color" style="background-color: #ff4d4f;"></div>
                                                    <span class="legend-text"> <strong>{{ $votes->sum('vote') }}</strong> Votants</span>
                                                </div>

                                                <div class="legend-item">
                                                    <div class="legend-color" style="background-color: #ff78c8;"></div>
                                                    <span class="legend-text"> <strong>{{ $positiveVotes->sum('vote') }}</strong> Bulletins nuls</span>
                                                </div>
                                                
                                                <div class="legend-item">
                                                    <div class="legend-color" style="background-color: #006c74;"></div>
                                                    <span class="legend-text"> <strong>{{ $blancVotes->sum('vote') }} </strong> Vote blanc</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                                            <style>
                                                /* * RAPPEL DES COULEURS UTILISÉES DANS LE CONIC-GRADIENT:
                                                * Rouge (Dev. front): #ff4d4f
                                                * Rose (Dev. IOS): #ff78c8
                                                * Bleu sarcelle (Non étiqueté 1): #006c74
                                                * Gris clair (Non étiqueté 2): #e0e0e0
                                                */
                                                .chart-wrap {
                                                    /* Ajout de flexbox pour aligner le graphique et la légende côte à côte */
                                                    width: 100%;
                                                    padding: 8px 0px;
                                                    display: flex;
                                                    align-items: center;
                                                    gap: 30px; /* Espace entre le graphique et la légende */
                                                    font-family: 'Open Sans', sans-serif
                                                }

                                                hr {
                                                    background: #fff;
                                                    border: #fff
                                                }

                                                .chart-card {
                                                    background: #f6fbff;
                                                    border-radius: 8px;
                                                    padding: 18px;
                                                    box-shadow: none;
                                                    display: flex;
                                                    flex-direction: column;
                                                    gap: 10px;
                                                    align-items: flex-start;
                                                    width: 100%;
                                                    height: 130px;
                                                }

                                                .progress-ring {
                                                    /* Dimensions du conteneur de l'anneau */
                                                    width: 140px;
                                                    height: 140px;
                                                    border-radius: 50%; /* Rend le conteneur circulaire */
                                                    display: flex;
                                                    justify-content: center;
                                                    align-items: center;
                                                    position: relative; 
                                                    
                                                    /* Simulation des sections de l'anneau (environ 15% / 15% / 10% / 60%) */
                                                    background: conic-gradient(
                                                        #e0e0e0 0%, 
                                                        #e0e0e0 15%, 
                                                        #e0e0e0 15%, 
                                                        #e0e0e0 30%, 
                                                        #e0e0e0 30%, 
                                                        #e0e0e0 40%, 
                                                        #e0e0e0 40%, 
                                                        #e0e0e0 100%
                                                    );
                                                }

                                                /* Le pseudo-élément ::before va créer le trou central (blanc) */
                                                .progress-ring::before {
                                                    content: '';
                                                    position: absolute;
                                                    /* Taille du trou pour une épaisseur d'anneau visuellement similaire à l'image */
                                                    width: calc(100% - 18px); 
                                                    height: calc(100% - 18px);
                                                    background-color: white; /* Couleur du centre */
                                                    border-radius: 50%;
                                                }

                                                /* Le contenu central, réintégré */
                                                .content {
                                                    position: relative;
                                                    z-index: 1; /* Assure que le texte est au-dessus du pseudo-élément ::before */
                                                    display: flex;
                                                    flex-direction: column;
                                                    align-items: center;
                                                    text-align: center;
                                                    /* Ajout d'une marge négative pour centrer parfaitement le texte malgré l'absence de données réelles */
                                                    margin-top: -10px; 
                                                }

                                                .score {
                                                    font-family: Moderat;
                                                    font-size: 22px; /* Augmenté légèrement pour la visibilité */
                                                    font-weight: 600;
                                                    color: black;
                                                    line-height: 1.2;
                                                }

                                                .label {
                                                    font-family: Moderat;
                                                    font-size: 11.5px;
                                                    color: #666; 
                                                    margin-top: 0px; 
                                                }
                                                
                                                /* Styles pour la légende (côté droit) */
                                                .legend {
                                                    display: flex;
                                                    flex-direction: column;
                                                    gap: 10px;
                                                }

                                                .legend-item {
                                                    display: flex;
                                                    align-items: center;
                                                    gap: 8px;
                                                }

                                                .legend-color {
                                                    width: 12px;
                                                    height: 12px;
                                                    border-radius: 30%;
                                                    flex-shrink: 0; /* Empêche le point de couleur d'être redimensionné */
                                                }

                                                .legend-text {
                                                    font-size: 14px;
                                                    color: #333;
                                                    line-height: 1;
                                                }
                                                
                                                /* Styles pour les lignes grisées non étiquetées */
                                                .placeholder-line {
                                                    height: 6px;
                                                    background-color: #e0e0e0;
                                                    border-radius: 3px;
                                                }
                                                
                                                .placeholder-line.long {
                                                    width: 90px;
                                                }
                                                
                                                .placeholder-line.short {
                                                    width: 70px;
                                                }
                                                
                                                .placeholder-wrap {
                                                    display: flex;
                                                    flex-direction: column;
                                                    gap: 5px;
                                                }
                                            </style>
                    <section class="card border-0 mb-4 py-2 candidats">
                        <div class="card-header bg-white border-0 mb-0 pb-0 d-flex justify-content-between">
                            <h3 class="pb-0 mb-0" style="font-size: 20px; line-height: 33px; font-weight: 500; font-family: 'Open Sans', sans-serif;">En tete des élections</h3>
                            <a href="#" class="text-decoration-none text-secondary">Classement</a>
                        </div>
                        <div class="card-body" style="font-family: 'Open Sans', sans-serif;">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 pe-lg-3">
                                    
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm custom-table">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="bg-white"></th>
                                                    @foreach ($candidats as $candidat)
                                                    @if($candidat->votes->sum('vote') == $candidatWithMostVote)
                                                    <th scope="col" class="text-center align-middle col-md-1">
                                                        <img src="{{ $candidat->photo }}" class="img-fluid rounded-circle mb-2 profile-img" alt="Photo de OUATTARA" style="width: 50px; height: 50px; object-fit: cover;">
                                                        <div class="fw-bold" style="font-size: 13px">{{ $candidat->name }}</div>
                                                    </th>
                                                    @endif
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th scope="row" class="text-start bg-light text-nowrap" style="font-family: 'Open sans', sans-serif;">Groupe politique</th> 
                                                    @foreach ($candidats as $candidat)
                                                     @if($candidat->votes->sum('vote') == $candidatWithMostVote)
                                                    <td class="text-center">{{ $candidat->parti }}</td>
                                                    @endif
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="text-start bg-light text-nowrap">Total nombre de votes</th> 
                                                    @foreach ($candidats as $candidat)
                                                        @if($candidat->votes->sum('vote') == $candidatWithMostVote)
                                                    <td class="text-center">{{ $candidat->votes->sum('vote') }}</td>
                                                    @endif
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="text-start bg-light text-nowrap">Pourcentage de votes (%)</th>
                                                    @foreach ($candidats as $candidat)
                                                        @if($candidat->votes->sum('vote') == $candidatWithMostVote)
                                                    <td class="text-center">
                                                        @if ($votes->sum('vote') > 0)
                                                        {{ round((($candidat->votes->sum('vote') / $votes->sum('vote')) * 100), 2) }}%
                                                        @else
                                                            0%
                                                        @endif
                                                    </td>
                                                    @endif
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
            <div class="row g-3 px-4">
                <div class="col-md-12 px-0">
                    <style>
                        /* CSS pour le tableau Sorobango Fusionné */

                        #tableauSorobangoFusion {
                            font-size: 0.75rem;
                            border-collapse: collapse;
                        }

                        /* En-tête principal (CESP SOROBANGO) */
                        .title-header th {
                            background-color: #006400; /* Vert foncé */
                            color: white;
                            padding: 0.75rem;
                            font-size: 1.5rem;
                            border-color: #000 !important;
                        }

                        /* En-têtes (ORD, LIEU DE VOTE, Candidats) */
                        .table-header-main th,
                        .table-header-sub th {
                            background-color: #F8E7C8; /* Beige/Orange clair */
                            color: #000;
                            font-weight: bold;
                            border-color: #000 !important;
                            padding: 0.5rem 0.2rem;
                        }

                        /* Noms des candidats (dernière ligne d'en-tête) */
                        .candidate-names th {
                            background-color: #F8E7C8 !important;
                            white-space: normal;
                            font-weight: normal;
                        }

                        /* Lignes de totaux et pourcentages (couleur de fond vert clair) */
                        .total-row {
                            background-color: #C8E6C9 !important; /* Vert clair */
                            color: #000 !important;
                        }

                        /* Cellules de la première colonne (ORD, LIEU DE VOTE) dans le résumé */
                        .bg-orange {
                            background-color: #F8E7C8 !important;
                        }

                        /* Lignes de Données Détaillées */
                        .data-row td {
                            border-color: #000 !important;
                            padding: 0.2rem;
                            color: #000;
                        }

                        /* Colonnes des scores des candidats (fond vert foncé) */
                        /* Cible les colonnes de Suffrages Exprimés et les scores des candidats (RHDP à INDEPENDANT) */
                        .data-row td:nth-child(12),
                        .data-row td:nth-child(14),
                        .data-row td:nth-child(15),
                        .data-row td:nth-child(16),
                        .data-row td:nth-child(17),
                        .data-row td:nth-child(18),
                        .bg-score {
                            background-color: #006400; /* Vert foncé */
                            color: white;
                        }

                        /* Correction pour les deux premières colonnes fusionnées dans les données détaillées (GRP. POL et LIEU DE VOTE) */
                        .data-row td:first-child {
                            background-color: white; /* Annule l'héritage de la couleur de l'en-tête */
                            color: #000;
                        }

                        /* Dernière ligne spécifique (Rouge) */
                        #tableauSorobangoFusion tbody tr:last-child .bg-danger {
                            background-color: #FF0000 !important; /* Rouge */
                            color: white !important;
                        }

                        /* Correction des cellules non colorées de la dernière ligne */
                        #tableauSorobangoFusion tbody tr:last-child td:not(.bg-danger) {
                            background-color: white;
                            color: #000;
                        }
                    </style>
                    <div class="table-responsive">
                        <div class="mb-3">
                            <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un lieu de vote...">
                        </div>
                        <table class="table table-bordered table-sm text-center align-middle" id="tableauSorobangoFusion">
                            <thead class="title-header">
                                <tr>
                                    <th colspan="100" class="text-start ">CESP SOROBANGO</th>
                                </tr>
                            </thead>
                            
                            <thead>
                                <tr class="table-header-main">
                                    <th rowspan="0" colspan="8" class="col-lieu text-start">LIEU DE VOTE</th>
                                    <th rowspan="0" class="col-bv">BV</th>
                                    <th colspan="3">POPULATION ELECTORALE</th>
                                    <th rowspan="0">PERS. ASTREINTE</th>
                                    <th colspan="3">VOTANTS</th>
                                    <th rowspan="0">TAUX DE PARTICIPA-TION</th>
                                    <th rowspan="0">BULLETINS NULS</th>
                                    <th rowspan="0">SUFFR. EXPRIMÉS</th>
                                    <th rowspan="0">SUFFR. BLANCS</th>
                                    @foreach ($candidats as $candidat)
                                    <th rowspan="0" class="bg-info fw-normal">{{ $candidat->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            
                            <tbody>
                                <tr class="table-success fw-bold text-dark total-row">
                                    <td class="bg-orange text-end" colspan="8">TOTAL</td>
                                    <td>{{ count($nbv) }}</td>
                                    <td colspan="3">{{ $statistiques['votants'] }}</td>
                                    <td>{{ $personnels_abst }}</td>
                                    <td colspan="3">{{ $votes->sum('vote') }}</td>
                                    <td colspan="1"></td>
                                    <td>{{ $positiveVotes->sum('vote') }}</td>
                                    <td>{{ $votes->sum('vote') - $positiveVotes->sum('vote') }}</td>
                                    <td>{{ $blancVotes->sum('vote') }}</td>
                                    @foreach ($candidats as $candidat)
                                    <td class="bg-success text-white">{{ $candidat->votes->sum('vote') }}</td>
                                    @endforeach
                                </tr>
                                <tr class="table-success fw-bold text-dark total-row percentage-row">
                                    <td class="bg-orange text-end" colspan="8">POURCENTAGE</td>
                                    <td colspan="8"></td>
                                    <td>@if ($votes->sum('vote') > 0)
                                            {{ round((($votes->sum('vote') / ($statistiques['votants'])) * 100), 2) }}%
                                        @else
                                            0%
                                        @endif</td>
                                    <td> @if ($votes->sum('vote') > 0)
                                            {{ round((($positiveVotes->sum('vote') / $votes->sum('vote')) * 100), 2) }}%
                                        @else
                                            0%
                                        @endif</td>
                                    <td colspan="1"></td>
                                    <td> @if ($votes->sum('vote') > 0)
                                            {{ round((($blancVotes->sum('vote') / $votes->sum('vote')) * 100), 2) }}%
                                        @else
                                            0%
                                        @endif
                                    </td>
                                    @foreach ($candidats as $candidat)
                                    <td  class="bg-success text-white">
                                        @if ($votes->sum('vote') > 0)
                                            {{ round((($candidat->votes->sum('vote') / $votes->sum('vote')) * 100), 2) }}%
                                        @else
                                            0%
                                        @endif
                                    </td>
                                    @endforeach
                                </tr>
                                @foreach ($event->sps as $sp)
                                @foreach ($sp->lieuvotes as $lv)
                                <tr class="data-row">
                                        <td class="text-start text-uppercase" colspan="8">{{ $lv->intitule }}</td>
                                        <td>0{{ $lv->coins->count() }}</td>
                                        <td colspan="3">{{ $lv->nbrelecteurs }}</td>
                                        <td>{{ $lv->astreintes }}</td>
                                        <td colspan="3">{{ $lv->votes->sum('vote') }}</td>
                                        <td>{{ round((($lv->votes->sum('vote') / $lv->nbrelecteurs) * 100), 2) }}%</td>
                                        <td>{{ $lv->votes->where('candidat_id', 200)->sum('vote') }}</td>
                                        <td>{{ $lv->votes->sum('vote') - count($lv->votes->where('candidat_id', 200)) }}</td>
                                        <td>{{ $lv->votes->where('candidat_id', 300)->sum('vote') }}</td>
                                        @foreach ($candidats as $candidat)
                                            <td class="bg-score">{{ $lv->votes->where('candidat_id', $candidat->id)->sum('vote') }}</td>
                                        @endforeach
                                        </tr>
                                        @endforeach
                                    @endforeach
                            </tbody>
                        </table>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            // 1. Récupérer les éléments
                            const searchInput = document.getElementById('searchInput');
                            const tableBody = document.getElementById('tableauSorobangoFusion').querySelector('tbody');
                            // On sélectionne toutes les lignes de données (celles avec la classe 'data-row')
                            // Assurez-vous d'avoir une classe sur toutes les lignes que vous souhaitez filtrer.
                            // J'utilise ici 'data-row' qui est dans votre exemple (les autres sont 'total-row').
                            const dataRows = tableBody.querySelectorAll('tr.data-row'); 

                            // 2. Définir la fonction de filtrage
                            function filterTable() {
                                // Convertir le texte de recherche en minuscules pour une recherche insensible à la casse
                                const filterText = searchInput.value.toLowerCase(); 

                                // 3. Parcourir toutes les lignes de données
                                dataRows.forEach(row => {
                                    // Dans votre cas, le LIEU DE VOTE est dans la première <td> de la ligne,
                                    // qui a un `colspan="8"`.
                                    const firstCell = row.querySelector('td:first-child');
                                    if (firstCell) {
                                        const cellText = firstCell.textContent || firstCell.innerText;
                                        const rowText = cellText.toLowerCase();

                                        // 4. Afficher/Masquer la ligne
                                        if (rowText.includes(filterText)) {
                                            // Si le texte de la ligne inclut le texte de recherche, afficher la ligne
                                            row.style.display = ''; // Rétablit l'affichage par défaut (comme <tr>)
                                        } else {
                                            // Sinon, masquer la ligne
                                            row.style.display = 'none'; 
                                        }
                                    }
                                });
                            }

                            // 5. Attacher la fonction à l'événement de saisie (chaque frappe de clavier)
                            searchInput.addEventListener('keyup', filterTable);
                        });
                    </script>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection