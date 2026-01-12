<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // load roles relation if exists, otherwise just users
        $userModel = new User();
        if (method_exists($userModel, 'roles')) {
            $users = User::with('roles')->paginate(20);
        } else {
            $users = User::paginate(20);
        }

        // total and counts by role (if role column exists)
        $total = User::count();
        $countsByRole = [];
        try {
            if (SchemaExists('users')) {
                // safe DB query (will fail silently if 'role' col missing)
                $countsByRole = DB::table('users')->select('role', DB::raw('count(*) as cnt'))
                    ->groupBy('role')->pluck('cnt', 'role')->toArray();
            }
        } catch (\Throwable $e) {
            // ignore if table/column missing
        }

        return view('admin.users.index', compact('users', 'total', 'countsByRole'));
    }
}

/*
Helper inline function used above to avoid exception when running migrations in some environments.
You can place this helper in a proper helper file if preferred.
*/
if (!function_exists('SchemaExists')) {
    function SchemaExists(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
