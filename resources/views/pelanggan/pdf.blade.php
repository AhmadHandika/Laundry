<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pelanggan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
            vertical-align: middle; /* Agar foto berada di tengah vertikal */
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        .foto-pelanggan {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%; /* Opsional: membuat foto bulat */
        }
    </style>
</head>


<div class="header">
    <h3>Laporan Data Pelanggan</h3>
    <small>Aplikasi Aplikasi Laundry</small>
</div>

<table>
    <thead>
        <tr style="background: #f0f0f0;">
            <th width="5%">No</th>
            <th>Nama Pelanggan</th>
            <th width="20%">No HP</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pelanggans as $index => $pelanggan)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>{{ $pelanggan->nama_pelanggan }}</td>
            <td>{{ $pelanggan->no_hp }}</td>
            <td>{{ $pelanggan->alamat }}</td>
        </tr>
        @endforeach
    </tbody>
</table>