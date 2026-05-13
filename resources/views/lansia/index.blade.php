<!DOCTYPE html>
<html>
<head>
    <title>Data Lansia</title>

    <link rel="stylesheet"
    href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>

        body{
            font-family: Arial, Helvetica, sans-serif;
            margin:20px;
            background:#f5f7fa;
        }

        h2{
            color:#333;
        }

        .btn-tambah{
            display:inline-block;
            padding:10px 15px;
            background:#28a745;
            color:white;
            text-decoration:none;
            border-radius:5px;
            margin-bottom:15px;
        }

        .btn-tambah:hover{
            background:#218838;
        }

        #map{
            height:350px;
            margin-bottom:20px;
            border-radius:10px;
        }

        table{
            border-collapse: collapse;
            width:100%;
            background:white;
        }

        th{
            background:#007bff;
            color:white;
        }

        td, th{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        tr:nth-child(even){
            background:#f2f2f2;
        }

        .btn-edit{
            background:orange;
            color:white;
            padding:5px 10px;
            text-decoration:none;
            border-radius:5px;
        }

        .btn-hapus{
            background:red;
            color:white;
            border:none;
            padding:5px 10px;
            border-radius:5px;
            cursor:pointer;
            margin-top:5px;
        }

    </style>
</head>
<body>

<h2>Data Lansia</h2>

<a href="/lansia/create" class="btn-tambah">
    + Tambah Data
</a>

<div id="map"></div>

<table>

<tr>
    <th>NIK</th>
    <th>Nama</th>
    <th>Umur</th>
    <th>Alamat</th>
    <th>Latitude</th>
    <th>Longitude</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)

<tr>

    <td>{{ $d->nik }}</td>

    <td>{{ $d->nama }}</td>

    <td>{{ $d->umur }}</td>

    <td>{{ $d->alamat }}</td>

    <td>{{ $d->latitude }}</td>

    <td>{{ $d->longitude }}</td>

    <td>

        <a
        href="/lansia/{{ $d->id }}/edit"
        class="btn-edit">
            Edit
        </a>

        <form
        action="/lansia/{{ $d->id }}"
        method="POST">

            @csrf
            @method('DELETE')

            <button
            type="submit"
            class="btn-hapus">

                Hapus

            </button>

        </form>

    </td>

</tr>

@endforeach

</table>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

let data = JSON.parse('@json($data)');
var map = L.map('map').setView([-8.65, 116.32], 10);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png'
).addTo(map);

data.forEach(function(d){

    if(d.latitude && d.longitude){

        L.marker([d.latitude, d.longitude])

        .addTo(map)

        .bindPopup(
            "<b>" + d.nama + "</b><br>" +
            "Umur: " + d.umur + "<br>" +
            "Alamat: " + d.alamat
        );
    }
});

</script>

</body>
</html>