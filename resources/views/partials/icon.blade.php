<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($icon)
    @case('calendar') <rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18m-12 5h6"/> @break
    @case('doctor') <path d="M4 3v5a5 5 0 0 0 10 0V3m-5 10v2a5 5 0 0 0 10 0v-3"/><circle cx="19" cy="10" r="2"/><path d="M4 3h3m7 0h-3"/> @break
    @case('receipt') <rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6m-6 4h6m-6 4h4"/> @break
    @case('location') <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/> @break
    @case('phone') <path d="M5 4c1-1 2-1 3 0l2 3c.5.7.4 1.4-.2 2l-1 1c1 2 3 4 5 5l1-1c.6-.6 1.3-.7 2-.2l3 2c1 1 1 2 0 3-1 1-2 2-4 1C9 18 6 15 4 8c-1-2 0-3 1-4Z"/> @break
    @case('arrow') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
    @case('chevron') <path d="m6 9 6 6 6-6"/> @break
    @case('globe') <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c5 5 5 13 0 18-5-5-5-13 0-18Z"/> @break
    @case('search') <circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 4 4"/> @break
    @case('heart') <path d="M20 5a4.6 4.6 0 0 0-6.5 0L12 6.5 10.5 5A4.6 4.6 0 0 0 4 11.5L12 20l8-8.5A4.6 4.6 0 0 0 20 5Z"/><path d="M4 12h4l2-3 3 5 2-2h5"/> @break
    @case('family') <circle cx="9" cy="7" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2m2-16a3 3 0 0 1 0 6m2 10v-2a7 7 0 0 0-2-5"/> @break
    @case('child') <circle cx="12" cy="8" r="4"/><path d="M5 21v-1a7 7 0 0 1 14 0v1M10 4c0 2 1 3 3 3"/> @break
@endswitch
</svg>
