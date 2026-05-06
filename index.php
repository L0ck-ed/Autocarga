<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Persona;
use App\Producto;

$persona = new Persona("Eduardo", 21);
$producto = new Producto("Laptop", 850);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carga automática PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="contenedor">
        <h1>Carga automática en PHP con Composer y PSR-4</h1>

        <section class="tarjeta persona-card">
            <img src="img/Edu_Mii.png" alt="Foto de Eduardo" class="foto-persona">

            <div>
                <h2>Clase Persona</h2>
                <p><?php echo $persona->saludar(); ?></p>
            </div>
        </section>

        <section class="tarjeta">
            <h2>Clase Producto</h2>
            <p><?php echo $producto->mostrarProducto(); ?></p>
        </section>
    </main>

</body>
</html>