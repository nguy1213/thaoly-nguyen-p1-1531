// Carousel setup

const slides = document.querySelectorAll(".slide");
let slideIndex = 0;

// Hides all slides
function hideSlides() {
    slides.forEach(function(slide) {
        slide.classList.remove("active-slide");
    });
}

// Shows current slide
function showSlide() {
    hideSlides();
    slides[slideIndex].classList.add("active-slide");
}

// Moves to next slide
function nextSlide() {
    slideIndex++;

    if (slideIndex >= slides.length) {
        slideIndex = 0;
    }

    showSlide();
}

if (slides.length > 0) {
    showSlide();
    setInterval(nextSlide, 3200);
}