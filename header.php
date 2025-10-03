<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
                body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(to right, #2c3e50, #3498db);
            padding: 0 2rem;
            height: 140px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
nav h1{
        text-align: center;
        color: #1a237e;
        margin-bottom: 30px;
        font-weight: 600;
        display: flex;
        margin-left: 400px;
}
        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 0.5rem;
            align-items: center;
            margin-bottom: 10px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            padding: 0.8rem 1.2rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        nav ul li a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
            <div class="navbar">
                <nav>
                <h1>Ujian harian-menu input</h1>
                <ul>
                <li><a href="index.php?tipe=variabel">variabel</a></li>
                <li><a href="index.php?tipe=tipedata">tipe data</a></li>
                <li><a href="index.php?tipe=aritmatika">aritmatika</a></li  >
                <li><a href="index.php?tipe=penugasan">penugasan</a></li>       
                <li><a href="index.php?tipe=perbandingan">perbandingan</a></li>
                <li><a href="index.php?tipe=logika">logika</a></li>
                <li><a href="index.php?tipe=array">array</a></li>
                <li><a href="index.php?tipe=percabangan">percabangan</a></li>
                <li><a href="index.php?tipe=perulangan">perulangan</a></li>
                <li><a href="index.php?tipe=fungsi">fungsi</a></li>
                </ul>
            </nav>
        </div>
</body>
</html>