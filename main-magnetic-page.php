<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunny Light</title>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/CSS/main.css">
    <link rel="stylesheet" href="assets/CSS/outdoor-lights-productpage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="shortcut icon" href="assets\img\logoH__1_-removebg-preview.png" type="image/x-icon">

    <style>
        .mysidebar {
            /* max-height: 180vh; */
            scroll-behavior: smooth !important;
            /* scrollbar-width: none !important; */
        }
    </style>

</head>

<body>
    <!-- Header Section -->
    <?php include 'include/header.php'; ?>

    <!-- production category section -->
    <section class="productpage-category mt-4">
        <div class="page-width main-productcategory">
            <!-- left part -->
            <div class="mysidebar">
                <div class="mysidebar-section">
                    <div class="mysidebar-header">
                        <h4>Magnetic Lights</h4>
                 <button class="dropdown-toggle" id="mobileDropdownBtn">
        <i class="fa fa-chevron-down"></i>
    </button>
                    </div>
                    <div class="mysidebar-content" id="mobileDropdownContent">
                        <ul class="mysidebar-list">
                            <li><a href="#" id="all-products-link" class="filter-link active" data-category="all">All
                                    Products</a></li>
                            <li><a href="#Round-Shape-Magnetic-Track-Lights" class="filter-link" data-category="round-track">Round Shape Magnetic Track/Lights</a></li>
                            <li><a href="#Magnetic-Lights-Accessories" class="filter-link" data-category="step-light">Magnetic Lights Accessories</a></li>
                            <li><a href="#Premium-Magnetic-Lights-Accessories" class="filter-link" data-category="step-light">Premium Magnetic Lights Accessories</a></li>
                            <li><a href="#Premium-Smart-Magnetic-SMPS" class="filter-link" data-category="step-light">Premium Smart Magnetic SMPS</a></li>
                            <li><a href="#Magnetic-Channel-Accessories" class="filter-link" data-category="step-light">Magnetic Channel Accessories</a></li>

                            <!-- <li><a href="#Round-Shape-Magnetic-Track-Lights" class="filter-link"
                                    data-category="step-light">Round Shape Magnetic Track/Lights</a></li> -->
                            <li><a href="#Magnetic-light" class="filter-link" data-category="step-light">Magnetic
                                    Lights</a></li>
                            <li><a href="#Premium-Magnetic-Lights" class="filter-link" data-category="step-light">Premium Magnetic Lights</a></li>
                            <li><a href="#Analog-Dimming-Magnetic-Light" class="filter-link" data-category="step-light">Analog Dimming Magnetic Lights</a></li>
                            <li><a href="#DALI-Control-Magnetic-Light" class="filter-link" data-category="step-light">DALI Control Magnetic Lights</a></li>
                            <li><a href="#Smart-Tuneable-Dimmable-Magnetic-Light" class="filter-link" data-category="step-light">Smart Tuneable & Dimmable Magnetic Lights</a></li>
                            <li><a href="#Magnetic-Smart-Light-Systems" class="filter-link" data-category="step-light">Magnetic Smart Light Systems</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- right product grid -->
            <div class="products-grid">

                <!-- Back to All Products Button -->
                <div class="back-to-all" id="backToAll">
                    <button id="backButton" onclick="resetFilter()">
                        <i class="fas fa-arrow-left"></i> Back to All Products
                    </button>
                </div>

                <div class="products-container">

                <!-- Product Group 1 Round Shape Magnetic Track/Lights-->

                    <div class="product-group" id="Round-Shape-Magnetic-Track-Lights">
                        <h3 id="" class="product-group-title">Round Shape Magnetic Track/Lights</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=91" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/rmt.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/cc.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Round Shape Magnetic Track Light

                                        </h3>
                                        <div class="product-model"><span>Model:</span> SLV2104 Trimless Recesses</div>
                                       
                                    </div>
                                </div>
                            </a>
                              <a href="magnetic-light-details-page.php?id=92" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/c-11-.png" alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/magnetic-hanging.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Round Shape Magnetic Track Light</h3>
                                        <div class="product-model"><span>Model:</span> SLV11 Surface/Hanging</div>
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=93" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src=" assets/img/Indoor-light-img/round-magnetic-light/curve-6.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image" >
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/curve.jpeg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Curve Shape Magnetic Track/Light</h3>
                                        <div class="product-model"><span>Model:</span> SL</div>
                                        <!-- <p class="product-price">₹ 1500</p> -->
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Product Group 1 Magnetic Lights Accessories-->

                    <div class="product-group" id="Magnetic-Lights-Accessories">
                        <h3 id="" class="product-group-title">Magnetic Lights Accessories</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=50" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/p-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/magnetic/p-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light Accessories

                                        </h3>
                                        <div class="product-model"><span>Model:</span> V-10 Surface-2.0 Magnetic Channel</div>

                                    </div>
                                </div>
                            </a>
                            <a href="magnetic-light-details-page.php?id=51" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/p-2.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/p-2.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light Accessories</h3>
                                        <div class="product-model"><span>Model:</span>  V-10 Recessed-2.0 Magnetic Channel</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=52" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/p-3.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/p-3.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light Accessories</h3>
                                        <div class="product-model"><span>Model:</span> V-10  Chimney - 2.0 Deep Recessed</div>
                                        
                                    </div>
                                </div>
                            </a>

                               <a href="magnetic-light-details-page.php?id=53" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/p-4.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/p-4.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light Accessories</h3>
                                        <div class="product-model"><span>Model:</span> SLM 2104-2.0 Trimless Reccessed Magnetic Channel</div>
                                        
                                    </div>
                                </div>
                            </a>

                               <a href="magnetic-light-details-page.php?id=54" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/p-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/p-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light Accessories</h3>
                                        <div class="product-model"><span>Model:</span> SLM 2454 Mini Trimless Reccessed Magnetic Channel </div>
                                        
                                    </div>
                                </div>
                            </a>

                               <a href="magnetic-light-details-page.php?id=55" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/p-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/p-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light Accessories</h3>
                                        <div class="product-model"><span>Model:</span> SLM 2400 Trimless Reccessed Magnetic Channel</div>
                                        
                                    </div>
                                </div>
                            </a>

                        </div>
                    </div>

                     <!-- Product Group 2 Premium Magnetic Lights Accessories-->

                    <div class="product-group" id="Premium-Magnetic-Lights-Accessories">
                        <h3 id="" class="product-group-title">Premium Magnetic Lights Accessories</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=56" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/magnetic/mm-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories

                                        </h3>
                                        <div class="product-model"><span>Model:</span> V-10 Surface 90° L Jointer</div>

                                    </div>
                                </div>
                            </a>
                            <a href="magnetic-light-details-page.php?id=57" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-2.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-2.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> V-10 Recessed 90° L Jointer</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=58" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-3.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-3.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> V-10 Chimney Recessed 90° L Jointer</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=59" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-4.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/magnetic/mm-4.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories

                                        </h3>
                                        <div class="product-model"><span>Model:</span> SLM-2104 90° L Jointer</div>

                                    </div>
                                </div>
                            </a>
                            <a href="magnetic-light-details-page.php?id=60" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> SLM-2454 MINI 90° L Jointer</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=61" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> SLM-2400 90° L Jointer</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=62" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-7.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/magnetic/mm-7.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories

                                        </h3>
                                        <div class="product-model"><span>Model:</span> Power Connector</div>

                                    </div>
                                </div>
                            </a>
                            <a href="magnetic-light-details-page.php?id=63" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-8.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-8.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> Internal Corner L
