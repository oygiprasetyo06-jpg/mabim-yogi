const notif = document.getElementById("notification");

// tampilkan notif saat masuk
setTimeout(() => {
    notif.style.display = "block";
}, 300);

// hilangkan notif otomatis
setTimeout(() => {
    notif.style.display = "none";
}, 3000);

// interaksi menu
document.querySelectorAll(".menu-card").forEach(card => {
    card.addEventListener("click", () => {
        alert("Fitur ini masih dalam pengembangan 🚧");
    });
});
document.querySelectorAll(".card").forEach(card=>{
    card.addEventListener("click",()=>{
        alert("Detail statistik masih pengembangan 📊");
    });
});
