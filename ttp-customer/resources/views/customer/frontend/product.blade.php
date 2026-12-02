@extends('customer.frontend.master')

@section('title', 'Katalog Produk & Spare Part — PT. Tri Tunggal Perdana')

@section('slider-product')
    <!-- E-Commerce Promo Showcase Grid -->
    <section class="ttp-shop-promo ttp-reveal">
        <div class="container">
            <div class="row g-3">
                <!-- Main Promo Slider (Left) -->
                <div class="col-lg-8">
                    <div dir="ltr" class="swiper tf-sw-slideshow slider-effect-fade ttp-shop-slider h-100" data-effect="fade" data-preview="1"
                        data-tablet="1" data-mobile="1" data-centered="false" data-space="0" data-space-mb="0"
                        data-loop="true" data-auto-play="true">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="ttp-promo-slide" style="background-image: linear-gradient(95deg, rgba(26,42,69,0.92) 0%, rgba(26,42,69,0.55) 55%, rgba(13,142,207,0.18) 100%), url('{{ asset('customer_img/ex-slider/slider-product-1.png') }}');">
                                    <span class="ttp-eyebrow mb-2">BEST SELLER &bull; EMISSION FLUID</span>
                                    <h2 class="ttp-promo-title">ADBLUE ORIGINAL</h2>
                                    <p class="ttp-promo-desc">Kurangi emisi dan lindungi sistem SCR mesin diesel alat berat Anda dengan AdBlue berkualitas terjamin.</p>
                                    <a href="{{ route('product.index', ['q' => 'Adblue']) }}" class="tf-btn ttp-btn-yellow border-0 ttp-promo-btn">Lihat Produk AdBlue</a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="ttp-promo-slide" style="background-image: linear-gradient(95deg, rgba(26,42,69,0.92) 0%, rgba(26,42,69,0.55) 55%, rgba(13,142,207,0.18) 100%), url('{{ asset('customer_img/ex-slider/slider-product-2.png') }}');">
                                    <span class="ttp-eyebrow mb-2">ENGINE PROTECTION</span>
                                    <h2 class="ttp-promo-title">BP FILTERS</h2>
                                    <p class="ttp-promo-desc">Penyaringan presisi tinggi untuk menjaga performa dan memperpanjang usia pakai mesin alat berat.</p>
                                    <a href="{{ route('product.index', ['q' => 'Filter']) }}" class="tf-btn ttp-btn-yellow border-0 ttp-promo-btn">Lihat Produk Filter</a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="ttp-promo-slide" style="background-image: linear-gradient(95deg, rgba(26,42,69,0.92) 0%, rgba(26,42,69,0.55) 55%, rgba(13,142,207,0.18) 100%), url('{{ asset('customer_img/ex-slider/slider-product-3.png') }}');">
                                    <span class="ttp-eyebrow mb-2">HEAVY HAULING</span>
                                    <h2 class="ttp-promo-title">FIFTH WHEEL</h2>
                                    <p class="ttp-promo-desc">Keamanan dan stabilitas maksimal untuk kebutuhan angkutan berat dan trailer proyek Anda.</p>
                                    <a href="{{ route('product.index', ['q' => 'Fift']) }}" class="tf-btn ttp-btn-yellow border-0 ttp-promo-btn">Lihat Fifth Wheel</a>
                                </div>
                            </div>
                        </div>
                        <div class="wrap-pagination" style="bottom: 14px;">
                            <div class="sw-dots style-white sw-pagination-slider justify-content-center"></div>
                        </div>
                    </div>
                </div>

                <!-- Side Promo Banners (Right) -->
                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-3 h-100">
                        <div class="ttp-side-promo ttp-side-promo-navy flex-fill">
                            <div class="ttp-side-promo-tag">
                                <i class="fas fa-bolt me-1"></i>
                                {{ $activeDiscount ? 'DISKON HINGGA ' . $activeDiscount->percent . '%' : 'PENAWARAN PROYEK' }}
                            </div>
                            <h5 class="text-white fw-bold mb-1">
                                {{ $activeDiscount ? $activeDiscount->name : 'Harga Khusus Pengadaan Besar' }}
                            </h5>
                            <p class="small text-white-50 mb-2">Tersedia potongan harga menarik untuk pembelian spare part &amp; unit.</p>
                            <a href="{{ route('product.index', ['sort' => 'discount']) }}" class="ttp-side-link">Cek Produk Promo &rarr;</a>
                        </div>

                        <div class="ttp-side-promo ttp-side-promo-blue flex-fill">
                            <div class="ttp-side-promo-tag ttp-tag-light">
                                <i class="fas fa-shield-check me-1"></i> GARANSI &amp; KIRIM NASIONAL
                            </div>
                            <h5 class="text-white fw-bold mb-1">Spare Part Original &amp; Ready Stock</h5>
                            <p class="small text-white-50 mb-2">Pengiriman cepat ke seluruh Indonesia &amp; konsultasi part number via WA.</p>
                            <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin menanyakan ketersediaan spare part / penawaran proyek.') }}"
                               target="_blank" rel="noopener noreferrer" class="ttp-side-link">
                                <i class="fab fa-whatsapp me-1"></i> Tanya Sales Sekarang &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Compact Value Strip -->
            <div class="ttp-ecom-perks mt-3">
                <div class="ttp-perk"><i class="fas fa-check-circle"></i> <span>Produk Original &amp; Terjamin</span></div>
                <div class="ttp-perk"><i class="fas fa-truck-fast"></i> <span>Kirim ke Seluruh Indonesia</span></div>
                <div class="ttp-perk"><i class="fas fa-file-invoice"></i> <span>Mendukung PO &amp; Faktur Perusahaan</span></div>
                <div class="ttp-perk"><i class="fab fa-whatsapp"></i> <span>Respon Cepat Tim Sales</span></div>
            </div>
        </div>
    </section>
