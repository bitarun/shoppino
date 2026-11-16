@if(count($posters))
    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($posters as $poster)
            <a href="" class="block overflow-hidden rounded-2xl bg-white shadow-soft ring-1 ring-ink-100 transition hover:-translate-y-1 hover:shadow-lift">
                <img src="{{ $poster->image }}" alt="{{ $poster->alt ?? '' }}" loading="lazy" class="w-full">
            </a>
        @endforeach
    </section>
@endif
