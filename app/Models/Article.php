<?php

namespace App\Models;

class Article
{
    // Mock dữ liệu mẫu
    protected static $data = [
        1 => ['id'=>1, 'title'=>'Giới thiệu Laravel', 'body'=>'Nội dung A'],
        2 => ['id'=>2, 'title'=>'Blade Components', 'body'=>'Nội dung B'],
    ];

    public static function findOrFail($id)
    {
        if (isset(static::$data[$id])) {
            return (object) static::$data[$id];
        }
        abort(404, "Bài viết không tồn tại");
    }
}
