<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business HQ – Upgrade System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ============================================================
     HEADER – HQ Status Bar
     ============================================================ -->
<header class="hq-header">
    <div class="hq-title">
        <span class="hq-icon">⬡</span>
        <h1>BUSINESS HQ</h1>
        <span class="hq-subtitle">Système d'Upgrade</span>
    </div>
    <div class="hq-stats">
        <div class="stat-block">
            <span class="stat-label">Niveau atteint</span>
            <span class="stat-value" id="current-level">0</span>
        </div>
        <div class="stat-block">
            <span class="stat-label">Upgrades actifs</span>
            <span class="stat-value" id="unlocked-count">0 / 0</span>
        </div>
        <div class="progress-bar-container">
            <div class="progress-bar" id="global-progress"></div>
            <span class="progress-text" id="progress-text">0%</span>
        </div>
    </div>
</header>

<!-- ============================================================
     MAIN – Upgrade Tree
     ============================================================ -->
<main class="upgrade-tree">

<?php
/**
 * Arbre d'upgrade – données statiques.
 * Chaque niveau contient un titre, une description courte,
 * et une liste de cartes (upgrades).
 */
$levels = [
    [
        'id'    => 0,
        'title' => 'Acquisition',
        'tag'   => 'FONDATION',
        'color' => '#3b82f6',
        'stat'  => 'Leads générés',
        'cards' => [
            [
                'id'   => 'google-ads',
                'name' => 'Google Ads',
                'icon' => '🎯',
                'desc' => 'Campagnes d\'acquisition payante pour générer du trafic qualifié vers les landing pages.',
            ],
            [
                'id'   => 'landing-pages',
                'name' => 'Landing Pages',
                'icon' => '📄',
                'desc' => 'Pages de capture optimisées pour convertir les visiteurs en leads.',
            ],
        ],
    ],
    [
        'id'    => 1,
        'title' => 'Lecture des problèmes',
        'tag'   => 'DIAGNOSTIC',
        'color' => '#8b5cf6',
        'stat'  => 'Dysfonctionnements identifiés',
        'cards' => [
            [
                'id'   => 'analyse-dysfonctionnements',
                'name' => 'Analyse des dysfonctionnements',
                'icon' => '🔍',
                'desc' => 'Cartographie des points de friction et des pertes dans le parcours client.',
            ],
            [
                'id'   => 'leads-non-rappeles',
                'name' => 'Leads non rappelés',
                'icon' => '📵',
                'desc' => 'Détection des leads entrants qui n\'ont jamais été recontactés.',
            ],
            [
                'id'   => 'devis-oublies',
                'name' => 'Devis oubliés',
                'icon' => '📋',
                'desc' => 'Identification des devis envoyés sans relance ni suivi.',
            ],
            [
                'id'   => 'suivi-absent',
                'name' => 'Suivi absent',
                'icon' => '👻',
                'desc' => 'Repérage des clients sans aucun suivi post-prestation.',
            ],
        ],
    ],
    [
        'id'    => 2,
        'title' => 'Atelier d\'automatisation',
        'tag'   => 'CONSTRUCTION',
        'color' => '#f59e0b',
        'stat'  => 'Automatisations actives',
        'cards' => [
            [
                'id'   => 'modules-make-ia',
                'name' => 'Modules Make / IA',
                'icon' => '⚙️',
                'desc' => 'Scénarios Make.com et modules IA pour automatiser les tâches récurrentes.',
            ],
            [
                'id'   => 'blocs-reutilisables',
                'name' => 'Blocs réutilisables',
                'icon' => '🧱',
                'desc' => 'Composants modulaires réutilisables d\'un client à l\'autre.',
            ],
            [
                'id'   => 'auto-problemes',
                'name' => 'Auto. basée sur problèmes',
                'icon' => '🔄',
                'desc' => 'Automatisation ciblée construite à partir des problèmes récurrents identifiés.',
            ],
        ],
    ],
    [
        'id'    => 3,
        'title' => 'Bibliothèque de solutions',
        'tag'   => 'ARSENAL',
        'color' => '#10b981',
        'stat'  => 'Solutions disponibles',
        'cards' => [
            [
                'id'   => 'templates',
                'name' => 'Templates',
                'icon' => '📐',
                'desc' => 'Modèles prêts à l\'emploi pour déployer rapidement des solutions éprouvées.',
            ],
            [
                'id'   => 'sop',
                'name' => 'SOP',
                'icon' => '📘',
                'desc' => 'Procédures opérationnelles standard documentées et reproductibles.',
            ],
            [
                'id'   => 'flows-reutilisables',
                'name' => 'Flows réutilisables',
                'icon' => '🔗',
                'desc' => 'Workflows complets testés et prêts à être dupliqués pour de nouveaux projets.',
            ],
        ],
    ],
    [
        'id'    => 4,
        'title' => 'Offres packagées',
        'tag'   => 'COMMERCE',
        'color' => '#ef4444',
        'stat'  => 'Offres actives',
        'cards' => [
            [
                'id'   => 'packs-standards',
                'name' => 'Packs standards',
                'icon' => '📦',
                'desc' => 'Offres productisées avec périmètre, prix et livrables définis.',
            ],
            [
                'id'   => 'capacites-business',
                'name' => 'Capacités business',
                'icon' => '💼',
                'desc' => 'Compétences et capacités vendables identifiées et structurées.',
            ],
        ],
    ],
    [
        'id'    => 5,
        'title' => 'Source chaude',
        'tag'   => 'ÉNERGIE',
        'color' => '#f97316',
        'stat'  => 'Stabilité du système',
        'cards' => [
            [
                'id'   => 'confort',
                'name' => 'Confort',
                'icon' => '🛋️',
                'desc' => 'Réduction de la charge cognitive grâce aux automatisations en place.',
            ],
            [
                'id'   => 'reduction-chaos',
                'name' => 'Réduction du chaos',
                'icon' => '🌀',
                'desc' => 'Moins d\'urgences, moins de trous dans la raquette, plus de prévisibilité.',
            ],
            [
                'id'   => 'stabilite-mentale',
                'name' => 'Stabilité mentale',
                'icon' => '🧠',
                'desc' => 'Espace mental libéré pour la réflexion stratégique et la créativité.',
            ],
        ],
    ],
    [
        'id'    => 6,
        'title' => 'Salle de contrôle',
        'tag'   => 'MAÎTRISE',
        'color' => '#06b6d4',
        'stat'  => 'Vision complète',
        'cards' => [
            [
                'id'   => 'vision-long-terme',
                'name' => 'Vision long terme',
                'icon' => '🔭',
                'desc' => 'Capacité à planifier sur 6-12 mois avec clarté et confiance.',
            ],
            [
                'id'   => 'choix-upgrades',
                'name' => 'Choix des prochains upgrades',
                'icon' => '🗺️',
                'desc' => 'Savoir exactement quoi construire ensuite en fonction de l\'impact.',
            ],
            [
                'id'   => 'vue-globale',
                'name' => 'Vue globale du système',
                'icon' => '🏰',
                'desc' => 'Vision d\'ensemble de toute la machine business, interconnexions comprises.',
            ],
        ],
    ],
];

