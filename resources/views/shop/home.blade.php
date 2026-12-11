@extends('shop.layout')
@section('title','Business software & digital services')
@section('body')
<section class="hero">
    <div><p class="kicker">Software & digital services</p>
        <h1>Build your website.<br><em>Run your business.</em></h1>
        <p class="lead">Launch a WordPress site, improve search visibility or bring your sales and HR workflows into one place. Explore clear scopes and fixed-period plans.</p>
        <div class="actions"><a class="primary" href="/pricing">Shop plans ↗</a><a class="secondary" href="/process">How projects work →</a></div>
    </div>
    <figure class="photo"><img src="/media/studio-desk.jpg" width="1000" height="667" alt="A software workspace with a laptop displaying a sales pipeline"><figcaption>Studio workspace <span>Sales pipeline / CRM</span></figcaption></figure>
</section>
<section class="band"><p class="kicker">Capabilities</p><h2>Where would you like to start?</h2>@include('shop.tracks')</section>
<section class="split band"><div><p class="kicker">Project brief</p><h2>Start with the problem.</h2></div><div><p>A good brief names the user, the task and the obstacle. A page that loses enquiries needs a different approach from a team that approves orders in a spreadsheet.</p><a href="/contact">Discuss your brief →</a></div></section>
<section class="split band"><div><p class="kicker">Delivery</p><h2>From scope to handover.</h2></div><div><p>Agree on deliverables, review the working flow and check the release against the original brief.</p><a href="/process">See the project stages →</a></div></section>
<section class="band"><p class="kicker">Service catalog</p><h2>Packages &amp; pricing</h2>@include('shop.packages')</section>
<section class="split band"><div><p class="kicker">Client space</p><h2>Follow your order.</h2></div><div><p>Review your selected currency, billing details and issued invoices from your account.</p><a href="/account">Open your account →</a></div></section>
@endsection