@endsection

@section('main-product2')
    <section class="ttp-section">
        <div class="container">
            <div class="row g-3 g-lg-4">
                <!-- Desktop Sidebar -->
                <div class="col-xl-3 d-none d-xl-block">
                    <div class="ttp-shop-sidebar">
                        <div class="ttp-sidebar-head">
                            <i class="fas fa-layer-group me-2"></i>Kategori Produk
                        </div>
                        <ul class="ttp-cat-list" role="tablist">
                            <li role="presentation">
                                <a href="#tab-all" class="ttp-cat-link {{ empty($activeCategory) ? 'active' : '' }}" data-bs-toggle="tab">
                                    <span>Semua Produk</span>
                                    <span class="ttp-cat-count">{{ $dataProduct->count() }}</span>
                                </a>
                            </li>
                            @foreach ($dataCategory as $dc)
                                <li role="presentation">
                                    <a href="#tab-{{ $dc->id }}" class="ttp-cat-link {{ (string)$activeCategory === (string)$dc->id ? 'active' : '' }}" data-bs-toggle="tab">
                                        <span>{{ $dc->name }}</span>
                                        <span class="ttp-cat-count">{{ $dataProduct->where('category_id', $dc->id)->count() }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="ttp-sidebar-help mt-3">
                        <div class="fw-bold mb-1" style="color: #1a2a45;">Butuh Part Number Khusus?</div>
                        <p class="small text-muted mb-3">Kirimkan tipe unit atau part number Anda, tim kami siap bantu cek stok gudang.</p>
                        <a href="https://wa.me/{{ $activeWaNumber }}?text={{ urlencode('Halo PT. Tri Tunggal Perdana, saya ingin menanyakan stok part number.') }}"
                           target="_blank" rel="noopener noreferrer" class="btn btn-sm w-100 ttp-btn-sm">
                            <i class="fab fa-whatsapp me-1"></i> Konsultasi Spare Part
                        </a>
                    </div>
                </div>

                <!-- Product Catalog Column -->
                <div class="col-xl-9">
                    <!-- E-Commerce Toolbar -->
                    <div class="ttp-shop-toolbar mb-3">
                        <div>
                            <h4 class="ttp-heading mb-0" style="font-size: 22px;">Katalog Produk</h4>
                            <small class="text-muted">
                                Menampilkan <strong>{{ $dataProduct->count() }}</strong> produk
                                @if (!empty($search))
                                    untuk <strong>"{{ $search }}"</strong>
                                    <a href="{{ route('product.index') }}" class="ms-1 text-danger text-decoration-none">(Reset)</a>
                                @endif
                            </small>
                        </div>

                        <form action="{{ route('product.index') }}" method="GET" class="d-flex align-items-center gap-2">
                            @if (!empty($search))
                                <input type="hidden" name="q" value="{{ $search }}">
                            @endif
                            <label for="sortSelect" class="small text-muted d-none d-sm-inline mb-0">Urutkan:</label>
                            <select id="sortSelect" name="sort" class="form-select form-select-sm rounded-3" style="min-width: 155px;" onchange="this.form.submit()">
                                <option value="latest" {{ ($sort ?? 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="discount" {{ ($sort ?? '') === 'discount' ? 'selected' : '' }}>Promo / Diskon</option>
                                <option value="price_asc" {{ ($sort ?? '') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_desc" {{ ($sort ?? '') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                            </select>
                        </form>
                    </div>

                    <!-- Mobile / Android Search + Category Pills -->
                    <div class="d-xl-none mb-3">
                        <form action="{{ route('product.index') }}" method="GET" class="ttp-mobile-search mb-2">
                            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari spare part atau alat berat...">
                            <button type="submit" aria-label="Cari"><i class="fas fa-search"></i></button>
                        </form>

                        <ul class="nav ttp-mobile-cat-pills" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button type="button" class="ttp-cat-pill {{ empty($activeCategory) ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-all" role="tab">
                                    Semua ({{ $dataProduct->count() }})
                                </button>
                            </li>
                            @foreach ($dataCategory as $dc)
                                <li class="nav-item" role="presentation">
                                    <button type="button" class="ttp-cat-pill {{ (string)$activeCategory === (string)$dc->id ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-{{ $dc->id }}" role="tab">
                                        {{ $dc->name }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Product Grid Tabs -->
                    <div class="tab-content">
                        <!-- Tab: Semua Produk -->
                        <div class="tab-pane fade {{ empty($activeCategory) ? 'show active' : '' }}" id="tab-all" role="tabpanel">
                            @if ($dataProduct->isEmpty())
                                <div class="ttp-empty-box">
                                    <p class="mb-2 fw-semibold">Produk tidak ditemukan.</p>
                                    <a href="{{ route('product.index') }}" class="tf-btn btn-web border-0">Tampilkan Semua Produk</a>
                                </div>
                            @else
                                <div class="row g-3">
                                    @foreach ($dataProduct as $dp)
                                        @php
                                            $imagePath = isset($dp->images[0]) ? asset('storage/' . $dp->images[0]) : asset('customer_img/ex-product/sparepart/1.png');
                                            $price = $dp->price;
                                            $discount = $dp->discount ? $dp->discount->percent : 0;
                                            $finalPrice = $discount ? $price - ($price * $discount / 100) : $price;
                                        @endphp
                                        <div class="col-6 col-md-4">
                                            <div class="ttp-ecom-card h-100">
                                                <a href="{{ route('product.show', $dp->id) }}" class="ttp-ecom-img">
                                                    <img src="{{ $imagePath }}" alt="{{ $dp->name }}" loading="lazy">
                                                    @if ($dp->category)
                                                        <span class="ttp-unit-badge">{{ $dp->category->name }}</span>
                                                    @endif
                                                    @if ($discount)
                                                        <span class="ttp-unit-disc">-{{ $discount }}%</span>
                                                    @endif
                                                </a>
                                                <div class="ttp-ecom-body">
                                                    <div class="ttp-stock-line">
                                                        @if ($dp->stock > 0)
                                                            <span class="ttp-stock-ok"><i class="fas fa-circle"></i> Stok {{ $dp->stock }}</span>
                                                        @else
                                                            <span class="ttp-stock-out"><i class="fas fa-circle"></i> Stok Habis</span>
                                                        @endif
                                                        @if ($dp->is_rentable)
                                                            <span class="ttp-rent-tag">Bisa Sewa</span>
                                                        @endif
                                                    </div>

                                                    <h6 class="ttp-ecom-title">
                                                        <a href="{{ route('product.show', $dp->id) }}">{{ $dp->name }}</a>
                                                    </h6>

                                                    <div class="ttp-ecom-price mt-auto">
                                                        <span class="ttp-price-final">Rp {{ number_format($finalPrice, 0, ',', '.') }}</span>
                                                        @if ($discount)
                                                            <span class="ttp-price-old">Rp {{ number_format($price, 0, ',', '.') }}</span>
                                                        @endif
                                                    </div>

                                                    <div class="ttp-ecom-actions mt-2">
                                                        <a href="{{ route('product.show', $dp->id) }}" class="btn btn-sm btn-light border flex-fill rounded-3">Detail</a>
                                                        <form action="{{ route('cart.add') }}" method="POST" class="flex-fill">
                                                            @csrf
                                                            <input type="hidden" name="product_id" value="{{ $dp->id }}">
                                                            <input type="hidden" name="quantity" value="1">
                                                            <button type="submit" class="btn btn-sm ttp-btn-sm w-100" {{ $dp->stock <= 0 ? 'disabled' : '' }}>
                                                                <i class="fas fa-cart-plus me-1"></i>Beli
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Tab: Per Kategori -->
                        @foreach ($dataCategory as $dc)
                            @php $catProducts = $dataProduct->where('category_id', $dc->id); @endphp
                            <div class="tab-pane fade {{ (string)$activeCategory === (string)$dc->id ? 'show active' : '' }}" id="tab-{{ $dc->id }}" role="tabpanel">
                                @if ($catProducts->isEmpty())
                                    <div class="ttp-empty-box">
                                        <p class="mb-0 text-muted">Belum ada produk pada kategori <strong>{{ $dc->name }}</strong>.</p>
                                    </div>
                                @else
                                    <div class="row g-3">
                                        @foreach ($catProducts as $dp)
                                            @php
                                                $imagePath = isset($dp->images[0]) ? asset('storage/' . $dp->images[0]) : asset('customer_img/ex-product/sparepart/1.png');
                                                $price = $dp->price;
                                                $discount = $dp->discount ? $dp->discount->percent : 0;
                                                $finalPrice = $discount ? $price - ($price * $discount / 100) : $price;
                                            @endphp
                                            <div class="col-6 col-md-4">
                                                <div class="ttp-ecom-card h-100">
                                                    <a href="{{ route('product.show', $dp->id) }}" class="ttp-ecom-img">
                                                        <img src="{{ $imagePath }}" alt="{{ $dp->name }}" loading="lazy">
                                                        <span class="ttp-unit-badge">{{ $dc->name }}</span>
                                                        @if ($discount)
                                                            <span class="ttp-unit-disc">-{{ $discount }}%</span>
                                                        @endif
                                                    </a>
                                                    <div class="ttp-ecom-body">
                                                        <div class="ttp-stock-line">
                                                            @if ($dp->stock > 0)
                                                                <span class="ttp-stock-ok"><i class="fas fa-circle"></i> Stok {{ $dp->stock }}</span>
                                                            @else
                                                                <span class="ttp-stock-out"><i class="fas fa-circle"></i> Stok Habis</span>
                                                            @endif
                                                            @if ($dp->is_rentable)
                                                                <span class="ttp-rent-tag">Bisa Sewa</span>
                                                            @endif
                                                        </div>

                                                        <h6 class="ttp-ecom-title">
                                                            <a href="{{ route('product.show', $dp->id) }}">{{ $dp->name }}</a>
                                                        </h6>

                                                        <div class="ttp-ecom-price mt-auto">
                                                            <span class="ttp-price-final">Rp {{ number_format($finalPrice, 0, ',', '.') }}</span>
                                                            @if ($discount)
                                                                <span class="ttp-price-old">Rp {{ number_format($price, 0, ',', '.') }}</span>
                                                            @endif
                                                        </div>

                                                        <div class="ttp-ecom-actions mt-2">
                                                            <a href="{{ route('product.show', $dp->id) }}" class="btn btn-sm btn-light border flex-fill rounded-3">Detail</a>
                                                            <form action="{{ route('cart.add') }}" method="POST" class="flex-fill">
                                                                @csrf
                                                                <input type="hidden" name="product_id" value="{{ $dp->id }}">
                                                                <input type="hidden" name="quantity" value="1">
                                                                <button type="submit" class="btn btn-sm ttp-btn-sm w-100" {{ $dp->stock <= 0 ? 'disabled' : '' }}>
                                                                    <i class="fas fa-cart-plus me-1"></i>Beli
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
