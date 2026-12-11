@extends('shop.layout')
@section('title','Project process')
@section('body')
<p class="kicker">The process</p><h1>From first brief to <em>handover.</em></h1><p class="lead">Use these checkpoints to decide what is included, who signs off and what a finished project looks like.</p>
<ol class="timeline">
@foreach(['Write the brief'=>'Describe the audience, current problem and the one outcome that matters most. Include examples and a target date.','Define the scope'=>'List the deliverables, exclusions, dependencies and people responsible for providing content or access.','Choose a package'=>'Review the period and currency. For work outside the published packages, contact the team before ordering.','Review the work'=>'Test representative journeys with real-life scenarios and record feedback against the agreed scope.','Check the release'=>'Review mobile layouts, forms, permissions and the deployment configuration together.','Take ownership'=>'Confirm how to maintain the content, where to find the invoice and how to request follow-up support.'] as $heading=>$copy)
<li><div><h2>{{ $heading }}</h2><p>{{ $copy }}</p></div></li>
@endforeach</ol><a class="primary" href="/contact">Discuss a project ↗</a>
@endsection
