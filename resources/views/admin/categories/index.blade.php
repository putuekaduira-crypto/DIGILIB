@extends('admin.layout')

@section('title', 'DIGILIB - Manajemen Kategori')

@section('content')

@php
    $palette = ['ic-blue', 'ic-green', 'ic-indigo', 'ic-orange'];
@endphp

<div class="page-head">
    <div class="page-head-text">
        <div class="crumbs">Katalog Master <i class="bi bi-chevron-right"></i> <span>Klasifikasi Kategori</span></div>
        <h1>Manajemen Kategori &amp; Bidang Studi</h1>
        <p>Kelola taksonomi buku berdasarkan kurikulum vokasi, bidang studi, dan DDC
           (Dewey Decimal Classification) untuk memudahkan alokasi rak fisik dan pencarian siswa.</p>
    </div>

    <div class="page-head-actions">
        <a href="#" class="btn-ghost" onclick="alert('Fitur ekspor skema belum dibuat.'); return false;">
            <i class="bi bi-download"></i> Ekspor<br>Skema
        </a>
        <button type="button" class="btn-blue" id="btnTambah">
            <i class="bi bi-plus-circle"></i> + Tambah<br>Kategori Baru
        </button>
    </div>
</div>

<div class="stat-row">
    <div class="a-stat">
        <div>
            <div class="a-stat-label">TOTAL KATEGORI</div>
            <div class="a-stat-value"><b>{{ $totalKategori }}</b> <span>Kategori Aktif</span></div>
            <div class="a-stat-note ok">
                <i class="bi bi-check-circle"></i>
                @if ($totalKategori === $totalAktif)
                    Seluruh kategori terindeks rak
                @else
                    {{ $totalAktif }} aktif, {{ $totalKategori - $totalAktif }} nonaktif
                @endif
            </div>
        </div>
        <span class="a-stat-icon"><i class="bi bi-folder-check"></i></span>
    </div>

    <div class="a-stat">
        <div>
            <div class="a-stat-label">KATEGORI TERPADAT</div>
            <div class="a-stat-value big">{{ $terpadat?->name ?? '-' }}</div>
            <div class="a-stat-note blue">
                <i class="bi bi-book"></i> {{ number_format($terpadat?->books_count ?? 0, 0, ',', '.') }} Judul terdaftar aktif
            </div>
        </div>
        <span class="a-stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
    </div>

    <div class="a-stat">
        <div>
            <div class="a-stat-label">TOTAL KOLEKSI</div>
            <div class="a-stat-value"><b>{{ number_format($totalBuku, 0, ',', '.') }}</b> <span>Judul Buku</span></div>
            <div class="a-stat-note"><i class="bi bi-mortarboard"></i> Seluruh koleksi digital perpustakaan</div>
        </div>
        <span class="a-stat-icon"><i class="bi bi-diagram-3"></i></span>
    </div>
</div>

<form action="{{ route('admin.categories.index') }}" method="GET" class="filter-bar" id="filterForm">
    <div class="f-search">
        <i class="bi bi-search"></i>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari kategori...">
    </div>

    <span class="f-label">Kelompok Keahlian:</span>
    <div class="chips">
        <a href="{{ route('admin.categories.index', array_filter(['q' => $q, 'urut' => $urut])) }}"
           class="chip {{ !$kelompok ? 'on' : '' }}">Semua ({{ $totalKategori }})</a>
        @foreach ($kelompokList as $k)
            <a href="{{ route('admin.categories.index', array_filter(['q' => $q, 'urut' => $urut, 'kelompok' => $k->kelompok])) }}"
               class="chip {{ $kelompok === $k->kelompok ? 'on' : '' }}">{{ $k->kelompok }} ({{ $k->total }})</a>
        @endforeach
    </div>

    @if ($kelompok) <input type="hidden" name="kelompok" value="{{ $kelompok }}"> @endif

    <span class="f-label">Urutkan:</span>
    <select name="urut" class="f-select" onchange="document.getElementById('filterForm').submit()">
        <option value="koleksi" @selected($urut === 'koleksi')>Koleksi Terbanyak</option>
        <option value="nama"    @selected($urut === 'nama')>Nama A–Z</option>
        <option value="terbaru" @selected($urut === 'terbaru')>Terbaru</option>
    </select>
