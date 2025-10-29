<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

class Setting extends Model implements TranslatableContract
{
    use Translatable;
    use HasFactory;

    public $translatedAttributes = ['title', 'content', 'address'];
    protected $fillable = [
        'id',
        'logo',
        'favicon',
        'instagram',
        'facebook',
        'phone',
        'email',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public static function checkSettings()
    {
        $setting = self::all();
        if (count($setting) < 1) {
            $data = [
                'id' => 1,
            ];

            foreach (config('app.lang') as $key => $value) {
                $data[$key]['title'] = $value;
            }

            self::create($data);
        }

        return self::first();
    }
}
