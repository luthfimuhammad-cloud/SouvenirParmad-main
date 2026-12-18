<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pesanan Souvenir - Souvenir Paramadina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 42rem;">
    <div class="mb-3">
        <a href="{{ url('/') }}" class="text-decoration-none">&larr; Kembali ke Beranda</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h1 class="h4 fw-bold mb-1">Form Pesanan Souvenir</h1>
            <p class="text-muted small mb-4">Provinsi dan kota diambil langsung dari API Wilayah Indonesia.</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('orders.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="customer_name" class="form-label fw-semibold">Nama penerima</label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="province" class="form-label fw-semibold">Provinsi</label>
                        <select id="province" class="form-select" required>
                            <option value="">Pilih provinsi</option>
                            @foreach ($provinces as $prov)
                                <option value="{{ $prov['id'] }}" data-name="{{ $prov['name'] }}">{{ $prov['name'] }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="province_name" id="province_name">
                    </div>

                    <div class="col-md-6">
                        <label for="regency" class="form-label fw-semibold">Kota / Kabupaten</label>
                        <select id="regency" class="form-select" disabled required>
                            <option value="">Pilih kota</option>
                        </select>
                        <input type="hidden" name="regency_name" id="regency_name">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Kirim Pesanan</button>
            </form>
        </div>
    </div>
</div>

<script>
    const provinceSelect = document.getElementById('province');
    const regencySelect  = document.getElementById('regency');
    const provinceInput  = document.getElementById('province_name');
    const regencyInput   = document.getElementById('regency_name');

    provinceSelect.addEventListener('change', async function () {
        const provId = this.value;
        const selectedOption = this.options[this.selectedIndex];
        provinceInput.value = selectedOption.dataset.name || '';
        regencyInput.value = '';

        regencySelect.innerHTML = '<option value="">Memuat kota...</option>';
        regencySelect.disabled = true;

        if (!provId) {
            regencySelect.innerHTML = '<option value="">Pilih kota</option>';
            return;
        }

        try {
            const res = await fetch(`/api/wilayah/regencies/${provId}`);
            const data = await res.json();

            regencySelect.innerHTML = '<option value="">Pilih kota</option>';
            data.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.dataset.name = item.name;
                opt.textContent = item.name;
                regencySelect.appendChild(opt);
            });
            regencySelect.disabled = false;
        } catch (err) {
            regencySelect.innerHTML = '<option value="">Gagal memuat kota</option>';
        }
    });

    regencySelect.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        regencyInput.value = selectedOption.dataset.name || '';
    });
</script>
</body>
</html>
