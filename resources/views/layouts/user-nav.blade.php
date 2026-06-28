@php
    $activeUserNav = $active ?? '';
    $userNavItems = [
        'dashboard' => [
            'href' => '/dashboard',
            'label' => 'Dashboard',
            'icon' => 'dashboard',
        ],
        'documents' => [
            'href' => '/documents',
            'label' => 'Document Library',
            'icon' => 'documents',
        ],
        'upload' => [
            'href' => '/documents/upload',
            'label' => 'Upload Dokumen',
            'icon' => 'upload',
        ],
    ];
@endphp

<header class="workspace-header user-navbar">
    <a href="/dashboard" class="brand-mark workspace-brand" aria-label="AcadCheck AI">
        <span class="brand-icon user-brand-icon">
            <img
                src="{{ asset('image/logo.png') }}"
                alt="AcadCheck AI Logo"
                class="brand-logo">
        </span>
    </a>

    <div class="user-nav-shell">
        <nav class="workspace-nav user-nav-menu" aria-label="Navigasi utama">
            @foreach ($userNavItems as $key => $item)
                <a href="{{ $item['href'] }}" @if ($activeUserNav === $key) aria-current="page" @endif>
                    @include('layouts.partials.nav-item-icon', ['name' => $item['icon']])
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        @include('layouts.partials.profile-menu', [
            'hostClass' => 'user-profile-host',
            'buttonClass' => 'user-profile-button',
            'dropdownId' => 'userProfileDropdown',
            'identityId' => 'userIdentity',
            'fallbackName' => 'User',
            'roleLabel' => 'Pengguna',
        ])
    </div>
</header>
