<?php

namespace App\Models\Pkl;

use App\Helpers\DateHelper;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Progress extends Model
{
    use HasFactory;

    protected $appends = [
        'date_convert'
    ];

    protected $table = 'pkl_progresses';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected function dateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDateWithoutDayName($this->date));
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'pkl_member_id');
    }

}
