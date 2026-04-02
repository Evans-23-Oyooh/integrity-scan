<?php

namespace App\Http\Controllers;

use App\Models\SupportMessage;
use App\Mail\SupportMessageReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SupportController extends Controller
{
    public function index()
    {
        return view('support.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ]);

        $supportMessage = SupportMessage::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'open',
        ]);

        try {
            Mail::to('integrityscan@vla-software.com')->send(new SupportMessageReceived($supportMessage));
        } catch (\Exception $e) {
            \Log::error('Failed to send support message email: ' . $e->getMessage());
        }

        return back()->with('success', 'Your message has been sent successfully! We\'ll get back to you soon.');
    }

    public function myMessages()
    {
        $messages = SupportMessage::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('support.my-messages', compact('messages'));
    }

    public function show(SupportMessage $message)
    {
        if ($message->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        return view('support.show', compact('message'));
    }
}
