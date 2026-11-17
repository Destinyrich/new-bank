<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SupportController extends Controller
{
    public function tickets(Request $request, string $status = 'all')
    {
        $q = Ticket::with('user');
        match ($status) {
            'open' => $q->whereIn('status', [0, 2]),
            'answered' => $q->where('status', 1),
            'closed' => $q->where('status', 3),
            default => null,
        };
        if ($s = trim((string) $request->query('search'))) {
            $q->where(fn ($w) => $w->where('ticket_no', 'like', "%$s%")->orWhere('subject', 'like', "%$s%"));
        }

        return view('admin.tickets.index', ['tickets' => $q->latest('last_reply_at')->paginate(20)->withQueryString(), 'status' => $status]);
    }

    public function ticket(Ticket $ticket)
    {
        return view('admin.tickets.show', ['ticket' => $ticket->load(['user', 'messages.admin'])]);
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['message' => 'required|string|max:5000']);
        TicketMessage::create(['ticket_id' => $ticket->id, 'admin_id' => Auth::guard('admin')->id(), 'message' => $data['message']]);
        $ticket->update(['status' => 1, 'last_reply_at' => now()]);
        notify_user($ticket->user, 'Reply to ticket #' . $ticket->ticket_no, "We replied to your ticket \"{$ticket->subject}\". Sign in to read it.");

        return back()->with('success', 'Reply sent.');
    }

    public function closeTicket(Ticket $ticket)
    {
        $ticket->update(['status' => 3]);

        return back()->with('success', 'Ticket closed.');
    }

    public function download(TicketMessage $message, int $i)
    {
        $file = $message->attachments[$i] ?? abort(404);

        return Storage::disk('local')->download($file['path'], $file['name']);
    }

    /* ---------- contact inbox ---------- */

    public function messages()
    {
        return view('admin.messages.index', ['messages' => ContactMessage::latest()->paginate(20)]);
    }

    public function message(ContactMessage $message)
    {
        $message->update(['is_read' => true]);

        return view('admin.messages.show', ['message' => $message]);
    }

    public function messageReply(Request $request, ContactMessage $message)
    {
        $data = $request->validate(['reply' => 'required|string|max:5000']);
        try {
            Mail::raw($data['reply'], fn ($m) => $m->to($message->email)->subject('Re: ' . $message->subject));
        } catch (\Throwable $e) {
            return back()->with('error', 'The email could not be sent: ' . $e->getMessage());
        }
        $message->update(['reply' => $data['reply'], 'is_read' => true]);

        return back()->with('success', 'Reply emailed to ' . $message->email . '.');
    }

    public function messageDestroy(ContactMessage $message)
    {
        $message->delete();

        return redirect()->route('admin.messages')->with('success', 'Message deleted.');
    }

    /* ---------- subscribers ---------- */

    public function subscribers(Request $request)
    {
        $q = Subscriber::query();
        if ($s = trim((string) $request->query('search'))) {
            $q->where('email', 'like', "%$s%");
        }

        return view('admin.subscribers', ['rows' => $q->latest()->paginate(30)->withQueryString()]);
    }

    public function subscriberDestroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber removed.');
    }

    public function subscribersExport()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'subscribed_at']);
            Subscriber::orderBy('id')->each(fn ($s) => fputcsv($out, [$s->email, $s->created_at]));
            fclose($out);
        }, 'subscribers.csv', ['Content-Type' => 'text/csv']);
    }
}
