<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class visaTypeDocument extends Model
{
    use HasFactory;
    protected $table = 'visatype_document';
    protected $fillable = ['agencyId','visatypeId','type','description','path'];
}
