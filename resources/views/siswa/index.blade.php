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
        <h2 class="text-center mb-4 p-3 rounded cute-theme">Data Siswa</h2>

        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-cute" id="add-btn">+ Tambah Siswa</button>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody id="table-body">
                @foreach([
                    ['id'=>1,'nama'=>'Izzan','nis'=>'1001','jk'=>'Laki-laki','alamat'=>'Jl. Rudal'],
                    ['id'=>2,'nama'=>'Siti','nis'=>'1002','jk'=>'Perempuan','alamat'=>'Jl. Kenanga No.2'],
                    ['id'=>3,'nama'=>'Tio','nis'=>'1003','jk'=>'Laki-laki','alamat'=>'Jl. Aik pelempang'],
                    ['id'=>4,'nama'=>'Hana','nis'=>'1004','jk'=>'Laki-laki','alamat'=>'Jl. Air saga'],
                    ['id'=>5,'nama'=>'Afgan','nis'=>'1005','jk'=>'Laki-laki','alamat'=>'Jl. Anggrek mekar Pontianak'],
                ] as $row)
                    <tr id="row-{{ $row['id'] }}">
                        <td>{{ $row['id'] }}</td>
                        <td class="nama">{{ $row['nama'] }}</td>
                        <td class="nis">{{ $row['nis'] }}</td>
                        <td class="jk">{{ $row['jk'] }}</td>
                        <td class="alamat">{{ $row['alamat'] }}</td>
                        <td class="text-center">
                            <button class="btn edit-btn btn-sm" data-id="{{ $row['id'] }}">Edit</button>
                            <button class="btn delete-btn btn-sm" data-id="{{ $row['id'] }}">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    // Navbar toggle for mobile
    document.getElementById('menu-toggle').addEventListener('click', () => {
        document.getElementById('nav-menu').classList.toggle('show');
    });

    function attachEditEvents() {
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const row = document.getElementById('row-' + id);

                const nama = row.querySelector('.nama').innerText;
                const nis = row.querySelector('.nis').innerText;
                const jk = row.querySelector('.jk').innerText;
                const alamat = row.querySelector('.alamat').innerText;

                row.innerHTML = `
                    <td>${id}</td>
                    <td><input type="text" class="form-control nama-input" value="${nama}"></td>
                    <td><input type="text" class="form-control nis-input" value="${nis}"></td>
                    <td>
                        <select class="form-control jk-input">
                            <option value="Laki-laki" ${jk === 'Laki-laki' ? 'selected' : ''}>Laki-laki</option>
                            <option value="Perempuan" ${jk === 'Perempuan' ? 'selected' : ''}>Perempuan</option>
                        </select>
                    </td>
                    <td><input type="text" class="form-control alamat-input" value="${alamat}"></td>
                    <td class="text-center">
                        <button class="btn save-btn btn-sm">Simpan</button>
                        <button class="btn cancel-btn btn-sm">Batal</button>
                    </td>
                `;

                row.querySelector('.cancel-btn').addEventListener('click', () => {
                    row.innerHTML = `
                        <td>${id}</td>
                        <td class="nama">${nama}</td>
                        <td class="nis">${nis}</td>
                        <td class="jk">${jk}</td>
                        <td class="alamat">${alamat}</td>
                        <td class="text-center">
                            <button class="btn edit-btn btn-sm" data-id="${id}">Edit</button>
                            <button class="btn delete-btn btn-sm" data-id="${id}">Hapus</button>
                        </td>
                    `;
                    attachEditEvents();
                });

                row.querySelector('.save-btn').addEventListener('click', () => {
                    const updatedNama = row.querySelector('.nama-input').value.trim();
                    const updatedNis = row.querySelector('.nis-input').value.trim();
                    const updatedJk = row.querySelector('.jk-input').value;
                    const updatedAlamat = row.querySelector('.alamat-input').value.trim();

                    if(!updatedNama || !updatedNis || !updatedAlamat) {
                        alert('Mohon isi semua kolom!');
                        return;
                    }

                    row.innerHTML = `
                        <td>${id}</td>
                        <td class="nama">${updatedNama}</td>
                        <td class="nis">${updatedNis}</td>
                        <td class="jk">${updatedJk}</td>
                        <td class="alamat">${updatedAlamat}</td>
                        <td class="text-center">
                            <button class="btn edit-btn btn-sm" data-id="${id}">Edit</button>
                            <button class="btn delete-btn btn-sm" data-id="${id}">Hapus</button>
                        </td>
                    `;
                    attachEditEvents();
                });
            });
        });

        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                if(confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    const id = this.dataset.id;
                    const row = document.getElementById('row-' + id);
                    row.remove();
                }
            });
        });
    }

    attachEditEvents();

    // Add new row
    document.getElementById('add-btn').addEventListener('click', () => {
        const tableBody = document.getElementById('table-body');
        const newId = Date.now(); // simple unique id

        const newRow = document.createElement('tr');
        newRow.id = 'row-' + newId;

        newRow.innerHTML = `
            <td>Auto</td>
            <td><input type="text" class="form-control nama-input" placeholder="Nama"></td>
            <td><input type="text" class="form-control nis-input" placeholder="NIS"></td>
            <td>
                <select class="form-control jk-input">
                    <option value="" disabled selected>Pilih JK</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </td>
            <td><input type="text" class="form-control alamat-input" placeholder="Alamat"></td>
            <td class="text-center">
                <button class="btn save-btn btn-sm">Simpan</button>
                <button class="btn cancel-btn btn-sm">Batal</button>
            </td>
        `;

        tableBody.prepend(newRow);

        newRow.querySelector('.cancel-btn').addEventListener('click', () => {
            newRow.remove();
        });

        newRow.querySelector('.save-btn').addEventListener('click', () => {
            const nama = newRow.querySelector('.nama-input').value.trim();
            const nis = newRow.querySelector('.nis-input').value.trim();
            const jk = newRow.querySelector('.jk-input').value;
            const alamat = newRow.querySelector('.alamat-input').value.trim();

            if(!nama || !nis || !jk || !alamat) {
                alert('Mohon isi semua kolom!');
                return;
            }

            newRow.innerHTML = `
                <td>${newId}</td>
                <td class="nama">${nama}</td>
                <td class="nis">${nis}</td>
                <td class="jk">${jk}</td>
                <td class="alamat">${alamat}</td>
                <td class="text-center">
                    <button class="btn edit-btn btn-sm" data-id="${newId}">Edit</button>
                    <button class="btn delete-btn btn-sm" data-id="${newId}">Hapus</button>
                </td>
            `;

            attachEditEvents();
        });
    });
</script>
@endsection