// Render de l'arbre d'upgrade
foreach ($levels as $level):
    $levelId = $level['id'];
?>

    <!-- Connecteur vertical entre niveaux -->
    <?php if ($levelId > 0): ?>
    <div class="connector">
        <div class="connector-line" style="--level-color: <?= $level['color'] ?>"></div>
        <div class="connector-node" style="--level-color: <?= $level['color'] ?>"></div>
    </div>
    <?php endif; ?>

    <!-- Bloc de niveau -->
    <section class="level-block" data-level="<?= $levelId ?>">

        <!-- En-tête du niveau -->
        <div class="level-header" style="--level-color: <?= $level['color'] ?>">
            <span class="level-tag"><?= $level['tag'] ?></span>
            <h2 class="level-title">
                <span class="level-number">NV.<?= $levelId ?></span>
                <?= htmlspecialchars($level['title']) ?>
            </h2>
            <span class="level-stat"><?= htmlspecialchars($level['stat']) ?></span>
        </div>

        <!-- Grille des cartes -->
        <div class="cards-grid">
            <?php foreach ($level['cards'] as $card): ?>
            <div class="upgrade-card locked"
                 data-card-id="<?= $card['id'] ?>"
                 data-level="<?= $levelId ?>"
                 style="--level-color: <?= $level['color'] ?>">

                <div class="card-lock-icon">🔒</div>

                <div class="card-icon"><?= $card['icon'] ?></div>
                <h3 class="card-name"><?= htmlspecialchars($card['name']) ?></h3>

                <div class="card-tooltip">
                    <?= htmlspecialchars($card['desc']) ?>
                </div>

                <div class="card-status">
                    <span class="status-dot"></span>
                    <span class="status-text">Verrouillé</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </section>

<?php endforeach; ?>

</main>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="hq-footer">
    <p>Business HQ – Progression System v1.0</p>
    <p class="footer-hint">Cliquez sur une carte pour changer son état</p>
</footer>

<script src="script.js"></script>
</body>
</html>
