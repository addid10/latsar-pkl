<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RejectFeedbackSupervisor extends Model
{
    use HasFactory;

    protected $table = 'ta_reject_feedback_supervisors';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
