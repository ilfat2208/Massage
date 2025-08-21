<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ScaledImage404Controller extends Controller
{
    /**
     * @param string $fname имя файла (если нужен путь к файлу)
                        Ex.: '0.jpg' по умолч пуст.строка
    * @return string Ex.: '/home/andrew/project/shop/public/storage/product/' */
    public static function fsPath($fname='') {
    return public_path("public/uploads/listing_featured_photos/{$fname}");
    }
}
