<?php
include("cnt.php");

var_dump($_POST);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel = "stylesheet" href = "dec.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <div class = "se">
    <div><button id="er" onclick="document.getElementById('po').style.display='block'"><img src = "assets/options.png" id = "a"></button></div>
    <div><a href = "https://rockybook.fun/en-us/"><img src = "assets/brand_name.png" id = "b"></a></div>
    <div class="search-bar">
    <strong>SEARCH ALL GAMES</strong>
    <span class="icon">🔍</span>
    <input type="text" placeholder="Search Game">
  </div>
    <div id="clock" style = "flex-grow:0.6">Loading time...</div>
    <div id = "a2"><a href = "http://127.0.0.1:5502/help.html"></a>><img src = "assets/help.png" >
    </div>
    <div id = "a3" onclick="document.getElementById('login-modal').style.display='block'">Login</div>
    <div id = "gh" onclick="document.getElementById('register-modal').style.display='block'">Register</div>
    </div>
<style>
    html,body{
        margin:0px;
        padding:0px;
    }
</style>
<div id="po">
    <div id="d4"><img src="assets/brand_name.png"></div>
    <div id="d6"><button>X</button></div>
    <div class = "d5">
    <div id="b1" >Login</div>
    <div id="b2" >Register</div>
    </div>
    <br>
    <hr><br>
    <div id="b3">Customer-support</div>
    <br>
    <div id="b4">Home</div>
    <br>
    <hr>
   
</div>

<marquee class = "marque">Excitement is Live
         Bet now And Win Big with ipl
      </marquee>
      </div>
 <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide"><img src = "assets/target.png"></div>
      <div class="swiper-slide"><img src = "assets/target1.png"></div>
      <div class="swiper-slide"><img src = "assets/target2.png"></div>
      <div class="swiper-slide"><img src = "assets/target3.png"></div>
      <div class="swiper-slide"><img src = "assets/largeimg.png"></div>
      <div class="swiper-slide"><img src = "assets/target4.png"></div>
    </div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-pagination"></div>
  </div>
<br>
<div class = banner>
        <div><img src = "assets/Aviator.jpg"></div>
        <div><img src = "assets/Sports.jpg"></div>
        <div><img src = "assets/roluette.jpg"></div>
        <div><img src = "assets/Plinko.jpg"></div>
        <div><img src = "assets/Jetx.jpg"></div>
        <div><img src = "assets/Aviator.jpg"></div>
  </div>

