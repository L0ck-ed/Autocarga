<?php

// Namespace de la clase.
// Composer usa este namespace para ubicar automáticamente el archivo dentro de src/.
namespace App;

// Clase Producto.
// Representa un producto con nombre y precio.
class Producto
{
    // Atributo privado para guardar el nombre del producto.
    private $nombre;

    // Atributo privado para guardar el precio del producto.
    private $precio;

    // Constructor de la clase.
    // Recibe los datos necesarios al momento de crear un objeto Producto.
    public function __construct($nombre, $precio)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    // Método público que retorna la información del producto.
    public function mostrarProducto()
    {
        return "Producto: " . $this->nombre . " | Precio: $" . $this->precio;
    }
}