<?php
/*
=== ЗАДАНИЕ ===
Задача 9: Товары со скидкой

Создайте два класса для работы с товарами: обычный товар и товар со скидкой
(наследование).

Создайте объекты товаров:
- 3 обычных товара (молоко, хлеб, яйца)
- 2 товара со скидкой (сыр со скидкой 10%, масло со скидкой 20%)

Все товары вывести на экран. Товары со скидкой выделить другим цветом фона.
*/

class Product {
    public string $name;
    public float  $price;

    public function __construct(string $name, float $price) {
        $this->name  = $name;
        $this->price = $price;
    }

    public function getFinalPrice(): float {
        return $this->price;
    }
}

class DiscountedProduct extends Product {
    public int $discountPercent;

    public function __construct(string $name, float $price, int $discountPercent) {
        parent::__construct($name, $price);
        $this->discountPercent = $discountPercent;
    }

    public function getFinalPrice(): float {
        return $this->price * (1 - $this->discountPercent / 100);
    }
}

$products = [
    new Product('Молоко', 90),
    new Product('Хлеб',   55),
    new Product('Яйца',  120),
    new DiscountedProduct('Сыр',   500, 10),
    new DiscountedProduct('Масло', 220, 20),
];
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Задача 9</title></head>
<body>

<h2>Задача 9: Товары со скидкой (наследование)</h2>

<table border="1" cellpadding="8">
    <tr bgcolor="#cccccc">
        <th>Товар</th><th>Цена</th><th>Скидка</th><th>Итоговая цена</th>
    </tr>
    <?php foreach ($products as $p): ?>
        <?php $bg = $p instanceof DiscountedProduct ? '#ffe4b5' : '#ffffff'; ?>
        <tr bgcolor="<?= $bg ?>">
            <td><?= $p->name ?></td>
            <td><?= $p->price ?> ₽</td>
            <td><?= $p instanceof DiscountedProduct ? $p->discountPercent . '%' : '—' ?></td>
            <td><?= number_format($p->getFinalPrice(), 2, '.', '') ?> ₽</td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

<?php
/*
=== Логика кода ===
1. Объявляем базовый класс Product со свойствами name и price и методом
   getFinalPrice(), который возвращает обычную цену (без скидки).
2. Объявляем класс DiscountedProduct extends Product — наследник.
   Добавляет своё свойство $discountPercent и собственный конструктор,
   в котором через parent::__construct(...) вызывает родительский
   конструктор для общих свойств.
3. В DiscountedProduct переопределяем (override) getFinalPrice():
   возвращает цену с учётом процента скидки.
4. Создаём массив товаров: 3 обычных Product и 2 DiscountedProduct.
5. В цикле foreach для каждого товара через instanceof проверяем,
   является ли он товаром со скидкой. Если да — выделяем строку
   другим цветом фона и показываем процент скидки.
6. Итоговую цену получаем через единый интерфейс getFinalPrice() —
   полиморфизм сам выбирает правильную реализацию.

=== Объяснение методов ===

class DiscountedProduct extends Product — наследование. Класс DiscountedProduct
    получает все публичные/защищенные свойства и методы родителя Product,
    может добавлять свои и переопределять существующие.

parent::__construct($name, $price) — вызов конструктора родительского класса
    из дочернего. Чтобы не дублировать код инициализации общих свойств,
    делегируем эту работу родителю.

getFinalPrice() в DiscountedProduct — переопределение метода (полиморфизм).
    Когда вызываем $p->getFinalPrice(), PHP сам выбирает реализацию:
    у обычного Product вернет цену без изменений, у DiscountedProduct —
    с учетом скидки.

$p instanceof DiscountedProduct — оператор проверки, является ли объект
    экземпляром класса (или его потомком). Возвращает true/false.
    Удобно для условной логики (выделить цветом и т.п.).

number_format($value, 2, '.', '') — форматирование числа: 2 знака после
    точки, разделитель дробной части '.', разделитель тысяч пустой.
    Полезно, чтобы цены 198.0 отображались как 198.00.

float $price — типизированное свойство с плавающей точкой.

Принцип ООП: общая логика — в Product, специфика скидки — в наследнике.
    Это уменьшает дублирование и облегчает расширение.
*/
