<span class="nav-item-icon" aria-hidden="true">
@switch($name ?? 'dashboard')
    @case('dashboard')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
        @break
    @case('users')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="8" r="3.5"/>
            <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/>
            <circle cx="17" cy="9" r="2.5"/>
            <path d="M15.5 20c0.2-2.2 1.4-4 3.5-4.5"/>
        </svg>
        @break
    @case('documents')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M7 3h8l4 4v14H7V3z"/>
            <path d="M15 3v4h4"/>
            <path d="M10 13h6"/>
            <path d="M10 17h6"/>
        </svg>
        @break
    @case('rubrics')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 6h11"/>
            <path d="M9 12h11"/>
            <path d="M9 18h11"/>
            <path d="M4 6h.01"/>
            <path d="M4 12h.01"/>
            <path d="M4 18h.01"/>
        </svg>
        @break
    @case('journals')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 4h12l3 3v13H5V4z"/>
            <path d="M17 4v3h3"/>
            <path d="M9 12h8"/>
            <path d="M9 16h6"/>
        </svg>
        @break
    @case('upload')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 16V4"/>
            <path d="M8 8l4-4 4 4"/>
            <path d="M4 20h16"/>
        </svg>
        @break
    @default
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
        </svg>
@endswitch
</span>
