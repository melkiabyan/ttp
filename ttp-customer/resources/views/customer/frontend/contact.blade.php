@extends('customer.frontend.master')

@section('title', 'Hubungi Kami — PT. Tri Tunggal Perdana')

@section('contact')
    <!-- Breadcrumb -->
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-wrap">
                <div class="breadcrumb-list">
                    <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                    <div class="breadcrumb-item dot"><span></span></div>
                    <div class="breadcrumb-item current">Contact</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Compact Hero Banner -->
    <section class="ttp-service-hero ttp-reveal">
        <div class="container">
            <div class="ttp-hero-box" style="background-image: linear-gradient(110deg, rgba(26,42,69,0.93) 0%, rgba(13,142,207,0.8) 100%), url('{{ asset('customer_img/about.jpg') }}');">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="ttp-eyebrow">CUSTOMER SUPPORT &amp; SALES</span>
                        <h1 class="ttp-hero-title">Hubungi PT. Tri Tunggal Perdana</h1>
                        <p class="ttp-hero-desc">
                            Konsultasikan kebutuhan pembelian spare part, penyewaan alat berat, perbaikan, transportasi, maupun proyek kontraktor bersama tim sales kami.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Quick Contact Info Cards -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <a href="https://wa.me/{{ $activeWaNumber }}" target="_blank" rel="noopener noreferrer" class="ttp-feature-card h-100 text-decoration-none">
                        <div class="ttp-feature-icon"><i class="fab fa-whatsapp"></i></div>
                        <h6 class="ttp-feature-title">WhatsApp / Telepon</h6>
                        <p class="ttp-feature-text fw-semibold" style="color: #0d8ecf;">{{ $activeWaDisplay }}</p>
                        <p class="ttp-feature-text mt-1">Respon cepat tim sales</p>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="mailto:sales@tritunggalperdana.com" class="ttp-feature-card h-100 text-decoration-none">
                        <div class="ttp-feature-icon"><i class="fas fa-envelope"></i></div>
                        <h6 class="ttp-feature-title">Email Bisnis</h6>
                        <p class="ttp-feature-text fw-semibold text-break" style="color: #0d8ecf;">sales@tritunggalperdana.com</p>
                        <p class="ttp-feature-text mt-1">Untuk PO &amp; penawaran resmi</p>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Parit+Indah,+Tangkerang+Labuai,+Bukit+Raya,+Pekanbaru,+Riau"
                       target="_blank" rel="noopener noreferrer" class="ttp-feature-card h-100 text-decoration-none">
                        <div class="ttp-feature-icon"><i class="fas fa-location-dot"></i></div>
                        <h6 class="ttp-feature-title">Kantor Operasional</h6>
                        <p class="ttp-feature-text">Cluster Bali Pavilion, Jl. Parit Indah, Bukit Raya, Pekanbaru, Riau</p>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ttp-feature-card h-100">
                        <div class="ttp-feature-icon"><i class="far fa-clock"></i></div>
                        <h6 class="ttp-feature-title">Jam Operasional</h6>
                        <p class="ttp-feature-text"><strong>Senin &ndash; Sabtu</strong><br>08.00 &ndash; 17.00 WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Split: Inquiry Form + Google Map -->
    <section class="ttp-section ttp-reveal">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <!-- Left: WhatsApp Inquiry Form -->
                <div class="col-lg-7">
                    <div class="bg-white border rounded-4 p-4 p-md-5 h-100 shadow-sm">
                        <span class="ttp-kicker">KIRIM PESAN LANGSUNG</span>
                        <h3 class="ttp-heading mb-2" style="font-size: 26px;">Minta Penawaran / Konsultasi</h3>
                        <p class="small text-muted mb-4">
                            Isi formulir singkat di bawah ini, pesan Anda akan langsung terhubung ke WhatsApp tim kami.
                        </p>

                        <form id="contactWaForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="wa_name" class="form-label small fw-semibold" style="color: #1a2a45;">Nama / Perusahaan*</label>
                                    <input id="wa_name" type="text" class="form-control rounded-3" placeholder="Nama lengkap atau PT" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="wa_phone" class="form-label small fw-semibold" style="color: #1a2a45;">No. HP / Email*</label>
                                    <input id="wa_phone" type="text" class="form-control rounded-3" placeholder="0812xxxx / email@domain.com" required>
                                </div>
                                <div class="col-12">
                                    <label for="wa_service" class="form-label small fw-semibold" style="color: #1a2a45;">Topik Layanan</label>
                                    @php $prefillLayanan = request('layanan', ''); @endphp
                                    <select id="wa_service" class="form-select rounded-3">
                                        <option value="Umum / Produk & Spare Part" {{ $prefillLayanan === '' ? 'selected' : '' }}>Pembelian Produk &amp; Spare Part</option>
                                        <option value="Rental Alat Berat" {{ str_contains($prefillLayanan, 'Rental') ? 'selected' : '' }}>Rental Alat Berat</option>
                                        <option value="Perbaikan & Servis" {{ str_contains($prefillLayanan, 'Perbaikan') ? 'selected' : '' }}>Perbaikan &amp; Servis Alat Berat</option>
                                        <option value="Jasa Kontraktor" {{ str_contains($prefillLayanan, 'Kontraktor') ? 'selected' : '' }}>Jasa Kontraktor</option>
                                        <option value="Transportasi & Logistik" {{ str_contains($prefillLayanan, 'Transportasi') ? 'selected' : '' }}>Transportasi &amp; Logistik</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="wa_message" class="form-label small fw-semibold" style="color: #1a2a45;">Detail Kebutuhan*</label>
                                    <textarea id="wa_message" rows="4" class="form-control rounded-3" required
                                        placeholder="Jelaskan unit/spare part yang dicari, lokasi proyek, atau jadwal yang diinginkan...">{{ $prefillLayanan ? 'Halo PT. Tri Tunggal Perdana, saya ingin menanyakan layanan: ' . $prefillLayanan : '' }}</textarea>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" class="btn w-100 py-3 fw-bold text-white rounded-3 d-inline-flex align-items-center justify-content-center gap-2"
                                            style="background-color: #25D366; border: none; font-size: 15px;">
                                        <i class="fab fa-whatsapp fs-5"></i>
                                        <span>Kirim Pesan via WhatsApp</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: Embedded Map -->
                <div class="col-lg-5">
                    <div class="bg-white border rounded-4 overflow-hidden h-100 shadow-sm d-flex flex-column">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background: #1a2a45; color: #fff;">
                            <div class="fw-semibold small">
                                <i class="fas fa-map-location-dot me-2" style="color: #e5c010;"></i>Lokasi Kantor Pekanbaru
                            </div>
                            <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Parit+Indah,+Tangkerang+Labuai,+Bukit+Raya,+Pekanbaru,+Riau"
                               target="_blank" rel="noopener noreferrer" class="small text-decoration-none fw-semibold" style="color: #e5c010;">
                                Buka Maps &rarr;
                            </a>
                        </div>
                        <div class="flex-grow-1" style="min-height: 360px;">
                            <iframe
                                src="https://maps.google.com/maps?q=Jl.%20Parit%20Indah,%20Tangkerang%20Labuai,%20Bukit%20Raya,%20Pekanbaru,%20Riau&t=&z=14&ie=UTF8&iwloc=&output=embed"
                                style="border: 0; width: 100%; height: 100%; min-height: 360px; display: block;"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.getElementById('contactWaForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const name = document.getElementById('wa_name').value.trim();
            const contact = document.getElementById('wa_phone').value.trim();
            const service = document.getElementById('wa_service').value;
            const message = document.getElementById('wa_message').value.trim();

            const text = `Halo PT. Tri Tunggal Perdana,\nNama/Perusahaan: ${name}\nKontak: ${contact}\nLayanan: ${service}\n\nPesan:\n${message}`;
            window.open(`https://wa.me/{{ $activeWaNumber }}?text=${encodeURIComponent(text)}`, '_blank');
        });
    </script>
@endsection
