{{-- Expects: $faqs as [[question, answer], ...], optional $title, $intro --}}
<div class="faq-grid">
    <div class="faq-aside reveal">
        <span class="eyebrow"><span class="dot"></span> FAQ</span>
        <h2>{{ $title ?? 'Frequently asked questions' }}</h2>
        <p class="lead">{{ $intro ?? 'Everything you need to know before you buy. Can’t find your answer? Our team replies within one business day.' }}</p>
        <a href="{{ url('/contact') }}" class="btn btn-outline">Ask a question <x-icon name="message" /></a>
    </div>
    <div class="faq reveal">
        @foreach ($faqs as $i => [$q, $a])
            <details @if ($i === 0) open @endif>
                <summary>{{ $q }} <x-icon name="plus" /></summary>
                <p>{{ $a }}</p>
            </details>
        @endforeach
    </div>
</div>
