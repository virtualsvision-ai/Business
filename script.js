/**
 * Business HQ – Upgrade System
 * Gestion de l'état des cartes (locked/unlocked),
 * persistance via localStorage, barre de progression.
 */

(function () {
    'use strict';

    // ---- Clé de stockage local ----
    var STORAGE_KEY = 'businesshq_state';

    // ---- Références DOM ----
    var cards            = document.querySelectorAll('.upgrade-card');
    var levelBlocks      = document.querySelectorAll('.level-block');
    var progressBar      = document.getElementById('global-progress');
    var progressText     = document.getElementById('progress-text');
    var unlockedCountEl  = document.getElementById('unlocked-count');
    var currentLevelEl   = document.getElementById('current-level');

    var totalCards = cards.length;

    // ---- Charger l'état sauvegardé ----
    function loadState() {
        try {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                return JSON.parse(saved);
            }
        } catch (e) {
            // localStorage indisponible ou corrompu
        }
        return {};
    }

    // ---- Sauvegarder l'état ----
    function saveState(state) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (e) {
            // silencieux
        }
    }

    // ---- Appliquer l'état visuel d'une carte ----
    function applyCardState(card, unlocked) {
        if (unlocked) {
            card.classList.remove('locked');
            card.classList.add('unlocked');
            card.querySelector('.status-text').textContent = 'Actif';
        } else {
            card.classList.remove('unlocked');
            card.classList.add('locked');
            card.querySelector('.status-text').textContent = 'Verrouillé';
        }
    }

    // ---- Calculer le niveau max complété ----
    function computeMaxLevel() {
        var maxCompleted = -1;
        levelBlocks.forEach(function (block) {
            var level       = parseInt(block.getAttribute('data-level'), 10);
            var levelCards   = block.querySelectorAll('.upgrade-card');
            var allUnlocked  = true;

            levelCards.forEach(function (c) {
                if (c.classList.contains('locked')) {
                    allUnlocked = false;
                }
            });

            // Marquer le bloc comme complet ou non
            block.setAttribute('data-completed', allUnlocked ? 'true' : 'false');

            if (allUnlocked && level > maxCompleted) {
                maxCompleted = level;
            }
        });
        return maxCompleted;
    }

    // ---- Mettre à jour les stats globales ----
    function updateStats() {
        var unlocked = document.querySelectorAll('.upgrade-card.unlocked').length;
        var pct      = totalCards > 0 ? Math.round((unlocked / totalCards) * 100) : 0;

        // Barre de progression
        progressBar.style.width = pct + '%';
        progressText.textContent = pct + '%';

        // Compteur
        unlockedCountEl.textContent = unlocked + ' / ' + totalCards;

        // Niveau max
        var maxLevel = computeMaxLevel();
        currentLevelEl.textContent = maxLevel >= 0 ? maxLevel : '—';
    }

    // ---- Initialisation ----
    var state = loadState();

    cards.forEach(function (card) {
        var id       = card.getAttribute('data-card-id');
        var unlocked = state[id] === true;
        applyCardState(card, unlocked);

        // Gestionnaire de clic
        card.addEventListener('click', function () {
            var isUnlocked = card.classList.contains('unlocked');

            if (isUnlocked) {
                // Verrouiller
                applyCardState(card, false);
                state[id] = false;

                // Animation
                card.classList.add('just-locked');
                setTimeout(function () {
                    card.classList.remove('just-locked');
                }, 300);
            } else {
                // Déverrouiller
                applyCardState(card, true);
                state[id] = true;

                // Animation
                card.classList.add('just-unlocked');
                setTimeout(function () {
                    card.classList.remove('just-unlocked');
                }, 400);
            }

            saveState(state);
            updateStats();
        });
    });

    // Premier calcul
    updateStats();
})();
