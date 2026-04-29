<?php
/*
=== ЗАДАНИЕ ===
Задача 8: Ресторан

Создайте класс Dish для представления блюда в ресторане. Сформируйте массив
из восьми различных блюд и выведите их на экран в виде таблицы.

Класс должен содержать не менее 4 свойств: name, price, weight, isVegetarian.
Свойство isVegetarian хранит логическое значение — является ли блюдо
вегетарианским. true — да, false — нет.

Для вегетарианских блюд отобразить иконку и слово "Вегетарианское".
*/

class Dish {
    public string $name;
    public int    $price;
    public int    $weight;
    public bool   $isVegetarian;

    public function __construct(string $name, int $price, int $weight, bool $isVegetarian) {
        $this->name         = $name;
        $this->price        = $price;
        $this->weight       = $weight;
        $this->isVegetarian = $isVegetarian;
    }

    public function vegLabel(): string {
        return $this->isVegetarian ? '🥦 Вегетарианское' : '—';
    }
}

$dishes = [
    new Dish('Борщ',                250, 350, false),
    new Dish('Цезарь с курицей',    420, 280, false),
    new Dish('Греческий салат',     380, 250, true),
    new Dish('Овощное рагу',        310, 320, true),
    new Dish('Стейк рибай',        1200, 400, false),
    new Dish('Паста карбонара',     480, 300, false),
    new Dish('Хумус с лавашом',     290, 220, true),
    new Dish('Тыквенный крем-суп',  260, 300, true),
];
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Задача 8</title></head>
<body>

<h2>Задача 8: Меню ресторана</h2>

<table border="1" cellpadding="8">
    <tr bgcolor="#cccccc">
        <th>Название</th><th>Цена, ₽</th><th>Вес, г</th><th>Тип</th>
    </tr>
    <?php foreach ($dishes as $d): ?>
        <tr>
            <td><?= $d->name ?></td>
            <td><?= $d->price ?></td>
            <td><?= $d->weight ?></td>
            <td><?= $d->vegLabel() ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

<?php
/*
=== Логика кода ===
1. Класс Dish с четырьмя публичными типизированными свойствами:
   name, price, weight, isVegetarian.
2. Конструктор принимает все 4 параметра и заполняет свойства.
3. Метод vegLabel() возвращает строку: для вегетарианского блюда —
   "🥦 Вегетарианское", для невегетарианского — прочерк.
4. Создаём массив из 8 объектов Dish, часть из которых вегетарианские,
   часть — нет.
5. В таблице выводим название, цену, вес и метку (через метод объекта).
   Так клиент сразу видит, какие блюда подходят вегетарианцам.

=== Объяснение методов ===

class Dish { ... } — объявление класса с публичными типизированными свойствами.

__construct(...) — конструктор. Принимает 4 параметра и инициализирует
    свойства через $this->property = $param.

vegLabel() — метод объекта. Возвращает разную строку в зависимости от
    булева свойства isVegetarian (тернарный оператор).

new Dish('Борщ', 250, 350, false) — создание экземпляра класса. Аргументы
    передаются по позиции в конструктор.

$dishes — индексированный массив объектов Dish. Перебирается foreach,
    в каждой итерации $d — отдельный объект.

$d->name, $d->vegLabel() — обращение к свойствам и методам объекта
    через стрелку.

Логическое свойство bool: true — вегетарианское, false — нет. Удобно
    использовать в тернарном операторе для выбора метки.
*/
