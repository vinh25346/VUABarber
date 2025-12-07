document.addEventListener("DOMContentLoaded", () => {
  const carousel = document.querySelector("#heroCarousel");
  const carouselInstance = bootstrap.Carousel.getOrCreateInstance(carousel);

  let startX = 0;
  let currentX = 0;
  let isDragging = false;
  const threshold = 50; // Khoảng cách tối thiểu để nhận là vuốt

  // Ngăn kéo ảnh mặc định
  carousel.querySelectorAll("img").forEach((img) => {
    img.addEventListener("dragstart", (e) => e.preventDefault());
  });

  // Khi bắt đầu kéo
  carousel.addEventListener("mousedown", (e) => {
    startX = e.clientX;
    isDragging = true;
    carouselInstance.pause(); // Tạm dừng auto slide khi đang kéo
  });

  // Khi đang kéo
  document.addEventListener("mousemove", (e) => {
    if (!isDragging) return;
    currentX = e.clientX;
  });

  // Khi thả chuột
  document.addEventListener("mouseup", (e) => {
    if (!isDragging) return;
    isDragging = false;
    const diff = startX - currentX;

    if (Math.abs(diff) > threshold) {
      if (diff > 0) {
        carouselInstance.next(); // Vuốt trái → ảnh kế
      } else {
        carouselInstance.prev(); // Vuốt phải → ảnh trước
      }
    }

    carouselInstance.cycle(); // Tiếp tục auto slide
  });
});
