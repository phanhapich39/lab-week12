<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    //
    // app/Http/Controllers/UserController.php

    public function assignRole(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        $user->roles()->attach($request->role_id, [
            'expires_at' => '2024-12-31'
        ]);

        return response()->json(['message' => 'Role assigned successfully']);
    }

    public function index()
    {
        $users = User::with('roles')->get();

        foreach ($users as $user) {
            foreach ($user->roles as $role) {
                echo $user->name . ' - ' . $role->name . ' - ' . $role->pivot->expires_at;
            }
        }
    }
}
