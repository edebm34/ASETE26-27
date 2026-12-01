<?php
declare(strict_types=1);

namespace App\Classes;

class Enciclopedia extends MaterialBiblioteca {
    private int $tomo;
    private string $nombre;

    public function __construct(
        string $titulo,
        string $autor,
        ?int $anio,
        int $tomo,
        string $nombre,
        bool $disponible = false,
        int $id = 0
    ) {
        parent::__construct($titulo, $autor, $anio, $disponible, $id);
        $this->tomo = $tomo;
        $this->nombre = $nombre;
    }

    public function getTomo(): int { return $this->tomo; }

    public function getNombre(): string { return $this->nombre; }

    public function tipoMaterial(): string { return 'Enciclopedia'; }

    public function mostrarFicha(): string {
        return parent::mostrarFicha() . ' · TOMO: ' . $this->tomo . 'NOMBRE: ' . $this->nombre;
    }

    public function resumen(): string {
        return "Enciclopedia: " . $this->titulo . ' — ' . $this->autor;
    }

    // Sobrescribiendo el método de la interfaz (Prestable) implementada por la superclase (MaterialBiblioteca)
    public function prestar(): bool {
        return false; // Nunca se podrá prestar.
    }
}
