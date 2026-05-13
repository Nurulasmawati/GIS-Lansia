<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Tambah Data Lansia</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{

            min-height:100vh;

            background:
            linear-gradient(rgba(255,255,255,0.5),
            rgba(255,255,255,0.5)),

            url('https://upload.wikimedia.org/wikipedia/commons/thumb/2/23/Indonesia_location_map.svg/1280px-Indonesia_location_map.svg.png');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;

            padding:15px;
        }

        .card{

            width:380px;

            background:rgba(255,255,255,0.96);

            padding:25px;

            border-radius:18px;

            box-shadow:0 10px 25px rgba(0,0,0,0.15);
        }

        .title{

            text-align:center;

            font-size:28px;

            color:#333;

            margin-bottom:20px;
        }

        .input-group{

            margin-bottom:15px;
        }

        .input-group label{

            display:block;

            margin-bottom:6px;

            font-weight:bold;

            color:#444;

            font-size:14px;
        }

        .input-group input{

            width:100%;

            padding:11px;

            border:2px solid #ddd;

            border-radius:10px;

            outline:none;

            font-size:14px;

            transition:0.3s;
        }

        .input-group input:focus{

            border-color:#28a745;

            box-shadow:0 0 10px rgba(40,167,69,0.2);
        }

        .btn-simpan{

            width:100%;

            padding:12px;

            border:none;

            border-radius:30px;

            background:
            linear-gradient(to right,#28a745,#00c851);

            color:white;

            font-size:15px;

            font-weight:bold;

            cursor:pointer;

            transition:0.3s;
        }

        .btn-simpan:hover{

            transform:scale(1.03);

            opacity:0.9;
        }

        .back{

            display:inline-block;

            margin-top:15px;

            text-decoration:none;

            color:#007bff;

            font-weight:bold;

            font-size:14px;
        }

        .icon{

            margin-right:6px;
        }

    </style>

</head>
<body>

<div class="card">

    <h2 class="title">
        <i class="fa-solid fa-user-plus"></i>
        Tambah Lansia
    </h2>
    <form action="/lansia" method="POST">
        @csrf
        <!-- NIK -->
        <div class="input-group">
            <label>
                <i class="fa-solid fa-id-card icon"></i>
                NIK
            </label>
            <input
            type="text"
            name="nik"
            placeholder="Masukkan NIK"
            required>
        </div>
        <!-- NAMA -->
        <div class="input-group">
            <label>
                <i class="fa-solid fa-user icon"></i>
                Nama
            </label>
            <input
            type="text"
            name="nama"
            placeholder="Masukkan Nama"
            required>
        </div>
        <!-- UMUR -->
        <div class="input-group">
            <label>
                <i class="fa-solid fa-cake-candles icon"></i>
                Umur
            </label>
            <input
            type="number"
            name="umur"
            placeholder="Masukkan Umur"
            required>
        </div>
        <!-- ALAMAT -->
        <div class="input-group">
            <label>
                <i class="fa-solid fa-location-dot icon"></i>
                Alamat
            </label>
            <input
            type="text"
            name="alamat"
            placeholder="Masukkan Alamat"
            required>
        </div>
        <!-- LATITUDE -->
        <div class="input-group">
            <label>
                <i class="fa-solid fa-map-pin icon"></i>
                Latitude
            </label>
            <input
            type="text"
            name="latitude"
            placeholder="-8.6500"
            required>
        </div>
        <!-- LONGITUDE -->
        <div class="input-group">
            <label>
                <i class="fa-solid fa-earth-asia icon"></i>
                Longitude
            </label>
            <input
            type="text"
            name="longitude"
            placeholder="116.3245"
            required>
        </div>
        <button
        type="submit"
        class="btn-simpan">
            <i class="fa-solid fa-floppy-disk"></i>
            Simpan
        </button>
    </form>
    <a href="/lansia" class="back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
</div>
</body>
</html>