<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalinaCare - Panel Uji Backend Pelayanan Medis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="max-w-6xl mx-auto p-6">
        <header class="mb-6 flex items-center justify-between bg-white p-4 rounded-xl shadow-sm">
            <div>
                <h1 class="text-xl font-bold text-teal-700">SalinaCare — Modul Pelayanan Medis (Kelompok 7)</h1>
                <p class="text-sm text-slate-500">Antarmuka Pengujian & Verval Backend API</p>
            </div>
            <span class="px-3 py-1 text-xs font-semibold bg-teal-100 text-teal-800 rounded-full">API Ready</span>
        </header>

        <!-- Alert Notifikasi / Validasi Error -->
        <div id="alertBox" class="hidden mb-4 p-4 rounded-lg text-sm font-medium"></div>

        <!-- Navigasi Tab -->
        <div class="flex flex-wrap gap-2 mb-6">
            <button onclick="switchTab('igd')" class="tab-btn px-4 py-2 rounded-lg bg-teal-600 text-white font-medium" data-tab="igd">1. IGD & Triase</button>
            <button onclick="switchTab('rwj')" class="tab-btn px-4 py-2 rounded-lg bg-white text-slate-700 font-medium" data-tab="rwj">2. Rawat Jalan</button>
            <button onclick="switchTab('rwi')" class="tab-btn px-4 py-2 rounded-lg bg-white text-slate-700 font-medium" data-tab="rwi">3. Kamar/Bed & Rawat Inap</button>
            <button onclick="switchTab('ok')" class="tab-btn px-4 py-2 rounded-lg bg-white text-slate-700 font-medium" data-tab="ok">4. Ruang Operasi</button>
            <button onclick="switchTab('riwayat')" class="tab-btn px-4 py-2 rounded-lg bg-white text-slate-700 font-medium" data-tab="riwayat">5. Riwayat No. RM</button>
        </div>

        <!-- TAB 1: IGD & TRIASE -->
        <section id="tab-igd" class="tab-panel space-y-6">
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <h2 class="font-bold text-lg mb-4">Input Triase IGD</h2>
                <form id="formIgd" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input name="no_rm" placeholder="No. RM (mis. RM-001)" required class="border p-2 rounded">
                    <input name="waktu_masuk" type="datetime-local" required class="border p-2 rounded">
                    <input name="tekanan_darah" placeholder="Tekanan Darah (120/80)" required class="border p-2 rounded">
                    <input name="frekuensi_nadi" type="number" placeholder="Nadi (x/menit)" required class="border p-2 rounded">
                    <input name="suhu_tubuh" type="number" step="0.1" placeholder="Suhu (36.5)" required class="border p-2 rounded">
                    <input name="spo2" type="number" placeholder="SpO2 (0-100)" required class="border p-2 rounded">
                    <input name="skor_gcs" type="number" placeholder="Skor GCS (3-15)" required class="border p-2 rounded">
                    <select name="kategori_triase" class="border p-2 rounded">
                        <option value="Merah - Resusitasi">Merah - Resusitasi</option>
                        <option value="Kuning - Urgen">Kuning - Urgen</option>
                        <option value="Hijau - Non-Urgen">Hijau - Non-Urgen</option>
                        <option value="Hitam - Meninggal">Hitam - Meninggal</option>
                    </select>
                    <input name="keluhan_utama" placeholder="Keluhan Utama" required class="border p-2 rounded">
                    <button type="submit" class="md:col-span-3 bg-teal-600 text-white py-2 rounded font-semibold hover:bg-teal-700">Simpan Data IGD</button>
                </form>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm overflow-x-auto">
                <h3 class="font-bold mb-3">Daftar Pasien IGD</h3>
                <table class="w-full text-sm text-left border">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="p-2">No. RM</th><th class="p-2">Triase</th><th class="p-2">Vital (SpO2 / GCS)</th><th class="p-2">Status Lanjut</th><th class="p-2">Aksi Disposisi</th>
                        </tr>
                    </thead>
                    <tbody id="tableIgd"></tbody>
                </table>
            </div>
        </section>

        <!-- TAB 2: RAWAT JALAN -->
        <section id="tab-rwj" class="tab-panel hidden space-y-6">
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <h2 class="font-bold text-lg mb-4">Input Pelayanan Rawat Jalan</h2>
                <form id="formRwj" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input name="no_rm" placeholder="No. RM (mis. RM-001)" required class="border p-2 rounded">
                    <input name="id_dokter" type="number" placeholder="ID Dokter (mis. 1)" required class="border p-2 rounded">
                    <input name="nama_poliklinik" placeholder="Nama Poliklinik (mis. Poli Umum)" required class="border p-2 rounded">
                    <input name="anamnesis_keluhan" placeholder="Anamnesis / Keluhan" required class="border p-2 rounded">
                    <button type="submit" class="md:col-span-2 bg-teal-600 text-white py-2 rounded font-semibold hover:bg-teal-700">Simpan Rawat Jalan</button>
                </form>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm overflow-x-auto">
                <h3 class="font-bold mb-3">Daftar Rawat Jalan</h3>
                <table class="w-full text-sm text-left border">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="p-2">No. RM</th><th class="p-2">Poliklinik</th><th class="p-2">Keluhan</th><th class="p-2">Status</th><th class="p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableRwj"></tbody>
                </table>
            </div>
        </section>

        <!-- TAB 3: KAMAR/BED & RAWAT INAP -->
        <section id="tab-rwi" class="tab-panel hidden space-y-6">
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <h2 class="font-bold text-lg mb-3">Peta Ketersediaan Kamar & Bed</h2>
                <div id="gridBed" class="grid grid-cols-2 md:grid-cols-4 gap-3"></div>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <h2 class="font-bold text-lg mb-4">Admisi Pasien Rawat Inap</h2>
                <form id="formRwi" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input name="no_rm" placeholder="No. RM" required class="border p-2 rounded">
                    <select name="id_bed" id="selectBed" required class="border p-2 rounded"></select>
                    <input name="waktu_masuk" type="datetime-local" required class="border p-2 rounded">
                    <input name="dpjp_dokter" type="number" placeholder="ID DPJP Dokter" required class="border p-2 rounded">
                    <button type="submit" class="md:col-span-4 bg-teal-600 text-white py-2 rounded font-semibold hover:bg-teal-700">Proses Admisi</button>
                </form>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm overflow-x-auto">
                <h3 class="font-bold mb-3">Pasien Rawat Inap</h3>
                <table class="w-full text-sm text-left border">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="p-2">No. RM</th><th class="p-2">Kamar/Bed</th><th class="p-2">Status Inap</th><th class="p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableRwi"></tbody>
                </table>
            </div>
        </section>

        <!-- TAB 4: RUANG OPERASI -->
        <section id="tab-ok" class="tab-panel hidden space-y-6">
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <h2 class="font-bold text-lg mb-4">Jadwalkan Ruang Operasi (OK)</h2>
                <form id="formOk" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input name="no_rm" placeholder="No. RM" required class="border p-2 rounded">
                    <select name="kode_ruang_ok" class="border p-2 rounded">
                        <option value="OK-01">OK-01</option>
                        <option value="OK-02">OK-02</option>
                    </select>
                    <input name="jenis_operasi" placeholder="Jenis Operasi" required class="border p-2 rounded">
                    <input name="waktu_mulai" type="datetime-local" required class="border p-2 rounded">
                    <input name="waktu_selesai" type="datetime-local" required class="border p-2 rounded">
                    <input name="dokter_bedah" type="number" placeholder="ID Dokter Bedah" required class="border p-2 rounded">
                    <input name="dokter_anestesi" type="number" placeholder="ID Dokter Anestesi" required class="border p-2 rounded">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="surgical_safety_verified" value="1"> Surgical Safety Verified
                    </label>
                    <button type="submit" class="md:col-span-3 bg-teal-600 text-white py-2 rounded font-semibold hover:bg-teal-700">Simpan Jadwal Operasi</button>
                </form>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm overflow-x-auto">
                <h3 class="font-bold mb-3">Daftar Jadwal Operasi</h3>
                <table class="w-full text-sm text-left border">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="p-2">No. RM</th><th class="p-2">Ruang</th><th class="p-2">Jenis Operasi</th><th class="p-2">Safety Check</th><th class="p-2">Status</th><th class="p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableOk"></tbody>
                </table>
            </div>
        </section>

        <!-- TAB 5: RIWAYAT INTEGRASI -->
        <section id="tab-riwayat" class="tab-panel hidden space-y-4">
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <h2 class="font-bold text-lg mb-3">Cek Riwayat Pelayanan Medis per No. RM</h2>
                <div class="flex gap-2">
                    <input id="searchNoRm" placeholder="Masukkan No. RM (mis. RM-001)" class="border p-2 rounded flex-1">
                    <button onclick="loadRiwayat()" class="bg-teal-600 text-white px-4 py-2 rounded font-semibold">Cari Riwayat</button>
                </div>
                <pre id="riwayatOutput" class="mt-4 bg-slate-900 text-emerald-400 p-4 rounded-lg text-xs overflow-x-auto">Hasil JSON riwayat akan tampil di sini...</pre>
            </div>
        </section>
    </div>

    <script>
        const API = '/api';

        function showAlert(msg, isError = false) {
            const box = document.getElementById('alertBox');
            box.textContent = msg;
            box.className = `mb-4 p-4 rounded-lg text-sm font-medium ${isError ? 'bg-red-100 text-red-800 border border-red-300' : 'bg-emerald-100 text-emerald-800 border border-emerald-300'}`;
            box.classList.remove('hidden');
        }

        async function apiRequest(url, method = 'GET', body = null) {
            const opts = { method, headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' } };
            if (body) opts.body = JSON.stringify(body);
            const res = await fetch(API + url, opts);
            const json = await res.json();
            if (!res.ok) {
                const detail = json.errors ? ' -> ' + JSON.stringify(json.errors) : '';
                showAlert((json.message || 'Terjadi kesalahan') + detail, true);
                throw new Error(json.message);
            }
            if (method !== 'GET') showAlert(json.message);
            return json;
        }

        function switchTab(name) {
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('tab-' + name).classList.remove('hidden');
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.className = b.dataset.tab === name
                    ? 'tab-btn px-4 py-2 rounded-lg bg-teal-600 text-white font-medium'
                    : 'tab-btn px-4 py-2 rounded-lg bg-white text-slate-700 font-medium';
            });
            refreshAll();
        }

        async function refreshAll() {
            // IGD
            const igd = await apiRequest('/igd');
            document.getElementById('tableIgd').innerHTML = igd.data.map(r => `
                <tr class="border-b ${r.is_kritis ? 'bg-red-50' : ''}">
                    <td class="p-2 font-medium">${r.no_rm}</td>
                    <td class="p-2">${r.kategori_triase}</td>
                    <td class="p-2">${r.spo2}% / GCS ${r.skor_gcs} ${r.is_kritis ? '<span class="text-xs bg-red-600 text-white px-1.5 py-0.5 rounded">KRITIS</span>' : ''}</td>
                    <td class="p-2">${r.status_lanjut}</td>
                    <td class="p-2">
                        <button onclick="disposisiIgd(${r.id_igd}, 'Pulang')" class="text-xs bg-slate-200 px-2 py-1 rounded">Pulang</button>
                        <button onclick="disposisiIgd(${r.id_igd}, 'Transfer Rawat Inap')" class="text-xs bg-amber-200 px-2 py-1 rounded">Rawat Inap</button>
                    </td>
                </tr>`).join('');

            // Rawat Jalan
            const rwj = await apiRequest('/rawat-jalan');
            document.getElementById('tableRwj').innerHTML = rwj.data.map(r => `
                <tr class="border-b">
                    <td class="p-2 font-medium">${r.no_rm}</td>
                    <td class="p-2">${r.nama_poliklinik}</td>
                    <td class="p-2">${r.anamnesis_keluhan}</td>
                    <td class="p-2">${r.status_pelayanan}</td>
                    <td class="p-2">
                        <button onclick="selesaiRwj(${r.id_rwj})" class="text-xs bg-teal-100 text-teal-800 px-2 py-1 rounded">Tandai Selesai</button>
                    </td>
                </tr>`).join('');

            // Kamar Bed & Rawat Inap
            const beds = await apiRequest('/kamar-bed');
            document.getElementById('gridBed').innerHTML = beds.data.map(b => `
                <div class="p-3 rounded-lg border ${b.status_bed === 'Kosong' ? 'bg-emerald-50 border-emerald-300' : b.status_bed === 'Terisi' ? 'bg-red-50 border-red-300' : 'bg-amber-50 border-amber-300'}">
                    <div class="font-bold">${b.kode_bed} (${b.kelas_perawatan})</div>
                    <div class="text-xs text-slate-600">${b.nama_ruangan}</div>
                    <div class="mt-1 text-xs font-semibold">Status: ${b.status_bed}</div>
                    ${b.status_bed === 'Dibersihkan' ? `<button onclick="setBedKosong(${b.id_bed})" class="mt-2 text-xs bg-emerald-600 text-white px-2 py-0.5 rounded">Set Kosong</button>` : ''}
                </div>`).join('');

            document.getElementById('selectBed').innerHTML = beds.data.map(b =>
                `<option value="${b.id_bed}">${b.kode_bed} - ${b.kelas_perawatan} (${b.status_bed})</option>`
            ).join('');

            const rwi = await apiRequest('/rawat-inap');
            document.getElementById('tableRwi').innerHTML = rwi.data.map(r => `
                <tr class="border-b">
                    <td class="p-2 font-medium">${r.no_rm}</td>
                    <td class="p-2">${r.kamar_bed?.kode_bed ?? '-'}</td>
                    <td class="p-2">${r.status_inap}</td>
                    <td class="p-2">
                        ${r.status_inap !== 'Selesai / Pulang' ? `<button onclick="pulangRwi(${r.id_rwi})" class="text-xs bg-blue-600 text-white px-2 py-1 rounded">Pulangkan Pasien</button>` : '-'}
                    </td>
                </tr>`).join('');

            // Ruang Operasi
            const ok = await apiRequest('/operasi');
            document.getElementById('tableOk').innerHTML = ok.data.map(o => `
                <tr class="border-b">
                    <td class="p-2 font-medium">${o.no_rm}</td>
                    <td class="p-2">${o.kode_ruang_ok}</td>
                    <td class="p-2">${o.jenis_operasi}</td>
                    <td class="p-2">${o.surgical_safety_verified ? 'Terverifikasi' : 'Belum'}</td>
                    <td class="p-2">${o.status_operasi}</td>
                    <td class="p-2">
                        <button onclick="mulaiOperasi(${o.id_operasi})" class="text-xs bg-indigo-600 text-white px-2 py-1 rounded">Mulai Operasi</button>
                    </td>
                </tr>`).join('');
        }

        // Form Handlers
        document.getElementById('formIgd').onsubmit = async (e) => {
            e.preventDefault();
            const data = Object.fromEntries(new FormData(e.target));
            await apiRequest('/igd', 'POST', data);
            e.target.reset(); refreshAll();
        };
        async function disposisiIgd(id, status_lanjut) {
            await apiRequest(`/igd/${id}/disposisi`, 'PATCH', { status_lanjut });
            refreshAll();
        }

        document.getElementById('formRwj').onsubmit = async (e) => {
            e.preventDefault();
            const data = Object.fromEntries(new FormData(e.target));
            await apiRequest('/rawat-jalan', 'POST', data);
            e.target.reset(); refreshAll();
        };
        async function selesaiRwj(id) {
            await apiRequest(`/rawat-jalan/${id}`, 'PUT', { status_pelayanan: 'Selesai' });
            refreshAll();
        }

        document.getElementById('formRwi').onsubmit = async (e) => {
            e.preventDefault();
            const data = Object.fromEntries(new FormData(e.target));
            await apiRequest('/rawat-inap/admisi', 'POST', data);
            e.target.reset(); refreshAll();
        };
        async function pulangRwi(id) {
            await apiRequest(`/rawat-inap/${id}/pulang`, 'PATCH', {});
            refreshAll();
        }
        async function setBedKosong(id) {
            await apiRequest(`/kamar-bed/${id}/status`, 'PATCH', { status_bed: 'Kosong' });
            refreshAll();
        }

        document.getElementById('formOk').onsubmit = async (e) => {
            e.preventDefault();
            const fd = new FormData(e.target);
            const data = Object.fromEntries(fd);
            data.surgical_safety_verified = fd.has('surgical_safety_verified');
            await apiRequest('/operasi', 'POST', data);
            e.target.reset(); refreshAll();
        };
        async function mulaiOperasi(id) {
            await apiRequest(`/operasi/${id}/status`, 'PATCH', { status_operasi: 'Berlangsung' });
            refreshAll();
        }

        async function loadRiwayat() {
            const noRm = document.getElementById('searchNoRm').value.trim();
            if (!noRm) return;
            const res = await apiRequest(`/pelayanan-medis/riwayat/${encodeURIComponent(noRm)}`);
            document.getElementById('riwayatOutput').textContent = JSON.stringify(res.data, null, 2);
        }

        refreshAll();
    </script>
</body>
</html>