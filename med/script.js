const revealItems = document.querySelectorAll(".card, .btn");

const revealOnScroll = () => {
  const trigger = window.innerHeight * 0.9;

  revealItems.forEach((item) => {
    const top = item.getBoundingClientRect().top;
    if (top < trigger) {
      item.style.opacity = "1";
      item.style.transform = "translateY(0)";
    }
  });
};

revealItems.forEach((item) => {
  item.style.opacity = "0";
  item.style.transform = "translateY(14px)";
  item.style.transition += ", opacity 420ms ease, transform 420ms ease";
});

window.addEventListener("load", revealOnScroll);
window.addEventListener("scroll", revealOnScroll);
