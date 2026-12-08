@php
    $user = auth()->user();

    $canViewProducts = \App\Support\Permissions::canAny($user, \App\Support\Permissions::products());
    $canViewInventory = \App\Support\Permissions::canAny($user, [\App\Support\Permissions::VIEW_PRODUCTS]);
    $canViewCategories = \App\Support\Permissions::canAny($user, \App\Support\Permissions::categories());
    $canViewBrands = \App\Support\Permissions::canAny($user, \App\Support\Permissions::brands());
    $canViewTags = \App\Support\Permissions::canAny($user, \App\Support\Permissions::tags());
    $canViewOrders = \App\Support\Permissions::canAny($user, \App\Support\Permissions::orders());
    $canViewRoles = \App\Support\Permissions::canAny($user, \App\Support\Permissions::roles());
    $canViewPermissions = \App\Support\Permissions::canAny($user, \App\Support\Permissions::permissions());
    $canViewUsers = \App\Support\Permissions::canAny($user, \App\Support\Permissions::users());

    $catalog = array_values(array_filter([
        $canViewProducts ? ['label' => 'Products', 'route' => 'products.index', 'active' => request()->routeIs('products.*')] : null,
        $canViewInventory ? ['label' => 'Inventory', 'route' => 'admin.inventory.index', 'active' => request()->routeIs('admin.inventory.*')] : null,
        $canViewCategories ? ['label' => 'Categories', 'route' => 'categories.index', 'active' => request()->routeIs('categories.*')] : null,
        $canViewBrands ? ['label' => 'Brands', 'route' => 'brands.index', 'active' => request()->routeIs('brands.*')] : null,
        $canViewTags ? ['label' => 'Tags', 'route' => 'tags.index', 'active' => request()->routeIs('tags.*')] : null,
    ]));

    $sales = $canViewOrders
        ? [['label' => 'Manage Orders', 'route' => 'admin.orders.index', 'active' => request()->routeIs('admin.orders.*')]]
        : [];

    $access = array_values(array_filter([
        $canViewRoles ? ['label' => 'Roles', 'route' => 'roles.index', 'active' => request()->routeIs('roles.*')] : null,
        $canViewPermissions ? ['label' => 'Permissions', 'route' => 'permissions.index', 'active' => request()->routeIs('permissions.*')] : null,
        $canViewUsers ? ['label' => 'Users', 'route' => 'users.index', 'active' => request()->routeIs('users.*')] : null,
    ]));

    $groups = array_values(array_filter([
        $catalog ? ['title' => 'Catalog', 'items' => $catalog] : null,
        $sales ? ['title' => 'Sales', 'items' => $sales] : null,
        $access ? ['title' => 'Access', 'items' => $access] : null,
    ]));
@endphp

@if (! empty($groups))
    <aside x-data="{ open: false }" class="shrink-0 lg:sticky lg:top-24 lg:w-60 lg:self-start">
        {{-- Mobile trigger --}}
        <button type="button" @click="open = !open"
                class="mb-3 flex w-full items-center justify-between rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm font-semibold text-stone-700 shadow-sm transition-colors hover:text-emerald-700 lg:hidden">
            <span class="flex items-center gap-2">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                Manage
            </span>
            <svg class="h-4 w-4 transition-transform" :class="open && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
        </button>

        {{-- Sidebar panel --}}
        <div class="lg:block" :class="{ 'hidden': !open }">
            <nav class="card space-y-4 p-3" aria-label="Manage navigation">
                <a href="{{ route('dashboard') }}"
                   @class([
                       'flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold transition-colors',
                       'bg-emerald-50 text-emerald-800' => request()->routeIs('dashboard'),
                       'text-stone-700 hover:bg-stone-100' => ! request()->routeIs('dashboard'),
                   ])>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
                    Dashboard
                </a>

                @foreach ($groups as $group)
                    <div>
                        <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wide text-stone-400">{{ $group['title'] }}</p>
                        <div class="space-y-0.5">
                            @foreach ($group['items'] as $item)
                                <a href="{{ route($item['route']) }}"
                                   @if ($item['active']) aria-current="page" @endif
                                   @class([
                                       'block rounded-xl px-3 py-2 text-sm transition-colors',
                                       'bg-emerald-50 font-semibold text-emerald-800' => $item['active'],
                                       'text-stone-600 hover:bg-stone-100 hover:text-stone-900' => ! $item['active'],
                                   ])>
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
        </div>
    </aside>
@endif
