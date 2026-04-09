<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $table = 'pkl_documents';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public static function getDocumentId($documentName): string
    {
        return self::whereName($documentName)->first()->id;
    }
}
