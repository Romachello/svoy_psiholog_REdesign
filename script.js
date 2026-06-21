var modalWindow = document.querySelector(".modal"),
    modalOpen = document.querySelector("[data-modal]"),
    modalClose = document.querySelector("[data-modal-close]");
modalLinks = document.querySelectorAll(".nav__link-modal");

modalOpen.addEventListener('click', () => {
    modalWindow.style.display = "block";
});

modalClose.addEventListener('click', () => {
    modalWindow.style.display = "none";
});

modalWindow.addEventListener('click', () => {
    modalLinks.forEach(element => {
        element.addEventListener('click', () => {
            modalWindow.style.display = "none";
        });
    });
});
////////////////////////Слайдер\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slider__item');
    let currIndex = 0;

    function showNextSlide() {
        slides[currIndex].classList.remove('active');
        currIndex = (currIndex + 1) % slides.length;
        slides[currIndex].classList.add('active');
    }

    setInterval(showNextSlide, 4000); // Переключение каждые 4 секунды

    // Изначально показываем первый слайд
    slides[currIndex].classList.add('active');
});



// Отзывы
///////////Карусель СВО\\\\\\\\\\\\\\\\\\
// let currentIndex = 0;

// function showSlideSVO(index) {
//     const slides = document.querySelectorAll('.carousel-item');
//     if (index >= slides.length) {
//         currentIndex = 0;
//     } else if (index < 0) {
//         currentIndex = slides.length - 1;
//     } else {
//         currentIndex = index;
//     }
//     const offset = -currentIndex * 100;
//     document.querySelector('.carousel-inner').style.transform = `translateX(${offset}%)`;
// }

// function nextSlideSVO() {
//     showSlideSVO(currentIndex + 1);
// }

// function prevSlideSVO() {
//     showSlideSVO(currentIndex - 1);
// }

// // Auto slide every 3 seconds
// setInterval(() => {
//     nextSlideSVO();
// }, 3000);


// let currentIndexLeft = 0;
// let currentIndexRight = 0;

// function showSlide(index, side) {
//     const slides = document.querySelectorAll(`.SliderPower-side.${side} .SliderPower-item`);
//     slides.forEach((slide, i) => {
//         slide.classList.remove('active');
//         if (i === index) {
//             slide.classList.add('active');
//         }
//     });
// }

// function nextSlide(side) {
//     if (side === 'left') {
//         currentIndexLeft = (currentIndexLeft + 1) % document.querySelectorAll('.SliderPower-side.left .SliderPower-item').length;
//         showSlide(currentIndexLeft, 'left');
//     } else {
//         currentIndexRight = (currentIndexRight + 1) % document.querySelectorAll('.SliderPower-side.right .SliderPower-item').length;
//         showSlide(currentIndexRight, 'right');
//     }
// }

// function prevSlide(side) {
//     if (side === 'left') {
//         currentIndexLeft = (currentIndexLeft - 1 + document.querySelectorAll('.SliderPower-side.left .SliderPower-item').length) % document.querySelectorAll('.SliderPower-side.left .SliderPower-item').length;
//         showSlide(currentIndexLeft, 'left');
//     } else {
//         currentIndexRight = (currentIndexRight - 1 + document.querySelectorAll('.SliderPower-side.right .SliderPower-item').length) % document.querySelectorAll('.SliderPower-side.right .SliderPower-item').length;
//         showSlide(currentIndexRight, 'right');
//     }
// }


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

// Отзывы

$(document).ready(function(){
	function liteCarousel(obj, block, item) {
		var parent = $(obj).parents(),
			items  = parent.find(block + ' ' + item),
			first  = parent.find(block + ' ' + item + ':eq(0)');
			options = {
				speed: 500,
			};
		
		if(first.is(':animated')) {
			return;
		}
		
		parent.find(block + ' ' + item).stop(true, true);

		if ($(obj).hasClass('carousel-arrow__prev')) {
		
			elem = parent.find(block + ' ' + item + ':eq(0)');
			
			elem.find('i').animate({
				top: items.eq(1).find('i').css('top')
			}, options.speed);
				
			items.eq(1).find('i').animate({
				top: items.eq(0).find('i').css('top')
			}, options.speed);
		
			elem.animate({
				marginRight: 0 - elem.width()
			}, options.speed, function() {
				elem.css('margin-right', 0).appendTo(elem.parent());
			});
			curr = items.eq(1)[0].dataset;
		} else {

			elem = items.last();
			
			elem.find('i').animate({
				top: items.eq(0).find('i').css('top')
			}, options.speed);
				
			items.eq(0).find('i').animate({
				top: items.eq(1).find('i').css('top')
			}, options.speed);
		
			elem.prependTo(elem.parent()).css('margin-right','-'+elem.width()+'px').animate({marginRight:0}, options.speed);
			
			curr = elem[0].dataset;
		}
		
		// меняем текст отзывов
		review = $(obj).parents('.carousel');
		$.each(curr, function( key, value ) {
			review.find('.carousel-content__' + key).text(value);
		});
		
		items.each(function(i,elem) {
			$(elem).attr('data-id',i+1);
		});
		
	}

	$(document).on('click', '.carousel-arrow__prev, .carousel-arrow__next', function(e) {
		liteCarousel(this,'.carousel-box','.carousel-box__item');
	});
});

