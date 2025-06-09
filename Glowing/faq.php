<?php
    include 'header.php';
   
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/YOUR_FA_KIT.js" crossorigin="anonymous"></script>
</head>
<style>

/* Sign In Section */
.sign-in-section {
    background: white;
    padding: 1.5rem;
    border-radius: 0.75rem;
    border: 1px solid rgb(229, 231, 235);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    margin-bottom: 3rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    animation: fadeIn 0.5s ease-out;
}

.sign-in-content {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.icon-circle {
    width: 3rem;
    height: 3rem;
    background: rgb(249, 250, 251);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-circle i {
    color: rgb(156, 163, 175);
    font-size: 1.5rem;
}

.sign-in-text h2 {
    font-size: 1.25rem;
    font-weight: 600;
    color: rgb(31, 41, 55);
    margin-bottom: 0.25rem;
}

.sign-in-text p {
    color: rgb(107, 114, 128);
}

.sign-in-button {
    background: black;
    color: white;
    border: none;
    padding: 0.75rem 2rem;
    border-radius: 0.375rem;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
}

.sign-in-button:hover {
    background: #333;
}

/* Topics Section */
.topics-section {
    margin-bottom: 3rem;
}

.topics-section h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 2rem;
}

.topics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.faq-card {
    background: white;
    padding: 2rem;
    border-radius: 0.75rem;
    border: 1px solid rgb(229, 231, 235);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    cursor: pointer;
    transition: all 0.2s;
}

.icon-wrapper i {
    color: rgb(75, 85, 99);
    font-size: 1.5rem;
}

.faq-card h3 {
    font-size: 14px;
    font-weight: 650;
    color: rgb(55, 65, 81);
    text-align: center;
}

/* Chat Support Section */
.help-section h2 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 2rem;
}

.chat-support {
    background: white;
    padding: 12px;
    border-radius: 0.75rem;
    border: 1px solid rgb(229, 231, 235);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    gap: 1rem;
    cursor: pointer;
    transition: all 0.2s;
}

.chat-support:hover {
    transform: scale(1.02);
    border-color: rgb(252, 231, 243);
}

.chat-text h3 {
    font-size: 14px;
    font-weight: 600;
    color: rgb(31, 41, 55);
    margin-bottom: 0.25rem;
}

.chat-text p {
    color: rgb(107, 114, 128);
}

.arrow-icon {
    margin-left: auto;
    color: rgb(156, 163, 175);
    transition: transform 0.3s;
}

</style>
<body>

    <div class="container">
        <!-- Sign In Section -->
        <?php if(!isset($_SESSION['user_id'])){?>
        <div class="sign-in-section mt-5">
            <div class="sign-in-content">
                <div class="icon-circle">
                    <i class="fas fa-user"></i>
                </div>
                <div class="sign-in-text">
                    <h2 style="font-size:17px">Getting help is easy</h2>
                    <p style="font-size:14px">Sign in to get help to answer your question</p>
                </div>
            </div>
            <a class="sign-in-button" href="login.php" style="color:white">Sign in</a>
        </div>
        <?php }?>

        <!-- Browse Topics Section -->
        <section class="topics-section mt-4">
            <h2 style="font-size:18px">Browse Topics</h2>
            <div class="topics-grid" style="font-size:15px">
			
                <a href="faq_cat.php?search=order">
                    <div class="faq-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3>Order Related</h3>
                    </div>
                </a>
                
                <a href="faq_cat.php?search=shopping">
                    <div class="faq-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h3>Shopping</h3>
                    </div>
                </a>
                
                <a href="faq_cat.php?search=account">    
                    <div class="faq-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3>Account</h3>
                    </div>
                </a>
                
                <a href="faq_cat.php?search=payment">
                    <div class="faq-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h3>Payments</h3>
                    </div>
                </a>    

                <a href="faq_cat.php?search=sell with us">
                    <div class="faq-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-store"></i>
                        </div>
                        <h3>Sell With Us</h3>
                    </div>
                </a>
                
                <a href="faq_cat.php?search=other">
                    <div class="faq-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-file"></i>
                        </div>
                        <h3>Others</h3>
                    </div>
                </a>
                
            </div>
        </section>

        <!-- 
        <section class="help-section">
            <h2 style="font-size:18px">Need more help?</h2>
            <div class="chat-support">
                <div class="icon-circle">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="chat-text">
                    <h3 style="font-size:16px">Chat with us</h3>
                    <p style="font-size:14px">Get instant query assistance</p>
                </div>
                <div class="arrow-icon">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>
        </section>-->

    </div>

    <br><br>

</body>
</html>

<?php
    include 'footer.php';
?>
