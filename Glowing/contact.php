<?php
	include 'header.php';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/lucide@latest"></script>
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
    background: darkblack;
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
    position: relative;
}

.faq-card[data-badge]::before {
    content: attr(data-badge);
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgb(236, 72, 153);
    color: white;
    width: 1.25rem;
    height: 1.25rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
}

.icon-wrapper {
    color: rgb(75, 85, 99);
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

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 1rem;
    }

    .sign-in-section {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }

    .sign-in-content {
        flex-direction: column;
    }

    .topics-grid {
        grid-template-columns: 1fr;
    }
}
/* FAQ Section */
.faq-section {
    margin-bottom: 16px;
}

.faq-section h2 {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 2rem;
    color: rgb(17, 24, 39);
}

.faq-category {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.faq-item {
    background: white;
    border: 1px solid rgb(229, 231, 235);
    border-radius: 0.75rem;
    overflow: hidden;
}

.faq-header {
    padding: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    transition: background-color 0.2s;
}


.faq-header h3 {
    font-size: 14px;
    font-weight: 500;
    color: rgb(31, 41, 55);
}

.faq-header i {
    color: rgb(156, 163, 175);
    transition: transform 0.3s ease;
}

.faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
    background-color: rgb(249, 250, 251);
    padding: 0 1.25rem;
}

.faq-item.active .faq-content {
    padding: 1.25rem;
    border-top: 1px solid rgb(229, 231, 235);
}

.faq-content p {
    color: rgb(107, 114, 128);
    line-height: 1.6;
}

</style>
<body>
    <div class="container">
        <!-- Sign In Section -->
        <div class="sign-in-section mt-5">
            <div class="sign-in-content">
                <div class="icon-circle">
                    <i data-lucide="user"></i>
                </div>
                <div class="sign-in-text">
                    <h2 style="font-size:17px">Getting help is easy</h2>
                    <p style="font-size:14px">Sign in to get help to answer your question</p>
                </div>
            </div>
            <a class="sign-in-button" href="login.php" style="color:white">Sign in</a>
        </div>

        <!-- Browse Topics Section -->
        <section class="topics-section">
            <h2 style="font-size:18px">Browse Topics</h2>
            <div class="topics-grid" style="font-size:15px">
			
                <a href="faq_cat.php?search=order">
					<div class="faq-card">
						<div class="icon-wrapper">
							<i data-lucide="shopping-cart"></i>
						</div>
						<h3>Order Related</h3>
					</div>
				</a>
				
				<a href="faq_cat.php?search=shopping">
					<div class="faq-card">
						<div class="icon-wrapper">
							<i data-lucide="shopping-bag"></i>
						</div>
						<h3>Shopping</h3>
					</div>
				</a>
				
				<a href="faq_cat.php?search=account">	
					<div class="faq-card">
						<div class="icon-wrapper">
							<i data-lucide="user"></i>
						</div>
						<h3>Account</h3>
					</div>
				</a>
				
				<a href="faq_cat.php?search=payment">
					<div class="faq-card">
						<div class="icon-wrapper">
							<i data-lucide="credit-card"></i>
						</div>
						<h3>Payments</h3>
					</div>
				</a>	

				<a href="faq_cat.php?search=sell with us">
					<div class="faq-card">
						<div class="icon-wrapper">
							<i data-lucide="shopping-bag"></i>
						</div>
						<h3>Sell With Us</h3>
					</div>
				</a>
				
				<a href="faq_cat.php?search=other">
					<div class="faq-card">
						<div class="icon-wrapper">
							<i data-lucide="file"></i>
						</div>
						<h3>Others</h3>
					</div>
				</a>
				
            </div>
        </section>

        <!-- Chat Support Section -->
        <section class="help-section" >
            <h2 style="font-size:18px">Need more help?</h2>
            <div class="chat-support">
                <div class="icon-circle">
                    <i data-lucide="message-square"></i>
                </div>
                <div class="chat-text">
                    <h3 style="font-size:16px">Chat with us</h3>
                    <p style="font-size:14px">Get instant query assistance</p>
                </div>
                <div class="arrow-icon">
                    <i data-lucide="chevron-right"></i>
                </div>
            </div>
        </section>
		  

        <!-- Chat Support Section -->
        
    </div>
	
<br><br>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Handle FAQ dropdowns
        document.querySelectorAll('.faq-header').forEach(header => {
            header.addEventListener('click', () => {
                const item = header.parentElement;
                const content = header.nextElementSibling;
                const icon = header.querySelector('[data-lucide="chevron-down"]');
                
                // Close other open items
                document.querySelectorAll('.faq-item').forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('.faq-content').style.maxHeight = null;
                        otherItem.querySelector('[data-lucide="chevron-down"]').style.transform = 'rotate(0deg)';
                    }
                });

                // Toggle current item
                item.classList.toggle('active');
                if (item.classList.contains('active')) {
                    content.style.maxHeight = content.scrollHeight + "px";
                    icon.style.transform = 'rotate(180deg)';
                } else {
                    content.style.maxHeight = null;
                    icon.style.transform = 'rotate(0deg)';
                }
            });
        });

        // Animate arrow icon
        const arrowIcon = document.querySelector('.arrow-icon');
        function animateArrow() {
            arrowIcon.style.transform = 'translateX(5px)';
            setTimeout(() => {
                arrowIcon.style.transform = 'translateX(0)';
            }, 500);
        }
        setInterval(animateArrow, 1000);
    </script>
</body>
</html>

<?php
	include 'footer.php';
?>