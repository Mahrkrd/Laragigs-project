<x-layout>
@include('partials._search')

<a href="/" class="inline-block text-black ml-4 mb-4"
                ><i class="fa-solid fa-arrow-left"></i> Back
</a>
<div class="mx-4">
    <x-card class="p-10">
        <div
            class="flex flex-col items-center justify-center text-center"
        >
            <img
                class="w-48 mr-6 mb-6"
                src="{{ $listing->logo ? asset('storage/' . $listing->logo) : asset( 'images/no-image.png' ) }}"
                alt=""
            />
            <h3 class="text-2xl mb-2">{{ $listing->title }}</h3>
            <div class="text-xl font-bold mb-4">{{ $listing->company }}</div>
            <ul class="flex">
                     <li
                         class=" flex items-center justify-center bg-black text-white rounded-xl py-1 px-3 mr-2 text-xs"
                     >
                         <a href="#">Jobs for Every Skil</a>
                     </li>
                     <li
                         class="flex items-center justify-center bg-black text-white rounded-xl py-1 px-3 mr-2 text-xs"
                     >
                         <a href="#">Your Career Starts Here</a>
                     </li>
                     <li
                         class="flex items-center justify-center bg-black text-white rounded-xl py-1 px-3 mr-2 text-xs"
                     >
                         <a href="#">Local Jobs. Global Standards</a>
                     </li>
                     <li
                         class="flex items-center justify-center bg-black text-white rounded-xl py-1 px-3 mr-2 text-xs"
                     >
                         <a href="#">Work That Matters</a>
                     </li>
                 </ul>
            <div class="text-lg mt-4">
               <i class="fa-solid fa-location-dot"></i> {{ $listing->location }}
            </div>
            <br>
            <div class="border border-gray-200 w-full mb-6"></div>
            <div>
                <h3 class="text-3xl font-bold mb-4">
                    Job Description
                </h3>
                <div class="text-lg space-y-6">
                    <p>{{ $listing->description }}</p>
                    <a
                        href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $listing->email }}"
                        target="_blank"
                        class="block bg-laravel text-white mt-6 py-2 rounded-xl hover:opacity-80">
                        <i class="fa-solid fa-envelope"></i> Contact Employer
                    </a>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $listing->phone) }}"
                       class="block bg-black text-white py-2 rounded-xl hover:opacity-80">
                       <i class="fa-solid fa-phone"></i> Call
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $listing->phone) }}"
                       target="_blank"
                       class="block bg-green-600 text-white py-2 rounded-xl hover:opacity-80 mt-2">
                       <i class="fa-brands fa-whatsapp"></i> Call on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </x-card>
    {{-- <x-card class="mt-6 p-6 bg-white">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-700">
            Manage Listing
        </h3>

        <a
            href="/listings/{{ $listing->id }}/edit"
            class="inline-flex items-center gap-2
                   bg-red-500 text-white
                   px-5 py-2.5 rounded-lg font-medium
                   hover:bg-red-600
                   transition duration-200"
        >
            <i class="fa-solid fa-pen"></i>
            Edit
        </a>

        <form method="POST" action="/listings/{{ $listing->id }}">
            @csrf
            @method('DELETE')
            <button 
                type="submit"
                class="flex items-center gap-2 px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-400 transition">
                <i class="fa-solid fa-trash"></i>
                <span>Delete</span>
            </button>
        </form>

    </div>
    </x-card>  --}}
    
</div>
</x-layout>