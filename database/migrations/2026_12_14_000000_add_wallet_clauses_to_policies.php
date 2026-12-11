<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the wallet clauses to policy pages that already exist (fresh installs get them from PolicySeeder).
 * Only inserts when the anchor text is still there and the page does not mention the wallet yet,
 * so pages the admin rewrote are left untouched.
 */
return new class extends Migration
{
    public static function clauses(): array
    {
        return [
            'terms-and-conditions' => [
                '<li>We issue an invoice for every successful payment, available in your account.</li>',
                '<li>We issue an invoice for every successful payment, available in your account.</li>
<li><strong>Wallet:</strong> you may add money to your account wallet and use it to pay for our plans. GST is charged on the wallet recharge invoice, so purchases paid from the wallet carry no further GST. The wallet is a closed-loop balance usable only on this website; it does not earn interest, cannot be transferred to another account and cannot be withdrawn as cash, except as described in our Refund Policy.</li>',
            ],
            'refund-policy' => [
                '<h2>5. Non-refundable items</h2>',
                '<h2>Wallet balance</h2>
<p>Unused wallet balance can be refunded on request to the <strong>original payment method</strong> within <strong>30 days</strong> of the recharge. Plans bought with wallet balance follow the refund rules above, and approved refunds for those plans are credited back to your wallet. Wallet balance is never paid out in cash or to a different account.</p>
<h2>5. Non-refundable items</h2>',
            ],
            'pricing-policy' => [
                '<h2>4. Billing cycles</h2>',
                '<p><strong>Wallet payments:</strong> when you recharge your wallet, GST is charged on the recharge and shown on its invoice. Plans later paid from the wallet are charged at the plan price without adding GST again.</p>
<h2>4. Billing cycles</h2>',
            ],
        ];
    }

    public function up(): void
    {
        foreach (self::clauses() as $slug => [$anchor, $replacement]) {
            $page = DB::table('pages')->where('slug', $slug)->first();
            if ($page && str_contains($page->body, $anchor) && stripos($page->body, 'wallet') === false) {
                DB::table('pages')->where('slug', $slug)->update(['body' => str_replace($anchor, $replacement, $page->body), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::clauses() as $slug => [$anchor, $replacement]) {
            $page = DB::table('pages')->where('slug', $slug)->first();
            if ($page && str_contains($page->body, $replacement)) {
                DB::table('pages')->where('slug', $slug)->update(['body' => str_replace($replacement, $anchor, $page->body)]);
            }
        }
    }
};
