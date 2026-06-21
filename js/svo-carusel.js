///////////Карусель СВО\\\\\\\\\\\\\\\\\\
let currentIndex = 0;

function showSlideSVO(index) {
    const slides = document.querySelectorAll('.carousel-item');
    if (index >= slides.length) {
        currentIndex = 0;
    } else if (index < 0) {
        currentIndex = slides.length - 1;
    } else {
        currentIndex = index;
    }
    const offset = -currentIndex * 100;
    document.querySelector('.carousel-inner').style.transform = `translateX(${offset}%)`;
}

function nextSlideSVO() {
    showSlideSVO(currentIndex + 1);
}

function prevSlideSVO() {
    showSlideSVO(currentIndex - 1);
}

// Auto slide every 3 seconds
setInterval(() => {
    nextSlideSVO();
}, 3000);


let currentIndexLeft = 0;
let currentIndexRight = 0;

function showSlide(index, side) {
    const slides = document.querySelectorAll(`.SliderPower-side.${side} .SliderPower-item`);
    slides.forEach((slide, i) => {
        slide.classList.remove('active');
        if (i === index) {
            slide.classList.add('active');
        }
    });
}

function nextSlide(side) {
    if (side === 'left') {
        currentIndexLeft = (currentIndexLeft + 1) % document.querySelectorAll('.SliderPower-side.left .SliderPower-item').length;
        showSlide(currentIndexLeft, 'left');
    } else {
        currentIndexRight = (currentIndexRight + 1) % document.querySelectorAll('.SliderPower-side.right .SliderPower-item').length;
        showSlide(currentIndexRight, 'right');
    }
}

function prevSlide(side) {
    if (side === 'left') {
        currentIndexLeft = (currentIndexLeft - 1 + document.querySelectorAll('.SliderPower-side.left .SliderPower-item').length) % document.querySelectorAll('.SliderPower-side.left .SliderPower-item').length;
        showSlide(currentIndexLeft, 'left');
    } else {
        currentIndexRight = (currentIndexRight - 1 + document.querySelectorAll('.SliderPower-side.right .SliderPower-item').length) % document.querySelectorAll('.SliderPower-side.right .SliderPower-item').length;
        showSlide(currentIndexRight, 'right');
    }
}

// Auto slide every 3 seconds
setInterval(() => {
    nextSlide('left');
    nextSlide('right');
}, 3000);
