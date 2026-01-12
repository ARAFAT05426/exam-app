@props(['url', 'site_setting'])

<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            @if (!empty($site_setting->logo_path))
                <img src="{{ asset('storage/' . $site_setting->logo_path) }}" class="logo" alt="Site Logo"
                    style="max-height: 50px;">
            @else
                <span class="text-xl font-bold">My Application</span>
            @endif
        </a>
    </td>
</tr>
