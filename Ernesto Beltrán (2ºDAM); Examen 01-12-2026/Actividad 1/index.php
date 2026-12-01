<?php
$pokemon = [
    ['id' => 1, 'nombre' => 'Bulbasaur', 'tipo1' => 'Planta', 'tipo2' => 'Veneno'],
    ['id' => 4, 'nombre' => 'Charmander', 'tipo1' => 'Fuego'],
    ['id' => 6, 'nombre' => 'Charizard', 'tipo1' => 'Fuego', 'tipo2' => 'Volador'],
    ['id' => 11, 'nombre' => 'Metapod', 'tipo1' => 'Bicho'],
    ['id' => 12, 'nombre' => 'Butterfree', 'tipo1' => 'Bicho', 'tipo2' => 'Volador'],
    ['id' => 13, 'nombre' => 'Weedle', 'tipo1' => 'Bicho', 'tipo2' => 'Veneno'],
    ['id' => 16, 'nombre' => 'Pidgey', 'tipo1' => 'Normal', 'tipo2' => 'Volador'],
    ['id' => 19, 'nombre' => 'Rattata', 'tipo1' => 'Normal'],
    ['id' => 21, 'nombre' => 'Spearow', 'tipo1' => 'Normal', 'tipo2' => 'Volador'],
    ['id' => 23, 'nombre' => 'Ekans', 'tipo1' => 'Veneno'],
];

function filtro_tipo(array $pokemon, string $tipo): array {
    $out = [];
    foreach ($pokemon as $p) {
        // Algunos no tienen tipo2 puede ser así que comprobamos antes
        if (isset($p["tipo2"])) {
            if ($p["tipo1"] === $tipo || $p["tipo2"] === $tipo) { // Si tienen tipo2 comprobamos tanto tipo1 como tipo2
                array_push($out, $p);
            }
        } else { // Si no tienen tipo2 comprobamos solo el tipo1
            if ($p["tipo1"] === $tipo) {
                array_push($out, $p);
            }
        }
    }
    return $out;
}


function pintar_tabla(array $pokemon): void { // Honestamente devolver string lo complica de más así que lo cambié a void.
    echo "
    <table>
        <th>ID</th>
        <th>Pokemon</th>
        <th>Tipo</th>
    ";
    foreach ($pokemon as $p) {
        echo "<tr>"; 
                echo "<td>" . $p['id'] . "</td>";
                echo "<td>" . $p['nombre'] . "</td>";
                echo "<td>".$p['tipo1'] . " (Tipo 1)" . "</td>";
                if (isset($p['tipo2'])) {
                    echo " <td>".$p['tipo2'] . " (Tipo 2)" . "</td>";
                }
        echo "<tr>";
    } 
    echo "</table>";
}

/// DEBUG
//echo var_dump(filtro_tipo($pokemon, "Normal"));

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 1</title>
</head>
<body>
    <?=pintar_tabla($pokemon)?>
</body>
</html>