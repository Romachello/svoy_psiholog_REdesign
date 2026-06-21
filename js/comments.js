// КАРУСЕЛЬ КОММЕНТАРИЕВ
document.addEventListener("DOMContentLoaded", function () {
   const items = document.querySelectorAll(".carousel-box__item");
   const reviewBox = document.querySelector(".carousel-content__review");
   const nameBox = document.querySelector(".carousel-content__name");
   const prevBtn = document.querySelector(".carousel-arrow__prev");
   const nextBtn = document.querySelector(".carousel-arrow__next");

   let currentIndex = 0;

   function setActiveItem(index) {
      items.forEach((item, i) => {
         if (i === index) {
            item.classList.add("active-carousel-item");
            item.style.display = "inline-block"; // показать только текущий
         } else {
            item.classList.remove("active-carousel-item");
            // скрывать остальные на мобилке, иначе показывать
            if (window.innerWidth <= 768) {
               item.style.display = "none";
            } else {
               item.style.display = "inline-block";
            }
         }
      });
   }

   function updateContent(index) {
      const item = items[index];
      const name = item.getAttribute("data-name");
      const review = item.getAttribute("data-review");

      // Анимация смены
      reviewBox.style.opacity = 0;
      nameBox.style.opacity = 0;

      setTimeout(() => {
         nameBox.textContent = name;
         reviewBox.textContent = review;

         reviewBox.style.opacity = 1;
         nameBox.style.opacity = 1;
      }, 300);

      setActiveItem(index);
   }

   nextBtn.addEventListener("click", () => {
      currentIndex = (currentIndex + 1) % items.length;
      updateContent(currentIndex);
   });

   prevBtn.addEventListener("click", () => {
      currentIndex = (currentIndex - 1 + items.length) % items.length;
      updateContent(currentIndex);
   });

   // В случае изменения размера окна (адаптивность)
   window.addEventListener("resize", () => {
      setActiveItem(currentIndex);
   });

   // Инициализация
   updateContent(currentIndex);
});