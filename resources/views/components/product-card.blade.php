@props(['product'])

<div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-gray-200 hover:shadow-xl transition-all duration-300">

    {{-- Badge --}}
    @if($product['badge'])
    <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full
        {{ $product['badge'] === 'Sale'    ? 'bg-red-100 text-red-600' :
           ($product['badge'] === 'New'    ? 'bg-brand-100 text-brand-700' :
                                            'bg-gray-900 text-white') }}">
        {{ $product['badge'] }}
    </span>
    @endif

    {{-- Wishlist Button --}}
    <button class="absolute top-3 right-3 z-10 w-8 h-8 rounded-full bg-white/80 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 hover:bg-white hover:scale-110 shadow-sm">
        <svg class="w-4 h-4 text-gray-400 hover:text-red-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
    </button>

    {{-- Product Image --}}
    <a href="{{ route('shop') }}" class="block aspect-square overflow-hidden bg-gray-50">
        <img src="{{ $product['image'] }}"
             alt="{{ $product['name'] }}"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
             loading="lazy">
    </a>

    {{-- Card Body --}}
    <div class="p-4">

        {{-- Star Rating --}}
        <div class="flex items-center gap-1.5 mb-2">
            <div class="flex gap-0.5">
                @for($i = 1; $i <= 5; $i++)
                <svg class="w-3 h-3 {{ $i <= $product['rating'] ? 'text-amber-400' : 'text-gray-200' }}"
                     fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                @endfor
            </div>
            <span class="text-[11px] text-gray-400">({{ $product['reviews'] }})</span>
        </div>

        {{-- Name --}}
        <h3 class="text-sm font-semibold text-gray-900 mb-1 leading-snug group-hover:text-brand-600 transition-colors duration-200">
            <a href="{{ route('shop') }}">{{ $product['name'] }}</a>
        </h3>

        {{-- Price --}}
        <div class="flex items-center gap-2 mb-4">
            <span class="text-base font-bold text-gray-900">${{ number_format($product['price'], 2) }}</span>
            @if($product['original_price'])
            <span class="text-sm text-gray-400 line-through">${{ number_format($product['original_price'], 2) }}</span>
            @endif
        </div>

        {{-- Add to Cart --}}
        <form action="{{ route('cart.add', $product['id']) }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full bg-gray-900 hover:bg-brand-600 text-white text-sm font-semibold py-2.5 px-4 rounded-xl
                           flex items-center justify-center gap-2 transition-all duration-200 hover:shadow-md active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                Add to Cart
            </button>
        </form>
    </div>
</div>
