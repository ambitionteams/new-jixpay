@extends('shop.layout')
@section('title','Services')
@section('body')
<p class="kicker">Service directory</p><h1>Choose your <em>service.</em></h1><p class="lead">Explore SEO, WordPress development, CRM setup and HRMS care. Each service includes a scope, preparation checklist and handover plan.</p>
@include('shop.tracks')
<section class="band"><h2>Choosing between tracks</h2><dl class="rows"><dt>Visitors struggle to finish a task</dt><dd>Start with web development for navigation, page layout and forms.</dd><dt>Your team repeats manual work</dt><dd>Start with software development to map records, roles and approvals.</dd><dt>Your content is hard to discover</dt><dd>Start with technical SEO to inspect crawling, links and indexability.</dd></dl></section>
<a class="primary" href="/pricing">View packages →</a>
@endsection
