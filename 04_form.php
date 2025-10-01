<?php

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $num1 = filter_input(INPUT_GET, 'num1');
    $num2 = filter_input(INPUT_GET, 'num2');
    $operator = filter_input(INPUT_GET, 'operator');
}


switch ($operator) {
    case 'addition':
        $result = $num1 + $num2;
        echo $num1 . ' + ' . $num2 . ' = ' . $result;
        break;
    case 'subtraction':
        $result = $num1 - $num2;
        echo $num1 . ' - ' . $num2 . ' = ' . $result;
        break;
    case 'multiplication':
        $result = $num1 * $num2;
        echo $num1 . ' * ' . $num2 . ' = ' . $result;
        break;
    case 'division':
        $result = $num1 / $num2;
        echo $num1 . ' / ' . $num2 . ' = ' . $result;
        break;
    default:
        echo '正しい演算子を指定して下さい';
        break;
}
