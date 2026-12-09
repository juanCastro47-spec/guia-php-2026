<?php
declare(strict_types=1);

# 1. arreglo asociativo con propiedades perzonalizadas
$verduras = [
    "verdura1" => "lechuga",
    "verdura3" => "cebolla"
];

echo "esto es un variable arreglo con propiedades: $verduras[verdura1] <br>";

# 2. variable tipo objeto mediante casting (object)
$frutas = (object) [
    "fruta1" => "manzana",
    "fruta2" => "pera"
];

// acceso a propiedad de objeto mediante el operador flecha simple (->)
echo "esto es un variable objeto: $frutas->fruta1 <br>";
?>
