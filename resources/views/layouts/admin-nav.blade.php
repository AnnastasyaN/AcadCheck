@php
    $activeAdminNav = $active ?? '';
    $adminNavItems = [
        'dashboard' => [
            'href' => '/admin/dashboard',
            'label' => 'Dashboard',
            'icon' => 'dashboard',
        ],
        'users' => [
            'href' => '/admin/users',
            'label' => 'Data User',
            'icon' => 'users',
        ],
        'documents' => [
            'href' => '/admin/documents',
            'label' => 'Data Dokumen',
            'icon' => 'documents',
        ],
        'rubrics' => [
            'href' => '/admin/rubrics',
            'label' => 'Rubrik AI',
            'icon' => 'rubrics',
        ],
        'journals' => [
            'href' => '/admin/journals',
            'label' => 'Jurnal Database',
            'icon' => 'journals',
        ],
    ];
@endphp

<header class="workspace-header admin-navbar">
    <a href="{{ route('admin.dashboard.page') }}" class="brand-mark workspace-brand" aria-label="AcadCheck AI Admin">

        <span class="brand-icon admin-brand-icon">
            <img
                src="{{ asset('image/logo.png') }}"
                alt="AcadCheck AI Logo"
                class="brand-logo">
        </span>


    </a>

    <div class="admin-nav-shell">
        <nav class="workspace-nav admin-nav-menu" aria-label="Navigasi admin">
            @foreach ($adminNavItems as $key => $item)
                <a href="{{ $item['href'] }}" @if ($activeAdminNav === $key) aria-current="page" @endif>
                    @include('layouts.partials.nav-item-icon', ['name' => $item['icon']])
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        @include('layouts.partials.profile-menu', [
            'hostClass' => 'admin-profile-host',
            'buttonClass' => 'admin-profile-button',
            'dropdownId' => 'adminProfileDropdown',
            'identityId' => 'adminIdentity',
            'fallbackName' => 'Admin',
            'roleLabel' => 'Administrator',
        ])
    </div>
</header>
