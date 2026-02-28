<x-layout>

    @include('partials._hero')
    @include('partials._search')
    <div class="lg:grid lg:grid-cols-2 gap-4 space-y-4 
    md:space-y-0 mx-4">

        @unless(count($listings) == 0)

        @foreach($listings as $listing)
        <x-listing-card :listing="$listing" />
        @endforeach
        @else

        <div class="col-span-full flex flex-col items-center justify-center min-h-[400px] w-full mt-1500">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-24 h-24 mb-6 bg-gray-100 rounded-full">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                        </path>
                    </svg>
                </div>
                <h2 class="text-4xl font-extralight tracking-tight text-gray-500 font-sans">
                    We don't have any <span class="font-bold text-laravel">Jobs</span>..</h2>
                <div class="mt-8 h-1 w-1000000 bg-laravel/20 mx-auto rounded-full"></div>
            </div>
        </div>

        @endunless

    </div>
    <div class="mt-6 p-4">
        {{$listings->links()}}
    </div>

</x-layout>
