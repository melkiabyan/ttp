@extends('customer.frontend.master')

@section('title', $product->name . ' — PT. Tri Tunggal Perdana')
@if (!empty($product->images[0]))
    @section('og_image', asset('storage/' . $product->images[0]))
@endif

@section('product-detail')
    <!-- Breadcrumb -->
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-wrap">
                <div class="breadcrumb-list">
                    <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <a class="breadcrumb-item" href="{{ route('product.index') }}">Product</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <div class="breadcrumb-item current">{{ $product->name }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Main -->
    <section class="flat-single-product">
        <div class="tf-main-product section-image-zoom">
            <div class="container">
                <div class="row g-4">
                    <!-- Product Images -->
                    <div class="col-md-6">
                        @php
                            $images = is_array($product->images) && count($product->images) ? $product->images : [];
                        @endphp
                        <div class="tf-product-media-wrap sticky-top">
                            <div class="product-thumbs-slider">
                                <div dir="ltr" class="swiper tf-product-media-thumbs other-image-zoom" data-preview="4" data-direction="vertical">
                                    <div class="swiper-wrapper stagger-wrap thumb">
                                        @foreach ($images as $image)
                                            <div class="swiper-slide stagger-item">
                                                <div class="item">
                                                    <img class="lazyload"
                                                        data-src="{{ asset('storage/' . $image) }}"
                                                        src="{{ asset('storage/' . $image) }}"
                                                        alt="{{ $product->name }}">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="flat-wrap-media-product">
                                    <div dir="ltr" class="swiper tf-product-media-main">
                                        <div class="swiper-wrapper">
                                            @forelse ($images as $image)
                                                <div class="swiper-slide">
                                                    <a href="{{ asset('storage/' . $image) }}" target="_blank" class="item"
                                                        data-pswp-width="552px" data-pswp-height="827px">
                                                        <img class="tf-image-zoom lazyload"
                                                            data-zoom="{{ asset('storage/' . $image) }}"
                                                            data-src="{{ asset('storage/' . $image) }}"
                                                            src="{{ asset('storage/' . $image) }}"
                                                            alt="{{ $product->name }}">
                                                    </a>
                                                </div>
                                            @empty
                                                <div class="swiper-slide">
                                                    <div class="item">
                                                        <img src="{{ asset('customer_img/ex-product/sparepart/1.png') }}" alt="{{ $product->name }}">
                                                    </div>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>

                                    <div class="swiper-button-next nav-swiper thumbs-next"></div>
                                    <div class="swiper-button-prev nav-swiper thumbs-prev"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Product Images -->

                    <!-- Product Info -->
                    <div class="col-md-6">
                        <div class="tf-zoom-main"></div>
                        <div class="tf-product-info-wrap position-relative">
                            <div class="tf-product-info-list other-image-zoom">
                                <div class="tf-product-info-heading">
                                    @if ($product->category)
                                        <span class="badge mb-2" style="background-color: #0d8ecf; color: #fff;">{{ $product->category->name }}</span>
                                    @endif
                                    <h5 class="product-info-name fw-medium">{{ $product->name }}</h5>
                                    <div class="product-info-price">
                                        @php
                                            $price = $product->price;
                                            $discount = $product->discount ? $product->discount->percent : 0;
                                            $finalPrice = $discount ? $price - ($price * $discount / 100) : $price;
                                        @endphp

                                        <div class="product-info-price d-flex align-items-center gap-2 flex-wrap">
                                            <span class="text-danger fw-bold fs-5">
                                                Rp {{ number_format($finalPrice, 0, ',', '.') }}
                                            </span>
                                            @if ($discount)
                                                <span class="text-muted text-decoration-line-through">
                                                    Rp {{ number_format($price, 0, ',', '.') }}
                                                </span>
                                                <span class="badge bg-danger text-white">{{ $discount }}% OFF</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="tf-product-fbt">
                                    <div class="widget-accordion wd-product-descriptions">
                                        <div class="accordion-title">
                                            <span>Deskripsi Produk</span>
                                        </div>
                                        <div id="description" class="show">
                                            <div class="accordion-body widget-desc">
                                                <div class="item">
                                                    <p>{!! $product->description !!}</p>
                                                </div>
                                                @if (!empty($product->features))
                                                    <div class="item">
                                                        <p class="fw-medium title">Fitur Utama</p>
                                                        <ul>
                                                            @foreach ($product->features as $feature)
                                                                <li>{{ $feature }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                                @if (!empty($product->specs))
                                                    <div class="item">
                                                        <p class="fw-medium title">Spesifikasi Singkat</p>
                                                        <ul>
                                                            @foreach ($product->specs as $spec)
                                                                <li>{{ $spec }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                                @php
                                                    $usages = is_string($product->usages) ? json_decode($product->usages, true) : $product->usages;
                                                @endphp
                                                @if (!empty($usages) && is_array($usages))
                                                    <div class="item">
                                                        <p class="fw-medium title">Kegunaan</p>
                                                        <ul>
                                                            @foreach ($usages as $usage)
                                                                <li>{{ $usage }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tf-product-total-quantity">
                                <form method="POST" action="{{ route('cart.add') }}" class="d-flex flex-column gap-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <div class="group-btn">
                                        <div class="wg-quantity">
                                            <button type="button" class="btn-quantity btn-decrease">-</button>
                                            <input class="quantity-product" type="number" name="quantity" value="1" min="1">
                                            <button type="button" class="btn-quantity btn-increase">+</button>
                                        </div>

                                        <button type="submit" class="tf-btn btn-web w-100 hover-yellow border-0">Add to cart</button>
                                    </div>

                                    <button type="submit" name="buy_now" value="1" class="tf-btn btn-web w-100 hover-yellow border-0">
                                        Buy it now
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- /Product Info -->
                </div>
            </div>
        </div>

        <!-- Modal Image Viewer -->
        <div id="imageModal" class="custom-modal">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <img class="modal-content" id="modalImg" alt="Preview">
        </div>

        <script>
            function openModal(src) {
                document.getElementById("imageModal").style.display = "block";
                document.getElementById("modalImg").src = src;
            }
            function closeModal() {
                document.getElementById("imageModal").style.display = "none";
            }
            document.addEventListener("DOMContentLoaded", function () {
                document.querySelectorAll(".tf-product-media-main .swiper-slide a.item").forEach(function (link) {
                    link.addEventListener("click", function (e) {
                        e.preventDefault();
                        const img = this.querySelector("img");
                        if (img) openModal(img.getAttribute("src"));
                    });
                });
            });

            document.querySelectorAll('.btn-increase').forEach(btn => {
                btn.addEventListener('click', function () {
                    const input = this.previousElementSibling;
                    input.value = parseInt(input.value || 1) + 1;
                });
            });

            document.querySelectorAll('.btn-decrease').forEach(btn => {
                btn.addEventListener('click', function () {
                    const input = this.nextElementSibling;
                    if (parseInt(input.value || 1) > 1) {
                        input.value = parseInt(input.value) - 1;
                    }
                });
            });
        </script>
    </section>
@endsection
