<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\Matter;
use App\Models\Message;
use App\Models\NotificationFeed;
use App\Support\PrivateFiles;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class PortalController extends Controller
{
    /** Resolve the Client record for the logged-in user (or 403). */
    protected function client(): Client
    {
        $client = Client::where('user_id', auth()->id())->first();
        abort_unless($client, 403, 'No client profile is linked to your account.');
        return $client;
    }

    /**
     * Restrict a submitted matter_id to matters the client actually owns —
     * a bare exists:matters,id would let them attach content to anyone's case.
     */
    protected function ownedMatterRule(Client $client): Exists
    {
        return Rule::exists('matters', 'id')->where('client_id', $client->id);
    }

    public function dashboard()
    {
        $client = $this->client();
        return view('client.dashboard', [
            'client'       => $client,
            'activeCases'  => $client->matters()->whereNotIn('status', ['closed', 'settled'])->count(),
            'appointments' => $client->appointments()->where('starts_at', '>=', now())->orderBy('starts_at')->take(5)->get(),
            'invoices'     => $client->invoices()->latest()->take(5)->get(),
            'outstanding'  => $client->invoices()->sum('total') - $client->invoices()->sum('amount_paid'),
            'recentCases'  => $client->matters()->with('practiceArea')->latest()->take(5)->get(),
            'notifications'=> NotificationFeed::where('user_id', auth()->id())->latest()->take(5)->get(),
        ]);
    }

    public function cases()
    {
        return view('client.cases', [
            'matters' => $this->client()->matters()->with('practiceArea', 'leadLawyer')->latest()->paginate(10),
        ]);
    }

    public function caseShow(Matter $matter)
    {
        $client = $this->client();
        abort_unless($matter->client_id === $client->id, 403);
        $matter->load(['practiceArea', 'leadLawyer', 'courtDates', 'notes' => fn ($q) => $q->where('is_private', false)]);
        $matter->setRelation('documents', $matter->documents()->where('client_visible', true)->get());
        return view('client.case-show', compact('matter'));
    }

    public function appointments()
    {
        return view('client.appointments', [
            'appointments' => $this->client()->appointments()->with('user', 'matter')->orderByDesc('starts_at')->paginate(15),
        ]);
    }

    public function messages(Request $request)
    {
        $client = $this->client();
        $userId = auth()->id();
        if ($request->isMethod('post')) {
            $data = $request->validate([
                'matter_id' => ['nullable', $this->ownedMatterRule($client)],
                'subject' => 'nullable|string|max:200',
                'body' => 'required|string',
            ]);
            Message::create([
                'matter_id'    => $data['matter_id'] ?? null,
                'sender_id'    => $userId,
                'recipient_id' => optional($client->matters()->first())->lead_lawyer_id,
                'subject'      => $data['subject'] ?? null,
                'body'         => $data['body'],
            ]);
            return back()->with('success', 'Message sent to your legal team.');
        }

        $messages = Message::where('sender_id', $userId)->orWhere('recipient_id', $userId)
            ->with('sender', 'recipient')->latest()->paginate(20);
        return view('client.messages', [
            'messages' => $messages,
            'matters'  => $client->matters()->pluck('title', 'id'),
        ]);
    }

    public function documents()
    {
        $client = $this->client();
        return view('client.documents', [
            'documents' => Document::where('client_id', $client->id)->where('client_visible', true)->latest()->paginate(20),
        ]);
    }

    public function uploadDocument(Request $request)
    {
        $client = $this->client();
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'matter_id' => ['nullable', $this->ownedMatterRule($client)],
            'file' => 'required|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png',
        ]);
        $path = PrivateFiles::store($request->file('file'), 'uploads/client-documents');
        Document::create([
            'client_id'   => $client->id,
            'matter_id'   => $data['matter_id'] ?? null,
            'uploaded_by' => auth()->id(),
            'title'       => $data['title'],
            'category'    => 'client-upload',
            'file_path'   => $path,
            'file_type'   => $request->file('file')->getClientOriginalExtension(),
            'file_size'   => $request->file('file')->getSize(),
            'client_visible' => true,
        ]);
        return back()->with('success', 'Document uploaded.');
    }

    public function downloadDocument(Document $document)
    {
        $client = $this->client();
        abort_unless($document->client_id === $client->id && $document->client_visible, 403);

        return PrivateFiles::download($document->file_path, $document->title);
    }

    public function invoices()
    {
        return view('client.invoices', [
            'invoices' => $this->client()->invoices()->latest()->paginate(15),
        ]);
    }

    public function invoiceShow(Invoice $invoice)
    {
        $client = $this->client();
        abort_unless($invoice->client_id === $client->id, 403);
        $invoice->load('items', 'payments', 'matter');
        return view('client.invoice-show', compact('invoice'));
    }

    public function notifications()
    {
        NotificationFeed::where('user_id', auth()->id())->whereNull('read_at')->update(['read_at' => now()]);
        return view('client.notifications', [
            'notifications' => NotificationFeed::where('user_id', auth()->id())->latest()->paginate(20),
        ]);
    }
}
