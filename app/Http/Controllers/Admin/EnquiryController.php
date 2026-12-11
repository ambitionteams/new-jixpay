<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.enquiries.index', [
            'enquiries' => Enquiry::when($request->query('status'), fn ($q, $s) => $q->where('status', $s))->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($request->validate(['status' => 'required|in:new,contacted,closed']));

        return back()->with('status', 'Enquiry marked as '.$enquiry->status.'.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect(admin_url('enquiries'))->with('status', 'Enquiry deleted.');
    }
}
