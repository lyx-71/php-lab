<?php

require 'vendor/autoload.php';

use App\MagicClass;

echo "<h3>Создание объекта</h3>";
$obj = new MagicClass();

echo "<h3>Вызов несуществующего метода</h3>";
$obj->nonExistentMethod();

echo "<h3>Вызов несуществующего статического метода</h3>";
MagicClass::nonExistentStaticMethod();

echo "<h3>Чтение несуществующего свойства</h3>";
$value = $obj->nonExistentProperty;

echo "<h3>Запись в несуществующее свойство</h3>";
$obj->nonExistentProperty = "value";

echo "<h3>Проверка isset()</h3>";
isset($obj->nonExistentProperty);

echo "<h3>Удаление свойства</h3>";
unset($obj->nonExistentProperty);

echo "<h3>Преобразование в строку</h3>";
echo $obj;

echo "<h3>Вызов объекта как функции</h3>";
$obj("аргумент");

echo "<h3>Клонирование</h3>";
$clone = clone $obj;

echo "<h3>Сериализация</h3>";
$serialized = serialize($obj);

echo "<h3>Десериализация</h3>";
$unserialized = unserialize($serialized);

echo "<h3>var_dump</h3>";
var_dump($obj);

echo "<h3>Уничтожение объекта</h3>";
unset($obj);

use App\Point;
use App\Vector;

echo "<h3>Геометрия</h3>";

$t1 = new Point(2, 3);
echo "T1: $t1<br>";

$v1 = new Vector(3, 4);
echo "V1: $v1, длина: " . $v1->length() . "<br>";

$v2 = new Vector(0, 0);
echo "V2: $v2, нулевой? " . ($v2->isZero() ? "да" : "нет") . "<br>";

$v3 = new Vector(-4, 3);
echo "V3: $v3, длина: " . $v3->length() . "<br>";

echo "V1 и V3 перпендикулярны? " . ($v1->isPerpendicularTo($v3) ? "да" : "нет") . "<br>";

$t1->moveX($v1->getX());
$t1->moveY($v1->getY());
echo "T1 после переноса на V1: $t1<br>";