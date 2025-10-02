<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>


        .container-main {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            padding: 2rem;
            width: 400px;
            margin: 50px auto;
        }

        main {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        select, input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52,152,219,0.2);
        }

        label {
            color: #2c3e50;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: -10px;
        }

        button {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 420px;
            margin-top: 10px;
        }

        button:hover {
            background: #2980b9;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(52,152,219,0.3);
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }


    </style>
</head>
<body>
    <div>
<?php
include 'header.php';

?>
    <div class="container-main">
        
        <main>
<?php 
$selected_tipe = $_GET['tipe'] ?? '';
?>
            <form action="proses.php" method="POST">
                <select name="tipe" id="tipe">
                    <option value="">-->pilih tipe data <--</option>
                    <option value="variabel" <?php echo ($selected_tipe === 'variabel') ? 'selected' : ''; ?>>variabel</option>
                    <option value="tipedata" <?php echo ($selected_tipe === 'tipedata') ? 'selected' : ''; ?>>tipe data</option>
                    <option value="aritmatika" <?php echo ($selected_tipe === 'aritmatika') ? 'selected' : ''; ?>>aritmatika</option>
                    <option value="penugasan" <?php echo ($selected_tipe === 'penugasan') ? 'selected' : ''; ?>>penugasan</option>
                    <option value="perbandingan" <?php echo ($selected_tipe === 'perbandingan') ? 'selected' : ''; ?>>perbandingan</option>
                    <option value="logika" <?php echo ($selected_tipe === 'logika') ? 'selected' : ''; ?>>logika</option>
                    <option value="array" <?php echo ($selected_tipe === 'array') ? 'selected' : ''; ?>>array</option>
                    <option value="percabangan" <?php echo ($selected_tipe === 'percabangan') ? 'selected' : ''; ?>>percabangan</option>
                    <option value="perulangan" <?php echo ($selected_tipe === 'perulangan') ? 'selected' : ''; ?>>perulangan</option>
                    <option value="fungsi" <?php echo ($selected_tipe === 'fungsi') ? 'selected' : ''; ?>>fungsi</option>
                </select>

                <label for="input1">masukan input</label>
                <input type="text" name="input1" id="input1" placeholder="masukan input">
                <label for="input2">masukan input 2(opsional)</label>
                <input type="text" name="input2" id="input2" placeholder="masukan input 2">
                
                <button type="submit">Submit</button>
            </form>
         </main>
     </div>
     </div>
<?php
include 'footer.php';
?>
 </body>
 </html>