<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login Page</title>
    <meta name="viewport" content="width=400, initial-scale=1">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <style>
      *,:before,:after{
          padding: 0;
          margin: 0;
          box-sizing: border-box;
      }
      body{
          background-image: url('/images/bg_login.png');
          background-size: cover;
          background-position: center;

          min-height: 100vh;
      }
      .background{
          width: 430px;
          height: 520px;
          position: absolute;
          transform: translate(-50%,-50%);
          left: 50%;
          top: 50%;
          z-index: 1;
      }
      .background .shape{
          height: 200px;
          width: 200px;
          position: absolute;
          border-radius: 50%;
      }
      .shape:first-child{
          background: linear-gradient(
              #1845ad,
              #23a2f6
          );
          left: -80px;
          top: -80px;
      }
      .shape:last-child{
          background: linear-gradient(
              to right,
              #ff512f,
              #f09819
          );
          right: -30px;
          bottom: -80px;
      }
      form{
          position: absolute;
          top: 50%;
          left: 50%;
          transform: translate(-50%,-50%);
          height: 520px;
          width: 400px;
          background-color: rgba(255,255,255,0.13);
          border-radius: 10px;
          border: 2px solid rgba(255,255,255,0.1);
          backdrop-filter: blur(10px);
          box-shadow: 0 0 40px rgba(8,7,16,0.6);
          padding: 50px 35px;
          z-index: 2;
      }
      form *{
          font-family: 'Poppins',sans-serif;
          color: #ffffff;
          letter-spacing: 0.5px;
          outline: none;
          border: none;
      }
      form h3{
          font-size: 32px;
          font-weight: 500;
          line-height: 42px;
          text-align: center;
          margin-bottom: 25px;
      }
      label{
          display: block;
          margin-top: 20px;
          font-size: 16px;
          font-weight: 500;
      }
      input{
          display: block;
          height: 50px;
          width: 100%;
          background-color: rgba(255,255,255,0.07);
          border-radius: 3px;
          padding: 0 10px;
          margin-top: 8px;
          font-size: 14px;
          font-weight: 300;
      }
      ::placeholder{
          color: #e5e5e5;
      }
      button[type=submit]{
          margin-top: 40px;
          width: 100%;
          background-color: #0084FF;
          color: #FFFFFF;
          padding: 15px 0;
          font-size: 18px;
          font-weight: 600;
          border-radius: 5px;
          cursor: pointer;
          transition: background 0.2s;
      }
      button[type=submit]:hover{
          background-color: #2873FF;
      }
      .alert{
          background: rgba(255,0,0,0.13);
          border-left: 4px solid #ff512f;
          color: #fff5f5;
          padding: 12px 15px;
          margin-bottom: 18px;
          border-radius: 4px;
          font-size: 14px;
      }

      @media (max-width:480px){
        .background, form{
          width: 98vw !important;
          min-width: unset;
          max-width: 98vw;
        }
        form{
          padding: 35px 15px;
        }
      }
    </style>
</head>
<body>
    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <form action="{{ route('login.post') }}" method="POST" autocomplete="off">
        @csrf
        <h3>Login Here</h3>

        @if ($errors->any())
          <div class="alert">
            <ul style="margin:0; padding-left: 20px;">
              @foreach ($errors->all() as $error)
                <li style="color: #fff;">{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <label for="email">Email</label>
        <input
            id="email"
            type="email"
            name="email"
            placeholder="Enter your email"
            value="{{ old('email') }}"
            required
            autofocus>

        <label for="password">Password</label>
        <input
            id="password"
            type="password"
            name="password"
            placeholder="Password"
            required>

        <button type="submit">Log In</button>
        <div style="margin-top:18px; text-align:center;">
          <a href="{{ route('register') }}" style="color:#FFFFFF;text-decoration:underline;font-size:15px;">Daftar akun baru</a>
        </div>
        @if (Route::has('password.request'))
        <div style="margin-top:10px; text-align:center;">
          <a href="{{ route('password.request') }}" style="color:#ffd180; text-decoration:underline; font-size:14px;">Lupa password?</a>
        </div>
        @endif
    </form>
</body>
</html>
