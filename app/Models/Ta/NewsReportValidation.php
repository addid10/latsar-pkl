<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsReportValidation extends Model
{
    use HasFactory;

    protected $table = 'ta_news_report_validations';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
