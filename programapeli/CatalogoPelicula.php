<?php
// CatalogoPeliculas.php
require_once 'Pelicula.php';

class CatalogoPeliculas {
    private $nombre_archivo;
    private $peliculas = [];

    public function __construct(string $nombre_archivo) {
        $this->nombre_archivo = $nombre_archivo;
        $this->cargarPeliculas();
    }

    private function cargarPeliculas(): void {
        $this->peliculas = []; // Resetear el catálogo
        try {
            if (!file_exists($this->nombre_archivo)) {
                // Si el archivo no existe, crearlo vacío
                file_put_contents($this->nombre_archivo, "");
            }

            $lineas = file($this->nombre_archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lineas as $linea) {
                $pelicula = Pelicula::desdeString($linea);
                if ($pelicula) {
                    $this->peliculas[] = $pelicula;
                }
            }
        } catch (Exception $e) {
            error_log("Error al cargar películas: " . $e->getMessage());
            throw new Exception("Error interno del servidor al cargar el catálogo de películas.");
        }
    }

    private function guardarPeliculas(): void {
        try {
            $datos_a_guardar = [];
            foreach ($this->peliculas as $pelicula) {
                $datos_a_guardar[] = (string)$pelicula;
            }
            // Reescribimos el archivo completo para mantener la integridad
            file_put_contents($this->nombre_archivo, implode(PHP_EOL, $datos_a_guardar) . PHP_EOL);
        } catch (Exception $e) {
            error_log("Error al guardar películas: " . $e->getMessage());
            throw new Exception("Error interno del servidor al guardar el catálogo de películas.");
        }
    }

    public function agregarPelicula(string $titulo, string $genero, int $anyo, int $calificacion, string $fecha_vista): void {
        // Generar un ID simple basado en el timestamp y un número aleatorio
        $id = uniqid('pelicula_');
        $this->peliculas[] = new Pelicula($id, $titulo, $genero, $anyo, $calificacion, $fecha_vista);
        $this->guardarPeliculas(); // Guardar después de añadir
    }

    /**
     * @return Pelicula[]
     */
    public function obtenerTodasLasPeliculas(): array {
        return $this->peliculas;
    }

    /**
     * Filtra películas por año y/o género.
     * @param string|null $filtroAnyo Año para filtrar.
     * @param string|null $filtroGenero Género para filtrar.
     * @return Pelicula[]
     */
    public function filtrarPeliculas(?string $filtroAnyo = null, ?string $filtroGenero = null): array {
        $peliculas_filtradas = [];
        foreach ($this->peliculas as $pelicula) {
            $coincideAnyo = true;
            $coincideGenero = true;

            if ($filtroAnyo !== null && $filtroAnyo !== '') {
                $coincideAnyo = ($pelicula->anyo == $filtroAnyo);
            }

            if ($filtroGenero !== null && $filtroGenero !== '') {
                $coincideGenero = (strtolower($pelicula->genero) === strtolower($filtroGenero));
            }

            if ($coincideAnyo && $coincideGenero) {
                $peliculas_filtradas[] = $pelicula;
            }
        }
        return $peliculas_filtradas;
    }

    // Método para obtener una lista de todos los géneros únicos para los filtros
    public function obtenerGenerosUnicos(): array {
        $generos = [];
        foreach ($this->peliculas as $pelicula) {
            $generos[strtolower($pelicula->genero)] = $pelicula->genero; // Usamos la clave en minúsculas para evitar duplicados por capitalización
        }
        asort($generos); // Ordenar alfabéticamente
        return array_values($generos); // Devolver solo los valores
    }

    // Método para obtener una lista de todos los años únicos para los filtros
    public function obtenerAnyosUnicos(): array {
        $anyos = [];
        foreach ($this->peliculas as $pelicula) {
            $anyos[$pelicula->anyo] = $pelicula->anyo;
        }
        arsort($anyos); // Ordenar de forma descendente
        return array_values($anyos);
    }

    // Opcional: eliminar película por ID
    public function eliminarPelicula(string $id): bool {
        $conteo_inicial = count($this->peliculas);
        $this->peliculas = array_filter($this->peliculas, function($pelicula) use ($id) {
            return $pelicula->id !== $id;
        });
        if (count($this->peliculas) < $conteo_inicial) {
            $this->guardarPeliculas();
            return true;
        }
        return false;
    }
}
?>