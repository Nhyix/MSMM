# 📚 GUÍA MAESTRA DE DESARROLLO DESDE CERO Y SIN IA
### *Cómo Construir una Suite Interactiva y Videojuego JRPG (Madoka Magica // Final Fantasy ATB)*

Esta guía documenta la ingeniería de software, arquitectura de sistemas y patrones de diseño necesarios para construir un proyecto idéntico a este sin recurrir a asistentes de inteligencia artificial ni frameworks de terceros.

---

## 🏛️ 1. Filosofía Arquitectónica y Stack Tecnológico

Para lograr el máximo rendimiento, estética personalizada y compatibilidad sin fricción en cualquier servidor web (como XAMPP, Nginx o Linux LAMP), se utiliza un **Stack Nativo Puro**:

```
                              ┌─────────────────────────────┐
                              │     Cliente (Navegador)     │
                              │  HTML5 + CSS3 + ES6+ Puro   │
                              └──────────────┬──────────────┘
                                             │ HTTP / JSON API
                                             ▼
                              ┌─────────────────────────────┐
                              │   Enrutador Frontal PHP     │
                              │      (index.php MVC)        │
                              └──────┬───────────────┬──────┘
                                     │               │
                     ┌───────────────▼┐             ┌▼──────────────┐
                     │ Controladores  │             │ Gestor Assets │
                     │  (Negocio/Auth)│             │ (MIME/Finfo)  │
                     └───────┬────────┘             └───────┬───────┘
                             │                              │
                     ┌───────▼────────┐             ┌───────▼───────┐
                     │ Modelos & PDO  │             │ Almacenamiento│
                     │  (MySQL 8.0)   │             │ Disco Custom  │
                     └────────────────┘             └───────────────┘
```

* **Backend**: PHP 8.1+ orientado a objetos, patrón MVC estricto, sin Composer ni frameworks externos.
* **Base de Datos**: MySQL / MariaDB relacional con transacciones ACID y restricciones referenciales.
* **Frontend Web**: JavaScript ES6+ modular, Web Audio API para síntesis procedural de sonido, y variables CSS reactivas.
* **Motor JRPG**: Máquina de estados finitos (FSM) basada en bucle de eventos, con sistema de combate por tiempo activo (ATB) inspirado en *Final Fantasy IV-IX*.

---

## 📋 2. Hoja de Ruta Paso a Paso (Fase por Fase)

### FASE 1: Modelado y Creación de Base de Datos
1. **Diseñar el Diagrama Entidad-Relación (ER)**:
   * `users`: Identificador, usuario, contraseña (hash), rol activo (`madoka`, `homura`, etc.), nivel de karma y fecha de creación.
   * `characters`: Atributos base (HP, MP, Ataque, Defensa, Velocidad, Descripción, Emblema).
   * `witches`: Nombres, laberintos, títulos de desesperación y frases siniestras.
   * `rpg_profiles`: Nivel del escuadrón, experiencia acumulada, fragmentos de karma, acto actual alcanzado.
   * `rpg_save_states`: Estado serializado en JSON con el progreso exacto, reliquias y formación.
2. **Escribir el Script SQL DDL**:
   * Usar motor `InnoDB` y codificación `utf8mb4_unicode_ci`.
   * Incluir `FOREIGN KEY` con `ON DELETE CASCADE` para mantener la integridad referencial.
3. **Poblar con Semillas (Seeders)**:
   * Insertar los datos canónicos de las 6 protagonistas, las brujas de los 6 actos y los usuarios de prueba.

---

### FASE 2: Backend MVC Nativo en PHP
1. **Enrutador Frontal (`index.php`)**:
   ```php
   // Captura la acción mediante GET y delega al controlador correspondiente
   $action = $_GET['action'] ?? 'index';
   $controller = new CharacterController();
   if (method_exists($controller, $action)) {
       $controller->$action();
   }
   ```
2. **Autoloader Nativo (PSR-4 Manual)**:
   * Registrar con `spl_autoload_register()` una función que transforme el namespace `App\Controllers\Auth` en la ruta de archivo `app/controllers/Auth.php`.
3. **Conexión PDO Singleton**:
   ```php
   class Database {
       private static ?PDO $instance = null;
       public static function getConnection(): PDO {
           if (self::$instance === null) {
               self::$instance = new PDO("mysql:host=localhost;dbname=madoka_magica_db;charset=utf8mb4", "root", "", [
                   PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                   PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                   PDO::ATTR_EMULATE_PREPARES => false
               ]);
           }
           return self::$instance;
       }
   }
   ```
4. **Protección de Sesiones**:
   * Configurar `session_start()` con banderas `HttpOnly` y `SameSite=Strict`.

---

### FASE 3: Autenticación, Roles y Paletas Reactivas
1. **Cifrado de Credenciales**:
   * Utilizar `password_hash($pass, PASSWORD_BCRYPT)` al registrar y `password_verify($pass, $hash)` al autenticar.
2. **Inyección Dinámica de Variables CSS**:
   * Crear una matriz de temas en PHP asociada a cada rol:
     ```php
     $themes = [
         'madoka' => ['primary' => '#ff69b4', 'accent' => '#ffd1dc', 'bg' => '#1a0b14'],
         'homura' => ['primary' => '#9333ea', 'accent' => '#c084fc', 'bg' => '#0f0817'],
         'kyubey' => ['primary' => '#ffffff', 'accent' => '#f43f5e', 'bg' => '#f8fafc']
     ];
     ```
   * En el `<head>` del layout principal, imprimir:
     ```html
     <style>
       :root {
         --accent-main: <?= $currentTheme['primary'] ?>;
         --accent-glow: <?= $currentTheme['accent'] ?>;
         --bg-deep: <?= $currentTheme['bg'] ?>;
       }
     </style>
     ```