/*Сертификаты карусель */
window.addEventListener("load", () => {
	var carousels = document.querySelectorAll(".carousel-3d");
	for (var i = 0; i < carousels.length; i++) {
		carousel(carousels[i]);
	}
});
function carousel(root) {
	var figure = root.querySelector("figure"),
    nav = root.querySelector("nav"),
    images = figure.children,
    n = images.length,
    gap = root.dataset.gap || 0,
    bfc = "bfc" in root.dataset,
    theta = 2 * Math.PI / n,
    currImage = 0;
	setupCarousel(n, parseFloat(getComputedStyle(images[0]).width));
	window.addEventListener("resize", () => {
		setupCarousel(n, parseFloat(getComputedStyle(images[0]).width));
	});
	setupNavigation();
	function setupCarousel(n, s) {
		var apothem = s / (2 * Math.tan(Math.PI / n));
		figure.style.transformOrigin = `50% 50% ${-apothem}px`;
		for (var i = 0; i < n; i++) images[i].style.padding = `0 ${gap}px`;
		for (i = 0; i < n; i++) {
			images[i].style.transformOrigin = `50% 50% ${-apothem}px`;
			images[i].style.transform = `rotateY(${i * theta}rad)`;
		}
		if (bfc)
		for (i = 0; i < n; i++) images[i].style.backfaceVisibility = "hidden";
		rotateCarousel(currImage);
	}
	function setupNavigation() {
		nav.addEventListener("click", onClick, true);
		function onClick(e) {
			e.stopPropagation();
			var t = e.target;
			if (t.tagName.toUpperCase() != "BUTTON") return;
			if (t.classList.contains("next")) {
				currImage++;
				} else {
				currImage--;
			}
			rotateCarousel(currImage);
		}
	}
	function rotateCarousel(imageIndex) {
		figure.style.transform = `rotateY(${imageIndex * -theta}rad)`;
	}
	var xClick;
	var mouseDown;
	/* Смена слайдов мышкой */	
	figure.onmousedown = (event) => {
		xClick = event.pageX;
		mouseDown = true;
	};
	figure.onmouseup = (event) => {
		mouseDown = false;
	};	
	figure.onmousemove = (event) => {
		if (mouseDown) {
			var xMove = event.pageX;
			if (Math.floor(xClick - xMove) > 5) {
				currImage++;
				rotateCarousel(currImage);
				mouseDown = false;
			}
			else if (Math.floor(xClick - xMove) < -5) {
				currImage--;
				rotateCarousel(currImage);
				mouseDown = false;
			}
		}
	};
	/* Смена слайдов пальцем */	
	figure.ontouchstart = (event) => {
		xClick = event.changedTouches[0].pageX;
		mouseDown = true;
	};
	figure.ontouchend = (event) => {
		mouseDown = false;
	};	
	figure.ontouchmove = (event) => {
		if (mouseDown) {
			var xMove = event.changedTouches[0].pageX;
			if (Math.floor(xClick - xMove) > 5) {
				currImage++;
				rotateCarousel(currImage);
				mouseDown = false;
			}
			else if (Math.floor(xClick - xMove) < -5) {
				currImage--;
				rotateCarousel(currImage);
				mouseDown = false;
			}
		}
	};
}

let cur;
function showcur() {
	cur = setInterval(function() {
		currImage++;
		rotateCarousel(currImage);
	}, 4000);
}
function clearcur() {
	clearInterval(cur);
}
root.onmouseover  = function() {
	clearcur();
}  
root.onmouseout  = function() {
	showcur();
} 	
showcur();