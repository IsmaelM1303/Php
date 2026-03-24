<?php
/**
 * GUÍA DE MODULARIZACIÓN: INCLUDE VS REQUIRE
 * -----------------------------------------
 * * ¿Para qué sirven? 
 * Permiten insertar el contenido de un archivo PHP dentro de otro.
 *
 * DIFERENCIA CRÍTICA:
 * 1. INCLUDE: Si el archivo no existe, PHP suelta un Warning (aviso) 
 * pero el script CONTINÚA ejecutándose. Úsalo para cosas no vitales (ej: un banner).
 * * 2. REQUIRE: Si el archivo no existe, PHP suelta un Fatal Error y 
 * el script SE DETIENE inmediatamente. Úsalo para cosas vitales (ej: conexión a DB).
 * * VARIANTES "_ONCE":
 * - include_once / require_once: Evitan que el archivo se cargue dos veces. 
 * Si ya se cargó, PHP lo ignora. Es la mejor práctica para evitar errores de 
 * "función ya definida".
 */

echo "<h1>Gestión de Módulos en PHP</h1>";

// --- 1. USO DE REQUIRE_ONCE (Para configuración vital) ---
// Supongamos que tenemos un archivo 'config.php' con las credenciales de Softland.
// require_once 'config.php'; 

echo "<h2>1. Require Once</h2>";
echo "<p>Se usa para cargar la base de datos o funciones maestras. 
      Si fallara, esta página no se mostraría (por seguridad).</p>";


// --- 2. USO DE INCLUDE (Para piezas visuales) ---
echo "<h2>2. Include</h2>";
echo "<p>Aquí cargaríamos el menú de navegación o el footer.</p>";

// Ejemplo visual:
/* include 'menu.php'; */


// --- 3. EJEMPLO PRÁCTICO: SIMULANDO UNA ESTRUCTURA REAL ---

// Definimos una función rápida para simular un archivo externo
function renderizarAlerta($mensaje, $tipo = "info") {
    $color = match($tipo) {
        'error' => 'red',
        'success' => 'green',
        default => 'blue'
    };
    return "<div style='border: 2px solid $color; padding: 10px;'>$mensaje</div>";
}

// En un proyecto real, esto estaría en 'vistas/alerta.php' 
// y lo llamarías así:
include_once 'vistas/alerta.php'; 

echo renderizarAlerta("Archivo cargado correctamente", "success");


/* --- 4. COMPARATIVA DE ERRORES (Explicación) --- */

/*
  @include 'archivo_que_no_existe.php'; 
  --> PHP diría: "Oye, no lo encontré, pero sigo trabajando..."
  
  @require 'archivo_que_no_existe.php'; 
  --> PHP diría: "ERROR FATAL. No puedo seguir sin esto. ADIÓS."
*/

echo "<hr><p><strong>Tip Pro:</strong> En tu Portal Empleo, usa siempre 
      <em>require_once</em> para la conexión a la base de datos y 
      <em>include</em> para los componentes visuales del frontend.</p>";

?>