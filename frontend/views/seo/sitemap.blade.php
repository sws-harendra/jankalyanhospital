{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @php
        $staticUrls = [
            route('home'),
            route('about'),
            route('doctors.index'),
            route('specialities.index'),
            route('services.index'),
            route('opd-charges'),
            route('facilities'),
            route('gallery'),
            route('contact'),
            route('appointment.create'),
        ];
    @endphp
    @foreach($staticUrls as $url)
        <url>
            <loc>{{ $url }}</loc>
            <changefreq>weekly</changefreq>
            <priority>{{ $url === route('home') ? '1.0' : '0.8' }}</priority>
        </url>
    @endforeach
    @foreach($doctors as $doctor)
        <url>
            <loc>{{ route('doctors.show', $doctor->slug) }}</loc>
            <lastmod>{{ $doctor->updated_at?->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach($specialities as $speciality)
        <url>
            <loc>{{ route('specialities.show', $speciality->slug) }}</loc>
            <lastmod>{{ $speciality->updated_at?->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach($services as $service)
        <url>
            <loc>{{ route('services.show', $service->slug) }}</loc>
            <lastmod>{{ $service->updated_at?->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
</urlset>
