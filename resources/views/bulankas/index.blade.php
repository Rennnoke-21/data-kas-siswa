@extends('layouts.app')

@section('content')
<!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
    /* Global font */
    body {
        background-color: #FFFAF0; /* pastel cream */
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }

    /* Navbar styling */
    nav {
        background: linear-gradient(90deg, #FFB6C1 0%, #FFD1DC 100%);
        box-shadow: 0 4px 8px rgba(255, 105, 180, 0.3);
        padding: 0.75rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 0 0 12px 12px;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    nav .logo {
        font-weight: 700;
        font-size: 1.8rem;
        color: #4B0082; /* indigo */
        letter-spacing: 2px;
        user-select: none;
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 1.8rem;
        margin: 0;
        padding: 0;
    }

    nav ul li {
        position: relative;
    }

    nav ul li a {
        text-decoration: none;
        color: #4B0082;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 0.5rem 0.8rem;
        border-radius: 8px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    nav ul li a:hover {
        background-color: #FF69B4; /* hot pink */
        color: white;
    }

    /* Responsive navbar toggle (mobile) */
    @media (max-width: 600px) {
        nav {
            flex-wrap: wrap;
            padding: 1rem;
        }
        nav ul {
            flex-direction: column;
            width: 100%;
            display: none;
            margin-top: 1rem;
            background-color: #FFD1DC;
            border-radius: 12px;
        }
        nav ul.show {
            display: flex;
        }
        nav .menu-toggle {
            display: block;
            cursor: pointer;
            font-size: 1.8rem;
            color: #4B0082;
            user-select: none;
        }
    }

    /* Hide menu toggle by default */
    .menu-toggle {
        display: none;
    }

    /* Cute Theme Header */
    .cute-theme {
        background-color: #FFB6C1; /* light pink */
        color: #4B0082; /* indigo */
        font-weight: 600;
        border-radius: 12px;
    }

    /* Buttons */
    .btn-cute {
        background-color: #FFD1DC; /* pastel pink */
        color: #4B0082;
        border: 2px solid #FF69B4; /* hot pink border */
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
    }

    .btn-cute:hover {
        background-color: #FF69B4; /* hot pink */
        color: #FFF;
        border-color: #FF1493; /* deep pink */
    }

    /* Table container */
    .table-container {
        background-color: #FFF0F5; /* lavender blush */
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 6px 18px rgba(255, 105, 180, 0.3); /* pinkish shadow */
        margin-top: 30px;
    }

    /* Table */
    .table th, .table td {
        vertical-align: middle;
        text-align: center;
        font-size: 1rem;
        font-family: 'Poppins', sans-serif;
    }

    .table thead {
        background-color: #FFB6C1; /* light pink */
        color: #4B0082; /* indigo */
        font-weight: 700;
        border-radius: 10px;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #FFE4E1; /* misty rose */
    }

    /* Buttons inside table */
    .edit-btn {
        background-color: #87CEEB; /* sky blue */
        border: none;
        color: #2F4F4F; /* dark slate gray */
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .edit-btn:hover {
        background-color: #00BFFF; /* deep sky blue */
        color: white;
    }

    .delete-btn {
        background-color: #FF6F61; /* coral */
        border: none;
        color: white;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .delete-btn:hover {
        background-color: #E63946; /* strong red */
    }

    .save-btn {
        background-color: #90EE90; /* light green */
        border: none;
        color: #006400; /* dark green */
        font-weight: 700;
    }

    .save-btn:hover {
        background-color: #32CD32; /* lime green */
        color: white;
    }

    .cancel-btn {
        background-color: #D3D3D3; /* light grey */
        border: none;
        color: #696969; /* dim grey */
        font-weight: 600;
    }

    .cancel-btn:hover {
        background-color: #A9A9A9; /* dark grey */
        color: white;
    }

    /* Inputs */
    input.form-control, select.form-control {
        border-radius: 8px;
        border: 1.5px solid #FFB6C1;
        transition: border-color 0.3s ease;
        font-family: 'Poppins', sans-serif;
        
    }

    input.form-control:focus, select.form-control:focus {
        border-color: #FF69B4;
        box-shadow: 0 0 8px rgba(255, 105, 180, 0.5);
        outline: none;
    }
</style>

<!-- Navbar -->
<nav>
    <div class="logo">RPL GEMOY💕💻</div>
</nav>

<div class="container">
    <div class="table-container">
        <h2 class="text-center mb-4 p-3 rounded cute-theme">Data Kas Bulanan</h2>

        <div class="d-flex justify-content-end mb-3">
            <button class="btn-cute" id="add-btn">+ Tambah Data</button>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bulan</th>
                    <th>Jumlah Target</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody id="table-body">
                @foreach ([
                    ['id' => 1, 'bulan' => 'Januari 2025', 'jumlah' => 'Rp 50.000'],
                    ['id' => 2, 'bulan' => 'Februari 2025', 'jumlah' => 'Rp 50.000'],
                    ['id' => 3, 'bulan' => 'Maret 2025', 'jumlah' => 'Rp 50.000'],
                    ['id' => 4, 'bulan' => 'April 2025', 'jumlah' => 'Rp 50.000'],
                    ['id' => 5, 'bulan' => 'Mei 2025', 'jumlah' => 'Rp 50.000']
                ] as $row)
                    <tr id="row-{{ $row['id'] }}">
                        <td>{{ $row['id'] }}</td>
                        <td class="bulan">{{ $row['bulan'] }}</td>
                        <td class="jumlah">{{ $row['jumlah'] }}</td>
                        <td class="text-center">
                            <button class="edit-btn btn-sm" data-id="{{ $row['id'] }}">Edit</button>
                            <button class="delete-btn btn-sm" data-id="{{ $row['id'] }}">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    function attachEvents() {
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.onclick = function() {
                const id = this.dataset.id;
                const row = document.getElementById('row-' + id);

                const bulan = row.querySelector('.bulan').innerText;
                const jumlah = row.querySelector('.jumlah').innerText;

                row.innerHTML = `
                    <td>${id}</td>
                    <td><input type="text" class="form-control bulan-input" value="${bulan}"></td>
                    <td><input type="text" class="form-control jumlah-input" value="${jumlah}"></td>
                    <td class="text-center">
                        <button class="save-btn btn-sm">Simpan</button>
                        <button class="cancel-btn btn-sm">Batal</button>
                    </td>
                `;

                row.querySelector('.cancel-btn').onclick = () => {
                    row.innerHTML = `
                        <td>${id}</td>
                        <td class="bulan">${bulan}</td>
                        <td class="jumlah">${jumlah}</td>
                        <td class="text-center">
                            <button class="edit-btn btn-sm" data-id="${id}">Edit</button>
                            <button class="delete-btn btn-sm" data-id="${id}">Hapus</button>
                        </td>
                    `;
                    attachEvents();
                };

                row.querySelector('.save-btn').onclick = () => {
                    const updatedBulan = row.querySelector('.bulan-input').value.trim();
                    const updatedJumlah = row.querySelector('.jumlah-input').value.trim();

                    if(!updatedBulan || !updatedJumlah) {
                        alert('Semua kolom harus diisi!');
                        return;
                    }

                    row.innerHTML = `
                        <td>${id}</td>
                        <td class="bulan">${updatedBulan}</td>
                        <td class="jumlah">${updatedJumlah}</td>
                        <td class="text-center">
                            <button class="edit-btn btn-sm" data-id="${id}">Edit</button>
                            <button class="delete-btn btn-sm" data-id="${id}">Hapus</button>
                        </td>
                    `;
                    attachEvents();
                };
            };
        });

        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.onclick = function() {
                const id = this.dataset.id;
                if(confirm('Yakin ingin menghapus data ini?')) {
                    const row = document.getElementById('row-' + id);
                    if(row) row.remove();
                }
            };
        });
    }

    attachEvents();

    document.getElementById('add-btn').onclick = () => {
        const tableBody = document.getElementById('table-body');
        const lastRow = tableBody.querySelector('tr:last-child');
        let newId = 1;
        if(lastRow) {
            newId = parseInt(lastRow.id.replace('row-', '')) + 1;
        }

        const newRow = document.createElement('tr');
        newRow.id = 'row-' + newId;
        newRow.innerHTML = `
            <td>${newId}</td>
            <td><input type="text" class="form-control bulan-input" placeholder="Contoh: Juni 2025"></td>
            <td><input type="text" class="form-control jumlah-input" placeholder="Contoh: Rp 50.000"></td>
            <td class="text-center">
                <button class="save-btn btn-sm">Simpan</button>
                <button class="cancel-btn btn-sm">Batal</button>
            </td>
        `;

        tableBody.appendChild(newRow);

        newRow.querySelector('.cancel-btn').onclick = () => newRow.remove();

        newRow.querySelector('.save-btn').onclick = () => {
            const bulan = newRow.querySelector('.bulan-input').value.trim();
            const jumlah = newRow.querySelector('.jumlah-input').value.trim();

            if(!bulan || !jumlah) {
                alert('Semua kolom harus diisi!');
                return;
            }

            newRow.innerHTML = `
                <td>${newId}</td>
                <td class="bulan">${bulan}</td>
                <td class="jumlah">${jumlah}</td>
                <td class="text-center">
                    <button class="edit-btn btn-sm" data-id="${newId}">Edit</button>
                    <button class="delete-btn btn-sm" data-id="${newId}">Hapus</button>
                </td>
            `;
            attachEvents();
        };
    };
</script>
@endsection
