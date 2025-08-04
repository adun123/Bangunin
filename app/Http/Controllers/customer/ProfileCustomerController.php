<?php

namespace App\Http\Controllers\customer;


use App\Http\Controllers\Controller;
 use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;



class ProfileCustomerController extends Controller
{
    //
    public function index()
    {
        // Logic to display customer profile
        return view('customer.profile.profile-customer');
    }

    public function edit()
    {
        // Logic to show edit profile form
        return view('customer.profile.edit-profile-customer');
    }


public function update(Request $request)
{
    $user = Auth::user();

    $validated = $request->validate([
        'name' => 'nullable|string|max:255',
        'nickname' => 'nullable|string|max:255',
        'email' => 'nullable|email',
        'phone' => 'nullable|string|max:20',
        'country' => 'nullable|string|max:100',
        'gender' => 'nullable|in:male,female',
        'alamat' => 'nullable|string|max:255',
        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('profile_photo')) {
        $file = $request->file('profile_photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('profile_photos', $filename, 'public');

        // Optional: hapus foto lama
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $validated['profile_photo'] = $path;
    }

    $user->update($validated);

    return back()->with('success', 'Profil berhasil diperbarui.');
}


}
