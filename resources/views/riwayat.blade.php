
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Transaksi - TOPUPIN</title>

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
            padding: 30px 6%;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #ff4d00;
        }

        .logo span {
            color: white;
        }

        .back {
            text-decoration: none;
            background: #ff4d00;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
        }

        h1 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #999;
            margin-bottom: 25px;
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

        .transaction {
            background: #1d1d1d;
            border: 1px solid #383838;
            border-radius: 13px;
            padding: 23px;
            margin-bottom: 20px;
        }

        .transaction-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .transaction-header h3 {
            color: #ff7133;
            margin-bottom: 7px;
        }

        .badge {
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            height: fit-content;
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

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
            margin-bottom: 22px;
        }

        .detail {
            background: #272727;
            padding: 13px;
            border-radius: 8px;
        }

        .detail small {
            display: block;
            color: #999;
            margin-bottom: 7px;
        }

        .detail strong {
            font-size: 14px;
        }

        .price {
            color: #ff7133;
        }

        .upload-box {
            border-top: 1px solid #383838;
            padding-top: 20px;
        }

        .upload-box h3 {
            margin-bottom: 12px;
        }

        .upload-box p {
            color: #aaa;
            font-size: 13px;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        input[type="file"] {
            width: 100%;
            padding: 12px;
            background: #111;
            color: white;
            border: 1px solid #444;
            border-radius: 7px;
            margin-bottom: 13px;
        }

        button {
            padding: 12px 20px;
            background: #ff4d00;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #ff7133;
        }

        .proof-link {
            display: inline-block;
            color: #ff7133;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            background: #1d1d1d;
            border-radius: 12px;
            color: #999;
        }

        @media(max-width: 600px) {
            body {
                padding: 22px 15px;
            }

            .details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">TOPUP<span>IN.</span></div>

    <a href="/" class="back">← Kembali ke Home</a>
</header>

<h1>Riwayat Transaksi</h1>

<p class="subtitle">
    Pantau pesanan dan pembayaran game kamu di sini.
</p>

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

@forelse($transaksi as $item)

    <div class="transaction">

        <div class="transaction-header">

            <div>
                <h3>{{ $item->game }}</h3>

                <small style="color:#999">
                    {{ $item->kode_transaksi }}
                </small>
            </div>

            @if($item->status === 'Pending')
                <span class="badge pending">PENDING</span>

            @elseif($item->status === 'Berhasil')
                <span class="badge berhasil">BERHASIL</span>

            @else
                <span class="badge dibatalkan">DIBATALKAN</span>
            @endif

        </div>

        <div class="details">

            <div class="detail">
                <small>User ID</small>
                <strong>{{ $item->user_id }}</strong>
            </div>

            <div class="detail">
                <small>Server ID</small>
                <strong>{{ $item->server_id ?? '-' }}</strong>
            </div>

            <div class="detail">
                <small>Nominal</small>
                <strong>{{ $item->nominal }}</strong>
            </div>

            <div class="detail">
                <small>Total Harga</small>
                <strong class="price">
                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                </strong>
            </div>

            <div class="detail">
                <small>Metode Pembayaran</small>
                <strong>{{ $item->pembayaran }}</strong>
            </div>

            <div class="detail">
                <small>Tanggal Pesanan</small>
                <strong>
                    {{ $item->created_at->format('d/m/Y H:i') }}
                </strong>
            </div>

        </div>

        <!-- UPLOAD BUKTI PEMBAYARAN -->

        @if($item->status === 'Pending')

            <div class="upload-box">

                <h3>📸 Bukti Pembayaran</h3>

                <p>
                    Silakan upload screenshot pembayaran kamu.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </p>

                @if($item->bukti_pembayaran)

                    <p style="color:#86efac">
                        ✓ Bukti pembayaran sudah diupload.
                    </p>

                    <a
                        href="{{ asset('storage/'.$item->bukti_pembayaran) }}"
                        target="_blank"
                        class="proof-link">
                        Lihat Bukti Pembayaran ↗
                    </a>

                @endif

                <form
                    action="{{ route('transaksi.upload-bukti', $item->id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <input
                        type="file"
                        name="bukti_pembayaran"
                        accept="image/jpeg,image/png,image/webp"
                        required>

                    <button type="submit">
                        Upload Bukti Pembayaran
                    </button>

                </form>

            </div>

        @elseif($item->status === 'Berhasil')

            <p style="color:#86efac">
                ✓ Pembayaran telah diverifikasi admin.
            </p>

        @else

            <p style="color:#ff9999">
                Pesanan ini telah dibatalkan.
            </p>

        @endif

    </div>

@empty

    <div class="empty">
        <h2>📦</h2>
        <br>
        <h3>Belum Ada Transaksi</h3>
        <p style="margin-top:10px">
            Kamu belum mempunyai pesanan TOPUPIN.
        </p>
    </div>

@endforelse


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