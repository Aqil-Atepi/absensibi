<?php
session_start();
require_once "../../conn.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION['id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $idkelas = $_POST["idkelas"];
    $siswa = $_POST["siswa"];

    if (!empty($siswa)) {

        // 1. Get siswa data
        $stmt = $conn->prepare("SELECT nama, kelas FROM siswa WHERE nama=?");
        $stmt->bind_param("s", $siswa);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            $error = urlencode("Data Siswa yang diisi ($siswa) tidak ada!.");
            header("Location: kelas-edit.php?idkelas=$idkelas&error=$error");
            exit();
        }

        $datasiswa = $result->fetch_assoc();
        $stmt->close();

        $cekKelas = $datasiswa['kelas'];

        // 2. If siswa already has a class, get the class name
        if (!empty($cekKelas)) {
            $stmt = $conn->prepare("SELECT nama FROM kelas WHERE id=?");
            $stmt->bind_param("i", $cekKelas);
            $stmt->execute();
            $kelasData = $stmt->get_result()->fetch_assoc();
            $kelassiswa = $kelasData["nama"];
            $stmt->close();

            $error = urlencode("Data Siswa yang diisi ($siswa) sudah memiliki kelas! ($kelassiswa).");
            header("Location: kelas-edit.php?idkelas=$idkelas&error=$error");
            exit();
        }

        // 3. Assign siswa to new class
        $stmt = $conn->prepare("UPDATE siswa SET kelas=? WHERE nama=?");
        $stmt->bind_param("is", $idkelas, $siswa);
        $stmt->execute();
        $stmt->close();

        header("Location: kelas-edit.php?idkelas=$idkelas");
        exit();

    } else {
        header("Location: kelas-edit.php?idkelas=$idkelas");
        exit();
    }
} else {
    header("Location: ../../");
    exit;
}
?>