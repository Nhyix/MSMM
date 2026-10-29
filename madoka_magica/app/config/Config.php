<?php
/**
 * ==============================================================================
 * MAHOU SHOUJO MADOKA MAGICA // CONFIGURACIÓN BASE (CASCARÓN)
 * ==============================================================================
 */

declare(strict_types=1);

namespace App\Config;

class Config {
    public const APP_NAME = 'Madoka Magica: Walpurgisnacht Rising';
    public const APP_VERSION = '1.0.0-dev';

    /**
     * Paletas temáticas dinámicas sugeridas para los 7 roles canónicos
     * TODO [FASE 3]: Personalizar o expandir las paletas y emblemas por rol
     */
    public const ROLES = [
        'madoka' => [
            'name' => 'Madoka Kaname',
            'title' => 'Diosa de la Esperanza',
            'palette_name' => 'Rosa Salvador',
            'primary' => '#ff69b4',
            'accent' => '#ffd1dc',
            'bg' => '#1a0b14',
            'emblem_key' => 'soulgem_madoka'
        ],
        'homura' => [
            'name' => 'Homura Akemi',
            'title' => 'Viajera del Tiempo',
            'palette_name' => 'Púrpura Carmesí',
            'primary' => '#9333ea',
            'accent' => '#c084fc',
            'bg' => '#0f0817',
            'emblem_key' => 'shield_homura'
        ],
        'mami' => [
            'name' => 'Mami Tomoe',
            'title' => 'Veterana de Mitakihara',
            'palette_name' => 'Oro Tirolés',
            'primary' => '#f59e0b',
            'accent' => '#fde68a',
            'bg' => '#171106',
            'emblem_key' => 'floret_mami'
        ],
        'sayaka' => [
            'name' => 'Sayaka Miki',
            'title' => 'Espadachina Melancólica',
            'palette_name' => 'Azul Melodía',
            'primary' => '#0284c7',
            'accent' => '#7dd3fc',
            'bg' => '#061118',
            'emblem_key' => 'clef_sayaka'
        ],
        'kyoko' => [
            'name' => 'Kyoko Sakura',
            'title' => 'Lanza Fugitiva',
            'palette_name' => 'Rojo Pasión',
            'primary' => '#e11d48',
            'accent' => '#fda4af',
            'bg' => '#18070b',
            'emblem_key' => 'spear_kyoko'
        ],
        'nagisa' => [
            'name' => 'Nagisa Momoe',
            'title' => 'Niña de Queso y Burbujas',
            'palette_name' => 'Crema Pâtisserie',
            'primary' => '#ea580c',
            'accent' => '#fed7aa',
            'bg' => '#180d07',
            'emblem_key' => 'charlotte_nagisa'
        ],
        'kyubey' => [
            'name' => 'Kyubey',
            'title' => 'Incubador del Entropía',
            'palette_name' => 'Contrato Cósmico',
            'primary' => '#ffffff',
            'accent' => '#f43f5e',
            'bg' => '#090d16',
            'emblem_key' => 'ring_incubator'
        ]
    ];

    public static function getRoleTheme(string $roleKey): array {
        return self::ROLES[$roleKey] ?? self::ROLES['madoka'];
    }
}
