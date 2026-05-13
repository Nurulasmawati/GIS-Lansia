<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login GIS Lansia</title>

    <!-- ICON -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;

            background:
            linear-gradient(rgba(255,255,255,0.4),
            rgba(255,255,255,0.4)),

            url('https://upload.wikimedia.org/wikipedia/commons/thumb/2/23/Indonesia_location_map.svg/1280px-Indonesia_location_map.svg.png');

            background-size:cover;
            background-position:center;
            overflow:hidden;
        }

        /* NAVBAR */
        .navbar{
            width:100%;
            height:70px;
            background:white;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 40px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .logo{
            display:flex;
            align-items:center;
            gap:10px;
        }

        .logo img{
            width:45px;
            height:45px;
        }

        .logo-text h2{
            font-size:20px;
            color:#222;
        }

        .logo-text p{
            font-size:12px;
            color:#666;
        }

        .menu{
            display:flex;
            gap:30px;
        }

        .menu a{
            text-decoration:none;
            color:#333;
            font-size:15px;
        }

        .menu a:hover{
            color:#ff8c32;
        }

        /* CONTAINER */
        .container{
            width:100%;
            height:calc(100vh - 70px);
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .wrapper{
            text-align:center;
        }

        .title{
            font-size:35px;
            margin-bottom:20px;
            color:#111;
        }

        /* LOGIN BOX */
        .login-box{
            width:400px;
            background:rgba(255,255,255,0.96);
            padding:35px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .desc{
            color:#444;
            line-height:1.6;
            margin-bottom:25px;
        }

        /* ERROR */
        .error{
            background:#ffe5e5;
            color:red;
            padding:10px;
            border-radius:8px;
            margin-bottom:15px;
            font-size:14px;
        }

        /* INPUT */
        .input-group{
            position:relative;
            margin-bottom:18px;
        }

        .input-group input{
            width:100%;
            padding:14px 45px;
            border:2px solid #ddd;
            border-radius:10px;
            outline:none;
            font-size:15px;
        }

        .input-group input:focus{
            border-color:#4da6ff;
        }

        .input-group i{
            position:absolute;
            top:50%;
            transform:translateY(-50%);
            color:#777;
        }

        .left{
            left:15px;
        }

        .right{
            right:15px;
            cursor:pointer;
        }

        .forgot{
            text-align:left;
            margin-bottom:15px;
        }

        .forgot a{
            text-decoration:none;
            color:#2b7bb9;
            font-size:14px;
        }

        .remember{
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:20px;
            font-size:14px;
        }

        /* BUTTON */
        .btn-login{
            width:100%;
            padding:14px;
            border:none;
            border-radius:30px;
            background:linear-gradient(to right,#ff9f43,#ff7f11);
            color:white;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .btn-login:hover{
            transform:scale(1.03);
        }

        .bottom-text{
            margin-top:20px;
            font-size:14px;
            color:#444;
        }

        .bottom-text a{
            text-decoration:none;
            color:#2b7bb9;
            font-weight:bold;
        }

        footer{
            position:absolute;
            bottom:10px;
            width:100%;
            text-align:center;
            font-size:13px;
            color:#333;
        }

    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">

        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966480.png">

        <div class="logo-text">
            <h2>GIS LANSIA</h2>
            <p>Sistem Informasi Geografis LANSIA</p>
        </div>

    </div>

    <div class="menu">
        <a href="#">Beranda</a>
        <a href="#">Tentang</a>
        <a href="#">Bantuan</a>
    </div>

</div>

<!-- LOGIN -->
<div class="container">
    <div class="wrapper">
        <h1 class="title">
            LOGIN SISTEM GIS LANSIA
        </h1>
        <div class="login-box">
            <p class="desc">
                Selamat Datang! Silakan masuk untuk
                mengakses Sistem Informasi Geografis
                LANSIA.
            </p>
            <!-- ERROR -->
            @if(session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif
            <!-- FORM -->
            <form method="POST" action="/login">
                @csrf
                <!-- USERNAME -->
                <div class="input-group">
                    <i class="fa-regular fa-envelope left"></i>
                    <input
                    type="text"
                    name="username"
                    placeholder="Alamat Email"
                    required>
                </div>
                <!-- PASSWORD -->
                <div class="input-group">
                    <i class="fa-solid fa-lock left"></i>
                    <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Kata Sandi"
                    required>

                    <i
                    class="fa-regular fa-eye-slash right"
                    onclick="togglePassword()"></i>

                </div>

                <div class="forgot">
                    <a href="#">Lupa Kata Sandi?</a>
                </div>

                <div class="remember">
                    <input type="checkbox">
                    <label>Ingat Saya</label>
                </div>

                <button class="btn-login">
                    MASUK
                    <i class="fa-solid fa-right-to-bracket"></i>
                </button>

            </form>

            <div class="bottom-text">
                Belum punya akun?
                <a href="#">Hubungi Admin.</a>
            </div>

        </div>

    </div>

</div>

<footer>
    Hak Cipta © 2024 GIS Lansia.
</footer>

<script>

    function togglePassword(){

        let password =
        document.getElementById('password');

        if(password.type === 'password'){
            password.type = 'text';
        }else{
            password.type = 'password';
        }
    }

</script>

</body>
</html>