<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Chat;
use App\Models\User;

class ChatCustomerController extends Controller
{
    //
    public function index($contactId = null)
    {
        $userId = Auth::id();

        // Ambil semua kontak yg pernah chat
        $contacts = User::whereHas('receivedMessages', function($q) use ($userId){
            $q->where('from_user_id', $userId);
        })->orWhereHas('sentMessages', function($q) use ($userId){
            $q->where('to_user_id', $userId);
        })->get();

        $currentContact = $contactId ? User::find($contactId) : $contacts->first();

        $messages = $currentContact 
            ? Chat::where(function($q) use ($userId, $currentContact){
                $q->where('from_user_id', $userId)->where('to_user_id', $currentContact->id);
            })->orWhere(function($q) use ($userId, $currentContact){
                $q->where('from_user_id', $currentContact->id)->where('to_user_id', $userId);
            })->orderBy('created_at')->get()
            : collect();

        return view('customer.chat.chat', compact('contacts', 'currentContact', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'content' => 'required|string',
        ]);

        Chat::create([
            'from_user_id' => Auth::id(),
            'to_user_id' => $request->to_user_id,
            'content' => $request->content,
        ]);

        return back();
    }
    
}
