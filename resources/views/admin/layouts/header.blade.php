<nav class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar" >
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
        <i class="ti ti-menu-2 ti-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- Notifications -->
                @php
                    $adminUnreadCount = auth()->user()?->unreadNotifications()->count() ?? 0;
                    $adminNotifications = auth()->user()?->notifications()->latest()->take(6)->get() ?? collect();
                @endphp
                <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-2 me-xl-1">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="ti ti-bell ti-md"></i>
                        @if($adminUnreadCount > 0)
                            <span class="badge bg-danger rounded-pill badge-notifications">{{ $adminUnreadCount }}</span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end py-0" style="width: 340px;">
                        <li class="dropdown-menu-header border-bottom">
                            <div class="dropdown-header d-flex align-items-center py-3">
                                <h6 class="mb-0 me-auto">Notifications</h6>
                                @if($adminUnreadCount > 0)
                                    <form method="POST" action="{{ route('admin.notifications.readAll') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none">Mark all read</button>
                                    </form>
                                @endif
                            </div>
                        </li>
                        <li class="dropdown-notifications-list scrollable-container" style="max-height: 320px; overflow:auto;">
                            <ul class="list-group list-group-flush">
                                @forelse($adminNotifications as $notification)
                                    @php $data = $notification->data ?? []; @endphp
                                    <li class="list-group-item list-group-item-action dropdown-notifications-item {{ $notification->read_at ? '' : 'bg-label-light' }}">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar">
                                                    <span class="avatar-initial rounded-circle bg-label-primary"><i class="ti ti-shopping-cart"></i></span>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <a href="{{ route('admin.notifications.read', $notification->id) }}" class="d-block text-body" onclick="event.preventDefault(); document.getElementById('read-notif-{{ $notification->id }}').submit();">
                                                    <h6 class="mb-1 small">{{ $data['message'] ?? 'New notification' }}</h6>
                                                    <p class="mb-0 small text-muted">{{ $data['customer_name'] ?? '' }} @if(!empty($data['total'])) • PKR {{ number_format((float)$data['total']) }} @endif</p>
                                                    <small class="text-muted">{{ $notification->created_at?->diffForHumans() }}</small>
                                                </a>
                                                <form id="read-notif-{{ $notification->id }}" method="POST" action="{{ route('admin.notifications.read', $notification->id) }}" class="d-none">@csrf</form>
                                            </div>
                                            @if(!$notification->read_at)
                                                <div class="flex-shrink-0 dropdown-notifications-actions">
                                                    <span class="badge badge-dot bg-primary"></span>
                                                </div>
                                            @endif
                                        </div>
                                    </li>
                                @empty
                                    <li class="list-group-item text-center text-muted py-4 small">No notifications yet.</li>
                                @endforelse
                            </ul>
                        </li>
                        <li class="border-top">
                            <a href="{{ route('admin.notifications.index') }}" class="dropdown-item text-center py-2 small">View all notifications</a>
                        </li>
                    </ul>
                </li>
            <!--/ Notifications -->

            <!-- Style Switcher -->
                <li class="nav-item me-2 me-xl-0">
                    <a class="nav-link style-switcher-toggle hide-arrow" href="javascript:void(0);">
                        <i class="ti ti-md"></i>
                    </a>
                </li>
            <!--/ Style Switcher -->

            <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="{{ asset('admin/assets/img/avatars/1.png') }}" alt class="h-auto rounded-circle" />
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.users.edit', auth()->id()) }}">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="{{ asset('admin/assets/img/avatars/1.png') }}" alt class="h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">{{ auth()->user()->name ?? '-' }}</span>
                                        <small class="text-capitalize text-muted">{{ auth()->user()->getRoleNames()->first() ?? 'Admin' }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        @can('settings.manage')
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.settings.edit') }}">
                                <i class="ti ti-settings me-2 ti-sm"></i>
                                <span class="align-middle">Settings</span>
                            </a>
                        </li>
                        @endcan
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}" id="admin-logout-form">
                                @csrf
                                <a class="dropdown-item" href="javascript:void(0);" onclick="document.getElementById('admin-logout-form').submit();">
                                    <i class="ti ti-logout me-2 ti-sm"></i>
                                    <span class="align-middle">Log Out</span>
                                </a>
                            </form>
                        </li>
                    </ul>
                </li>
            <!--/ User -->
        </ul>
    </div>

    <!-- Search Small Screens -->
    <div class="navbar-search-wrapper search-input-wrapper d-none">
        <input type="text" class="form-control search-input container-xxl border-0" placeholder="Search..." aria-label="Search..."/>
        <i class="ti ti-x ti-sm search-toggler cursor-pointer"></i>
    </div>
</nav>
