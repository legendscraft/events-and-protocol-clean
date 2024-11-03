<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        Schema::disableForeignKeyConstraints();
//        DB::table('permissions')->truncate();
        $permissions = [
            // User permissions
            ['id' => 1,'uuid' => Str::uuid(),'name' => 'manage-dashboard','display_name'=>'manage-dashboard','description'=>'manage dashboard'],

            ['id' => 2,'uuid' => Str::uuid(),'name' => 'manage-users','display_name'=>'manage-users','description'=>'manage-users'],
            ['id' => 3,'uuid' => Str::uuid(),'name' => 'add-user','display_name'=>'add-user','description'=>'add user'],
            ['id' => 4,'uuid' => Str::uuid(),'name' => 'edit-user','display_name'=>'edit-user','description'=>'edit user'],
            ['id' => 5,'uuid' => Str::uuid(),'name' => 'delete-user','display_name'=>'delete-user','description'=>'delete user'],
            ['id' => 6,'uuid' => Str::uuid(),'name' => 'view-user-list','display_name'=>'view-user-list','description'=>'view-user-list'],

            // Event request permissions
            ['id' => 7,'uuid' => Str::uuid(),'name' => 'create-event-request','display_name'=>'create-event-request','description'=>'create event request'],
            ['id' => 8,'uuid' => Str::uuid(),'name' => 'edit-event-request','display_name'=>'edit-event-request','description'=>'edit event request'],
            ['id' => 9,'uuid' => Str::uuid(),'name' => 'delete-event-request','display_name'=>'delete-event-request','description'=>'delete event request'],
            ['id' => 10,'uuid' => Str::uuid(),'name' => 'approve-event-request','display_name'=>'approve-event-request','description'=>'approve event request'],
            ['id' => 11,'uuid' => Str::uuid(),'name' => 'decline-event-request','display_name'=>'decline-event-request','description'=>'decline event request'],
            ['id' => 12,'uuid' => Str::uuid(),'name' => 'approve-department-event','display_name'=>'approve-department-event','description'=>'approve department event'],
            ['id' => 13,'uuid' => Str::uuid(),'name' => 'decline-department-event','display_name'=>'decline-department-event','description'=>'decline department event'],

            // Event Lists permissions (Pending and approved events)
            ['id' => 14,'uuid' => Str::uuid(),'name' => 'manage-my-events','display_name'=>'manage-my-events','description'=>'Manage my events'],
            ['id' => 15,'uuid' => Str::uuid(),'name' => 'view-approved-and-pending-requester-requests','display_name'=>'view-approved and pending-requester-requests','description'=>'View approved and pending requester requests'],
            ['id' => 16,'uuid' => Str::uuid(),'name' => 'view-approved and pending-approver-requests','display_name'=>'view-approved and pending-approver-requests','description'=>'View approved and pending approver requests'],

            // Calendar event permissions
            ['id' => 17,'uuid' => Str::uuid(),'name' => 'add-calendar-event','display_name'=>'add-calendar-event','description'=>'add calendar event'],
            ['id' => 18,'uuid' => Str::uuid(),'name' => 'edit-calendar-event','display_name'=>'edit-calendar-event','description'=>'edit calendar event'],
            ['id' => 19,'uuid' => Str::uuid(),'name' => 'delete-calendar-event','display_name'=>'delete-calendar-event','description'=>'delete calendar event'],

            // Venue type permissions
            ['id' => 20,'uuid' => Str::uuid(),'name' => 'add-venue-type','display_name'=>'add-venue-type','description'=>'add venue type'],
            ['id' => 21,'uuid' => Str::uuid(),'name' => 'edit-venue-type','display_name'=>'edit-venue-type','description'=>'edit venue type'],
            ['id' => 22,'uuid' => Str::uuid(),'name' => 'delete-venue-type','display_name'=>'delete-venue-type','description'=>'delete venue type'],
            ['id' => 23,'uuid' => Str::uuid(),'name' => 'view-venue-type','display_name'=>'view-venue-type-list','description'=>'view venue type list'],

            // Venue permissions
            ['id' => 24,'uuid' => Str::uuid(),'name' => 'manage-venue','display_name'=>'manage-venue','description'=>'manage venue'],
            ['id' => 25,'uuid' => Str::uuid(),'name' => 'add-venue','display_name'=>'add-venue','description'=>'add venue'],
            ['id' => 26,'uuid' => Str::uuid(),'name' => 'edit-venue','display_name'=>'edit-venue','description'=>'edit venue'],
            ['id' => 27,'uuid' => Str::uuid(),'name' => 'delete-venue','display_name'=>'delete-venue','description'=>'delete venue'],
            ['id' => 28,'uuid' => Str::uuid(),'name' => 'view-venue-list','display_name'=>'view-venue-list','description'=>'view venue list'],

            //Event classification permission
            ['id' => 29,'uuid' => Str::uuid(),'name' => 'manage-event-classification','display_name'=>'manage-event-classification','description'=>'manage-event-classification'],

            // Event type permissions
            ['id' => 30,'uuid' => Str::uuid(),'name' => 'add-event-type','display_name'=>'add-event-type','description'=>'add event type'],
            ['id' => 31,'uuid' => Str::uuid(),'name' => 'edit-event-type','display_name'=>'edit-event-type','description'=>'edit event type'],
            ['id' => 32,'uuid' => Str::uuid(),'name' => 'delete-event-type','display_name'=>'delete-event-type','description'=>'delete event type'],
            ['id' => 33,'uuid' => Str::uuid(),'name' => 'view-event-type-list','display_name'=>'view-event-type-list','description'=>'view event type list'],

            // Event category permissions
            ['id' => 34,'uuid' => Str::uuid(),'name' => 'add-event-category','display_name'=>'add-event-category','description'=>'add event category'],
            ['id' => 35,'uuid' => Str::uuid(),'name' => 'edit-event-category','display_name'=>'edit-event-category','description'=>'edit event category'],
            ['id' => 36,'uuid' => Str::uuid(),'name' => 'delete-event-category','display_name'=>'delete-event-category','description'=>'delete event category'],
            ['id' => 37,'uuid' => Str::uuid(),'name' => 'view-event-category-list','display_name'=>'view-event-category-list','description'=>'View event category list'],


            // Event subcategory permissions
            ['id' => 38,'uuid' => Str::uuid(),'name' => 'add-event-subcategory','display_name'=>'add-event-subcategory','description'=>'add event subcategory'],
            ['id' => 39,'uuid' => Str::uuid(),'name' => 'edit-event-subcategory','display_name'=>'edit-event-subcategory','description'=>'edit event subcategory'],
            ['id' => 40,'uuid' => Str::uuid(),'name' => 'delete-event-subcategory','display_name'=>'delete-event-subcategory','description'=>'delete event subcategory'],
            ['id' => 41,'uuid' => Str::uuid(),'name' => 'view-event-subcategory-list','display_name'=>'view-event-subcategory-list','description'=>'view event subcategory list'],


            // Role permissions
            ['id' => 42,'uuid' => Str::uuid(),'name' => 'manage-role','display_name'=>'manage-role','description'=>'manage role'],
            ['id' => 43,'uuid' => Str::uuid(),'name' => 'add-role','display_name'=>'add-role','description'=>'add role'],
            ['id' => 44,'uuid' => Str::uuid(),'name' => 'edit-role','display_name'=>'edit-role','description'=>'edit role'],
            ['id' => 45,'uuid' => Str::uuid(),'name' => 'delete-role','display_name'=>'delete-role','description'=>'delete role'],
            ['id' => 46,'uuid' => Str::uuid(),'name' => 'view-role-list','display_name'=>'view-role-list','description'=>'view role list'],

            // Permission
            ['id' => 47,'uuid' => Str::uuid(),'name' => 'add-permission','display_name'=>'add-permission','description'=>'add permission'],
            ['id' => 48,'uuid' => Str::uuid(),'name' => 'edit-permission','display_name'=>'edit-permission','description'=>'edit permission'],
            ['id' => 49,'uuid' => Str::uuid(),'name' => 'delete-permission','display_name'=>'delete-permission','description'=>'delete permission'],
            ['id' => 50,'uuid' => Str::uuid(),'name' => 'view-permission-list','display_name'=>'view-permission-list','description'=>'view permission list'],

            // template
            ['id' => 51,'uuid' => Str::uuid(),'name' => 'manage-template','display_name'=>'manage-template','description'=>'manage template'],
            ['id' => 52,'uuid' => Str::uuid(),'name' => 'add-template','display_name'=>'add-template','description'=>'add template'],
            ['id' => 53,'uuid' => Str::uuid(),'name' => 'edit-template','display_name'=>'edit-template','description'=>'edit-template'],
            ['id' => 54,'uuid' => Str::uuid(),'name' => 'delete-template','display_name'=>'delete-template','description'=>'delete template'],
            ['id' => 55,'uuid' => Str::uuid(),'name' => 'view-template-list','display_name'=>'view-template-list','description'=>'view template list'],

            // template upload
            ['id' => 56,'uuid' => Str::uuid(),'name' => 'upload-template','display_name'=>'upload-template','description'=>'upload template'],
            ['id' => 57,'uuid' => Str::uuid(),'name' => 'edit-template-upload','display_name'=>'edit-template-upload','description'=>'edit-template-upload'],
            ['id' => 58,'uuid' => Str::uuid(),'name' => 'delete-template-upload','display_name'=>'delete-template-upload','description'=>'delete template upload'],
            ['id' => 59,'uuid' => Str::uuid(),'name' => 'view-uploaded-template-list','display_name'=>'view-uploaded-template-list','description'=>'view uploaded template list'],

            // template upload
            ['id' => 60,'uuid' => Str::uuid(),'name' => 'manage-report','display_name'=>'manage-report','description'=>'manage-report'],
            ['id' => 61,'uuid' => Str::uuid(),'name' => 'view-report','display_name'=>'view-report','description'=>'view report'],

            // Department permissions
            ['id' => 62,'uuid' => Str::uuid(),'name' => 'manage-departments','display_name'=>'manage-departments','description'=>'manage departments'],
            ['id' => 63,'uuid' => Str::uuid(),'name' => 'add-department','display_name'=>'add-department','description'=>'add department'],
            ['id' => 64,'uuid' => Str::uuid(),'name' => 'edit-department','display_name'=>'edit-department','description'=>'edit department'],
            ['id' => 65,'uuid' => Str::uuid(),'name' => 'delete-department','display_name'=>'delete-department','description'=>'delete department'],
            ['id' => 66,'uuid' => Str::uuid(),'name' => 'view-department-list','display_name'=>'view-department-list','description'=>'view department list'],

            // Facilitator permissions
            ['id' => 67,'uuid' => Str::uuid(),'name' => 'manage-facilitator','display_name'=>'manage-facilitator','description'=>'manage facilitator'],
            ['id' => 68,'uuid' => Str::uuid(),'name' => 'add-facilitator','display_name'=>'add-facilitator','description'=>'add facilitator'],
            ['id' => 69,'uuid' => Str::uuid(),'name' => 'edit-facilitator','display_name'=>'edit-facilitator','description'=>'edit facilitator'],
            ['id' => 70,'uuid' => Str::uuid(),'name' => 'delete-facilitator','display_name'=>'delete-facilitator','description'=>'delete facilitator'],
            ['id' => 71,'uuid' => Str::uuid(),'name' => 'view-facilitator-list','display_name'=>'view-facilitator-list','description'=>'view facilitator list'],

            // Facilitation item permissions
            ['id' => 72,'uuid' => Str::uuid(),'name' => 'add-facilitation-item','display_name'=>'add-facilitation-item','description'=>'add facilitation item'],
            ['id' => 73,'uuid' => Str::uuid(),'name' => 'edit-facilitation-item','display_name'=>'edit-facilitation-item','description'=>'edit facilitation item'],
            ['id' => 74,'uuid' => Str::uuid(),'name' => 'delete-facilitation-item','display_name'=>'delete-facilitation-item','description'=>'delete facilitation item'],
            ['id' => 75,'uuid' => Str::uuid(),'name' => 'view-facilitation-item-list','display_name'=>'view-facilitation-item-list','description'=>'view facilitation item list'],

            // Confirm facilitator availability
            ['id' => 76,'uuid' => Str::uuid(),'name' => 'confirm-facilitator-availability','display_name'=>'confirm-facilitator-availability','description'=>'confirm facilitator availability'],
            ['id' => 77,'uuid' => Str::uuid(),'name' => 'view-venue-area-list','display_name'=>'view-venue-area-list','description'=>'view venue area list'],
            ['id' => 78,'uuid' => Str::uuid(),'name' => 'add-venue-area','display_name'=>'add-venue-area','description'=>'add venue area'],
            ['id' => 79,'uuid' => Str::uuid(),'name' => 'edit-venue-area','display_name'=>'edit-venue-area','description'=>'edit venue area'],
            ['id' => 80,'uuid' => Str::uuid(),'name' => 'view-campus','display_name'=>'view-campus','description'=>'view campus'],
            ['id' => 81,'uuid' => Str::uuid(),'name' => 'add-campus','display_name'=>'add-campus','description'=>'add campus'],
            ['id' => 82,'uuid' => Str::uuid(),'name' => 'edit-campus','display_name'=>'edit-campus','description'=>'edit campus'],
            ['id' => 83,'uuid' => Str::uuid(),'name' => 'view-venue-charge','display_name'=>'view-venue-charge','description'=>'view venue charge'],
            ['id' => 84,'uuid' => Str::uuid(),'name' => 'add-venue-charge','display_name'=>'add-venue-charge','description'=>'add venue charge'],
            ['id' => 85,'uuid' => Str::uuid(),'name' => 'edit-venue-charge','display_name'=>'edit-venue-charge','description'=>'edit venue charge'],
            ['id' => 86,'uuid' => Str::uuid(),'name' => 'view-facilitation-item-charge-list','display_name'=>'view-facilitation-item-charge-list','description'=>'view-facilitation item charge list'],
            ['id' => 87,'uuid' => Str::uuid(),'name' => 'create-facilitation-item-charge','display_name'=>'create-facilitation-item-charge','description'=>'create facilitation item charge'],
            ['id' => 88,'uuid' => Str::uuid(),'name' => 'edit-facilitation-item-charge','display_name'=>'edit-facilitation-item-charge','description'=>'edit facilitation item charge'],
            ['id' => 89,'uuid' => Str::uuid(),'name' => 'view-venue-approval','display_name'=>'view-venue-approval','description'=>'view venue approval'],
            ['id' => 90,'uuid' => Str::uuid(),'name' => 'view-facilitator-approval','display_name'=>'view-facilitator-approval','description'=>'view facilitator approval'],
            ['id' => 91,'uuid' => Str::uuid(),'name' => 'view-uploaded-guest-list','display_name'=>'view-uploaded-guest-list','description'=>'view uploaded guest list'],

            // Event Approver permissions
            ['id' => 92,'uuid' => Str::uuid(),'name' => 'manage-event-approver','display_name'=>'manage-event-approver','description'=>'Manage event approver'],

            //Event Requester Department
            ['id' => 93,'uuid' => Str::uuid(),'name' => 'event-requester-department','display_name'=>'event-requester-department','description'=>'event requester department'],
            ['id' => 94,'uuid' => Str::uuid(),'name' => 'create-event-requester-department','display_name'=>'create-event-requester-department','description'=>'create event requester department'],
            ['id' => 95,'uuid' => Str::uuid(),'name' => 'edit-event-requester-department','display_name'=>'edit-event-requester-department','description'=>'edit event requester department'],
            ['id' => 96,'uuid' => Str::uuid(),'name' => 'view-event-requester-department','display_name'=>'view-event-requester-department','description'=>'view-event-requester-department'],

            //Event Approvers
            ['id' => 97,'uuid' => Str::uuid(),'name' => 'event-approver-list','display_name'=>'event-approver-list','description'=>'event approver list'],
            ['id' => 98,'uuid' => Str::uuid(),'name' => 'create-event-approver','display_name'=>'create-event-approver','description'=>'create event approver'],
            ['id' => 99,'uuid' => Str::uuid(),'name' => 'edit-event-approver','display_name'=>'edit-event-approver','description'=>'edit event approver list'],

            //Event Approver Positions permissions
            ['id' => 100,'uuid' => Str::uuid(),'name' => 'event-approver-positions-list','display_name'=>'event-approver-positions-list','description'=>'event approver positions list'],
            ['id' => 101,'uuid' => Str::uuid(),'name' => 'create-event-approver-positions','display_name'=>'create-event-approver-positions','description'=>'create event approver positions'],
            ['id' => 102,'uuid' => Str::uuid(),'name' => 'edit-event-approver-positions','display_name'=>'edit-event-event-approver-positions','description'=>'edit event approver positions'],
            ['id' => 103,'uuid' => Str::uuid(),'name' => 'delete-event-approver-positions','display_name'=>'delete-event-approver-positions','description'=>'delete event approver positions'],



        ];

        foreach ($permissions as &$permission) {
            $permission['uuid'] = Str::uuid();
        }
        Permission::insert($permissions);

//        Schema::enableForeignKeyConstraints();

    }
}
