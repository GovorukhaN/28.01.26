#!/usr/bin/env php
<?php
/**
 * Скрипт для деления двух целых чисел
 */

echo "Введите первое число: ";
$first = trim(fgets(STDIN));

echo "Введите второе число: ";
$second = trim(fgets(STDIN));

// Проверка, что оба значения - целые числа
if (!ctype_digit($first) || !ctype_digit($second)) {
    // Для отрицательных чисел можно использовать другую проверку
    if (!is_numeric($first) || !is_numeric($second) || 
        strpos($first, '.') !== false || strpos($second, '.') !== false) {
        fwrite(STDERR, "Введите, пожалуйста, число\n");
        exit(1);
    }
}

// Проверка деления на ноль
if ((int)$second === 0) {
    fwrite(STDERR, "Делить на 0 нельзя\n");
    exit(1);
}

// Деление и вывод результата
$result = (int)$first / (int)$second;
echo $result . PHP_EOL;
exit(0);
?>