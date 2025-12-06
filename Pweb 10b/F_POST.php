<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Input Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <script>
    function validateNamaRealtime() {
        const nama = document.getElementById('nama');

        if (/\d/.test(nama.value)) { 
            alert("Validasi Nama: Isian tidak boleh mengandung angka. Silakan perbaiki.");
            nama.value = ""; 
            nama.focus();
            return false;
        }
        
        return true;
    }

    function validateUmurRealtime() {
        const umur = document.getElementById('umur');
        
        if (/[a-zA-Z]/.test(umur.value)) { 
            alert("Validasi Umur: Isian tidak boleh mengandung huruf.");
            umur.value = "";
            umur.focus();
            return false;
        }
               
        return true;
    }

    function validateForm() {
        if (!validateNamaRealtime()) {
            return false;
        }
        if (!validateUmurRealtime()) {
            return false;
        }
        
        const umur = document.getElementById('umur');
        if (umur.value.trim() === "") {
            alert("Validasi Umur: Isian kosong.");
            umur.focus();
            return false;
        }

        return true;
    }
</script>
</head>
<body>
    <div class="container">
        <h2>Form Input Data Mahasiswa</h2>
        <form action="proses_post_sanitasi.php" method="POST" onsubmit="return validateForm()">
            
            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" required>

            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required onblur="validateNamaRealtime()">

            <label for="umur">Umur:</label>
            <input type="number" id="umur" name="umur" required onblur="validateUmurRealtime()">

            <label for="tempat_lahir">Tempat Lahir:</label>
            <input type="text" id="tempat_lahir" name="tempat_lahir" required>

            <label for="tanggal_lahir">Tanggal Lahir:</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>

            <label for="no_hp">No HP:</label>
            <input type="text" id="no_hp" name="no_hp" required>

            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="3" required></textarea>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="kota">Kota:</label>
            <select id="kota" name="kota" required>
                <option value="">-- Pilih Kota --</option>
                <option value="Semarang">Semarang</option>
                <option value="Solo">Solo</option>
                <option value="Brebes">Brebes</option>
                <option value="Kudus">Kudus</option>
                <option value="Demak">Demak</option>
                <option value="Salatiga">Salatiga</option>
            </select>

            <div class="radio-group">
                <label>Jenis Kelamin:</label>
                <input type="radio" id="jk_l" name="jk" value="Laki-laki" required> <label for="jk_l">Laki-laki</label>
                <input type="radio" id="jk_p" name="jk" value="Perempuan"> <label for="jk_p">Perempuan</label>
            </div>

            <div class="radio-group">
                <label>Status Kawin:</label>
                <input type="radio" id="status_s" name="status" value="Belum Kawin" required> <label for="status_s">Belum Kawin</label>
                <input type="radio" id="status_k" name="status" value="Sudah Kawin"> <label for="status_k">Sudah Kawin</label>
            </div>

            <div class="checkbox-group">
                <label>Hobi:</label>
                <input type="checkbox" id="hobi_1" name="hobi[]" value="Membaca"> <label for="hobi_1">Membaca</label>
                <input type="checkbox" id="hobi_2" name="hobi[]" value="Olahraga"> <label for="hobi_2">Olahraga</label>
                <input type="checkbox" id="hobi_3" name="hobi[]" value="Menulis"> <label for="hobi_3">Menulis</label>
                <input type="checkbox" id="hobi_4" name="hobi[]" value="Travelling"> <label for="hobi_4">Travelling</label>
            </div>

            <button type="submit">Kirim Data</button>
        </form>
    </div>
</body>
</html>