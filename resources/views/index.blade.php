<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>QR Code Generator</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<style>
body{background:#f4f6f8}.header{background:#222;color:white;padding:18px;text-align:center}
.bar{background:#28c940;color:white;text-align:center;padding:8px;font-weight:bold}
.box{background:white;border:3px solid #198754;border-radius:8px;padding:30px;margin-top:20px}
.card-box{border:2px solid #5577aa;border-radius:10px;padding:25px;height:420px;display:flex;flex-direction:column}
#qrcode{display:flex;justify-content:center;margin-top:15px}
</style>
</head>
<body>

<div class="header"><h2>QR Code Generator</h2></div>
<div class="bar">Sistem Informasi QR Code Generator Multi Fungsi</div>

<div class="container box">
<h3 class="text-center mb-4">Quick Response (QR) Code Generator</h3>

<div class="row">
    <div class="col-md-5">
        <div class="card-box">
            <h4 class="text-center mb-4">Please Fill-out All Fields</h4>
            <div id="reactForm"></div>
        </div>
    </div>

    <div class="col-md-2 d-flex align-items-center justify-content-center">
        <h5>Barcode Generation</h5>
    </div>

    <div class="col-md-5">
        <div class="card-box text-center">
            <h4>QR Code Result:</h4>
            <div id="qrcode"></div>
            <p class="mt-3"><b id="hasilText">Belum ada QR dibuat</b></p>
            <button class="btn btn-primary" onclick="downloadQR()">Download QR</button>
        </div>
    </div>
</div>

<p class="mt-3"><b>Vue Preview:</b> <span id="vuePreview"></span></p>
</div>

<script src="https://unpkg.com/react@18/umd/react.development.js"></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

<script>
let hasilQR = "";

function buatQR(jenis, isi, subject="", pesan="", metode="", nominal="") {
    let isiSimpan = "";

    if (jenis==="Email") {
        hasilQR = `mailto:${isi}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(pesan)}`;
        isiSimpan = `${isi} | ${subject} | ${pesan}`;
    } else if (jenis==="WhatsApp") {
        hasilQR = `https://wa.me/${isi}?text=${encodeURIComponent(pesan)}`;
        isiSimpan = `${isi} | ${pesan}`;
    } else if (jenis==="Payment") {
        if (metode==="DANA") hasilQR = "https://link.dana.id/";
        else if (metode==="OVO") hasilQR = "https://www.ovo.id/";
        else if (metode==="GoPay") hasilQR = "https://gopay.co.id/";

        isiSimpan = `Payment | ${metode} | Rp${nominal}`;
    } else {
        hasilQR = isi;
        isiSimpan = isi;
    }

    qrcode.innerHTML = "";
    new QRCode(qrcode, { text: hasilQR, width: 200, height: 200 });

    hasilText.innerText = hasilQR;
    dataVue.jenis = jenis;
    dataVue.hasil = hasilQR;

    fetch("/simpan", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            jenis_qr: jenis,
            isi_qr: isiSimpan,
            hasil_qr: hasilQR
        })
    });
}

function downloadQR() {
    let img = document.querySelector("#qrcode img");
    if (!img) return alert("Buat QR terlebih dahulu!");

    let a = document.createElement("a");
    a.href = img.src;
    a.download = "qr-code.png";
    a.click();
}
</script>

<script type="text/babel">
function FormQR() {
    const [jenis,setJenis] = React.useState("");
    const [isi,setIsi] = React.useState("");
    const [subject,setSubject] = React.useState("");
    const [pesan,setPesan] = React.useState("");
    const [metode,setMetode] = React.useState("");
    const [nominal,setNominal] = React.useState("");

    function proses(e) {
        e.preventDefault();

        if (!jenis) return alert("Pilih jenis QR!");

        if (jenis==="Payment") {
            if (!metode || !nominal) return alert("Metode pembayaran dan nominal wajib diisi!");
            return buatQR(jenis, "", "", "", metode, nominal);
        }

        if (!isi) return alert("Isi wajib diisi!");
        if (jenis==="Email" && (!subject || !pesan)) return alert("Subject dan message wajib diisi!");
        if (jenis==="WhatsApp" && !pesan) return alert("Message WhatsApp wajib diisi!");

        buatQR(jenis, isi, subject, pesan);
    }

    return (
        <form onSubmit={proses}>
            <select className="form-select mb-3" value={jenis} onChange={e=>setJenis(e.target.value)}>
                <option value="">-- Pilih Jenis QR --</option>
                {["Email","WhatsApp","Link Web","Pendaftaran","Teks","Payment"].map(x=><option key={x} value={x}>{x}</option>)}
            </select>

            {jenis && jenis!=="Payment" &&
                <input className="form-control mb-3" placeholder="Masukkan email, nomor WA, link, teks, atau link pendaftaran" value={isi} onChange={e=>setIsi(e.target.value)} />
            }

            {jenis==="Payment" &&
                <>
                    <select className="form-select mb-3" value={metode} onChange={e=>setMetode(e.target.value)}>
                        <option value="">-- Pilih Metode Pembayaran --</option>
                        <option>DANA</option>
                        <option>OVO</option>
                        <option>GoPay</option>
                    </select>

                    <input type="number" className="form-control mb-3" placeholder="Masukkan nominal" value={nominal} onChange={e=>setNominal(e.target.value)} />
                </>
            }

            {jenis==="Email" &&
                <input className="form-control mb-3" placeholder="Subject" value={subject} onChange={e=>setSubject(e.target.value)} />
            }

            {(jenis==="Email" || jenis==="WhatsApp") &&
                <input className="form-control mb-3" placeholder="Message" value={pesan} onChange={e=>setPesan(e.target.value)} />
            }

            <button className="btn btn-primary w-100">Generate QR</button>
        </form>
    );
}

ReactDOM.createRoot(document.getElementById("reactForm")).render(<FormQR />);
</script>

<script>
const { createApp, reactive } = Vue;
const dataVue = reactive({ jenis:"-", hasil:"-" });

createApp({
    setup(){ return dataVue },
    template:`<span>@{{ jenis }} | @{{ hasil }}</span>`
}).mount("#vuePreview");
</script>

</body>
</html>