
@if ($attributes->get('page_heading'))
    <div {{ $attributes->merge(['class' => 'py-8']) }}>
        <x-headings.one class="font-brand">
            {{ $attributes->get('page_heading') }}
        </x-headings.one>
    </div>
@endif