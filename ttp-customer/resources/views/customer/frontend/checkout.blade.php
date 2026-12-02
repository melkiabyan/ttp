@extends('customer.frontend.master')

@section('title', 'Checkout — PT. Tri Tunggal Perdana')

@section('checkout')
<style>
    .custom-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        justify-content: center;
        align-items: center;
    }

    .custom-modal-content {
        position: relative;
        background-color: #fff;
        padding: 2rem;
        border-radius: 16px;
        width: 90%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        animation: fadeIn 0.3s ease-in-out;
    }

    .custom-modal-content h2 {
        font-size: 24px;
        font-weight: 700;
        color: #333;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
    }

    .custom-modal-content p {
        font-size: 14px;
        color: #555;
        margin-bottom: 1.5rem;
    }

    #whatsappBtn {
        background-color: #25D366;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }

    #whatsappBtn:hover {
        background-color: #1ebe5d;
    }

    #closeModal {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 20px;
        cursor: pointer;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
</style>

<div class="breadcrumb-sec">
    <div class="container">
        <div class="breadcrumb-wrap">
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">Checkout</div>
            </div>
        </div>
    </div>
</div>

<div class="flat-spacing-section-20">
    <div class="container">
        <form id="checkoutForm" class="row g-4">
            @csrf

            <!-- Kiri: Info Customer -->
            <div class="col-xl-8">
                <div class="tf-checkout-cart-main">
                    <div class="box-ip-checkout mb-4">
                        <div class="title text-lg fw-medium mb-3">Informasi Pemesan</div>

                        <fieldset class="tf-field mb-3">
                            <input class="form-control" id="customer_name" name="customer_name" type="text" placeholder="Nama Lengkap" required>
                        </fieldset>
                        <fieldset class="tf-field mb-3">
                            <input class="form-control" id="address" name="address" type="text" placeholder="Alamat Lengkap Pengiriman" required>
                        </fieldset>
                        <fieldset class="tf-field mb-3">
                            <input class="form-control" id="email" name="email" type="email" placeholder="Email" required>
                        </fieldset>
                        <fieldset class="tf-field mb-3">
                            <input class="form-control" id="phone" name="phone" type="tel" placeholder="No. HP / WhatsApp" required>
                        </fieldset>
                    </div>
                </div>
            </div>

            <!-- Kanan: Cart -->
            <div class="col-xl-4">
                <div class="tf-page-cart-sidebar">
                    <div class="cart-box order-box">
                        <div class="title text-lg fw-medium mb-2">Ringkasan Pesanan</div>
                        @php
                            $items = $cart?->items ?? collect();
                            $subtotal = $items->sum(function ($item) {
                                $price = $item->product->price;
                                $discount = $item->product->discount?->percent ?? 0;
                                $unitPrice = $discount ? $price - ($price * $discount / 100) : $price;
                                return $unitPrice * $item->quantity;
                            });
                        @endphp
                        <ul class="list-order-product mb-3">
                            @forelse ($items as $item)
                                @php
                                    $price = $item->product->price;
                                    $discount = $item->product->discount?->percent ?? 0;
                                    $unitPrice = $discount ? $price - ($price * $discount / 100) : $price;
                                @endphp
                                <li class="order-item d-flex justify-content-between gap-2"
                                    data-name="{{ $item->product->name }}"
                                    data-price="Rp{{ number_format($unitPrice, 0, ',', '.') }}"
                                    data-quantity="{{ $item->quantity }}">
                                    <span>{{ $item->product->name }} ({{ $item->quantity }}x)</span>
                                    <span class="fw-medium">Rp {{ number_format($unitPrice * $item->quantity, 0, ',', '.') }}</span>
                                </li>
                            @empty
                                <li class="text-muted">Keranjang masih kosong.</li>
                            @endforelse
                        </ul>
                        <div class="subtotal mb-3 text-lg fw-medium d-flex justify-content-between">
                            <span>Subtotal:</span>
                            <span class="total-price-order">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        @if ($items->isNotEmpty())
                            <button type="button" id="submitBtn" class="tf-btn btn-web w-100 border-0 hover-yellow">Place Order</button>
                        @else
                            <a href="{{ route('product.index') }}" class="tf-btn btn-web w-100 border-0 text-center">Pilih Produk</a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal -->
<div id="successModal" class="custom-modal">
    <div class="custom-modal-content">
        <span id="closeModal">&times;</span>
        <h2>Pesanan Berhasil!</h2>
        <p>Silakan konfirmasi pesanan Anda melalui WhatsApp.</p>
        <button id="whatsappBtn" type="button">Hubungi WA</button>
    </div>
</div>

<script>
const submitBtn = document.getElementById('submitBtn');
if (submitBtn) {
    submitBtn.addEventListener('click', function () {
        const name = document.getElementById('customer_name').value.trim();
        const address = document.getElementById('address').value.trim();
        const email = document.getElementById('email').value.trim();
        const phone = document.getElementById('phone').value.trim();

        if (!name || !address || !email || !phone) {
            alert("Mohon isi semua field");
            return;
        }

        const form = document.getElementById('checkoutForm');
        const formData = new FormData(form);

        fetch("{{ route('order.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
            },
            body: formData
        })
        .then(async response => {
            if (!response.ok) {
                const errData = await response.json();
                alert(errData.message || "Terjadi kesalahan saat memproses pesanan.");
                return;
            }

            const modal = document.getElementById('successModal');
            modal.style.display = 'flex';

            document.getElementById('whatsappBtn').onclick = function () {
                const items = document.querySelectorAll('.order-item');
                let pesan = "";
                let total = 0;

                items.forEach(item => {
                    const itemName = item.dataset.name;
                    const qty = parseInt(item.dataset.quantity);
                    const hargaString = item.dataset.price.replace(/[^\d]/g, '');
                    const harga = parseInt(hargaString);
                    const sub = harga * qty;
                    total += sub;
                    pesan += `- ${itemName} (${qty}x, Rp${harga.toLocaleString('id-ID')})\n`;
                });

                const msg = `Halo, saya telah melakukan checkout:\n` +
                            `Nama: ${name}\nAlamat: ${address}\nEmail: ${email}\nHP: ${phone}\n\n` +
                            `Pesanan:\n${pesan}` +
                            `\n*Total Harga:* Rp${total.toLocaleString('id-ID')}`;

                const link = `https://wa.me/{{ $activeWaNumber }}?text=${encodeURIComponent(msg)}`;
                window.open(link, '_blank');

                modal.style.display = 'none';
                setTimeout(() => window.location.href = "{{ route('home') }}", 1500);
            };

            document.getElementById('closeModal').onclick = function () {
                modal.style.display = 'none';
            };
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Gagal mengirim pesanan.");
        });
    });
}
</script>
@endsection
