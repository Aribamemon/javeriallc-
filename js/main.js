function toggleSidebar()
 { document.getElementById("customSidebar").classList.add("active"); } 
 function closeSidebar()
  { document.getElementById("customSidebar").classList.remove("active"); }







  document.addEventListener('DOMContentLoaded', function () {
    new Swiper('.mySwiper', {
      loop: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev'
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true
      }
    });
  });

const swiper = new Swiper(".techSwiper", {
  slidesPerView: 5,
  spaceBetween: 20,
  grid: {
    rows: 2,
    fill: "row"
  },
  navigation: {
    nextEl: ".tech-next",
    prevEl: ".tech-prev"
  },
  breakpoints: {
    320: {
      slidesPerView: 2,
      spaceBetween: 10,
      grid: { rows: 2 }
    },
    640: {
      slidesPerView: 3,
      spaceBetween: 15,
      grid: { rows: 2 }
    },
    1024: {
      slidesPerView: 5,
      spaceBetween: 20,
      grid: { rows: 2 }
    }
  }
});


document.querySelectorAll('.footer-col a').forEach(link => {
  link.addEventListener('click', e => {
    if (link.getAttribute('href') === '#') {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  });
});
// product

// 🔁 Change Main Product Image
function changeImage(el) {
  const mainImg = document.getElementById("mainProductImage");
  mainImg.src = el.src;
}


// 📖 Toggle Product Description
function toggleDesc() {
  const body = document.getElementById("descBody");
  const arrow = document.getElementById("arrow");

  if (body.style.display === "block") {
    body.style.display = "none";
    arrow.textContent = "▼";
  } else {
    body.style.display = "block";
    arrow.textContent = "▲";
  }
}


// ➕➖ Change Quantity
function changeQty(amount) {
  const qtyInput = document.getElementById("qty");
  let current = parseInt(qtyInput.value);

  current += amount;

  if (current < 1) current = 1;

  qtyInput.value = current;
}


