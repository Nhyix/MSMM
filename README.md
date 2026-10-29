<div align="center">

# ✧ ＭＡＨＯＵ ＳＨＯＵＪＯ ＭＡＤＯＫＡ ＭＡＧＩＣＡ ✧
### ⚔️ CÓDICE DEL LABERINTO & MOTOR JRPG FINAL FANTASY ATB ⚔️
*Suite Integral de Preservación Karmica y Juego de Rol por Turnos Activos*

---

<!-- PROGRESS_DASHBOARD_START -->
<div align="center">

[![Progreso Global](https://img.shields.io/badge/PROGRESO_GLOBAL-100.0%25-22c55e?style=for-the-badge&logo=target&logoColor=white)](#-matriz-maestra-de-tareas-to-do)
[![Tareas Completadas](https://img.shields.io/badge/TAREAS_COMPLETADAS-46%2F46-0ea5e9?style=for-the-badge&logo=checkmarx&logoColor=white)](#-matriz-maestra-de-tareas-to-do)
[![Arquitectura](https://img.shields.io/badge/ARQUITECTURA-MVC_PHP_8_%2B_ES6_%2B_ATB-9333ea?style=for-the-badge&logo=php&logoColor=white)](#)
[![Última Sincronización](https://img.shields.io/badge/SINCRONIZADO-2026--10--29%2004%3A05%3A50%20UTC-ec4899?style=for-the-badge&logo=githubactions&logoColor=white)](#)

### 📈 Visualizador de Avance en Tiempo Real

```text
Progreso General: [████████████████████████] 100.0% (46/46 Hitos)
Estado Actual:   ✨ PROYECTO COMPLETADO AL 100% ✨
```

</div>

#### 📊 Avance Desglosado por Módulos y Épicas

| Módulo / Épica | Tag | Hitos | Progreso Visual | % | Estado |
| :--- | :---: | :---: | :--- | :---: | :---: |
| 🏛️ **Arquitectura Base & Modelado SQL** | `CORE-SQL` | **5/5** | `████████████████` | **100%** | 🟢 **Completado** |
| ⚡ **Motor MVC PHP & Rutas Seguras** | `BACKEND` | **5/5** | `████████████████` | **100%** | 🟢 **Completado** |
| 🎭 **Autenticación, Roles & Paletas Dinámicas** | `ROLES-THEME` | **6/6** | `████████████████` | **100%** | 🟢 **Completado** |
| 🌸 **Frontend Gótico, SVG & Animaciones Paper-Cutout** | `UI-PAPER` | **5/5** | `████████████████` | **100%** | 🟢 **Completado** |
| 🎵 **Motor de Audio Procedural (Web Audio API)** | `AUDIO-SYNTH` | **5/5** | `████████████████` | **100%** | 🟢 **Completado** |
| ⚔️ **Motor JRPG Estilo Final Fantasy (ATB & Field)** | `JRPG-ATB` | **9/9** | `████████████████` | **100%** | 🟢 **Completado** |
| 📦 **Gestor de Assets & Carga Dinámica** | `ASSETS-MGR` | **6/6** | `████████████████` | **100%** | 🟢 **Completado** |
| 🛡️ **QA, Seguridad, Documentación & Despliegue** | `QA-DEPLOY` | **5/5** | `████████████████` | **100%** | 🟢 **Completado** |

> 🤖 **Detección Automática Activa**: Este dashboard se recalcula automáticamente en cada commit mediante el hook local de Git y la GitHub Action `.github/workflows/progress-tracker.yml` al marcar casillas `- [x]` en la sección de tareas.
<!-- PROGRESS_DASHBOARD_END -->

---

</div>

## 📖 Visión General del Proyecto

Este repositorio contiene la arquitectura completa de una suite interactiva inspirada en el universo de **Puella Magi Madoka Magica // Walpurgisnacht: Rising (Kaiten)**, construida **100% con tecnologías web estándar nativas** (PHP 8.2+, JavaScript Moderno ES6+, CSS3 Avanzado y MySQL) sin depender de frameworks monolíticos ni código generado a ciegas por IA.

El ecosistema se divide en dos módulos interconectados:
1. **El Códice de Mitakihara (`/madoka_magica`)**: Aplicación web con inicio de sesión seguro, control de roles (Madoka, Homura, Mami, Sayaka, Kyoko, Nagisa, Kyubey), dos secciones temáticas con estética contrastante (el santuario brillante de las *Chicas Mágicas* vs. el laberinto decadente y depresivo de las *Brujas* con animación *paper-cutout* estilo Gekidan Inu Curry) y un sistema de audio ambiental mediante la **Web Audio API**.
2. **Crónicas del Laberinto (`/madoka_rpg`)**: Un videojuego JRPG completo al más puro estilo **Final Fantasy Clásico (SNES/PSX)** con ventanas azuladas de doble marco, cursor retro `☞`, sistema de combate por **Tiempo Activo (ATB)**, límites (*Doppels*), exploración de laberintos por cuadrícula con **niebla de guerra**, y un **Gestor Dinámico de Assets** para cargar, previsualizar y reemplazar imágenes y música al vuelo.

---

## 👥 Equipo de Colaboradores & Roles

| Avatar | Colaborador / GitHub | Rol Principal | Módulos Asignados | Estado |
| :---: | :--- | :--- | :--- | :---: |
| 🌸 | **@LeadArchitect** | Arquitecto de Software & DB | Fase 1, 2, 8 | 🟢 Activo |
| ⏳ | **@EngineDev** | Desarrollador de Motor JRPG | Fase 5, 6 | 🟢 Activo |
| 🎀 | **@FrontendStylist** | Diseñador UI/UX & Paper-Cutout | Fase 3, 4 | 🟢 Activo |
| 🐈 | **@AssetMaster** | Audio, Assets & Seguridad | Fase 5, 7 | 🟢 Activo |
| 🕯️ | *Disponible para Colaborador* | QA, Testing & Balance de Juego | Fase 6, 8 | 🟡 Vacante |

> 💡 **¿Quieres colaborar?** Lee la sección [Cómo Colaborar](#-guía-para-colaboradores) y toma una tarea libre de la matriz inferior.

---

## 📋 MATRIZ MAESTRA DE TAREAS (TO-DO)
> *Esta lista es monitoreada automáticamente. Al completar una tarea, marca la casilla con una `x` (`- [x]`) y realiza tu commit. El dashboard superior actualizará de inmediato las barras y porcentajes.*

### Fase 1: Arquitectura Base & Modelado SQL
- [x] **[SQL-01]** Diseñar esquema relacional para el Códice (`users`, `characters`, `witches`, `sessions`, `contracts`).
- [x] **[SQL-02]** Diseñar esquema relacional del RPG (`rpg_profiles`, `rpg_inventory`, `rpg_save_states`, `rpg_achievements`).
- [x] **[SQL-03]** Implementar restricciones de clave foránea e índices de optimización para consultas de laberintos.
- [x] **[SQL-04]** Crear scripts de semillas (*seeders*) con los datos canónicos de las 6 chicas mágicas y las brujas.
- [x] **[SQL-05]** Crear script maestro de inicialización unificada (`database/init_all_databases.sql`).

### Fase 2: Motor MVC PHP & Rutas Seguras
- [x] **[PHP-01]** Implementar enrutador frontal (`index.php`) con sistema de acciones limpias sin frameworks.
- [x] **[PHP-02]** Configurar cargador automático de clases (Autoloader nativo compatible con PSR-4).
- [x] **[PHP-03]** Diseñar clase Singleton de conexión segura PDO con manejo estricto de excepciones y UTF-8.
- [x] **[PHP-04]** Crear sistema de controladores base y vistas modulares desacopladas con layouts reutilizables.
- [x] **[PHP-05]** Construir capa de seguridad: Sanitización de entradas, prevención contra XSS y blindaje contra inyecciones SQL.

### Fase 3: Autenticación, Roles & Paletas Dinámicas
- [x] **[AUTH-01]** Sistema de autenticación con contraseñas cifradas vía `password_hash()` (Bcrypt).
- [x] **[AUTH-02]** Middleware de verificación de sesión activa que impida cualquier acción a usuarios no autenticados.
- [x] **[AUTH-03]** Motor de cambio de rol dinámico entre las 6 chicas mágicas y Kyubey.
- [x] **[AUTH-04]** Inyector de variables CSS en el DOM que muta la paleta de colores global según el rol activo.
- [x] **[AUTH-05]** Separación tajante de dos reinos: *Puella Magi* (brillante, esperanzador) vs. *Brujas* (depresivo, sepulcral).
- [x] **[AUTH-06]** Limpieza integral de terminología técnica en vistas (cero menciones a bases de datos o phpMyAdmin).

### Fase 4: Frontend Gótico, SVG & Animaciones Paper-Cutout
- [x] **[UI-01]** Generador de emblemas vectoriales SVG canónicos para Soul Gems y Grief Seeds.
- [x] **[UI-02]** Implementación de elementos visuales recortados (*paper-cutout*) inspirados en Gekidan Inu Curry.
- [x] **[UI-03]** Animaciones CSS personalizadas: rotación lenta de engranajes, parpadeo de ojos siniestros y balanceo flotante.
- [x] **[UI-04]** Efecto de "Detención del Tiempo" con filtro monocromático y rotación del escudo de Homura.
- [x] **[UI-05]** Barra de navegación flotante fija y compacta que no obstruye ningún elemento del contenido.

### Fase 5: Motor de Audio Procedural (Web Audio API)
- [x] **[AUD-01]** Crear módulo de audio sintetizado en JavaScript nativo usando `AudioContext` de HTML5.
- [x] **[AUD-02]** Sintetizador de campanas de cristal y melodías chiptune de 16-bits para la pantalla de título y ciudad.
- [x] **[AUD-03]** Generador de efectos de sonido procedurales para cursor retro, confirmación, error y golpe físico.
- [x] **[AUD-04]** Algoritmo de la caja musical de Walpurgisnacht en clave menor depresiva.
- [x] **[AUD-05]** Manejo de desbloqueo de audio ante las políticas de auto-reproducción de navegadores modernos.

### Fase 6: Motor JRPG Estilo Final Fantasy (ATB & Field)
- [x] **[RPG-01]** Estructura visual de ventanas estilo Final Fantasy clásico (doble bisel dorado, fondo azul degradado, esquinas).
- [x] **[RPG-02]** Sistema de cursor animado `☞` con navegación por teclado (<kbd>↑</kbd><kbd>↓</kbd><kbd>Enter</kbd><kbd>Esc</kbd>) y mouse.
- [x] **[RPG-03]** Motor de combate por Tiempo Activo (ATB) con cálculo continuo de velocidad individual por combatiente.
- [x] **[RPG-04]** Menú de batalla clásico: Atacar, Magia con MP, Doppel / Límite acumulativo, Objetos, Defensa y Huida.
- [x] **[RPG-05]** Generador de números de daño emergente, golpes críticos con sacudida de pantalla y números verdes de cura.
- [x] **[RPG-06]** Generador de laberintos de cuadrícula procedural con niebla de guerra (*Fog of War*) y revelado dinámico.
- [x] **[RPG-07]** Círculos mágicos de guardado que restauran la pureza de las Soul Gems y puntos de salvado local.
- [x] **[RPG-08]** Tienda de contratos de Kyubey para adquirir Grief Seeds y reliquias mediante Fragmentos de Karma.
- [x] **[RPG-09]** Fanfarria de victoria con reparto de EXP, subida de nivel (*Level Up!*), MVP y cálculo de botín.

### Fase 7: Gestor de Assets & Carga Dinámica
- [x] **[AST-01]** Registro de 48 ranuras de recursos identificables (retratos, battlers, familiares, jefes, fondos, BGM, SFX).
- [x] **[AST-02]** Controlador PHP de subida de archivos con validación estricta de extensiones y tipos MIME (`finfo`).
- [x] **[AST-03]** Interfaz modal en el juego con pestañas por categoría y soporte para arrastrar y soltar (*drag & drop*).
- [x] **[AST-04]** Previsualización inmediata en tiempo real y reemplazo sin requerir recargar la página.
- [x] **[AST-05]** Función de restablecimiento individual o masivo hacia los sprites y sonidos predeterminados.
- [x] **[AST-06]** Carpeta física de almacenamiento desacoplada (`assets/custom/`) con guía de nombres `LEEME.txt`.

### Fase 8: QA, Seguridad, Documentación & Despliegue
- [x] **[QA-01]** Verificación de compatibilidad con PHP 8.1, 8.2 y 8.3 en entorno XAMPP sin advertencias ni errores.
- [x] **[QA-02]** Verificación de compatibilidad en resoluciones móviles, tablets y monitores Ultrawide.
- [x] **[QA-03]** Script de monitoreo y generación automática del dashboard de progreso (`scripts/update_progress.js`).
- [x] **[QA-04]** GitHub Action workflow para sincronizar el progreso tras cada push o pull request.
- [x] **[QA-05]** Creación del manual paso a paso de ingeniería para replicar este proyecto sin IA (`TODO_GUIDE.md`).

---

## 🛠️ Cómo Replicar Este Proyecto Desde Cero y Sin IA (Metodología)

Si vas a construir una plataforma interactiva y un videojuego JRPG similar desde cero con un equipo humano, esta es la secuencia de ingeniería recomendada:

```
┌────────────────────────────────────────────────────────────────────────┐
│ 1. MODELADO DE DATOS (MySQL / DDL)                                     │
│    Diseña las entidades antes de escribir una sola línea de código.    │
└──────────────────────────────────┬─────────────────────────────────────┘
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│ 2. ARQUITECTURA DEL BACKEND (PHP MVC NATIVO)                          │
│    Enrutador frontal -> Autoloader -> Singleton PDO -> Controladores.  │
└──────────────────────────────────┬─────────────────────────────────────┘
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│ 3. SISTEMA DE SESIONES & PALETAS REACTIVAS                            │
│    Mapea variables CSS (`--bg-primary`, etc.) a la sesión del usuario. │
└──────────────────────────────────┬─────────────────────────────────────┘
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│ 4. MOTOR JRPG EN JAVASCRIPT (MÁQUINAS DE ESTADOS FINITOS)             │
│    Loading -> Title -> Hub -> Field (Grid/Fog) -> Battle (Loop ATB).   │
└──────────────────────────────────┬─────────────────────────────────────┘
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│ 5. SÍNTESIS DE AUDIO PROCEDURAL (WEB AUDIO API)                       │
│    Crea osciladores (cuadrada/triangular) para no depender de MP3s.    │
└──────────────────────────────────┬─────────────────────────────────────┘
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│ 6. GESTOR DE ASSETS DINÁMICO                                           │
│    Slots en memoria + API REST multipart/form-data + recarga en caliente│
└────────────────────────────────────────────────────────────────────────┘
```

> 📘 **Guía de Estudio Detallada**: Consulta el documento [`TODO_GUIDE.md`](TODO_GUIDE.md) para ver diagramas, fórmulas matemáticas de combate ATB y fragmentos explicativos de cada módulo.

---

## 🚀 Instalación y Puesta en Marcha Local

### Requisitos Previos
* **XAMPP** (con Apache 2.4+ y MySQL 8.0+ / MariaDB 10.4+)
* **PHP 8.1 o superior** con extensiones `pdo_mysql`, `mbstring`, `fileinfo` activas.
* **Git** y opcionalmente **Node.js 18+** (para los scripts de monitoreo local).

### Pasos de Configuración (3 Minutos)

1. **Clonar o colocar el repositorio en la carpeta raíz de tu servidor web**:
   ```bash
   cd c:/xampp/htdocs/
   git clone <URL_DE_TU_REPOSITORIO_GITHUB> madoka-magica-suite
   ```

2. **Importar las Bases de Datos en phpMyAdmin o consola MySQL**:
   * Abre tu terminal o cliente MySQL e importa el archivo maestro:
     ```bash
     mysql -u root -p < c:/xampp/htdocs/madoka-magica-suite/database/init_all_databases.sql
     ```
   * O importa por separado:
     1. `database/01_madoka_magica_schema.sql` (crea `madoka_magica_db`)
     2. `database/02_madoka_rpg_schema.sql` (crea `madoka_rpg_db`)

3. **Verificar la Conexión a la Base de Datos**:
   * Asegúrate de que las credenciales en `madoka_magica/app/config/Database.php` y `madoka_rpg/app/config/RpgDatabase.php` coincidan con tu usuario local (por defecto `root` sin contraseña en XAMPP).

4. **Acceder desde el Navegador**:
   * **Códice Principal**: [http://localhost/madoka-magica-suite/madoka_magica/index.php](http://localhost/madoka-magica-suite/madoka_magica/index.php)
   * **Videojuego RPG**: [http://localhost/madoka-magica-suite/madoka_rpg/index.php](http://localhost/madoka-magica-suite/madoka_rpg/index.php)

---

## 🤝 Guía para Colaboradores

### Flujo de Trabajo con Ramas (Git Flow)
1. **Clona y crea una rama para tu tarea**:
   ```bash
   git checkout -b feature/nombre-de-la-tarea
   ```
2. **Instala el hook de Git para cálculo automático de progreso**:
   ```bash
   php scripts/install_hooks.php
   ```
3. **Trabaja en tu código y marca tu tarea**:
   * Cambia `- [ ]` por `- [x]` en la sección correspondiente de `README.md`.
4. **Calcula el progreso manualmente si no usas hooks**:
   ```bash
   # Opción con Node.js:
   node scripts/update_progress.js

   # Opción con PHP (XAMPP):
   php scripts/update_progress.php
   ```
5. **Haz commit y envía tu Pull Request**:
   ```bash
   git add .
   git commit -m "feat(rpg): agregar animación de golpe crítico"
   git push origin feature/nombre-de-la-tarea
   ```
6. Abre el Pull Request en GitHub. El workflow de GitHub Actions verificará las tareas y mantendrá el dashboard sincronizado.

---

<div align="center">

*«Recuerda: no estás sola. Este contrato ha sido forjado para perdurar en cada ciclo temporal.»*

**Walpurgisnacht: Rising // Proyecto Abierto para la Comunidad**

</div>
