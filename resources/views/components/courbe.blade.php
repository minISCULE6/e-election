

    <style>
        /* Couleurs basées sur l'image */
:root {
    --primary-red: #e96773; /* Couleur de la ligne du graphique */
    --icon-bg-color: #f0f0f0; /* Fond gris clair pour les icônes */
    --icon-main-color: #5d616d; /* Couleur des icônes (portefeuille, boîte) */
    --icon-check-bg: #e6f7ef; /* Fond vert clair pour l'icône de validation */
    --icon-check-color: #38c172; /* Couleur de l'icône de validation */
    --text-secondary: #6c757d; /* Couleur du texte secondaire */
}

/* Style des icônes dans la colonne de gauche */
.stat-icon-bg {
    background-color: var(--icon-bg-color);
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    /* Imite la forme de l'icône portefeuille */
    border-radius: 6px; 
}

.stat-icon-color {
    color: var(--icon-main-color);
}

/* Style spécifique pour l'icône de validation */
.check-bg {
    background-color: var(--icon-check-bg);
}

.check-icon-color {
    color: var(--icon-check-color);
}

/* Ajustement pour l'icône d'aide */
.help-icon {
    color: var(--text-secondary);
    cursor: pointer;
}

/* Style du conteneur du graphique */
.graph-container {
    border-left: 1px solid #eee; /* Séparateur vertical subtil */
    padding-left: 1rem;
}

/* Zone du graphique pour définir une hauteur */
.chart-area {
    height: 200px; /* Hauteur fixe pour le graphique */
    position: relative;
    overflow: hidden; /* Assure que tout débordement est masqué */
}

/* Styles pour les étiquettes des mois du graphique */
.month-label {
    font-size: 0.75rem;
    fill: var(--text-secondary);
    text-anchor: middle;
}

/* Styles pour les lignes de grille du graphique */
.grid-line {
    stroke: #eee;
    stroke-width: 1;
}

/* Styles pour la ligne et les points du graphique */
.chart-line {
    fill: none;
    stroke: var(--primary-red);
    stroke-width: 2.5; /* Épaisseur de la ligne */
    /* Ajouter un effet de dégradé comme sur l'image si nécessaire */
}

.chart-data-point {
    fill: var(--primary-red);
    stroke: #fff;
    stroke-width: 2;
    r: 4; /* Rayon du point */
}

/* Ajout d'une ligne de référence pour l'axe X */
.x-axis-line {
    stroke: #aaa;
    stroke-width: 1;
}

