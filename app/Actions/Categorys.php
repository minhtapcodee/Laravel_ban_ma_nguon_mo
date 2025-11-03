<?php

namespace App\Actions;

class Categorys
{
  static $list = [
    '0' => 'Php & Mysql',
    '1' => 'NodeJs',
    '2' => 'C#',
    '3' => 'Java',
    '4' => 'Python',
    '5' => 'C & C++',
    '6' => 'JavaScript',
    '7' => 'WordPress',
    '8' => 'Mobile',
    '9' => 'Unity',
    '10' => 'Template',
    '11' => 'Khác',
  ];

  static public function get($data)
  {
    return isset(static::$list[$data]) ? static::$list[$data] : null;
  }
  static $images = [
    '0' => 'php.jpg',
    '1' => 'nodejs.jpg',
    '2' => 'csharp.png',
    '3' => 'java.jpg',
    '4' => 'python.jpg',
    '5' => 'cpp.jpg',
    '6' => 'javascript.jpg',
    '7' => 'wordpress.jpg',
    '8' => 'mobile.jpg',
    '9' => 'unity.jpg',
    '10' => 'template.jpg',
    '11' => 'other.jpg',
  ];

  static public function getImage($key)
  {
    return isset(static::$images[$key])
      ? asset('assets/img/' . static::$images[$key])
      : asset('assets/img/default.png');
  }
}