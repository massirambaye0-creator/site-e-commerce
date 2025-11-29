 const menuBtn = document.querySelector(".menu-btn");
const nav = document.querySelector("header nav");

if (menuBtn) {
    menuBtn.addEventListener("click", () => {
        nav.classList.toggle("open");
    });
}


document.querySelectorAll(".delete-btn").forEach(btn => {
    btn.addEventListener("click", function (e) {
        const confirmDelete = confirm("Voulez-vous vraiment supprimer cet élément ?");
        if (!confirmDelete) {
            e.preventDefault();
        }
    });
});


document.querySelectorAll("a[href^='#']").forEach(anchor => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({
                behavior: "smooth"
            });
        }
    });
});


const produits = document.querySelectorAll(".produit");

produits.forEach(card => {
    card.addEventListener("mouseenter", () => {
        card.style.transform = "translateY(-5px)";
        card.style.transition = "0.3s";
    });

    card.addEventListener("mouseleave", () => {
        card.style.transform = "translateY(0)";
    });
});


const formSuccess = document.querySelector(".success-message");

if (formSuccess) {
    setTimeout(() => {
        formSuccess.style.opacity = "0";
        setTimeout(() => formSuccess.remove(), 500);
    }, 3000); 
}
