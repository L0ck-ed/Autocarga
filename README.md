# Autocarga
Laboratorio #4, autocarga
# Implementación de Carga Automática en PHP con Composer y PSR-4

## Descripción del proyecto

Este proyecto demuestra la implementación de la carga automática de clases en PHP utilizando Composer y el estándar PSR-4.

La finalidad principal es organizar las clases dentro de una carpeta específica y permitir que Composer las cargue automáticamente sin necesidad de usar múltiples instrucciones `require`, `include` o `include_once`.

En este laboratorio se trabajaron dos clases principales:

- `Persona`
- `Producto`

Ambas clases se encuentran dentro del namespace `App` y están ubicadas en la carpeta física `src/`.

---

## Objetivo

Implementar la carga automática bajo el estándar PSR-4 con Composer, configurando correctamente el archivo `composer.json`, generando el archivo `vendor/autoload.php` y utilizando la palabra reservada `use` para instanciar clases dentro del proyecto.

---

## Tecnologías utilizadas

- PHP
- Composer
- PSR-4 Autoload
- WAMP Server
- HTML
- CSS

---

## Estructura del proyecto

```txt
CargaAutomaticaPHP/
│
├── composer.json
├── composer.lock
├── index.php
├── README.md
├── .gitignore
├── style.css
│
├── img/
│   ├── Edu_Mii.png
│   └── Hyrule_BG.jpg
│
├── src/
│   ├── Persona.php
│   └── Producto.php
│
└── vendor/