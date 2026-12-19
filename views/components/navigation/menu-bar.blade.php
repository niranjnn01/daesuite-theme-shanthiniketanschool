<!-- Desktop Navigation -->
<nav class="hidden md:block">
    <ul class="flex space-x-2 text-base font-medium text-foreground">

        <li>
            <a href="/"
               class="block rounded-md px-3 py-2 transition-colors hover:bg-secondary hover:text-secondary-foreground">
                Home
            </a>
        </li>

        <li x-data="{ open: false }" 
            class="relative"
            @mouseenter="if (window.matchMedia('(min-width: 768px)').matches) open = true"
            @mouseleave="if (window.matchMedia('(min-width: 768px)').matches) open = false"
            @keydown.escape="open = false"
        >

            <button
                @click="open = !open"
                class="flex items-center gap-2 rounded-md px-3 py-2 font-medium text-foreground transition-colors hover:bg-secondary hover:text-secondary-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                :aria-expanded="open"
            >
                About

                <svg
                    class="h-4 w-4 transition-transform"
                    :class="{ 'rotate-180': open }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m19 9-7 7-7-7"/>
                </svg>

            </button>

            <x-navigation.dropdown-menu
                :items="[
                    ['label' => 'Our History and Philosophy', 'url' => '/history-and-philosophy'],
                    ['label' => 'Our Team', 'url' => '/our-team'],
                    ['label' => 'Meet our Founder', 'url' => '/founder'],
                ]"
            />

        </li>


        {{-- <li>
            <a href="/news"
               class="block rounded-md px-3 py-2 transition-colors hover:bg-secondary hover:text-secondary-foreground">
                News
            </a>
        </li> --}}

        <li>
            <a href="/gallery"
               class="block rounded-md px-3 py-2 transition-colors hover:bg-secondary hover:text-secondary-foreground">
                Gallery
            </a>
        </li>






        <li x-data="{ open: false }" 
            class="relative"
            @mouseenter="if (window.matchMedia('(min-width: 768px)').matches) open = true"
            @mouseleave="if (window.matchMedia('(min-width: 768px)').matches) open = false"
            @keydown.escape="open = false"
        >

            <button
                @click="open = !open"
                class="flex items-center gap-2 rounded-md px-3 py-2 font-medium text-foreground transition-colors hover:bg-secondary hover:text-secondary-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                :aria-expanded="open"
            >
                CBSE

                <svg
                    class="h-4 w-4 transition-transform"
                    :class="{ 'rotate-180': open }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m19 9-7 7-7-7"/>
                </svg>

            </button>

            <x-navigation.dropdown-menu
                :items="[
                    ['label' => 'Mandatory Disclosure', 'url' => '/mandatory-disclosure'],
                    ['label' => 'Transfer Certificate', 'url' => '/transfer-certificate'],
                ]"
            />

        </li>





{{-- 

        <li>
            <a href="/cbse"
               class="block rounded-md px-3 py-2 transition-colors hover:bg-secondary hover:text-secondary-foreground">
                CBSE
            </a>
        </li>

        <li>
            <a href="/mandatory-disclosure"
               class="block rounded-md px-3 py-2 transition-colors hover:bg-secondary hover:text-secondary-foreground">
                Mandatory Disclosure
            </a>
        </li> --}}

        <li>
            <a href="/contact"
               class="block rounded-md px-3 py-2 transition-colors hover:bg-secondary hover:text-secondary-foreground">
                Contact
            </a>
        </li>

    </ul>
</nav>

<!-- Mobile Hamburger Button -->
<button
    @click="mobileMenuOpen = !mobileMenuOpen"
    class="z-[60] cursor-pointer rounded-md p-2 text-foreground transition-colors hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary md:hidden"
    aria-label="Toggle menu"
>
    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
    </svg>

    <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
    </svg>
</button>