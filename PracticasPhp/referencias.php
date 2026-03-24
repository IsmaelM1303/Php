<?php
/**
 * GUÍA DE ASIGNACIÓN POR REFERENCIA EN PHP (&)
 * -------------------------------------------
 */

echo "<h1>Asignación por Referencia en PHP</h1>";

/* DIFERENCIA FUNDAMENTAL:
  1. Por Valor (Predeterminado): PHP crea una copia del dato. 
     Si cambias la copia, el original queda intacto.
  2. Por Referencia (&): PHP crea un alias. 
     Ambas variables comparten la misma "caja" de memoria.
*/

// --- EJEMPLO 1: ASIGNACIÓN SIMPLE ---
echo "<h2>1. Asignación Simple</h2>";

$a = "Original";
$b = &$a; // $b es un alias de $a

$b = "Modificado por B";

echo "Variable A: $a <br>"; // Imprime: Modificado por B
echo "Variable B: $b <br>"; // Imprime: Modificado por B
echo "<hr>";


// --- EJEMPLO 2: EN FUNCIONES (Pasar por referencia) ---
echo "<h2>2. Uso en Funciones</h2>";

/* Sin el &, la función recibe una copia y no podría 
  modificar la variable externa.
*/
function duplicarValor(&$numero) {
    $numero *= 2;
}

$miSueldo = 1000;
duplicarValor($miSueldo);

echo "Mi sueldo después de la función: $miSueldo <br>"; // Imprime: 2000
echo "<hr>";


// --- EJEMPLO 3: EN BUCLES FOREACH ---
echo "<h2>3. Uso en Foreach (Muy común)</h2>";

/* Si quieres modificar los elementos de un array directamente 
  mientras los recorres, DEBES usar la referencia.
*/

$nombres = ["ismael", "pedro", "ana"];

echo "Antes: " . implode(", ", $nombres) . "<br>";

foreach ($nombres as &$nombre) {
    $nombre = ucfirst($nombre); // Convierte la primera letra en Mayúscula
}

/* IMPORTANTE: Después de usar una referencia en un foreach, 
  es una buena práctica usar unset() para "romper" el alias. 
  Si no lo haces, la variable $nombre seguirá apuntando al 
  último elemento del array.
*/
unset($nombre); 

echo "Después: " . implode(", ", $nombres) . "<br>";
echo "<hr>";


// --- EJEMPLO 4: RETORNO POR REFERENCIA ---
echo "<h2>4. Retorno por Referencia</h2>";

class Contador {
    public $valor = 0;

    // Esta función devuelve la dirección de memoria de la propiedad
    public function &obtenerReferencia() {
        return $this->valor;
    }
}

$obj = new Contador();
$valorReferenciado = &$obj->obtenerReferencia();
$valorReferenciado = 50;

echo "Valor dentro del objeto: " . $obj->valor; // Imprime: 50



/**
 * USO AVANZADO DE REFERENCIAS: MODIFICACIÓN DIRECTA Y ALCANCE
 * ---------------------------------------------------------
 */

echo "<h1>Referencias como 'Puente' de Datos</h1>";

// 1. EL ESCENARIO: Tenemos datos de un postulante en tu Portal Empleo
$postulante = [
    "nombre" => "ismael ", // Tiene un espacio al final
    "email" => "CORREO@EJEMPLO.COM", // Está en mayúsculas
    "estado" => "pendiente"
];

/**
 * Esta función no solo verifica, sino que "INYECTA" la limpieza
 * directamente en el array original que vive afuera.
 */
function procesarRegistro(&$datos) {
    // Modificamos directamente los valores originales
    $datos["nombre"] = trim($datos["nombre"]); // Quita espacios
    $datos["email"] = strtolower($datos["email"]); // Todo a minúsculas
    $datos["estado"] = "procesado"; // Cambiamos el estatus
    
    return true; // Solo retornamos si la operación fue exitosa
}

echo "<strong>Antes del proceso:</strong><pre>";
print_r($postulante);
echo "</pre>";

// Llamamos a la función. No necesitamos asignar el resultado a nada,
// porque la función ya hizo su trabajo "inyectando" los cambios.
procesarRegistro($postulante);

echo "<strong>Después del proceso (Datos inyectados):</strong><pre>";
print_r($postulante);
echo "</pre>";

echo "<hr>";

/**
 * 2. ¿POR QUÉ ES MEJOR ASÍ EN CIERTOS CASOS?
 * * Si no usaras referencias, tendrías que hacer esto:
 * $postulante = procesarRegistro($postulante);
 * * Pero si la función tiene que cambiar 5 variables globales distintas,
 * tendrías que retornar un array gigante y reasignar todo. 
 * Con referencias, la función simplemente "llega" a donde normalmente no puede.
 */

// Ejemplo de "llegar a donde no se puede" con múltiples variables
$puntos = 0;
$nivel = 1;

function subirNivel(&$p, &$n) {
    $p += 100;
    $n += 1;
}

subirNivel($puntos, $nivel);
echo "Puntos: $puntos, Nivel: $nivel"; // Ambos cambiaron sin usar 'return'
?>