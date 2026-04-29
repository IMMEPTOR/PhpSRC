<?php
/*
=== ЗАДАНИЕ ===
Задача 10: Класс Student

Создайте класс Student, который хранит информацию о студенте:
- name — имя студента
- group — номер группы
- score — средний балл (от 2 до 5)

Создайте массив из 5 студентов с разными данными.
Выведите на экран таблицу со студентами.

CSS-оформление по заданию (фон, отступы, выравнивание, граница) —
по требованию пользователя CSS не используется. Делаем через HTML-атрибуты:
bgcolor, cellpadding, align.
*/

class Student {
    public string $name;
    public string $group;
    public float  $score;

    public function __construct(string $name, string $group, float $score) {
        $this->name  = $name;
        $this->group = $group;
        $this->score = $score;
    }
}

$students = [
    new Student('Иван Петров',     'ИС-21', 4.5),
    new Student('Анна Смирнова',   'ИС-21', 4.9),
    new Student('Олег Кузнецов',   'ПИ-22', 3.7),
    new Student('Мария Иванова',   'ПИ-22', 4.2),
    new Student('Сергей Сидоров',  'ИС-21', 3.1),
];
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Задача 10</title></head>
<body>

<h2>Задача 10: Список студентов</h2>

<table border="1" cellpadding="12">
    <tr bgcolor="#fff3cd">
        <th align="left">Имя</th>
        <th align="left">Группа</th>
        <th align="left">Средний балл</th>
    </tr>
    <?php foreach ($students as $s): ?>
        <tr bgcolor="#fff3cd">
            <td align="left"><?= $s->name ?></td>
            <td align="left"><?= $s->group ?></td>
            <td align="left"><?= $s->score ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

<?php
/*
=== Логика кода ===
1. Класс Student с тремя публичными типизированными свойствами:
   name (string), group (string), score (float).
2. Конструктор инициализирует все три свойства из переданных аргументов.
3. Создаём массив $students из 5 объектов Student с разными данными.
4. В HTML-таблице через foreach перебираем массив и выводим имя, группу
   и средний балл каждого студента.
5. Оформление по заданию (фон, отступы, выравнивание) делаем без CSS:
   bgcolor="#fff3cd" для строк, cellpadding="12" для отступов,
   align="left" для выравнивания.

=== Объяснение методов ===

class Student с тремя свойствами и конструктором — стандартная модель сущности.

float $score — тип с плавающей точкой, подходит для дробного среднего балла.

new Student('Имя', 'ИС-21', 4.5) — создание объекта.

Массив объектов и foreach — стандартный паттерн вывода коллекции.

cellpadding="12" — внутренние отступы ячейки (HTML-атрибут таблицы).
    По заданию padding 12px 15px — без CSS точное значение задать нельзя,
    выбран compromise через cellpadding.

align="left" — выравнивание содержимого ячейки по левому краю
    (устаревший HTML-атрибут, оставлен ради требования «без CSS»).

bgcolor="#fff3cd" — мягкий желтый фон ячеек (как требовало задание).

В реальных проектах все эти оформительские штуки делают через CSS, но
текущее ограничение — только HTML-атрибуты.
*/
