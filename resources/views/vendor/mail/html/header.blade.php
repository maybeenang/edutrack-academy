@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}"
           style="display: inline-block;">
            @if (trim($slot) === 'EduTrack')
                <img src="{{ public_path('logo.png') }}"
                     class="logo"
                     alt="EduTrack">
            @else
                {{ $slot }}
            @endif
        </a>
    </td>
</tr>