<style>
        .top-games-container {
            margin: 9px;
            position: relative;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .top-games-title {
            font-size: 24px;
            font-weight: bold;
            color:white;
            margin:9px;
        }
        
        .carousel-arrows {
            display: flex;
            gap: 10px;
        }
        
        .carousel-container {
            overflow: hidden;
        }
        
        .carousel {
            display: flex;
            transition: transform 0.5s ease;
            gap: 15px;
            padding: 10px 0;
        }
        
        .game-item {
            height: min-content;
            width:fit-content;
            background-color: black;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            flex-shrink: 0;
        }
        
        .arrow-btn {
            width: fit-content;
            height: fit-content;
            background-color:black;
            color: black;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            font-size: 20px;
            transition: background-color 0.3s;
        }
        
    </style>
    <style>
        .top-games-container {
            margin: 9px;
            position: relative;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .top-games-title {
            font-size: 24px;
            font-weight: bold;
            color:white;
            margin:9px;
        }
        
        .carousel-arrows {
            display: flex;
            gap: 10px;
        }
        
        .carousel-container {
            overflow: hidden;
        }
        
        .carousel1 {
            display: flex;
            transition: transform 0.5s ease;
            gap: 15px;
            padding: 10px 0;
        }
        
        .game-item1 {
            height: min-content;
            width:fit-content;
            background-color: black;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            flex-shrink: 0;
        }
        
        .arrow-btn1 {
            width: fit-content;
            height: fit-content;
            background-color:black;
            color: black;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            font-size: 20px;
            transition: background-color 0.3s;
        }
        
    </style>
</head>
<body>
    <div class="top-games-container">
        <div class="header-container">
            <div class="top-games-title">Top Games</div>
            <div class="carousel-arrows">
                <button class="arrow-btn prev-btn"><img src = "assets/leftarrow.png"></button>
                <button class="arrow-btn next-btn"><img src = "assets/rightarrow.png"></button>
            </div>
        </div>
        <div class="carousel-container">
            <div class="carousel">
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
                <div class="game-item"><img src = "assets/public.png"></div>
            </div>
        </div>
    </div>
<div class="top-games-container">
        <div class="header-container">
            <div class="top-games-title">Live Casino</div>
            <div class="carousel-arrows">
                <button class="arrow-btn prev-btn1"><img src = "assets/leftarrow.png"></button>
                <button class="arrow-btn next-btn1"><img src = "assets/rightarrow.png"></button>
            </div>
        </div>
        <div class="carousel-container">
            <div class="carousel1">
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
                <div class="game-item1"><img src = "assets/casino.png"></div>
            </div>
        </div>
    </div>
</head>
<body>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.querySelector('.carousel');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            const items = document.querySelectorAll('.game-item');
            const itemWidth = items[0].offsetWidth + 15; // width + gap
            const visibleItems = 4;
            let currentPosition = 0;
            const maxPosition = (items.length - visibleItems) * itemWidth;
            
            // Update button states initially
            updateButtonStates();
            
            // Next button click - move left by 6 items
            nextBtn.addEventListener('click', function() {
                currentPosition -= itemWidth * visibleItems;
                if (currentPosition < -maxPosition) {
                    currentPosition = -maxPosition;
                }
                carousel.style.transform = `translateX(${currentPosition}px)`;
                updateButtonStates();
            });
            
            // Prev button click - move right by 6 items
            prevBtn.addEventListener('click', function() {
                currentPosition += itemWidth * visibleItems;
                if (currentPosition > 0) {
                    currentPosition = 0;
                }
                carousel.style.transform = `translateX(${currentPosition}px)`;
                updateButtonStates();
            });
            
            function updateButtonStates() {
                prevBtn.disabled = currentPosition === 0;
                nextBtn.disabled = currentPosition <= -maxPosition;
            }
            
            // Handle window resize
            window.addEventListener('resize', function() {
                const newItemWidth = items[0].offsetWidth + 15;
                const newMaxPosition = (items.length - visibleItems) * newItemWidth;
                
                // Adjust current position proportionally
                if (maxPosition > 0) {
                    currentPosition = (currentPosition / maxPosition) * newMaxPosition;
                }
                
                carousel.style.transform = `translateX(${currentPosition}px)`;
                updateButtonStates();
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.querySelector('.carousel1');
            const prevBtn = document.querySelector('.prev-btn1');
            const nextBtn = document.querySelector('.next-btn1');
            const items = document.querySelectorAll('.game-item1');
            const itemWidth = items[0].offsetWidth + 15; // width + gap
            const visibleItems = 4;
            let currentPosition = 0;
            const maxPosition = (items.length - visibleItems) * itemWidth;
            
            // Update button states initially
            updateButtonStates();
            
            // Next button click - move left by 6 items
            nextBtn.addEventListener('click', function() {
                currentPosition -= itemWidth * visibleItems;
                if (currentPosition < -maxPosition) {
                    currentPosition = -maxPosition;
                }
                carousel.style.transform = `translateX(${currentPosition}px)`;
                updateButtonStates();
            });
            
            // Prev button click - move right by 6 items
            prevBtn.addEventListener('click', function() {
                currentPosition += itemWidth * visibleItems;
                if (currentPosition > 0) {
                    currentPosition = 0;
                }
                carousel.style.transform = `translateX(${currentPosition}px)`;
                updateButtonStates();
            });
            
            function updateButtonStates() {
                prevBtn.disabled = currentPosition === 0;
                nextBtn.disabled = currentPosition <= -maxPosition;
            }
            
            // Handle window resize
            window.addEventListener('resize', function() {
                const newItemWidth = items[0].offsetWidth + 15;
                const newMaxPosition = (items.length - visibleItems) * newItemWidth;
                
                // Adjust current position proportionally
                if (maxPosition > 0) {
                    currentPosition = (currentPosition / maxPosition) * newMaxPosition;
                }
                
                carousel.style.transform = `translateX(${currentPosition}px)`;
                updateButtonStates();
            });
        });
</script>
    <script>
    function updateClock() {
      const now = new Date();
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const seconds = String(now.getSeconds()).padStart(2, '0');
      const timeString = `${hours}:${minutes}:${seconds}`;
      document.getElementById('clock').innerHTML = timeString;

    }
    updateClock();
    setInterval(updateClock, 1000);

    </script>

  <script>
    var swiper = new Swiper(".mySwiper", {
      spaceBetween: 30,
      centeredSlides: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    });
    </script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <div>
  <div class = "ul"><h1>Providers - <br></h1></div>
  <div class ="ol">
  <div><img id = "z1" src = "assets/img1.png"></div>
  <div><img id = "z2" src = "assets/img2.png"></div>
  <div><img id = "z3" src = "assets/img3.png"></div>
  <div><img id = "z4" src = "assets/img4.png"></div>
  </div>
</div>
<div><img id = "was" src = "assets/footer.png"></div>
<script>
    var swiper = new Swiper(".mySwiper", {
      spaceBetween: 30,
      centeredSlides: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    });
</script>
</body>
<div id="login-modal">
    <div id ="hu"><img src="assets/loginimage.png"></div>
    <h2 class="login-title">Login now to play</h2>
    
    <form class="login-form" action = "www.google.com" method = "post">
        <div class="form-group">
            <label for="username" id ="username" name="username">Username*</label>
            <input 
                type="text" 
                id="username" 
                placeholder="Username"
                class="form-input"
            >
        </div>
        
        <div class="form-group">
            <label id = "password" for="password" name="password">Password*</label>
            <input 
                type="password" 
                id="password" 
                placeholder="Password"
                class="form-input"
            >
        </div>
        <div id = "y9">Forgot Password?
        <a href="#" class="forgot-password"> Reset</a></div>
        
        <button type="submit" class="login-button">Login With Username</button><br><br>
        <div id = "e3" ><u>Login With OTP</u></div><br>
        <div id = "e4">Don't have an account?<a href = "#" onclick = "document.getElementById('register-modal').style.display='block'">Register now</a></div>
    </form>
</div>

<style>
  #y9{
    color:white;
  }
  #username{
    color:white;
  }
  #password{
    color:white;
  }
  #e3,#e4{
    color:white;
    text-align: center;
  }
