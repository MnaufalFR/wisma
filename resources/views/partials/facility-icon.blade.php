@php
    $n = strtolower($name ?? '');
    $d = match (true) {
        str_contains($n, 'wifi') || str_contains($n, 'internet') => 'M8.1 13.9a5.5 5.5 0 017.8 0M5 10.8a9.9 9.9 0 0114 0M2 7.7a14.2 14.2 0 0120 0M12 18h.01',
        str_contains($n, 'ac') && strlen($n) <= 12 || str_contains($n, 'pendingin') => 'M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9',
        str_contains($n, 'parkir') => 'M5 4h7a4 4 0 010 8H5zM5 4v16',
        str_contains($n, 'tv') => 'M3 6h18v11H3zM8 21h8',
        str_contains($n, 'dapur') || str_contains($n, 'makan') || str_contains($n, 'sarapan') => 'M6 3v8M10 3v8M6 7h4M8 11v10M17 3c-2 2-2 6 0 8v10',
        str_contains($n, 'air panas') || str_contains($n, 'shower') || str_contains($n, 'mandi') => 'M4 12h16v3a4 4 0 01-4 4H8a4 4 0 01-4-4zM6 12V6a2 2 0 014 0',
        str_contains($n, 'cctv') || str_contains($n, 'aman') => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z',
        default => 'M5 13l4 4L19 7',
    };
@endphp
<svg class="w-5 h-5 text-sky-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $d }}"/></svg>
