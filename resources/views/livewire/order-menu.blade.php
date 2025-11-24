<div>
    @if ($message)
        <div class="mb-4 p-3 bg-yellow-200 text-yellow-800 rounded text-center font-semibold transition-opacity duration-500" 
             style="cursor: default;">
            {{ $message }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

        @forelse ($menus as $menu)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-5 text-center">

                @if ($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" class="w-full h-40 object-cover rounded-xl mb-4" alt="{{ $menu->name }}">
                @else
                    <img src="{{ asset('product.jpg') }}" class="w-full h-40 object-cover rounded-xl mb-4" alt="{{ $menu->name }}">
                @endif

                <h3 class="font-bold text-gray-800 text-lg">{{ $menu->name }}</h3>

                <div class="mt-2 text-red-600 font-bold">
                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                </div>

                <button wire:click="order({{ $menu->id }})"
                        @if(in_array($menu->id, $ordered)) disabled @endif
                        class="mt-4 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md font-semibold disabled:opacity-50 disabled:cursor-not-allowed transition">
                    {{ in_array($menu->id, $ordered) ? 'Added' : '+ Order' }}
                </button>
            </div>
        @empty
            <p class="text-center text-gray-600 col-span-4">Menu belum tersedia</p>
        @endforelse

    </div>
</div>
