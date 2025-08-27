function applyFilters() {
    const search = document.getElementById("searchInput").value;
    const year = document.getElementById("tahunFilter").value;

    const params = new URLSearchParams({
        search,
        year,
    });

    fetch("/filtered-locations?" + params.toString())
        .then((response) => response.json())
        .then((filtered) => {
            renderPolygons(filtered);
        })
        .catch((error) => {
            console.error("Error saat memuat data filter:", error);
        });
}

document.getElementById("searchInput").addEventListener("input", applyFilters);
document.getElementById("tahunFilter").addEventListener("change", applyFilters);
