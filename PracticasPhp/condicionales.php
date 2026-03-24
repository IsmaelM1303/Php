<?php
/**
 * GUÍA DE CONDICIONALES EN PHP 8.x
 * --------------------------------
 */

echo "<h1>Condicionales en PHP</h1>";

$edad = 25;
$tieneExperiencia = true;

// 1. IF / ELSEIF / ELSE (Igual que en JS)
echo "<h2>1. Estructura IF</h2>";

if ($edad < 18) {
    echo "Estado: Menor de edad.<br>";
} elseif ($edad >= 18 && $edad <= 65) {
    echo "Estado: Adulto en edad laboral.<br>";
} else {
    echo "Estado: Adulto mayor.<br>";
}
echo "<hr>";


// 2. SWITCH (Para múltiples valores fijos)
echo "<h2>2. Estructura Switch</h2>";

$tecnologia = "React";

switch ($tecnologia) {
    case "PHP":
        echo "Backend sólido para la web.";
        break;
    case "React":
        echo "Frontend dinámico y moderno.";
        break;
    case "Django":
        echo "Desarrollo rápido en Python.";
        break;
    default:
        echo "Tecnología no reconocida.";
}
echo "<hr>";


// 3. OPERADOR TERNARIO (Condicional en una línea)
echo "<h2>3. Operador Ternario</h2>";

// $variable = (condición) ? valor_si_true : valor_si_false;
$acceso = ($tieneExperiencia) ? "Contratado" : "En evaluación";

echo "Resultado del proceso: $acceso <hr>";


// 4. EL OPERADOR MATCH (Nuevo en PHP 8+)
/* Es como el switch, pero más potente:
   - Devuelve un valor directamente.
   - No necesita 'break'.
   - Compara de forma estricta (tipo y valor, como ===).
*/
echo "<h2>4. Operador Match (Recomendado en PHP 8)</h2>";

$estadoPostulacion = 2;

$mensajeLog = match($estadoPostulacion) {
    1 => "Postulación Recibida",
    2 => "En Revisión Técnica",
    3 => "Entrevista Programada",
    default => "Estado Desconocido",
};

echo "Estatus actual: $mensajeLog <hr>";


// 5. IF ALTERNATIVO (Útil para mezclar con HTML)
?>

<h2>5. Sintaxis Alternativa (HTML Friendly)</h2>

<?php if ($tieneExperiencia): ?>
    <div style="color: green;">
        <strong>¡Felicidades!</strong> Cumples con los requisitos técnicos.
    </div>
<?php else: ?>
    <div style="color: red;">
        Aún necesitas más experiencia para este puesto.
    </div>
<?php endif; ?>