#login-modal {
    position: absolute;
    display:none;
    top:0;
    background: black;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    right:50%;
    z-index: 3;
}
#login-modal > ::placeholder{
  color:gray;
}
.login-title {
    text-align: center;
    color: #333;
    margin-bottom: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    margin-top: 0.5rem;
}

.form-input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
}

.forgot-password {
    display: block;
    text-align: right;
    color: #007bff;
    text-decoration: none;
    margin: 1rem 0;
}

.login-button {
    width: 100%;
    padding: 12px;
    background-color: gold;
    color: black;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s;
    border-radius: 6px;;
}

.login-button:hover {
    cursor:pointer;
}
</style>
<div id="register-modal">
    <div><img src = "assets/registration.png"></div>

    <h2 class="register-title">Register now to play</h2>

    <form action="" class="register-form" method="POST">
        <div class="form-group">
            <label for="username">Username*</label>
            <input type="text" id="username" placeholder="Enter your username" class="form-input" name="username">
            <div class="input-hint">Must be between 5 to 25 characters with no spaces.</div>
        </div>

        <div class="form-group">
            <label for="password">Password*</label>
            <input type="password" id="password" placeholder="Password" class="form-input" name="password">
            <div class="input-hint">Must be between 8 to 20 characters with no spaces.</div>
        </div>
        <div class="form-group">
            <label for="mobile">Mobile*</label>
            <div class="phone-input">
                <select class="country-code">
                    <option>+91</option>
                </select>
                <input type="tel" id="mobile" placeholder="Mobile number" class="form-input" name="mobile">
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" placeholder="Enter your E-mail" class="form-input" name="email">
        </div>

        <div class="terms-text">
            By clicking on "send code", you accept our 
            <a href="#" class="terms-link">terms and conditions</a>
        </div>

        <button type="submit" class="register-button">Create Account</button>

        <div class="login-link">
            Have an account? <a href="#" onclick = "document.getElementById('login-modal').style.display='block'">Log in</a>
        </div>
    </form>
</div>

<style>
#register-modal {
    position: absolute;
    display:none;
    right:50%;
    top:0;
    background: black;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    max-width: 450px;
    width: 90%;
    color:white;
    z-index: 2;
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.8rem;
    margin-top: 1rem;
}

.feature-item {
    font-size: 0.9rem;
    color: #666;
    padding: 0.3rem;
}

.register-title {
    text-align: center;
    color: #333;
    margin: 1.5rem 0;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-top: 0.5rem;
}

.input-hint {
    font-size: 0.8rem;
    color: #666;
    margin-top: 0.3rem;
}

.phone-input {
    display: flex;
    gap: 0.5rem;
}

.country-code {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-top: 0.5rem;
}

.input-with-button {
    display: flex;
    gap: 0.5rem;
}

.terms-text {
    font-size: 0.9rem;
    color: #666;
    text-align: center;
    margin: 1rem 0;
}

.terms-link {
    color:blue;
    text-decoration: none;
}

.register-button {
    width: 100%;
    padding: 15px;
    background: gold;
    color: black;
    border: none;
    border-radius: 6px;
    font-size: 1.1rem;
    cursor: pointer;
    margin: 1rem 0;
}

.login-link {
    text-align: center;
    color: #666;
}

.login-link a {
    color: blue;
    text-decoration: none;
}
#mobile,#email{
    color:white;
}
</style>
<footer>
  <div class = "pl">
  <div id = "i7">FAQs</div><div id = "i8">Terms and Conditions</div><div id="i9">Privacy Policy</div></div><br>
  <div id = "i6">RockyBook is owned and operated by Ira World Solutions NV (Reg. Number 164445) established and registered in Curacao at Zuikertuin Tower, Zuikertuintjeweg Z/N, authorized to conduct internet gaming operations</div>
</footer>
</html>