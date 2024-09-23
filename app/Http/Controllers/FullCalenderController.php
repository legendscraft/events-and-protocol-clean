<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewEvent;

class FullCalenderController extends Controller
{
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function index(Request $request)
    {
        // dd($request);
        // if($request->ajax()) {
            /*$data = NewEvent::whereDate('start', '>=', $request->start)
                ->whereDate('end',   '<=', $request->end)
                ->get(['id', 'title', 'start', 'end']);
            return response()->json($data);*/
        // }
        if($request->ajax()) {
            $data = NewEvent::get(['id', 'title', 'start', 'end']);
            return response()->json($data);
        }
        # dd(response()->json($data));
        # return view('fullcalender');
    }
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function ajax(Request $request)
    {
        switch ($request->type) {
            case 'add':
                $event = NewEvent::create([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);

                return response()->json($event);
                break;
            case 'update':
                $event = NewEvent::find($request->id)->update([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);
                return response()->json($event);
                break;
            case 'delete':
                $event = NewEvent::find($request->id)->delete();
                return response()->json($event);
                break;
            default:
                # code...
                break;
        }
    }
}
