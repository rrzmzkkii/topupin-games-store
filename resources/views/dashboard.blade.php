
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TOPUPIN - Game Top Up Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #111;
            color: #fff;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: #1b1b1b;
            border-bottom: 1px solid #333;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #ff4d00;
        }

        .logo span {
            color: white;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: #ccc;
            transition: .2s;
        }

        nav a:hover {
            color: #ff5a1f;
        }

        .hero {
            padding: 65px 8%;
            background: linear-gradient(
                120deg,
                #360e08,
                #1a1a1a,
                #401b08
            );
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .hero-text {
            max-width: 550px;
        }

        .hero h1 {
            font-size: 45px;
            margin-bottom: 18px;
        }

        .hero h1 span {
            color: #ff5a1f;
        }

        .hero p {
            color: #ccc;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background: #ff4d00;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 13px 23px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: #ff7133;
            transform: translateY(-2px);
        }

        .hero-box {
            padding: 35px;
            text-align: center;
            background: #242424;
            border: 1px solid #444;
            border-radius: 20px;
        }

        .hero-box .icon {
            font-size: 75px;
            margin: 15px 0;
        }

        .hero-box h2 {
            color: #ff5a1f;
        }

        .section {
            padding: 45px 8%;
        }

        .section-title {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .section-desc {
            color: #999;
            margin-bottom: 25px;
        }

        /* GAME CARDS */

        .games {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .game-card {
            background: #1d1d1d;
            border: 1px solid #383838;
            border-radius: 14px;
            overflow: hidden;
            cursor: pointer;
            transition: .25s;
        }

        .game-card:hover {
            transform: translateY(-6px);
            border-color: #ff4d00;
            box-shadow: 0 8px 25px #ff4d0022;
        }

        .game-image {
            height: 170px;
            width: 100%;
            overflow: hidden;
            background: #252525;
        }

        .game-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: .3s;
        }

        .game-card:hover .game-image img {
            transform: scale(1.06);
        }

        .game-info {
            padding: 18px;
        }

        .game-info h3 {
            margin-bottom: 8px;
        }

        .game-info p {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 16px;
        }

        .game-info button {
            width: 100%;
            padding: 11px;
            color: white;
            background: #ff4d00;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            transition: .2s;
        }

        .game-info button:hover {
            background: #ff7133;
        }

        /* FORM TOP UP */

        #formTopup {
            padding: 0 8%;
        }

        .topup-box {
            background: #1d1d1d;
            border: 1px solid #444;
            border-radius: 15px;
            padding: 25px;
            max-width: 650px;
            margin-bottom: 40px;
        }

        .topup-box label {
            display: block;
            margin: 18px 0 8px;
            color: #ddd;
        }

        .topup-box input,
        .topup-box select {
            width: 100%;
            padding: 13px;
            background: #111;
            color: white;
            border: 1px solid #444;
            border-radius: 8px;
            outline: none;
        }

        .topup-box input:focus,
        .topup-box select:focus {
            border-color: #ff4d00;
        }

        .topup-box button {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #ff4d00;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .topup-box button:hover {
            background: #ff7133;
        }

        .topup-box button:disabled {
            background: #777;
            cursor: not-allowed;
        }

        /* PROMO */

        .promo {
            margin: 20px 8% 45px;
            padding: 30px;
            border-radius: 15px;
            background: linear-gradient(
                120deg,
                #8b2500,
                #c94a0c,
                #292929
            );
        }

        .promo h2 {
            margin-bottom: 10px;
        }

        .promo p {
            color: #f1e1d9;
        }

        /* FOOTER */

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
            gap: 35px;
            flex-wrap: wrap;
        }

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

        .footer-bottom {
            text-align: center;
            border-top: 1px solid #383838;
            margin-top: 25px;
            padding-top: 18px;
            color: #999;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .games {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav {
                justify-content: center;
                gap: 15px;
            }

            .hero h1 {
                font-size: 33px;
            }

            .games {
                grid-template-columns: 1fr;
            }

            .team-members {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">TOPUP<span>IN.</span></div>

    <nav>
        <a href="/">Home</a>
        <a href="#games">Games</a>
        <a href="#promo">Promo</a>
        <a href="/riwayat">Riwayat</a>
    </nav>
</header>

<!-- HERO -->

<section class="hero">
    <div class="hero-text">
        <h1>Top Up Game <span>Lebih Mudah!</span></h1>

        <p>
            Top up game favorit kamu dengan mudah dan praktis.
            Pilih game, tentukan nominal, dan buat pesanan
            dalam beberapa langkah.
        </p>

        <a href="#games" class="btn">Top Up Sekarang</a>
    </div>

    <div class="hero-box">
        <h2>LEVEL UP YOUR GAME</h2>
        <p>Fast • Easy • Gaming</p>
        <div class="icon">🎮</div>
    </div>
</section>

<!-- GAME POPULER -->

<section class="section" id="games">

    <h2 class="section-title">Game Populer</h2>

    <p class="section-desc">
        Klik kartu game untuk mulai top up.
    </p>

    <div class="games">

        <!-- MOBILE LEGENDS -->
        <div class="game-card"
            onclick="pilihGame('Mobile Legends')">

            <div class="game-image">
                <img src="{{ asset('images/games/ml.webp') }}"
                     alt="Mobile Legends"
                     loading="lazy">
            </div>

            <div class="game-info">
                <h3>Mobile Legends</h3>
                <p>Diamond Mobile Legends</p>

                <button type="button"
                    onclick="event.stopPropagation(); pilihGame('Mobile Legends')">
                    Pilih Game
                </button>
            </div>
        </div>

        <!-- FREE FIRE -->
        <div class="game-card"
            onclick="pilihGame('Free Fire')">

            <div class="game-image">
                <img src="{{ asset('images/games/ff.webp') }}"
                     alt="Free Fire"
                     loading="lazy">
            </div>

            <div class="game-info">
                <h3>Free Fire</h3>
                <p>Diamond Free Fire</p>

                <button type="button"
                    onclick="event.stopPropagation(); pilihGame('Free Fire')">
                    Pilih Game
                </button>
            </div>
        </div>

        <!-- PUBG MOBILE -->
        <div class="game-card"
            onclick="pilihGame('PUBG Mobile')">

            <div class="game-image">
                <img src="{{ asset('images/games/pubg.webp') }}"
                     alt="PUBG Mobile"
                     loading="lazy">
            </div>

            <div class="game-info">
                <h3>PUBG Mobile</h3>
                <p>UC PUBG Mobile</p>

                <button type="button"
                    onclick="event.stopPropagation(); pilihGame('PUBG Mobile')">
                    Pilih Game
                </button>
            </div>
        </div>

        <!-- VALORANT -->
        <div class="game-card"
            onclick="pilihGame('Valorant')">

            <div class="game-image">
                <img src="{{ asset('images/games/valo.webp') }}"
                     alt="Valorant"
                     loading="lazy">
            </div>

            <div class="game-info">
                <h3>Valorant</h3>
                <p>Valorant Points</p>

                <button type="button"
                    onclick="event.stopPropagation(); pilihGame('Valorant')">
                    Pilih Game
                </button>
            </div>
        </div>

    </div>
</section>

<!-- FORM TOP UP -->
<div id="formTopup"></div>

<!-- PROMO -->

<section class="promo" id="promo">
    <h2>🎉 Promo Spesial Gamer!</h2>

    <p>
        Temukan berbagai pilihan top up game favorit
        dengan tampilan praktis dan nyaman.
    </p>
</section>

<!-- FOOTER -->

<footer class="footer-topupin">

    <div class="footer-container">

        <div class="footer-created">

            <h3>CREATED BY</h3>

            <div class="team-members">

                <div class="member">
                    <span class="position">KETUA</span>

                    <h4>Muhammad Riza Muzakki</h4>

                    <p>NIM: 10124440</p>
                </div>

                <div class="member">
                    <span class="position">ANGGOTA</span>

                    <h4>Meigy Purnama Ravanni</h4>

                    <p>NIM: 10124383</p>
                </div>

            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 TOPUPIN - Game Top Up Store</p>
        <p style="margin-top:8px;">Made for gamers 🎮</p>
    </div>

</footer>

<script>

    // DATA GAME DAN HARGA

    const dataGame = {

        'Mobile Legends': [
            { nama: '86 Diamonds', harga: 20000 },
            { nama: '172 Diamonds', harga: 40000 },
            { nama: '257 Diamonds', harga: 60000 },
            { nama: '706 Diamonds', harga: 150000 }
        ],

        'Free Fire': [
            { nama: '70 Diamonds', harga: 10000 },
            { nama: '140 Diamonds', harga: 20000 },
            { nama: '355 Diamonds', harga: 50000 },
            { nama: '720 Diamonds', harga: 100000 }
        ],

        'PUBG Mobile': [
            { nama: '60 UC', harga: 15000 },
            { nama: '325 UC', harga: 75000 },
            { nama: '660 UC', harga: 150000 },
            { nama: '1800 UC', harga: 400000 }
        ],

        'Valorant': [
            { nama: '125 VP', harga: 15000 },
            { nama: '420 VP', harga: 50000 },
            { nama: '700 VP', harga: 80000 },
            { nama: '1375 VP', harga: 150000 }
        ]

    };

    let gameAktif = '';

    // FORMAT RUPIAH

    function rupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    // MEMILIH GAME

    window.pilihGame = function(namaGame) {

        if (!dataGame[namaGame]) {
            alert('Game tidak ditemukan!');
            return;
        }

        gameAktif = namaGame;

        const daftar = dataGame[namaGame];

        let pilihan = '';

        daftar.forEach(function(item, index) {

            pilihan += `
                <option value="${index}">
                    ${item.nama} - ${rupiah(item.harga)}
                </option>
            `;

        });

        document.getElementById('formTopup').innerHTML = `

            <section class="section" id="formPesanan">

                <h2 class="section-title">
                    Top Up ${namaGame}
                </h2>

                <p class="section-desc">
                    Lengkapi data akun dan pilih nominal.
                </p>

                <div class="topup-box">

                    <label for="userId">User ID</label>

                    <input
                        type="text"
                        id="userId"
                        placeholder="Masukkan User ID"
                        required
                    >

                    <label for="serverId">
                        Server ID (jika diperlukan)
                    </label>

                    <input
                        type="text"
                        id="serverId"
                        placeholder="Masukkan Server ID"
                    >

                    <label for="nominal">
                        Nominal Top Up
                    </label>

                    <select
                        id="nominal"
                        onchange="updateHarga()"
                    >
                        ${pilihan}
                    </select>

                    <label>Total Harga</label>

                    <h2 id="harga"
                        style="color:#ff5a1f;margin-top:10px">
                    </h2>

                    <label for="pembayaran">
                        Metode Pembayaran
                    </label>

                    <select id="pembayaran">
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                    </select>

                    <button
                        type="button"
                        id="btnKonfirmasi"
                        onclick="window.konfirmasiTopup()"
                    >
                        Konfirmasi Pesanan
                    </button>

                </div>

            </section>

        `;

        updateHarga();

        document.getElementById('formPesanan').scrollIntoView({
            behavior: 'smooth'
        });

    };

    // UPDATE HARGA

    window.updateHarga = function() {

        const nominalElement = document.getElementById('nominal');

        if (!nominalElement || gameAktif === '') {
            return;
        }

        const index = nominalElement.value;

        const item = dataGame[gameAktif][index];

        if (!item) {
            return;
        }

        document.getElementById('harga').innerText =
            rupiah(item.harga);

    };

    // KONFIRMASI TOP UP

    window.konfirmasiTopup = function() {

        const userIdElement = document.getElementById('userId');
        const serverIdElement = document.getElementById('serverId');
        const nominalElement = document.getElementById('nominal');
        const pembayaranElement = document.getElementById('pembayaran');

        if (
            !userIdElement ||
            !serverIdElement ||
            !nominalElement ||
            !pembayaranElement
        ) {
            alert('Form pesanan tidak ditemukan!');
            return;
        }

        const userId = userIdElement.value.trim();
        const serverId = serverIdElement.value.trim();

        const index = nominalElement.value;

        const item = dataGame[gameAktif][index];

        const pembayaran = pembayaranElement.value;

        // VALIDASI USER ID

        if (userId === '') {
            alert('User ID wajib diisi!');
            userIdElement.focus();
            return;
        }

        // VALIDASI NOMINAL

        if (!item) {
            alert('Silakan pilih nominal!');
            return;
        }

        // VALIDASI CSRF TOKEN

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (!csrfToken) {
            alert('CSRF token tidak ditemukan!');
            return;
        }

        // CEGAH KLIK BERULANG

        const tombol = document.getElementById('btnKonfirmasi');

        tombol.disabled = true;
        tombol.innerText = 'Memproses Pesanan...';

        // FORM POST KE LARAVEL

        const form = document.createElement('form');

        form.method = 'POST';
        form.action = '/pesan';

        const data = {

            _token: csrfToken.content,
            game: gameAktif,
            user_id: userId,
            server_id: serverId,
            nominal: item.nama,
            harga: item.harga,
            pembayaran: pembayaran

        };

        Object.keys(data).forEach(function(key) {

            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = key;
            input.value = data[key];

            form.appendChild(input);

        });

        document.body.appendChild(form);

        form.submit();

    };

</script>

</body>
</html>