<?php

class LuasLingkaran { // membuat class lingkaran
    
    public const phi = 3.14; //menggunakan const
    public int $jari;
}

$lingkaran = new LuasLingkaran();
$lingkaran->jari = 7; 

$rumus = LuasLingkaran::phi * $lingkaran->jari * $lingkaran->jari;
echo "Hasilnya adalah: ". $rumus;