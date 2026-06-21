// БУРГЕР МЕНЮ:
document.addEventListener("DOMContentLoaded", function () {
   const burger = document.getElementById("burger-icon");
   const menu = document.getElementById("mobile-menu");
   const closeBtn = document.getElementById("close-menu");

   burger.addEventListener("click", () => {
      menu.classList.add("active");
      document.body.classList.add("body-lock"); // блокируем прокрутку
   });

   closeBtn.addEventListener("click", () => {
      menu.classList.remove("active");
      document.body.classList.remove("body-lock"); // разблокируем прокрутку
   });

   menu.querySelectorAll("a").forEach(link => {
      link.addEventListener("click", () => {
         menu.classList.remove("active");
         document.body.classList.remove("body-lock"); // разблокируем прокрутку
      });
   });
});