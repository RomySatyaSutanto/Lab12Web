<h2>Tambah Artikel (AJAX / Fetch)</h2>
<form id="form-artikel">
    <div style="margin-bottom: 10px;">
        <label>Judul</label><br>
        <input type="text" id="judul" required style="width: 100%; padding: 6px;">
    </div>
    <div style="margin-bottom: 10px;">
        <label>Isi</label><br>
        <textarea id="isi" rows="4" required style="width: 100%; padding: 6px;"></textarea>
    </div>
    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite" style="font-weight: bold; margin-top: 10px;"></p>

<hr>

<h2>Daftar Artikel dari API (Fetch / AJAX)</h2>
<div id="daftar-artikel" aria-live="polite">
    Memuat data...
</div>

<script>
const API_URL = '/lab10_php_oop/api/artikel.php';

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();
        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.style.borderBottom = '1px solid #ccc';
            item.style.padding = '8px 0';

            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;
            item.append(judul, isi);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const payload = {
                judul: document.getElementById('judul').value.trim(),
                isi: document.getElementById('isi').value.trim()
            };

            const pesan = document.getElementById('pesan-api');
            pesan.textContent = 'Mengirim data...';

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.message || `HTTP ${response.status}`);
                }

                pesan.style.color = 'green';
                pesan.textContent = result.message;
                form.reset();
                await loadArtikel();
            } catch (error) {
                pesan.style.color = 'red';
                pesan.textContent = 'Gagal: ' + error.message;
            }
        });
    }
});
</script>
