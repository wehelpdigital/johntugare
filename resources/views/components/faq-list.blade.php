@props(['faqs', 'openFirst' => true])
<div {{ $attributes->class(['border-t border-white/8']) }}>
    @foreach ($faqs as $faq)
        @php
            $question = is_array($faq) ? $faq['q'] : $faq->question;
            $answer = is_array($faq) ? $faq['a'] : $faq->answer;
        @endphp
        <details class="faq-item" @if ($openFirst && $loop->first) open @endif data-reveal style="--d: {{ min($loop->index, 6) * 50 }}ms">
            <summary>
                <h3 class="font-[inherit] text-[length:inherit] text-inherit">{{ $question }}</h3>
                <span class="faq-icon"><x-icon name="plus" class="size-4" stroke="2.4" /></span>
            </summary>
            <div class="max-w-3xl pb-7 pr-12 text-[1.02rem] leading-relaxed text-ink-300">{{ $answer }}</div>
        </details>
    @endforeach
</div>
