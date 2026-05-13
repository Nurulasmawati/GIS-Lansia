<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Lansia</title>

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
            min-height:90vh;

            background:
            linear-gradient(rgba(255,255,255,0.5),
            rgba(255,255,255,0.5)),

            url('https://upload.wikimedia.org/wikipedia/commons/thumb/2/23/Indonesia_location_map.svg/1280px-Indonesia_location_map.svg.png');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;
            padding:30px;
        }

        .card{

            width:500px;

            background:rgba(255,255,255,0.95);

            padding:35px;

            border-radius:20px;

            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .title{

            text-align:center;

            font-size:35px;

            color:#333;

            margin-bottom:30px;
        }

        .input-group{

            margin-bottom:18px;
        }

        .input-group label{

            display:block;

            margin-bottom:8px;

            font-weight:bold;

            color:#444;
        }

        .input-group input{

            width:100%;

            padding:14px;

            border:2px solid #ddd;

            border-radius:10px;

            outline:none;

            font-size:15px;

            transition:0.3s;
        }

        .input-group input:focus{

            border-color:#007bff;

            box-shadow:0 0 10px rgba(0,123,255,0.2);
        }

        .btn-update{

            width:100%;

            padding:14px;

            border:none;

            border-radius:30px;

            background:linear-gradient(to right,#007bff,#00b4ff);

            color:white;

            font-size:16px;

            font-weight:bold;

            cursor:pointer;

            transition:0.3s;
        }

        .btn-update:hover{

            transform:scale(1.03);

            opacity:0.9;
        }

        .back{

            display:inline-block;

            margin-top:20px;

            text-decoration:none;

            color:#007bff;

            font-weight:bold;
        }

        .icon{

            margin-right:8px;
        }

    </style>

</head>
<body>

<div class="card">

    <h2 class="title">
        <i class="fa-solid fa-user-pen"></i>
        Edit Data Lansia
    </h2>

    <form action="/lansia/{{ $data->id }}" method="POST">

        @csrf
        @method('PUT')

        <!-- NIK -->
        <div class="input-group">

            <label>
                <i class="fa-solid fa-id-card icon"></i>
                NIK
            </label>

            <input
            type="text"
            name="nik"
            value="{{ $data->nik }}"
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
            value="{{ $data->nama }}"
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
            value="{{ $data->umur }}"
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
            value="{{ $data->alamat }}"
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
            value="{{ $data->latitude }}"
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
            value="{{ $data->longitude }}"
            required>

        </div>

        <button type="submit" class="btn-update">

            <i class="fa-solid fa-floppy-disk"></i>
            Update Data

        </button>

    </form>

    <a href="/lansia" class="back">

        <i class="fa-solid fa-arrow-left"></i>
        Kembali

    </a>

</div>

</body>
</html>