<?php
/**
 * Задание №3: Определение типа переменной
 */

echo "=== Задание №3: Определение типа переменной ===\n\n";

$testCases = [
    ['value' => 3.14,   'expected' => 'float'],
    ['value' => 3,      'expected' => 'int'],
    ['value' => 'one',  'expected' => 'string'],
    ['value' => true,   'expected' => 'bool'],
    ['value' => null,   'expected' => 'null'],
    ['value' => [],     'expected' => 'other'],
];

foreach ($testCases as $case) {
    $variable = $case['value'];
    
    echo "Переменная: ";
    var_export($variable);
    echo "\n";
    
    // ВАРИАНТ 1: if-elseif (ОСНОВНОЕ ЗАДАНИЕ)
    if (is_bool($variable)) {
        echo "type is bool\n";
    } elseif (is_float($variable)) {
        echo "type is float\n";
    } elseif (is_int($variable)) {
        echo "type is int\n";
    } elseif (is_string($variable)) {
        echo "type is string\n";
    } elseif (is_null($variable)) {
        echo "type is null\n";
    } else {
        echo "type is other\n";
    }
    
    // ВАРИАНТ 2: switch-case (ДОПОЛНИТЕЛЬНО)
    switch (true) {
        case is_bool($variable):
            echo "type is bool\n";
            break;
        case is_float($variable):
            echo "type is float\n";
            break;
        case is_int($variable):
            echo "type is int\n";
            break;
        case is_string($variable):
            echo "type is string\n";
            break;
        case is_null($variable):
            echo "type is null\n";
            break;
        default:
            echo "type is other\n";
            // break; // НЕ НУЖЕН в default
    }
    
    echo str_repeat("-", 40) . "\n";
}
?>