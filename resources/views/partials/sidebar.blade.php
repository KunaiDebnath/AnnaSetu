<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-leaf"></i>
        </div>

        <div>
            <h2>AnnaSetu</h2>
            <span>FOOD RESCUE NETWORK</span>
        </div>
    </div>


    <div class="organisation-card">

        @if(auth()->user()->isAdmin())

        <div class="org-avatar" style="background: #f4c77f; color: #103d2e;">
            <i class="fa-solid fa-shield-halved" style="font-size: 18px;"></i>
        </div>

        <div class="org-details">
            <span class="org-label">System Control</span>
            <strong>Platform Network</strong>
        </div>

        @elseif($activeOrganisation)

        <div class="org-avatar">
            {{ strtoupper(substr($activeOrganisation->name, 0, 2)) }}
        </div>

        <div class="org-details">
            <span class="org-label">{{ auth()->user()->isOrganization() ? 'Food Donor' : 'NGO Partner' }}</span>
            <strong>{{ $activeOrganisation->name }}</strong>
        </div>

        <div class="org-dropdown">
            <form action="{{ route('organisation.switch') }}" method="POST">
                @csrf

                <select name="organisation_id"
                    onchange="this.form.submit()"
                    title="Switch organisation">

                    @foreach(auth()->user()->organisations()->wherePivot('status', 'active')->get() as $organisation)
                    <option value="{{ $organisation->id }}"
                        {{ $activeOrganisation->id == $organisation->id ? 'selected' : '' }}>
                        {{ $organisation->name }}
                    </option>
                    @endforeach

                </select>

                <i class="fa-solid fa-chevron-down"></i>
            </form>
        </div>

        @else

        <div class="org-details">
            <strong>No organisation</strong>
            <a href="{{ route('donors.create') }}" style="color: #f4b75c; font-size: 11px;">Register organisation</a>
        </div>

        @endif

    </div>

    <div class="sidebar-label">WORKSPACE</div>

    <nav class="sidebar-menu">

        <a href="{{ url('/dashboard') }}"
            class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-border-all"></i>
            <span>Dashboard</span>
        </a>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('donations.index') }}"
                class="sidebar-link {{ request()->is('donations*') ? 'active' : '' }}">
                <i class="fa-solid fa-hand-holding-heart"></i>
                <span>All Donations</span>
            </a>

            <a href="{{ route('requests.incoming') }}"
                class="sidebar-link {{ request()->is('incoming-requests*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-list"></i>
                <span>Donation Requests</span>
            </a>

            <a href="{{ url('/dashboard#pending-verifications') }}"
                class="sidebar-link {{ request()->is('organisations*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span>Organisations</span>
                @if(!empty($sidebarData['counters']['pendingVerifications']) && $sidebarData['counters']['pendingVerifications'] > 0)
                    <span class="nav-badge amber">{{ $sidebarData['counters']['pendingVerifications'] }}</span>
                @endif
            </a>

            <a href="{{ url('/reports') }}"
                class="sidebar-link {{ request()->is('reports*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-column"></i>
                <span>Reports</span>
            </a>
        @elseif(auth()->user()->isOrganization())
            <a href="{{ route('donations.index') }}"
                class="sidebar-link {{ request()->is('donations') ? 'active' : '' }}">
                <i class="fa-solid fa-hand-holding-heart"></i>
                <span>My Donations</span>
            </a>

            <a href="{{ route('donations.create') }}"
                class="sidebar-link {{ request()->is('donations/create') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-plus"></i>
                <span>Create Donation</span>
            </a>

            <a href="{{ route('requests.incoming') }}"
                class="sidebar-link {{ request()->is('incoming-requests*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-list"></i>
                <span>Incoming Requests</span>
                @if(!empty($sidebarData['counters']['pendingRequests']) && $sidebarData['counters']['pendingRequests'] > 0)
                    <span class="nav-badge amber">{{ $sidebarData['counters']['pendingRequests'] }}</span>
                @endif
            </a>

            <a href="{{ url('/deliveries') }}"
                class="sidebar-link {{ request()->is('deliveries*') ? 'active' : '' }}">
                <i class="fa-solid fa-truck"></i>
                <span>Deliveries</span>
                @if(!empty($sidebarData['counters']['activeDeliveries']) && $sidebarData['counters']['activeDeliveries'] > 0)
                    <span class="nav-badge emerald">{{ $sidebarData['counters']['activeDeliveries'] }}</span>
                @endif
            </a>
        @else
            <a href="{{ route('requests.index') }}"
                class="sidebar-link {{ request()->is('requests*') ? 'active' : '' }}">
                <i class="fa-solid fa-bowl-food"></i>
                <span>Available Food</span>
                @if(!empty($sidebarData['counters']['availableFood']) && $sidebarData['counters']['availableFood'] > 0)
                    <span class="nav-badge emerald">{{ $sidebarData['counters']['availableFood'] }}</span>
                @endif
            </a>

            <a href="{{ route('requests.incoming') }}"
                class="sidebar-link {{ request()->is('incoming-requests*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>My Requests</span>
            </a>

            <a href="{{ url('/deliveries') }}"
                class="sidebar-link {{ request()->is('deliveries*') ? 'active' : '' }}">
                <i class="fa-solid fa-truck"></i>
                <span>Deliveries</span>
                @if(!empty($sidebarData['counters']['activeDeliveries']) && $sidebarData['counters']['activeDeliveries'] > 0)
                    <span class="nav-badge emerald">{{ $sidebarData['counters']['activeDeliveries'] }}</span>
                @endif
            </a>
        @endif

    </nav>

    <div class="sidebar-bottom">

        <a href="{{ url('/settings') }}" class="sidebar-link">
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
        </a>

        <div class="user-profile">

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ match(auth()->user()->role) {
                    'admin' => 'Platform Admin',
                    'organization' => 'Food Donor',
                    'ngo' => 'NGO Partner',
                    default => 'Account'
                } }}</small>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-btn" title="Logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>

        </div>

    </div>

