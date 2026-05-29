<section class="hero-section" style="
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 7rem 2rem 4rem;
    position: relative;
    overflow: hidden;
    background: var(--ink);
">

    <div style="
        position: absolute; inset: 0;
        background-image:
            linear-gradient(rgba(0,229,160,0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0,229,160,0.04) 1px, transparent 1px);
        background-size: 60px 60px;
        mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 20%, transparent 100%);
        pointer-events: none;
    "></div>


    <div style="position:absolute; top:-5%; left:-10%; width:500px; height:500px; background:radial-gradient(circle, rgba(157,111,255,0.08) 0%, transparent 70%); pointer-events:none;"></div>
    <div style="position:absolute; bottom:-10%; right:-5%; width:600px; height:600px; background:radial-gradient(circle, rgba(0,229,160,0.06) 0%, transparent 70%); pointer-events:none;"></div>

    <div class="hero-grid">

   
        <div data-aos="fade-right">

            <div style="display:inline-flex; align-items:center; gap:0.5rem; margin-bottom:1.5rem; padding:0.35rem 0.9rem; border-radius:99px; border:1px solid rgba(0,229,160,0.2); background:rgba(0,229,160,0.05);">
                <span style="width:6px; height:6px; border-radius:50%; background:var(--emerald); box-shadow: 0 0 8px var(--emerald); display:inline-block;"></span>
                <span style="font-family:'JetBrains Mono',monospace; font-size:0.72rem; color:var(--emerald); letter-spacing:0.1em; text-transform:uppercase;">Available for work</span>
            </div>

            <h1>
    Hi, I'm <span>Irsyadul Ibad</span><br>
    Fullstack Developer | Building Modern Web Experiences
</h1>

            <p style="font-size:1rem; color:#7a8599; line-height:1.8; max-width:480px; margin:0 0 2.5rem;">
                Fokus menciptakan solusi digital yang elegan dan fungsional — dari arsitektur backend hingga antarmuka yang responsif dan performant.
            </p>

            <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                <a href="#portfolio" class="btn-primary">
                    Lihat Proyek
                    <i class="fas fa-arrow-right" style="font-size:0.75rem;"></i>
                </a>
               <a href="{{ asset('files/cv_Irsyadul_Ibad.pdf') }}"
   class="btn-secondary"
   target="_blank">

    View CV

</a>
            </div>

            
            <div style="display:flex; gap:2.5rem; margin-top:3rem; padding-top:2rem; border-top:1px solid var(--border);">
                <div>
                    <div style="font-size:1.6rem; font-weight:700; color:#fff; font-family:'JetBrains Mono',monospace;">2+</div>
                    <div style="font-size:0.78rem; color:#4a5568; text-transform:uppercase; letter-spacing:0.08em; margin-top:2px;">Years Exp</div>
                </div>
                <div>
                    <div style="font-size:1.6rem; font-weight:700; color:#fff; font-family:'JetBrains Mono',monospace;">10+</div>
                    <div style="font-size:0.78rem; color:#4a5568; text-transform:uppercase; letter-spacing:0.08em; margin-top:2px;">Projects</div>
                </div>
                <div>
                    <div style="font-size:1.6rem; font-weight:700; color:#fff; font-family:'JetBrains Mono',monospace;">3+</div>
                    <div style="font-size:0.78rem; color:#4a5568; text-transform:uppercase; letter-spacing:0.08em; margin-top:2px;">Frameworks</div>
                </div>
            </div>
        </div>

        <div style="display:flex; justify-content:center; align-items:center;" data-aos="fade-left">
            <div class="photo-container">
                {{-- Corner decorations --}}
                <div class="corner tl"></div>
                <div class="corner tr"></div>
                <div class="corner bl"></div>
                <div class="corner br"></div>
                <div class="ring ring-outer"></div>
<div class="ring ring-inner"></div>
<div class="orbit-dot"></div>
<div class="orbit-dot-2"></div>
<div class="scan-line"></div>

                {{-- Photo --}}
                <div class="photo-inner">
                <img src="{{ $profile->photo ? asset('images/' . $profile->photo) : 'https://placehold.co/480x480/080d17/1a2540?text=Upload+Foto' }}" 
                    alt="{{ $profile->name }}"
                    style="width:100%; height:100%; object-fit:cover; display:block; filter:grayscale(20%); transition:filter 0.5s ease;">

                <form id="photoForm" action="{{ route('profile.upload') }}" method="POST" enctype="multipart/form-data" class="absolute inset-0 flex items-center justify-center bg-black/60 opacity-0 hover:opacity-100 transition-opacity duration-300 cursor-pointer">
                    @csrf
                    <label for="profile_photo" class="cursor-pointer text-center p-4">
                        <i class="fas fa-camera text-white text-2xl mb-2 block animate-bounce"></i>
                        <span style="font-family:'JetBrains Mono',monospace; font-size:0.7rem; color:#fff;">Ganti Foto</span>
                    </label>
                    <input type="file" name="profile_photo" id="profile_photo" class="hidden" onchange="document.getElementById('photoForm').submit();">
                </form>
            </div>

                {{-- Badge --}}
                <div class="photo-badge">
                    <span style="font-family:'JetBrains Mono',monospace; font-size:0.7rem; color:var(--emerald);">@irsyadulibad_</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Scroll indicator --}}
    <div style="position:absolute; bottom:2rem; left:50%; transform:translateX(-50%); display:flex; flex-direction:column; align-items:center; gap:0.5rem; opacity:0.4;">
        <span style="font-family:'JetBrains Mono',monospace; font-size:0.65rem; letter-spacing:0.12em; color:#4a5568; text-transform:uppercase;">Scroll</span>
        <div style="width:1px; height:40px; background:linear-gradient(to bottom, #4a5568, transparent);"></div>
    </div>
</section>