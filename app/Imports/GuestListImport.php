<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use App\Models\Guest;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GuestListImport implements ToModel, WithHeadingRow
{

    public function model(array $row)
    {
        // Check if the array key exists before accessing it
        $event_id = isset($row[6]) ? $row[6] : null;

        return new Guest([
            'surname' => $row[0] ?? null,
            'other_names' => $row[1] ?? null,
            'id_passport_number' => $row[2] ?? null,
            'phone_number' => $row[3] ?? null,
            'vehicle_no_plate' => $row[4] ?? null,
            'is_vip' => $row[5] ?? null,
            'event_id' => $event_id,
        ]);
    }
}
