<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
</head>
<body>
    <h2>Data yang Dikirim dengan Metode POST</h2>

    <?php
        echo "NIM : " . $_POST['nim'] . "<br>";
        echo "Nama : " . $_POST['nama'] . "<br>";
        echo "Tempat Lahir : " . $_POST['tempat_lahir'] . "<br>";
        echo "Tanggal Lahir : " . $_POST['tanggal_lahir'] . "<br>";
        echo "Nomor HP : " . $_POST['nomor_hp'] . "<br>";
        echo "Umur : " . $_POST['umur'] . "<br>";
        echo "Tinggi Badan : " . $_POST['tinggi_badan'] . "<br>";
        echo "Berat Badan : " . $_POST['berat_badan'] . "<br>";
        echo "Alamat : " . $_POST['alamat'] . "<br>";

        // MENAMPILKAN KOTA MENGGUNAKAN IF
        $kota = $_POST['kota'];

        if ($kota == "Semarang") {
            echo "Kota : Semarang<br>";
        } elseif ($kota == "Solo") {
            echo "Kota : Solo<br>";
        } elseif ($kota == "Salatiga") {
            echo "Kota : Salatiga<br>";
        } elseif ($kota == "Kudus") {
            echo "Kota : Kudus<br>";
        } else {
            echo "Kota : Pekalongan<br>";
        }

        // MENAMPILKAN JENIS KELAMIN MENGGUNAKAN IF
        $jk = $_POST['jk'];

        if ($jk == "lakilaki") {
            echo "Jenis Kelamin : Laki-laki<br>";
        } else {
            echo "Jenis Kelamin : Perempuan<br>";
        }

        // MENAMPILKAN EMAIL
        echo "Email : " . $_POST['email'] . "<br>";

        // MENAMPILKAN STATUS MENGGUNAKAN IF
        $status = $_POST['status'];

        if ($status == "kawin") {
            echo "Status : Kawin<br>";
        } else {
            echo "Status : Belum Kawin<br>";
        }

        // MENAMPILKAN HOBI MENGGUNAKAN IF
        $hobi = $_POST['hobi'];

        echo "Hobi : ";
        if (!empty($_POST['hobi'])) {
            foreach ($_POST['hobi'] as $hobi) {
                echo $hobi. ", ";
            }
        } else {
            echo "Tidak Memiliki Hobi";
        }
    ?>
</body>
</html>