</aside>

<style>
    .sidebar {
        width: 299px;
        background: var(--sidebar);
        color: #d5e5dc;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        display: flex;
        flex-direction: column;
        z-index: 100;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 24px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .brand-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #f4b75c;
        color: var(--primary-dark);
        display: grid;
        place-items: center;
        font-size: 21px;
    }

    .brand h2 {
        margin: 0;
        font-size: 23px;
        color: white;
    }

    .brand span {
        font-size: 10px;
        letter-spacing: 1px;
        color: #b9d2c4;
    }

    .organisation-card {
        margin: 16px 13px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        min-width: 0;
    }

    .org-avatar {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        background: #eadfae;
        color: #174a37;
        border-radius: 11px;
        display: grid;
        place-items: center;
        font-size: 15px;
        font-weight: 700;
    }

    .org-details {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .org-label {
        color: #b8d2c4;
        font-size: 11px;
    }

    .org-details strong {
        color: white;
        font-size: 14px;
        line-height: 1.4;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .org-dropdown {
        flex-shrink: 0;
        position: relative;
    }

    .org-dropdown select {
        width: 28px;
        height: 32px;
        appearance: none;
        background: transparent;
        border: none;
        color: transparent;
        cursor: pointer;
        outline: none;
    }

    .org-dropdown select option {
        background: #174a37;
        color: white;
    }

    .org-dropdown i {
        position: absolute;
        right: 8px;
        top: 10px;
        color: #d0e2d7;
        font-size: 11px;
        pointer-events: none;
    }

    .org-dropdown select:focus {
        outline: none;
        box-shadow: none;
    }

    .sidebar-label {
        font-size: 11px;
        letter-spacing: 1px;
        color: #8daea0;
        padding: 8px 24px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 0 9px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 15px 16px;
        border-radius: 10px;
        text-decoration: none;
        color: #c4d9ce;
        font-size: 14px;
        transition: 0.2s;
    }

    .sidebar-link i {
        width: 22px;
        font-size: 18px;
    }

    .sidebar-link:hover {
        background: rgba(255, 255, 255, 0.08);
        color: white;
    }

    .sidebar-link.active {
        background: #28684f;
        color: white;
        border-left: 4px solid #f4b75c;
        padding-left: 12px;
    }

    .nav-badge {
        margin-left: auto;
        padding: 2px 7px;
        font-size: 11px;
        font-weight: 700;
        border-radius: 9999px;
        line-height: 1.2;
    }

    .nav-badge.amber {
        background: #f4a340;
        color: #103d2e;
    }

    .nav-badge.emerald {
        background: #2ebd85;
        color: #103d2e;
    }

    .sidebar-bottom {
        margin-top: auto;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding: 12px 9px;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 8px;
    }

    .user-avatar {
        background: #f4c77f;
        color: var(--primary-dark);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 12px;
        font-weight: 700;
    }

    .user-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .user-info strong {
        color: white;
        font-size: 13px;
    }

    .user-info small {
        font-size: 11px;
        color: #9bbca9;
    }

    .logout-btn {
        background: transparent;
        border: none;
        color: #c4d9ce;
        cursor: pointer;
        padding: 8px;
    }

    @media (max-width: 900px) {
        .sidebar {
            display: none;
        }
    }

    .org-switcher {
        max-width: 105px;
        background: transparent;
        color: white;
        border: none;
        outline: none;
        cursor: pointer;
        font-size: 12px;
    }

    .org-switcher option {
        background: #103d2e;
        color: white;
    }
</style>