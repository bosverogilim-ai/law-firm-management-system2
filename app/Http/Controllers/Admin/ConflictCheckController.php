<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ConflictCheck;
use App\Models\Lead;
use App\Models\Matter;
use Illuminate\Http\Request;

class ConflictCheckController extends Controller
{
    public function index()
    {
        return view('admin.conflict-checks.index', [
            'recent'  => ConflictCheck::with('checkedBy')->latest()->take(20)->get(),
            'results' => null,
            'term'    => null,
        ]);
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->get('term'));
        $results = ['clients' => collect(), 'matters' => collect(), 'leads' => collect()];

        if ($term !== '') {
            $like = "%{$term}%";

            $results['clients'] = Client::where(fn ($q) => $q
                ->where('name', 'like', $like)->orWhere('company_name', 'like', $like)
                ->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like))
                ->get();

            $results['matters'] = Matter::with('client')->where(fn ($q) => $q
                ->where('opposing_party', 'like', $like)->orWhere('opposing_counsel', 'like', $like)
                ->orWhere('title', 'like', $like))
                ->get();

            $results['leads'] = Lead::where(fn ($q) => $q
                ->where('name', 'like', $like)->orWhere('company', 'like', $like)
                ->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like))
                ->get();
        }

        $found = $results['clients']->count() + $results['matters']->count() + $results['leads']->count();

        // Log the conflict check
        if ($term !== '') {
            ConflictCheck::create([
                'checked_by'     => $request->user()->id,
                'search_term'    => $term,
                'party_name'     => $term,
                'results'        => [
                    'clients' => $results['clients']->pluck('name'),
                    'matters' => $results['matters']->pluck('matter_ref'),
                    'leads'   => $results['leads']->pluck('name'),
                ],
                'conflict_found' => $found > 0,
                'status'         => $found > 0 ? 'conflict' : 'cleared',
            ]);
        }

        return view('admin.conflict-checks.index', [
            'recent'  => ConflictCheck::with('checkedBy')->latest()->take(20)->get(),
            'results' => $results,
            'found'   => $found,
            'term'    => $term,
        ]);
    }
}
