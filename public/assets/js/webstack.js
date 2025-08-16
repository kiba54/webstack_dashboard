
  window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });


  $(document).ready(function () {
    const counterUp = window.counterUp.default;
    const counters = document.querySelectorAll('[data-toggle="counter-up"]');
    counters.forEach(counter => {
        new Waypoint({
            element: counter,
            handler: function () {
                counterUp(counter, { duration: 1000, delay: 10 });
                this.destroy();
            },
            offset: 'bottom-in-view',
        });
    });
});


$('#news-carousel').owlCarousel({
    loop: true,
    autoplay: true,
    autoplayTimeout: 4000,
    autoplayHoverPause: false,
    animateOut: 'fadeOut',
    animateIn: 'fadeIn',
    smartSpeed: 800,
    margin: 10,
    responsive: {
      0: {
        items: 1
      },
      600: {
        items: 1
      },
      1000: {
        items: 1
      }
    }
  });

//   let currentIndex = 0;
// const slides = document.querySelector('.slides');
// const cards = document.querySelectorAll('.testimonial-card');
// const totalSlides = cards.length;

// function showNextSlide() {
//   currentIndex = (currentIndex + 1) % totalSlides;
//   slides.style.transform = `translateX(-${currentIndex * 100}%)`; // ✅ use backticks here
// }

// setInterval(showNextSlide, 5000); // Slides every 5 seconds
