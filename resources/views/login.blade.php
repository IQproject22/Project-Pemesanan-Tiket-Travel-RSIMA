<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TRAVEL | LOGIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
<style>
    body {
         background: center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
    }
    .main {
        height: 100vh;
        box-sizing: border-box;
    }
  .login-box {
    width: 500px;
    border: none;
    background: rgba(255, 255, 255, 0.1); /* Set a white background with 90% opacity */
    padding: 30px;
    margin: auto; /* Center the login box horizontally */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Add a subtle box shadow for a card-like appearance */
}

    form div {
        margin-bottom: 15px;
    }
    a {
    text-decoration: none; /* Menghilangkan garis tautan */
     /* Mengubah warna tautan menjadi hitam */
}
</style>
</head>
<body>
     <div class="main d-flex flex-column justify-content-center align-items-center" >
        @if (session('status'))
        <div class="alert alert-danger"> {{ session('message') }}</div>
        @endif
        <div class="login-box">
            <form action="" method="POST">
                @csrf
                <h2 class="text-center mb">TRAVEL RSIMA</h2>
                <h4 class="text-center">Silakan Login </h4>
                <div>
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>
                <div>
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary form-control">Login</button>
                </div>
                <div class="text-center">
                   Belum punya akun? <a href="register">Daftar Sekarang</a>
                </div>
            </form>
        </div>
     </div>
     </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
