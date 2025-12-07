document.addEventListener("DOMContentLoaded", function () {
  // Lặp qua tất cả section có danh sách sản phẩm
  document.querySelectorAll(".hot-products-section").forEach((section) => {
    const list = section.querySelector(".hot-product-list");
    const btnLeft = section.querySelector(".scroll-btn.left");
    const btnRight = section.querySelector(".scroll-btn.right");

    // --- Nút qua trái / phải ---
    if (btnLeft && btnRight && list) {
      btnLeft.addEventListener("click", () => {
        list.scrollBy({ left: -300, behavior: "smooth" });
      });
      btnRight.addEventListener("click", () => {
        list.scrollBy({ left: 300, behavior: "smooth" });
      });
    }

    // --- Kéo bằng chuột ---
    let isDown = false;
    let startX;
    let scrollLeft;

    if (list) {
      list.addEventListener("mousedown", (e) => {
        isDown = true;
        list.classList.add("dragging");
        startX = e.pageX - list.offsetLeft;
        scrollLeft = list.scrollLeft;
        list.style.cursor = "grabbing";
        e.preventDefault();
      });

      list.addEventListener("mouseleave", () => {
        isDown = false;
        list.classList.remove("dragging");
        list.style.cursor = "grab";
      });

      list.addEventListener("mouseup", () => {
        isDown = false;
        list.classList.remove("dragging");
        list.style.cursor = "grab";
      });

      list.addEventListener("mousemove", (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - list.offsetLeft;
        const walk = (x - startX) * 1.2;
        list.scrollLeft = scrollLeft - walk;
      });
    }
  });
});
