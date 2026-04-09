<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsReportValidation extends Model
{
    use HasFactory;

    protected $table = 'pkl_news_report_validations';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
