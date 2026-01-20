<?php
/**
 * Задание №3: Определение типа переменной
 * 
 * Техническое задание:
 * 1. Использовать функции: is_bool, is_float, is_int, is_string, is_null
 * 2. Для типов array, object, resource выводить "other"
 * 3. Реализовать через if-elseif и switch-case
 */

echo "=== Задание №3: Определение типа переменной ===\n\n";

// Тестируем все варианты из задания по очереди
$testCases = [
    // Раскомментируй по одному для проверки
    ['value' => 3.14,   'expected' => 'float'],
    ['value' => 3,      'expected' => 'int'],
    ['value' => 'one',  'expected' => 'string'],
    ['value' => true,   'expected' => 'bool'],
    ['value' => null,   'expected' => 'null'],
    ['value' => [],     'expected' => 'other'],
];

foreach ($testCases as $case) {
    $variable = $case['value'];
    $expected = $case['expected'];
    
    echo "Переменная: ";
    if (is_string($variable)) {
        echo "'$variable'";
    } else {
        var_export($variable);
    }
    echo "\n";
    
    // ============================================
    // ВАРИАНТ 1: if-elseif (ОСНОВНОЕ ЗАДАНИЕ)
    // ============================================
    if (is_bool($variable)) {
        $type = "bool";
    } elseif (is_float($variable)) {
        $type = "float";
    } elseif (is_int($variable)) {
        $type = "int";
    } elseif (is_string($variable)) {
        $type = "string";
    } elseif (is_null($variable)) {
        $type = "null";
    } else {
        $type = "other";
    }
    
    echo "if-elseif: type is $type";
    echo ($type === $expected) ? " ✓\n" : " ✗ (ожидалось: $expected)\n";
    
    // ============================================
    // ВАРИАНТ 2: switch-case (ДОПОЛНИТЕЛЬНО)
    // ============================================
    switch (true) {
        case is_bool($variable):
            $type = "bool";
            break;
        case is_float($variable):
            $type = "float";
            break;
        case is_int($variable):
            $type = "int";
            break;
        case is_string($variable):
            $type = "string";
            break;
        case is_null($variable):
            $type = "null";
            break;
        default:
            $type = "other";
            break;
    }
    
    echo "switch-case: type is $type";
    echo ($type === $expected) ? " ✓\n" : " ✗ (ожидалось: $expected)\n";
    
    echo str_repeat("-", 40) . "\n";
}