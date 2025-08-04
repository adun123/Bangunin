<?php

namespace App\Http\Controllers\penyedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Support\Facades\DB;


class ChatPenyediaController extends Controller
{
    //
     public function index($contactId = null)
{
    $userId = Auth::id();

    // Ambil semua kontak unik yang pernah chat dengan penyedia ini
    $contacts = User::whereIn('id', function ($q) use ($userId) {
        $q->select('from_user_id')->from('chats')->where('to_user_id', $userId)
          ->union(
              DB::table('chats')->select('to_user_id')->where('from_user_id', $userId)
          );
    })->get();

    // Pilih kontak aktif
    $currentContact = $contactId 
        ? User::find($contactId)
        : ($contacts->first() ?? null);

    // Ambil semua pesan dengan kontak aktif
    $messages = [];
    if ($currentContact) {
        $messages = Chat::where(function ($q) use ($userId, $currentContact) {
            $q->where('from_user_id', $userId)
              ->where('to_user_id', $currentContact->id);
        })->orWhere(function ($q) use ($userId, $currentContact) {
            $q->where('from_user_id', $currentContact->id)
              ->where('to_user_id', $userId);
        })->orderBy('created_at')->get();
    }

    return view('penyedia.chat.chat', compact('contacts', 'currentContact', 'messages'));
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

    return redirect()->route('penyedia.chat.index', $request->to_user_id);
}
}
