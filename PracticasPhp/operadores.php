<?php
/**
 * GUÍA COMPLETA DE OPERADORES EN PHP 8.x
 * -------------------------------------
 */

/* --- 1. ARITMÉTICOS (Cálculos matemáticos) --- */
$a = 10; $b = 3;

echo $a + $b;   // Suma: 13
echo $a - $b;   // Resta: 7
echo $a * $b;   // Multiplicación: 30
echo $a / $b;   // División: 3.333...
echo $a % $b;   // Módulo (Resto): 1 (10 dividido 3 sobra 1)
echo $a ** $b;  // Exponenciación: 1000 (10 elevado a la 3)


/* --- 2. ASIGNACIÓN (Dar valor a variables) --- */
$x = 50;        // Asignación simple
$x += 10;       // Suma y asigna: 60 ($x = $x + 10)
$x -= 5;        // Resta y asigna: 55
$x *= 2;        // Multiplica y asigna: 110
$x .= " texto"; // CONCATENA y asigna (Útil para construir frases)


/* --- 3. COMPARACIÓN (Devuelven true o false) --- */
$num = 10;
$str = "10";

var_dump($num == $str);  // IGUALDAD: true (Compara valor, no tipo)
var_dump($num === $str); // IDENTIDAD: false (Compara valor Y tipo de dato)
var_dump($num != 5);     // DIFERENTE: true
var_dump($num !== "10"); // NO IDÉNTICO: true
var_dump(5 > 3);         // MAYOR QUE: true
var_dump(10 <=> 5);      // NAVE ESPACIAL: 1 (Si es mayor da 1, igual da 0, menor da -1)


/* --- 4. INCREMENTO / DECREMENTO --- */
$i = 5;
echo ++$i; // PRE-incremento: Suma 1 y LUEGO muestra (Imprime 6)
echo $i++; // POST-incremento: Muestra y LUEGO suma 1 (Imprime 6, pero vale 7)
echo --$i; // PRE-decremento: Resta 1 y LUEGO muestra
echo $i--; // POST-decremento: Muestra y LUEGO resta 1


/* --- 5. LÓGICOS (Combinar condiciones) --- */
$user = true; $pass = true;

if ($user && $pass) { }   // AND (Y): Ambos deben ser true
if ($user || $pass) { }   // OR (O): Al menos uno debe ser true
if (!$user) { }           // NOT (Negación): Invierte el valor


/* --- 6. OPERADORES DE ARRAYS --- */
$arr1 = ["a" => 1];
$arr2 = ["b" => 2];
$union = $arr1 + $arr2;   // UNIÓN: Junta ambos arrays


/* --- 7. OPERADORES MODERNOS (PHP 7.4 / 8.x) --- */

// Ternario: Forma corta del IF
$resultado = ($edad >= 18) ? "Adulto" : "Menor";

// Fusión de Nulo (??): Asigna un valor si el primero es null
$nombre = $_GET['user'] ?? "Invitado"; 

// Nullsafe (?->): Evita errores si intentas acceder a un objeto que es null
// Muy útil para evitar el error "Call to a member function on null"
$ciudad = $usuario?->getDireccion()?->ciudad;

// Elipsis (...) o Spread: Descompone un array
$partes = ["React", "PHP"];
$todo = ["HTML", ...$partes, "CSS"]; // ["HTML", "React", "PHP", "CSS"]

?>