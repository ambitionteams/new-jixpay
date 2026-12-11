<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('id')->get()]);
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $page->update($request->validate([
            'title' => 'required|string|max:150',
            'summary' => 'nullable|string|max:255',
            'body' => 'required|string|max:200000',
        ]));

        return redirect(admin_url('pages'))->with('status', $page->title.' saved.');
    }
}
