<article class="menu-card" data-category="{{ $food['category'] }}" data-searchable="{{ strtolower($food['name'].' '.$food['branch'].' '.$food['category'].' '.$food['tag']) }}">
    <div class="food-image-wrap">
        <img
            class="food-image"
            src="{{ $food['photo'] ?? $food['image'] }}"
            data-fallback-src="{{ $food['fallback_image'] ?? $food['image'] }}"
            alt="{{ $food['name'] }} from {{ $food['branch'] }}"
            loading="lazy"
            referrerpolicy="no-referrer"
        >
    </div>
    <div class="tag-row">
        <small>{{ $food['tag'] }}</small>
        <small>{{ $food['category'] }}</small>
    </div>
    <h3>{{ $food['name'] }}</h3>
    <p>{{ $food['branch'] }}</p>
    <strong>PHP{{ number_format($food['price'], 2) }}</strong>
    <button
        type="button"
        data-add-cart
        data-cart-id="{{ $food['id'] }}"
        data-cart-name="{{ $food['name'] }}"
        data-cart-branch="{{ $food['branch'] }}"
        data-cart-price="{{ $food['price'] }}"
        data-cart-image="{{ $food['photo'] ?? $food['image'] }}"
    >
        Add to Cart
    </button>
</article>
