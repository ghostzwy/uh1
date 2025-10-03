<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    $tipe_raw = $_POST['tipe'] ?? '';
    $input1_raw = trim($_POST['input1'] ?? '');
    $input2_raw = trim($_POST['input2'] ?? '');
    $tipe = htmlspecialchars($tipe_raw, ENT_QUOTES, 'UTF-8')?? '';
 $convert_value = function($i) {
        if ($i === '') return '';         
        // cek apakah integer atau float
        if (is_numeric($i)) {
            if (strpos($i, '.') !== false) {
                return (float) $i;
            }
            return (int) $i;
        }
        // cek apakah boolean true/false/on/off
        $cek = strtolower($i);
        if ($cek === 'true' || $cek === 'false' || $cek === 'on' || $cek === 'off') {
            return filter_var($i, FILTER_VALIDATE_BOOLEAN);
        }
       
        return htmlspecialchars($i, ENT_QUOTES, 'UTF-8');
    };

    $input1 = $convert_value($input1_raw);
    $input2 = $convert_value($input2_raw);

    $method = $_SERVER['REQUEST_METHOD'];


} else {
    
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>


    h1 {
        text-align: center;
        color: #1a237e;
        margin-bottom: 30px;
        font-weight: 600;
    }

    .container-main {
        background: linear-gradient(145deg, #ffffff, #f5f5f5);
        border-radius: 15px;
        padding: 30px;
        margin: 24px auto;
        max-width: 800px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .container-main h3 {
        color: #1a237e;
        font-size: 24px;
        margin-bottom: 20px;
        border-bottom: 2px solid #e0e0e0;
        padding-bottom: 10px;
    }

    .container-main pre {
        background: #2c3e50;
        color: #ecf0f1;
        padding: 15px;
        border-radius: 8px;
        font-size: 1.1em;
        overflow-x: auto;
        box-shadow: inset 0 0 5px rgba(0,0,0,0.2);
    }

    .container-main p {
        margin: 12px 0;
        line-height: 1.6;
        color: #37474f;
    }

    .container-main strong {
        color: #1a237e;
        background: #e8eaf6;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .container-main ul {
        list-style-type: none;
        padding: 0;
    }

    .container-main li {
        padding: 8px 15px;
        margin: 5px 0;
        background: #e8eaf6;
        border-radius: 6px;
        transition: transform 0.2s;
    }

    .container-main li:hover {
        transform: translateX(10px);
    }



</style>
<?php

include "header.php";
?>
<h1>Hasil Pengiriman Data</h1>
<div class="container-main">

<?php

    switch ($tipe) {
        case 'variabel':
            echo "<h3>variabel</h3>";
            echo "<p>input 1 : <strong>{$input1}</strong></p>";
            echo "<p>input 2 <strong>{$input2}</strong></p>";
            break;

        case 'tipedata':
            echo "<p>Input 1: <strong>{$input1}</strong> (Tipe: " . gettype($input1) . ")</p>";
            echo "<p>Input 2: <strong>{$input2}</strong> (Tipe: " . gettype($input2) . ")</p>";
            break;



            case 'aritmatika';
            if(is_numeric($input1) && is_numeric($input2)){
                echo " bilangan <strong>{$input1} : {$input2}</strong> <br>";
                $penjumlahan = $input1 + $input2;
                $pengurangan = $input1 - $input2;
                $perkalian   = $input1 * $input2;
                $pembagian   = $input1 / $input2;
                $modulus    = $input1 % $input2;
                echo "<p>Penjumlahan: <strong>{$input1} + {$input2} = {$penjumlahan}</strong></p>";
                echo "<p>Pengurangan: <strong>{$input1} - {$input2} = {$pengurangan}</strong></p>";
                echo "<p>Perkalian: <strong>{$input1} x {$input2} = {$perkalian}</strong></p>";
                echo "<p>Pembagian: <strong>{$input1} / {$input2} = {$pembagian}</strong></p>";     
                echo "<p>Modulus: <strong>{$input1} % {$input2} = {$modulus}</strong></p>";
            }
            break;
            case "penugasan":
            if(is_numeric($input1) && is_numeric($input2)){
                echo " bilangan <strong>{$input1} : {$input2}</strong> <br>";
                $input1 += $input2;
                echo "<p>Nilai input1 setelah penugasan {$input1} += {$input2}: <strong>{$input1}</strong></p>";
                $input1 -= $input2;
                echo "<p>Nilai input1 setelah penugasan {$input1} - = {$input2}: <strong>{$input1}</strong></p>";
                $input1 *= $input2;
                echo "<p>Nilai input1 setelah penugasan {$input1} *= {$input2}: <strong>{$input1}</strong></p>";
                $input1 /= $input2;
                echo "<p>Nilai input1 setelah penugasan {$input1} /= {$input2}:<strong>{$input1}</strong></p>";     
                $input1 %= $input2;
                echo "<p>Nilai input1 setelah penugasan {$input1} %= {$input2}: <strong>{$input1}</strong></p>";
            }
            break;
 case 'perbandingan':
            if(is_numeric($input1) && is_numeric($input2)){
                echo " bilangan <strong>{$input1} : {$input2}</strong> <br>";
                echo "Sama dengan: " . (($input1 == $input2) ? "true" : "false") . "<br>";
                echo "Identik: " . (($input1 === $input2) ? "true" : "false") . "<br>";
                echo "Tidak sama dengan: " . (($input1 != $input2) ? "true" : "false") . "<br>";
                echo "Tidak identik: " . (($input1 !== $input2) ? "true" : "false") . "<br>";
                echo "Lebih besar: " . (($input1 > $input2) ? "true" : "false") . "<br>";
                echo "Lebih kecil: " . (($input1 < $input2) ? "true" : "false") . "<br>";
                echo "Lebih besar sama dengan: " . (($input1 >= $input2) ? "true" : "false") . "<br>";
                echo "Lebih kecil sama dengan: " . (($input1 <= $input2) ? "true" : "false") . "<br>";
            }
                break;
            case 'logika':
                if(is_bool($input1) && is_bool($input2)){
                    echo "<h3>Operasi Logika</h3>";
                    echo "Input 1: "; var_dump($input1); echo "<br>";
                    echo "Input 2: "; var_dump($input2); echo "<br>";
                    echo "AND: "; var_dump($input1 && $input2); echo "<br>";
                    echo "OR: "; var_dump($input1 || $input2); echo "<br>";
                    echo "NOT Input 1: "; var_dump(!$input1); echo "<br>";
                    echo "XOR: "; var_dump($input1 xor $input2); echo "<br>";
                }
                break;
            case "array";
            $array1 = [$input1, $input2];
            $array = [
                "input1" => $input1,
                "input2" => $input2
            ];
            print_r($array1);
            echo "<br>";
            print_r($array);
            break;
        
            case "percabangan";
            if(is_numeric($input1)){
                if($input1 >= 90){
                    echo "<p>Nilai {$input1} lulus A+.</p>";
                } elseif ($input1 >=80 ){
                    echo "<p>Nilai {$input1} lulus B+.</p>";
                }elseif ($input1 >=70 ){
                    echo "<p>Nilai {$input1} lulus C+.</p>";
                }else
                {
                    echo "<p>Nilai {$input1} tidak lulus.</p>";
                }
            }
            if(is_numeric($input2) ){
                if($input2 > 0){
                    echo "<p>Nilai {$input2} positif</p>";
                } elseif ($input2 == 0 ){
                    echo "<p>Nilai {$input2} nol</p>";
                }elseif ($input2 < 0 ){
                    echo "<p>Nilai {$input2} negatif</p>";
                }else{
                    echo "<p>Input2 harus angka</p>";
                }
            }
                break;
                case "perulangan";
                if(is_numeric($input1) && is_numeric($input2)){
                    $i = $input1;
                    echo "<p>Perulangan dari 1 sampai {$input2}:</p>";
                    echo "<ul>";

                    for($i = $input1; $i <= $input2; $i++){
                        echo "<li>Perulangan ke-{$i}</li>";

                    };  
                }
                break;
                case "fungsi";
            
                if(is_numeric($input1) && is_numeric($input2)){
                    function kPersegiPanjang($a, $b){
                        return (2 * $a + $b);
                        
                    
                    }
                    function volumeBalok($p, $l, $t)
                    {
                        return ($p * $l * $t);
                    }
                    function luasLingkaran($r)
                    {
                        return (3.14 *$r *$r);
                    }
                    function volumeSilinder($r, $t)
                    {
                        return (3.14 * $r * $r * $t);
                    }    
                        if($input1 >0 && $input2 >0){
                        $keliling = kPersegiPanjang($input1, $input2);
                        echo "<p>Keliling Persegi Panjang dengan panjang {$input1} dan lebar {$input2} adalah: <strong>{$keliling}</strong></p>";
                        $volume = volumeBalok($input1, $input2, 10); 
                        echo "<p>Volume Balok dengan panjang {$input1}, lebar {$input2}, dan tinggi 10 adalah: <strong>{$volume}</strong></p>";
                        $luas1 = luasLingkaran($input1);
                        $luas2 = luasLingkaran($input2);
                        echo "<p>Luas Lingkaran dengan jari-jari {$input1} adalah: <strong>{$luas1}</strong></p>";
                        echo "<p>Luas Lingkaran dengan jari-jari {$input2} adalah: <strong>{$luas2}</strong></p>";
                        $volumesi = volumeSilinder($input1,$input2); 
                        echo "<p>Volume Silinder dengan jari-jari {$input1} dan tinggi {$input2} adalah: <strong>{$volumesi}</strong></p>";
                }
             break;   
            }
        }
                    ?>
</div>
<?php include 'footer.php';?>
</body>
</html>