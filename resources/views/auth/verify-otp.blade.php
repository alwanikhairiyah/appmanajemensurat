<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Verifikasi OTP</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="card">

    <a href="{{ route('forgot.password') }}" class="back">

        <i class="fa-solid fa-chevron-left"></i>

    </a>

    <img
        src="{{ asset('/logo/logo.png') }}"
        class="logo">

    <div class="title">

        Aplikasi Manajemen Surat

    </div>

    <div class="subtitle">

        Pengadilan Agama Bengkalis

    </div>

    <div class="divider"></div>

    <div class="icon">

        <i class="fa-solid fa-shield-halved"></i>

    </div>

    <h2>

        Verifikasi Kode OTP

    </h2>

    <p class="desc">

        Masukkan kode OTP yang telah dikirim ke

    </p>

    <div class="email">

        {{ session('reset_email') }}

    </div>

    @if(session('error'))

        <div class="alert error">

            {{ session('error') }}

        </div>

    @endif

    <form
        method="POST"
        action="{{ route('otp.verify') }}">

        @csrf

        <div class="otp-container">

    <input type="text" maxlength="1" class="otp-input">
    <input type="text" maxlength="1" class="otp-input">
    <input type="text" maxlength="1" class="otp-input">
    <input type="text" maxlength="1" class="otp-input">
    <input type="text" maxlength="1" class="otp-input">
    <input type="text" maxlength="1" class="otp-input">

    <input
        type="hidden"
        name="otp"
        id="otp">

</div>

        <div class="expired">

            Kode OTP akan kadaluarsa dalam

        </div>

        <div class="timer" id="timer">

05:00

</div>

        <div class="resend">

            Tidak menerima kode?

            <a href="#">

                Kirim ulang OTP

            </a>

        </div>

        <button type="submit">

            <i class="fa-solid fa-lock"></i>

            Verifikasi OTP

        </button>

    </form>

</div>

<script>

let time = 300; // 5 menit

const timer = document.getElementById("timer");

const countdown = setInterval(function(){

    let minutes = Math.floor(time / 60);

    let seconds = time % 60;

    minutes = minutes < 10 ? "0" + minutes : minutes;
    seconds = seconds < 10 ? "0" + seconds : seconds;

    timer.innerHTML = minutes + ":" + seconds;

    if(time <= 0){

        clearInterval(countdown);

        timer.innerHTML = "OTP Kadaluarsa";

        timer.style.color = "red";

    }

    time--;

},1000);

</script>

<script>

const inputs=document.querySelectorAll('.otp-input');

const hidden=document.getElementById('otp');

inputs.forEach((input,index)=>{

    input.addEventListener('input',function(){

        this.value=this.value.replace(/[^0-9]/g,'');

        if(this.value!='' && index<inputs.length-1){

            inputs[index+1].focus();

        }

        hidden.value=[...inputs].map(i=>i.value).join('');

    });

    input.addEventListener('keydown',function(e){

        if(e.key==="Backspace" && this.value=='' && index>0){

            inputs[index-1].focus();

        }

    });

});

</script>

</body>

</html>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background:linear-gradient(180deg,#24398d,#b6c1ff);

    padding:20px;

}

.card{

    width:430px;

    background:white;

    border-radius:18px;

    padding:35px;

    text-align:center;

    box-shadow:0 15px 40px rgba(0,0,0,.15);

    position:relative;

}

.back{

    position:absolute;

    left:20px;

    top:20px;

    width:38px;

    height:38px;

    border-radius:10px;

    background:#fff;

    border:1px solid #eee;

    display:flex;

    justify-content:center;

    align-items:center;

    color:#777;

    text-decoration:none;

}

.logo{

    width:60px;

    margin-bottom:10px;

}

.title{

    color:#23398d;

    font-size:22px;

    font-weight:700;

}

.subtitle{

    color:#6d78b0;

    font-size:13px;

    margin-top:5px;

}

.divider{

    width:170px;

    height:2px;

    background:#ececec;

    margin:20px auto;

    position:relative;

}

