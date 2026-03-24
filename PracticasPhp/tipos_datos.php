<?php  
    /* --- 1. Tipos de Datos Escalares --- */

    /*Para declarar una variable se usa el símbolo $ seguido del nombre de la variable. 
    No se pueden usar espacios ni caracteres especiales, y no puede empezar con un número.
    Además, son sensibles a mayúsculas, por lo que $nombre y $Nombre serían variables diferentes.
    La nomenclatura es camelCase o snakeCase.
    */


    // Booleano (Verdadero o Falso)
    $estaLogueado = true; 

    // Entero (int)
    $edad = 25; 

    // Flotante (float / double)
    $pagoPorHora = 15.50; 

    // Cadena de texto (string)
    $nombreUsuario = "Ismael"; 

    // Nulo (null) - Representa una variable sin valor
    $experienciaPrevia = null;


    /* --- 2. Tipos de Datos Compuestos --- */

    // Array Indexado (Lista simple, empieza en índice 0)
    $lenguajes = ["PHP", "React", "Django"]; 

    // Array Asociativo (Diccionario Clave => Valor)
    $configuracion = [
        "servidor" => "localhost",
        "puerto" => 3306,
        "usuario" => "root"
    ];


    /* --- 3. Constantes --- */
    // No llevan $, se definen con 'define' o 'const' y no cambian su valor
    // Aquí para la nomenclatura se usa el UPPERCASE
    define("PI", 3.1416);


    /* --- 4. Clases y Objetos --- */

    // La Clase: Es la plantilla (El molde)
    class Desarrollador {
        //Tiene propiedades
        public string $nombre;
        public string $especialidad;

        //Tiene un constructor que se ejecuta cuando se usa la clase
        public function __construct(string $nombre, string $especialidad) {
            $this->nombre = $nombre;
            $this->especialidad = $especialidad;
        }

        //Tiene métodos que son funciones dentro de la clase. Se pueden poner públicas o privadas 
        // y se pueden usar dentro o fuera de la clase dependiendo de su visibilidad
        public function presentarse() {
            return "Hola, soy {$this->nombre} y desarrollo en {$this->especialidad}.";
        }
    }

    // El Objeto: Es la instancia real creada con 'new'
    $programador = new Desarrollador("Ismael", "Fullstack");

    
    /* --- Pruebas de salida --- */
    echo $programador->presentarse(); 
    echo "\nLenguaje favorito: " . $lenguajes[1]; // React


    /**
 * LISTA DE VARIABLES PREDEFINIDAS EN PHP (SUPERGLOBALES)
 * -----------------------------------------------------
 * Estas variables están disponibles en cualquier parte del script, 
 * incluso dentro de funciones o clases, sin necesidad de usar 'global'.
 */

/* 1.  $GLOBALS     - Hace referencia a todas las variables disponibles en el ámbito global. */
/* 2.  $_SERVER     - Información del entorno del servidor y de ejecución (IP, rutas, cabeceras). */
/* 3.  $_GET        - Variables enviadas al script a través de parámetros URL (?id=1). */
/* 4.  $_POST       - Variables enviadas al script a través del método HTTP POST (formularios). */
/* 5.  $_FILES      - Variables de subida de ficheros HTTP (archivos, imágenes, PDFs). */
/* 6.  $_REQUEST    - Contiene el contenido de $_GET, $_POST y $_COOKIE de forma combinada. */
/* 7.  $_SESSION    - Variables de sesión (persisten mientras el usuario navega por la web). */
/* 8.  $_ENV        - Variables de entorno del sistema. */
/* 9.  $_COOKIE     - Cookies HTTP enviadas por el navegador del cliente. */

/**
 * VARIABLES ESPECIALES Y DE CONSOLA
 */

/* 10. $php_errormsg - [OBSOLETA] El mensaje de error anterior. (Usa error_get_last() en PHP 8). */
/* 11. $HTTP_RAW_POST_DATA - [ELIMINADA] Datos POST sin tratar. (Usa php://input ahora). */
/* 12. $http_response_header - Encabezados de respuesta HTTP generados por PHP. */
/* 13. $argc        - El número de argumentos pasados a un script cuando se corre por consola. */
/* 14. $argv        - Array que contiene los argumentos pasados a un script por consola. */
/* 15. $this        - Palabra reservada que referencia al objeto actual dentro de una clase (POO). */
?>