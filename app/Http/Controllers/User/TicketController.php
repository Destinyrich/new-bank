<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    private const FILE_RULES = ['attachments' => 'nullable|array|max:5', 'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'];

    public function index(Request $request)
    {
        return view('user.tickets.index', ['tickets' => Ticket::where('user_id', $request->user()->id)->latest('last_reply_at')->paginate(15)]);
    }

    public function create()
    {
        return view('user.tickets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['subject' => 'required|string|max:150', 'priority' => 'required|in:1,2,3', 'message' => 'required|string|max:5000'] + self::FILE_RULES);
        $ticket = Ticket::create([
            'user_id' => $request->user()->id, 'ticket_no' => strtoupper(substr(bin2hex(random_bytes(4)), 0, 8)),
            'subject' => $data['subject'], 'priority' => $data['priority'], 'status' => 0, 'last_reply_at' => now(),
        ]);
        $this->addMessage($request, $ticket, $data['message']);

        return redirect()->route('user.tickets.show', $ticket)->with('success', __('Ticket opened.'));
    }

    public function show(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 404);

        return view('user.tickets.show', ['ticket' => $ticket->load('messages.admin')]);
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 404);
        $data = $request->validate(['message' => 'required|string|max:5000'] + self::FILE_RULES);
        $this->addMessage($request, $ticket, $data['message']);
        $ticket->update(['status' => 2, 'last_reply_at' => now()]);

        return back()->with('success', __('Reply sent.'));
    }

    public function close(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 404);
        $ticket->update(['status' => 3]);

        return back()->with('success', __('Ticket closed.'));
    }

    public function download(Request $request, TicketMessage $message, int $i)
    {
        abort_unless($message->ticket->user_id === $request->user()->id, 404);
        $file = $message->attachments[$i] ?? abort(404);

        return Storage::disk('local')->download($file['path'], $file['name']);
    }

    private function addMessage(Request $request, Ticket $ticket, string $text): void
    {
        $files = [];
        foreach ($request->file('attachments', []) as $f) {
            $files[] = ['name' => $f->getClientOriginalName(), 'path' => $f->store('tickets', 'local')];
        }
        $ticket->messages()->create(['message' => $text, 'attachments' => $files ?: null]);
    }
}
