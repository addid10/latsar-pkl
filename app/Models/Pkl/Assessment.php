<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $appends = [
        'total_score'
    ];

    protected $table = 'pkl_assessments';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected function totalScore(): Attribute
    {
        if (empty($this->solution) || empty($this->literature || empty($this->presentation))) return Attribute::make(get: fn($value) => 0);
        $totalScore = $this->solution + $this->literature + $this->presentation;

        return Attribute::make(get: fn($value) => $totalScore);
    }
}
