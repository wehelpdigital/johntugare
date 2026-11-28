@props(['faqs', 'openFirst' => true])
<div {{ $attributes->class(['border-t border-ink-950/8']) }}>
    @foreach ($faqs as $faq)
        @php
            $question = is_array($faq) ? $faq['q'] : $faq->question;
            $answer = is_array($faq) ? $faq['a'] : $faq->answer;
        @endphp
        <details class="faq-item" @if ($openFirst && $loop->first) open @endif data-reveal style="--d: {{ min($loop->index, 6) * 40 }}ms">
            <summary>
                <h3 class="font-[inherit] text-[length:inherit] text-inherit">{{ $question }}</h3>
                <span class="faq-icon"><x-icon name="plus" class="size-3.5" stroke="2.4" /></span>
            </summary>
            <div class="max-w-3xl pb-5 pr-10 text-[0.92rem] leading-relaxed text-ink-600">{{ $answer }}</div>
        </details>
    @endforeach
</div>
