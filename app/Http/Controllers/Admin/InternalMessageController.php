<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\NotificationFeed;
use App\Models\User;
use Illuminate\Http\Request;

class InternalMessageController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        return view('admin.messages.index', [
            'inbox'  => Message::with('sender')->where('recipient_id', $userId)->whereNull('matter_id')->latest()->take(50)->get(),
            'sent'   => Message::with('recipient')->where('sender_id', $userId)->whereNull('matter_id')->latest()->take(50)->get(),
            'staff'  => User::where('id', '!=', $userId)->where('is_active', true)
                          ->whereHas('role', fn ($q) => $q->whereIn('name', ['super-admin', 'admin', 'lawyer', 'staff']))
                          ->pluck('name', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject'      => 'nullable|string|max:200',
            'body'         => 'required|string',
        ]);

        Message::create([
            'sender_id'    => auth()->id(),
            'recipient_id' => $data['recipient_id'],
            'subject'      => $data['subject'] ?? null,
            'body'         => $data['body'],
        ]);

        NotificationFeed::create([
            'user_id' => $data['recipient_id'],
            'type'    => 'message',
            'title'   => 'New internal message',
            'body'    => 'You have a new message from '.auth()->user()->name,
            'link'    => route('admin.messages.index'),
        ]);

        return back()->with('success', 'Message sent.');
    }
}
