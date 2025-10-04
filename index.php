<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryKu - Layanan Laundry Kiloan Terpercaya</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        nav {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            animation: slideIn 0.5s ease-out;
        }

        nav .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        nav h1 {
            font-size: 1.8rem;
            animation: pulse 2s infinite;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        nav a:hover {
            transform: translateY(-2px);
        }

        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        nav a:hover::after {
            width: 100%;
        }

        .btn {
            background: white;
            color: #667eea;
            padding: 0.6rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255,255,255,0.3);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255,255,255,0.4);
        }

        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 120px 2rem 80px;
            text-align: center;
            margin-top: 60px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 4s infinite;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            animation: fadeIn 1s ease-out;
        }

        .hero h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: fadeIn 1s ease-out 0.2s both;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            animation: fadeIn 1s ease-out 0.4s both;
        }

        .hero-btn {
            background: white;
            color: #667eea;
            padding: 1rem 2.5rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            cursor: pointer;
            border: none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease-out 0.6s both, bounce 2s infinite 2s;
        }

        .hero-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.3);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #667eea;
            animation: fadeIn 0.8s ease-out;
        }

        .about {
            padding: 80px 2rem;
            background: #f8f9fa;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeIn 0.8s ease-out;
        }

        .feature-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        }

        .feature-card .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .feature-card:hover .icon {
            transform: rotate(360deg) scale(1.2);
        }

        .feature-card h3 {
            color: #667eea;
            margin-bottom: 1rem;
        }

        .services {
            padding: 80px 2rem;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .service-item {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
            transition: all 0.4s ease;
            animation: fadeIn 0.8s ease-out;
        }

        .service-item:hover {
            transform: translateY(-10px) rotate(1deg);
            box-shadow: 0 15px 45px rgba(102, 126, 234, 0.4);
        }

        .service-item h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .service-item .price {
            font-size: 2rem;
            font-weight: bold;
            margin: 1rem 0;
        }

        .dashboard {
            display: none;
            padding: 100px 2rem 50px;
            min-height: 100vh;
            background: #f8f9fa;
            animation: fadeIn 0.5s ease-out;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .dashboard-header h2 {
            color: #667eea;
            animation: slideIn 0.5s ease-out;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            animation: fadeIn 0.5s ease-out;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
        }

        .stat-card h3 {
            color: #667eea;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
        }

        .tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 0.8rem 1.5rem;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
            color: #666;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.5s ease-out;
        }

        .tab-content.active {
            display: block;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            animation: fadeIn 0.5s ease-out;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
        }

        tr {
            transition: background 0.2s ease;
        }

        tr:hover {
            background: #f8f9ff;
        }

        .badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            display: inline-block;
        }

        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-process { background: #cfe2ff; color: #084298; }
        .badge-washing { background: #d1e7dd; color: #0f5132; }
        .badge-ready { background: #e7d1ff; color: #6f42c1; }
        .badge-done { background: #d1f2ff; color: #055160; }
        .badge-admin { background: #dc3545; color: white; }
        .badge-user { background: #28a745; color: white; }

        .action-btn {
            padding: 0.5rem 1rem;
            margin: 0 0.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .btn-edit { background: #28a745; color: white; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-view { background: #17a2b8; color: white; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease-out;
        }

        .modal-content {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: fadeIn 0.3s ease-out, bounce 0.5s ease-out;
        }

        .close {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
            transition: all 0.3s ease;
        }

        .close:hover {
            color: #dc3545;
            transform: rotate(90deg);
        }

        .form-group {
            margin-bottom: 1.5rem;
            animation: fadeIn 0.5s ease-out;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #667eea;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 0.6rem 1.5rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .hidden {
            display: none !important;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
        }

        .contact {
            padding: 80px 2rem;
            background: #f8f9fa;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .contact-info {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            animation: fadeIn 0.8s ease-out;
        }

        .contact-info h3 {
            color: #667eea;
            margin-bottom: 1.5rem;
        }

        .contact-item {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9ff;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .contact-item:hover {
            transform: translateX(10px);
        }

        .contact-item strong {
            color: #667eea;
        }

        .form-container {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            animation: fadeIn 0.8s ease-out;
        }

        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                gap: 0.5rem;
            }

            .hero h2 {
                font-size: 2rem;
            }

            .contact-content {
                grid-template-columns: 1fr;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .table-container {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="mainNav">
        <div class="container">
            <h1>🧺 LaundryKu</h1>
            <ul>
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#services">Layanan</a></li>
                <li><a href="#contact">Kontak</a></li>
                <li><a href="#" class="btn" onclick="openModal('loginModal')">Masuk</a></li>
            </ul>
        </div>
    </nav>

    <!-- Landing Page -->
    <div id="landingPage">
        <section class="hero" id="home">
            <div class="hero-content">
                <h2>Solusi Laundry Kiloan Terpercaya</h2>
                <p>Cuci, Setrika, Antar - Semua Jadi Mudah!</p>
                <button class="hero-btn" onclick="openModal('orderModal')">Pesan Sekarang</button>
            </div>
        </section>

        <section class="about" id="about">
            <div class="container">
                <h2 class="section-title">Mengapa Memilih Kami?</h2>
                <div class="features">
                    <div class="feature-card">
                        <div class="icon">⚡</div>
                        <h3>Cepat & Efisien</h3>
                        <p>Proses laundry selesai dalam 1-2 hari dengan kualitas terjamin</p>
                    </div>
                    <div class="feature-card">
                        <div class="icon">💰</div>
                        <h3>Harga Terjangkau</h3>
                        <p>Mulai dari Rp 5.000/kg dengan berbagai paket menarik</p>
                    </div>
                    <div class="feature-card">
                        <div class="icon">🚚</div>
                        <h3>Antar Jemput Gratis</h3>
                        <p>Layanan antar jemput gratis untuk minimal 5kg</p>
                    </div>
                    <div class="feature-card">
                        <div class="icon">✨</div>
                        <h3>Bersih & Wangi</h3>
                        <p>Pakaian dijamin bersih, wangi, dan rapi</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="services" id="services">
            <div class="container">
                <h2 class="section-title">Paket Layanan Kami</h2>
                <div class="service-grid">
                    <div class="service-item">
                        <h3>Cuci Kering</h3>
                        <div class="price">Rp 5.000/kg</div>
                        <p>✓ Cuci bersih<br>✓ Selesai 1-2 hari<br>✓ Detergen berkualitas</p>
                    </div>
                    <div class="service-item">
                        <h3>Cuci Setrika</h3>
                        <div class="price">Rp 7.000/kg</div>
                        <p>✓ Cuci + setrika rapi<br>✓ Selesai 2-3 hari<br>✓ Dilipat rapi</p>
                    </div>
                    <div class="service-item">
                        <h3>Setrika Saja</h3>
                        <div class="price">Rp 4.000/kg</div>
                        <p>✓ Setrika rapi<br>✓ Selesai 1 hari<br>✓ Praktis & cepat</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact" id="contact">
            <div class="container">
                <h2 class="section-title">Hubungi Kami</h2>
                <div class="contact-content">
                    <div class="contact-info">
                        <h3>Informasi Kontak</h3>
                        <div class="contact-item">
                            <strong>📍 Alamat:</strong><br>
                            Jl. Raya Laundry No. 123, Surabaya
                        </div>
                        <div class="contact-item">
                            <strong>📞 Telepon:</strong><br>
                            0812-3456-7890
                        </div>
                        <div class="contact-item">
                            <strong>📧 Email:</strong><br>
                            info@laundryku.com
                        </div>
                        <div class="contact-item">
                            <strong>🕒 Jam Operasional:</strong><br>
                            Senin - Sabtu: 08.00 - 20.00<br>
                            Minggu: 09.00 - 18.00
                        </div>
                    </div>
                    <div class="form-container">
                        <h3 style="color: #667eea; margin-bottom: 1.5rem;">Kirim Pesan</h3>
                        <form id="contactForm">
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" name="name" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label>Pesan</label>
                                <textarea name="message" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="submit-btn">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Dashboard Admin -->
    <div id="dashboardAdmin" class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h2>🎯 Dashboard Admin</h2>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>

            <!-- Statistics -->
            <div class="stats-grid" id="statsGrid">
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('orders')">📦 Kelola Pesanan</button>
                <button class="tab-btn" onclick="switchTab('users')">👥 Kelola Pengguna</button>
                <button class="tab-btn" onclick="switchTab('messages')">💬 Pesan Masuk</button>
            </div>

            <!-- Tab: Kelola Pesanan -->
            <div id="tab-orders" class="tab-content active">
                <div style="margin-bottom: 1rem;">
                    <h3 style="color: #667eea; margin-bottom: 1rem;">Daftar Pesanan</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Telepon</th>
                                <th>Layanan</th>
                                <th>Berat</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab: Kelola Pengguna -->
            <div id="tab-users" class="tab-content">
                <div style="margin-bottom: 1rem;">
                    <button class="action-btn btn-primary" onclick="openModal('addUserModal')">+ Tambah Pengguna</button>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab: Pesan Masuk -->
            <div id="tab-messages" class="tab-content">
                <div style="margin-bottom: 1rem;">
                    <h3 style="color: #667eea; margin-bottom: 1rem;">Pesan dari Pengguna</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Pesan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="messagesTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard User -->
    <div id="dashboardUser" class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h2>👤 Dashboard Saya</h2>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>

            <div style="margin-bottom: 2rem;">
                <button class="action-btn btn-primary" style="padding: 0.8rem 2rem; font-size: 1.1rem;" onclick="openModal('orderModal')">
                    📦 Buat Pesanan Baru
                </button>
            </div>

            <h3 style="color: #667eea; margin-bottom: 1.5rem;">📋 Riwayat Pesanan Saya</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Layanan</th>
                            <th>Berat (kg)</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody id="userOrdersTableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Login -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('loginModal')">&times;</span>
            <h2 style="color: #667eea; margin-bottom: 1.5rem;">🔐 Login</h2>
            <form id="loginForm">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="loginEmail" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="loginPassword" required>
                </div>
                <button type="submit" class="submit-btn">Login</button>
                <p style="text-align: center; margin-top: 1rem;">
                    Belum punya akun? <a href="#" onclick="switchModal('loginModal', 'registerModal')" style="color: #667eea; font-weight: bold;">Daftar di sini</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Modal Register -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('registerModal')">&times;</span>
            <h2 style="color: #667eea; margin-bottom: 1.5rem;">📝 Daftar Akun</h2>
            <form id="registerForm">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="registerName" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="registerEmail" required>
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="tel" id="registerPhone" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="registerPassword" required>
                </div>
                <button type="submit" class="submit-btn">Daftar</button>
                <p style="text-align: center; margin-top: 1rem;">
                    Sudah punya akun? <a href="#" onclick="switchModal('registerModal', 'loginModal')" style="color: #667eea; font-weight: bold;">Login di sini</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Modal Order -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('orderModal')">&times;</span>
            <h2 style="color: #667eea; margin-bottom: 1.5rem;">📦 Form Pemesanan</h2>
            <form id="orderForm">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="customer_name" required>
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="tel" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Jenis Layanan</label>
                    <select name="service" required>
                        <option value="">Pilih Layanan</option>
                        <option value="Cuci Kering - Rp 5.000/kg">Cuci Kering - Rp 5.000/kg</option>
                        <option value="Cuci Setrika - Rp 7.000/kg">Cuci Setrika - Rp 7.000/kg</option>
                        <option value="Setrika Saja - Rp 4.000/kg">Setrika Saja - Rp 4.000/kg</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estimasi Berat (kg)</label>
                    <input type="number" name="weight" min="1" required>
                </div>
                <div class="form-group">
                    <label>Catatan (Opsional)</label>
                    <textarea name="notes" rows="2"></textarea>
                </div>
                <button type="submit" class="submit-btn">Pesan Sekarang</button>
            </form>
        </div>
    </div>

    <!-- Modal Add/Edit User -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addUserModal')">&times;</span>
            <h2 id="userModalTitle" style="color: #667eea; margin-bottom: 1.5rem;">👤 Tambah Pengguna</h2>
            <form id="userForm">
                <input type="hidden" id="userId">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="userName" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="userEmail" required>
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="tel" id="userPhone" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select id="userRole" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="userPassword">
                    <small style="color: #999;">Kosongkan jika tidak ingin mengubah password</small>
                </div>
                <button type="submit" class="submit-btn">Simpan</button>
            </form>
        </div>
    </div>

    <!-- Modal Update Status Order -->
    <div id="updateStatusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('updateStatusModal')">&times;</span>
            <h2 style="color: #667eea; margin-bottom: 1.5rem;">📝 Update Status Pesanan</h2>
            <form id="updateStatusForm">
                <input type="hidden" id="orderStatusId">
                <div class="form-group">
                    <label>Status Pesanan</label>
                    <select id="orderStatus" required>
                        <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                        <option value="Sedang Diproses">Sedang Diproses</option>
                        <option value="Sedang Dicuci">Sedang Dicuci</option>
                        <option value="Siap Diambil">Siap Diambil</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
                <button type="submit" class="submit-btn">Update Status</button>
            </form>
        </div>
    </div>

    <!-- Modal View Order Detail -->
    <div id="viewOrderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('viewOrderModal')">&times;</span>
            <h2 style="color: #667eea; margin-bottom: 1.5rem;">📋 Detail Pesanan</h2>
            <div id="orderDetail"></div>
        </div>
    </div>

    <!-- Modal View Message Detail -->
    <div id="viewMessageModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('viewMessageModal')">&times;</span>
            <h2 style="color: #667eea; margin-bottom: 1.5rem;">💬 Detail Pesan</h2>
            <div id="messageDetail"></div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 LaundryKu. All Rights Reserved.</p>
    </footer>

    <script>
        let currentUser = null;
        let editingUserId = null;
        let currentTab = 'orders';

        // Cek session saat halaman dimuat
        window.onload = function() {
            checkSession();
        };

        // Fungsi untuk cek session
        function checkSession() {
            fetch('auth.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'action=check_session'
            })
            .then(response => response.json())
            .then(data => {
                if (data.logged_in) {
                    currentUser = data.user;
                    if (currentUser.role === 'admin') {
                        showDashboardAdmin();
                    } else {
                        showDashboardUser();
                    }
                }
            });
        }

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            if (modalId === 'addUserModal') {
                document.getElementById('userForm').reset();
                document.getElementById('userModalTitle').textContent = '👤 Tambah Pengguna';
                editingUserId = null;
            }
        }

        function switchModal(closeId, openId) {
            closeModal(closeId);
            openModal(openId);
        }

        // Switch Tabs
        function switchTab(tabName) {
            currentTab = tabName;
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById('tab-' + tabName).classList.add('active');

            if (tabName === 'orders') loadOrders();
            else if (tabName === 'users') loadUsers();
            else if (tabName === 'messages') loadMessages();
        }

        // Login
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;

            fetch('auth.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=login&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    currentUser = data.user;
                    closeModal('loginModal');
                    if (currentUser.role === 'admin') {
                        showDashboardAdmin();
                    } else {
                        showDashboardUser();
                    }
                    alert('Selamat datang, ' + currentUser.name + '!');
                    this.reset();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat login');
            });
        });

        // Register
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('registerName').value;
            const email = document.getElementById('registerEmail').value;
            const phone = document.getElementById('registerPhone').value;
            const password = document.getElementById('registerPassword').value;

            fetch('auth.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=register&name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}&password=${encodeURIComponent(password)}`
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    switchModal('registerModal', 'loginModal');
                    this.reset();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat registrasi');
            });
        });

        // Order Form
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'create');

            fetch('orders.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Pesanan berhasil dikirim! Kami akan menghubungi Anda segera.');
                    closeModal('orderModal');
                    this.reset();
                    if (currentUser) {
                        if (currentUser.role === 'admin') {
                            loadOrders();
                        } else {
                            loadUserOrders();
                        }
                    }
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat membuat pesanan');
            });
        });

        // Contact Form
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'send_message');

            fetch('contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    this.reset();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim pesan');
            });
        });

        // Dashboard functions
        function showDashboardAdmin() {
            document.getElementById('landingPage').classList.add('hidden');
            document.getElementById('mainNav').classList.add('hidden');
            document.getElementById('dashboardAdmin').style.display = 'block';
            loadStats();
            loadOrders();
        }

        function showDashboardUser() {
            document.getElementById('landingPage').classList.add('hidden');
            document.getElementById('mainNav').classList.add('hidden');
            document.getElementById('dashboardUser').style.display = 'block';
            loadUserOrders();
        }

        function hideDashboard() {
            document.getElementById('landingPage').classList.remove('hidden');
            document.getElementById('mainNav').classList.remove('hidden');
            document.getElementById('dashboardAdmin').style.display = 'none';
            document.getElementById('dashboardUser').style.display = 'none';
        }

        function logout() {
            fetch('auth.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'action=logout'
            })
            .then(response => response.json())
            .then(data => {
                currentUser = null;
                hideDashboard();
                alert(data.message);
            });
        }

        // Load Statistics (Admin)
        function loadStats() {
            fetch('orders.php?action=get_stats')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const stats = data.data;
                    document.getElementById('statsGrid').innerHTML = `
                        <div class="stat-card">
                            <h3>Total Pesanan</h3>
                            <div class="stat-value">${stats.total_orders}</div>
                        </div>
                        <div class="stat-card">
                            <h3>Total Pengguna</h3>
                            <div class="stat-value">${stats.total_users}</div>
                        </div>
                        <div class="stat-card">
                            <h3>Total Pendapatan</h3>
                            <div class="stat-value">Rp ${formatNumber(stats.total_revenue)}</div>
                        </div>
                        <div class="stat-card">
                            <h3>Pesanan Pending</h3>
                            <div class="stat-value">${stats.pending_orders}</div>
                        </div>
                    `;
                }
            });
        }

        // Load Orders (Admin)
        function loadOrders() {
            fetch('orders.php?action=get_all')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderOrdersTable(data.data);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function renderOrdersTable(orders) {
            const tbody = document.getElementById('ordersTableBody');
            tbody.innerHTML = '';

            if (orders.length === 0) {
                tbody.innerHTML = '<tr><td colspan="9" style="text-align: center; padding: 2rem;">Belum ada pesanan</td></tr>';
                return;
            }

            orders.forEach(order => {
                const row = tbody.insertRow();
                const statusBadge = getStatusBadge(order.status);
                row.innerHTML = `
                    <td>${order.id}</td>
                    <td>${order.customer_name}</td>
                    <td>${order.phone}</td>
                    <td>${order.service}</td>
                    <td>${order.weight} kg</td>
                    <td>Rp ${formatNumber(order.total_price)}</td>
                    <td>${statusBadge}</td>
                    <td>${formatDate(order.created_at)}</td>
                    <td>
                        <button class="action-btn btn-view" onclick="viewOrder(${order.id})">Lihat</button>
                        <button class="action-btn btn-edit" onclick="updateOrderStatus(${order.id}, '${order.status}')">Status</button>
                        <button class="action-btn btn-delete" onclick="deleteOrder(${order.id})">Hapus</button>
                    </td>
                `;
            });
        }

        // Load User Orders
        function loadUserOrders() {
            fetch('orders.php?action=get_all')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderUserOrdersTable(data.data);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function renderUserOrdersTable(orders) {
            const tbody = document.getElementById('userOrdersTableBody');
            tbody.innerHTML = '';

            if (orders.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">Belum ada pesanan</td></tr>';
                return;
            }

            orders.forEach((order, index) => {
                const row = tbody.insertRow();
                const statusBadge = getStatusBadge(order.status);
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${order.service}</td>
                    <td>${order.weight}</td>
                    <td>Rp ${formatNumber(order.total_price)}</td>
                    <td>${statusBadge}</td>
                    <td>${formatDate(order.created_at)}</td>
                `;
            });
        }

        // View Order Detail
        function viewOrder(id) {
            fetch(`orders.php?action=get_one&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const order = data.data;
                    document.getElementById('orderDetail').innerHTML = `
                        <div style="line-height: 2;">
                            <p><strong>ID Pesanan:</strong> #${order.id}</p>
                            <p><strong>Nama Pelanggan:</strong> ${order.customer_name}</p>
                            <p><strong>Telepon:</strong> ${order.phone}</p>
                            <p><strong>Alamat:</strong> ${order.address}</p>
                            <p><strong>Layanan:</strong> ${order.service}</p>
                            <p><strong>Berat:</strong> ${order.weight} kg</p>
                            <p><strong>Total Harga:</strong> Rp ${formatNumber(order.total_price)}</p>
                            <p><strong>Status:</strong> ${getStatusBadge(order.status)}</p>
                            <p><strong>Catatan:</strong> ${order.notes || '-'}</p>
                            <p><strong>Tanggal Order:</strong> ${formatDate(order.created_at)}</p>
                        </div>
                    `;
                    openModal('viewOrderModal');
                }
            });
        }

        // Update Order Status
        function updateOrderStatus(id, currentStatus) {
            document.getElementById('orderStatusId').value = id;
            document.getElementById('orderStatus').value = currentStatus;
            openModal('updateStatusModal');
        }

        document.getElementById('updateStatusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('orderStatusId').value;
            const status = document.getElementById('orderStatus').value;

            fetch('orders.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=update_status&id=${id}&status=${encodeURIComponent(status)}`
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    closeModal('updateStatusModal');
                    loadOrders();
                    loadStats();
                }
            });
        });

        // Delete Order
        function deleteOrder(id) {
            if (confirm('Apakah Anda yakin ingin menghapus pesanan ini?')) {
                fetch('orders.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `action=delete&id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        loadOrders();
                        loadStats();
                    }
                });
            }
        }

        // Load Users
        function loadUsers() {
            fetch('users.php?action=get_all')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderUsersTable(data.data);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function renderUsersTable(users) {
            const tbody = document.getElementById('usersTableBody');
            tbody.innerHTML = '';

            users.forEach(user => {
                const row = tbody.insertRow();
                const roleBadge = user.role === 'admin' ? '<span class="badge badge-admin">Admin</span>' : '<span class="badge badge-user">User</span>';
                row.innerHTML = `
                    <td>${user.id}</td>
                    <td>${user.name}</td>
                    <td>${user.email}</td>
                    <td>${user.phone}</td>
                    <td>${roleBadge}</td>
                    <td>
                        <button class="action-btn btn-edit" onclick="editUser(${user.id})">Edit</button>
                        <button class="action-btn btn-delete" onclick="deleteUser(${user.id})">Hapus</button>
                    </td>
                `;
            });
        }

        // User Form Submit
        document.getElementById('userForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const id = document.getElementById('userId').value;
            const name = document.getElementById('userName').value;
            const email = document.getElementById('userEmail').value;
            const phone = document.getElementById('userPhone').value;
            const role = document.getElementById('userRole').value;
            const password = document.getElementById('userPassword').value;

            const action = editingUserId ? 'update' : 'create';
            let body = `action=${action}&name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}&role=${role}`;
            
            if (editingUserId) {
                body += `&id=${editingUserId}`;
            }
            
            if (password) {
                body += `&password=${encodeURIComponent(password)}`;
            }

            fetch('users.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: body
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    closeModal('addUserModal');
                    loadUsers();
                    this.reset();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        });

        // Edit User
        function editUser(id) {
            fetch(`users.php?action=get_one&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const user = data.data;
                    editingUserId = id;
                    document.getElementById('userModalTitle').textContent = '✏️ Edit Pengguna';
                    document.getElementById('userId').value = user.id;
                    document.getElementById('userName').value = user.name;
                    document.getElementById('userEmail').value = user.email;
                    document.getElementById('userPhone').value = user.phone;
                    document.getElementById('userRole').value = user.role;
                    openModal('addUserModal');
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Delete User
        function deleteUser(id) {
            if (id === 1) {
                alert('Admin default tidak dapat dihapus!');
                return;
            }
            
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                fetch('users.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `action=delete&id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        loadUsers();
                        loadStats();
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }

        // Load Messages
        function loadMessages() {
            fetch('contact.php?action=get_all')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderMessagesTable(data.data);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function renderMessagesTable(messages) {
            const tbody = document.getElementById('messagesTableBody');
            tbody.innerHTML = '';

            if (messages.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 2rem;">Belum ada pesan</td></tr>';
                return;
            }

            messages.forEach(message => {
                const row = tbody.insertRow();
                const readStatus = message.is_read ? '<span class="badge badge-done">Sudah Dibaca</span>' : '<span class="badge badge-pending">Belum Dibaca</span>';
                row.innerHTML = `
                    <td>${message.id}</td>
                    <td>${message.name}</td>
                    <td>${message.email}</td>
                    <td>${message.message.substring(0, 50)}...</td>
                    <td>${readStatus}</td>
                    <td>${formatDate(message.created_at)}</td>
                    <td>
                        <button class="action-btn btn-view" onclick="viewMessage(${message.id}, ${message.is_read})">Lihat</button>
                        <button class="action-btn btn-delete" onclick="deleteMessage(${message.id})">Hapus</button>
                    </td>
                `;
            });
        }

        // View Message Detail
        function viewMessage(id, isRead) {
            fetch(`contact.php?action=get_all`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const message = data.data.find(m => m.id === id);
                    if (message) {
                        document.getElementById('messageDetail').innerHTML = `
                            <div style="line-height: 2;">
                                <p><strong>Dari:</strong> ${message.name}</p>
                                <p><strong>Email:</strong> ${message.email}</p>
                                <p><strong>Tanggal:</strong> ${formatDate(message.created_at)}</p>
                                <hr style="margin: 1rem 0;">
                                <p><strong>Pesan:</strong></p>
                                <p style="background: #f8f9fa; padding: 1rem; border-radius: 10px; margin-top: 0.5rem;">${message.message}</p>
                            </div>
                        `;
                        openModal('viewMessageModal');
                        
                        // Mark as read
                        if (!isRead) {
                            fetch('contact.php', {
                                method: 'POST',
                                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                                body: `action=mark_read&id=${id}`
                            })
                            .then(() => loadMessages());
                        }
                    }
                }
            });
        }

        // Delete Message
        function deleteMessage(id) {
            if (confirm('Apakah Anda yakin ingin menghapus pesan ini?')) {
                fetch('contact.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `action=delete&id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        loadMessages();
                    }
                });
            }
        }

        // Helper Functions
        function getStatusBadge(status) {
            const statusMap = {
                'Menunggu Konfirmasi': 'badge-pending',
                'Sedang Diproses': 'badge-process',
                'Sedang Dicuci': 'badge-washing',
                'Siap Diambil': 'badge-ready',
                'Selesai': 'badge-done'
            };
            return `<span class="badge ${statusMap[status]}">${status}</span>`;
        }

        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }

        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modals = document.getElementsByClassName('modal');
            for (let modal of modals) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            }
        }

        // Smooth scroll for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>