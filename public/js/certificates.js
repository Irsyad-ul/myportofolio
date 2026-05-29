document.addEventListener("DOMContentLoaded", function () {

    const track = document.getElementById("certTrack");
    const cards = Array.from(
        track.getElementsByClassName("cert-card-3d")
    );

    const progressLine =
        document.getElementById("certProgressLine");

    let currentIndex = 0;

    function updateSlider() {

        const totalCards = cards.length;

        cards.forEach((card, i) => {

            let offset = i - currentIndex;

            if (offset < -Math.floor(totalCards / 2)) {
                offset += totalCards;
            }

            if (offset > Math.floor(totalCards / 2)) {
                offset -= totalCards;
            }

            const absOffset = Math.abs(offset);

            if (absOffset <= 2) {

                card.style.visibility = "visible";

                card.style.opacity =
                    absOffset === 0
                        ? "1"
                        : absOffset === 1
                        ? "0.6"
                        : "0.2";

                let translateX = offset * 260;
                let translateZ = -absOffset * 140;
                let rotateY = offset * -22;

                let scale =
                    absOffset === 0
                        ? 1
                        : absOffset === 1
                        ? 0.88
                        : 0.78;

                card.style.transform = `
                    translateX(${translateX}px)
                    translateZ(${translateZ}px)
                    rotateY(${rotateY}deg)
                    scale(${scale})
                `;

                card.style.zIndex = 10 - absOffset;

            } else {

                card.style.visibility = "hidden";
                card.style.opacity = "0";
            }
        });

        progressLine.style.width =
            `${((currentIndex + 1) / totalCards) * 100}%`;
    }

    window.moveSlide = function (direction) {

        currentIndex =
            (currentIndex + direction + cards.length)
            % cards.length;

        updateSlider();
    };

    updateSlider();
});

/* =========================
   Certificate Modal
========================= */

function openCertificate(imageSrc) {

    const modal = document.getElementById("certModal");
    const modalImage = document.getElementById("certModalImage");

    modalImage.src = imageSrc;

    modal.classList.add("active");

    document.body.style.overflow = "hidden";
}

function closeCertificate() {

    const modal = document.getElementById("certModal");

    modal.classList.remove("active");

    document.body.style.overflow = "auto";
}

/* Close ketika klik background */
document.getElementById("certModal")
.addEventListener("click", function(e) {

    if (e.target.id === "certModal") {
        closeCertificate();
    }
});