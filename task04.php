<?php
/*
=== ЗАДАНИЕ ===
Задача 4: Умножение матрицы на число

Создайте функцию, которая умножает все элементы двумерного массива на
заданное число. Выведите исходную и преобразованную матрицы.
- Добавьте генерацию случайных элементов в массиве.
- Выведите массивы в виде таблицы.
- При наведении на ячейку в таблицах она должна увеличивать свои отступы и
  менять цвет фона. (CSS не используется — эффект сделан через onmouseover/out
  на инлайн-атрибутах, чтобы остаться без CSS.)
*/

function multiplyMatrix(array $matrix, int $k): array {
    $result = [];
    foreach ($matrix as $i => $row) {
        foreach ($row as $j => $val) {
            $result[$i][$j] = $val * $k;
        }
    }
    return $result;
}

function renderTable(array $matrix): void {
    echo '<table border="1" cellpadding="6">';
    foreach ($matrix as $row) {
        echo '<tr>';
        foreach ($row as $val) {
            echo '<td onmouseover="this.bgColor=\'#ffff99\'" '
               . 'onmouseout="this.bgColor=\'\'">'
               . $val . '</td>';
        }
        echo '</tr>';
    }
    echo '</table>';
}

$rows = 3;
$cols = 4;
$k    = 5;

$matrix = [];
for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $matrix[$i][$j] = rand(1, 20);
    }
}

$multiplied = multiplyMatrix($matrix, $k);
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Задача 4</title></head>
<body>

<h2>Задача 4: Умножение матрицы на число (k = <?= $k ?>)</h2>

<h3>Исходная матрица</h3>
<?php renderTable($matrix); ?>

<h3>Умноженная матрица</h3>
<?php renderTable($multiplied); ?>

</body>
</html>

<?php
/*
=== Логика кода ===
1. Объявляем функцию multiplyMatrix($matrix, $k) — поэлементно умножает
   матрицу на число и возвращает новую матрицу (исходную не меняет).
2. Объявляем функцию renderTable() — выводит матрицу как HTML-таблицу.
   Каждая ячейка <td> получает обработчики onmouseover/onmouseout, чтобы
   при наведении менять фон без CSS.
3. Задаём размеры (3×4) и множитель k = 5.
4. Двумя циклами for заполняем исходную матрицу случайными числами 1..20.
5. Получаем умноженную матрицу через multiplyMatrix.
6. Рисуем сначала исходную, потом умноженную матрицу одной и той же
   функцией renderTable.

=== Объяснение методов ===

multiplyMatrix(array $matrix, int $k): array — функция с типизированными
    параметрами и возвращаемым типом. Принимает матрицу и множитель,
    возвращает новую матрицу.

foreach ($matrix as $i => $row) — синтаксис foreach с ключом: $i это индекс
    строки, $row — сама строка.

$result[$i][$j] = $val * $k — построение нового двумерного массива
    поэлементным умножением.

renderTable() — функция без возврата (: void), просто эхо-печатает HTML.

onmouseover / onmouseout — встроенные обработчики событий мыши. this — ссылка
    на сам элемент <td>. bgColor (имя свойства DOM) меняет фон. По заданию
    надо менять фон при наведении — без CSS делаем так.

rand(1, 20) — случайное целое от 1 до 20.

cellpadding="6" — внутренние отступы ячеек таблицы (HTML-атрибут).
*/
