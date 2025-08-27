function toggleSidebar(show) {
    const sidebar = document.getElementById("sidebarMenu");
    const main = document.getElementById("navbar");

    if (show) {
        sidebar.classList.remove("translate-x-full");
        main?.classList.add("max-w-3xl");
        main?.classList.add("left-1/3");
    } else {
        sidebar.classList.add("translate-x-full");
        main?.classList.remove("max-w-3xl");
        main?.classList.remove("left-1/3");
    }
}
// fungsi untuk update sidebar detail lokasi
