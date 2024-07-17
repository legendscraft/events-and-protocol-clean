<?php

namespace App\Exports;

use App\Models\EventGuest;
use App\Models\Guest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class GuestsExport implements FromCollection, WithHeadings, WithColumnWidths
{
    protected $eventId;

    public function __construct($eventId)
    {
        $this->eventId = $eventId;
    }

    public function collection()
    {
        return EventGuest::where('event_id', $this->eventId)->get([
            'last_name', 'first_name', 'phone', 'email', 'is_vip', 'id_passport_no','consent','via_fileupload'
        ])->map(function ($guest) {
            $guest->via_fileupload = $guest->via_fileupload == 1 ? 'Yes' : 'No';
            $guest->is_vip = $guest->is_vip == 1 ? 'Yes' : 'No';
            $guest->consent = $guest->consent == 1 ? 'Yes' : 'No';
            return $guest;
        });
    }

    public function headings(): array
    {
        return [
            'Last Name',
            'First Name',
            'Phone',
            'Email',
            'Is VIP',
            'ID/Passport No',
            'Photography Consent',
            'Registered Via FileUpload'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 20,
            'C' => 20,
            'D' => 30,
            'E' => 10,
            'F' => 20,
            'G' => 30,
            'H' => 30,
        ];
    }
}
