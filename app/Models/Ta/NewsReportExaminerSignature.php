<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsReportExaminerSignature extends Model
{
    use HasFactory;

    protected $table = 'ta_news_report_examiner_signatures';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
