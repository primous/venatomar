@props(['compact' => false, 'plain' => false])
@php
    use App\Support\Venatomar as PF;
    $country = app(\App\Support\Country::class);
    $ex = $country->example();
    $brand = config('venatomar.brand');
@endphp
{{-- Representative example. Figures come ONLY from config/venatomar.php; the
     figure sentences are omitted while any value is still a placeholder. --}}
<aside {{ $attributes->merge(['class' => ($plain ? 'px-2 text-center text-ink-700 ' : 'rounded-lg bg-surface-2 p-4 sm:p-5 text-ink-800 ring-1 ring-line ').($compact ? 'text-[0.8125rem] leading-[1.55]' : 'text-sm leading-[1.6]')]) }}
    aria-label="{{ __('legal_example.aria') }}">
    @if ($ex && ! $plain)
        <p class="mb-2 font-display text-xs font-bold uppercase tracking-wide text-ink-900">{{ __('legal_example.aria') }}</p>
    @endif
    <div class="space-y-2">
        <p>{{ __('legal_example.intro', ['brand' => $brand]) }}</p>
        @if ($ex)
            <div class="rounded-md bg-white/80 px-3 py-2 ring-1 ring-line/80">
                <p class="font-semibold text-ink-900">{{ __('legal_example.terms', [
                    'term_min' => $ex['term_min'], 'term_max' => $ex['term_max'],
                    'apr_min' => PF::decimal($ex['apr_min'], $country), 'apr_max' => PF::decimal($ex['apr_max'], $country),
                ]) }}</p>
            </div>
            <div class="rounded-md bg-white/80 px-3 py-2 ring-1 ring-line/80">
                <p class="text-ink-900">{{ __('legal_example.example', [
                    'amount' => PF::money($ex['amount'], $country), 'term' => $ex['term'],
                    'net' => PF::money($ex['net'], $country, 2), 'total' => PF::money($ex['total'], $country, 2),
                    'apr' => PF::decimal($ex['apr'], $country),
                ]) }}</p>
            </div>
        @endif
        <p class="text-ink-600">{{ __('legal_example.outro') }}</p>
    </div>
</aside>
