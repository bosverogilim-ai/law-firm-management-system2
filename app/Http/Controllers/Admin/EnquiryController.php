<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactEnquiry::latest();
        if ($s = $request->get('status')) {
            $query->where('status', $s);
        }
        return view('admin.enquiries.index', ['enquiries' => $query->paginate(15)->withQueryString()]);
    }

    public function show(ContactEnquiry $enquiry)
    {
        if ($enquiry->status === 'new') {
            $enquiry->update(['status' => 'read']);
        }
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, ContactEnquiry $enquiry)
    {
        $enquiry->update($request->validate(['status' => 'required|in:new,read,replied,archived']));
        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(ContactEnquiry $enquiry)
    {
        $enquiry->delete();
        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted.');
    }
}
