<?php

// Namespace de la clase.
// Según composer.json, el namespace App apunta a la carpeta src/.
namespace App;

// Clase Persona.
// Representa una persona con nombre y edad.
class Persona
{
    // Atributo privado para guardar el nombre de la persona.
    private $nombre;

    // Atributo privado para guardar la edad de la persona.
    private $edad;

    // Constructor de la clase.
    // Se ejecuta automáticamente cuando se crea un objeto Persona.
    public function __construct($nombre, $edad)
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    // Método público que retorna un saludo con los datos de la persona.
    public function saludar()
    {
        return "Hola, mi nombre es " . $this->nombre . " y tengo " . $this->edad . " años.";
    }
}