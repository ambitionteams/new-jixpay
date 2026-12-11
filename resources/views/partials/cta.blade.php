<section class="section-tight" style="padding-bottom: clamp(64px, 9vw, 110px)">
    <div class="container">
        <div class="cta reveal">
            <div>
                <span class="eyebrow eyebrow-light"><span class="dot"></span> {{ $eyebrow ?? 'Get started today' }}</span>
                <h2>{{ $title ?? 'Ready to grow your business with the right software?' }}</h2>
                <p>{{ $text ?? 'Choose a plan and pay securely online, or talk to us for a free recommendation. No long-term contracts, no hidden fees.' }}</p>
            </div>
            <div class="cta-actions">
                <a href="{{ url('/pricing') }}" class="btn btn-white btn-lg">View pricing <x-icon name="arrow-right" class="icon icon-arrow" /></a>
                <a href="{{ url('/contact') }}" class="btn btn-ghost-white btn-lg">Talk to us</a>
            </div>
        </div>
    </div>
</section>
