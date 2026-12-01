@props(['icon'])

<a {{ $attributes->merge([
    'class' => 'text-center flex flex-col items-center justify-center gap-3 w-40 min-h-36 p-5 rounded-2xl bg-white border border-[#e8e0d8] text-[#253b3a] shadow-[0_3px_0_#eae2d9,0_12px_28px_rgba(37,59,58,0.05)] hover:-translate-y-0.5 transition cursor-pointer',
]) }}>

    @isset($icon)
        {{ $icon }}
    @endisset

    <span class="font-semibold break-words">{{ $slot }}</span>
</a>

