<?php
class Mahasiswa
{
    // List of properties
    public $nim;
    public $nama;
    public $programStudi;

    // Method untuk mengisi data [cite: 153]
    function setData($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    // Method untuk mengambil data dalam bentuk array [cite: 155]
    function getData()
    {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'programStudi' => $this->programStudi
        ];
    }

    // LATIHAN: Method baru untuk menampilkan data mahasiswa [cite: 177]
    function tampilkanData()
    {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br><br>";
    }
}