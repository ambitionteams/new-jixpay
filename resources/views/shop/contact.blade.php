@extends('shop.layout')
@section('title','Contact the studio')
@section('body')
<p class="kicker">Studio desk</p><h1>Tell us about <em>your project.</em></h1><p class="lead">Send a project brief or ask about an existing order.</p>
<div class="detail"><section><h2>Project enquiries</h2><p>Include your site or workflow, the problem you want to solve, preferred currency and target date.</p><a class="primary" href="mailto:{{ $body }}?subject=Project%20enquiry">Email the studio ↗</a></section><section><h2>Order support</h2><p>Include the order number from your account and the issue you encountered. Keep passwords and card details private.</p><a href="mailto:{{ $body }}?subject=Order%20support">{{ $body }}</a></section></div>
@endsection
