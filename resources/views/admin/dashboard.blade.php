
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - TOPUPIN</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #111;
            color: white;
        }

        header {
            background: #1c1c1c;
            border-bottom: 1px solid #383838;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #ff4d00;
        }

        .logo span {
            color: white;
        }

        .admin-label {
            color: #ff7133;
            font-size: 13px;
            margin-top: 5px;
        }

        .logout {
            padding: 11px 18px;
            background: #c62828;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .container {
            max-width: 1400px;
            margin: auto;
            padding: 40px 25px;
        }

        .heading {
            margin-bottom: 30px;
        }

        .heading h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .heading span {
            color: #ff4d00;
        }

        .heading p {
            color: #999;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #173b29;
            color: #86efac;
        }

        .error {
            background: #481c1c;
            color: #ff9999;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 17px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #1d1d1d;
            border: 1px solid #383838;
            border-radius: 12px;
            padding: 22px;
        }

        .stat-card p {
            color: #aaa;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .stat-card h2 {
            font-size: 25px;
            color: #ff5a1f;
        }

        .green h2 {
            color: #86efac;
        }

        .yellow h2 {
            color: #ffc266;
        }

        .red h2 {
            color: #ff6666;
        }

        .table-box {
            background: #1d1d1d;
            border: 1px solid #383838;
            border-radius: 13px;
            padding: 22px;
            overflow-x: auto;
        }

        .table-heading {
            margin-bottom: 22px;
            font-size: 21px;
        }

        table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #383838;
            text-align: left;
            font-size: 13px;
        }

        th {
            color: #ff7133;
            background: #292929;
        }

        td {
            color: #ddd;
        }

        .badge {
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .pending {
            background: #49300f;
            color: #ffc266;
        }

        .berhasil {
            background: #173b29;
            color: #86efac;
        }

        .dibatalkan {
            background: #481c1c;
            color: #ff9999;
        }

        .action {
            display: flex;
            gap: 7px;
        }

        .action button {
            border: none;
            padding: 9px 11px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-success {
            background: #168447;
            color: white;
        }

        .btn-cancel {
            background: #b52c2c;
            color: white;
        }

        .action button:hover {
            opacity: .8;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #999;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination a,
        .pagination span {
            color: white;
            padding: 8px 12px;
            background: #333;
            border-radius: 5px;
            text-decoration: none;
            margin: 2px;
        }

        /* MODAL KONFIRMASI */

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-box {
            background: #202020;
            border: 1px solid #444;
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: muncul .2s ease;
        }

        @keyframes muncul {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .modal-box h2 {
            margin-bottom: 12px;
        }

        .modal-box p {
            color: #aaa;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
        }

        .modal-buttons button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-no {
            background: #393939;
            color: white;
        }

        .btn-yes {
            background: #ff4d00;
            color: white;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 550px) {
            header {
                padding: 18px;
            }

            .container {
                padding: 25px 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>

    <div>
        <div class="logo">TOPUP<span>IN.</span></div>
        <div class="admin-label">ADMIN CONTROL PANEL</div>
    </div>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout">
            Logout
        </button>
    </form>

</header>

<div class="container">

    <div class="heading">
        <h1>Dashboard <span>Admin.</span></h1>

        <p>
            Selamat datang, {{ Auth::user()->name }}!
            Kelola semua transaksi TOPUPIN.
        </p>
    </div>

    @if(session('success'))
        <div class="alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            ✕ {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- STATISTIK -->

    <div class="stats">

        <div class="stat-card">
            <p>Total Transaksi</p>
            <h2>{{ $total }}</h2>
        </div>

        <div class="stat-card yellow">
            <p>Menunggu Pembayaran</p>
            <h2>{{ $pending }}</h2>
        </div>

        <div class="stat-card green">
            <p>Transaksi Berhasil</p>
            <h2>{{ $berhasil }}</h2>
        </div>

        <div class="stat-card red">
            <p>Transaksi Dibatalkan</p>
            <h2>{{ $dibatalkan }}</h2>
        </div>

        <div class="stat-card green">
            <p>Total Pendapatan</p>
            <h2 style="font-size:20px">
                Rp {{ number_format($pendapatan, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    <!-- TABEL TRANSAKSI -->

    <div class="table-box">


<h2 class="table-heading">
    📋 Semua Pesanan Pelanggan
</h2>

<form method="GET" action="{{ route('admin.dashboard') }}"
      style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:25px;">

    <input
        type="text"
        name="search"
        placeholder="Cari kode, User ID, atau game..."
        value="{{ request('search') }}"
        style="flex:1;min-width:200px;padding:12px;background:#111;
        border:1px solid #444;border-radius:7px;color:white;"
    >

    <select name="status"
        style="padding:12px;background:#111;color:white;
        border:1px solid #444;border-radius:7px;">

        <option value="">Semua Status</option>
        <option value="Pending" @selected(request('status') === 'Pending')>Pending</option>
        <option value="Berhasil" @selected(request('status') === 'Berhasil')>Berhasil</option>
        <option value="Dibatalkan" @selected(request('status') === 'Dibatalkan')>Dibatalkan</option>

    </select>

    <button type="submit"
        style="padding:12px 20px;background:#ff4d00;color:white;
        border:none;border-radius:7px;cursor:pointer;">
        Cari
    </button>

    <a href="{{ route('admin.dashboard') }}"
        style="padding:12px 20px;background:#393939;color:white;
        text-decoration:none;border-radius:7px;">
        Reset
    </a>

</form>

        <table>

            <thead>
                <tr>
                    <th>Kode</th>
                    <th>ID Pelanggan</th>
                    <th>Game</th>
                    <th>User ID</th>
                    <th>Server ID</th>
                    <th>Nominal</th>
                    <th>Harga</th>
                    <th>Pembayaran</th>
                    <th>Bukti Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksi as $item)

                    <tr>

                        <td>{{ $item->kode_transaksi }}</td>

                        <td>{{ $item->customer_id ?? '-' }}</td>

                        <td>{{ $item->game }}</td>

                        <td>{{ $item->user_id }}</td>

                        <td>{{ $item->server_id ?? '-' }}</td>

                        <td>{{ $item->nominal }}</td>

                        <td>
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <td>{{ $item->pembayaran }}</td>

                        <td>
                            @if($item->bukti_pembayaran)
                                <a href="{{ asset('storage/'.$item->bukti_pembayaran) }}"
                                target="_blank"
                                style="color:#ff7133;">
                                    Lihat Bukti ↗
                                </a>
                            @else
                                <span style="color:#888;">
                                    Belum upload
                                </span>
                            @endif
                        </td>

                        <td>

                            @if($item->status === 'Pending')
                                <span class="badge pending">Pending</span>

                            @elseif($item->status === 'Berhasil')
                                <span class="badge berhasil">Berhasil</span>

                            @else
                                <span class="badge dibatalkan">Dibatalkan</span>
                            @endif

                        </td>

                        <td>

                            @if($item->status === 'Pending')

                                <div class="action">

                                    <button
                                        type="button"
                                        class="btn-success"
                                        onclick="bukaModal(
                                            '{{ route('admin.transactions.status', $item->id) }}',
                                            'Berhasil',
                                            'Pastikan pembayaran sudah diterima. Tandai pesanan ini sebagai Berhasil?'
                                        )">
                                        ✓ Berhasil
                                    </button>

                                    <button
                                        type="button"
                                        class="btn-cancel"
                                        onclick="bukaModal(
                                            '{{ route('admin.transactions.status', $item->id) }}',
                                            'Dibatalkan',
                                            'Yakin ingin membatalkan pesanan ini?'
                                        )">
                                        ✕ Batal
                                    </button>

                                </div>

                            @else

                                <span style="color:#777">
                                    Tidak ada aksi
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="11" class="empty">
                            Belum ada pesanan masuk.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="pagination">
            {{ $transaksi->links() }}
        </div>

    </div>

</div>

<!-- MODAL KONFIRMASI -->

<div class="modal-overlay" id="modalKonfirmasi">

    <div class="modal-box">

        <div class="modal-icon" id="modalIcon">
            ⚠️
        </div>

        <h2 id="modalTitle">
            Konfirmasi
        </h2>

        <p id="modalMessage">
            Apakah kamu yakin?
        </p>

        <form id="formKonfirmasi" method="POST">

            @csrf

            <input
                type="hidden"
                name="status"
                id="statusInput"
            >

            <div class="modal-buttons">

                <button
                    type="button"
                    class="btn-no"
                    onclick="tutupModal()">
                    Tidak
                </button>

                <button
                    type="submit"
                    class="btn-yes">
                    Ya, Lanjutkan
                </button>

            </div>

        </form>

    </div>

</div>

<script>

    function bukaModal(url, status, pesan) {

        document.getElementById('formKonfirmasi').action = url;

        document.getElementById('statusInput').value = status;

        document.getElementById('modalTitle').innerText =
            status === 'Berhasil'
            ? 'Verifikasi Pembayaran'
            : 'Batalkan Pesanan';

        document.getElementById('modalIcon').innerText =
            status === 'Berhasil' ? '✅' : '⚠️';

        document.getElementById('modalMessage').innerText = pesan;

        document.getElementById('modalKonfirmasi').style.display = 'flex';
    }

    function tutupModal() {

        document.getElementById('modalKonfirmasi').style.display = 'none';

    }

    // Tutup modal jika klik area luar kotak

    document.getElementById('modalKonfirmasi').addEventListener('click', function(event) {

        if (event.target === this) {
            tutupModal();
        }

    });

    // Tutup modal dengan tombol Escape

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            tutupModal();
        }

    });

</script>


<footer class="footer-topupin">

    <div class="footer-container">
        <!-- CREATED BY -->
        <div class="footer-created">

            <h3>CREATED BY</h3>

            <div class="team-members">

                <!-- KETUA -->
                <div class="member">
                    <span class="position">KETUA</span>

                    <h4>Muhammad Riza Muzakki</h4>

                    <p>
                        NIM: 10124440
                    </p>
                </div>

                <!-- ANGGOTA -->
                <div class="member">
                    <span class="position">ANGGOTA</span>

                    <h4>Meigy Purnama Ravanni</h4>

                    <p>
                        NIM: 10124383
                    </p>
                </div>

            </div>

        </div>

    </div>

</footer>

<style>

.footer-topupin {
    background: #191919;
    color: white;
    border-top: 3px solid #ff4d00;
    margin-top: 50px;
    padding: 35px 8% 18px;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 35px;
    flex-wrap: wrap;
}

/* CREATED BY */

.footer-created {
    flex: 1;
    min-width: 280px;
}

.footer-created h3 {
    color: #ff7133;
    font-size: 14px;
    margin-bottom: 18px;
    letter-spacing: 1px;
}

.team-members {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.member {
    background: #242424;
    border: 1px solid #393939;
    border-radius: 10px;
    padding: 17px;
    transition: .2s;
}

.member:hover {
    border-color: #ff4d00;
    transform: translateY(-3px);
}

.member .position {
    display: inline-block;
    background: #4a210f;
    color: #ff7133;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: bold;
    margin-bottom: 12px;
}

.member h4 {
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 8px;
}

.member p {
    color: #aaa;
    font-size: 12px;
}
/* RESPONSIVE */

@media(max-width: 650px) {

    .footer-container {
        flex-direction: column;
    }

    .footer-created {
        width: 100%;
    }

    .team-members {
        grid-template-columns: 1fr;
    }

}

</style>
</body>
</html>