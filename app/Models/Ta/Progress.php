<?php

namespace App\Models\Ta;

use App\Helpers\DateHelper;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $appends = [
        'date_convert'
    ];

    protected $table = 'ta_progresses';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected function dateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDateWithoutDayName($this->date));
    }
}
