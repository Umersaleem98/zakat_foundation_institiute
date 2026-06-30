<style>
    /*==============================
SUCCESS OVERLAY
===============================*/

.success-overlay{
    position:fixed;
    inset:0;
    background:rgba(8,18,38,.75);
    backdrop-filter:blur(8px);
    z-index:99999;

    display:flex;
    justify-content:center;
    align-items:center;

    animation:fadeIn .4s ease;
}

.success-card{

    width:550px;
    max-width:92%;

    background:#fff;

    border-radius:25px;

    padding:50px;

    text-align:center;

    box-shadow:0 35px 70px rgba(0,0,0,.25);

    animation:popup .6s cubic-bezier(.17,.89,.32,1.49);

    position:relative;
}

.success-circle{

    width:120px;
    height:120px;

    margin:auto;

    border-radius:50%;

    background:linear-gradient(135deg,#28c76f,#16a34a);

    display:flex;
    justify-content:center;
    align-items:center;

    animation:bounce 1s;
}

.success-circle i{

    color:white;
    font-size:70px;

}

.success-card h2{

    margin-top:30px;
    font-weight:700;
    color:#0b3c6f;

}

.success-card p{

    color:#666;
    font-size:17px;
    margin-top:15px;

}

.success-btn{

    margin-top:35px;

    background:#0b3c6f;

    color:white;

    border:none;

    padding:14px 45px;

    border-radius:50px;

    font-weight:600;

    transition:.3s;
}

.success-btn:hover{

    background:#145ea8;
    transform:translateY(-3px);

}

.confetti{

    position:absolute;

    width:10px;
    height:10px;

    border-radius:50%;

    animation:fall 4s linear infinite;
}

@keyframes popup{

    0%{
        transform:scale(.3);
        opacity:0;
    }

    100%{
        transform:scale(1);
        opacity:1;
    }

}

@keyframes fadeIn{

    from{opacity:0;}
    to{opacity:1;}

}

@keyframes bounce{

    0%{transform:scale(0);}
    50%{transform:scale(1.2);}
    100%{transform:scale(1);}

}

@keyframes fall{

    from{
        transform:translateY(-500px) rotate(0);
    }

    to{
        transform:translateY(600px) rotate(720deg);
    }

}
</style>

@if(session('success'))

<div class="success-overlay" id="successPopup">

    <div class="success-card">

        @for($i=1;$i<=35;$i++)

            <span
                class="confetti"
                style="
                    left:{{ rand(0,100) }}%;
                    animation-delay:{{ rand(0,40)/10 }}s;
                    background:hsl({{ rand(0,360) }},80%,55%);
                ">
            </span>

        @endfor

        <div class="success-circle">

            <i class="bi bi-check-lg"></i>

        </div>

        <h2>
            Application Submitted!
        </h2>

        <p>

            Thank you for applying to
            <strong>Zakat Foundation Institute</strong>.

            <br><br>

            Your application has been received successfully.

            Our admissions team will review your application and contact you soon.

        </p>

        <button
            class="success-btn"
            onclick="closeSuccess()">

            Continue

        </button>

    </div>

</div>

@endif


<script>

function closeSuccess(){

    let popup=document.getElementById('successPopup');

    popup.style.opacity="0";

    popup.style.transition=".4s";

    setTimeout(function(){

        popup.remove();

    },400);

}

setTimeout(function(){

    let popup=document.getElementById('successPopup');

    if(popup){

        popup.style.opacity="0";

        popup.style.transition=".5s";

        setTimeout(function(){

            popup.remove();

        },500);

    }

},7000);

</script>
