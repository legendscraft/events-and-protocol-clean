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
        return EventGuest::where('event_id', $this->eventId)->get(['id', 'first_name', 'last_name', 'phone', 'email', 'is_vip' ,'id_passport_no', 'created_at']);
    }

    public function headings(): array
    {
        return [
            'ID',
            'First Name',
            'Last Name',
            'Phone Number',
            'Email',
            'Is VIP',
            'ID/Passport No',
            'Created At',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 20,
            'C' => 20,
            'D' => 20,
            'E' => 30,
            'F' => 10,
            'G' => 20,
            'H' => 30,
        ];
    }
}
