<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    //

    public function index()
    {
        // Logika untuk menampilkan daftar pengguna
        // Misalnya, mengambil data dari model User dan mengirimkannya ke view
         $users = User::paginate(10);// Ambil semua pengguna

        return view('admin.Manajemen-pengguna', compact('users'));
    }

     public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|exists:users,id',
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'role' => 'required|string',
                'phone' => 'nullable|string|max:20',
                'status' => 'required|string',
            ]);

            $user = User::find($request->id);
            $user->update($request->only('name', 'email', 'role', 'phone', 'status'));

            return redirect()->back()->with('success', 'User updated successfully.');
        }

    public function destroy($id)
        {
            User::destroy($id);
            return redirect()->back()->with('success', 'User deleted successfully.');
        }



}
