<?php
// Pelicula.php

class Pelicula {
    public $id;
    public $titulo;
    public $genero;
    public $anyo; // 'año' es palabra reservada en algunos contextos, usamos 'anyo'
    public $calificacion; // Calificación del 1 al 5
    public $fecha_vista; // Fecha en que se vio la película

    public function __construct($id, $titulo, $genero, $anyo, $calificacion, $fecha_vista) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->anyo = $anyo;
        $this->calificacion = $calificacion;
        $this->fecha_vista = $fecha_vista;
    }

    // Método para convertir el objeto a un formato string para guardar en archivo
    public function __toString() {
        return implode('|', [
            $this->id,
            $this->titulo,
            $this->genero,
            $this->anyo,
            $this->calificacion,
            $this->fecha_vista
        ]);
    }

    // Método estático para crear un objeto Pelicula desde una línea de texto
    public static function desdeString(string $linea): ?Pelicula {
        $partes = explode('|', trim($linea));
        if (count($partes) === 6) {
            return new Pelicula(
                $partes[0], // id
                $partes[1], // titulo
                $partes[2], // genero
                $partes[3], // anyo
                $partes[4], // calificacion
                $partes[5]  // fecha_vista
            );
        }
        return null;
    }
 
    // Método para obtener estrellas de calificación
    public function obtenerEstrellasCalificacion(): string {
        $estrellas = '';
        for ($i = 1; $i <= 5; $i++) {
            $estrellas .= ($i <= $this->calificacion) ? '★' : '☆';
        }
        return $estrellas;
    }
}
?>