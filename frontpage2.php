<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signup.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Increment IT Department Outsourcing</title>
    <link rel="stylesheet" href="style_frontpage.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navigation">
                <ul>
                    <li style="margin-top: -2%;margin-left: -5%; margin-right: 5%">
                        <div id="increment">
                            <h1 style="font-size: 200%" class="incre">incre</h1>
                            <h1 style="font-size: 200%" class="ment">ment</h1>
                        </div>
                    </li>
                    <li><a href="#">Who we are</a></li>
                    <li><a href="#">Pricing</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Projects</a></li>
                    <li><a href="#">Startups</a></li>
                    <li><a href="SBT.php">Submit a Ticket</a></li>
                    <li class="oblong-link"><a href="#">Book A Meeting</a></li>
                    <li style="margin-right: -5%" class="oblong-link-pricing"><a href="emp_account.php">ACCOUNT</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main">
        <section class="hero">
            <div class="container">
                <h1 style="padding: 0px 490px; font-size:320%; margin-left: -46%;">Looking for Ways to Reduce IT Expenses?</h1>
                <div class="content-with-video">
                    <p style="text-align: justify;margin-top:0%; padding: 0px 533px; margin-left: -50%;font-size: 90%;font-family: sans-serif; color:rgb(61, 61, 61)">Discover our affordable Managed IT Solutions to streamline your expenses and optimize performance. You can save up to 80% of the cost by subscribing to our shared and highly skilled IT Personnel to manage your whole IT Department. We offer Tec...</p>
                    </div>
                <p style="margin-top: -1%; padding: 0px 500px; margin-left: -47%;font-size: 90%;font-family: sans-serif; color:rgb(61, 61, 61)">We are proud of our experience in IT Management and Software Development.</p>
                <nav class="navigation">
                <ul>
                <li style="margin-right:85%"class="oblong-link"><a href="#">Book A Meeting</a></li>
                </ul>
                
                </nav>
                <iframe style="margin-top: -1800px; padding-left: 600px;"width="560" height="315" src="https://www.youtube.com/embed/44eEEIL9SrE" frameborder="0" allowfullscreen></iframe>
            </div>
        </section>

        <section class="hero">
            <div class="container">
                <h1 style="margin-top: 10% ; font-size:320%; margin-left: 55%;">Stop being traditional, be wise!</h1>
                <div class="content-with-video">
                    <p style="text-align: justify;margin-top: 10%;margin-top:0%; margin-left: 55%;font-size: 90%;font-family: sans-serif; color:rgb(61, 61, 61)">It is very expensive to run your own IT Department which you need to pay from hiring, onboarding, trainings, expensive monthly salary, government benefits and a lot more. Worse if your candidate will just resign after months of working from your company.</p>
                </div>
                <p style="margin-top: -1%;  margin-left: 55%;font-size: 95%;font-family: sans-serif; color:rgb(61, 61, 61)">Subscribing to our shared IT Personnel will allow you to be flexible, no legal issues and have a stress free environment.</p>
                <nav class="navigation">
                    <ul>
                    <li style="margin-right: 27%"class="oblong-link"><a href="#">Book A Meeting</a></li>
                    </ul>
                </nav>
                <iframe style="margin-top: -1500px; ;" width="560" height="315" src="https://www.youtube.com/embed/3nIlMkGpwyQ" frameborder="0" allowfullscreen></iframe>
            </div>
        </section>

        <section class="hero">
            <div class="container">
                <h1 style="margin-top: 20%;padding: 5px 490px; font-size:320%; margin-left: -46%;">It's a simple process</h1>
                <div class="content-with-video">
                    <p style="margin-top:0%; padding: 30px 500px; margin-left: -47%;font-size: 120%;font-family: sans-serif; color:rgb(61, 61, 61)">You just need to subscribe from any of the ff: Technology Consultations, Technical Support, IT Managers or IT Executives.</p>
                </div>
                <nav class="navigation">
                    <ul>
                    <li style="margin-right:85%"class="oblong-link"><a href="#">Book A Meeting</a></li>
                    </ul>
                    </nav>
                <iframe style="margin-top: -1000px; padding-left: 600px;"width="560" height="315" src="https://www.youtube.com/embed/TMRdwoQJ9HI" frameborder="0" allowfullscreen></iframe>
            </div>
        </section>
       
    </main>
    <footer>
        
        <div class="footer-content">
            <nav class="navigation">
            
            <ul>
            <li style="text-align: left;margin-left: 5%"><div id="increment">
                <h1 style=" font-size: 200%"class="incre">incre</h1>
                <h1 style=" font-size: 200%"class="ment">ment</h1>
              </div>
                <br>
                <br>
                <br>
                <b style="font-size: 90%;font-family: sans-serif; color:rgb(61, 61, 61)">Contact Us</b>
                <p style="text-align: left;font-size: 90%;font-family: sans-serif; color:rgb(61, 61, 61)">dane@incrementtechnologies.com</p>
                <p style="text-align: left;font-size: 90%;font-family: sans-serif; color:rgb(61, 61, 61)">+63-909-210-8258</p>
            </li>
            <li style="text-align: left; margin-top: 0%;margin-right: 10%;color: rgb(61, 61, 61); font-size: 90%"><b>Follow Us</b>
                <br>
                <a href="https://www.facebook.com/incrementtechnologies">
                    <img src="img/OIP.jfif" width="23" height="23">
                </a>
                <a href="https://x.com/i/flow/login?redirect_after_login=%2FIncrementTech17">
                    <img src="img/OIP (1).jfif"width="20" height="20">
                </a>
                <a href="https://www.instagram.com/incrementtechph/">
                    <img src="img/OIP (2).jfif"width="20" height="20">
                </a>
                <a href="https://www.linkedin.com/company/incrementtechnologies ">
                    <img src="img/OIP (3).jfif"width="20" height="20">
                </a>
                <br>
                <br>
                <br>
                <b style="text-align: left; font-size: 90%; font-family: sans-serif; color:rgb(61, 61, 61)">Address</b>
                <br>
                <br>
                <p style="text-align: left; font-size: 90%;font-family: sans-serif; color:rgb(61, 61, 61)">The Company Cebu, 8th Floor, Mabuhay Tower Cebu IT Park, Jose</p>
                <p style="text-align: left; font-size: 90%;font-family: sans-serif; color:rgb(61, 61, 61)">Maria Del Mar St., Lahug, Cebu City, Cebu, Philippines 6000</p>
            </li>
            </ul>    
          
        </nav>
        </div>
      </footer>
      
</body>
</html>