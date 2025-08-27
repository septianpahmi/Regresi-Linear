let map;
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const userIcon = L.icon({
                iconUrl:
                    "https://unpkg.com/leaflet@1.9.3/dist/images/marker-icon.png", // default biru
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowUrl:
                    "https://unpkg.com/leaflet@1.9.3/dist/images/marker-shadow.png",
                shadowSize: [41, 41],
            });

            const lokasiIcon = L.icon({
                iconUrl:
                    "https://cdn.jsdelivr.net/gh/pointhi/leaflet-color-markers@master/img/marker-icon-red.png", // merah
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowUrl:
                    "https://unpkg.com/leaflet@1.9.3/dist/images/marker-shadow.png",
                shadowSize: [41, 41],
            });
            map = L.map("map").setView([lat, lng], 15);

            L.tileLayer(
                "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
                {}
            ).addTo(map);

            L.marker([lat, lng], {
                icon: lokasiIcon,
            })
                .addTo(map)
                .bindPopup("Lokasi Anda")
                .openPopup();

            const radius = 10000;
            L.circle([lat, lng], {
                color: "blue",
                fillColor: "#aaddff",
                fillOpacity: 0.3,
                radius: radius,
            }).addTo(map);

            fetch("/locations")
                .then((response) => response.json())
                .then((locations) => {
                    locations.forEach((loc) => {
                        const polygon = L.polygon(loc.coordinates, {
                            color: "red",
                            weight: 2,
                            fillColor: "orange",
                            fillOpacity: 0.4,
                        }).addTo(map);

                        polygon.bindPopup(`<b>${loc.name}</b>`);
                    });
                });

            // Tombol tutup sidebar
            document
                .getElementById("closeSidebar")
                .addEventListener("click", () => {
                    toggleSidebar(false); // ganti baris ini
                });
        },
        (error) => {
            alert("Gagal mengambil lokasi: " + error.message);
        }
    );
} else {
    alert("Browser tidak mendukung Geolocation.");
}
