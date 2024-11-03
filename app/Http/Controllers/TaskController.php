<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function getPendingTasksCount(Request $request)
    {
        $userId = Auth::id();
        $roleId = DB::table('role_user')->where('user_id', $userId)->value('role_id');
        $roleName = DB::table('roles')->where('id', $roleId)->value('name');
        $approvalLevelId = DB::table('approval_levels')->where('level', function($query) use ($roleId) {
            $query->select('display_name')->from('roles')->where('id', $roleId);
        })->value('id');

        $pendingTasksCount = DB::table('events')
            ->where('approved', 0) // Event is not fully approved
            ->where('user_id', $userId) // Filter by the current user
            ->where(function($query) use ($approvalLevelId) {
                $query->whereNotIn('ulid', function($subquery) use ($approvalLevelId) {
                    $subquery->select('request_ulid')
                        ->from('approval_workflows')
                        ->where('approval_level_id', $approvalLevelId)
                        ->where('approved', 1);
                });
            })
            ->count();

        return response()->json(['count' => $pendingTasksCount]);
    }

}
