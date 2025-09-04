<?php

namespace App\Imports;


use Maatwebsite\Excel\Concerns\ToModel;
use App\SpecialDoctor;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Traits\Token;

class SpecialUsersImport implements ToModel, WithHeadingRow
{   
    use Token; 

    public function model(array $row)
    {
        $specialdoctor = SpecialDoctor::firstorCreate(['mobile' => $row['mobile']],['name' => $row['name'],
        'email' => $row['email']]);
        if($specialdoctor->wasRecentlyCreated){
            $specialdoctor->token = $this->encodeId($specialdoctor->id);
            $specialdoctor->save();    
        }
    }
    
    public function startRow(): int
    {
        return 2;
    }

}
