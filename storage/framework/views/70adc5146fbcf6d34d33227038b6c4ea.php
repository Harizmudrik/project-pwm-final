

<?php $__env->startSection('title', 'Regulasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-primary py-7 min-vh-100" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
    <div class="container">
        <div class="text-center text-white mb-5">
            <h1 class="fw-bold display-5 animated-gradient">📑 Regulasi</h1>
            <p class="fs-4 mb-0 lead text-white-75">Daftar regulasi dan peraturan resmi yang berlaku sebagai pedoman bersama</p>
        </div>

        
        
        <form id="filterForm" class="mb-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div class="input-group w-100 w-md-50 order-1 order-md-0">
                    <span class="input-group-text bg-white border-0 rounded-start shadow-sm">🔎</span>
                    <input id="globalSearch" type="search" class="form-control rounded-end shadow-sm" placeholder="Cari nama regulasi, penerbit, atau jenis..." aria-label="Cari regulasi">
                </div>
                
                <div class="d-flex gap-2 align-items-center flex-wrap order-0 order-md-1">
                    <select id="filterJenis" class="form-select shadow-sm" aria-label="Filter jenis" style="min-width:160px;">
                        <option value="">Semua Jenis</option>
                    </select>
                    <select id="filterPenerbit" class="form-select shadow-sm d-none d-md-inline-block" aria-label="Filter penerbit" style="min-width:200px;">
                        <option value="">Semua Penerbit</option>
                    </select>
                    
                    <button type="button" id="clearFilters" class="btn btn-outline-light border-0 shadow-sm rounded-pill px-3 py-2" title="Reset semua filter dan pencarian" style="background: rgba(255,255,255,0.08); color: #fff;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Reset filter & pencarian">
                        <i class="fas fa-eraser me-1"></i>Reset
                    </button>
                    
                    <button type="button" id="exportCsv" class="btn btn-outline-light border-0 shadow-sm rounded-pill px-3 py-2" title="Export daftar yang sedang tampil (CSV)" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Export CSV">
                        <i class="fas fa-file-csv me-1"></i>Export CSV
                    </button>
                </div>
            </div>
        </form>

        ---

        
        <div class="card shadow-xl border-0 rounded-5 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-semibold text-primary">
                        <i class="fas fa-list me-2"></i>
                        Daftar Regulasi Terkini
                    </h5>
                </div>
                <div class="text-end">
                    <small class="text-muted d-block">Terakhir diperbarui: <span id="lastUpdated">30 September 2025</span></small>
                    <small class="text-muted d-block">Hasil: <span id="resultCount">—</span></small>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center mb-0" id="regulationTable">
                        <thead class="table-primary">
                            <tr>
                                <th scope="col" class="fw-bold text-white text-start ps-4">
                                    <i class="fas fa-tag me-1"></i>Nama Regulasi
                                </th>
                                <th scope="col" class="fw-bold text-white">
                                    <i class="fas fa-calendar me-1"></i>Tanggal Terbit
                                </th>
                                <th scope="col" class="fw-bold text-white">
                                    <i class="fas fa-building me-1"></i>Penerbit
                                </th>
                                <th scope="col" class="fw-bold text-white">
                                    <i class="fas fa-download me-1"></i>Aksi
                                </th>
                                <th scope="col" class="fw-bold text-white">
                                    <i class="fas fa-certificate me-1"></i>Jenis
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr class="border-bottom" data-jenis-text="Peraturan" data-penerbit-text="Kementerian Pendidikan">
                                <td class="text-start fw-medium ps-4">
                                    <i class="fas fa-graduation-cap text-primary me-2"></i>
                                    Regulasi Akademik 2025
                                </td>
                                <td data-order="20250112" class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    12 Januari 2025
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                        <i class="fas fa-university me-1"></i>
                                        Kementerian Pendidikan
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="btn btn-sm btn-primary rounded-pill shadow-sm btn-preview" 
                                            data-title="Regulasi Akademik 2025" 
                                            data-date="12 Januari 2025" 
                                            data-publisher="Kementerian Pendidikan" 
                                            data-link="/documents/regulasi-akademik-2025.pdf"
                                            data-description="Peraturan lengkap mengenai tata kelola akademik untuk tahun 2025"
                                            title="Lihat detail">
                                            <i class="fas fa-eye me-1"></i>Preview
                                        </a>
                                        <a href="/documents/regulasi-akademik-2025.pdf" 
                                            class="btn btn-sm btn-outline-primary rounded-pill shadow-sm btn-download" 
                                            download="Regulasi_Akademik_2025.pdf"
                                            title="Download PDF">
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary rounded-pill px-3 py-2">
                                        <i class="fas fa-gavel me-1"></i>
                                        Peraturan
                                    </span>
                                </td>
                            </tr>
                            <tr class="border-bottom" data-jenis-text="Pedoman" data-penerbit-text="Muhammadiyah">
                                <td class="text-start fw-medium ps-4">
                                    <i class="fas fa-users text-success me-2"></i>
                                    Pedoman Organisasi 2024
                                </td>
                                
                                <td data-order="20240801" class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Agustus 2024
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                        <i class="fas fa-mosque me-1"></i>
                                        Muhammadiyah
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="btn btn-sm btn-success rounded-pill shadow-sm btn-preview" 
                                            data-title="Pedoman Organisasi 2024" 
                                            data-date="Agustus 2024" 
                                            data-publisher="Muhammadiyah" 
                                            data-link="/documents/pedoman-organisasi-2024.pdf"
                                            data-description="Pedoman lengkap tata kelola organisasi Muhammadiyah tahun 2024">
                                            <i class="fas fa-eye me-1"></i>Preview
                                        </a>
                                        <a href="/documents/pedoman-organisasi-2024.pdf" 
                                            class="btn btn-sm btn-outline-success rounded-pill shadow-sm btn-download" 
                                            download="Pedoman_Organisasi_2024.pdf"
                                            title="Download Dokumen">
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        <i class="fas fa-book me-1"></i>
                                        Pedoman
                                    </span>
                                </td>
                            </tr>
                            <tr class="border-bottom" data-jenis-text="Keamanan" data-penerbit-text="Kominfo">
                                <td class="text-start fw-medium ps-4">
                                    <i class="fas fa-shield-alt text-danger me-2"></i>
                                    Aturan Keamanan Data
                                </td>
                                <td data-order="20240505" class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    5 Mei 2024
                                </td>
                                <td>
                                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">
                                        <i class="fas fa-network-wired me-1"></i>
                                        Kominfo
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="btn btn-sm btn-danger rounded-pill shadow-sm btn-preview" 
                                            data-title="Aturan Keamanan Data" 
                                            data-date="5 Mei 2024" 
                                            data-publisher="Kominfo" 
                                            data-link="/documents/aturan-keamanan-data-2024.pdf"
                                            data-description="Peraturan terkait keamanan dan perlindungan data pribadi">
                                            <i class="fas fa-eye me-1"></i>Preview
                                        </a>
                                        <a href="/documents/aturan-keamanan-data-2024.pdf" 
                                            class="btn btn-sm btn-outline-danger rounded-pill shadow-sm btn-download" 
                                            download="Aturan_Keamanan_Data_2024.pdf"
                                            title="Download Panduan">
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-danger rounded-pill px-3 py-2">
                                        <i class="fas fa-lock me-1"></i>
                                        Keamanan
                                    </span>
                                </td>
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="previewModalLabel">
                    <i class="fas fa-file-pdf me-2"></i>Preview Dokumen
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-2"><strong><i class="fas fa-file-alt me-2 text-primary"></i>Judul:</strong></p>
                        <p class="ms-4" id="modalTitle">-</p>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-2"><strong><i class="fas fa-calendar me-2 text-primary"></i>Tanggal Terbit:</strong></p>
                        <p class="ms-4" id="modalDate">-</p>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-2"><strong><i class="fas fa-building me-2 text-primary"></i>Penerbit:</strong></p>
                        <p class="ms-4" id="modalPublisher">-</p>
                    </div>
                </div>
                <div class="alert alert-info mb-3" id="modalDescription">
                    <i class="fas fa-info-circle me-2"></i><span id="descriptionText">-</span>
                </div>
                <div class="ratio ratio-16x9 bg-light rounded border">
                    <iframe id="modalFrame" src="about:blank" style="border:0;" title="Dokumen Preview"></iframe>
                </div>
                <div class="alert alert-warning mt-3 small">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Catatan:</strong> Jika preview tidak muncul, klik tombol "Buka di Tab Baru" atau "Download" untuk melihat dokumen.
                </div>
            </div>
            <div class="modal-footer">
                <a id="modalOpenNew" href="#" target="_blank" class="btn btn-info rounded-pill">
                    <i class="fas fa-external-link-alt me-1"></i>Buka di Tab Baru
                </a>
                <a id="modalDownload" href="#" download class="btn btn-primary rounded-pill">
                    <i class="fas fa-download me-1"></i>Download
                </a>
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>


<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<style>
    :root{
        --card-radius: 1.5rem;
        --accent: #007bff;
    }
    .card {
        border-radius: var(--card-radius) !important;
        background: #fff;
        transition: transform 0.22s ease-in-out, box-shadow 0.22s ease-in-out;
    }
    .card:hover {
        transform: translateY(-3px); /* Sedikit diturunkan agar tidak terlalu agresif */
        box-shadow: 0 15px 30px rgba(0, 123, 255, 0.12) !important;
    }

    /* Animated gradient title */
    .animated-gradient{
        /* Warna diubah agar lebih kontras di latar biru */
        background: linear-gradient(90deg, #fff 0%, #a0d4ff 30%, #fff 60%); 
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: floatTitle 6s ease-in-out infinite;
    }
    @keyframes floatTitle{
        0%{transform: translateY(0)}
        50%{transform: translateY(-4px)} /* Perubahan kecil */
        100%{transform: translateY(0)}
    }

    #regulationTable thead {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
    }
    #regulationTable tbody tr {
        transition: background-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
        border-bottom: 1px solid #eef2f6;
        background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,255,0.95));
        /* border-radius: 12px; /* Dihilangkan agar border-bottom berfungsi baik */
    }
    #regulationTable tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.04); /* Lebih halus */
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    #regulationTable tbody tr td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
    }

    .btn {
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .badge {
        font-size: 0.875rem;
        transition: all 0.18s ease;
    }

    /* DataTables custom controls: TIDAK TERPAKAI KARENA DATA TABLE DOM DIUBAH KE lrtip*/

    .min-vh-100 { min-height: 100vh; }

    /* Download button loading state */
    .btn-download.downloading {
        pointer-events: none;
        opacity: 0.7; /* Sedikit lebih terlihat */
    }
    .btn-download.downloading::after {
        content: "";
        display: inline-block;
        width: 14px;
        height: 14px;
        margin-left: 8px;
        border: 2px solid currentColor;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spinner 0.6s linear infinite;
    }
    @keyframes spinner {
        to { transform: rotate(360deg); }
    }

    /* Modal enhancements */
    .modal-xl {
        max-width: 1200px;
    }
    #modalFrame {
        min-height: 600px;
    }

    /* small screens */
    @media (max-width: 768px) {
        .display-5 { font-size: 2rem; }
        .fs-4 { font-size: 1.1rem; }
        #regulationTable th, #regulationTable td { padding: 0.65rem 0.45rem; font-size: 0.9rem; }
        /* d-md-inline-block untuk filter penerbit diubah ke 'd-none' di HTML, jadi ini opsional */
        .modal-xl { max-width: 100%; margin: 0; }
        .modal-content { min-height: 100vh; border-radius: 0; }
        #modalFrame { min-height: 400px; }
        .py-7 { padding-top: 3rem !important; padding-bottom: 3rem !important; }
        .container { padding: 0 10px; }
    }

    /* Tambahkan style untuk toast */
    .toast.bg-success { background-color: #28a745 !important; }
    .toast.bg-danger { background-color: #dc3545 !important; }

</style>
<?php $__env->stopPush(); ?>


<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        // Indeks kolom untuk filter
        var jenisIdx = 4;    // kolom Jenis (index 4)
        var penerbitIdx = 2; // kolom Penerbit (index 2)

        // Debounce helper untuk search
        function debounce(func, wait) {
            var timeout;
            return function() {
                var context = this, args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(function(){ func.apply(context, args); }, wait);
            };
        }

        // Inisialisasi DataTable
        var table = $('#regulationTable').DataTable({
            // Hilangkan search default DataTables dan limit/paginator/info di atas
            dom: 'lrtip', // l=length, r=processing, t=table, i=info, p=paging. f (filter/search) dihilangkan.
            language: {
                // ... (tetap sama)
                lengthMenu: "Tampilkan _MENU_ regulasi per halaman",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ regulasi",
                infoEmpty: "Tidak ada regulasi yang ditampilkan",
                infoFiltered: "(disaring dari _MAX_ regulasi total)",
                paginate: { first: "«", last: "»", previous: "←", next: "→" },
                zeroRecords: "Tidak ada regulasi yang ditemukan",
                emptyTable: "Belum ada data regulasi"
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
            order: [[1, 'desc']], // Urutkan berdasarkan tanggal terbit descending
            responsive: true,
            // Tambahkan kolom definitions agar DataTables tahu cara mengambil data
            columnDefs: [
                { 
                    // Kolom Jenis (index 4): ambil dari data attribute tr
                    targets: jenisIdx, 
                    render: function (data, type, row, meta) {
                        if (type === 'filter' || type === 'sort') {
                             // Ambil nilai dari data attribute pada <tr>
                            return $(row).attr('data-jenis-text') || $('<div>').html(data).text().trim();
                        }
                        return data;
                    }
                },
                { 
                    // Kolom Penerbit (index 2): ambil dari data attribute tr
                    targets: penerbitIdx, 
                    render: function (data, type, row, meta) {
                        if (type === 'filter' || type === 'sort') {
                             // Ambil nilai dari data attribute pada <tr>
                            return $(row).attr('data-penerbit-text') || $('<div>').html(data).text().trim();
                        }
                        return data;
                    }
                },
                 { // Kolom Tanggal Terbit (index 1): menggunakan data-order untuk sorting tanggal yang benar
                    targets: 1,
                    type: 'date',
                    render: function (data, type, row, meta) {
                        if (type === 'sort') {
                            // Mencari data-order dari elemen <td>
                            return $(meta.settings.aoData[meta.row].nTr).find('td:eq(1)').attr('data-order') || 0;
                        }
                        return data;
                    }
                }
            ],
            initComplete: function () {
                var api = this.api();

                // Fungsi untuk mengambil nilai unik dari kolom (lebih baik mengambil dari data attribute jika ada)
                function getUniqueValues(colIndex, dataAttr) {
                    var values = new Set();
                    api.rows().every(function () {
                        var data = this.node().outerHTML; // Ambil seluruh baris HTML untuk mencari data-attribute
                        var $row = $(data);
                        var text = $row.attr(dataAttr) || $('<div>').html(this.data()[colIndex]).text().trim();
                        if (text) values.add(text);
                    });
                    return Array.from(values).sort(function(a, b){ return a.localeCompare(b); });
                }

                var jenisSet = getUniqueValues(jenisIdx, 'data-jenis-text');
                var penerbitSet = getUniqueValues(penerbitIdx, 'data-penerbit-text');
                
                // isi opsi filter tanpa merubah opsi default
                $('#filterJenis option:gt(0)').remove(); // Hapus opsi lama kecuali "Semua Jenis"
                jenisSet.forEach(function(j){
                    var safe = $('<div>').text(j).html();
                    $('#filterJenis').append('<option value="'+safe+'">'+safe+'</option>');
                });

                $('#filterPenerbit option:gt(0)').remove(); // Hapus opsi lama kecuali "Semua Penerbit"
                penerbitSet.forEach(function(p){
                    var safe = $('<div>').text(p).html();
                    $('#filterPenerbit').append('<option value="'+safe+'">'+safe+'</option>');
                });

                // Helper: simpan filter ke localStorage
                function saveFiltersToStorage() {
                    var obj = {
                        search: $('#globalSearch').val() || '',
                        jenis: $('#filterJenis').val() || '',
                        penerbit: $('#filterPenerbit').val() || ''
                    };
                    try {
                        localStorage.setItem('regulations_filters', JSON.stringify(obj));
                    } catch (e) {
                        console.warn('Cannot save filters to localStorage', e);
                    }
                }

                // Update counter hasil (menghitung rows yang sedang tampil)
                function updateResultCount() {
                    var count = api.rows({ search: 'applied' }).count();
                    $('#resultCount').text(count + ' regulasi');
                }
                
                // Sambungkan kontrol custom ke DataTables search (debounced)
                var doGlobalSearch = debounce(function(){
                    var v = $('#globalSearch').val();
                    table.search(v).draw();
                    saveFiltersToStorage();
                    updateResultCount();
                }, 220);

                $('#globalSearch').on('keyup change', doGlobalSearch);
                
                // Filter per kolom: jenis
                $('#filterJenis').on('change', function(){
                    var val = $(this).val();
                    if(val) {
                        // Mencari string lengkap (regex: ^...$)
                        api.column(jenisIdx).search('^' + $.fn.dataTable.util.escapeRegex(val) + '$', true, false).draw();
                    } else {
                        api.column(jenisIdx).search('').draw();
                    }
                    saveFiltersToStorage();
                    updateResultCount();
                });

                // Filter per kolom: penerbit
                $('#filterPenerbit').on('change', function(){
                    var val = $(this).val();
                    if(val) {
                        // Mencari string lengkap (regex: ^...$)
                        api.column(penerbitIdx).search('^' + $.fn.dataTable.util.escapeRegex(val) + '$', true, false).draw();
                    } else {
                        api.column(penerbitIdx).search('').draw();
                    }
                    saveFiltersToStorage();
                    updateResultCount();
                });

                // Restore saved filters from localStorage (jika ada)
                try {
                    var saved = JSON.parse(localStorage.getItem('regulations_filters') || '{}');
                    if (Object.keys(saved).length > 0) {
                        if (saved.search) {
                            $('#globalSearch').val(saved.search);
                            table.search(saved.search);
                        }
                        if (saved.jenis) {
                            $('#filterJenis').val(saved.jenis);
                        }
                        if (saved.penerbit) {
                            $('#filterPenerbit').val(saved.penerbit);
                        }
                        // Draw/trigger change untuk menerapkan filter
                        // Filter kolom akan diterapkan di sini
                        $('#filterJenis').trigger('change'); 
                        $('#filterPenerbit').trigger('change');
                        
                        // DataTables akan draw saat filter kolom diterapkan, jadi table.draw() tidak perlu lagi di sini
                        // table.draw(); 
                    } else {
                        table.draw();
                    }
                } catch (e) {
                    console.warn('Error restoring filters', e);
                    table.draw(); // Pastikan tabel di-draw minimal sekali
                }

                // Set initial result count (setelah restore filter)
                updateResultCount();
                
                // Clear / Reset handler
                $('#clearFilters').on('click', function(){
                    // clear UI
                    $('#globalSearch').val('');
                    $('#filterJenis').val('');
                    $('#filterPenerbit').val('');

                    // clear DataTables search states
                    table.search('');
                    api.column(jenisIdx).search('');
                    api.column(penerbitIdx).search('');
                    table.draw();

                    // remove saved filters
                    try {
                        localStorage.removeItem('regulations_filters');
                    } catch(e){
                        console.warn('Cannot remove localStorage item', e);
                    }

                    // update counter
                    updateResultCount();

                    // give small focus back to search
                    $('#globalSearch').focus();
                });

                // Export CSV handler (mengambil data yang sedang terlihat / terfilter)
                $('#exportCsv').on('click', function(){
                    var rows = api.rows({ search: 'applied' }).data().toArray();
                    if (!rows || rows.length === 0) {
                        showNotification('danger', 'Tidak ada data untuk diekspor.');
                        return;
                    }

                    // Prepare CSV header
                    var csvRows = [];
                    csvRows.push(['Nama Regulasi', 'Tanggal Terbit', 'Penerbit', 'Jenis']);

                    rows.forEach(function(r){
                        // Ambil data dari baris DataTables
                        // r[0]=Nama, r[1]=Tgl, r[2]=Penerbit (HTML), r[3]=Aksi (HTML), r[4]=Jenis (HTML)
                        
                        // Ambil teks bersih. Gunakan .node() untuk mencari data-attributes.
                        var rowNode = api.row(r).node();
                        
                        var nama = $('<div>').html(r[0]).text().trim();
                        var tanggal = $('<div>').html(r[1]).text().trim();
                        // Ambil nilai teks murni dari data-attribute yang sudah kita buat
                        var penerbit = $(rowNode).attr('data-penerbit-text') || $('<div>').html(r[2]).text().trim();
                        var jenis = $(rowNode).attr('data-jenis-text') || $('<div>').html(r[4]).text().trim();

                        csvRows.push([nama, tanggal, penerbit, jenis]);
                    });

                    // Convert ke CSV string (escape jika perlu)
                    function escapeCsv(value) {
                        if (value == null) return '';
                        var s = value.toString();
                        // Ganti enter dengan spasi agar CSV tidak kacau
                        s = s.replace(/\n/g, ' '); 
                        if (s.search(/("|,|\n)/g) >= 0) {
                            s = '"' + s.replace(/"/g, '""') + '"';
                        }
                        return s;
                    }

                    var csvString = csvRows.map(function(row){ return row.map(escapeCsv).join(','); }).join('\n');
                    // Tambahkan BOM (Byte Order Mark) untuk encoding UTF-8 agar karakter spesial terbaca di Excel
                    var finalCsvData = '\ufeff' + csvString; 
                    var blob = new Blob([finalCsvData], {type: 'text/csv;charset=utf-8;'});
                    var filename = 'regulasi_export_' + (new Date()).toISOString().slice(0,10).replace(/-/g, '') + '.csv';

                    if (navigator.msSaveBlob) { // IE10+
                        navigator.msSaveBlob(blob, filename);
                    } else {
                        var link = document.createElement("a");
                        if (link.download !== undefined) {
                            var url = URL.createObjectURL(blob);
                            link.setAttribute("href", url);
                            link.setAttribute("download", filename);
                            link.style.visibility = 'hidden';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                            URL.revokeObjectURL(url);
                            showNotification('success', '✓ CSV diekspor: ' + filename);
                        } else {
                            showNotification('danger', 'Browser Anda tidak mendukung eksport CSV otomatis.');
                        }
                    }
                });

                // Enable Bootstrap tooltips (menggunakan JS native Bootstrap)
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        });

        // ========== PREVIEW MODAL HANDLING ==========
        $(document).on('click', '.btn-preview', function(e){
            e.preventDefault();
            
            var title = $(this).data('title') || 'Dokumen Regulasi';
            var date = $(this).data('date') || '-';
            var publisher = $(this).data('publisher') || '-';
            var link = $(this).data('link') || 'about:blank';
            var description = $(this).data('description') || 'Tidak ada deskripsi tersedia.';

            // Update modal content
            $('#modalTitle').text(title);
            $('#modalDate').text(date);
            $('#modalPublisher').text(publisher);
            $('#descriptionText').text(description);
            
            // Set iframe source for preview
            // Tambahkan parameter untuk mencegah caching (opsional)
            var previewLink = link.includes('?') ? link + '&preview=true' : link + '?preview=true';
            $('#modalFrame').attr('src', previewLink);
            
            // Set download links
            var filename = title.replace(/\s+/g, '_') + '.pdf';
            $('#modalDownload').attr({
                'href': link,
                'download': filename
            });
            $('#modalOpenNew').attr('href', link);

            // Show modal (menggunakan JS native Bootstrap)
            var previewModalEl = document.getElementById('previewModal');
            var previewModal = bootstrap.Modal.getOrCreateInstance(previewModalEl); 
            previewModal.show();
        });

        // Clear iframe when modal is closed to save resources
        $('#previewModal').on('hidden.bs.modal', function () {
            $('#modalFrame').attr('src', 'about:blank');
        });

        // ========== DOWNLOAD BUTTON HANDLING ==========
        $(document).on('click', '.btn-download', function(e){
            var $btn = $(this);
            var href = $btn.attr('href');
            var filename = $btn.attr('download') || 'dokumen.pdf';

            // Cek jika link tidak valid/placeholder
            if (!href || href === '#' || href === 'javascript:void(0)') {
                e.preventDefault();
                showNotification('danger', '⚠️ Link download belum tersedia untuk dokumen ini.');
                return;
            }

            // Tambahkan loading state
            if (!$btn.hasClass('downloading')) {
                var originalHtml = $btn.html();
                $btn.addClass('downloading').data('original-html', originalHtml);
                $btn.html('<i class="fas fa-spinner fa-spin me-1"></i>Downloading...');

                // Hapus loading state setelah delay (simulasi download selesai)
                setTimeout(function(){
                    $btn.removeClass('downloading');
                    $btn.html($btn.data('original-html'));
                    showNotification('success', '✓ Download dimulai: ' + filename);
                }, 1500);
            }
            
            // Biarkan browser menangani download
        });

        // ========== NOTIFICATION HELPER FUNCTION (Menggunakan Bootstrap Toast) ==========
        function showNotification(type, message) {
            var bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
            var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            var toastHtml = `
                <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
                    <div id="liveToast" class="toast align-items-center ${bgClass} text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body d-flex align-items-center">
                                <i class="fas ${icon} me-2"></i>
                                <span>${message}</span>
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            `;
            
            // Tambahkan Toast ke body
            var $toastContainer = $(toastHtml);
            $('body').append($toastContainer);

            // Inisialisasi dan tampilkan Toast
            var toastEl = document.getElementById('liveToast');
            var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
            toast.show();

            // Hapus kontainer setelah hilang
            $toastContainer.on('hidden.bs.toast', function () {
                $toastContainer.remove();
            });
        }

        // ========== KEYBOARD SHORTCUTS ==========
        // Ctrl/Cmd + K fokus ke search
        $(document).on('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
                e.preventDefault();
                $('#globalSearch').focus().select();
            }
            // ESC to close modal
            if (e.key === 'Escape' && $('#previewModal').hasClass('show')) {
                var modal = bootstrap.Modal.getInstance(document.getElementById('previewModal'));
                if (modal) modal.hide();
            }
        });

        // ========== ACCESSIBILITY ENHANCEMENTS ==========
        // Add aria-labels for better screen reader support
        $('.btn-preview').attr('aria-label', 'Preview dokumen');
        $('.btn-download').attr('aria-label', 'Download dokumen');

        // ========== CONSOLE LOG ON PAGE LOAD ==========
        console.log('✓ Regulasi page loaded successfully');
        console.log('✓ Preview & Download functions initialized');
        console.log('✓ Total regulations:', $('#regulationTable tbody tr').length);
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-pwm-final\resources\views\noauth\regulasi\index.blade.php ENDPATH**/ ?>