<?php

namespace App\Http\Livewire;

use App\Models\Event;
use App\Models\Facilitator;
use App\Models\FacilitatorItem;
use App\Models\NewEvent;
use App\Models\Venue;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;

class Dashboard extends Component
{
    public $title, $purpose, $venue, $vip_present, $no_of_attendees, $event_facilitator;
    public function mount(Request $request){
        # dd('Hit');
        /*$event = Calendar::event(
            "Valentine's Day", //event title
            true, //full day event?
            '2015-02-14', //start time, must be a DateTime object or valid DateTime format (http://bit.ly/1z7QWbg)
            '2015-02-14', //end time, must be a DateTime object or valid DateTime format (http://bit.ly/1z7QWbg),
            1, //optional event ID
            [
                'url' => 'http://full-calendar.io'
            ]
        );
        dd($event);*/
        if($request->ajax()) {
            # $data = NewEvent::get(['id', 'title', 'start', 'end']);
            $data = Event::get(['id', 'title', 'start', 'end']);
            // dd($data);
            return response()->json($data);
        }
    }

    public function ajax(Request $request)
    {
        switch ($request->type) {
            case 'add':
                $vip_present = 0;
                if($request->vip_present){
                    $vip_present = 1;
                }
                # dd($request);
                /*$event = NewEvent::create([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);*/
                $event = Event::create([
                    'title' => $request->title,
                    'purpose' => $request->purpose,
                    'vip_present' => $vip_present,
                    'start' => Carbon::parse($request->start),
                    'end' => Carbon::parse($request->end),
                    'no_of_attendees' => $request->no_of_attendees,
                    'facilitator_id' => $request->facilitator_id,
                    'venue' => $request->venue,
                    'created_by' => auth()->user()->id,
                ]);

                return response()->json($event);
                break;
            case 'update':
                /*$event = NewEvent::find($request->id)->update([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);*/

                $event = Event::find($request->id)->update([
                    'title' => $request->title,
                    'start' => Carbon::parse($request->start),
                    'end' => Carbon::parse($request->end),
                ]);

                return response()->json($event);
                break;
            case 'delete':
                # $event = NewEvent::find($request->id)->delete();
                $event = Event::find($request->id)->delete();
                return response()->json($event);
                break;
            default:
                # code...
                break;
        }
    }

    public function fetchFacilitatorItem(Request $request){

        # dd($request->facilitator_id);
        $facilitatorItems = FacilitatorItem::where(['facilitator_id' => $request->facilitator_id, 'active' => 1])->get();
        # dd(json_encode($facilitatorItems));
        return response()->json($facilitatorItems,200);
        # return response()->json(['data' => json_encode($facilitatorItems)],200);
    }

    public function render()
    {
        # return view('dashboard');
        # return view('fullcalender');
        $venues = Venue::with('venueArea')->where('delete_status',0)->get();
        $facilitators = Facilitator::where('active',1)->get();
        return view('dashboard-calendar',compact('venues','facilitators'));
    }
}
