<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input GET</title>
</head>
<body>
    <h2>Data yang Dikirim dengan Metode GET</h2>

    <?php
        echo "NIM :" . $_GET['nim'] . "<br>";
        echo "Nama :" . $_GET['nama'] . "<br>";
        echo "Tempat Lahir :" . $_GET['tempat_lahir'] . "<br>";
        echo "Tanggal Lahir :" . $_GET['tanggal_lahir'] . "<br>";
        echo "Nomor HP :" . $_GET['nomor_hp'] . "<br>";
        echo "Umur :" . $_GET['umur'] . "<br>";
        echo "Tinggi Badan :" . $_GET['tinggi_badan'] . "<br>";
        echo "Berat Badan :" . $_GET['berat_badan'] . "<br>";
        echo "Alamat :" . $_GET['alamat'] . "<br>";

        // MENAMPILKAN KOTA MENGGUNAKAN IF
        $kota = $_GET['kota'];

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
        $jk = $_GET['jk'];

        if ($jk == "lakilaki") {
            echo "Jenis Kelamin : Laki-laki<br>";
        } else {
            echo "Jenis Kelamin : Perempuan<br>";
        }

        // MENAMPILKAN EMAIL
        echo "Email : " . $_GET['email'] . "<br>";

        // MENAMPILKAN STATUS MENGGUNAKAN IF
        $status = $_GET['status'];

        if ($status == "kawin") {
            echo "Status : Kawin<br>";
        } else {
            echo "Status : Belum Kawin<br>";
        }

        // MENAMPILKAN HOBI MENGGUNAKAN IF
        echo "Hobi : ";

        if (!empty($_GET['hobi'])) {
            foreach ($_GET['hobi'] as $hobi) {
                echo $hobi . ", ";
            }
        } else {
            echo "Tidak Memiliki Hobi";
        }
    ?>
</body>
</html>