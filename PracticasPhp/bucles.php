<?php
/**
 * GUÍA MAESTRA: ESTRUCTURAS DE CONTROL Y BUCLES EN PHP 8.x
 * -------------------------------------------------------
 */

echo "<h1>Control de Flujo en PHP</h1>";

/* --- 1. CONDICIONALES (IF, ELSE, ELSEIF) --- */
echo "<h2>1. Condicionales</h2>";

$hora = 14;

if ($hora < 12) {
    echo "Buenos días.<br>";
} elseif ($hora < 18) {
    echo "Buenas tardes.<br>"; // Este se ejecutará
} else {
    echo "Buenas noches.<br>";
}

// Operador Ternario (Sintaxis contraída)
$mensaje = ($hora >= 12) ? "Ya es tarde" : "Aún es temprano";
echo "Ternario: $mensaje <hr>";


/* --- 2. SWITCH (Múltiples alternativas) --- */
echo "<h2>2. Switch</h2>";

$rol = "admin";

switch ($rol) {
    case "admin":
        echo "Tienes control total.<br>";
        break;
    case "editor":
        echo "Puedes editar contenido.<br>";
        break;
    default:
        echo "Eres un usuario regular.<br>";
}
echo "<hr>";


/* --- 3. BUCLE FOR (Contador) --- */
echo "<h2>3. Bucle For</h2>";

for ($i = 1; $i <= 3; $i++) {
    echo "Iteración número: $i <br>";
}
echo "<hr>";


/* --- 4. BUCLE WHILE Y DO-WHILE --- */
echo "<h2>4. While y Do-While</h2>";

$contador = 1;
while ($contador <= 2) {
    echo "While: El contador es $contador <br>";
    $contador++;
}

$j = 10;
do {
    echo "Do-While: Esto se ejecuta al menos una vez aunque 10 no sea < 5.<br>";
} while ($j < 5);
echo "<hr>";


/* --- 5. BUCLE FOREACH (El rey de los Arrays) --- */
echo "<h2>5. Bucle Foreach</h2>";

// Array Indexado
$tecnologias = ["React", "PHP", "Django", "MySQL"];
echo "<strong>Lista de Tecnologías:</strong><ul>";
foreach ($tecnologias as $tec) {
    echo "<li>$tec</li>";
}
echo "</ul>";

// Array Asociativo (Clave => Valor)
$perfil = [
    "Nombre" => "Ismael",
    "Puesto" => "Software Developer",
    "Estado" => "Aprendiendo PHP"
];

echo "<strong>Datos del Perfil:</strong><br>";
foreach ($perfil as $campo => $dato) {
    echo "$campo: $dato <br>";
}
echo "<hr>";


/* --- 6. BREAK Y CONTINUE --- */
echo "<h2>6. Break y Continue</h2>";

echo "Saltando el número 2 con 'continue':<br>";
for ($n = 1; $n <= 4; $n++) {
    if ($n == 2) {
        continue; // Salta a la siguiente vuelta
    }
    if ($n == 4) {
        echo "Llegamos al 4, paramos con 'break'.<br>";
        break; // Sale del bucle
    }
    echo "Número: $n <br>";
}

?>