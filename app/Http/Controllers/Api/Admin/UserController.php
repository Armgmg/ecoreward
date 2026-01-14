<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * GET ALL USERS
     * GET /api/admin/users
     */
    public function index()
    {
        $users = User::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * UPDATE USER
     * PUT /api/admin/users/{id}
     */
    public function update(Request $request, User $user)
    {
        // 1️⃣ Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:admin,user',
        ]);

        // 2️⃣ Update user
        $user->update([
            'name' => $request->name,
            'role' => $request->role,
        ]);

        // 3️⃣ Response
        return response()->json([
            'success' => true,
            'message' => 'User berhasil diperbarui',
            'data' => $user
        ], 200);
    }

    /**
     * DELETE USER
     * DELETE /api/admin/users/{id}
     */
    public function destroy(User $user)
    {
        // ❌ Larang hapus akun sendiri
        if ($user->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa menghapus akun sendiri'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ], 200);
    }
}
