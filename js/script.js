// ===============================
// SCROLL SUAVE
// ===============================
document.querySelectorAll('nav a').forEach(link => {
  link.addEventListener('click', function(e) {
    const targetId = this.getAttribute('href');

    if (targetId.startsWith("#")) {
      e.preventDefault();
      const target = document.querySelector(targetId);

      if (target) {
        target.scrollIntoView({
          behavior: 'smooth'
        });
      }
    }
  });
});


// ===============================
// MENÚ ACTIVO AL HACER SCROLL
// ===============================
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll("nav a");

window.addEventListener("scroll", () => {
  let current = "";

  sections.forEach(section => {
    const sectionTop = section.offsetTop - 120;
    if (scrollY >= sectionTop) {
      current = section.getAttribute("id");
    }
  });

  navLinks.forEach(a => {
    a.classList.remove("active");
    if (a.getAttribute("href") === "#" + current) {
      a.classList.add("active");
    }
  });
});


// ===============================
// ANIMACIÓN DE APARICIÓN (CARDS)
// ===============================
const cards = document.querySelectorAll(".card");

const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add("visible");
    }
  });
}, {
  threshold: 0.2
});

cards.forEach(card => {
  observer.observe(card);
});


// ===============================
// BOTÓN VOLVER ARRIBA
// ===============================
const btnTop = document.createElement("button");
btnTop.innerHTML = "↑";
btnTop.style.position = "fixed";
btnTop.style.bottom = "20px";
btnTop.style.right = "20px";
btnTop.style.padding = "10px 15px";
btnTop.style.border = "none";
btnTop.style.borderRadius = "10px";
btnTop.style.background = "#4db6ac";
btnTop.style.color = "white";
btnTop.style.cursor = "pointer";
btnTop.style.display = "none";
btnTop.style.zIndex = "1000";

document.body.appendChild(btnTop);

window.addEventListener("scroll", () => {
  btnTop.style.display = window.scrollY > 300 ? "block" : "none";
});

btnTop.addEventListener("click", () => {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
});


// ===============================
// MODO OSCURO
// ===============================
const toggleDark = document.createElement("button");
toggleDark.innerHTML = "🌙";
toggleDark.style.position = "fixed";
toggleDark.style.top = "20px";
toggleDark.style.right = "20px";
toggleDark.style.padding = "8px 12px";
toggleDark.style.border = "none";
toggleDark.style.borderRadius = "10px";
toggleDark.style.background = "#0f2f2d";
toggleDark.style.color = "white";
toggleDark.style.cursor = "pointer";
toggleDark.style.zIndex = "1000";

document.body.appendChild(toggleDark);

toggleDark.addEventListener("click", () => {
  document.body.classList.toggle("dark");
});


// ===============================
// EFECTO HOVER MEJORADO (IMÁGENES)
// ===============================
document.querySelectorAll(".card").forEach(card => {
  card.addEventListener("mouseenter", () => {
    card.style.transform = "translateY(-8px) scale(1.03)";
  });

  card.addEventListener("mouseleave", () => {
    card.style.transform = "translateY(0) scale(1)";
  });
});