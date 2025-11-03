<?php

namespace App\Actions;

class Type
{
  static $list = [
    '0' => 'Framework-Template',
    '1' => 'Website',
    '2' => 'Game',
    '3' => 'Ứng dụng',
  ];

  static public function get($data)
  {
    return isset(static::$list[$data]) ? static::$list[$data] : null;
  }
}
