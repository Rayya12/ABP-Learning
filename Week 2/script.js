const barang1 = {
    "nama" : "Televisi Samsung 50 inch",
    "harga" : 5000000,
}
const barang2 = {
    "nama" : "VCD player Sony",
    "harga" : 75000
}
const barang3 = {
    "nama" : "Mini Compo",
    "harga" : 2300000

}

const dbBarang = {
    "A001" : barang1,
    "A002" : barang2,
    "A003" : barang3
}


const tebak = document.getElementById("Tebak");
const KodeBarang = document.getElementById("KodeBarang");
const NamaBarang = document.getElementById("NamaBarang");
const HargaBarang = document.getElementById("HargaBarang");
const TotalHarga = document.getElementById("TotalHarga");
const Diskon = document.getElementById("Diskon");
const TotalBayar = document.getElementById("TotalBayar");
const Hitung = document.getElementById("Hitung");
const JumlahBarang = document.getElementById("JumlahBarang");
const Cetak = document.getElementById("Cetak");

tebak.onclick = function() {

    if (KodeBarang.value === "") {
        alert("Masukkan kode barang terlebih dahulu");
        return;
    }

    const kode = KodeBarang.value;
    if (dbBarang[kode]) {
        NamaBarang.value = dbBarang[kode].nama;
        HargaBarang.value = dbBarang[kode].harga;
    } else {
        NamaBarang.value = "Kode barang tidak ditemukan";
        HargaBarang.value = "";
    }
    
}

Hitung.addEventListener("click",function(){

    if (KodeBarang.value === "" || JumlahBarang.value === "") {
        alert("Masukkan Kode barang dan jumlah barang terlebih dahulu");
        return;
    }

    let total = HargaBarang.value * JumlahBarang.value;
    TotalHarga.value = total;

    if (JumlahBarang.value > 10){
        Diskon.value = total * 0.12;
        TotalBayar.value = total - Diskon.value;
    }else {
        Diskon.value = 0;
        TotalBayar.value = total;
    }
})

Cetak.addEventListener("click", function() {
    if (KodeBarang.value === "" || JumlahBarang.value === "" || NamaBarang.value === "" || HargaBarang.value === "" || TotalHarga.value === "" || Diskon.value === "" || TotalBayar.value === "") {
        alert("Pastikan semua data sudah diisi sebelum mencetak");
        return;
    }

    const data = {
        "Kode Barang": KodeBarang.value,
        "Nama Barang": NamaBarang.value,
        "Harga Barang": HargaBarang.value,
        "Jumlah Barang": JumlahBarang.value,
        "Total Harga": TotalHarga.value,
        "Diskon": Diskon.value,
        "Total Bayar": TotalBayar.value
    }

    localStorage.setItem("dataPembelian", JSON.stringify(data));
    window.open("cetak.html", "_blank");
})