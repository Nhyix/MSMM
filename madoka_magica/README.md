# ✦ Mahou Shoujo Madoka Magica // Walpurgisnacht: Rising (廻天) — CRUD MVC

Sistema web desarrollado en **PHP 8.2 (POO)** y **MySQL (PDO)** bajo el patrón arquitectónico **Modelo-Vista-Controlador (MVC)**, ambientado en el universo de *Puella Magi Madoka Magica* desde la serie original y *The Rebellion Story* hasta la cuarta película **Walpurgisnacht: Rising (Kaiten)**.

---

## 🏛️ Estructura del Proyecto (Patrón MVC)

```text
c:\xampp\htdocs\madoka_magica\
├── index.php                              # Front Controller y Autocargador PSR-4
├── database.sql                           # Script DDL + Datos Canónicos (UTF-8)
├── README.md                              # Documentación Técnica
├── app/
│   ├── config/
│   │   ├── Config.php                     # Configuración global, paletas y renderizador SVG de Soul Gems
│   │   └── Database.php                   # Conexión Singleton PDO con auto-instalador de BD
│   ├── controllers/
│   │   ├── BaseController.php             # Controlador abstracto (renderizado, redirección, flash)
│   │   └── CharacterController.php        # Controlador CRUD completo + acciones de Soul Gem y Kaiten
│   ├── models/
│   │   ├── Character.php                  # Entidad de dominio POO con reglas de validación
│   │   └── CharacterModel.php             # Objeto de Acceso a Datos (DAO) con consultas preparadas PDO
│   └── views/
│       ├── layout/
│       │   ├── header.php                 # Barra de navegación, selector de realidad y lienzo de partículas
│       │   └── footer.php                 # Modales interactivos (Códice y Ruptura de Soul Gem)
│       └── characters/
│           ├── index.php                  # READ: Directorio, buscador, filtros y métricas kármicas
│           ├── create.php                 # CREATE: Formulario con preajustes y vista previa en vivo
│           ├── edit.php                   # UPDATE: Reescritura kármica con sincronización en vivo
│           ├── show.php                   # READ (Detalle): Expediente de contrato y pedestal de Soul Gem
│           └── walpurgis.php              # Especial Walpurgisnacht: Rising, Cronología y Simulador de Kyubey
└── assets/
    ├── css/style.css                      # Diseño gótico-mágico, vitrales, animaciones y 3 temas dinámicos
    ├── js/main.js                         # Canvas de plumas/gemas, caja musical Web Audio API y sincronizador
    └── img/*.svg                          # 14 ilustraciones vectoriales gótico-mágicas personalizadas
```

---

## 🚀 Acceso en XAMPP

- **Aplicación MVC**: `http://localhost/madoka_magica/index.php`
- **Códice Walpurgisnacht: Rising**: `http://localhost/madoka_magica/index.php?action=walpurgis`
- **Base de Datos en phpMyAdmin**: `http://localhost/phpmyadmin/index.php?route=/database/structure&db=madoka_magica`
