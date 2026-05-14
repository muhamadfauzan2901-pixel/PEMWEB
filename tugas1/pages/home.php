<style>
body {
    background: #f4f7fb;
    font-family: 'Segoe UI', sans-serif;
}

.profile-card {
    border-radius: 24px;
    overflow: hidden;
    border: none;
    background: white;
    box-shadow: 0 10px 35px rgba(0,0,0,0.08);
}

.profile-left {
    background: linear-gradient(160deg, #0f172a 0%, #1e3a8a 45%, #2563eb 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 1.5rem;
    min-height: 430px;
    position: relative;
}

.profile-left::before {
    content: '';
    position: absolute;
    width: 220px;
    height: 220px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    top: -70px;
    right: -70px;
}

.profile-left::after {
    content: '';
    position: absolute;
    width: 160px;
    height: 160px;
    background: rgba(255,255,255,0.06);
    border-radius: 50%;
    bottom: -50px;
    left: -50px;
}

.profile-avatar-wrapper {
    position: relative;
    width: 150px;
    height: 150px;
    margin-bottom: 1.2rem;
    z-index: 2;
}

.profile-avatar-wrapper img,
.profile-avatar-wrapper .avatar-placeholder {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 5px solid rgba(255,255,255,0.9);
    object-fit: cover;
    background: rgba(255,255,255,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    color: rgba(255,255,255,0.85);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

.btn-upload-foto {
    position: absolute;
    bottom: 8px;
    right: 8px;
    background: white;
    border: none;
    border-radius: 50%;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    color: #2563eb;
    transition: 0.3s;
}

.btn-upload-foto:hover {
    transform: scale(1.1);
}

.profile-left h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 0.4rem;
    text-align: center;
    z-index: 2;
}

.profile-badge {
    background: rgba(255,255,255,0.15);
    color: white;
    border-radius: 30px;
    padding: 6px 18px;
    font-size: 0.85rem;
    backdrop-filter: blur(8px);
    z-index: 2;
}

.profile-right {
    padding: 2.5rem;
}

.profile-title {
    font-weight: 700;
    color: #111827;
}

.profile-subtitle {
    color: #6b7280;
    margin-bottom: 1.8rem;
}

.profile-info-row {
    display: flex;
    align-items: flex-start;
    padding: 0.9rem 0;
    border-bottom: 1px solid #f1f5f9;
    transition: 0.2s;
}

.profile-info-row:hover {
    padding-left: 8px;
    background: #f8fafc;
    border-radius: 10px;
}

.profile-label {
    min-width: 180px;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
}

.profile-label i {
    font-size: 1rem;
}

.profile-value {
    color: #111827;
}

.profile-value strong {
    color: #2563eb;
}

.profile-stats {
    display: flex;
    gap: 15px;
    margin-top: 2rem;
}

.stat-box {
    flex: 1;
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    border-radius: 16px;
    padding: 1rem;
    text-align: center;
}

.stat-box h4 {
    margin: 0;
    font-weight: 700;
    color: #1d4ed8;
}

.stat-box small {
    color: #475569;
}

.btn-custom {
    border-radius: 12px;
    padding: 10px 18px;
    font-weight: 600;
}

.hero-text {
    margin-bottom: 1.8rem;
}

.hero-text h2 {
    font-weight: 800;
    color: #0f172a;
}

.hero-text p {
    color: #64748b;
}
</style>

<!-- Header -->
<div class="hero-text">
    <h2>👋 Welcome to My Profile</h2>
    <p>Perkenalkan, saya mahasiswa Teknik Informatika yang memiliki minat di bidang Web Development dan Teknologi.</p>
</div>

<!-- Form Upload -->
<form action="upload_profil.php" method="POST" enctype="multipart/form-data" id="formFoto">
    <input type="file" name="foto" id="inputFoto" accept="image/*" style="display:none"
        onchange="document.getElementById('formFoto').submit()">
</form>

<!-- Profile Card -->
<div class="card profile-card">
    <div class="row g-0">

        <!-- Left -->
        <div class="col-md-4 profile-left">

            <div class="profile-avatar-wrapper">
                <?php if (!empty($_SESSION['foto_profile']) && file_exists('uploads/' . $_SESSION['foto_profile'])): ?>
                <img src="uploads/<?= htmlspecialchars($_SESSION['foto_profile']) ?>" alt="Foto Profil">
                <?php else: ?>
                <div class="avatar-placeholder">
                    <i class="bi bi-person-fill"></i>
                </div>
                <?php endif; ?>

                <button type="button" class="btn-upload-foto"
                    onclick="document.getElementById('inputFoto').click()">
                    <i class="bi bi-camera-fill"></i>
                </button>
            </div>

            <h3>Muhamad Fauzan Bagaskara</h3>
            <span class="profile-badge">
                <i class="bi bi-mortarboard-fill me-1"></i>
                Mahasiswa Teknik Informatika
            </span>

        </div>

        <!-- Right -->
        <div class="col-md-8 profile-right">

            <h3 class="profile-title">
                <i class="bi bi-person-vcard-fill text-primary me-2"></i>
                Personal Information
            </h3>

            <p class="profile-subtitle">
                Berikut informasi lengkap mengenai profil pribadi saya.
            </p>

            <div class="profile-info-row">
                <span class="profile-label">
                    <i class="bi bi-person-fill text-primary"></i>
                    Nama Lengkap
                </span>

                <span class="profile-value">
                    : <strong>Muhamad Fauzan Bagaskara</strong>
                </span>
            </div>

            <div class="profile-info-row">
                <span class="profile-label">
                    <i class="bi bi-credit-card-2-front-fill text-success"></i>
                    NIM
                </span>

                <span class="profile-value">
                    : 0110225141
                </span>
            </div>

            <div class="profile-info-row">
                <span class="profile-label">
                    <i class="bi bi-calendar-event-fill text-warning"></i>
                    TTL
                </span>

                <span class="profile-value">
                    : Depok, 29 Januari 2007
                </span>
            </div>

            <div class="profile-info-row">
                <span class="profile-label">
                    <i class="bi bi-geo-alt-fill text-danger"></i>
                    Alamat
                </span>

                <span class="profile-value">
                    : Jl H Japat, Gang Damai RT 04/01 No.72, Kota Depok
                </span>
            </div>

            <div class="profile-info-row">
                <span class="profile-label">
                    <i class="bi bi-book-half text-info"></i>
                    Program Studi
                </span>

                <span class="profile-value">
                    : Teknik Informatika
                </span>
            </div>

            <div class="profile-info-row">
                <span class="profile-label">
                    <i class="bi bi-building-fill text-success"></i>
                    Kampus
                </span>

                <span class="profile-value">
                    : STT Terpadu Nurul Fikri
                </span>
            </div>

            <div class="profile-stats">

                <div class="stat-box">
                    <h4>PHP</h4>
                    <small>Backend Development</small>
                </div>

                <div class="stat-box">
                    <h4>MySQL</h4>
                    <small>Database Management</small>
                </div>

                <div class="stat-box">
                    <h4>Bootstrap</h4>
                    <small>Responsive UI</small>
                </div>

            </div>

            <div class="mt-4 d-flex gap-2 flex-wrap">

                <a href="index.php?hal=about" class="btn btn-dark btn-custom">
                    <i class="bi bi-person-lines-fill me-1"></i>
                    About Me
                </a>

                <a href="index.php?hal=contact" class="btn btn-primary btn-custom">
                    <i class="bi bi-envelope-fill me-1"></i>
                    Contact
                </a>

            </div>

        </div>
    </div>
</div>