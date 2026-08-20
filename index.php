<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VDC Dental Care</title>
    <link rel="icon" href="images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Open+Sans:300,400,600,700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        /* Custom Fonts for a more modern look */
        body, h1, h2, h3, h4, h5, h6 {
            font-family: "Roboto", sans-serif;
        }
        p, a, span, div {
            font-family: "Open Sans", sans-serif;
        }

        /* General Enhancements */
        body {
            background-color: #f8f8f8; /* Light background for a fresh feel */
        }
        .w3-content {
            max-width: 1200px; /* Slightly wider content area */
        }
        .w3-container {
            padding: 32px 16px; /* More generous padding */
        }
        .w3-section {
            padding: 48px 0; /* Increased section padding */
        }
        .w3-border-bottom {
            border-bottom: 2px solid #2196F3 !important; /* Thicker, more prominent border */
            display: inline-block; /* To make border only under text */
            padding-bottom: 8px !important;
            margin-bottom: 32px !important;
        }
        .w3-button {
            border-radius: 8px; /* Rounded buttons */
            transition: all 0.3s ease; /* Smooth transitions for hover effects */
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        .w3-button:hover {
            transform: translateY(-2px); /* Subtle lift on hover */
            box-shadow: 0 4px 8px rgba(0,0,0,0.2); /* More pronounced shadow on hover */
        }
        .w3-card-4 {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1); /* Softer, more modern shadow */
            border-radius: 12px; /* More rounded cards */
        }

        /* Navbar */
        .w3-top {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); /* Subtle shadow for the sticky header */
        }
        .w3-top .w3-bar {
            padding: 12px 24px; /* More padding for a spacious feel */
        }
        .w3-top .w3-bar-item.w3-xlarge {
            font-size: 28px !important; /* Larger logo text */
            font-weight: 700;
            color: #333;
        }
        .w3-top .w3-bar-item img {
            vertical-align: middle;
            margin-right: 10px;
            height: 40px; /* Larger logo */
            width: auto;
        }
        .w3-top .w3-bar-item.w3-button {
            font-size: 16px;
            font-weight: 500;
            color: #555;
            padding: 10px 18px;
        }
        .w3-top .w3-bar-item.w3-button:hover {
            color: #2196F3; /* Blue hover for links */
            background-color: transparent; /* No background change on hover */
        }
        .w3-sidebar {
            box-shadow: 4px 0 12px rgba(0,0,0,0.15);
        }

        /* Carousel Section */
        .carousel-container {
            position: relative;
            width: 100%;
            height: 70vh; /* Taller carousel */
            overflow: hidden;
            margin-top: 64px; /* Space for fixed navbar */
        }
        .mySlides {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensure images cover the area */
            display: none;
            position: absolute;
            top: 0;
            left: 0;
        }
        .carousel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.5) 100%); /* Subtle gradient overlay */
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }
        .carousel-text {
            font-size: 64px; /* Larger text */
            font-weight: 700;
            color: white;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7); /* Stronger shadow for readability */
            text-align: center;
            line-height: 1.2;
        }

        /* About Section */
        #about p {
            margin-bottom: 1.5em; /* More space between paragraphs */
            line-height: 1.8; /* Improved line height for readability */
            color: #444;
        }

        /* Modal Styling (Leadership & Support) */
        .w3-modal-content {
            width: 95%;
            max-width: 700px; /* Wider modals */
            border-radius: 12px;
            overflow: hidden;
            animation: animatezoom 0.6s; /* Keep W3.CSS animation */
        }
        .modal-header-image {
            width: 100%;
            height: 200px; /* Taller header image */
            object-fit: cover;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .modal-header-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.2) 100%); /* Gradient for text contrast */
            display: flex;
            align-items: flex-end;
            padding: 24px;
        }
        .modal-title {
            font-size: 32px; /* Larger modal title */
            font-weight: 700;
            color: white;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }
        .modal-description {
            color: #666;
            margin-bottom: 24px;
            font-size: 16px;
        }
        .contact-item, .leadership-item {
            display: flex;
            align-items: center;
            padding: 16px; /* More padding */
            margin-bottom: 12px; /* Space between items */
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08); /* Subtle shadow for each item */
            transition: all 0.2s ease;
        }
        .contact-item:hover, .leadership-item:hover {
            box-shadow: 0 4px 10px rgba(0,0,0,0.15); /* Lift on hover */
            transform: translateY(-2px);
        }
        .contact-item i, .leadership-item i {
            margin-right: 15px;
            color: #2196F3;
            font-size: 20px; /* Larger icons */
            min-width: 20px; /* Ensure consistent spacing */
        }
        .contact-item span, .leadership-item span {
            flex-grow: 1;
            font-weight: 500;
            color: #333;
        }
        .contact-item a, .leadership-item a {
            color: #2196F3;
            text-decoration: none;
            font-weight: 500;
            margin-left: 10px;
        }
        .contact-item a:hover, .leadership-item a:hover {
            text-decoration: underline;
        }

        /* Empanelled Section */
        .empanelled-logo-container {
            background-color: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 150px; /* Fixed height for consistency */
            transition: all 0.3s ease;
        }
        .empanelled-logo-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .empanelled-logo-container img {
            max-width: 100%;
            max-height: 100px; /* Control logo size within container */
            object-fit: contain;
        }

        /* Login Modal */
        #id01 .w3-modal-content {
            max-width: 450px; /* Slightly wider login modal */
            padding: 32px;
            text-align: center;
        }
        #id01 .w3-circle {
            width: 100px !important; /* Larger avatar */
            height: 100px;
            object-fit: cover;
            margin-bottom: 20px;
            border: 4px solid #eee; /* Subtle border */
        }
        #id01 .w3-input {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #ddd;
            margin-bottom: 16px;
        }
        #id01 .w3-input:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 2px rgba(33, 150, 243, 0.2);
        }
        #id01 .w3-button.w3-green {
            background-color: #4CAF50 !important;
            font-size: 18px;
            padding: 12px 24px;
            margin-top: 20px;
        }
        #id01 .w3-button.w3-red {
            background-color: #f44336 !important;
            font-size: 16px;
            padding: 10px 20px;
        }
        #id01 .w3-container.w3-border-top {
            border-top: 1px solid #eee !important;
            margin-top: 24px;
            padding-top: 24px;
        }
        #id01 .w3-check {
            margin-right: 8px;
        }

        /* Footer */
        footer {
            background-color: #222; /* Darker, more substantial footer */
            color: #ccc;
            padding: 32px 16px;
            font-size: 14px;
            line-height: 1.6;
        }
        footer a {
            color: #64B5F6; /* Lighter blue for links */
            text-decoration: none;
            font-weight: 500;
        }
        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive adjustments */
        @media (max-width: 600px) {
            .w3-top .w3-bar-item.w3-xlarge {
                font-size: 24px !important;
            }
            .carousel-text {
                font-size: 48px;
            }
            .w3-modal-content {
                width: 98%;
            }
            .contact-item, .leadership-item {
                flex-direction: column;
                align-items: flex-start;
                text-align: left;
            }
            .contact-item i, .leadership-item i {
                margin-bottom: 8px;
            }
            .contact-item a, .leadership-item a {
                margin-left: 0;
                margin-top: 8px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar (sit on top) -->
    <div class="w3-top w3-white">
        <div  id="myNavbar">
            <a href="#home" class="w3-bar-item w3-button w3-xlarge">
                <img class="w3-image w3-white" src="images/logo.png" alt="VDC Logo"> Vishnu Danta Care
            </a>
            <!-- Right-sided navbar links -->
            <div class="w3-right w3-hide-small w3-large">
                <a href="#services" class="w3-bar-item w3-button">Services</a>
                <a href="#about" class="w3-bar-item w3-button">About</a>
                <a href="#contact" class="w3-bar-item w3-button">Contact</a>
                <a class="w3-bar-item w3-button" onclick="document.getElementById('id01').style.display='block'">Login</a>
            </div>
            <!-- Hide right-floated links on small screens and replace them with a menu icon -->
            <a href="javascript:void(0)" class="w3-bar-item w3-button w3-right w3-hide-large w3-hide-medium" onclick="w3_open()">
                <i class="fa fa-bars"></i>
            </a>
        </div>
    </div>

    <!-- Sidebar on small screens when clicking the menu icon -->
    <nav class="w3-sidebar w3-bar-block w3-black w3-card w3-animate-left w3-hide-medium w3-hide-large" style="display:none;z-index:5;" id="mySidebar">
        <a href="javascript:void(0)" onclick="w3_close()" class="w3-bar-item w3-button w3-large w3-padding-16">Close &times;</a>
        <a href="#services" onclick="w3_close()" class="w3-bar-item w3-button">SERVICES</a>
        <a href="#about" onclick="w3_close()" class="w3-bar-item w3-button">ABOUT</a>
        <a href="#contact" onclick="w3_close()" class="w3-bar-item w3-button">CONTACT</a>
        <a onclick="document.getElementById('id01').style.display='block'; w3_close();" class="w3-bar-item w3-button">LOGIN</a>
    </nav>

    <!-- Header / Carousel Section -->
    <div class="carousel-container" id="home">
        <img class="mySlides w3-animate-opacity" src="images/img1.jpg" alt="Dental Clinic Image 1">
        <img class="mySlides w3-animate-opacity" src="images/img2.jpg" alt="Dental Clinic Image 2">
        <img class="mySlides w3-animate-opacity" src="images/img3.jpg" alt="Dental Clinic Image 3">
        <img class="mySlides w3-animate-opacity" src="images/img4.jpg" alt="Dental Clinic Image 4">
        <div class="carousel-overlay">
            <span class="carousel-text">Vishnu Danta Care<br>Your Smile, Our Priority</span>
        </div>
    </div>

    <!-- Page content -->
    <div class="w3-content w3-padding w3-container w3-center">

        <!-- About Section -->
        <div class="w3-container w3-section w3-padding-16" id="about">
            <h3 class="w3-center w3-border-bottom w3-border-light-grey w3-padding-16">About Us</h3>
            <p align='left'>Vishnu Danta Care began as an outreach initiative of the Vishnu Dental College, with an unwavering commitment for providing dental care at all three levels: Primary, Secondary, and Tertiary. The dental school’s state-of-the-art Teaching Hospital serves as the cornerstone, complemented by a robust portfolio of primary care programs aimed at promoting oral health awareness among rural population. These primary care programs address the immediate dental needs of rural patients and refer them to the Tertiary Care Centre for comprehensive and complex treatments. However, significant number of patients do not follow through with these referrals due to various barriers, including distance, travel expenses, potential loss of daily wages, reliance on family members for transportation, and social inhibitions. </p>
            <p align='left'>To bridge this gap, the dental school launched Rural Satellite Clinics with the objective of making affordable, quality dental care accessible to rural population. This happened to be the genesis of our initiative.</p>
            <p align='left'>The magnitude of the problem is underscored by World Health Organization (WHO, 2020) report, which revealed that 95% of adults in India have dental caries, over 50% have periodontal disease, and oral cancer is the 13th most common cancer worldwide. With over 350,000 registered dental surgeons in India, translating to 2 dentists per 10,000 people, and the majority opting to practice in urban areas leaving rural regions are severely underserved. The common risk factors and public health issues associated with oral diseases represent a significant burden not only in India but globally. Contributing risk factors include tobacco and alcohol use, lack of access to dental care, prevalence of quackery, poor oral hygiene practices, and the age and education levels of the rural population. This made the initiative very timely both in terms of relevance and need.</p>
            <p align='left'>Initially, the initiative was driven by a small team of dentists and eventually key processes evolved. We explored the best practices like Aravind Eye Care System, Madurai and LV Prasad Eye Institute to understand the critical success factors and learnings in their pyrammidal care model. We collaborated with Aravind Eye Care, visited their site(s) for deeper operational-level insights. Twinning this wisdom with the unique domain specific dynamics of dentistry, Vishnu Danta Care evolved into a robust secondary care solution connecting the missing link between Vishnu Dental Hospital (Tertiary Care) and their Primary Care level initiatives.</p>
            <p align='left'>Over the past decade, the model is rigorously tested for its operational viability, serving about 60,000 patients and performing over 120,000 treatment procedures every year, formed into a separate entity <b>Vishnu Danta Care</b>.</p>
            <p align='left'>Today, Vishnu Danta Care, a sustainable social enterprise is a scalable model aiming to reach the milestone of 100 rural clinics over the next 10 years, thereby emerging as a significant player in improving access to affordable quality dental care in Rural India.</p>
        </div>

        <!-- Leadership Section -->
        <div class="w3-container w3-padding-64 w3-center w3-light-grey">
            <h2 class="w3-center w3-margin-bottom w3-border-bottom w3-border-light-grey w3-padding-16">Know Your Leadership</h2>
            <button onclick="document.getElementById('leadershipModal').style.display='block'" class="w3-button w3-blue w3-round-large w3-padding-large">
                View Leadership
            </button>
        </div>

        <!-- Leadership Modal -->
        <div id="leadershipModal" class="w3-modal">
            <div class="w3-modal-content w3-card-4 w3-animate-zoom">
                <div class="w3-container w3-center" style="position:relative;">
                    <span onclick="document.getElementById('leadershipModal').style.display='none'"
                    class="w3-button w3-xlarge w3-transparent w3-display-topright">&times;</span>
                    <img src="images/logo.jpg" alt="Leadership Team" class="modal-header-image">
                    <div class="modal-header-overlay">
                        <h3 class="modal-title">Our Leadership</h3>
                    </div>
                </div>
                <div class="w3-container modal-content-padding">
                    <p class="modal-description">Meet the dedicated individuals guiding our vision.</p>
                    <div class="w3-row-padding w3-margin-bottom">
                        <div class="w3-col l6 m6 s12">
                            <div class="leadership-item">
                                <i class="fa fa-user"></i>
                                <span><b>Chairman:</b> Shri Vishnu Raju</span>
                                <a href="https://www.vishnuraju.com" target="_blank" rel="noopener noreferrer">Website Link</a>
                            </div>
                        </div>
                        <div class="w3-col l6 m6 s12">
                            <div class="leadership-item">
                                <i class="fa fa-user"></i>
                                <span><b>Vice Chairman:</b> Shri Ravichandran</span>
                            </div>
                        </div>
                        <div class="w3-col l6 m6 s12">
                            <div class="leadership-item">
                                <i class="fa fa-user"></i>
                                <span><b>Director:</b> Dr. Anand Raju</span>
                            </div>
                        </div>
                        <div class="w3-col l6 m6 s12">
                            <div class="leadership-item">
                                <i class="fa fa-user"></i>
                                <span><b>CEO:</b> Dr. Vinay Chandrappa</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Support Section -->
        <div class="w3-container w3-padding-64 w3-center w3-white">
            <h2 class="w3-center w3-margin-bottom w3-border-bottom w3-border-light-grey w3-padding-16">Call for Support</h2>
            <button onclick="document.getElementById('supportModal').style.display='block'" class="w3-button w3-green w3-round-large w3-padding-large">
                Get Support Contacts
            </button>
        </div>

        <!-- Support Modal -->
        <div id="supportModal" class="w3-modal">
            <div class="w3-modal-content w3-card-4 w3-animate-zoom">
                <div class="w3-container w3-center" style="position:relative;">
                    <span onclick="document.getElementById('supportModal').style.display='none'"
                    class="w3-button w3-xlarge w3-transparent w3-display-topright">&times;</span>
                    <img src="mages/logo.jpg" alt="Support Team" class="modal-header-image">
                    <div class="modal-header-overlay">
                        <h3 class="modal-title">Support Contacts</h3>
                    </div>
                </div>
                <div class="w3-container modal-content-padding">
                    <p class="modal-description">Reach out to the right person for your needs.</p>
                    <div class="w3-row-padding w3-margin-bottom">
                        <div class="w3-col l6 m6 s12">
                            <div class="contact-item">
                                <i class="fa fa-phone"></i>
                                <span>Dental Chair Technician: Mr Subramanyam</span>
                                <a href="tel:9032488838">9032488838</a>
                            </div>
                        </div>
                        <div class="w3-col l6 m6 s12">
                            <div class="contact-item">
                                <i class="fa fa-phone"></i>
                                <span>Indent/ Consumables: Mr Raghava Raju</span>
                                <a href="tel:8639410734">8639410734</a>
                            </div>
                        </div>
                        <div class="w3-col l6 m6 s12">
                            <div class="contact-item">
                                <i class="fa fa-phone"></i>
                                <span>Vaidhyo, RVG, PC: Mr Bharat</span>
                                <a href="tel:9133764718">9133764718</a>
                            </div>
                        </div>
                        <div class="w3-col l6 m6 s12">
                            <div class="contact-item">
                                <i class="fa fa-phone"></i>
                                <span>Consultant Needs, Concession Requests: Dr Ramesh</span>
                                <a href="tel:9949430131">9949430131</a>
                            </div>
                        </div>
                        <div class="w3-col l6 m6 s12">
                            <div class="contact-item">
                                <i class="fa fa-phone"></i>
                                <span>Specialist Opinions: Dr Ananya</span>
                                <a href="tel:8978557468">8978557468</a>
                            </div>
                        </div>
                        <div class="w3-col l6 m6 s12">
                            <div class="contact-item">
                                <i class="fa fa-phone"></i>
                                <span>Issues/ Crisis: Ms Aruna</span>
                                <a href="tel:8897347947">8897347947</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <!-- Contact Section -->
        <div class="w3-container w3-section w3-padding-64 w3-white" id="contact">
            <h3 class="w3-center w3-border-bottom w3-border-light-grey w3-padding-16">Contact Us</h3>
            <div class="w3-row-padding w3-margin-top w3-center">
                <div class="w3-col l4 m4 s12 w3-margin-bottom">
                    <i class="fa fa-map-marker w3-xxlarge w3-text-blue w3-margin-bottom"></i>
                    <p>Vishnu Danta Care <br>Vishnu Green Meadows, Kovvada, Bhimavaram <br>West Godavari, Andhra Pradesh – 534202 <br>India</p>
                </div>
                <div class="w3-col l4 m4 s12 w3-margin-bottom">
                    <i class="fa fa-phone w3-xxlarge w3-text-blue w3-margin-bottom"></i>
                    <p>Cell: <a href="tel:+919849859621" class="w3-text-blue w3-hover-text-dark-grey">+91 9849859621</a></p>
                </div>
                <div class="w3-col l4 m4 s12 w3-margin-bottom">
                    <i class="fa fa-envelope w3-xxlarge w3-text-blue w3-margin-bottom"></i>
                    <p>Email: <a href="mailto:vishnudantacare@gmail.com" class="w3-text-blue w3-hover-text-dark-grey">vishnudantacare@gmail.com</a></p>
                </div>
            </div>
        </div>

    </div><!-- End page content -->

    
    
    <div id="id01" class="w3-modal">
        <div class="w3-modal-content w3-card-4 w3-animate-zoom w3-round-xlarge" style="max-width:400px; max-height:500px">
          <div class="w3-center">
            <span onclick="document.getElementById('id01').style.display='none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
            <img src="images/logo.jpg" alt="Avatar" style="width:30%" class="w3-circle w3-margin-top">
                <form class="" action="login.php" method="post">
                  
                    <label><b>Username</b></label>
                    <input class="w3-input w3-border w3-margin-bottom" type="text" placeholder="Enter Username" name="loginEmail" required>
                    <label><b>Password</b></label>
                    <input class="w3-input w3-border" type="password" placeholder="Enter Password" name="pwd" required>
                    <button class="w3-button w3-block w3-green w3-section w3-padding w3-round-xlarge" type="submit">Login</button>
                    <input class="w3-check w3-margin-top" type="checkbox" checked="checked"> Remember me
                 
                 
                </form>
            </div>
        </div>    
    </div>

    <!-- Footer -->
    <footer class="w3-center w3-dark-grey w3-padding-32">
        <p class="w3-text-light-grey">Powered by <a href="#" title="VDC" target="_blank" class="w3-hover-text-blue">Vishnu Danta Care LLP</a></p>
        <p class="w3-text-light-grey">Developed & Maintained By: BVRITH, Contact:9989803310 &copy; 2025</p>
    </footer>

    <script>
        // Carousel Script
        var myIndex = 0;
        carousel();

        function carousel() {
            var i;
            var x = document.getElementsByClassName("mySlides");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";
            }
            myIndex++;
            if (myIndex > x.length) { myIndex = 1 }
            x[myIndex - 1].style.display = "block";
            setTimeout(carousel, 3500); // Change image every 3.5 seconds
        }

        // Script for responsive sidebar navigation
        function w3_open() {
            document.getElementById("mySidebar").style.display = "block";
            document.body.style.overflow = "hidden"; // Prevent scrolling when sidebar is open
        }

        function w3_close() {
            document.getElementById("mySidebar").style.display = "none";
            document.body.style.overflow = "auto"; // Re-enable scrolling
        }

        // Close modals when clicking outside of them
        window.onclick = function(event) {
            if (event.target == document.getElementById('leadershipModal')) {
                document.getElementById('leadershipModal').style.display = "none";
            }
            if (event.target == document.getElementById('supportModal')) {
                document.getElementById('supportModal').style.display = "none";
            }
            if (event.target == document.getElementById('id01')) {
                document.getElementById('id01').style.display = "none";
            }
        }
    </script>

</body>
</html>
