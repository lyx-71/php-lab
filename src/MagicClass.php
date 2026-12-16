<?php

namespace App;

class MagicClass
{
    public function __construct()
    {
        echo "__construct вызван<br>";
    }

    public function __destruct()
    {
        echo "__destruct вызван<br>";
    }

    public function __call($name, $arguments)
    {
        echo "__call вызван: имя метода - $name<br>";
    }

    public static function __callStatic($name, $arguments)
    {
        echo "__callStatic вызван: имя метода - $name<br>";
    }

    public function __get($name)
    {
        echo "__get вызван: имя свойства - $name<br>";
    }

    public function __set($name, $value)
    {
        echo "__set вызван: имя свойства - $name, значение - $value<br>";
    }

    public function __isset($name)
    {
        echo "__isset вызван: имя свойства - $name<br>";
        return false;
    }

    public function __unset($name)
    {
        echo "__unset вызван: имя свойства - $name<br>";
    }

    public function __sleep()
    {
        echo "__sleep вызван<br>";
        return [];
    }

    public function __wakeup()
    {
        echo "__wakeup вызван<br>";
    }

    public function __toString()
    {
        echo "__toString вызван<br>";
        return "MagicClass";
    }

    public function __invoke($arg)
    {
        echo "__invoke вызван: аргумент - $arg<br>";
    }

    public function __set_state($array)
    {
        echo "__set_state вызван<br>";
        return new self();
    }

    public function __clone()
    {
        echo "__clone вызван<br>";
    }

    public function __debugInfo()
    {
        echo "__debugInfo вызван<br>";
        return [];
    }
}