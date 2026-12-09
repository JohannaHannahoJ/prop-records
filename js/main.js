const navbarToggler = document.querySelector(".navbar-toggler");
const navbarCollapse = document.querySelector(".main-nav");

navbarToggler.addEventListener("click", () => {
    const isExpanded = navbarToggler.getAttribute("aria-expanded") === "true";

    navbarToggler.setAttribute("aria-expanded", !isExpanded);
    navbarCollapse.classList.toggle("show");
});