/* Rendre le conteneur du graphique plus réactif sur les petits écrans */
@media (max-width: 991.98px) {
    .graph-container {
        border-left: none;
        border-top: 1px solid #eee;
        padding-top: 1rem;
        margin-top: 1rem;
    }
}
    </style>
    <div class="card p-3 custom-stats-block border-0 chart-card">
        <div class="row">
            <!--div class="col-lg-4 col-md-12 pe-lg-5">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon-bg me-3 rounded p-2">
                        <i class="fa-solid fa-wallet fa-lg stat-icon-color"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Chiffre d'affaires (12 derniers mois)</div>
                        <div class="h5 fw-bold mb-0">300,00 €</div>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon-bg me-3 rounded p-2">
                        <i class="fa-solid fa-box-open fa-lg stat-icon-color"></i>
                    </div>
                    <div>
                        <div class="text-secondary small d-flex align-items-center">
                            Montant des missions en cours
                            <span class="ms-1 help-icon" data-bs-toggle="tooltip" title="Information sur les missions en cours">
                                <i class="fa-solid fa-circle-question fa-sm"></i>
                            </span>
                        </div>
                        <div class="h5 fw-bold mb-0">25,00 €</div>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon-bg me-3 rounded p-2 check-bg">
                        <i class="fa-solid fa-check fa-lg check-icon-color"></i>
                    </div>
                    <div>
                        <div class="text-secondary small d-flex align-items-center">
                            <span class="fw-bold me-1">2 Missions terminées</span> (12 derniers mois)
                            <span class="ms-1 help-icon" data-bs-toggle="tooltip" title="Information sur les missions terminées">
                                <i class="fa-solid fa-circle-question fa-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>

            </div-->
            <div class="col-lg-4 col-md-12 pe-lg-5">
                <div class="text-secondary small">
                    Trace sur l'évolution du nombre de voix pour <strong>Souleymane ouattara</strong> (Décembre 2025)
                </div>
                <div class="score-card">
                    <div class="circular-progress-container">
                        <svg class="circular-progress" viewBox="0 0 100 100">
                            <circle class="progress-bg" cx="50" cy="50" r="45"></circle>
                            <circle class="progress-bar" cx="50" cy="50" r="45"></circle>
                        </svg>
                        <div class="score-text">
                            <span id="score-value">12 909</span>
                            <span class="score-label">Votes obtenus</span>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                /* CSS pour le style visuel */
                .score-card {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    width: 100%;
                    /* Simule le coin arrondi et le fond clair de l'image */
                    border-radius: 10px;
                    padding: 20px;
                    background-color: transparent; 
                }

                .circular-progress-container {
                    position: relative;
                    width: 150px; /* Taille de l'indicateur */
                    height: 150px;
                }

                .circular-progress {
                    width: 100%;
                    height: 100%;
                    transform: rotate(-90deg); /* Commence la progression en haut */
                }

                .progress-bg {
                    fill: none;
                    stroke: #f0f0f0; /* Couleur claire de l'anneau extérieur (presque blanc/très clair) */
                    stroke-width: 5;
                }

                .progress-bar {
                    fill: none;
                    stroke: #ff0000; /* Couleur rouge vif pour la progression */
                    stroke-width: 5;
                    stroke-linecap: round; /* Extrémité arrondie, si vous le souhaitez */
                    /* Ces deux propriétés sont essentielles pour l'animation et le dessin du cercle */
                    stroke-dasharray: 282.7; /* 2 * pi * 45 (rayon) ≈ 282.7, la longueur totale du cercle */
                    stroke-dashoffset: 282.7; /* Commence à être vide, sera ajusté par JS */
                    transition: stroke-dashoffset 0.5s ease-out;
                }

                .score-text {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    text-align: center;
                    line-height: 1.2;
                }

                #score-value {
                    display: block;
                    font-size: 24px; /* Taille pour le nombre */
                    font-weight: bold;
                    color: #333; /* Couleur sombre */
                }

                .score-label {
                    display: block;
                    font-size: 14px; /* Taille pour 'points' */
                    color: #888; /* Couleur grise pour 'points' */
                    text-transform: lowercase;
                }
            </style>

            <script>
                // JavaScript pour calculer et appliquer la progression
                document.addEventListener('DOMContentLoaded', (event) => {
                    const scoreValue = 12909;
                    // Définir une valeur maximale pour calculer le pourcentage (ajustez selon votre contexte)
                    const maxScore = 20000; 
                    
                    // Calcule du pourcentage de progression
                    const percentage = (scoreValue / maxScore) * 100;

                    // Récupération de l'élément progress bar
                    const progressBar = document.querySelector('.progress-bar');
                    
                    // La circonférence est la longueur totale du cercle (2 * pi * r), qui est 282.7
                    const circumference = 2 * Math.PI * 45; 
                    
                    // Calcul de l'offset: 
                    // stroke-dashoffset = circumference - (percentage / 100) * circumference
                    const offset = circumference - (percentage / 100) * circumference;

                    // Mise à jour de l'affichage de la valeur des points
                    document.getElementById('score-value').textContent = scoreValue.toLocaleString('fr-FR');
                    
                    // Application de l'offset pour afficher la progression
                    progressBar.style.strokeDashoffset = offset;
                });
            </script>

            <div class="col-lg-8 col-md-12 graph-container">
                <div class="text-secondary small mb-2">
                    Trace sur l'évolution du nombre de voix pour <strong>Souleymane ouattara</strong> (Décembre 2025)
                </div>
                <div id="revenue-chart" class="chart-area">
                    <svg id="chart-svg" viewBox="0 0 800 250" preserveAspectRatio="none" width="100%" height="100%"></svg>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
        // 1. Initialiser les tooltips Bootstrap pour les icônes d'aide
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        // 2. Génération du graphique SVG (Simulation)
        const svg = document.getElementById('chart-svg');
        const svgWidth = 800; // Basé sur viewBox
        const svgHeight = 250; // Basé sur viewBox

        const months = ['Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc', 'Janv', 'Févr', 'Mars', 'Avr', 'Mai', 'Juin'];
        const numMonths = months.length;

        // Simulation des données: 11 mois à 0, puis un pic
        const dataPoints = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 100, 100];
        const maxData = 100;
        const paddingY = 20; // Marge en haut et en bas
        const paddingX = 40; // Marge à gauche et à droite pour ne pas coller

        // Calcul de l'échelle
        const chartHeight = svgHeight - 2 * paddingY;
        const chartWidth = svgWidth - 2 * paddingX;
        const xStep = chartWidth / (numMonths - 1);

        // Fonction pour créer un élément SVG
        const createSvgElement = (tag, attributes = {}) => {
            const el = document.createElementNS('http://www.w3.org/2000/svg', tag);
            for (const key in attributes) {
                el.setAttribute(key, attributes[key]);
            }
            return el;
        };

        // --- Lignes de grille (Horizontales) ---
        const numGridLines = 5; // Nombre de lignes horizontales (incluant l'axe X)
        for (let i = 0; i < numGridLines; i++) {
            const y = paddingY + (chartHeight / (numGridLines - 1)) * i;
            const line = createSvgElement('line', {
                class: 'grid-line',
                x1: paddingX,
                y1: y,
                x2: svgWidth - paddingX,
                y2: y
            });
            svg.appendChild(line);
        }

        // --- Axe X (Ligne du bas) ---
        const xAxisLine = createSvgElement('line', {
            class: 'x-axis-line',
            x1: paddingX,
            y1: svgHeight - paddingY,
            x2: svgWidth - paddingX,
            y2: svgHeight - paddingY
        });
        // Remplacer la dernière ligne de grille par une ligne plus marquée si la grille est trop légère
        // Optionnel: svg.appendChild(xAxisLine); 

        // --- Ligne du graphique (Path) ---
        let pathD = 'M '; // Initialiser la chaîne de caractères du chemin SVG
        const dataPointsArray = [];

        dataPoints.forEach((data, index) => {
            // Calcul des coordonnées
            const x = paddingX + xStep * index;
            const y = svgHeight - paddingY - (data / maxData) * chartHeight; // Inversion de l'axe Y

            pathD += `${x} ${y}${index === numMonths - 1 ? '' : ' L '}`;
            dataPointsArray.push({x, y});
        });

        const chartPath = createSvgElement('path', {
            class: 'chart-line',
            d: pathD
        });
        svg.appendChild(chartPath);

        // --- Étiquettes des mois (Axe X) ---
        months.forEach((month, index) => {
            const x = paddingX + xStep * index;
            const y = svgHeight - paddingY + 15; // Positionnement sous l'axe X

            const label = createSvgElement('text', {
                class: 'month-label',
                x: x,
                y: y
            });
            label.textContent = month;
            svg.appendChild(label);
        });

        // --- Points de données (Cercles) ---
        dataPointsArray.forEach((point, index) => {
            const circle = createSvgElement('circle', {
                class: 'chart-data-point',
                cx: point.x,
                cy: point.y,
                r: (index === dataPoints.length - 1) ? 5 : 4 // Dernier point plus gros
            });

            // Simuler le point vide pour les 11 premiers mois (pas de contour blanc)
            if (dataPoints[index] === 0) {
                circle.setAttribute('r', 2);
                circle.style.stroke = 'var(--primary-red)';
                circle.style.strokeWidth = '1.5';
                circle.style.fill = 'white';
            }
            
            // Simuler les gros points pleins sur le pic
            if (dataPoints[index] === 100) {
                circle.style.stroke = 'white';
                circle.style.strokeWidth = '2';
                circle.style.fill = 'var(--primary-red)';
                circle.setAttribute('r', 4);
            }

            svg.appendChild(circle);
        });
    });
    </script>
