<!-- shoppingCart -->
<div class="offcanvas offcanvas-end popup-style-1 popup-shopping-cart" id="shoppingCart">
    <div class="canvas-wrapper">
        <div class="popup-header">
            <span class="title">Shopping Cart</span>
            <span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas"></span>
        </div>
        <div class="wrap">
            <div class="tf-mini-cart-wrap">
                <div class="tf-mini-cart-main">
                    <div class="tf-mini-cart-sroll">
                        <div class="tf-mini-cart-items">
                            @if($cart && $cart->items->count())
                                @foreach ($cart->items as $item)
                                    @php
                                        $price = $item->product->price;
                                        $discount = $item->product->discount?->percent ?? 0;
                                        $unitPrice = $discount ? $price - ($price * $discount / 100) : $price;
                                    @endphp
                                    <div class="tf-mini-cart-item">
                                        <div class="tf-mini-cart-image">
                                            <img src="{{ asset('storage/' . ($item->product->images[0] ?? 'placeholder.jpg')) }}" alt="{{ $item->product->name }}">
                                        </div>
                                        <div class="tf-mini-cart-info">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <a href="{{ route('product.show', $item->product_id) }}" class="fw-medium link">{{ $item->product->name }}</a>
                                                <form action="{{ route('cart.item.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="icon icon-close btn p-0" aria-label="Hapus item"></button>
                                                </form>
                                            </div>
                                            <div class="price">
                                                Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                                @if($discount)
                                                    <small class="text-muted text-decoration-line-through ms-1">Rp {{ number_format($price, 0, ',', '.') }}</small>
                                                @endif
                                            </div>
                                            <div class="qty">Qty: {{ $item->quantity }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-5 text-muted">
                                    <i class="icon icon-cart d-block mb-2" style="font-size: 32px; opacity: 0.4;"></i>
                                    Keranjang belanja masih kosong
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @php
                    $total = ($cart?->items ?? collect())->sum(function ($item) {
                        $price = $item->product->price;
                        $discount = $item->product->discount?->percent ?? 0;
                        $unitPrice = $discount ? $price - ($price * $discount / 100) : $price;
                        return $unitPrice * $item->quantity;
                    });
                @endphp

                <div class="tf-mini-cart-bottom">
                    <div class="tf-mini-cart-bottom-wrap">
                        <div class="tf-cart-totals-discounts">
                            <div class="tf-cart-total text-xl fw-medium">Total:</div>
                            <div class="tf-totals-total-value text-xl fw-medium">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="tf-cart-tax text-sm opacity-8">
                            Konfirmasi pengiriman &amp; pembayaran dilakukan saat checkout.
                        </div>
                        <div class="tf-cart-checkbox">
                            <div class="tf-checkbox-wrapp">
                                <input type="checkbox" id="CartDrawer-Form_agree" name="agree_checkbox" checked>
                                <div><i class="icon-check"></i></div>
                            </div>
                            <label for="CartDrawer-Form_agree" class="text-sm">
                                Saya setuju dengan <a href="{{ route('terms') }}" class="fw-medium">syarat &amp; ketentuan</a>
                            </label>
                        </div>
                        <div class="tf-mini-cart-view-checkout">
                            <a href="{{ route('checkout') }}" class="tf-btn animate-btn d-inline-flex btn-web w-100 justify-content-center border-0">
                                <span>Checkout</span>
                            </a>
                            <a href="{{ route('product.index') }}" class="tf-btn btn-out-line-dark2 w-100 justify-content-center">
                                Lanjut Belanja
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /shoppingCart -->
