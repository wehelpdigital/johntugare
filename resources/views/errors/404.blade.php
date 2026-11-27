<x-layouts.app title="Page not found" description="The page you were looking for could not be found." :noindex="true">
    <section class="relative flex min-h-[80svh] items-center overflow-hidden pt-32 pb-20">
        <div class="absolute inset-0 bg-dots bg-dots-fade opacity-60" aria-hidden="true"></div>
        <div class="container-x relative text-center">
            <p class="text-stroke text-[clamp(7rem,28vw,18rem)] font-black leading-none" aria-hidden="true">404</p>
            <h1 class="hero-fade -mt-6 text-[clamp(2rem,5vw,3.5rem)] font-black uppercase leading-tight" style="--d: .1s">This page took a <span class="text-sun-500">wrong turn</span></h1>
            <p class="text-lead hero-fade mx-auto mt-5 max-w-xl" style="--d: .25s">The link may be old or mistyped. Let’s get you back to building custom AI innovation.</p>
            <div class="hero-fade mt-10 flex flex-wrap justify-center gap-4" style="--d: .4s">
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Back home <x-icon name="arrow-right" /></a>
                <a href="{{ route('services.index') }}" class="btn btn-ghost btn-lg">Explore services</a>
            </div>
        </div>
    </section>
</x-layouts.app>