</form>

<div class="table-card">
    <table class="a-table">
        <thead>
            <tr>
                <th>NO / KODE<br>KATEGORI</th>
                <th>IKON &amp; NAMA KATEGORI</th>
                <th>DESKRIPSI<br>SINGKAT</th>
                <th>KLASIFIKASI DDC</th>
                <th>JUMLAH<br>KOLEKSI</th>
                <th>STATUS</th>
                <th class="th-act"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $c)
                <tr>
                    <td><span class="code-chip">{{ $c->code ?: '-' }}</span></td>

                    <td>
                        <div class="name-cell">
                            <span class="n-icon {{ $palette[$loop->index % 4] }}"><i class="bi {{ $c->icon ?: 'bi-journal-text' }}"></i></span>
                            <div>
                                <div class="n-title">{{ $c->name }}</div>
                                <div class="n-slug">/categories/{{ $c->slug ?: \Illuminate\Support\Str::slug($c->name) }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="desc-cell">{{ \Illuminate\Support\Str::limit($c->description ?: 'Belum ada deskripsi.', 60) }}</td>

                    <td>
                        @if ($c->ddc_code || $c->ddc_label)
                            <span class="ddc-chip"><i class="bi bi-hash"></i>
                                <span>{{ $c->ddc_code }}{{ $c->ddc_code && $c->ddc_label ? ' - ' : '' }}{{ $c->ddc_label }}</span>
                            </span>
                        @else
                            <span class="muted">-</span>
                        @endif
                    </td>

                    <td><span class="count-pill">{{ number_format($c->books_count, 0, ',', '.') }}<br>Buku</span></td>

                    <td>
                        <span class="status {{ $c->status === 'aktif' ? 'st-on' : 'st-off' }}">
                            <i class="bi bi-circle-fill"></i> {{ ucfirst($c->status ?? 'aktif') }}
                        </span>
                    </td>

                    <td class="act-cell">
                        <button type="button" class="icon-btn btn-edit" title="Ubah"
                                data-cat="{{ json_encode($c->only(['id','name','code','kelompok','ddc_code','ddc_label','icon','description','status']), JSON_HEX_APOS | JSON_HEX_QUOT) }}">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="inline-form"
                              onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($c->name) }}&quot;?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">
                        <i class="bi bi-inbox"></i>
                        <div>Belum ada kategori{{ $q || $kelompok ? ' yang cocok dengan filter' : '' }}.</div>
                        <small>Klik "Tambah Kategori Baru" untuk membuat yang pertama.</small>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="modal-back" id="catModal" aria-hidden="true">
    <div class="modal-box">
        <div class="modal-head">
            <h2 id="modalTitle">Tambah Kategori Baru</h2>
            <button type="button" class="icon-btn" id="btnClose" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" id="catForm">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="methodInput" disabled>
            <input type="hidden" name="_mode" value="{{ old('_mode', 'create') }}" id="modeInput">
            <input type="hidden" name="_id" value="{{ old('_id') }}" id="idInput">

            @if ($errors->any())
                <div class="alert alert-error" style="margin:0 24px 8px">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>@foreach ($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
                </div>
            @endif

            <div class="modal-body">
                <div class="fg full">
                    <label for="f_name">Nama Kategori <em>*</em></label>
                    <input type="text" id="f_name" name="name" value="{{ old('name') }}" placeholder="Contoh: Ekonomi dan Bisnis" required maxlength="100">
                </div>

                <div class="fg">
                    <label for="f_kelompok">Kelompok Keahlian</label>
                    <input type="text" id="f_kelompok" name="kelompok" value="{{ old('kelompok') }}" list="kelompokList" placeholder="Contoh: Bisnis">
                    <datalist id="kelompokList">
                        @foreach ($kelompokList as $k) <option value="{{ $k->kelompok }}"> @endforeach
                        <option value="Teknologi Informasi"><option value="Bisnis"><option value="Umum">
                    </datalist>
                </div>

                <div class="fg">
                    <label for="f_code">Kode Kategori <small>(kosongkan = otomatis)</small></label>
                    <input type="text" id="f_code" name="code" value="{{ old('code') }}" placeholder="BISN-650" maxlength="30">
                </div>

                <div class="fg">
                    <label for="f_ddc_code">Kode DDC</label>
                    <input type="text" id="f_ddc_code" name="ddc_code" value="{{ old('ddc_code') }}" placeholder="650.0" maxlength="20">
                </div>

                <div class="fg">
                    <label for="f_ddc_label">Label DDC</label>
                    <input type="text" id="f_ddc_label" name="ddc_label" value="{{ old('ddc_label') }}" placeholder="Manajemen Bisnis" maxlength="80">
                </div>

                <div class="fg">
                    <label for="f_icon">Ikon</label>
                    <div class="icon-pick">
                        <span class="n-icon ic-blue" id="iconPreview"><i class="bi bi-journal-text"></i></span>
                        <select id="f_icon" name="icon">
                            <option value="">(Bawaan)</option>
                            @foreach ($iconOptions as $val => $label)
                                <option value="{{ $val }}" @selected(old('icon') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="fg">
                    <label for="f_status">Status</label>
                    <select id="f_status" name="status">
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif (tampil di beranda)</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif (disembunyikan)</option>
                    </select>
                </div>

                <div class="fg full">
                    <label for="f_description">Deskripsi Singkat</label>
                    <textarea id="f_description" name="description" rows="3" maxlength="500" placeholder="Jelaskan isi kategori ini...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn-ghost" id="btnBatal">Batal</button>
                <button type="submit" class="btn-blue"><i class="bi bi-check2-circle"></i> Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    const base       = @json(route('admin.categories.store'));
    const modal      = document.getElementById('catModal');
    const form       = document.getElementById('catForm');
    const methodIn   = document.getElementById('methodInput');
    const modeIn     = document.getElementById('modeInput');
    const idIn       = document.getElementById('idInput');
    const title      = document.getElementById('modalTitle');
    const iconSel    = document.getElementById('f_icon');
    const iconPrev   = document.getElementById('iconPreview');

    const fields = ['name', 'code', 'kelompok', 'ddc_code', 'ddc_label', 'icon', 'description', 'status'];
    const el = (n) => document.getElementById('f_' + n);

    function open()  { modal.classList.add('open'); document.body.classList.add('no-scroll'); }
    function close() { modal.classList.remove('open'); document.body.classList.remove('no-scroll'); }

    function updateIconPreview() {
        iconPrev.innerHTML = '<i class="bi ' + (iconSel.value || 'bi-journal-text') + '"></i>';
    }

    function openCreate() {
        fields.forEach(f => el(f).value = (f === 'status') ? 'aktif' : '');
        form.action = base;
        methodIn.disabled = true;
        modeIn.value = 'create'; idIn.value = '';
        title.textContent = 'Tambah Kategori Baru';
        updateIconPreview(); open();
        el('name').focus();
    }

    function openEdit(cat) {
        fields.forEach(f => el(f).value = (cat[f] ?? (f === 'status' ? 'aktif' : '')));
        form.action = base + '/' + cat.id;
        methodIn.disabled = false;
        modeIn.value = 'edit'; idIn.value = cat.id;
        title.textContent = 'Ubah Kategori';
        updateIconPreview(); open();
    }

    document.getElementById('btnTambah').addEventListener('click', openCreate);
    document.getElementById('btnClose').addEventListener('click', close);
    document.getElementById('btnBatal').addEventListener('click', close);
    modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
    iconSel.addEventListener('change', updateIconPreview);

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => openEdit(JSON.parse(btn.dataset.cat)));
    });

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            document.getElementById('globalSearch').focus();
        }
    });

    @if ($errors->any())
        (function () {
            const mode = @json(old('_mode', 'create'));
            const id   = @json(old('_id'));
            if (mode === 'edit' && id) {
                form.action = base + '/' + id;
                methodIn.disabled = false;
                title.textContent = 'Ubah Kategori';
            }
            updateIconPreview(); open();
        })();
    @endif
})();
</script>
@endpush
