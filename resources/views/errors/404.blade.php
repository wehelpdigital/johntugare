<x-layouts.app title="Page not found" description="The page you were looking for could not be found." :noindex="true">
    <section class="facet-stage flex min-h-[80svh] items-center overflow-hidden pt-32 pb-10">
        <x-facets corner="tr" class="absolute -right-3.5 top-[var(--header-h)] w-[clamp(150px,34vw,520px)]" />
        <x-facets corner="bl" class="absolute -bottom-3.5 -left-3.5 w-[clamp(130px,28vw,440px)]" style="--facet-delay: 240ms" />
        <div class="container-x relative text-center">
            <p class="text-[clamp(5rem,18vw,10rem)] font-extrabold leading-none text-ink-200" aria-hidden="true">404</p>
            <h1 class="hero-fade mt-2 text-[clamp(1.8rem,4vw,2.8rem)] font-extrabold leading-tight" style="--d: .1s">This page took a <span class="hl-bar">wrong turn</span></h1>
            <p class="text-lead hero-fade mx-auto mt-3 max-w-xl" style="--d: .25s">The link may be old or mistyped. Let’s get you back to building custom AI innovation.</p>
            <div class="hero-fade mt-6 flex flex-wrap justify-center gap-4" style="--d: .4s">
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Back home <x-icon name="arrow-right" /></a>
                <a href="{{ route('services.index') }}" class="btn btn-ghost btn-lg">Explore services</a>
            </div>
        </div>
    </section>
</x-layouts.app>
