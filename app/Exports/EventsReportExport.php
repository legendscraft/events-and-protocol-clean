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
            'Event Type',
            'Venue Charge',
            'Number of Attendees',
            'Created On'
        ];
    }

    public function map($event): array
    {
        $venue = $event->venues;
        $eventTypes = $event->eventType;
        if ($venue) {
            $venueCharges = VenueCharge::where('venue_id', $venue->id)->where('event_type_id',$event->event_type)->first();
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
            $eventTypes->name ?? 'N/A',
            $venueCharges->charges ?? '0',
            $event->no_of_attendees,
            $event->created_at ? $event->created_at->format('jS M Y') : 'N/A'
        ];
    }
}
