@props(['project', 'eager' => false])
{{-- Brand-styled visual for a project: its photo when one exists, otherwise an abstract "product" composition. --}}
<div {{ $attributes->class(['relative overflow-hidden bg-ink-800']) }}>
    @if ($project->image)
        @php($base = preg_replace('/-\d+\.webp$/', '', basename($project->image)))
        <x-picture :name="$base" :widths="[640, 1200]" sizes="(min-width: 1024px) 50vw, 100vw" :alt="$project->title" class="absolute inset-0" img-class="size-full object-cover transition-transform duration-[1.2s] ease-[var(--ease-out-expo)] group-hover:scale-105" :eager="$eager" />
        <div class="absolute inset-0 bg-gradient-to-t from-ink-950/80 via-ink-950/10 to-transparent"></div>
    @else
        <div class="absolute inset-0 bg-dots opacity-60"></div>
        <div class="glow -right-10 -top-10 size-48 bg-sun-500/25"></div>
        <div class="glow -bottom-16 left-6 size-40 bg-ember-500/20"></div>
        <div class="absolute inset-x-6 top-6 bottom-0 rounded-t-xl border border-b-0 border-white/10 bg-ink-900/80 shadow-2xl transition-transform duration-700 ease-[var(--ease-out-expo)] group-hover:-translate-y-2 sm:inset-x-10 sm:top-10">
            <div class="flex items-center gap-1.5 border-b border-white/10 px-4 py-3">
                <span class="size-2.5 rounded-full bg-ember-500/80"></span>
                <span class="size-2.5 rounded-full bg-sun-500/80"></span>
                <span class="size-2.5 rounded-full bg-white/30"></span>
                <span class="ml-3 h-2 w-28 rounded-full bg-white/10"></span>
            </div>
            <div class="grid grid-cols-5 gap-3 p-4">
                <div class="col-span-2 space-y-2">
                    <div class="grid size-10 place-items-center rounded-lg bg-sun-500 text-ink-950"><x-icon :name="$project->icon" class="size-5" /></div>
                    <div class="h-2 w-4/5 rounded-full bg-white/20"></div>
                    <div class="h-2 w-3/5 rounded-full bg-white/10"></div>
                    <div class="h-2 w-2/3 rounded-full bg-white/10"></div>
                </div>
                <div class="col-span-3 space-y-2">
                    <div class="flex h-16 items-end gap-1.5 rounded-lg bg-white/5 p-2">
                        @foreach ([40, 65, 50, 80, 60, 95, 75] as $bar)
                            <span class="flex-1 rounded-sm bg-gradient-to-t from-ember-500 to-sun-500 opacity-80" style="height: {{ $bar }}%"></span>
                        @endforeach
                    </div>
                    <div class="h-2 w-full rounded-full bg-white/10"></div>
                    <div class="h-2 w-5/6 rounded-full bg-white/10"></div>
                </div>
            </div>
        </div>
    @endif
    <span class="chip chip-sun absolute left-4 top-4 backdrop-blur">{{ $project->category }}</span>
</div>
