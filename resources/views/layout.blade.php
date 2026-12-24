@props([
    'header' => '',
    'wrapper' => '',
    'title' => '',
    'action' => '',
    'breadcrumb' => '',
    'footer' => '',
    'meta' => '',
    'styles' => '',
    'scripts' => '',
    'noscript' => '',
    'menu' => '',
    'routes' => [],
])
@use('Step2dev\LazyMenu\Facades\Menu')
<x-lazy-base-layout
    :title="$title"
    :meta="$meta"
    :styles="$styles"
    :scripts="$scripts"
    :noscript="$noscript"
>
    <div
        x-data="{
            desktopCompact: localStorage.getItem('lazy-admin-sidebar-compact') === '1',
            desktop: window.matchMedia('(min-width: 48rem)').matches,
            get sidebarCompact() {
                return this.desktop && this.desktopCompact;
            },
            syncViewport() {
                this.desktop = window.matchMedia('(min-width: 48rem)').matches;
                if (this.desktop) this.closeMobileSidebar();
            },
            toggleSidebar() {
                if (! this.desktop) {
                    this.$refs.mobileNavigation?.click();

                    return;
                }

                this.desktopCompact = ! this.desktopCompact;
                localStorage.setItem('lazy-admin-sidebar-compact', this.desktopCompact ? '1' : '0');
            },
            closeMobileSidebar() {
                if (this.$refs.mobileNavigation) this.$refs.mobileNavigation.checked = false;
            }
        }"
        @resize.window="syncViewport()"
        x-on:livewire:navigating.window="closeMobileSidebar()"
        @pageshow.window="closeMobileSidebar()"
        @lazy-sidebar-toggle.window="toggleSidebar()"
        class="contents"
        data-lazy-admin-shell
        style="
            --lazy-admin-header-height: {{ config('lazy.admin.layout.header_height', '4rem') }};
            --lazy-admin-page-heading-height: 0px;
            --lazy-admin-content-sticky-offset: calc(var(--lazy-admin-header-height) + var(--lazy-admin-page-heading-height));
        "
    >
    <input
        id="lazy-admin-mobile-navigation"
        x-ref="mobileNavigation"
        type="checkbox"
        autocomplete="off"
        class="peer sr-only md:hidden"
        aria-label="{{ __('Toggle sidebar') }}"
        aria-controls="lazy-admin-sidebar"
    >
    @if($header)
        <header class="navbar bg-base-200">
            {{ $header }}
        </header>
    @else
        <x-lazy-header/>
    @endif
    <div class="content flex min-h-0 flex-1 flex-col max-md:peer-checked:[&>[data-lazy-admin-backdrop]]:block max-md:peer-checked:[&>[data-lazy-admin-sidebar]]:block md:flex-row">
        <label
            for="lazy-admin-mobile-navigation"
            data-lazy-admin-backdrop
            class="fixed inset-x-0 bottom-0 top-[var(--lazy-admin-header-height)] z-40 hidden bg-black/40 backdrop-blur-[1px] md:hidden"
            aria-hidden="true"
        ></label>
        <aside
            id="lazy-admin-sidebar"
            data-lazy-admin-sidebar
            class="sidebar-menu fixed hidden bottom-0 left-0 top-[var(--lazy-admin-header-height)] z-50 w-[min(20rem,85vw)] overflow-y-auto overscroll-contain border-r border-base-300 bg-base-200 py-3 shadow-2xl md:sticky md:top-16 md:bottom-auto md:z-auto md:block md:h-[calc(100vh-4rem)] md:w-auto md:shrink-0 md:overflow-y-auto md:border-b-0 md:border-r md:shadow-none"
            :class="sidebarCompact ? 'md:w-20' : 'md:w-64'"
            aria-label="Sidebar"
            @keydown.escape.window="closeMobileSidebar()"
            @click.capture="$event.target.closest('a[href]') && closeMobileSidebar()">
            <div class="sticky top-0 z-10 flex justify-end border-b border-base-300 bg-base-200 px-3 pb-2 md:hidden">
                <label for="lazy-admin-mobile-navigation" class="btn btn-ghost btn-circle cursor-pointer" role="button" tabindex="0" aria-label="{{ __('Close navigation') }}" @keydown.enter.prevent="closeMobileSidebar()" @keydown.space.prevent="closeMobileSidebar()">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </label>
            </div>
            @if($menu)
                {{ $menu }}
            @else
                {!! Menu::render() !!}
            @endif
        </aside>
        <div class="min-h-full min-w-0 flex-1 bg-base-100 transition-all">
            <!-- Page Heading -->
            @if (! $header)
                <div
                    class="sticky z-30 border-b border-base-300 bg-base-100/95 shadow-sm backdrop-blur supports-[backdrop-filter]:bg-base-100/90"
                    style="top: var(--lazy-admin-header-height);"
                    x-init="
                        const shell = $el.closest('[data-lazy-admin-shell]');
                        const syncHeight = () => shell?.style.setProperty('--lazy-admin-page-heading-height', $el.offsetHeight + 'px');
                        syncHeight();
                        const observer = new ResizeObserver(syncHeight);
                        observer.observe($el);
                    "
                >
                    <div class="mx-auto grid grid-cols-3 content-center gap-4 px-4 py-4 sm:px-6 lg:px-8">
                        <div class="min-w-0 col-span-3 lg:col-span-2">
                            <h2 class="text-xl font-semibold leading-tight">
                                {{ $title ?: __(Route::currentRouteName()) }}
                            </h2>
                            <div data-lazy-admin-page-description></div>
                            @if($breadcrumb)
                                {{ $breadcrumb }}
                            @else
                                @include('lazy::breadcrumb-trail')
                            @endif
                        </div>
                        <div class="col-span-3 flex flex-wrap items-center justify-start gap-2 lg:col-span-1 lg:justify-end">
                            <div data-lazy-admin-page-actions class="flex flex-wrap items-center justify-end gap-2"></div>
                            <x-lazy-join>
                                @if($action)
                                    {{ $action }}
                                @endif

                                @if($routes['create'])
                                    <x-lazy-btn
                                        :href="$routes['create']['url']"
                                        outline accent sm :label="__('lazy.btn.create')" sm/>
                                @endif
                                @if($routes['show'])
                                    <x-lazy-btn
                                        :href="$routes['show']['url']"
                                        outline info sm :label="__('lazy.btn.show')" sm
                                        target="{{ $routes['show']['target'] }}"/>
                                @endif
                                @if($routes['edit'])
                                    <x-lazy-btn
                                        :href="$routes['edit']['url']"
                                        outline info sm :label="__('lazy.btn.edit')" sm/>
                                @endif
                                @if($routes['destroy'])
                                    <x-lazy-btn-delete
                                        :href="$routes['destroy']['url']"
                                        :label="__('lazy.btn.delete')"
                                    />
                                @endif
                                @if (str(Route::currentRouteName())->contains(['index', 'show', 'edit', 'create']))
                                    <x-lazy-btn-back/>
                                @endif
                            </x-lazy-join>
                        </div>
                    </div>
                </div>
            @else
                {!! $header !!}
            @endif
            <!-- Page Heading -->
            <!-- Page Content -->
            <main class="mx-auto min-h-full px-4 py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
            <!-- Page Content -->
        </div>
    </div>
    @if($footer)
        <footer
            class="footer sm:footer-horizontal bg-base-200 items-center p-4">
            {{ $footer }}
        </footer>
    @else
        <x-lazy-footer/>
    @endif
    </div>
</x-lazy-base-layout>
