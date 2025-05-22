<?php

use App\Http\Controllers\TemplateUploadController;
/*use App\Http\Livewire\Components\Buttons;
use App\Http\Livewire\Components\Forms;
use App\Http\Livewire\Components\Modals;
use App\Http\Livewire\Components\Notifications;
use App\Http\Livewire\Components\Typography;*/
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\Department\Create;
use App\Http\Livewire\Department\Edit;
use App\Http\Livewire\Err404;
use App\Http\Livewire\Err500;
use App\Http\Livewire\Event\Calendar;
use App\Http\Livewire\Home;
use App\Http\Livewire\ResetPassword;
use App\Http\Livewire\ForgotPassword;
use App\Http\Livewire\Lock;
use App\Http\Livewire\Auth\Login;
use App\Http\Livewire\Profile;
use App\Http\Livewire\Auth\Register;
use App\Http\Livewire\Department\ManageApproval;
use App\Http\Livewire\ForgotPasswordExample;
use App\Http\Livewire\Index;
use App\Http\Livewire\LoginExample;
use App\Http\Livewire\ProfileExample;
use App\Http\Livewire\RegisterExample;
use App\Http\Livewire\TemplateUpload\GuestList;
use App\Http\Livewire\Transactions;
use App\Http\Livewire\Welcome;
use App\Mail\ApprovalNotifications;
use App\Mail\ApprovalReminders;
use App\Mail\ApprovedMail;
use App\Mail\FacilitatorNotification;
use App\Mail\VenueAllocatedMail;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Livewire\ResetPasswordExample;
use App\Http\Livewire\UpgradeToPro;
use App\Http\Livewire\Users;
use Illuminate\Support\Str;
use Livewire\Livewire;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::redirect('/', '/login');

Route::get('/register', Register::class)->name('register');

Route::get('/login', Login::class)->name('login');

#Guest Views
Route::get('/view-calendar', \App\Http\Livewire\GuestUser\Index::class)->name('view-calendar');
Route::get('/guest/view-calendar', \App\Http\Livewire\GuestUser\Index::class);
Route::get('/guest/calendar/events', [\App\Http\Livewire\GuestUser\Index::class, 'mount']);
Route::get('/guest/home', \App\Http\Livewire\GuestUser\Home::class)->name('guest.home');
Route::get('/guest/events', \App\Http\Livewire\GuestUser\Events::class)->name('guest.events');
Route::get('/guest/events/{id}', \App\Http\Livewire\GuestUser\Show::class)->name('guest.events.show');
Route::get('/guest/receipts', \App\Http\Livewire\GuestUser\Receipt::class)->name('guest.events.receipts');
Route::get('/verify-email/{ulid}', [\App\Http\Livewire\GuestUser\Show::class, 'verifyEmail'])->name('verify.email');


Route::get('/forgot-password', ForgotPassword::class)->name('forgot-password');

Route::get('/reset-password/{id}', ResetPassword::class)->name('reset-password')->middleware('signed');

Route::get('/404', Err404::class)->name('404');
Route::get('/500', Err500::class)->name('500');
Route::get('/upgrade-to-pro', UpgradeToPro::class)->name('upgrade-to-pro');

Route::get('/su-events-manual', function () {
    $path = public_path('assets/pdfs/SUEventsManual.pdf');
    return response()->file($path);
});

