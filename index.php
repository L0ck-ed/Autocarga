<?php

// Cargamos el autoloader generado por Composer.
// Este archivo permite usar las clases del proyecto sin incluirlas manualmente una por una.
require_once __DIR__ . '/vendor/autoload.php';

// Importamos las clases que están dentro del namespace App.
// Composer las buscará automáticamente en la carpeta src/, según la configuración de composer.json.
use App\Persona;
use App\Producto;

// Creamos un objeto de la clase Persona.
// Gracias al autoload, no necesitamos hacer require_once de src/Persona.php.
$persona = new Persona("Eduardo", 21);

// Creamos un objeto de la clase Producto.
// Composer carga automáticamente la clase Producto desde src/Producto.php.
$producto = new Producto("Laptop", 850);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <!-- Título que aparece en la pestaña del navegador -->
    <title>Carga automática PHP</title>

    <!-- Archivo CSS externo para darle diseño a la página -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Contenedor principal de la página -->
    <main class="contenedor">

        <!-- Título principal del laboratorio -->
        <h1>Carga automática en PHP con Composer y PSR-4</h1>

        <!-- Tarjeta donde se muestra la información obtenida desde la clase Persona -->
        <section class="tarjeta persona-card">

            <!-- Imagen personal ubicada en la carpeta img/ -->
            <img src="img/Edu_Mii.png" alt="Foto de Eduardo" class="foto-persona">

            <div>
                <h2>Clase Persona</h2>

                <!-- Se llama al método saludar() del objeto Persona -->
                <p><?php echo $persona->saludar(); ?></p>
            </div>
        </section>

        <!-- Tarjeta donde se muestra la información obtenida desde la clase Producto -->
        <section class="tarjeta">
            <h2>Clase Producto</h2>

            <!-- Se llama al método mostrarProducto() del objeto Producto -->
            <p><?php echo $producto->mostrarProducto(); ?></p>
        </section>

    </main>

</body>
</html>