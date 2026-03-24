<?php
/**
 * GUÍA DE FUNCIONES EN PHP 8.x
 * ----------------------------
 */

declare(strict_types=1); // Fuerza a PHP a respetar los tipos de datos (Súper recomendado)

echo "<h1>Funciones en PHP</h1>";

/* --- 1. FUNCIÓN BÁSICA CON TIPADO --- 
   Indicamos que $nombre debe ser string y la función devuelve un string (: string)
*/
function saludar(string $nombre): string {
    return "Hola, $nombre. Bienvenido al Portal Empleo.<br>";
}

echo saludar("Ismael");


/* --- 2. PARÁMETROS OPCIONALES Y NULOS --- 
   El ? antes de string significa que puede recibir un string O ser null.
   El = null lo hace opcional.
*/
function mostrarVacante(string $titulo, ?string $empresa = "Confidencial"): void {
    echo "Puesto: $titulo | Empresa: $empresa<br>";
}

mostrarVacante("React Developer", "Softland");
mostrarVacante("Backend Dev"); // Usará "Confidencial"
echo "<hr>";


/* --- 3. FUNCIONES ANÓNIMAS Y ARROW FUNCTIONS (Estilo JS/React) --- 
   Muy útiles para usar como callbacks o filtros rápidos.
*/
$iva = 0.13;
$calcularTotal = fn(float $precio) => $precio * (1 + $iva);

echo "Total con IVA: " . $calcularTotal(100) . "<hr>";


/* --- 4. FUNCIONES PREDEFINIDAS (Nativas de PHP) --- 
   PHP tiene miles de funciones listas para usar. Aquí las más útiles:
*/

echo "<h2>Funciones Nativas Útiles</h2>";

$texto = "  Hola Mundo desde Costa Rica  ";

// Manejo de Strings
echo "Mayúsculas: " . strtoupper($texto) . "<br>";
echo "Limpiar espacios: " . trim($texto) . "<br>";
echo "Reemplazar: " . str_replace("Mundo", "Ismael", $texto) . "<br>";
echo "Largo del texto: " . strlen(trim($texto)) . "<br>";

// Manejo de Arrays
$stack = ["React", "Django"];
array_push($stack, "PHP"); // Agrega al final
echo "Conteo de array: " . count($stack) . "<br>";
echo "Existe PHP en el array? " . (in_array("PHP", $stack) ? "Sí" : "No") . "<br>";

// Matemáticas y Fechas
echo "Número aleatorio (1-100): " . rand(1, 100) . "<br>";
echo "Fecha actual: " . date("d/m/Y H:i:s") . "<br>";

echo "<hr>";
?>