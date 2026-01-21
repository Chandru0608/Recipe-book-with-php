<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width", initial-scale=1.0>
    <title>Recipe book</title>
    <link rel="stylesheet" href="Styles.css">
    <script src="https://kit.fontawesome.com/fbd464c484.js" crossorigin="anonymous"></script>
    <script src="Javascript.js"></script>
</head>
<body>
    <!---------------header---------------->
    <section class="header">
        <nav>
            <a href="Home.html"><img src="Images/Logo.png"></a>
            <h1><b>Nalapaka Recipe</b></h1>
        </nav>
        <div class="menu-icon" onclick="toggleMenu()">&#9776;</div>
        <div class="nav-links">
            <span class="close-btn" onclick="toggleMenu()"><i class="fa-solid fa-xmark"></i></span>
            <ul>
                <li><div class="button"><a href="Home.html"><b>HOME</b></a></div></li>
                <li><div class="button"><a href="Home.html"><b>ADD</b></a></div></li>
                <li><div class="button"><a href="Contact.html"><b>CONTACT</b></a></div></li>
            </ul>
        </div>
    </section>

    <!---------------map---------------->
    <section class="map">
        <div class="loc">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d242.98813649881833!2d77.52782389356176!3d12.983989316791023!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae3dcf77e87c1f%3A0x4e04caf1a92a8fdb!2s2nd%20Main%20Rd%2C%20Marenahalli%2C%20Stage%202%2C%20Vijayanagar%2C%20Bengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1742572357341!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    <!---------------feedback---------------->
    <section class="feedback-section">
        <h1>Feedback</h1>
        <div class="feedback">
        <div class="feedback-form">
                <form name="add-form" action="contactform.php" method="post">
                    <h3>Name :- </h3>
                    <input type="text" id="user-name" required name="username" placeholder="ex:- Karthik"><br><br><br>
                    <h3>Email ID :- </h3>
                    <input type="email" id="email" required name="email" placeholder="ex:- xyz@gmail.com"><br><br><br>
                    <h3>Suggestion :- </h3>
                    <textarea id="suggest" required name="suggest" rows="5" cols="52"></textarea>

                    <div class="submit-btn">
                        <input type="submit" id="submit-btn" value="Submit">
                    </div>

                    <div class="messagebox">
                        <p id="message"  class="<?php echo isset($_GET['status']) ? $_GET['status'] : ''; ?>">
                            <?php
                                if (isset($_GET['msg'])) {
                                    echo $_GET['msg'];
                                }
                            ?>
                        </p>
                    </div>

                </form>
            </div>
        </div>
        
    </section>
    

    <!---------------contact---------------->
    <section class="contactus-section">
        <h1>Contact</h1>
        <div class="contactus">
            <div class="row">
                <div class="contactus-col">
                    <div class="icon-house">
                    <i class="fa fa-house"></i>
                    <span>
                        <h5>#160, 2nd main road</h5>
                        <p>Siddeshwaranagar, Marenahalli, Vijayanagar, Bengaluru-560040</p>
                    </span>
                    </div>
                    <div class="icon-phone">
                    <i class="fa fa-phone"></i>
                    <span>
                        <h5>1234567890<br></h5>
                        <p>9876543210</p>
                    </span>
                    </div>
                    <div class="icon-email">
                    <i class="fa fa-envelope"></i>
                    <span>
                        <h5>nalapakarecipes@gmail.com</h5>
                    </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <!---------------footer---------------->
     <section class="footer-section">
        <div class="footer">
            <h4><b>Contact Us</b></h4>
            <p>Nalapaka Recipes<br>1234567890</p>
            <div class="icons">
                <a href="#" <i class="fa-brands fa-facebook"></i></a>
                <a href="#"<i class="fa-brands fa-instagram"></i></a>
                <a href="#"<i class="fa-brands fa-twitter"></i></a>
                <a href="Contact.html"<i class="fa-brands fa-whatsapp"></i></a>
            </div>
            <p>&copy; 2024 Nalapaka Recipe</p>
        </div>
    </section>
</body>
</html>