<?php

namespace App\Exports;

use App\Models\Venue;
use App\Models\VenueCharge;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EventsReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $events;


    public function __construct($events)
    {
        $this->events = $events;
    }

    public function collection()
    {
        return $this->events;
    }

    public function headings(): array
    {
        return [
            'Event ID',
            'Event Name',
            'Start Date',
            'End Date',
            'Requester Name',
            'Department Name',
            'Venue Name',
            'Venue Charge',
            'Number of Attendees',
            'Created On'
        ];
    }

    public function map($event): array
    {
        $venue = $event->venues;
        if ($venue) {
            $venueCharges = VenueCharge::where('venue_id', $venue->id)->get();
            $charges = [];

            foreach ($venueCharges as $charge) {
                $charges[] = $charge->charges;
            }

            if (empty($charges)) {
                $charges = 'N/A';
            }
            // If charges exist, format them as a comma-separated string (or keep as array)
            else {
                $charges = implode(', ', $charges); // Converts ["10.00", "20.00"] → "10.00, 20.00"
            }
        }
        $user = $event->user;
        $department = $event->departments;

        return [
            $event->id,
            $event->title,
            $event->start,
            $event->end,
            $user->other_names ?? 'N/A',
            $department->dept_name ?? 'N/A',
            $venue->name ?? 'N/A',
            $charges ?? 'N/A',
            $event->no_of_attendees,
            $event->created_at ? $event->created_at->format('jS M Y') : 'N/A'
        ];
    }
}
