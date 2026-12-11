<?php

namespace App\Http\Controllers;

use App\Support\Notify;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Page;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'categories' => Category::active()->with('activePlans')->get(),
        ]);
    }

    public function category(string $type, string $slug)
    {
        $category = Category::active()->where('type', $type)->where('slug', $slug)->with('activePlans')->firstOrFail();
        $content = config('catalog.'.$slug, config('catalog._default'));

        return view('site.category', compact('category', 'content'));
    }

    public function solutions()
    {
        return view('site.solutions', ['categories' => Category::active()->with('activePlans')->get()]);
    }

    public function pricing()
    {
        return view('site.pricing', ['categories' => Category::active()->with('activePlans')->get()]);
    }

    public function about()
    {
        return view('site.about', ['categories' => Category::active()->get()]);
    }

    public function contact()
    {
        return view('site.contact', ['categories' => Category::active()->get()]);
    }

    public function sendEnquiry(Request $request)
    {
        if ($request->filled('website')) { // honeypot
            return back()->with('status', 'Thank you! Your message has been received.');
        }
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:150',
            'interest' => 'nullable|string|max:120',
            'budget' => 'nullable|string|max:60',
            'message' => 'required|string|min:10|max:5000',
            'consent' => 'accepted',
        ], ['consent.accepted' => 'Please agree to the Privacy Policy so we can respond to you.']);
        unset($data['consent']);
        Notify::enquiry(Enquiry::create($data + ['ip' => $request->ip()]));

        return back()->with('status', 'Thank you! Your message has been received. Our team will reply within one business day.');
    }

    public function legal()
    {
        return view('site.legal', ['pages' => Page::orderBy('id')->get()]);
    }

    public function page(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        return view('site.page', ['page' => $page, 'pages' => Page::orderBy('id')->get(['slug', 'title'])]);
    }

    public function currency(Request $request)
    {
        session($request->validate(['currency' => 'required|in:INR,USD']));

        return back();
    }

    public function sitemap()
    {
        return response()->view('site.sitemap', [
            'categories' => Category::active()->get(),
            'pages' => Page::all(),
        ])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /dashboard\nDisallow: /checkout\nSitemap: ".url('/sitemap.xml')."\n")
            ->header('Content-Type', 'text/plain');
    }
}
