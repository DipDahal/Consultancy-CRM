<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ResponseSequence;
use Illuminate\Http\Request;

class downloadController extends Controller
{
    public function index($filename){
        $filename = str_replace('_','\\',$filename);
        $path = storage_path().'\\'.'app\\'.$filename;
    if (file_exists($path)) {
        return response()->download($path);
    }

    }
}