.divider::after{

    content:"";

    width:10px;

    height:10px;

    background:#d9d9d9;

    border-radius:50%;

    position:absolute;

    left:50%;

    top:-4px;

    transform:translateX(-50%);

}

.icon{

    width:60px;

    height:60px;

    border-radius:50%;

    background:#eef2ff;

    display:flex;

    justify-content:center;

    align-items:center;

    margin:auto;

}

.icon i{

    color:#23398d;

    font-size:22px;

}

h2{

    color:#23398d;

    margin-top:18px;

    margin-bottom:10px;

    font-size:28px;

}

.desc{

    color:#666;

    font-size:14px;

    line-height:24px;

    margin-bottom:5px;

}

.email{

    color:#3366ff;

    font-weight:600;

    font-size:14px;

    margin-bottom:30px;

}

.otp{

    display:flex;

    justify-content:center;

    gap:10px;

    margin-bottom:25px;

}

.otp input{

    width:48px;

    height:55px;

    border:1px solid #ddd;

    border-radius:10px;

    text-align:center;

    font-size:26px;

    font-weight:600;

    outline:none;

    transition:.3s;

}

.otp input:focus{

    border:2px solid #3366ff;

    box-shadow:0 0 10px rgba(51,102,255,.15);

}

.expired{

    color:#666;

    font-size:13px;

}

.timer{

    color:#2d5eff;

    font-size:24px;

    font-weight:700;

    margin-top:6px;

    margin-bottom:20px;

}

.resend{

    font-size:14px;

    color:#666;

    margin-bottom:25px;

}

.resend a{

    color:#3366ff;

    text-decoration:none;

    font-weight:600;

}

button{

    width:100%;

    height:52px;

    border:none;

    border-radius:10px;

    background:#23398d;

    color:white;

    font-size:15px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

}

button:hover{

    background:#1a2d78;

}

button i{

    margin-right:8px;

}

.otp-container{

    display:flex;

    justify-content:center;

    gap:10px;

    margin:25px 0;

}

.otp-input{

    width:50px;

    height:58px;

    border:1px solid #ddd;

    border-radius:10px;

    text-align:center;

    font-size:24px;

    font-weight:600;

    outline:none;

    transition:.3s;

}

.otp-input:focus{

    border:2px solid #3366ff;

    box-shadow:0 0 10px rgba(51,102,255,.15);

}

/* =================================
   TABLET
================================= */

@media (max-width:768px){

body{
    padding:20px;
}

.card{
    width:100%;
    max-width:450px;
    padding:30px 25px;
}

.title{
    font-size:20px;
}

.subtitle{
    font-size:12px;
}

h2{
    font-size:24px;
}

.desc{
    font-size:13px;
}

.logo{
    width:55px;
}

.icon{
    width:55px;
    height:55px;
}

.icon i{
    font-size:20px;
}

.otp-container{
    gap:8px;
}

.otp-input{
    width:46px;
    height:52px;
    font-size:22px;
}

.timer{
    font-size:22px;
}

button{
    height:50px;
}

/* =================================
   MOBILE
================================= */

@media (max-width:480px){

body{
    padding:15px;
}

.card{
    width:100%;
    padding:22px 18px;
    border-radius:15px;
}

.back{
    width:34px;
    height:34px;
    left:15px;
    top:15px;
}

.logo{
    width:50px;
}

.title{
    font-size:18px;
}

.subtitle{
    font-size:11px;
}

.divider{
    width:120px;
    margin:15px auto;
}

.icon{
    width:50px;
    height:50px;
}

.icon i{
    font-size:18px;
}

h2{
    font-size:20px;
}

.desc{
    font-size:12px;
    line-height:20px;
}

.email{
    font-size:12px;
    word-break:break-word;
}

.otp-container{
    gap:6px;
    flex-wrap:nowrap;
}

.otp-input{
    width:40px;
    height:48px;
    font-size:20px;
}

.expired,
.resend{
    font-size:12px;
}

.timer{
    font-size:20px;
}

button{
    height:48px;
    font-size:14px;
}

}

<style>