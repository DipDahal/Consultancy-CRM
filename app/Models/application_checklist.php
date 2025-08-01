<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class application_checklist extends Model
{
    use HasFactory;
    protected $table = "application_checklist";
    protected $fillable = ['type'];
}
