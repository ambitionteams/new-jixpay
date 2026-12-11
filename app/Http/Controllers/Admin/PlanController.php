<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $plans = Plan::with('category')
            ->when($request->query('category'), fn ($q, $c) => $q->where('category_id', $c))
            ->orderBy('category_id')->orderBy('sort')->get();

        return view('admin.plans.index', ['plans' => $plans, 'categories' => Category::orderBy('sort')->get()]);
    }

    public function create(Request $request)
    {
        return view('admin.plans.form', [
            'plan' => new Plan(['category_id' => $request->query('category'), 'billing' => 'subscription', 'is_active' => true, 'features' => []]),
            'categories' => Category::orderBy('sort')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Plan::create($this->validated($request));

        return redirect(admin_url('plans'))->with('status', 'Plan created.');
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.form', ['plan' => $plan, 'categories' => Category::orderBy('sort')->get()]);
    }

    public function update(Request $request, Plan $plan)
    {
        $plan->update($this->validated($request, $plan));

        return redirect(admin_url('plans'))->with('status', 'Pricing for “'.$plan->name.'” updated.');
    }

    public function toggle(Plan $plan)
    {
        $plan->update(['is_active' => ! $plan->is_active]);

        return back()->with('status', $plan->name.' is now '.($plan->is_active ? 'visible' : 'hidden').'.');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();

        return back()->with('status', 'Plan deleted. Existing orders keep their details.');
    }

    private function validated(Request $request, ?Plan $plan = null): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'slug' => ['required', 'alpha_dash', 'max:120', Rule::unique('plans')->ignore($plan)],
            'tagline' => 'nullable|string|max:190',
            'billing' => 'required|in:subscription,one_time',
            'price_inr' => 'required|numeric|min:1|max:99999999',
            'price_usd' => 'required|numeric|min:1|max:9999999',
            'yearly_price_inr' => 'nullable|required_with:yearly_price_usd|numeric|min:1|max:999999999',
            'yearly_price_usd' => 'nullable|required_with:yearly_price_inr|numeric|min:1|max:99999999',
            'features_text' => 'nullable|string|max:5000',
            'delivery' => 'nullable|string|max:120',
            'sort' => 'nullable|integer|min:0',
        ]);
        $data['features'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $data['features_text'] ?? ''))));
        unset($data['features_text']);
        if ($data['billing'] === 'one_time') {
            $data['yearly_price_inr'] = $data['yearly_price_usd'] = null;
        }

        return $data + [
            'is_active' => $request->boolean('is_active'),
            'is_popular' => $request->boolean('is_popular'),
            'sort' => $data['sort'] ?? 0,
        ];
    }
}
