<?php

namespace App\Exports;

use App\Models\Contact;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExportUser implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // return Contact::select('name','email')->get();
    }
}
