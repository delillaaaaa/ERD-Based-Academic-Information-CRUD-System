<style>
    body {
        background: linear-gradient(135deg, #ECE7E2, #cfe7f2ff);
        font-family: 'Poppins', sans-serif;
    }
    .small-box {
        position: relative;
        border: none;
        border-radius: 25px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        transition: all 0.4s ease;
        overflow: hidden;
    }

    .small-box:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    .small-box .inner {
        padding: 18px 18px;
        position: relative;
        z-index: 1;
        color: #fff;
    }

    .small-box h3 {
        font-weight: 600;
        font-size: 1.05rem; 
        margin-bottom: 4px;
        letter-spacing: 0.4px;
    }

    .small-box p {
        font-size: 0.85rem; 
        margin-bottom: 0;
        opacity: 0.95;
    }

    .small-box .icon {
        position: absolute;
        top: 18px;
        right: 18px;
        font-size: 42px;
        opacity: 0.12;
        z-index: 0;
        transition: transform 0.4s ease;
    }

    .small-box:hover .icon {
        transform: scale(1.15) rotate(8deg);
    }

    .small-box-footer {
        background: rgba(255,255,255,0.15);
        padding: 12px 0;
        text-align: center;
        font-weight: 600;
        backdrop-filter: blur(4px);
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .small-box-footer:hover {
        background: rgba(255,255,255,0.25);
    }

    .text-bg-primary { background: linear-gradient(135deg, #19485F, #19485F) !important; }
    .text-bg-success { background: linear-gradient(135deg, #4A7766, #4A7766) !important; }
    .text-bg-warning { background: linear-gradient(135deg, #EEBE46, #EEBE46) !important; color:#212529 !important; }
    .text-bg-danger { background: linear-gradient(135deg, #92736C, #92736C) !important; }

    .quick-btn {
        display: block;
        text-align: center;
        padding: 22px 10px;
        border-radius: 18px;
        font-weight: 600;
        transition: all 0.3s ease;
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 2px solid transparent;
    }

    .quick-btn i {
        font-size: 1.8rem;
        margin-bottom: 8px;
        transition: transform 0.3s ease;
    }

    .quick-btn:hover i {
        transform: scale(1.15);
    }

    .quick-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }

    .btn-outline-primary { color: #2d5692ff; border-color: #0d6efd; }
    .btn-outline-primary:hover { background: #5980bcff; color: #fff; }

    .btn-outline-success { color: #41785eff; border-color: #198754; }
    .btn-outline-success:hover { background: #396e55ff; color: #fff; }

    .btn-outline-warning { color: #b38701ff; border-color: #ffc107; }
    .btn-outline-warning:hover { background: #b9a25cff; color: #212529; }

    .btn-outline-danger { color: #b76f76ff; border-color: #dc3545; }
    .btn-outline-danger:hover { background: #8d4b52ff; color: #fff; }

    .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        background: #fff;
    }

    .card-header {
        border-bottom: none;
        background: transparent;
        text-align: center;
        padding-top: 15px;
    }

    .card-title {
        font-weight: 700;
        font-size: 1.4rem;
        color: #333;
        letter-spacing: 1px;
    }

    @media (max-width: 768px) {
        .small-box h3 { font-size: 1rem; }
        .small-box p { font-size: 0.8rem; }
        .small-box .icon { font-size: 38px; }
    }
</style>


<div class="container-fluid">
    <!--begin::Row - CARD UTAMA -->
    <div class="row">
        <div class="col-lg-3 col-6 mb-4">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>Data Dosen</h3>
                    <p>Kelola data dosen</p>
                </div>
                <div class="icon"><i class="bi bi-person-badge"></i></div>
                <a href="index.php?page=dosen_tampil" class="small-box-footer text-white text-decoration-none">
                    Lihat Data <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6 mb-4">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>Data Mahasiswa</h3>
                    <p>Kelola data mahasiswa</p>
                </div>
                <div class="icon"><i class="bi bi-people"></i></div>
                <a href="index.php?page=mahasiswa_tampil" class="small-box-footer text-white text-decoration-none">
                    Lihat Data <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6 mb-4">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>Data KRS</h3>
                    <p>Kelola Kartu Rencana Studi</p>
                </div>
                <div class="icon"><i class="bi bi-clipboard-check"></i></div>
                <a href="index.php?page=krs_tampil" class="small-box-footer text-dark text-decoration-none">
                    Lihat Data <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6 mb-4">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>Data Matkul</h3>
                    <p>Kelola mata kuliah</p>
                </div>
                <div class="icon"><i class="bi bi-journal-text"></i></div>
                <a href="index.php?page=matkul_tampil" class="small-box-footer text-white text-decoration-none">
                    Lihat Data <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!--begin::Row - QUICK ACTIONS -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card p-4">
                <div class="card-header">
                    <h3 class="card-title">⚙️ Fitur SIAKAD</h3>
                </div>
                <div class="card-body mt-3">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <a href="index.php?page=dosen" class="quick-btn btn btn-outline-primary w-100">
                                <i class="bi bi-person-plus"></i><br>
                                Tambah Dosen
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="index.php?page=mahasiswa" class="quick-btn btn btn-outline-success w-100">
                                <i class="bi bi-person-add"></i><br>
                                Tambah Mahasiswa
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="index.php?page=krs" class="quick-btn btn btn-outline-warning w-100">
                                <i class="bi bi-plus-circle"></i><br>
                                Buat KRS
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="index.php?page=matkul" class="quick-btn btn btn-outline-danger w-100">
                                <i class="bi bi-journal-plus"></i><br>
                                Tambah Matkul
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
