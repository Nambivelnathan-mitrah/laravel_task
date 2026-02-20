<!DOCTYPE html>
<html>
<head>
    <title>Simple Login</title>
</head>
<style>
    body{
        font-family:sans-serif;
    }
    .main{
        display:flex;
        justify-content:center;
        align-items:center;
        height:80vh;
    }
    form{
        background:#fff;
        padding:50px 15%;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
        margin:auto;
    }
    h2{
        font-size:42px;
        font-weight:600;
        text-align:center;
        margin-bottom:80px;
    }
    label{
        font-size:18px;
    }
    input{
        width:100%;
        padding:6px;
        font-size:15px;
        margin-top:10px;
        margin-bottom:10px;
    }
    .button{
        display:flex;
        justify-content:center;
        align-items:center;
    }
    button{
        padding:8px;
        font-size:18px;
        margin-top:50px;
        margin-bottom:50px;
    }
    p{
        font-size:18px;
        font-weight:600;
        margin-top:20px;
        margin-bottom:30px;
        text-align:center;
        color:red;
    }
</style>
<body>
<div class="main">

<form method="POST" action="/login">
    <h2>Login Form</h2>
    @csrf
     
    <!-- Error Message -->
    @if(session('error'))
    <p>{{ session('error') }}</p>
    @endif


    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    <div class="button">
    <button type="submit">Login</button>
    </div>
</form>
</div>
</body>
</html>