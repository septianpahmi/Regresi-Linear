@extends('users.layouts.app')

@section('title', 'Peta Harga Tanah')

@section('content')
    <div id="map"></div>
    <div id="sidebarMenu"
        class="fixed top-0 right-0 w-1/3 h-full bg-white shadow-xl z-[9999] p-0 overflow-y-auto transform translate-x-full transition-transform duration-300 ease-in-out">
        <button id="closeSidebar"
            class="absolute top-2 right-4 text-2xl font-bold items-center bg-white w-15 h-15 rounded-full text-gray-600 hover:text-red-500">&nbsp;&times;&nbsp;</button>
        <img id="foto-lokasi" src="" alt="Foto Lokasi" class="w-full h-48 p-0 object-cover hidden" />
        <div class="p-6">
            <h2 class="font-semibold mb-2">Detail Lokasi</h2>

            <h2 id="nama-lokasi" class="font-semibold text-2xl"></h2>
            <hr class="my-4">
            <h2 class="font-semibold">Harga /m²</h2>
            <p class="mb-4"> <strong class="font-bold text-4xl" id="harga"></strong> <sub class="text-red-500"></sub>
            </p>
            <div class="flex flex-row justify-between mb-4">
                <div class="flex flex-col items-center">
                    <p class="font-semibold text-2xl text-blue-500"><i class="bx bx-certification"></i></p>
                    <p class="text-blue-500">Sertifikat</p>
                    <p id="sertifikat" class="font-bold text-xl text-blue-500"></p>
                </div>
                <div class="flex flex-col items-center">
                    <p class="font-semibold text-2xl text-blue-500"><i class="bx bx-ruler"></i></p>
                    <p class="text-blue-500">Luas Tanah</p>
                    <p id="luas-tanah" class="font-bold text-xl text-blue-500"></p>
                </div>
                <div class="flex flex-col items-center">
                    <p class="font-semibold text-2xl text-blue-500"><i class="bx bx-home-alt-2"></i></p>
                    <p class="text-blue-500">Luas Bangunan</p>
                    <p id="luas-bangunan" class="font-bold text-xl text-blue-500">80/m²</p>
                </div>
            </div>
            <p><span class="font-semibold">Tahun</span></p>
            <p class="mb-4"><span id="year" class="text-gray-700"></span></p>
            <p><span class="font-semibold">Deskripsi</span></p>
            <p class="mb-4"><span id="deskripsi" class="text-gray-700"></span></p>
            <hr class="border-t border-gray-200 mb-4">
            <div class="flex flex-col mb-2">
                <label for="sertifikatInput" class="text-gray-800">Sertifikat</label>
                <select type="text" id="sertifikatInput" name="sertifikat"
                    class="px-4 py-2 border rounded-lg shadow-sm focus:outline-none w-full md:w-full mb-1">
                    <option value="Ya">Silahkan Pilih</option>
                    {{-- <option value="Ya">Ya</option> --}}
                    <option value="Tidak">Tidak</option>
                </select>
            </div>
            <div class="flex flex-col md:flex-row gap-2 w-full md:w-auto">
                <div class="flex flex-col">
                    <label for="luasTanah" class="text-gray-800">Luas Tanah</label>
                    <input type="text" id="luasTanah" name="luas_tanah" placeholder="100"
                        class="px-4 py-2 border rounded-lg shadow-sm focus:outline-none w-full md:w-full mb-1" />
                </div>
                <div class="flex flex-col mb-2">
                    <label for="luasBangunan" class="text-gray-800">Luas Bangunan</label>
                    <input type="text" id="luasBangunan" name="luas_bangunan" placeholder="100"
                        class="px-4 py-2 border rounded-lg shadow-sm focus:outline-none w-full md:w-full mb-1" />
                </div>
            </div>
            <div class="flex flex-col mb-2">
                <button id="countButton"
                    class="px-4 py-2 w-full md:w-full rounded-lg shadow-sm bg-blue-500 mb-2 hover:bg-blue-700 text-white font-semibold"
                    type="button"> Hitung</button>
            </div>
            <div id="hitungHasil" class="mt-3 text-gray-500 font-sm mb-4"></div>
            <hr class="border-t border-gray-200 mb-4">
            <h3 class="font-semibold mb-1">Prediksi Harga</h3>
            <div class="flex flex-col md:flex-col gap-2 w-full md:w-auto">
                <input type="text" id="predikInput" maxlength="4" name="year" placeholder="2025"
                    class="px-4 py-2 border rounded-lg shadow-sm focus:outline-none w-full md:w-full mb-1" />
                <button id="predikButton"
                    class="px-4 py-2 w-full md:w-full rounded-lg shadow-sm bg-blue-500 mb-2 hover:bg-blue-700 text-white font-semibold"
                    type="button"> Prediksi</button>
                <div id="prediksiHasil" class="mt-3 text-gray-500 font-sm"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

    <script>
        var map = L.map('map').setView([-6.8160, 107.1336], 18);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var coordinates = @json($coordinates);
        var dataTanah = @json($data);

        dataTanah.forEach(function(tanah) {
            var coords = tanah.coordinates.map(c => [
                parseFloat(c.longitude),
                parseFloat(c.latitude)
            ]);
            var polygon = L.polygon(coords, {
                color: 'blue',
                fillColor: 'lightblue',
                fillOpacity: 0.5
            }).addTo(map);
            map.fitBounds(polygon.getBounds());

            polygon.on("click", () => {
                document.getElementById("closeSidebar").addEventListener("click", () => {
                    const sidebar = document.getElementById("sidebarMenu");
                    const main = document.getElementById("navbar");
                    sidebar.classList.add("translate-x-full");
                    main?.classList.remove("max-w-3xl");
                    main?.classList.remove("left-1/3");
                });
                document.getElementById("deskripsi").innerText =
                    tanah.description || "-";
                document.getElementById("luasTanah")
                    .addEventListener("change", function() {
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
                        isNaN(luasBangunanValue) || luasBangunanValue <= 0 ?
                        "-" :
                        `${luasBangunanValue}/m²`;

                    document.querySelector("#harga + sub")?.remove();

                    // let markup = 0;
                    let finalPrice = basePrice;
                    let markupText = "";
                    const hasSertifikat = sertifikatValue === "Ya";
                    const hasMinusSertifikat = sertifikatValue === "Tidak";
                    const hasLuas = !isNaN(luasBangunanValue) && luasBangunanValue > 0;

                    if (hasMinusSertifikat && hasLuas) {
                        finalPrice = basePrice * 1.1; // -10%
                        markupText = "+10%";
                    } else if (hasSertifikat && hasLuas) {
                        finalPrice = basePrice * 1.2; // +20%
                        markupText = "+20%";
                    } else if (hasLuas) {
                        finalPrice = basePrice * 1.2; // +20%
                        markupText = "+20%";
                    } else if (hasMinusSertifikat) {
                        finalPrice = basePrice * 0.9; // -10%
                        markupText = "-10%";
                    }

                    hargaDisplay.innerText = `Rp ${finalPrice.toLocaleString()}/m²`;

                    if (markupText) {
                        const sub = document.createElement("sub");
                        sub.innerHTML = `<sub class="text-sm text-red-500">${markupText}</sub>`;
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
                // document.getElementById("harga").innerText =
                //     `Rp ${tanah.price_per_m2}/m²` || "-";
                document.getElementById("sertifikat").innerText =
                    tanah.sertifikasi || "Ya";
                document.getElementById("luas-tanah").innerText = tanah.luas_tanah ?
                    `${tanah.luas_tanah}/m²` :
                    "-";
                document.getElementById("luas-bangunan").innerText =
                    tanah.luas_bangunan ? `${tanah.luas_bangunan}/m²` : "-";
                // prediksi-harga
                window.selectedLocationName = tanah.location_name;
                document
                    .getElementById("predikButton")
                    .addEventListener("click", function() {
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
                                                            location_name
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
                                        ).innerHTML =
                                        `<span class="text-red-600">Data tidak cukup untuk melakukan prediksi.</span>`;
                                }
                            })
                            .catch((error) => {
                                document.getElementById(
                                        "prediksiHasil"
                                    ).innerHTML =
                                    `<span class="text-red-600">Terjadi kesalahan saat memproses prediksi.</span>`;
                                console.error("Error:", error);
                            });
                    });

                window.selectedLocationName = tanah.location_name;
                document
                    .getElementById("countButton")
                    .addEventListener("click", function() {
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
                                    resultEl.innerHTML =
                                        `<span class="text-red-600">Data tidak cukup untuk melakukan hitung.</span>`;
                                }
                            })
                            .catch((error) => {
                                document.getElementById(
                                        "hitungHasil"
                                    ).innerHTML =
                                    `<span class="text-red-600">Terjadi kesalahan saat menghitung harga.</span>`;
                                console.error("Fetch error:", error);
                            });
                    });
                // sidebar.classList.remove("hidden");
                toggleSidebar(true);
            });

            dataTanah.push(tanah);
        });
    </script>
    <script src="/js/sidebar.js"></script>
    <script src="/js/numeric.js"></script>
@endpush
