<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSettings extends Model
{
    protected $fillable = [
        'is_open',
        'opening_time',
        'closing_time',
        'store_name',
        'store_description',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'is_open' => true,
            'opening_time' => '07:00',
            'closing_time' => '15:30',
            'store_name' => 'KantinGO',
        ]);
    }
}
