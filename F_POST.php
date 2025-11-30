<!DOCTYPE html>
<html>
<head>
    <title>Form Data (POST)</title>
</head>
<body>
    <h2>Form Input Data Mahasiswa - POST</h2>
    <form action="proses_post.php" method="POST">
        NIM : <input type="text" name="nim"><br><br>
        Nama : <input type="text" name="nama"><br><br>
        Tempat Lahir : <input type="text" name="tempat_lahir"><br><br>
        Tanggal Lahir : <input type="date" name="tanggal_lahir"><br><br>
        Nomor HP : <input type="text" name="nomor_hp"><br><br>
        Umur : <input type="number" name="umur"><br><br>
        Tinggi Badan : <input type="number" name="tinggi_badan"><br><br>
        Berat Badan : <input type="number" name="berat_badan"><br><br>
        Alamat : <br>
        <textarea name="alamat" rows="4" cols="30"></textarea><br><br>
        Kota :
        <select name="kota">
            <option>Semarang</option>
            <option>Solo</option>
            <option>Salatiga</option>
            <option>Kudus</option>
            <option>Pekalongan</option>
        </select><br><br>
        Jenis Kelamin :
        <input type="radio" name="jk" value="lakilaki"> Laki-laki
        <input type="radio" name="jk" value="perempuan"> Perempuan
        <br><br>
        Email : <input type="email" name="email"><br><br>
        Status : 
        <input type="radio" name="status" value="kawin"> Kawin
        <input type="radio" name="status" value="belum_kawin"> Belum Kawin <br><br>
        Hobi : 
        <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
        <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
        <input type="checkbox" name="hobi[]" value="Menonton-film"> Menonton Film
        <input type="checkbox" name="hobi[]" value="Musik"> Musik
        <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
        <br><br><input type="submit" value=Kirim>
    </form>
</body>
</html>