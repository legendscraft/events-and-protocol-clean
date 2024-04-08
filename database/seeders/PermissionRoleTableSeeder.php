<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionRoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolePermissions = [
            'Admin' => ['manage-dashboard','manage-users','add-user', 'edit-user', 'delete-user', 'view-user-list','create-event-request', 'edit-event-request', 'delete-event-request', 'approve-event-request', 'decline-event-request', 'approve-department-event', 'decline-department-event', 'add-calendar-event', 'edit-calendar-event', 'delete-calendar-event', 'add-venue-type', 'edit-venue-type', 'delete-venue-type', 'view-venue-type','add-venue', 'edit-venue', 'delete-venue','manage-venue','view-venue-list' ,'add-event-type', 'edit-event-type', 'delete-event-type','manage-role', 'add-role', 'edit-role', 'delete-role','view-role-list', 'add-permission', 'edit-permission', 'delete-permission','view-permission-list','manage-departments' ,'add-department', 'edit-department', 'delete-department',
                        'view-department-list' ,'manage-facilitator','add-facilitator', 'edit-facilitator', 'delete-facilitator','view-facilitator-list', 'add-facilitation-item', 'edit-facilitation-item', 'delete-facilitation-item','view-facilitation-item-list', 'confirm-facilitator-availability','manage-template','add-template','edit-template','view-template-list','upload-template','edit-template-upload','view-uploaded-template-list','manage-report','view-report','manage-event-classification','view-event-type-list','add-event-category','view-event-category-list','add-event-subcategory','view-event-subcategory-list','view-venue-area-list','add-venue-area','edit-venue-area','view-campus','add-campus','edit-campus','view-venue-charge','add-venue-charge','edit-venue-charge', 'edit-event-category',
                        'delete-event-category', 'edit-event-subcategory', 'delete-event-subcategory', 'delete-template', 'delete-template-upload','view-facilitation-item-charge-list','create-facilitation-item-charge','edit-facilitation-item-charge','view-venue-approval','view-facilitator-approval'],
            'EventsAdmin' => ['manage-dashboard','create-event-request', 'edit-event-request', 'delete-event-request', 'approve-event-request', 'decline-event-request', 'add-calendar-event', 'edit-calendar-event', 'delete-calendar-event', 'add-venue-type', 'edit-venue-type', 'delete-venue-type','manage-venue', 'add-venue', 'edit-venue', 'delete-venue','view-venue-list', 'add-event-type', 'edit-event-type', 'delete-event-type','view-venue-area-list','manage-departments', 'add-department', 'edit-department', 'delete-department','view-department-list'],
            'EventsFacilitator' => ['manage-dashboard','confirm-facilitator-availability','manage-facilitator', 'edit-facilitator'],
            'HoD' => ['manage-dashboard','manage-users','add-user', 'edit-user', 'delete-user','view-user-list', 'create-event-request', 'edit-event-request', 'delete-event-request', 'approve-department-event', 'decline-department-event'],
            'BasicUser' => ['manage-dashboard','create-event-request', 'edit-event-request', 'delete-event-request', 'edit-user']
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = Role::where('name', $roleName)->first();

            $permissions = Permission::whereIn('name', $permissionNames)->get();

            $role->permissions()->attach($permissions);
        }
    }
}
