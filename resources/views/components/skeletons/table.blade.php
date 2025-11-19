{{-- resources/views/skeletons/table.blade.php --}}

@php
    $rows = $rows ?? 10;
    $columns = $columns ?? 6;
    $class = $class ?? '';
@endphp

<table class="w-full text-sm border border-dashed animate-pulse">
    <thead class="bg-gray-50/50 uppercase">
        <tr class="tracking-wider">
            @for ($k = 0; $k < $columns; $k++)
                <th class="py-6 px-5 border border-dashed font-semibold text-center">---</th>
            @endfor
        </tr>
    </thead>
    <tbody>
        @for ($i = 0; $i < $rows; $i++)
            <tr>
                @for ($j = 0; $j < $columns; $j++)
                    <td class="px-5 py-2.5 text-center border border-dashed">
                        <div class="h-5 bg-gray-200 rounded w-full mx-auto"></div>
                    </td>
                @endfor
            </tr>
        @endfor
    </tbody>
</table>
