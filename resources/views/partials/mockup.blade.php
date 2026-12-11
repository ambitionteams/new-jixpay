{{-- Illustrative product screens built in HTML/CSS. Expects: $type in crm|hrms|web|seo|invoice --}}
<div class="mockup">
    <div class="window">
        <div class="window-bar"><i></i><i></i><i></i><span class="url">app.{{ \Illuminate\Support\Str::slug(setting('site_name')) }}.com/{{ $type }}</span></div>
        <div class="window-body">
            <div class="mock-side"><span class="on"></span><span></span><span></span><span></span><span></span></div>
            <div class="mock-main">
                @if ($type === 'crm')
                    <div class="mock-head"><span class="mock-title">Sales pipeline</span><span class="mock-btn">+ New deal</span></div>
                    <div class="mock-kpis">
                        <div class="mock-kpi"><small>Open deals</small><b>128</b><em>+12%</em></div>
                        <div class="mock-kpi"><small>Pipeline value</small><b>₹42.6L</b><em>+8%</em></div>
                        <div class="mock-kpi"><small>Won this month</small><b>23</b><em>+5</em></div>
                    </div>
                    <div class="kanban">
                        <div class="kanban-col"><small>New lead</small><div class="kcard"><b>Website redesign</b>Acme Retail<div class="bar"><i style="width:25%"></i></div></div><div class="kcard"><b>Annual AMC</b>Nova Clinics<div class="bar"><i style="width:30%"></i></div></div></div>
                        <div class="kanban-col"><small>Proposal</small><div class="kcard"><b>CRM rollout</b>Brightline Realty<div class="bar"><i style="width:60%"></i></div></div><div class="kcard"><b>50 user seats</b>Orbit Logistics<div class="bar"><i style="width:55%"></i></div></div></div>
                        <div class="kanban-col"><small>Won</small><div class="kcard"><b>HRMS + payroll</b>Pioneer Foods<div class="bar"><i style="width:100%"></i></div></div><div class="kcard"><b>SEO growth</b>Lumen Travel<div class="bar"><i style="width:100%"></i></div></div></div>
                    </div>
                @elseif ($type === 'hrms')
                    <div class="mock-head"><span class="mock-title">People overview</span><span class="mock-btn">Run payroll</span></div>
                    <div class="mock-kpis">
                        <div class="mock-kpi"><small>Employees</small><b>246</b><em>+6</em></div>
                        <div class="mock-kpi"><small>Present today</small><b>231</b><em>94%</em></div>
                        <div class="mock-kpi"><small>On leave</small><b>9</b></div>
                    </div>
                    <div class="mock-table">
                        <div class="mock-row head"><span>Employee</span><span>Department</span><span>Status</span></div>
                        <div class="mock-row"><span class="mock-person"><i class="avatar"></i>Ananya S.</span><span>Finance</span><span><i class="mini-pill">Present</i></span></div>
                        <div class="mock-row"><span class="mock-person"><i class="avatar b"></i>Rahul M.</span><span>Sales</span><span><i class="mini-pill w">On leave</i></span></div>
                        <div class="mock-row"><span class="mock-person"><i class="avatar c"></i>Priya K.</span><span>Engineering</span><span><i class="mini-pill">Present</i></span></div>
                        <div class="mock-row"><span class="mock-person"><i class="avatar"></i>Vikram T.</span><span>Operations</span><span><i class="mini-pill b">WFH</i></span></div>
                    </div>
                    <div class="mock-chart"><small>Attendance — this month</small><div class="cal">@for ($d = 1; $d <= 28; $d++)<i class="{{ in_array($d, [6, 7, 13, 14, 20, 21, 27, 28]) ? 'h' : (in_array($d, [9, 17]) ? 'l' : 'p') }}"></i>@endfor</div></div>
                @elseif ($type === 'invoice')
                    <div class="mock-head"><span class="mock-title">Invoices</span><span class="mock-btn">+ New invoice</span></div>
                    <div class="mock-kpis">
                        <div class="mock-kpi"><small>Billed this month</small><b>₹8.4L</b><em>+18%</em></div>
                        <div class="mock-kpi"><small>Collected</small><b>₹6.9L</b><em>82%</em></div>
                        <div class="mock-kpi"><small>Overdue</small><b>₹42k</b></div>
                    </div>
                    <div class="mock-table">
                        <div class="mock-row head"><span>Invoice</span><span>Customer</span><span>Status</span></div>
                        <div class="mock-row"><span>INV-1042</span><span>Acme Retail</span><span><i class="mini-pill">Paid</i></span></div>
                        <div class="mock-row"><span>INV-1043</span><span>Nova Clinics</span><span><i class="mini-pill b">Sent</i></span></div>
                        <div class="mock-row"><span>INV-1044</span><span>Orbit Logistics</span><span><i class="mini-pill w">Due in 3 days</i></span></div>
                        <div class="mock-row"><span>INV-1045</span><span>Lumen Travel</span><span><i class="mini-pill">Paid</i></span></div>
                    </div>
                @elseif ($type === 'seo')
                    <div class="mock-head"><span class="mock-title">Organic performance</span><span class="mock-btn">Monthly report</span></div>
                    <div class="mock-kpis">
                        <div class="mock-kpi"><small>Organic clicks</small><b>18.4k</b><em>+34%</em></div>
                        <div class="mock-kpi"><small>Top-10 keywords</small><b>42</b><em>+11</em></div>
                        <div class="mock-kpi"><small>Leads from SEO</small><b>96</b><em>+21%</em></div>
                    </div>
                    <div class="mock-chart"><small>Organic traffic — last 6 months</small>
                        <svg class="seo-line" viewBox="0 0 300 96" preserveAspectRatio="none"><defs><linearGradient id="seoFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#3b72f2" stop-opacity=".35"/><stop offset="1" stop-color="#3b72f2" stop-opacity="0"/></linearGradient></defs><path d="M0 84 L50 76 L100 70 L150 58 L200 44 L250 30 L300 12 L300 96 L0 96Z" fill="url(#seoFill)"/><path d="M0 84 L50 76 L100 70 L150 58 L200 44 L250 30 L300 12" fill="none" stroke="#2256e6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div class="serp"><div class="serp-item top"><i></i><i></i><i></i></div><div class="serp-item"><i></i><i></i></div></div>
                @else
                    <div class="mock-head"><span class="mock-title">Website preview</span><span class="mock-btn">Publish</span></div>
                    <div class="web-hero"><i></i><i></i><i></i></div>
                    <div class="web-cards"><div></div><div></div><div></div></div>
                    <div class="mock-split"><div class="ring"><span>98</span></div><div class="mock-chart"><small>Performance score · mobile</small><div class="bars" style="height:46px"><i style="height:60%"></i><i style="height:75%"></i><i style="height:70%"></i><i style="height:88%"></i><i style="height:92%"></i><i style="height:98%"></i></div></div></div>
                @endif
            </div>
        </div>
    </div>
    @if (! ($noFloat ?? false))
        <div class="float-card float-a"><span class="tile tile-solid"><x-icon name="{{ ['crm' => 'trending', 'hrms' => 'wallet', 'seo' => 'search', 'web' => 'zap', 'invoice' => 'receipt'][$type] ?? 'zap' }}" /></span><div><b>{{ ['crm' => 'Deal won!', 'hrms' => 'Payroll processed', 'seo' => 'Ranking up', 'web' => 'Site is live', 'invoice' => 'Payment received'][$type] ?? 'Live' }}</b>{{ ['crm' => 'Follow-up reminder sent', 'hrms' => 'Payslips emailed', 'seo' => 'Keyword moved to #3', 'web' => 'Mobile-ready & secure', 'invoice' => 'INV-1042 marked paid'][$type] ?? '' }}</div></div>
        <div class="float-card float-b"><span class="tile"><x-icon name="shield" /></span><div><b>Secure &amp; backed up</b>SSL · daily backups</div></div>
    @endif
</div>
