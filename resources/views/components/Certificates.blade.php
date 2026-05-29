<section id="certificates" class="certificates-section">

    <div class="cert-bg-glow"></div>

    <div class="cert-container">

        {{-- Header --}}
        <div class="cert-header">
            <div class="section-label">Credentials</div>

            <h2>
                Sertifikat
                <span>Pelatihan</span>
            </h2>

            <p>My Certificates</p>
        </div>

        {{-- Slider --}}
        <div class="cert-slider-wrapper">

            {{-- Prev Button --}}
            <button class="cert-nav-btn prev-btn" onclick="moveSlide(-1)">
                <i class="fas fa-chevron-left"></i>
            </button>

            {{-- Track --}}
            <div class="cert-carousel-track" id="certTrack">

                @php
                $certificates = [
                    [
                        'title' => 'Huawei ICT Certificate',
                        'issuer' => 'Information Representation and Data Organization',
                        'image' => 'images/certificates/Huawei.jpg',
                        'icon' => 'fas fa-graduation-cap'
                    ],
                    [
                        'title' => 'TOEFL Certificate',
                        'issuer' => 'English Score | Universitas Buana Perjuangan Karawang',
                        'image' => 'images/certificates/Toefl.jpg',
                        'icon' => 'fas fa-graduation-cap'
                    ],
                    [
                        'title' => 'Pelatihan bahasa inggris basic 1',
                        'issuer' => 'Speaking Partner (kampung inggris pare)',
                        'image' => 'images/certificates/Speakingpartner.jpg',
                        'icon' => 'fas fa-graduation-cap'
                    ],
                    [
                        'title' => 'Internship Data Entry',
                        'issuer' => 'PT Pegadaian',
                        'image' => 'images/certificates/pegadaian.jpg',
                        'icon' => 'fas fa-user-graduate'
                    ],
                    [
                        'title' => 'WEB 3.0 & BLOCKCHAIN TECHNOLOGY',
                        'issuer' => 'MySkill',
                        'image' => 'images/certificates/myskillcertificate.jpg',
                        'icon' => 'fas fa-award'
                    ],
                     [
                        'title' => 'sertifikat Kompetensi otomotif',
                        'issuer' => 'SMK Maarif NU 01 Bantarkawung',
                        'image' => 'images/certificates/kompetensiotomotif.jpg',
                        'icon' => 'fas fa-award'
                    ],
                    [
                        'title' => 'PRESENTER pekan Riset dan Inovasi',
                        'issuer' => 'BAPPEDA Kabupaten Karawang',
                        'image' => 'images/certificates/presenter.jpg',
                        'icon' => 'fas fa-award'
                    ],
                    
                ];
                @endphp

                @foreach($certificates as $index => $cert)
                <div class="cert-card-3d" data-index="{{ $index }}">

                    <div class="cert-card-inner">

                        <div class="cert-badge-icon">
                            <i class="{{ $cert['icon'] }}"></i>
                        </div>

                        <div class="cert-image-holder">

                            <img
                                src="{{ asset($cert['image']) }}"
                                alt="{{ $cert['title'] }}"
                                draggable="false"
                            >

                            <div class="cert-card-overlay">
                               <button
    class="cert-view-btn"
    onclick="openCertificate('{{ asset($cert['image']) }}')">

    <i class="fas fa-expand-alt"></i>
    View

</button>
                            </div>

                        </div>

                        <div class="cert-card-details">
                            <h4>{{ $cert['title'] }}</h4>
                            <p>{{ $cert['issuer'] }}</p>
                        </div>

                    </div>

                </div>
                @endforeach

            </div>

            {{-- Next Button --}}
            <button class="cert-nav-btn next-btn" onclick="moveSlide(1)">
                <i class="fas fa-chevron-right"></i>
            </button>

        </div>

        {{-- Pagination --}}
        <div class="cert-progress-pagination">
            <div class="cert-progress-line" id="certProgressLine"></div>
        </div>

    </div>
</section>

<div class="cert-modal" id="certModal">

    <span class="cert-modal-close" onclick="closeCertificate()">
        &times;
    </span>

    <img
        id="certModalImage"
        class="cert-modal-image"
        src=""
        alt="Certificate Preview"
    >

</div>