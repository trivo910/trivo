@php
    $featuredDesignProjects = [
        ['Luhaif Perfumes', 'Luhaif-Thumbnail.png', '/luhaif-perfumes'],
        ['Mumbai Darshan', 'Mumbai-Thumbnail.png', '/mumbai-darshan'],
        ['Sell Sold', 'Sell-Sold-Thumbnail.png', '/sell-sold'],
    ];
@endphp
<section class="gd-work gd-wrap" aria-labelledby="{{ $headingId }}">
    <div class="gd-work__copy">
        <span>OUR WORK</span>
        <h2 id="{{ $headingId }}">Featured<br>Design Projects</h2>
        <p>A glimpse of our creative work that has helped brands stand out, engage better and grow faster.</p>
        <a class="gd-button gd-button--dark" href="{{ route('portfolio') }}">View Full Portfolio <span aria-hidden="true">→</span></a>
    </div>
    <div class="gd-projects" aria-label="Featured projects">
        @foreach ($featuredDesignProjects as [$name, $image, $path])
            <a href="{{ url($path) }}"><img src="{{ asset('wp-content/uploads/2026/05/'.$image) }}" alt="{{ $name }} project" loading="lazy"><span>{{ $name }}</span></a>
        @endforeach
    </div>
</section>
