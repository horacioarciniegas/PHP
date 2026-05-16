
// ##################################### Taller PHP ###############################

/*Variables y operadores básicos*/

/*1. Calcular el perímetro de un rectángulo.*/
<?php
$largo = 10;
$ancho = 5;
$perimetro = 2 * ($largo + $ancho);
echo "el perimedro es: $perimetro";
?>

/*2. Calcular el promedio de 4 números.*/
<?php
$num1 = 10;
$num2 = 20;
$num3 = 30;
$num4 = 40;
$promedio = ($num1 + $num2 + $num3 + $num4) / 4;
echo "el promedio es: $promedio";
?>

/*3. Convertir kilómetros a metros.*/
<?php
$km = 5;
$metros = $km * 1000;
echo "los metros son: $metros";
?>

/*4. Calcular el IVA (19%) de un producto.*/
<?php
$precio = 100;
$iva = $precio * 0.19;
echo "el IVA es: $iva";
?>

/*5. Elevar un número a la cuarta potencia.*/
<?php
$num = 2;
$potencia = ($num ** 4);
echo "el número elevado a la cuarta potencia es: $potencia";
?>



/*Condicionales (if, else, elseif)*/

/*6. Verificar si un número es múltiplo de 2.*/
<?php
$num = 7;
if ($num % 2 == 0) {
    echo "el número es múltiplo de 2";
} else {
    echo "el número no es múltiplo de 2";
}
?>

/*7. Determinar si un número es mayor a 100.*/
<?php
$num = 150;
if ($num > 100) {
    echo "el número es mayor a 100";
} else {
    echo "el número no es mayor a 100";
}
?>

/*8. Validar si una persona puede votar (>=18).*/
<?php
$edad = 21;
if ($edad >= 18) {
    echo "la persona puede votar";
} else {
    echo "la persona no puede votar";
}
?>

/*9. Comparar tres números y mostrar el menor.*/
<?php
$num1 = 12;
$num2 = 28;
$num3 = 7;
if ($num1 <= $num2 && $num1 <= $num3) {
    echo "el número menor es: $num1";
} elseif ($num2 <= $num1 && $num2 <= $num3) {
    echo "el número menor es: $num2";
} else {
    echo "el número menor es: $num3";
}
?>

/*10. Verificar si un número es divisible por 4.*/
<?php
$num = 16;
if ($num % 4 == 0) {
    echo "el número es divisible por 4";
} else {
    echo "el número no es divisible por 4";
}
?>



/*Bucle FOR*/

/*16. Mostrar números del 5 al 50 de 5 en 5*/
<?php
for ($i = 5; $i <= 50; $i += 5) {
    echo $i . " ";
}
?>

/*17. Generar tabla de multiplicar del 5.*/
<?php
for ($i = 1; $i <= 10; $i++) {
    echo "5 x $i = " . (5 * $i) . " ";
}
?>

/*18. Sumar los números pares del 1 al 50.*/
<?php
$suma = 0;
for ($i = 2; $i <= 50; $i += 2) {
    $suma += $i;
}
echo "la suma de los números pares del 1 al 50 es: $suma";
?>

/*19. Mostrar los cuadrados de los números del 1 al 10*/
<?php
for ($i = 1; $i <= 10; $i++) {
    echo "el cuadrado de $i es: " . ($i ** 2) . " ";
}

/*20. Contar cuantos numeros son multiplos de 3 entre 1 y 100*/
<?php
$contador = 0;
for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0) {
        $contador++;
    }
}
echo "Múltiplos de 3 entre 1 y 100 es: $contador";
?>




/*Bucle WHILE*/

/*21. Mostrar numeros del 10 al 1*/
<?php
$i = 10;
while ($i >= 1) {
    echo $i . " ";
    $i--;
}
?>

/*22. Sumar numeros hasta llegar a 50*/
<?php
$suma = 0;
$num = 1;
while ($suma + $num <= 50) {
    $suma += $num;
    $num++;
}
echo "la suma es: $suma";
?>

/*23. Pedir numeros hasta ingresar uno negativo*/
<?php
$numeros = [5, 12, 8, -3]; 
$i = 0;
while ($i < count($numeros) && $numeros[$i] >= 0) {
    echo "Número ingresado: " . $numeros[$i] . " ";
    $i++;
}
echo "Se ingresó un número negativo: " . $numeros[$i];
?>

/*24. Contar numeros ingresados por el usuario*/
<?php
$numeros = [5, 12, 7, -3, 8, 15]; 
$contador = 0;
$i = 0;
while ($i < count($numeros) && $numeros[$i] >= 0) {
    $contador++;
    $i++;
}
echo "Se ingresaron $contador números positivos";
?>

/*25. Mostrar numeros múltiplos de 4 hasta 100*/
<?php
$i = 4;
while ($i <= 100) {
    echo $i . " ";
    $i += 4;
}
?>