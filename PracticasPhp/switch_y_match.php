<?php
/**
 * GUÍA AVANZADA: SWITCH Y MATCH PARA CONTROL DE APLICACIÓN
 * -------------------------------------------------------
 */

echo "<h1>Sistema de Control de Vistas</h1>";

// Simulamos una variable que viene de la URL o de la base de datos
// Cambia este valor para probar los diferentes casos: 'admin', 'postulante', 'invitado'
$rolUsuario = 'postulante'; 

/* --- 1. EL SWITCH: Ideal para ejecutar ACCIONES --- 
   Lo usamos cuando queremos incluir archivos, llamar funciones o 
   ejecutar bloques de lógica complejos.
*/
echo "<h2>1. Renderizado con Switch</h2>";

switch ($rolUsuario) {
    case 'admin':
        // Aquí podrías cargar un archivo: include('header_admin.php');
        echo "<div style='background: #fee; padding: 10px; border: 1px solid red;'>";
        echo "<strong>MODO ADMINISTRADOR:</strong> Tienes acceso a la base de datos de Softland.";
        echo "</div>";
        break;

    case 'postulante':
        echo "<div style='background: #eef; padding: 10px; border: 1px solid blue;'>";
        echo "<strong>PANEL DE USUARIO:</strong> Revisa tus aplicaciones al Portal Empleo ZFLL.";
        echo "</div>";
        break;

    default:
        echo "<div style='background: #eee; padding: 10px;'>";
        echo "<strong>BIENVENIDO:</strong> Por favor, inicia sesión para ver las vacantes.";
        echo "</div>";
        break;
}

echo "<hr>";


/* --- 2. EL MATCH: Ideal para asignar VALORES --- 
   Introducido en PHP 8. Es mucho más limpio para definir variables 
   basadas en una condición sin repetir la palabra 'case' o 'break'.
*/
echo "<h2>2. Estilos Dinámicos con Match</h2>";

$estadoCandidatura = 'entrevista';

// Match devuelve un valor que guardamos directamente en una variable
$colorEtiqueta = match($estadoCandidatura) {
    'recibido'   => '#ccc',    // Gris
    'revision'   => '#ffc107', // Amarillo
    'entrevista' => '#28a745', // Verde
    'rechazado'  => '#dc3545', // Rojo
    default      => '#000'     // Negro
};

echo "Tu estado es: <span style='color: $colorEtiqueta; font-weight: bold;'>$estadoCandidatura</span>";

echo "<hr>";


/* --- 3. CONTROL DE ERRORES ESPECÍFICOS --- 
   Un uso clásico es traducir códigos técnicos a mensajes humanos.
*/
echo "<h2>3. Diccionario de Errores</h2>";

$errorConexion = 'DB_TIMEOUT';

$mensajeUsuario = match($errorConexion) {
    'DB_TIMEOUT' => 'El servidor tardó mucho en responder. Intenta de nuevo.',
    'DB_DENIED'  => 'Credenciales de base de datos incorrectas.',
    'DB_OFFLINE' => 'Estamos en mantenimiento, vuelve pronto.',
    default      => 'Error desconocido. Contacta a soporte.'
};

echo "<strong>Notificación:</strong> $mensajeUsuario";

?>