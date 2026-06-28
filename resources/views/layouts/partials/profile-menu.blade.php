<div class="workspace-dropdown-host {{ $hostClass ?? '' }}">
    <button
        type="button"
        class="workspace-user workspace-profile-button {{ $buttonClass ?? '' }}"
        data-dropdown-toggle
        aria-haspopup="true"
        aria-expanded="false"
        aria-controls="{{ $dropdownId }}"
    >
        <span class="workspace-profile-copy">
            <span id="{{ $identityId }}">{{ $fallbackName ?? 'User' }}</span>
        </span>
        <svg class="dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="6 9 12 15 18 9"/>
        </svg>
    </button>
    <div id="{{ $dropdownId }}" class="workspace-dropdown profile-dropdown hidden" role="menu" aria-hidden="true">
        <a href="#" class="profile-dropdown-item profile-dropdown-profile" role="menuitem">
            <span class="nav-item-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M5 20c0-3.3 3.1-6 7-6s7 2.7 7 6"/>
                </svg>
            </span>
            Profil
        </a>
        <button type="button" class="profile-dropdown-item profile-dropdown-logout" data-logout role="menuitem">
            <span class="nav-item-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H4"/>
                    <path d="M20 4v16"/>
                </svg>
            </span>
            Keluar
        </button>
    </div>
</div>
