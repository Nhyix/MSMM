/**
 * ==============================================================================
 * MADOKA MAGICA // MOTOR JRPG ESTILO FINAL FANTASY (CASCARÓN DE DESARROLLO)
 * ==============================================================================
 * Estructura de máquina de estados finitos (FSM) sugerida para que los colaboradores
 * implementen las escenas: Carga -> Título -> Mapa/Hub -> Campo -> Batalla ATB.
 */

(function () {
    'use strict';

    const B = window.RPG_BOOT || {};
    const API = window.RPG_API || 'index.php?action=api';

    // 1. Estado Global del Juego
    const GameState = {
        scene: 'title',
        level: 1,
        exp: 0,
        karma: 0,
        roster: [],
        party: ['madoka', 'homura', 'mami']
    };

    // 2. Máquina de Estados / Gestor de Escenas
    const SceneManager = {
        current: null,
        goto(sceneName) {
            console.log(`🎮 Transición de escena: ${this.current} -> ${sceneName}`);
            document.querySelectorAll('.scene').forEach(el => el.classList.remove('active'));
            const target = document.getElementById(`scene-${sceneName}`);
            if (target) {
                target.classList.add('active');
            }
            this.current = sceneName;
            GameState.scene = sceneName;
        }
    };

    // 3. Sistema de Entrada por Teclado y Controles Retro
    const Input = {
        init() {
            window.addEventListener('keydown', e => {
                switch (e.key) {
                    case 'ArrowUp':
                    case 'w':
                    case 'W':
                        this.trigger('up');
                        break;
                    case 'ArrowDown':
                    case 's':
                    case 'S':
                        this.trigger('down');
                        break;
                    case 'ArrowLeft':
                    case 'a':
                    case 'A':
                        this.trigger('left');
                        break;
                    case 'ArrowRight':
                    case 'd':
                    case 'D':
                        this.trigger('right');
                        break;
                    case 'Enter':
                    case ' ':
                        this.trigger('confirm');
                        break;
                    case 'Escape':
                    case 'x':
                    case 'X':
                        this.trigger('cancel');
                        break;
                }
            });
        },
        trigger(action) {
            console.log(`🕹️ Input detectado: ${action}`);
            // TODO [FASE 6]: Enviar evento al manejador de la escena activa
        }
    };

    // 4. Módulo de Combate ATB (Active Time Battle)
    const BattleEngine = {
        // TODO [FASE 6]: Implementar bucle de tiempo activo
        // atb += (speed / 100) * deltaTime;
        startBattle(enemyGroup) {
            console.log('⚔️ Iniciando combate ATB contra:', enemyGroup);
            SceneManager.goto('battle');
        }
    };

    // 5. Módulo de Exploración de Laberinto (Grid & Fog of War)
    const FieldEngine = {
        // TODO [FASE 6]: Implementar matriz de cuadrícula 2D y niebla de guerra
        startField(actId) {
            console.log(`🗺️ Explorando laberinto del Acto ${actId}`);
            SceneManager.goto('field');
        }
    };

    // 6. Arranque del Motor
    document.addEventListener('DOMContentLoaded', () => {
        Input.init();
        SceneManager.goto('title');
        console.log('✨ Motor JRPG inicializado en modo cascarón.');
    });

    // Exponer para desarrollo y pruebas
    window.RpgEngine = {
        GameState,
        SceneManager,
        BattleEngine,
        FieldEngine
    };
})();
