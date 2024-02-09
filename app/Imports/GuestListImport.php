<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class GuestListImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $guestListData = [];

        foreach ($rows as $row) {
            $guestListData[] = [
                'event_id' => $row[0], // Assuming event_id is in the first column
                'surname' => $row[1],
                'other_names' => $row[2],
                'id_passport_number' => $row[3],
                'phone_number' => $row[4],
                'vehicle_no_plate' => $row[5],
                'is_vip' => $row[6],
            ];
        }

        return $guestListData;
    }
}