Route::middleware('auth')->group(function () {

    # -------------------------------------- System routes --------------------------------------
    Route::get('/welcome', Welcome::class)->name('welcome');
    Route::get('/home', Home::class)->name('home');
    Route::post('/action-event', [Home::class, 'actionEvent'])->name('action.event');

    # Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    // Route::post('/fetch-children', Dashboard::class,'fetchChildren');
    Route::post('/fetch-children', [Dashboard::class, 'fetchChildren']);
    // Calendar
    # Livewire::component('calendar', Calendar::class);
    Route::get('/', function(){
        return redirect('home');
    });
    # Route::view('/', 'dashboard');
    # Route::view('/', 'tinkerwell');

    Route::get('fullcalender', [App\Http\Controllers\FullCalenderController::class, 'index']);
    Route::post('fullcalenderAjax', [App\Http\Controllers\FullCalenderController::class, 'ajax']);

    Route::get('fullcalendar', [Dashboard::class, 'mount']);
    Route::post('fullcalendarAjax', [Dashboard::class, 'ajax']);
    Route::post('fetch-facilitator-items', [Dashboard::class, 'fetchFacilitatorItem']);
    Route::post('register-facilitator', [Dashboard::class, 'registerFacilitator']);
    Route::post('fetch-events-per-selection', [Dashboard::class, 'fetchEventsPerSelection']);

    /*Livewire::component('calendar', Calendar::class);

    Route::get('calendar/events', function(\Illuminate\Http\Request $request) {
        $name = $request->get('name');

        $events = [];
        foreach (range(0,6) as $i) {
            $events[] = [
                'id' => uniqid(),
                'title' => Str::random(4) . $name ,
                'start' => now()->addDay(random_int(-10, 10))->toDateString(),
            ];
        }

        return $events;

    });*/

    # Departments
    Route::get('/department', \App\Http\Livewire\Department\Index::class)->name('department');
    Route::get('/create-department', Create::class)->name('create-department');
    Route::get('/edit-department/{id}', Edit::class)->name('edit-department');
    Route::get('/manage-approval/{id}', ManageApproval::class)->name('manage-approval');

    # Facilitator
    Route::get('/facilitator', \App\Http\Livewire\Facilitator\Index::class)->name('facilitator');
    Route::get('/create-facilitator', \App\Http\Livewire\Facilitator\Create::class)->name('create-facilitator');
    Route::get('/edit-facilitator/{id}', \App\Http\Livewire\Facilitator\Edit::class)->name('edit-facilitator');

    # Facilitator Item
    Route::get('/facilitator-item', \App\Http\Livewire\FacilitatorItem\Index::class)->name('facilitator-item');
    Route::get('/create-facilitator-item', \App\Http\Livewire\FacilitatorItem\Create::class)->name('create-facilitator-item');
    Route::get('/edit-facilitator-item/{id}', \App\Http\Livewire\FacilitatorItem\Edit::class)->name('edit-facilitator-item');

    # Facilitator Item Charges
    Route::get('/facilitator-item-charge', \App\Http\Livewire\FacilitatorItemCharges\Index::class)->name('facilitator-item-charge');
    Route::get('/create-facilitator-item-charge', \App\Http\Livewire\FacilitatorItemCharges\Create::class)->name('create-facilitator-item-charge');
    Route::get('/edit-facilitator-item-charge/{id}', \App\Http\Livewire\FacilitatorItemCharges\Edit::class)->name('edit-facilitator-item-charge');

    #Facilitator Approval
    Route::get('/facilitatorApproval', \App\Http\Livewire\FacilitatorApproval\Index::class)->name('facilitatorApproval');

    # Users
    Route::get('/users', \App\Http\Livewire\User\Index::class)->name('users');
    Route::get('/create-user', \App\Http\Livewire\User\Create::class)->name('create-user');
    Route::get('/edit-user/{id}', \App\Http\Livewire\User\Edit::class)->name('edit-user');
    Route::get('/profile', Profile::class)->name('profile');

    # Template Type
    Route::get('/template-type', \App\Http\Livewire\TemplateType\Index::class)->name('template-type');
    Route::get('/create-template-type', \App\Http\Livewire\TemplateType\Create::class)->name('create-template-type');
    Route::get('/edit-template-type/{id}', \App\Http\Livewire\TemplateType\Edit::class)->name('edit-template-type');
    # Template Upload
    Route::get('/template-upload', \App\Http\Livewire\TemplateUpload\Index::class)->name('template-upload');
    Route::get('/create-template-upload', \App\Http\Livewire\TemplateUpload\Create::class)->name('create-template-upload');
    Route::get('/edit-template-upload/{id}', \App\Http\Livewire\TemplateUpload\Edit::class)->name('edit-template-upload');
    Route::get('/download-template/{id}', [TemplateUploadController::class, 'downloadTemplate'])->name('download-template');
    Route::get('/guest-list-template-upload', \App\Http\Livewire\TemplateUpload\GuestList::class)->name('guest-list-template-upload');
    # Report
    Route::get('/event-location', \App\Http\Livewire\Report\EventLocation::class)->name('event-location');
    Route::get('/event-department', \App\Http\Livewire\Report\EventDepartment::class)->name('event-department');
    Route::get('/event-venue', \App\Http\Livewire\Report\EventVenue::class)->name('event-venue');
    Route::get('/combined-report', \App\Http\Livewire\Report\CombinedReport::class)->name('combined-report');
    Route::get('/download/report', [\App\Http\Controllers\ReportController::class, 'downloadreport'])->name('download-report');
    Route::post('/download-report', [\App\Http\Livewire\Report\CombinedReport::class, 'download'])->name('download.report');
    #Campuses
    Route::get('/campus', \App\Http\Livewire\Campus\Index::class)->name('campus');
    Route::get('/create-campus', \App\Http\Livewire\Campus\Create::class)->name('create-campus');
    Route::get('/edit-campus/{id}', \App\Http\Livewire\Campus\Edit::class)->name('edit-campus');

    #Venue Type
    Route::get('/venueType', \App\Http\Livewire\VenueType\Index::class)->name('venueType');
    Route::get('/create-venueType', \App\Http\Livewire\VenueType\Create::class)->name('create-venueType');
    Route::get('/edit-venueType/{id}', \App\Http\Livewire\VenueType\Edit::class)->name('edit-venueType');

    #Venue Charge
    Route::get('/venueCharge', \App\Http\Livewire\VenueCharge\Index::class)->name('venueCharge');
    Route::get('/create-venueCharge', \App\Http\Livewire\VenueCharge\Create::class)->name('create-venueCharge');
    Route::get('/edit-venueCharge/{id}', \App\Http\Livewire\VenueCharge\Edit::class)->name('edit-venueCharge');

    #Event Approvers
    Route::get('/eventApprover', \App\Http\Livewire\EventApprover\Index::class)->name('eventApprover');
    Route::get('/create-eventApprover', \App\Http\Livewire\EventApprover\Create::class)->name('create-eventApprover');
    Route::get('/edit-eventApprover/{id}', \App\Http\Livewire\EventApprover\Edit::class)->name('edit-eventApprover');

    #Event Approvers
    Route::get('/approverPosition', \App\Http\Livewire\ApproverPosition\Index::class)->name('approverPosition');
    Route::get('/create-approverPosition', \App\Http\Livewire\ApproverPosition\Create::class)->name('create-approverPosition');
    Route::get('/edit-approverPosition/{id}', \App\Http\Livewire\ApproverPosition\Edit::class)->name('edit-approverPosition');
    #Event Requester Departments
    Route::get('/event-requester-department', \App\Http\Livewire\EventRequesterDepartment\Index::class)->name('event-requester-department');
    Route::get('/create-event-requester-department', \App\Http\Livewire\EventRequesterDepartment\Create::class)->name('create-event-requester-department');
    Route::get('/edit-event-requester-department/{id}', \App\Http\Livewire\EventRequesterDepartment\Edit::class)->name('edit-event-requester-department');

    #Venues & Venue Areas
    Route::get('/venue', \App\Http\Livewire\Venue\Index::class)->name('venues');
    Route::get('/create-venue', \App\Http\Livewire\Venue\Create::class)->name('create-venues');
    Route::get('/edit-venue/{id}', \App\Http\Livewire\Venue\Edit::class)->name('edit-venues');
    Route::get('/venue-area', \App\Http\Livewire\VenueArea\Index::class)->name('venue-areas');
    Route::get('/create-venue-area', \App\Http\Livewire\VenueArea\Create::class)->name('create-venue-areas');
    Route::get('/edit-venues-area/{id}', \App\Http\Livewire\VenueArea\Edit::class)->name('edit-venue-areas');

    #Venue Approval
    Route::get('/venueApproval', \App\Http\Livewire\VenueApproval\Index::class)->name('venueApproval');

    # Roles
    Route::get('/roles', \App\Http\Livewire\Role\Index::class)->name('roles');
    Route::get('/create-role', \App\Http\Livewire\Role\Create::class)->name('create-role');
    Route::get('/edit-role/{id}', \App\Http\Livewire\Role\Edit::class)->name('edit-role');
    Route::get('/show-role/{id}', \App\Http\Livewire\Role\Show::class)->name('show-role');

    #Permisssions
    Route::get('/permissions', \App\Http\Livewire\Permissions\Index::class)->name('permissions');
    Route::get('/create-permissions', \App\Http\Livewire\Permissions\Create::class)->name('create-permissions');
    Route::get('/edit-permissions/{id}', \App\Http\Livewire\Permissions\Edit::class)->name('edit-permissions');

    # Event
    Route::get('/manage-event/{ulid}', \App\Http\Livewire\Event\ManageEvent::class)->name('manage-event');
    Route::post('/manage-event/{ulid}/store-facilitator-items', [\App\Http\Livewire\Event\ManageEvent::class, 'storeFacilitatorItems'])->name('storeFacilitatorItems');
    Route::post('/manage-event/{ulid}/submit-data', [\App\Http\Livewire\Event\ManageEvent::class, 'submitData'])->name('submitData');
    Route::post('/check-if-present-event-items/{ulid}', [\App\Http\Livewire\Event\ManageEvent::class, 'checkIfPresentEventItems']);
    Route::post('/update-facilitator/{ulid}', [\App\Http\Livewire\Event\ManageEvent::class, 'updateFacilitator']);
    Route::post('/add-facilitator-item/{ulid}', [\App\Http\Livewire\Event\ManageEvent::class, 'addFacilitatorItemToCart']);
    Route::post('/remove-cart-item/{ulid}', [\App\Http\Livewire\Event\ManageEvent::class, 'removeCartItem']);
    Route::post('/get-cart-items/{ulid}', [\App\Http\Livewire\Event\ManageEvent::class, 'getCartItems']);
    // Route::post('/add-facilitator-item/ulid', [\App\Http\Livewire\Event\ManageEvent::class, 'addFacilitatorItemToCart']);
    Route::get('/event-details', \App\Http\Livewire\Event\Index::class)->name('event-details');
    Route::get('/event-approval/{ulid}', \App\Http\Livewire\Event\EventApproval::class)->name('event-approval');
    Route::post('/allocate-locally-managed-venue/{ulid}', [\App\Http\Livewire\Event\EventApproval::class, 'allocateLocallyManagedVenue']);

    // Requester Events
    Route::get('/requester-requests', \App\Http\Livewire\Event\RequesterRequests::class)->name('requester-requests');
    Route::get('/requester-pending-requests', \App\Http\Livewire\Event\RequesterPendingRequests::class)->name('requester-pending-requests');

    // Approver  Events
    Route::get('/approver-requests', \App\Http\Livewire\Event\ApproverRequests::class)->name('approver-requests');
    Route::get('/approver-pending-requests', \App\Http\Livewire\Event\ApproverPendingRequests::class)->name('approver-pending-requests');


    #Event Types
    Route::get('/event-type', \App\Http\Livewire\EventType\Index::class)->name('event-type');
    Route::get('/create-event-type', \App\Http\Livewire\EventType\Create::class)->name('create-event-type');
    Route::get('/edit-event-type/{id}', \App\Http\Livewire\EventType\Edit::class)->name('edit-event-type');

    #Event Categories
    Route::get('/event-category', \App\Http\Livewire\EventCategory\Index::class)->name('event-category');
    Route::get('/create-event-category', \App\Http\Livewire\EventCategory\Create::class)->name('create-event-category');
    Route::get('/edit-event-category/{id}', \App\Http\Livewire\EventCategory\Edit::class)->name('edit-event-category');

    #Event Subcategories
    Route::get('/event-subcategory', \App\Http\Livewire\EventSubCategory\Index::class)->name('event-subcategory');
    Route::get('/create-event-subcategory', \App\Http\Livewire\EventSubCategory\Create::class)->name('create-event-subcategory');
    Route::get('/edit-event-subcategory/{id}', \App\Http\Livewire\EventSubCategory\Edit::class)->name('edit-event-subcategory');

});


//Route::get('/play', function () {
//     $data = [];
//    $data['event_details']['title'] = 'test';
//    $data['event_details']['start'] = 'test';
//    $data['event_details']['end'] = 'test';
//    $data['event_details']['duration'] = 'test';
//    $data['event_details']['purpose'] = 'test';
//    $data['event_details']['no_of_attendees'] = 'test';
//    $data['event_details']['vip_present'] = 'test';
//    $data['event_details']['venue_name'] = 'test';
//    $data['url'] = 'test';
//    $data['name'] = 'test';
//    $data['event_name'] = 'test';
//    return new \App\Mail\ApprovalReminders($data);
//});

//Route::get('/play', function () {
//    // Simulate fetching an event from the database
//    $event = Event::with('venues', 'user')->first();
//
//    if ($event) {
//        // Pass the event object directly to the Mailable
//        return new VenueAllocatedMail($event);
//    } else {
//        return "No event found.";
//    }
//});
