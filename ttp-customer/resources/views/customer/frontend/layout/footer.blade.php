<!-- Executive Dark Navy Footer -->
<footer id="footer" class="ttp-footer">
    <div class="ttp-footer-main">
        <div class="container">
            <div class="row g-4">
                <!-- Col 1: Brand & Profile -->
                <div class="col-12 col-lg-4">
                    <a href="{{ route('home') }}" class="ttp-footer-brand">
                        <img src="{{ asset('customer_img/topbar/logo-fix.png') }}" alt="PT. Tri Tunggal Perdana">
                    </a>
                    <p class="ttp-footer-desc">
                        PT. Tri Tunggal Perdana bergerak di bidang penyediaan spare part, penyewaan alat berat, perbaikan, transportasi, dan jasa kontraktor untuk sektor konstruksi, tambang, agribisnis, dan kehutanan sejak 2019.
                    </p>
                    <div class="ttp-footer-socials">
                        <a href="https://wa.me/{{ $activeWaNumber }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>

                <!-- Col 2: Navigasi -->
                <div class="col-6 col-md-4 col-lg-2">
                    <h6 class="ttp-footer-title">Navigasi</h6>
                    <ul class="ttp-footer-list">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('product.index') }}">Katalog Produk</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}">Hubungi Kami</a></li>
                        <li><a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan -->
                <div class="col-6 col-md-4 col-lg-3">
                    <h6 class="ttp-footer-title">Layanan Kami</h6>
                    <ul class="ttp-footer-list">
                        <li><a href="{{ route('product.index') }}">Jual Produk &amp; Spare Part</a></li>
                        <li><a href="{{ route('layanan.rental') }}">Rental Alat Berat</a></li>
                        <li><a href="{{ route('layanan.perbaikan') }}">Perbaikan &amp; Servis</a></li>
                        <li><a href="{{ route('layanan.kontraktor') }}">Jasa Kontraktor</a></li>
                        <li><a href="{{ route('layanan.transportasi') }}">Transportasi &amp; Logistik</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak Bisnis -->
                <div class="col-12 col-md-4 col-lg-3">
                    <h6 class="ttp-footer-title">Kontak Bisnis</h6>
                    <ul class="ttp-footer-contact">
                        <li>
                            <i class="fas fa-location-dot"></i>
                            <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Parit+Indah,+Tangkerang+Labuai,+Bukit+Raya,+Pekanbaru,+Riau" target="_blank" rel="noopener noreferrer">
                                Cluster Bali Pavilion, Jl. Parit Indah, Tangkerang Labuai, Bukit Raya, Pekanbaru, Riau
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <a href="tel:+{{ $activeWaNumber }}">{{ $activeWaDisplay }}</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:sales@tritunggalperdana.com">sales@tritunggalperdana.com</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="ttp-footer-bottom">
        <div class="container">
            <div class="ttp-footer-bottom-inner">
                <span>&copy; {{ date('Y') }} <strong>PT. Tri Tunggal Perdana</strong>. All Rights Reserved.</span>
                <span>Contractor &bull; Supplier &bull; Heavy Equipment Rental</span>
            </div>
        </div>
    </div>
</footer>
<!-- /Executive Dark Navy Footer -->
