// Scope Variabel Gallery Berdasarkan Item Kegiatan
let currentActiveImages = [];
let currentGalleryIdx = 0;

function openGallery(clickedImgElement) {
    // 1. Cari kontainer .gallery-grid terdekat dari gambar yang sedang diklik
    const parentGrid = clickedImgElement.closest('.gallery-grid');
    
    // 2. Kumpulkan hanya gambar yang berada di dalam satu kelompok galeri tersebut
    currentActiveImages = Array.from(parentGrid.querySelectorAll('img')).map(img => img.src);
    
    // 3. Tentukan index gambar yang diklik saat ini
    currentGalleryIdx = currentActiveImages.indexOf(clickedImgElement.src);
    if (currentGalleryIdx === -1) currentGalleryIdx = 0;
    
    // 4. Tampilkan gambar ke Lightbox
    renderLightboxImage(currentGalleryIdx);
    
    // 5. Munculkan Lightbox overlay
    const lightbox = document.getElementById('expLightbox');
    lightbox.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function renderLightboxImage(idx) {
    document.getElementById('expLightboxImg').src = currentActiveImages[idx];
    document.getElementById('expLightboxCounter').textContent = `${idx + 1} / ${currentActiveImages.length}`;
}

function changeImg(direction) {
    if (currentActiveImages.length <= 1) return; // Jika gambar cuma 1, matikan fitur navigasi
    
    // Rumus circular array index loop
    currentGalleryIdx = (currentGalleryIdx + direction + currentActiveImages.length) % currentActiveImages.length;
    renderLightboxImage(currentGalleryIdx);
}

function closeGallery() {
    document.getElementById('expLightbox').style.display = 'none';
    document.getElementById('expLightboxImg').src = '';
    document.body.style.overflow = '';
}

// Handler Keyboard Event Shortcut
document.addEventListener('keydown', function(event) {
    const lightbox = document.getElementById('expLightbox');
    if (lightbox.style.display !== 'flex') return;
    
    if (event.key === 'Escape') closeGallery();
    if (event.key === 'ArrowLeft') changeImg(-1);
    if (event.key === 'ArrowRight') changeImg(1);
});