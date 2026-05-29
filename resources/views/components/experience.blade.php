{{-- ==================== HERO / EXPERIENCE SECTION ==================== --}}
<section id="experience" class="experience-section">
    
    {{-- Glow background --}}
    <div class="glow-orb"></div>

    <div class="experience-wrapper">
        <div class="section-header" data-aos="fade-up">
            <div class="section-label">My Journey</div>
            <h2 class="section-title">
                Work & <span class="text-violet">Experience.</span>
            </h2>
        </div>

        <div class="experience-container">
            
            {{-- Pengalaman 1: Magang --}}
            <div class="exp-item" data-aos="fade-up">
                <div class="exp-dot"></div>
                <div class="exp-content">
                    <span class="exp-date">2024 - 2025</span>
                    <h3 class="exp-title">Staff Manager Divisi Non-gadai (entry data)</h3>
                    <span class="exp-company">PT Pegadaian Cabang Karawang</span>
                    <p class="exp-desc">
                        Bertanggung jawab atas administrasi data nasabah, pengolahan data menggunakan Ms. Excel, serta aktif dalam pemasaran digital dan produk non-gadai kepada masyarakat.
                    </p> 
                    
                    <div class="exp-gallery">
                        <div class="gallery-title"><i class="fa-solid fa-camera-retro"></i> Dokumentasi Kegiatan:</div>
                        <div class="gallery-grid">
                            <div class="gallery-item">
                                <img src="{{ asset('images/experience/pegadaian-1.jpg') }}" alt="Dokumentasi Pegadaian 1" onclick="openGallery(this)">
                            </div>
                            <div class="gallery-item">
                                <img src="{{ asset('images/experience/pegadaian-2.jpg') }}" alt="Dokumentasi Pegadaian 2" onclick="openGallery(this)">
                            </div>    
                        </div>
                    </div>
                </div>
                <div class="exp-img-wrapper">
                    <img src="https://placehold.co/600x400/080d17/00e5a0?text=Internship+PT+Pegadaian" alt="Magang Pegadaian">
                </div>
            </div>

            {{-- Pengalaman 2: PKM --}}
            <div class="exp-item" data-aos="fade-up">
                <div class="exp-dot"></div>
                <div class="exp-content">
                    <span class="exp-date">2024</span>
                    <h3 class="exp-title">Pekan Riset Inovasi</h3>
                    <span class="exp-company">Pekan Kreativitas Mahasiswa</span>
                    <p class="exp-desc">
                        Peserta lomba Pekan riset inovasi tingkat kabupaten karawang yang di selenggarakan oleh BAPPEDA.
                    </p>
                    
                    <div class="exp-gallery">
                        <div class="gallery-title"><i class="fa-solid fa-camera-retro"></i> Dokumentasi Kegiatan:</div>
                        <div class="gallery-grid">
                            <div class="gallery-item">
                                <img src="{{ asset('images/experience/PKM-1.jpg') }}" alt="Dokumentasi PKM 1" onclick="openGallery(this)">
                            </div>
                            <div class="gallery-item">
                                <img src="{{ asset('images/experience/PKM-2.jpg') }}" alt="Dokumentasi PKM 2" onclick="openGallery(this)">
                            </div>
                            <div class="gallery-item">
                                <img src="{{ asset('images/experience/PKM-3.jpg') }}" alt="Dokumentasi PKM 3" onclick="openGallery(this)">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="exp-img-wrapper">
                    <img src="https://placehold.co/600x400/080d17/00e5a0?text=PKM" alt="Riset Inovasi Digital">
                </div>
            </div>

            {{-- Pengalaman 3: Organisasi Kampus --}}
            <div class="exp-item" data-aos="fade-up">
                <div class="exp-dot"></div>
                <div class="exp-content">
                    <span class="exp-date">2023 - 2024</span>
                    <h3 class="exp-title">Himpunan Mahasiswa Sistem Informasi</h3>
                    <span class="exp-company">UBP Karawang</span>
                    <p class="exp-desc">
                        Berperan aktif dalam berbagai kegiatan kampus, mengasah kemampuan komunikasi, kerjasama tim, dan pengorganisasian acara kemahasiswaan skala regional.
                    </p>
                    
                    <div class="exp-gallery">
                        <div class="gallery-title"><i class="fa-solid fa-camera-retro"></i> Dokumentasi Kegiatan:</div>
                        <div class="gallery-grid">
                            <div class="gallery-item">
                                <img src="{{ asset('images/experience/Himasi-1.jpg') }}" alt="Dokumentasi Himasi 1" onclick="openGallery(this)">
                            </div>
                            <div class="gallery-item">
                                <img src="{{ asset('images/experience/Himasi-2.jpg') }}" alt="Dokumentasi Himasi 2" onclick="openGallery(this)">
                            </div>
                            <div class="gallery-item">
                                <img src="{{ asset('images/experience/Himasi-3.jpg') }}" alt="Dokumentasi Himasi 3" onclick="openGallery(this)">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="exp-img-wrapper">
                    <img src="https://placehold.co/600x400/080d17/9d6fff?text=Organization" alt="Organisasi Kampus">
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ==================== LIGHTBOX COMPONENT ==================== --}}
<div id="expLightbox" class="lightbox" onclick="closeGallery()">
    <button class="lightbox-close" onclick="closeGallery()">
        <i class="fas fa-times"></i>
    </button>

    <button class="lightbox-nav prev" onclick="event.stopPropagation(); changeImg(-1)">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="lightbox-nav next" onclick="event.stopPropagation(); changeImg(1)">
        <i class="fas fa-chevron-right"></i>
    </button>

    <div class="lightbox-content" onclick="event.stopPropagation()">
        <img id="expLightboxImg" src="" alt="Lightbox View">
        <div id="expLightboxCounter"></div>
    </div>
</div>