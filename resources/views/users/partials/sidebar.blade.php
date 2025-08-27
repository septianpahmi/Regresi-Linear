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
                <option value="-">Silahkan Pilih</option>
                <option value="Ya">Ya</option>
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
