<?php

namespace App\Imports;

use App\Models\Guest;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class GuestListImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $eventId;

    // Set the eventId
    public function setEventId($eventId)
    {
        $this->eventId = $eventId;
        return $this;
    }

    public function model(array $row)
    {
        return new Guest([
            'surname' => $row['surname'],
            'other_names' => $row['other_names'],
            'id_passport_number' => $row['idpassport_number'],
            'phone_number' => $row['phone_number'],
            'vehicle_no_plate' => $row['vehicle_no_plate'],
            'is_vip' => strtoupper($row['is_vip_yesno']) == 'YES', // Assuming 'is_vip_yes no' is a boolean field
            'event_id' => $this->eventId,
        ]);
    }

    public function rules(): array
    {
        return [
            'surname' => 'required',
            'other_names' => 'required',
            'idpassport_number' => 'required|unique:guests,id_passport_number',
            'phone_number' => 'required',
            'vehicle_no_plate' => 'required',
            'is_vip_yesno' => Rule::in(['Yes', 'No']),
        ];
    }
}
