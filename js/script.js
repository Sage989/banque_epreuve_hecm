const ouvrir = document.getElementById("ouvrir");
const menu = document.getElementById("menu");

if (ouvrir && menu) {
    ouvrir.addEventListener("click", function () {
        const ouvert = menu.classList.toggle("voir");
        ouvrir.setAttribute("aria-expanded", ouvert ? "true" : "false");
        ouvrir.setAttribute("aria-label", ouvert ? "Fermer le menu" : "Ouvrir le menu");
    });
}
