<aside class="left-sidebar p-0">
    <nav class="sidebar-nav scroll-sidebar">
        <ul id="sidebarnav" class="px-3">
            @can('manage_dashboard')
                <li class="sidebar-item">
                    <a class="sidebar-link {{ Route::is('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}"><span class="menu-icon iconify"
                            data-icon="material-symbols:dashboard-rounded"></span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
            @endcan

            <li class="sidebar-item">
                <a class="sidebar-link {{ Route::is('clients.index') ? 'active' : '' }}"
                    href="{{ route('clients.index') }}"><span class="menu-icon iconify"
                        data-icon="pixel:tech-companies"></span>
                    <span class="hide-menu">Client</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link {{ Route::is('project.index') ? 'active' : '' }}"
                    href="{{ route('projects.index') }}"><span class="menu-icon iconify"
                        data-icon="pixel:people-carry-solid"></span>
                    <span class="hide-menu">Project</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link {{ Route::is('bank.index') ? 'active' : '' }}"
                    href="{{ route('banks.index') }}"><span class="menu-icon iconify"
                        data-icon="material-symbols:account-balance-outline"></span>
                    <span class="hide-menu">Bank</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link {{ Route::is('invoices.index') ? 'active' : '' }}"
                    href="{{ route('invoices.index') }}"><span class="menu-icon iconify"
                        data-icon="material-symbols:request-quote-sharp"></span>
                    <span class="hide-menu">Invoice</span>
                </a>
            </li>

            {{-- <li class="sidebar-item">
                <a class="sidebar-link {{ Route::is('admin.get-settings') ? 'active' : '' }}"
                    href="{{ route('admin.get-settings') }}"><span class="menu-icon iconify"
                        data-icon="material-symbols:list-alt"></span>
                    <span class="hide-menu">Settings</span>
                </a>
            </li> --}}
        </ul>
    </nav>
</aside>