Track Wire Jointer</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=64" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> Live End With 4 Wire</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=65" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-10.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/magnetic/mm-10.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories

                                        </h3>
                                        <div class="product-model"><span>Model:</span> Internal Track Straight Jointer</div>

                                    </div>
                                </div>
                            </a>
                            <a href="magnetic-light-details-page.php?id=66" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> External Track Jointer</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=67" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-12.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-12.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> End Cap</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=68" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/magnetic/mm-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories

                                        </h3>
                                        <div class="product-model"><span>Model:</span> V-10 Recessed Mounting Clip</div>

                                    </div>
                                </div>
                            </a>
                            <a href="magnetic-light-details-page.php?id=69" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mm-14.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mm-14.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Lights Accessories</h3>
                                        <div class="product-model"><span>Model:</span> Suspension Set With 2 Mtr PVC Coated Wire</div>
                                    </div>
                                </div>
                            </a>

                           
                        </div>
                    </div>

                     <!-- Product Group 3 Premium Smart Magnetic SMPS-->

                    <div class="product-group" id="Premium-Smart-Magnetic-SMPS">
                        <h3 id="" class="product-group-title">Premium Smart Magnetic SMPS</h3>
                        <div class="products-container">

                         <a href="magnetic-light-details-page.php?id=70" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/ch-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/ch-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Smart Magnetic SMPS</h3>
                                        <div class="product-model"><span>Model:</span> MGT 48-100</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=71" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/ch-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/ch-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Smart Magnetic SMPS</h3>
                                        <div class="product-model"><span>Model:</span> MGT 48-200</div>
                                        
                                    </div>
                                </div>
                            </a>
                         
                        </div>
                    </div>


                     <!-- Product Group 4 Magnetic Channel Accessories-->

                    <div class="product-group" id="Magnetic-Channel-Accessories">
                        <h3 id="" class="product-group-title">Magnetic Channel Accessories</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=72" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/ch-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/magnetic/ch-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Channel Accessories

                                        </h3>
                                        <div class="product-model"><span>Model:</span> SL WY 5345-2</div>

                                    </div>
                                </div>
                            </a>
                            <a href="magnetic-light-details-page.php?id=73" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/ch-2.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/ch-2.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Channel Accessories</h3>
                                        <div class="product-model"><span>Model:</span> SL5345 L Jointer</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=74" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/ch-3.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/ch-3.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Channel Accessories</h3>
                                        <div class="product-model"><span>Model:</span> SL5345 L Wire Jointer</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=75" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/ch-4.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/ch-4.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Channel Accessories</h3>
                                        <div class="product-model"><span>Model:</span> SL 4345 | Jointer</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=76" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/ch-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/ch-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Channel Accessories</h3>
                                        <div class="product-model"><span>Model:</span>  MGT 6100</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=77" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/ch-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/ch-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Channel Accessories</h3>
                                        <div class="product-model"><span>Model:</span> MGT 6200</div>
                                        
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>


                     <!-- Product Group 5 Round Shape Magnetic Track/Lights-->

                    <!-- <div class="product-group" id="Round-Shape-Magnetic-Track-Lights">
                        <h3 id="" class="product-group-title">Round Shape Magnetic Track/Lights</h3>
                        <div class="products-container">

                            <a href="indoor-product-detail-page.php?id=1" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/rmt.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/cc.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="default-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Round Shape Magnetic Track Light

                                        </h3>
                                        <div class="product-model"><span>Model:</span> SLV2104 Trimless Recesses</div>

                                    </div>
                                </div>
                            </a>
                            <a href="indoor-product-detail-page.php?id=2" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/c-11-.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/magnetic-hanging.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Round Shape Magnetic Track Light</h3>
                                        <div class="product-model"><span>Model:</span> SLV11 Surface/Hanging</div>
                                    </div>
                                </div>
                            </a>

                            <a href="indoor-product-detail-page.php?id=3" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src=" assets/img/Indoor-light-img/round-magnetic-light/curve-6.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/Indoor-light-img/round-magnetic-light/curve.jpeg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Curve Shape Magnetic Track/Light</h3>
                                        <div class="product-model"><span>Model:</span> SL FL 9627</div>
                                        
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div> -->



                    <!-- Product Group 6 Magnetic Lights-->

                    <div class="product-group" id="Magnetic-light">
                        <h3 id="" class="product-group-title">Magnetic Lights</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=1" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-1.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL WY 6101</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=2" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-3.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-4.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL WY 6102</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=3" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-6.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL WY 6103</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=4" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6104</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=5" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-10.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6105</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=6" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-6.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6106</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=7" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-13.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6107</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=8" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-2.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6108</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=9" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mmg.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-19.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6110</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=10" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-17.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-19.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6111</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=11" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-20.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6113</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=12" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-21.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-15.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6114</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=13" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-22.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 6115</div>
                                        
                                    </div>
                                </div>
                            </a>

                        </div>
                    </div>

                    <!-- Product Group 7 Premium Magnetic Lights-->

                    <div class="product-group" id="Premium-Magnetic-Lights">
                        <h3 id="" class="product-group-title">Premium Magnetic Lights</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=14" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-1.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-14.png"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2101</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=15" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2102</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=16" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-23.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-23.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2106</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=17" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2109</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=18" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2110</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=19" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2103</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=20" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-10.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2104</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=21" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2105</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=22" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-20.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2107 Track</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=23" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-21.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-15.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2108 Track</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=24" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-22.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2118 Track</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=25" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mgg-4.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-17.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Premium Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 2111 Track</div>
                                        
                                    </div>
                                </div>
                            </a>

                        </div>
                    </div>

                           <!-- Product Group 8 Analog Dimming Magnetic Lights-->

                    <div class="product-group" id="Analog-Dimming-Magnetic-Light">
                        <h3 id="" class="product-group-title">Analog Dimming Magnetic Lights</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=26" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-1.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-14.png"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Analog Dimming Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1101</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=27" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Analog Dimming Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1102</div>
                                        
                                    </div>
                                </div>
                            </a>                            

                            <a href="magnetic-light-details-page.php?id=28" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Analog Dimming Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AI 1104</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=29" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-10.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Analog Dimming Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1105</div>
                                        
                                    </div>
                                </div>
                            </a>


                            <a href="magnetic-light-details-page.php?id=30" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-20.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Analog Dimming Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AI 1107</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=31" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-21.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-15.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Analog Dimming Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1108</div>
                                        
                                    </div>
                                </div>
                            </a>


                            <a href="magnetic-light-details-page.php?id=32" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Analog Dimming Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1109</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=33" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Analog Dimming Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1110</div>
                                        
                                    </div>
                                </div>
                            </a>

                        </div>
                    </div>


                        <!-- Product Group 9 DALI Control Magnetic Lights-->

                    <div class="product-group" id="DALI-Control-Magnetic-Light">
                        <h3 id="" class="product-group-title">DALI Control Magnetic Lights</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=34" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-1.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-14.png"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">DALI Control Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1101</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=35" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">DALI Control Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1102</div>
                                        
                                    </div>
                                </div>
                            </a>                            

                            <a href="magnetic-light-details-page.php?id=36" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">DALI Control Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AI 1104</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=37" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-10.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">DALI Control Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1105</div>
                                        
                                    </div>
                                </div>
                            </a>


                            <a href="magnetic-light-details-page.php?id=38" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-20.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">DALI Control Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AI 1107</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=39" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-21.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-15.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">DALI Control Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1108</div>
                                        
                                    </div>
                                </div>
                            </a>


                            <a href="magnetic-light-details-page.php?id=40" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">DALI Control Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1109</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=41" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">DALI Control Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM AL 1110</div>
                                        
                                    </div>
                                </div>
                            </a>

                        </div>
                    </div>

                     <!-- Product Group 10 Smart Tuneable & Dimmable Magnetic Lights-->

                    <div class="product-group" id="Smart-Tuneable-Dimmable-Magnetic-Light">
                        <h3 id="" class="product-group-title">Smart Tuneable & Dimmable Magnetic Lights</h3>
                        <div class="products-container">

                            <a href="magnetic-light-details-page.php?id=42" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-1.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-14.png"
                                            alt="Round Shape Magnetic Track/Lights" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Smart Tuneable & Dimmable Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 4101</div>
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=43" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-5.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Smart Tuneable & Dimmable Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 4102</div>
                                        
                                    </div>
                                </div>
                            </a>                            

                            <a href="magnetic-light-details-page.php?id=44" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-9.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Smart Tuneable & Dimmable Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 4103</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=45" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-1.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-10.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Smart Tuneable & Dimmable Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 4104</div>
                                        
                                    </div>
                                </div>
                            </a>


                            <a href="magnetic-light-details-page.php?id=46" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-20.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Smart Tuneable & Dimmable Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM 4107</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=47" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-21.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-15.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Smart Tuneable & Dimmable Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SLM 4112</div>
                                        
                                    </div>
                                </div>
                            </a>

                               <a href="magnetic-light-details-page.php?id=48" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mg-13.jpg"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Smart Tuneable & Dimmable Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 4109</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=49" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/magnetic/mggg-2.jpg" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/magnetic/mg-use-11.jpg"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Smart Tuneable & Dimmable Magnetic Light</h3>
                                        <div class="product-model"><span>Model:</span> SL M 4110</div>
                                        
                                    </div>
                                </div>
                            </a>



                        </div>
                    </div>

                    <!-- Product Group 10 MAGNETIC SMART LIGHT SYSTEMS-->

                    <div class="product-group" id="Magnetic-Smart-Light-Systems">
                        <h3 id="" class="product-group-title">Magnetic Smart Light Systems</h3>
                        <div class="products-container">

                                            <a href="magnetic-light-details-page.php?id=78" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-78.png" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/zz-indoor/mg-78.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-ST-35</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=79" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-79.png" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/zz-indoor/mg-79.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M7104</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=80" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-80.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/zz-indoor/mg-80.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M6102i</div>
                                        
                                    </div>
                                </div>
                            </a>


                            <a href="magnetic-light-details-page.php?id=81" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-81.png" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/zz-indoor/mg-81.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M7108</div>
                                        
                                    </div>
                                </div>
                            </a>

                            <a href="magnetic-light-details-page.php?id=82" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-82.png" alt="Round Shape Magnetic Track/Lights"
                                            class="default-image">
                                        <img src="assets/img/zz-indoor/mg-82.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M6101 R/S</div>
                                        
                                    </div>
                                </div>
                            </a>

                               <a href="magnetic-light-details-page.php?id=83" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-83.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/zz-indoor/mg-83.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M310 R/S</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=84" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-84.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/zz-indoor/mg-84.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M7105</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=85" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-85.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/zz-indoor/mg-85.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M7109</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=86" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-86.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/zz-indoor/mg-86.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M7102</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=87" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-87.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/zz-indoor/mg-87.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M7103</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=88" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-88.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/zz-indoor/mg-88.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M7106</div>
                                        
                                    </div>
                                </div>
                            </a>

                             <a href="magnetic-light-details-page.php?id=89" class="product-card-link">
                                <div class="product-card" data-price="1500">
                                    <div class="product-image">
                                        <img src="assets/img/zz-indoor/mg-89.png"
                                            alt="Round Shape Magnetic Track/Lights" class="default-image">
                                        <img src="assets/img/zz-indoor/mg-89.png"
                                            alt="Round Shape Magnetic Track/Lights USE" class="hover-image">

                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">Magnetic Smart Light System</h3>
                                        <div class="product-model"><span>Model:</span> SL-M7101</div>
                                        
                                    </div>
                                </div>
                            </a>



                           



                        </div>
                    </div>

  

                </div>

            </div>
        </div>
        </div>
    </section>






    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function () {
            const filterLinks = document.querySelectorAll('.filter-link');
            const allProductsLink = document.getElementById('all-products-link');
            const productGroups = document.querySelectorAll('.product-group');
            const backToAll = document.getElementById('backToAll');
            const backButton = document.getElementById('backButton');

            // Show all products initially
            function showAllProducts() {
                productGroups.forEach(group => {
                    group.classList.remove('hidden');
                });
                backToAll.style.display = 'none';

                // Remove active class from all filter links
                filterLinks.forEach(link => {
                    link.classList.remove('active');
                });

                // Add active class to All Products link
                allProductsLink.classList.add('active');
            }

            // Show only specific product group
            function showProductGroup(groupId) {
                productGroups.forEach(group => {
                    if (group.id === groupId) {
                        group.classList.remove('hidden');
                    } else {
                        group.classList.add('hidden');
                    }
                });
                backToAll.style.display = 'block';

                // Scroll to the top of the products grid
                document.querySelector('.products-grid').scrollIntoView({ behavior: 'smooth' });
            }

            // Add click event listeners to filter links
            filterLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();

                    // Skip if this is the All Products link
                    if (this === allProductsLink) {
                        showAllProducts();
                        return;
                    }

                    // Get the target product group ID from href
                    const targetId = this.getAttribute('href').substring(1);

                    // Remove active class from all links
                    filterLinks.forEach(l => l.classList.remove('active'));

                    // Add active class to clicked link
                    this.classList.add('active');

                    // Show only the selected product group
                    showProductGroup(targetId);
                });
            });

            // Back button functionality
            backButton.addEventListener('click', function () {
                showAllProducts();
            });

            // Initialize Swiper
            var myswiper4 = new Swiper(".myswiper4", {
                spaceBetween: 30,
                effect: "fade",
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });

            // Sort functionality (existing code)
            document.getElementById('sort').addEventListener('change', function () {
                const sortValue = this.value;

                document.querySelectorAll('.product-group').forEach(group => {
                    if (!group.classList.contains('hidden')) {
                        const products = Array.from(group.querySelectorAll('.product-card'));

                        products.sort((a, b) => {
                            const priceA = parseFloat(a.getAttribute('data-price'));
                            const priceB = parseFloat(b.getAttribute('data-price'));

                            if (sortValue === 'price-low') {
                                return priceA - priceB;
                            } else if (sortValue === 'price-high') {
                                return priceB - priceA;
                            } else {
                                return 0;
                            }
                        });

                        const container = group.querySelector('.products-container');
                        products.forEach(product => {
                            container.appendChild(product);
                        });
                    }
                });
            });
        });
    </script>

     <!-- Mobile view script -->
 <!-- ===== JS ===== -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("mobileDropdownBtn");
    const content = document.getElementById("mobileDropdownContent");

    btn.addEventListener("click", () => {
      content.classList.toggle("active");
      btn.querySelector("i").classList.toggle("fa-chevron-down");
      btn.querySelector("i").classList.toggle("fa-chevron-up");
    });
  });
</script>

    <!-- Footer Section -->
    <?php include 'include/footer.php'; ?>

    <script src="assets/JS/index.js"></script>
</body>

</html>