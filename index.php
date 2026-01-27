<?php
// ============================================
// ЗАДАНИЕ №2: Знакомство с документацией
// ============================================

// 1. Вывод названия текущего файла и номера строки
echo "=== Задание №2: Знакомство с документацией ===\n\n";

echo "1. Магические константы:\n";
echo "Текущий файл: " . __FILE__ . "\n";
echo "Имя файла: " . basename(__FILE__) . "\n";
echo "Текущая строка: " . __LINE__ . "\n\n";

// 2. Heredoc синтаксис
echo "2. Heredoc синтаксис:\n";
$currentDate = date('d.m.Y');
$heredocText = <<<END
Это пример использования heredoc синтаксиса.
Он позволяет создавать многострочные строки без необходимости 
экранировать кавычки или использовать конкатенацию.

Переменные внутри heredoc также интерполируются:
Текущая дата: {$currentDate}
END;
echo $heredocText . "\n\n";

// 3. Работа со строковыми переменными
echo "3. Работа со строковыми переменными:\n";
$a = 'Рыба';
$b = 'человек';

// Способ 1 (конкатенация)
echo $a . ' рыбою сыта, а ' . $b . ' ' . $b . 'ом' . "\n";

// Способ 2 (интерполяция)
echo "$a рыбою сыта, а $b {$b}ом\n";

// Способ 3 (printf)
printf("%s рыбою сыта, а %s %sом\n", $a, $b, $b);

// ============================================
// ЗАДАНИЕ №3: Определение типа переменной
// ============================================
echo "\n\n=== Задание №3: Определение типа переменной ===\n\n";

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