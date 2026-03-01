<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Overview')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>

                @canany(['products.viewAny', 'categories.viewAny', 'suppliers.viewAny', 'inventory.adjust'])
                <flux:sidebar.group :heading="__('Inventory')" class="grid">
                    @can('products.viewAny')
                    <flux:sidebar.item icon="cube" :href="route('inventory.products')" :current="request()->routeIs('inventory.products*')" wire:navigate>
                        {{ __('Products') }}
                    </flux:sidebar.item>
                    @endcan
                    @can('categories.viewAny')
                    <flux:sidebar.item icon="tag" :href="route('inventory.categories')" :current="request()->routeIs('inventory.categories')" wire:navigate>
                        {{ __('Categories') }}
                    </flux:sidebar.item>
                    @endcan
                    @can('suppliers.viewAny')
                    <flux:sidebar.item icon="truck" :href="route('inventory.suppliers')" :current="request()->routeIs('inventory.suppliers')" wire:navigate>
                        {{ __('Suppliers') }}
                    </flux:sidebar.item>
                    @endcan
                    @can('inventory.adjust')
                    <flux:sidebar.item icon="adjustments-horizontal" :href="route('inventory.stock-adjustment')" :current="request()->routeIs('inventory.stock-adjustment')" wire:navigate>
                        {{ __('Stock Adjustment') }}
                    </flux:sidebar.item>
                    @endcan
                </flux:sidebar.group>
                @endcanany

                @can('purchase-orders.viewAny')
                <flux:sidebar.group :heading="__('Purchasing')" class="grid">
                    <flux:sidebar.item icon="clipboard-document-list" :href="route('purchasing.orders')" :current="request()->routeIs('purchasing.orders*')" wire:navigate>
                        {{ __('Purchase Orders') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                @endcan

                @canany(['sales.create', 'sales.viewAny'])
                <flux:sidebar.group :heading="__('Sales')" class="grid">
                    @can('sales.create')
                    <flux:sidebar.item icon="shopping-cart" :href="route('sales.pos')" :current="request()->routeIs('sales.pos')" wire:navigate>
                        {{ __('POS / New Sale') }}
                    </flux:sidebar.item>
                    @endcan
                    @can('sales.viewAny')
                    <flux:sidebar.item icon="receipt-percent" :href="route('sales.index')" :current="request()->routeIs('sales.index') || request()->routeIs('sales.show')" wire:navigate>
                        {{ __('Sales History') }}
                    </flux:sidebar.item>
                    @endcan
                </flux:sidebar.group>
                @endcanany

                @can('reports.view')
                <flux:sidebar.group :heading="__('Reports')" class="grid">
                    <flux:sidebar.item icon="chart-bar" :href="route('reports.sales')" :current="request()->routeIs('reports.sales')" wire:navigate>
                        {{ __('Sales Report') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="archive-box" :href="route('reports.inventory')" :current="request()->routeIs('reports.inventory')" wire:navigate>
                        {{ __('Inventory Report') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                @endcan

                @can('users.viewAny')
                <flux:sidebar.group :heading="__('Administration')" class="grid">
                    <flux:sidebar.item icon="users" :href="route('admin.users')" :current="request()->routeIs('admin.users')" wire:navigate>
                        {{ __('Users') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                @endcan
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>


        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
