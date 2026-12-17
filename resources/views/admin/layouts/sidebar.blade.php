@php
    use Illuminate\Support\Facades\Route;
@endphp
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo mb-2">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
            @php
                $lightLogo = setting('logo') ?: setting('logo_light') ?: null;
                $darkLogo = setting('logo_dark') ?: setting('dark_logo') ?: $lightLogo;
                $logoUrl = function ($path) {
                    if (!$path) return null;
                    return str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/') ? $path : asset($path);
                };
            @endphp
            @if ($lightLogo || $darkLogo)
                <img src="{{ $logoUrl($darkLogo ?: $lightLogo) }}" class="img-fluid light-logo img-logo" alt="{{ appName() }}" style="background:transparent;" />
                <img src="{{ $logoUrl($lightLogo ?: $darkLogo) }}" class="img-fluid dark-logo img-logo" alt="{{ appName() }}" style="background:transparent;" />
            @elseif (isset(setting()->black_logo) && !empty(setting()->black_logo))
                <img src="{{ asset('admin/assets/settings') }}/{{ setting()->black_logo }}" class="img-fluid dark-logo img-logo" alt="{{ setting()->black_name ?? appName() }}" />
                <img src="{{ asset('admin/assets/settings') }}/{{ setting()->white_logo }}" class="img-fluid light-logo img-logo" alt="{{ setting()->white_name ?? appName() }}" />
            @else
                <img src="{{ asset('admin/assets/img/branding/logo.png') }}" class="img-fluid light-logo img-logo" alt="{{ appName() }}" />
                <img src="{{ asset('admin/assets/img/branding/logo.png') }}" class="img-fluid dark-logo img-logo" alt="{{ appName() }}" />
            @endif
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1 my-1">
        {{-- 1. MAIN MENU --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Main Menu</span>
        </li>
        <li class="menu-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-smart-home"></i>
                <div>Dashboard</div>
            </a>
        </li>

        {{-- 2. STORE MANAGEMENT --}}
        @canany(['products.view', 'categories.view', 'orders.view', 'customers.view', 'inventory.view'])
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Store Management</span>
            </li>

            @can('products.view')
                <li class="menu-item {{ Route::is('admin.products.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.products.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Products</div>
                    </a>
                </li>
            @endcan

            @can('inventory.view')
                @php $lowStockCount = \App\Models\Product::where('is_active', true)->where('stock', '<=', 5)->count(); @endphp
                <li class="menu-item {{ Route::is('admin.inventory.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.inventory.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-package"></i>
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <span>Low Stock</span>
                            @if($lowStockCount > 0)
                                <span class="badge bg-warning rounded-pill ms-2">{{ $lowStockCount }}</span>
                            @endif
                        </div>
                    </a>
                </li>
            @endcan

            @can('categories.view')
                <li class="menu-item {{ Route::is('admin.categories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.categories.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-category-2"></i>
                        <div>Categories</div>
                    </a>
                </li>
            @endcan

            @can('orders.view')
                <li class="menu-item {{ Route::is('admin.orders.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.orders.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                        <div>Orders</div>
                    </a>
                </li>
            @endcan

            @can('payments.view')
                <li class="menu-item {{ Route::is('admin.payments.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.payments.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-credit-card"></i>
                        <div>Payments</div>
                    </a>
                </li>
            @endcan

            @can('customers.view')
                <li class="menu-item {{ Route::is('admin.customers.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.customers.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-users"></i>
                        <div>Customers</div>
                    </a>
                </li>
            @endcan

            @can('customers.view')
                <li class="menu-item {{ Route::is('admin.customer-cards.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.customer-cards.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-id-badge-2"></i>
                        <div>Customer Cards</div>
                    </a>
                </li>
            @endcan
        @endcanany

        {{-- 3. MARKETING & CONTENT --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Marketing &amp; Content</span>
        </li>

        @can('coupons.view')
            <li class="menu-item {{ Route::is('admin.coupons.*') ? 'active' : '' }}">
                <a href="{{ route('admin.coupons.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-ticket"></i>
                    <div>Coupons</div>
                </a>
            </li>
        @endcan

        @can('shipping_methods.view')
            <li class="menu-item {{ Route::is('admin.shipping-methods.*') ? 'active' : '' }}">
                <a href="{{ route('admin.shipping-methods.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-truck-delivery"></i>
                    <div>Shipping Methods</div>
                </a>
            </li>
        @endcan

        @can('settings.manage')
            <li class="menu-item {{ Route::is('admin.banners.*') ? 'active' : '' }}">
                <a href="{{ route('admin.banners.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-photo"></i>
                    <div>Banners</div>
                </a>
            </li>

            <li class="menu-item {{ Route::is('admin.homepage-sections.*') ? 'active' : '' }}">
                <a href="{{ route('admin.homepage-sections.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-layout-grid"></i>
                    <div>Homepage CMS</div>
                </a>
            </li>

            <li class="menu-item {{ Route::is('admin.pages.*') ? 'active' : '' }}">
                <a href="{{ route('admin.pages.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-file-text"></i>
                    <div>Website Pages</div>
                </a>
            </li>
        @endcan

        @can('testimonials.view')
            <li class="menu-item {{ Route::is('admin.testimonials.*') ? 'active' : '' }}">
                <a href="{{ route('admin.testimonials.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-star"></i>
                    <div>Testimonials</div>
                </a>
            </li>
        @endcan

        @can('reviews.view')
            @php
                $pendingReviewsCount = \App\Models\Review::where('is_approved', false)->count();
            @endphp
            <li class="menu-item {{ Route::is('admin.reviews.*') ? 'active' : '' }}">
                <a href="{{ route('admin.reviews.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-stars"></i>
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <span>Reviews</span>
                        @if($pendingReviewsCount > 0)
                            <span class="badge bg-danger rounded-pill ms-2">{{ $pendingReviewsCount }}</span>
                        @endif
                    </div>
                </a>
            </li>
        @endcan

        <li class="menu-item {{ Route::is('admin.notifications.*') ? 'active' : '' }}">
            <a href="{{ route('admin.notifications.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-bell"></i>
                <div>Notifications</div>
            </a>
        </li>

        @can('settings.manage')
            <li class="menu-item {{ Route::is('admin.newsletter-subscribers.*') ? 'active' : '' }}">
                <a href="{{ route('admin.newsletter-subscribers.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-mail"></i>
                    <div>Newsletter Subscribers</div>
                </a>
            </li>
        @endcan

        @can('contact_messages.view')
            @php $pendingContactCount = \App\Models\ContactMessage::where('status', 'new')->count(); @endphp
            <li class="menu-item {{ Route::is('admin.contact-messages.*') ? 'active' : '' }}">
                <a href="{{ route('admin.contact-messages.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-message-2"></i>
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <span>Contact Messages</span>
                        @if($pendingContactCount > 0)
                            <span class="badge bg-danger rounded-pill ms-2">{{ $pendingContactCount }}</span>
                        @endif
                    </div>
                </a>
            </li>
        @endcan

        @can('faqs.view')
            <li class="menu-item {{ Route::is('admin.faqs.*') ? 'active' : '' }}">
                <a href="{{ route('admin.faqs.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-help"></i>
                    <div>FAQs</div>
                </a>
            </li>
        @endcan

        {{-- 4. ANALYTICS & REPORTS --}}
        @canany(['reports.view', 'activity_logs.view'])
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Analytics &amp; Reports</span>
            </li>

            @can('reports.view')
                <li class="menu-item {{ Route::is('admin.reports.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                        <div>Reports</div>
                    </a>
                </li>
            @endcan

            @can('activity_logs.view')
                <li class="menu-item {{ Route::is('admin.activity-logs.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.activity-logs.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-history"></i>
                        <div>Activity Logs</div>
                    </a>
                </li>
            @endcan
        @endcanany

        {{-- 5. SYSTEM & SETTINGS --}}
        @canany(['users.manage', 'roles.manage', 'settings.manage'])
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">System &amp; Settings</span>
            </li>

            @canany(['users.manage', 'roles.manage'])
                <li class="menu-item {{ Route::is('admin.users.*') || Route::is('admin.roles.*') || Route::is('admin.permissions.*') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons ti ti-shield-lock"></i>
                        <div>Users &amp; Access</div>
                    </a>
                    <ul class="menu-sub">
                        @can('users.manage')
                            <li class="menu-item {{ Route::is('admin.users.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.users.index') }}" class="menu-link">
                                    <div>Users</div>
                                </a>
                            </li>
                        @endcan
                        @can('roles.manage')
                            <li class="menu-item {{ Route::is('admin.roles.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.roles.index') }}" class="menu-link">
                                    <div>Roles</div>
                                </a>
                            </li>
                            <li class="menu-item {{ Route::is('admin.permissions.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.permissions.index') }}" class="menu-link">
                                    <div>Permissions</div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @can('settings.manage')
                <li class="menu-item {{ Route::is('admin.settings.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.settings.edit') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-settings"></i>
                        <div>Website Settings</div>
                    </a>
                </li>
            @endcan
        @endcanany

        {{-- 6. EXTERNAL --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">External</span>
        </li>
        <li class="menu-item">
            <a href="{{ route('home') }}" class="menu-link" target="_blank" rel="noopener">
                <i class="menu-icon tf-icons ti ti-external-link"></i>
                <div>View Website</div>
            </a>
        </li>
    </ul>
</aside>
