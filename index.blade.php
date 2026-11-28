<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <h3 class="mb-2">Data Mahasiswa</h3>
    <p class="text-muted">Kelola data mahasiswa melalui RESTful API Laravel.</p>

    <div class="card mb-4">
        <div class="card-header bg-white">
            <strong>Form Mahasiswa</strong>
        </div>
        <div class="card-body">
            <form id="formMahasiswa">
                <input type="hidden" id="mahasiswa_id">

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" id="nim" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" id="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Program Studi</label>
                    <input type="text" id="prodi" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" id="tombolSimpan">
                    Simpan
                </button>
                <button type="button" class="btn btn-secondary" onclick="resetForm()">
                    Batal
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white">
            <strong>Daftar Mahasiswa</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Program Studi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelMahasiswa">
                        <tr>
                            <td colspan="5" class="text-center">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
const apiUrl = '/api/mahasiswa';

function tampilData() {
    fetch(apiUrl, {
        headers: { 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        let isi = '';

        if (data.length === 0) {
            isi = `<tr><td colspan="5" class="text-center">Belum ada data mahasiswa</td></tr>`;
        } else {
            data.forEach((m, index) => {
                isi += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${m.nim}</td>
                        <td>${m.nama}</td>
                        <td>${m.prodi}</td>
                        <td>
                            <button class="btn btn-warning btn-sm"
                                onclick="editData(${m.id}, '${m.nim}', '${m.nama}', '${m.prodi}')">
                                Edit
                            </button>
                            <button class="btn btn-danger btn-sm"
                                onclick="hapusData(${m.id})">
                                Hapus
                            </button>
                        </td>
                    </tr>`;
            });
        }

        document.getElementById('tabelMahasiswa').innerHTML = isi;
    })
    .catch(() => {
        Swal.fire('Gagal', 'Tidak dapat mengambil data mahasiswa.', 'error');
    });
}

document.getElementById('formMahasiswa').addEventListener('submit', function(e) {
    e.preventDefault();

    const id = document.getElementById('mahasiswa_id').value;
    const data = {
        nim: document.getElementById('nim').value,
        nama: document.getElementById('nama').value,
        prodi: document.getElementById('prodi').value
    };

    const url = id ? `${apiUrl}/${id}` : apiUrl;
    const method = id ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(async response => {
        const hasil = await response.json();

        if (!response.ok) {
            throw hasil;
        }

        return hasil;
    })
    .then(hasil => {
        Swal.fire('Berhasil', hasil.message, 'success');
        resetForm();
        tampilData();
    })
    .catch(error => {
        let pesan = error.message || 'Data gagal disimpan.';

        if (error.errors) {
            pesan = Object.values(error.errors).flat().join('<br>');
        }

        Swal.fire({
            title: 'Gagal',
            html: pesan,
            icon: 'error'
        });
    });
});

function editData(id, nim, nama, prodi) {
    document.getElementById('mahasiswa_id').value = id;
    document.getElementById('nim').value = nim;
    document.getElementById('nama').value = nama;
    document.getElementById('prodi').value = prodi;
    document.getElementById('tombolSimpan').innerText = 'Update';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function hapusData(id) {
    Swal.fire({
        title: 'Hapus data?',
        text: 'Data mahasiswa akan dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            fetch(`${apiUrl}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            })
            .then(response => response.json())
            .then(hasil => {
                Swal.fire('Berhasil', hasil.message, 'success');
                tampilData();
            })
            .catch(() => {
                Swal.fire('Gagal', 'Data tidak dapat dihapus.', 'error');
            });
        }
    });
}

function resetForm() {
    document.getElementById('formMahasiswa').reset();
    document.getElementById('mahasiswa_id').value = '';
    document.getElementById('tombolSimpan').innerText = 'Simpan';
}

tampilData();
</script>

</body>
</html>
