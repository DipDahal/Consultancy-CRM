<?php

namespace App\Imports;

use App\Models\lead;
use Maatwebsite\Excel\Concerns\ToModel;

class ImportUser implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        try {
            return new lead([
                'firstName' => $row[0],
                'middleName' => $row[1],
                'lastName' => $row[2],
                'sex' => $row[3],
                'dateOfBirth' => $row[4],
                'passportNo' => $row[5],
                'phoneNumber' => $row[6],
                'emailAddress' => $row[7],
                'referredBy' => $row[8],
                'branch' => $row[9],
                'marketingManager' => $row[10],
                'visaHold' => $row[11],
                'street' => $row[12],
                'district' => $row[13],
                'state' => $row[14],
                'postCode' => $row[15],
                'country' => $row[16],
                'category' => $row[17],
                'description' => $row[18],
                'agencyId' => $row[19],
            ]);
        } catch (\Throwable $th) {
            return back()->withErrors(['message' => 'Please check the format for inserting data']);
        }
    }
}
