<?php
namespace App\Support;

class Bn
{
    public static function digits($v): string
    {
        return strtr((string) $v, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']);
    }

    public static function num($v, int $places = 2): string
    {
        return self::digits(number_format((float) $v, $places));
    }

    public static function date($v): string
    {
        if (!$v) return '-';
        $months = ['জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
        $t = strtotime($v);
        return self::digits(date('j', $t)) . ' ' . $months[date('n', $t) - 1] . ' ' . self::digits(date('Y', $t));
    }
}
