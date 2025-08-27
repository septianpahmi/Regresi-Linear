document.getElementById("luasBangunan").addEventListener("input", function (e) {
    this.value = this.value.replace(/[^0-9]/g, "");
});
document.getElementById("luasTanah").addEventListener("input", function (e) {
    this.value = this.value.replace(/[^0-9]/g, "");
});
document.getElementById("predikInput").addEventListener("input", function (e) {
    this.value = this.value.replace(/[^0-9]/g, "");
});
document.getElementById("price_per_m2").addEventListener("input", function (e) {
    this.value = this.value.replace(/[^0-9]/g, "");
});
