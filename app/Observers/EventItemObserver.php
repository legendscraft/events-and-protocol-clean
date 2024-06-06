<?php

namespace App\Observers;

use App\Models\EventItem;
use App\Models\Event;
use App\Mail\EventModificationMail;
use Illuminate\Support\Facades\Mail;

class EventItemObserver
{
    /**
     * Handle the EventItem "created" event.
     */
    public function created(EventItem $eventItem)
    {
        $this->sendModificationNotification($eventItem);
    }

    /**
     * Handle the EventItem "updated" event.
     */
    public function updated(EventItem $eventItem)
    {
        $this->sendModificationNotification($eventItem);
    }

    /**
     * Handle the EventItem "deleted" event.
     */
    public function deleted(EventItem $eventItem)
    {
        $this->sendModificationNotification($eventItem);
    }

    /**
     * Send modification notification.
     */
    protected function sendModificationNotification(EventItem $eventItem)
    {
        $event = $eventItem->event;
        $user = $event->user; // Assuming Event has a relationship to User

        $data = [
            'name' => $user->name,
            'event_name' => $event->title,
            'event_details' => [
                'title' => $event->title,
                'start' => $event->start,
                'end' => $event->end,
                'purpose' => $event->purpose,
                'no_of_attendees' => $event->no_of_attendees,
                'vip_present' => $event->vip_present,
                'venue_name' => $event->venue->name ?? 'N/A',
            ],
            'url' => route('events.show', $event->id),
        ];

        Mail::to($user->email)->send(new EventModificationMail($data));
    }
}