3. **Separación de las Secciones Puella Magi vs. Brujas**:
   * Si el usuario navega a la sección de brujas, inyectar la clase CSS `.realm-witches`.
   * Aplicar filtros SVG de grano, aberración cromática y sombras tétricas para generar una atmósfera depresiva y caótica.

---

### FASE 4: Frontend y Animaciones "Paper-Cutout" (Inu Curry)
1. **Emblemas Vectoriales SVG**:
   * Diseñar las formas geométricas de las Soul Gems y Grief Seeds directamente con curvas `<path>`, `<polygon>` y `<circle>`.
2. **Efecto Collage de Recortes**:
   * Utilizar bordes dentados y sombras proyectadas superpuestas (`filter: drop-shadow(...)`).
   * Aplicar animaciones de balanceo no lineal con `animation-timing-function: cubic-bezier(...)` para simular títeres de papel articulados.
3. **Mecánica de Detención del Tiempo**:
   * Al pulsar el botón del escudo de Homura, alternar una clase en el `<body>` con `filter: grayscale(100%) contrast(150%)` y detener las transiciones CSS.

---

### FASE 5: Motor de Audio Procedural con Web Audio API
Para no depender de gigabytes de archivos MP3, el audio se sintetiza matemáticamente en el navegador:
1. **Inicializar el Contexto de Audio**:
   ```javascript
   const ctx = new (window.AudioContext || window.webkitAudioContext)();
   ```
2. **Generador de Efectos SFX (Ejemplo: Cursor Retro)**:
   ```javascript
   function playRetroCursor() {
       const osc = ctx.createOscillator();
       const gain = ctx.createGain();
       osc.type = 'triangle';
       osc.frequency.setValueAtTime(440, ctx.currentTime);
       osc.frequency.exponentialRampToValueAtTime(880, ctx.currentTime + 0.05);
       gain.gain.setValueAtTime(0.15, ctx.currentTime);
       gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.05);
       osc.connect(gain);
       gain.connect(ctx.destination);
       osc.start();
       osc.stop(ctx.currentTime + 0.05);
   }
   ```
3. **Melodías Procedurales**:
   * Encadenar frecuencias de notas musicales (`[261.6, 329.6, 392.0]`) con osciladores tipo `'square'` para emular el chip SPC700 de Super Nintendo.

---

### FASE 6: Motor JRPG Estilo Final Fantasy Clásico
1. **Estilo Visual FF**:
   * Ventanas con degradado de `#000088` a `#000033`, doble borde biselado blanco/dorado y cursor indicador `☞`.
2. **Sistema ATB (Active Time Battle)**:
   * Cada combatiente tiene un medidor de 0% a 100%.
   * En cada ciclo (`requestAnimationFrame`):
     $$\Delta \text{ATB} = \left(\frac{\text{Agilidad}}{100}\right) \times \Delta t \times K$$
   * Cuando el medidor de una aliada llega a 100%, se pausa la cola y se despliega el menú de comandos: *Atacar, Magia, Doppel, Objetos, Defender, Huir*.
3. **Fórmula de Daño Clásica**:
   $$\text{Daño} = \left[(\text{Poder} \times \text{Mult}) - \frac{\text{Defensa}}{2}\right] \times \text{Random}(0.9, 1.1)$$
4. **Exploración de Laberintos con Niebla de Guerra**:
   * Matriz 2D de celdas (`0` = camino, `1` = muro, `2` = cofre, `3` = punto de guardado, `4` = salida).
   * Al mover al jugador (<kbd>WASD</kbd> / <kbd>Flechas</kbd>), actualizar la cuadrícula de visibilidad en un radio de 2 baldosas, quitando las clases de niebla en el DOM.

---

### FASE 7: Gestor Dinámico de Assets
1. **Registro de Ranuras (Slot Registry)**:
   * Un diccionario con las 48 ranuras (`portrait_madoka`, `bg_battle_act1`, `bgm_boss`, etc.), sus rutas por defecto y extensiones permitidas.
2. **Controlador PHP de Carga Segura**:
   * Validar tamaño máximo (10 MB).
   * Comprobar extensión en lista blanca (`png`, `jpg`, `webp`, `gif`, `mp3`, `ogg`, `wav`).
   * Validar tipo MIME real con la extensión PHP `finfo`:
     ```php
     $finfo = new finfo(FILEINFO_MIME_TYPE);
     $mime = $finfo->file($_FILES['file']['tmp_name']);
     ```
   * Guardar con el nombre de la ranura en `assets/custom/{categoría}/`.
3. **Actualización en el Cliente sin Recarga**:
   * El cliente realiza un `fetch` hacia el endpoint de subida (`multipart/form-data`).
   * Al recibir la respuesta favorable `{ ok: true, path: '...' }`, el motor reemplaza el atributo `src` de las imágenes en pantalla y refresca la caché de audio.

---

## 💡 Consejos de Trabajo en Equipo para Colaboradores
* **Nunca mezcles CSS con lógica PHP**: Mantén los estilos exclusivamente en hojas `.css` y usa variables CSS reactivas.
* **Prueba siempre con y sin assets subidos**: El motor debe verse y sonar impecable tanto con los gráficos/música procedurales por defecto como con archivos HD personalizados.
* **Mantén limpia la consola**: Verifica periódicamente con `node --check` en los scripts y `php -l` en los controladores antes de enviar cualquier Pull Request.
