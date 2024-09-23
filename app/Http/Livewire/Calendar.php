<?php

namespace App\Http\Livewire;
use Livewire\Component;

class Calendar extends Component
{
    public $name = 'Barry';
    public $events = [];

    public function updatedName()
    {
        $this->emit("refreshCalendar");
    }

    public function getNamesProperty()
    {
        return [
            'Barry',
            'Taylor',
            'Caleb',
        ];
    }

    public function getTasksProperty()
    {
        switch ($this->name) {
            case 'Barry':
                return ['Debugbar', 'IDE Helper'];
            case 'Taylor':
                return ['Laravel', 'Jetstream'];
            case 'Caleb':
                return ['Livewire', 'Sushi'];
        }

        return [];
    }

    public function eventReceive($event)
    {
        $this->events[] = 'eventReceive: ' . print_r($event, true);
    }

    public function eventDrop($event, $oldEvent)
    {
        # dd($event);
        $this->events[] = 'eventDrop: ' . print_r($oldEvent, true) . ' -> ' . print_r($event, true);
    }


    # ~~~~~~~~~~~~~Calling custom methods
    /*public static function event($event)
    {
        return $event;
        # print_r($event);
    }*/
    # ~~~~~~~~~~~~~Calling custom methods


    public function render()
    {
        return view('calendar');
    }
}
