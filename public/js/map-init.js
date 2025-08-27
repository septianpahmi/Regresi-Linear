document.addEventListener("DOMContentLoaded", () => {
    const map = L.map("map").setView([-6.816, 107.1336], 18);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap contributors",
    }).addTo(map);

    dataTanah.forEach(function (tanah) {
        const coords = tanah.coordinates.map((c) => [
            parseFloat(c.longitude),
            parseFloat(c.latitude),
        ]);
        const polygon = L.polygon(coords, {
            color: "blue",
            fillColor: "lightblue",
            fillOpacity: 0.5,
        }).addTo(map);
        map.fitBounds(polygon.getBounds());

        polygon.on("click", () => {
            // showSidebar(tanah);
            document
                .getElementById("closeSidebar")
                .addEventListener("click", () => {
                    const sidebar = document.getElementById("sidebarMenu");
                    const main = document.getElementById("navbar");

                    sidebar.classList.add("translate-x-full");

                    main?.classList.remove("max-w-3xl");
                    main?.classList.remove("left-1/3");
                });
            document.getElementById("deskripsi").innerText =
                tanah.description || "-";

            document
                .getElementById("luasTanah")
                .addEventListener("change", function () {
                    const selectedValue = this.value;
                    const display = (document.getElementById(
                        "luas-tanah"
                    ).innerText = `${selectedValue}/m²` || "-");
                });
            const sertifikatInput = document.getElementById("sertifikatInput");
            const luasBangunanInput = document.getElementById("luasBangunan");
            const hargaDisplay = document.getElementById("harga");
            const subMarkup = document.querySelector("#harga + sub");
            const displaySertifikat = document.getElementById("sertifikat");
            const displayluastanah = document.getElementById("sertifikat");
            const displayLuasBangunan =
                document.getElementById("luas-bangunan");

            function updateHarga() {
                const sertifikatValue = sertifikatInput.value;
                const luasBangunanValue = parseFloat(luasBangunanInput.value);
                const basePrice = Number(tanah.price_per_m2);

                displaySertifikat.innerText = sertifikatValue;
                displayLuasBangunan.innerText =
                    isNaN(luasBangunanValue) || luasBangunanValue <= 0
                        ? "-"
                        : `${luasBangunanValue}/m²`;

                document.querySelector("#harga + sub")?.remove();

                let markup = 0;

                const hasSertifikat = sertifikatValue === "Ya";
                const hasLuas =
                    !isNaN(luasBangunanValue) && luasBangunanValue > 0;

                if (hasSertifikat && hasLuas) {
                    markup = basePrice * 0.2;
                } else if (hasSertifikat || hasLuas) {
                    markup = basePrice * 0.1;
                }

                const finalPrice = basePrice + markup;

                hargaDisplay.innerText = `Rp ${finalPrice.toLocaleString()}/m²`;

                if (markup > 0) {
                    const sub = document.createElement("sub");
                    sub.innerHTML = `<sub class="text-sm text-red-500">+ ${
                        markup === basePrice * 0.2 ? "20%" : "10%"
                    }</sub>`;
                    hargaDisplay.after(sub);
                }
            }

            sertifikatInput.addEventListener("change", updateHarga);
            luasBangunanInput.addEventListener("change", updateHarga);
            document.getElementById("foto-lokasi").src =
                `/LandImage/${tanah.image}` || "";
            document.getElementById("foto-lokasi").classList.remove("hidden");
            document.getElementById("year").innerText = tanah.year || "-";
            document.getElementById("nama-lokasi").innerText =
                tanah.location_name || "-";
            document.getElementById("sertifikat").innerText =
                tanah.sertifikasi || "-";
            document.getElementById("luas-tanah").innerText = tanah.luas_tanah
                ? `${tanah.luas_tanah}/m²`
                : "-";
            document.getElementById("luas-bangunan").innerText =
                tanah.luas_bangunan ? `${tanah.luas_bangunan}/m²` : "-";
            // prediksi-harga
            window.selectedLocationName = tanah.location_name;
            document
                .getElementById("predikButton")
                .addEventListener("click", function () {
                    const year = document.getElementById("predikInput").value;
                    const location_name = window.selectedLocationName;
                    fetch("/prediksi-harga", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute("content"),
                        },
                        body: JSON.stringify({
                            year: year,
                            location_name: location_name,
                        }),
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.predicted_price) {
                                document.getElementById(
                                    "prediksiHasil"
                                ).innerHTML = `<p>
                                                        Berdasarkan perhitungan metode <strong>Regresi Linear</strong>, prediksi harga tanah di 
                                                        <strong>${
                                                            data.location_name
                                                        }</strong> pada tahun <strong>${
                                    data.year
                                }</strong> diperkirakan:
                                                    </p>
                                                    <h1 class="font-bold text-blue-700 text-2xl text-center mt-2 mb-2">
                                                        Rp ${Number(
                                                            data.predicted_price
                                                        ).toLocaleString(
                                                            "id-ID"
                                                        )}/m²
                                                    </h1>
                                                    <p class="text-gray-400 text-sm text-center">
                                                        *Harga tersebut belum termasuk markup yang tertera.
                                                    </p>`;
                            } else {
                                document.getElementById(
                                    "prediksiHasil"
                                ).innerHTML = `<span class="text-red-600">Data tidak cukup untuk melakukan prediksi.</span>`;
                            }
                        })
                        .catch((error) => {
                            document.getElementById(
                                "prediksiHasil"
                            ).innerHTML = `<span class="text-red-600">Terjadi kesalahan saat memproses prediksi.</span>`;
                            console.error("Error:", error);
                        });
                });

            window.selectedLocationName = tanah.location_name;
            document
                .getElementById("countButton")
                .addEventListener("click", function () {
                    const sertifikatInput =
                        document.getElementById("sertifikatInput").value;
                    const luasTanah =
                        parseFloat(
                            document.getElementById("luasTanah").value
                        ) || 0;
                    const luasBangunan =
                        parseFloat(
                            document.getElementById("luasBangunan").value
                        ) || 0;
                    const location_name = window.selectedLocationName;

                    fetch("/hitung-harga", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute("content"),
                        },
                        body: JSON.stringify({
                            location_name,
                            sertifikatInput,
                            luasTanah,
                            luasBangunan,
                        }),
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            const resultEl =
                                document.getElementById("hitungHasil");
                            if (data.finalCount) {
                                resultEl.innerHTML = `
                                    <h1 class="font-bold text-blue-700 text-2xl text-center mt-2 mb-2">
                                        Rp ${Number(
                                            data.finalCount
                                        ).toLocaleString("id-ID")}
                                    </h1>
                                    <p class="text-gray-400 text-sm text-center">
                                        *Harga tersebut sudah termasuk markup yang tertera.
                                    </p>`;
                            } else {
                                resultEl.innerHTML = `<span class="text-red-600">Data tidak cukup untuk melakukan hitung.</span>`;
                            }
                        })
                        .catch((error) => {
                            document.getElementById(
                                "hitungHasil"
                            ).innerHTML = `<span class="text-red-600">Terjadi kesalahan saat menghitung harga.</span>`;
                            console.error("Fetch error:", error);
                        });
                });
            toggleSidebar(true);
        });

        dataTanah.push(tanah);
    });
});
