@props(['project', 'eager' => false, 'index' => 0])
{{-- Brand-styled visual for a project: its photo when one exists, otherwise an abstract "product" composition. --}}
@php($tone = match ($project->icon) { 'gamepad' => 'ember', 'leaf' => 'leaf', default => 'sun' })
@php($isLeaf = $tone === 'leaf')
<div {{ $attributes->class(['relative overflow-hidden bg-mist']) }}>
    @if ($project->image)
        @php($base = preg_replace('/-\d+\.webp$/', '', basename($project->image)))
        <x-picture :name="$base" :widths="[640, 1200]" sizes="(min-width: 1024px) 50vw, 100vw" :alt="$project->title" class="absolute inset-0" img-class="size-full object-cover transition-transform duration-[1.2s] ease-[var(--ease-out-expo)] group-hover:scale-105" :eager="$eager" />
        <div class="absolute inset-0 bg-gradient-to-t from-night-950/55 via-transparent to-transparent"></div>
    @else
        <div class="absolute inset-0 bg-dots opacity-60"></div>
        <div class="absolute inset-x-6 bottom-0 top-12 rounded-t-lg border border-b-0 border-ink-950/10 bg-paper shadow-lg shadow-black/40 transition-transform duration-700 ease-[var(--ease-out-expo)] group-hover:-translate-y-1.5 sm:inset-x-8 sm:top-12">
            <div class="flex items-center gap-1.5 border-b border-ink-950/10 px-3 py-2">
                <span class="size-2 rounded-full bg-ember-500/80"></span>
                <span class="size-2 rounded-full bg-sun-500/80"></span>
                <span class="size-2 rounded-full bg-leaf-400/80"></span>
                <span class="ml-2 h-1.5 w-20 rounded-full bg-ink-950/10"></span>
            </div>
            <div class="grid grid-cols-5 gap-2.5 p-3">
                <div class="col-span-2 space-y-1.5">
                    <div @class(['grid size-8 place-items-center rounded-md', 'bg-leaf-500 text-night-900' => $isLeaf, 'bg-sun-500 text-night-900' => ! $isLeaf])><x-icon :name="$project->icon" class="size-4" /></div>
                    <div class="h-1.5 w-4/5 rounded-full bg-ink-950/20"></div>
                    <div class="h-1.5 w-3/5 rounded-full bg-ink-950/10"></div>
                </div>
                <div class="col-span-3 space-y-1.5">
                    <div class="flex h-12 items-end gap-1 rounded-md bg-ink-950/5 p-1.5">
                        @foreach ([40, 65, 50, 80, 60, 95, 75] as $bar)
                            <span class="flex-1 rounded-sm bg-gradient-to-t from-leaf-600 to-sun-500 opacity-85" style="height: {{ $bar }}%"></span>
                        @endforeach
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-ink-950/10"></div>
                </div>
            </div>
        </div>
    @endif
    <span class="chip chip-{{ $tone }} absolute left-3 top-3 bg-night-850/85 backdrop-blur">{{ $project->category }}</span>
</div>
