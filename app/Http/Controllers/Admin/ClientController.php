<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with('branch')->withCount('matters')->latest();
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('client_ref', 'like', "%$q%"));
        }
        return view('admin.clients.index', ['clients' => $query->paginate(15)->withQueryString()]);
    }

    public function show(Client $client)
    {
        $client->load('matters.practiceArea', 'invoices', 'appointments', 'documents');
        return view('admin.clients.show', compact('client'));
    }

    public function create()
    {
        return view('admin.clients.form', ['client' => new Client, 'branches' => Branch::pluck('name', 'id')]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['client_ref'] = 'CL-' . str_pad((string) (Client::max('id') + 1001), 4, '0', STR_PAD_LEFT);
        $data['created_by'] = $request->user()->id;

        // Optionally create a portal login
        $notice = null;
        if ($request->boolean('create_login')) {
            // A portal login needs a real address to sign in with, and any
            // password the admin types must still be strong enough to matter.
            $request->validate([
                'email'    => 'required|email|max:150',
                'password' => 'nullable|string|min:8',
            ], [], ['email' => 'client email']);

            $existing = User::where('email', $data['email'])->first();

            if ($existing) {
                // firstOrCreate would silently hand this client's portal profile to
                // whoever already owns the address — including a staff account.
                return back()->withInput()->withErrors([
                    'email' => 'An account with this email already exists. Link the client to that user, or use a different address.',
                ]);
            }

            // Never fall back to a literal default password: it is guessable and
            // grants access to privileged legal files.
            $password = $request->filled('password')
                ? $request->get('password')
                : Str::password(16);

            $user = User::create([
                'name'      => $data['name'],
                'email'     => $data['email'],
                'password'  => $password, // hashed by the model's 'hashed' cast
                'role_id'   => Role::where('name', 'client')->value('id'),
                'is_active' => true,
            ]);
            $data['user_id'] = $user->id;

            if (! $request->filled('password')) {
                $notice = "Portal login created for {$data['email']}. Temporary password: {$password} — share it securely; it is not shown again.";
            }
        }

        Client::create($data);

        $redirect = redirect()->route('admin.clients.index')->with('success', 'Client created.');

        return $notice ? $redirect->with('warning', $notice) : $redirect;
    }

    public function edit(Client $client)
    {
        return view('admin.clients.form', ['client' => $client, 'branches' => Branch::pluck('name', 'id')]);
    }

    public function update(Request $request, Client $client)
    {
        $client->update($this->validateData($request));
        return redirect()->route('admin.clients.index')->with('success', 'Client updated.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return back()->with('success', 'Client deleted.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'type'         => 'required|in:individual,company',
            'name'         => 'required|string|max:150',
            'company_name' => 'nullable|string|max:150',
            'email'        => 'nullable|email|max:150',
            'phone'        => 'nullable|string|max:50',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'country'      => 'nullable|string|max:100',
            'id_number'    => 'nullable|string|max:100',
            'branch_id'    => 'nullable|exists:branches,id',
            'status'       => 'nullable|string|max:50',
            'notes'        => 'nullable|string',
        ]);
    }
}
