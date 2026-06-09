<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Kha Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('assets/img/gambar regisdanlogin.png'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px;
        }
        /* Style Password Input Group */
        .pass-group input {
            border-radius: 10px 0 0 10px;
        }
        .pass-group .input-group-text {
            border-radius: 0 10px 10px 0;
            background: #fff;
            cursor: pointer;
        }
        .btn-register {
            background: #4e73df;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="register-card">
    <h3 class="text-center fw-bold mb-4" style="color: #333;">Buat Akun</h3>
    <form action="proses_register.php" method="POST">
        <div class="mb-3">
            <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted small fw-bold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted small fw-bold">Password</label>
            <div class="input-group pass-group">
                <input type="password" name="password" id="regPassword" class="form-control" placeholder="Buat password" required>
                <span class="input-group-text" id="toggleRegPassword">
                    <i class="fa-solid fa-eye text-muted"></i>
                </span>
            </div>
        </div>
        
        <!-- Input hidden untuk role -->
        <input type="hidden" name="role" value="customer">

        <button type="submit" name="register" class="btn btn-primary btn-register w-100 mb-3">Daftar Sekarang</button>
        
        <div class="text-center pt-2 border-top">
            <p class="mb-0 small text-muted">Sudah punya akun? <a href="login.php" class="fw-bold text-primary text-decoration-none">Login di sini</a></p>
        </div>
    </form>
</div>

<script>
    // Script Toggle Password Register
    const toggleRegPassword = document.querySelector('#toggleRegPassword');
    const regPassword = document.querySelector('#regPassword');

    toggleRegPassword.addEventListener('click', function () {
        const type = regPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        regPassword.setAttribute('type', type);
        
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>