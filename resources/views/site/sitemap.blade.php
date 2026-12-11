{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (['/', '/solutions', '/pricing', '/about', '/contact', '/legal'] as $path)
    <url><loc>{{ url($path) }}</loc><changefreq>weekly</changefreq><priority>{{ $path === '/' ? '1.0' : '0.8' }}</priority></url>
@endforeach
@foreach ($categories as $cat)
    <url><loc>{{ $cat->url() }}</loc><lastmod>{{ $cat->updated_at?->toAtomString() }}</lastmod><priority>0.9</priority></url>
@endforeach
@foreach ($pages as $page)
    <url><loc>{{ url('/'.$page->slug) }}</loc><lastmod>{{ $page->updated_at?->toAtomString() }}</lastmod><priority>0.5</priority></url>
@endforeach
</urlset>
