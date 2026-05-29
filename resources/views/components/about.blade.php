{{-- ==================== ABOUT ==================== --}}
<section id="about" style="padding:7rem 2rem; background:var(--surface); border-top:1px solid var(--border); border-bottom:1px solid var(--border); position:relative; overflow:hidden;">

    <div style="position:absolute; top:0; right:0; width:400px; height:400px; background:radial-gradient(circle, rgba(157,111,255,0.05) 0%, transparent 70%); pointer-events:none;"></div>

    <div class="about-grid">

        {{-- Left --}}
        <div data-aos="fade-right">
            <div class="section-label">About Me</div>
            <h2 style="font-size:clamp(1.8rem, 3vw, 2.6rem); font-weight:700; color:#fff; margin:0.5rem 0 1.5rem; letter-spacing:-0.02em;">
                Software engineer<br>based in <span style="color:var(--emerald);">Karawang.</span>
            </h2>
            <div style="space-y:1rem;">
                <p style="color:#7a8599; line-height:1.9; margin:0 0 1rem; font-size:0.95rem;">
                    Halo! Saya <strong style="color:#c8d0e0;">Irsyadul Ibad</strong>, Mahasiswa semester 8 Sistem Informasi Universitas Buana Perjuangan Karawang dengan IPK 3,73. Memiliki pengalaman magang di PT Pegadaian Cabang Karawang pada bidang administrasi data nasabah dan pemasaran produk non-gadai. Terampil dalam pengolahan data menggunakan Microsoft Office (Ms.Excell, Ms.Word) serta memiliki kemampuan komunikasi dan administrasi yang baik. Senang berinteraksi dengan orang lain, ramah, teliti, solutif, dan mampu bekerja secara individu maupun tim. Memiliki minat untuk berkembang dan berkarier di bidang Information Technology (IT) dan Administrasi Perbankan.
                </p>
            </div>

            {{-- Contact links --}}
            <div style="display:flex; gap:1rem; margin-top:2rem; flex-wrap:wrap;">
                <a href="mailto:irsyadulibad833@email.com" class="contact-chip">
                    <i class="fas fa-envelope" style="font-size:0.75rem;"></i>
                    irsyadulibad833@email.com
                </a>
                <a href="https://github.com/Irsyad-ul" class="contact-chip">
                    <i class="fab fa-github" style="font-size:0.8rem;"></i>
                    GitHub
                </a>
                <a href="https://www.linkedin.com/in/irasyadul-ibad-43b97031a/" class="contact-chip">
                    <i class="fab fa-linkedin" style="font-size:0.8rem;"></i>
                    LinkedIn
                </a>
            </div>
        </div>  

        {{-- Right: Skills (Optimized & Compact 2-Column Grid) --}}
        <div data-aos="fade-left" data-aos-delay="100">
            <div class="section-label">Tech Stack</div>
            <h3 style="font-size:1.1rem; font-weight:600; color:#fff; margin:0.5rem 0 1.5rem;">Skills & Frameworks</h3>

            @php
            $skills = [
                ['name' => 'Laravel', 'icon' => 'fab fa-laravel', 'level' => 90, 'color' => 'amber'],
                ['name' => 'CodeIgniter', 'icon' => 'fa-solid fa-fire-flame-curved', 'level' => 90, 'color' => 'amber'],
                ['name' => 'PHP', 'icon' => 'fab fa-php', 'level' => 88, 'color' => 'violet'],
                ['name' => 'Python', 'icon' => 'fa-brands fa-python', 'level' => 88, 'color' => 'violet'],
                ['name' => 'Javascript', 'icon' => 'fab fa-js', 'level' => 88, 'color' => 'violet'],
                ['name' => 'Tailwind CSS', 'icon' => 'fab fa-css3', 'level' => 75, 'color' => 'emerald'],
                ['name' => 'MySQL', 'icon' => 'fas fa-database', 'level' => 80, 'color' => 'violet'],
                ['name' => 'Git', 'icon' => 'fab fa-git-alt', 'level' => 85, 'color' => 'emerald'],
                ['name' => 'Entry Data & Reporting', 'icon' => 'fas fa-file', 'level' => 87, 'color' => 'emerald'],
                ['name' => 'Ms.Office (Excel,Word,PPT)', 'icon' => 'fas fa-file-alt', 'level' => 90, 'color' => 'amber'],
                ['name' => 'Team Work', 'icon' => 'fas fa-users', 'level' => 95, 'color' => 'amber'],
                ['name' => 'Administrasi', 'icon' => 'fas fa-user-cog', 'level' => 89, 'color' => 'emerald'],
                ['name' => 'Problem Solving', 'icon' => 'fas fa-brain', 'level' => 89, 'color' => 'emerald'],
                ['name' => 'good communication', 'icon' => 'fas fa-comment-dots', 'level' => 90, 'color' => 'amber'],
            ];
            @endphp

            {{-- Container Diubah Menjadi Grid 2 Kolom --}}
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.2rem 1.5rem;">
               @foreach($skills as $skill)
<div class="skill-row">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.4rem;">
        <div style="display:flex; align-items:center; gap:0.6rem;">
            <i class="{{ $skill['icon'] }}" style="font-size:0.85rem; color:{{ $skill['color'] === 'violet' ? 'var(--violet)' : ($skill['color'] === 'amber' ? '#f59e0b' : 'var(--emerald)') }};"></i>
            <span style="font-size:0.85rem; font-weight:500; color:#c8d0e0;">{{ $skill['name'] }}</span>
        </div>
        <span style="font-family:'JetBrains Mono',monospace; font-size:0.72rem; color:#4a5568;">{{ $skill['level'] }}%</span>
    </div>
    <div style="height:2px; background:rgba(255,255,255,0.06); border-radius:1px; overflow:hidden;">
        <div style="height:100%; width:{{ $skill['level'] }}%; background:{{ $skill['color'] === 'violet' ? 'linear-gradient(90deg, var(--violet-dim), var(--violet))' : ($skill['color'] === 'amber' ? 'linear-gradient(90deg, #d97706, #f59e0b)' : 'linear-gradient(90deg, var(--emerald-dim), var(--emerald))') }}; border-radius:1px; box-shadow: {{ $skill['color'] === 'violet' ? '0 0 8px rgba(157,111,255,0.5)' : ($skill['color'] === 'amber' ? '0 0 8px rgba(245,158,11,0.5)' : '0 0 8px rgba(0,229,160,0.5)') }};"></div>
    </div>
</div>
@endforeach
            </div>

        </div>

    </div>
</section>