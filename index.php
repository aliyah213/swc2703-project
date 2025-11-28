<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FashionStore - Online Clothing Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 35px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: white;
            font-weight: 500;
            cursor: pointer;
            transition: color 0.3s;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .nav-links a:hover {
            color: #ff6b6b;
        }
        
        .nav-icons {
            display: flex;
            gap: 25px;
        }
        
        .nav-icons a {
            text-decoration: none;
            color: white;
            cursor: pointer;
            transition: color 0.3s;
            font-size: 14px;
        }
        
        .nav-icons a:hover {
            color: #ff6b6b;
        }
        
        /* Main Content */
        .main-content {
            margin-top: 80px;
            min-height: calc(100vh - 160px);
        }
        
        .page {
            display: none;
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .active-page {
            display: block;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 120px 20px;
        }
        
        .hero h1 {
            font-size: 56px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        
        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-button {
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.3s, box-shadow 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255,107,107,0.3);
        }
        
        /* Categories Section */
        .categories {
            max-width: 1200px;
			margin: 60px auto;
            padding: 0 20px;
        }
        
        .categories h2 {
            text-align: center;
            margin-bottom: 40px;
            color: #2c3e50;
            font-size: 36px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        
        .category-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
        }
        
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .category-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s;
        }
        
        .category-card:hover img {
            transform: scale(1.05);
        }
        
        .category-card h3 {
            padding: 20px;
            color: #2c3e50;
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Products Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .product-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-info h4 {
            margin-bottom: 10px;
            color: #2c3e50;
            font-size: 16px;
            font-weight: 600;
        }
        
        .product-price {
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .add-to-cart {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s, transform 0.3s;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .add-to-cart:hover {
            background: linear-gradient(45deg, #2980b9, #21618c);
            transform: scale(1.05);
        }
        
        /* Sub Categories */
        .sub-category {
            margin: 50px 0;
            padding: 30px 0;
        }
        
        .sub-category h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
            display: inline-block;
        }
        
        /* Filter Section */
        .filter-section {
            background: white;
            padding: 25px;
            margin: 30px auto;
            max-width: 1200px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .filter-options {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
			justify-content: center;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .filter-group label {
            font-weight: bold;
            color: #2c3e50;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .filter-group select {
            padding: 10px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            background: white;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .filter-group select:focus {
            border-color: #3498db;
            outline: none;
        }
        
        /* Cart Styles */
        .cart-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .cart-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 32px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .cart-item {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.3s;
        }
        
        .cart-item:hover {
            transform: translateX(5px);
        }
        
        .item-details {
            display: flex;
            align-items: center;
            gap: 20px;
            flex: 1;
        }
        
        .item-image {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #ecf0f1, #bdc3c7);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7f8c8d;
            font-weight: bold;
        }
        
        .item-info h4 {
            margin-bottom: 8px;
            color: #2c3e50;
            font-size: 16px;
        }
        
        .item-info p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 0 20px;
        }
        
        .quantity-controls button {
            background: #3498db;
            color: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .quantity-controls button:hover {
            background: #2980b9;
        }
        
        .quantity-controls span {
            font-weight: bold;
            font-size: 16px;
            min-width: 30px;
            text-align: center;
        }
        
        .item-price {
            font-weight: bold;
            color: #e74c3c;
            font-size: 18px;
            min-width: 100px;
            text-align: right;
        }
        
        .remove-item {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 14px;
        }
        
        .remove-item:hover {
            background: #c0392b;
        }
        
        .cart-summary {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 30px;
        }
        
        .cart-summary h3 {
            margin-bottom: 20px;
            color: #2c3e50;
            font-size: 24px;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 10px;
        }
		
		.summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .summary-row.total {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: none;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #ecf0f1;
        }
        
        .checkout-btn {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            padding: 18px 40px;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
            margin-top: 25px;
            transition: transform 0.3s, box-shadow 0.3s;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .checkout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(39,174,96,0.3);
        }
        
        /* About Us Page */
        .about-content {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .about-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .about-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 28px;
            text-align: center;
        }
        
        .about-section p {
            color: #555;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 15px;
            text-align: justify;
        }
        
        /* Contact Us Page */
        .contact-content {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .form-group textarea {
            height: 150px;
            resize: vertical;
        }
        
        /* My Account Page */
        .account-content {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .account-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .account-tab {
            background: none;
            border: none;
            padding: 15px 30px;
            cursor: pointer;
            font-size: 16px;
            color: #7f8c8d;
            transition: color 0.3s;
            border-bottom: 3px solid transparent;
        }
        
        .account-tab.active {
            color: #3498db;
            border-bottom-color: #3498db;
            font-weight: bold;
        }
        
        .account-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: none;
        }
        
        .account-section.active {
            display: block;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 50px 20px 30px;
            margin-top: 80px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
        }
        
        .footer-column h4 {
            margin-bottom: 20px;
            color: #ff6b6b;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .footer-column a {
            display: block;
            color: #bdc3c7;
            text-decoration: none;
            margin-bottom: 12px;
            transition: color 0.3s;
            font-size: 14px;
        }
        
        .footer-column a:hover {
            color: #ff6b6b;
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid #34495e;
            color: #95a5a6;
            font-size: 14px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .category-grid,
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .hero p {
                font-size: 16px;
            }
        }
        
        @media (max-width: 480px) {
            .category-grid,
            .product-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
        }
		
		
		</style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar">
            <div class="logo" onclick="showPage('home')">FashionStore</div>
            <ul class="nav-links">
                <li><a onclick="showPage('home')">Home</a></li>
                <li><a onclick="showPage('women')">Women</a></li>
                <li><a onclick="showPage('men')">Men</a></li>
                <li><a onclick="showPage('kids')">Kids</a></li>
                <li><a onclick="showPage('sale')">Sale</a></li>
                <li><a onclick="showPage('about')">About Us</a></li>
                <li><a onclick="showPage('contact')">Contact Us</a></li>
            </ul>
            <div class="nav-icons">
                <a onclick="showPage('account')">My Account</a>
                <a onclick="showPage('cart')">Cart (<span id="cart-count">0</span>)</a>
				<a onclick="showPage('admin')" style="color: #ff6b6b; font-weight: bold;"> Admin</a>

            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Home Page -->
        <div id="home" class="page active-page">
            <section class="hero">
                <h1>Discover Your Style</h1>
                <p>Explore the latest fashion trends and find your perfect look with our exclusive collection</p>
                <a class="cta-button" onclick="showPage('women')">Start Shopping</a>
            </section>

            <section class="categories">
                <h2>Shop By Category</h2>
                <div class="category-grid">
                    <div class="category-card" onclick="showPage('women')">
                      <img src="../../../xampp/htdocs/OnlineClothingStore/download (6).jpeg" width="736" height="981" alt="Women"/>
                    <h3>Women's Fashion</h3>
                  </div>
                  <div class="category-card" onclick="showPage('men')">
                        <img src="../../../xampp/htdocs/OnlineClothingStore/download (7).jpeg" width="736" height="917" alt="Men"/>
                   <h3>Men's Fashion</h3>
                  </div>
                  <div class="category-card" onclick="showPage('kids')">
                       <img src="../../../xampp/htdocs/OnlineClothingStore/download (8).jpeg" width="736" height="1304" alt="Kids"/>
                   <h3>Kids Fashion</h3>
                  </div>
                </div>
            </section>
        </div>
		<!-- Women Page -->
        <div id="women" class="page">
            <div class="categories">
                <h2>Women's Collection</h2>
                
                <!-- Filter Section -->
                <div class="filter-section">
                    <div class="filter-options">
                        <div class="filter-group">
                            <label>Size</label>
                            <select onchange="filterProducts()">
                                <option value="">All Sizes</option>
                                <option value="XS">XS</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Color</label>
                            <select onchange="filterProducts()">
                                <option value="">All Colors</option>
                                <option value="black">Black</option>
                                <option value="white">White</option>
                                <option value="blue">Blue</option>
                                <option value="red">Red</option>
                                <option value="pink">Pink</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Price</label>
                            <select onchange="filterProducts()">
                                <option value="">All Prices</option>
                                <option value="0-50">Under RM50</option>
                                <option value="50-100">RM50 - RM100</option>
                                <option value="100-200">RM100 - RM200</option>
                                <option value="200+">Above RM200</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Category</label>
                            <select onchange="filterProducts()">
                                <option value="">All Categories</option>
                                <option value="dresses">Dresses</option>
                                <option value="tops">Tops</option>
                                <option value="bottoms">Bottoms</option>
                                <option value="accessories">Accessories</option>
                            </select>
                        </div>
                    </div>
                </div>
				<!-- Women Accessories -->
                <div class="sub-category">
                    <h3>Accessories</h3>
                    <div class="product-grid">
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/pretty bag.jpeg" width="736" height="919" alt="Handbag"/>
                            <div class="product-info">
                              <h4>Designer Handbag</h4>
                                <div class="product-price">RM 129.90</div>
                                <button class="add-to-cart" onclick="addToCart('Designer Handbag', 129.90, 'women')">Add to Cart</button>
                          </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/download (9).jpeg" width="736" height="919" alt="Necklace"/>
                            <div class="product-info">
                              <h4>Gold Necklace</h4>
                                <div class="product-price">RM 79.90</div>
                                <button class="add-to-cart" onclick="addToCart('Gold Necklace', 79.90, 'women')">Add to Cart</button>
                        </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Botanica - Long Silk Scarf - Beige.jpeg" width="736" height="736" alt="Scarf"/>
                            <div class="product-info">
                              <h4>Silk Scarf</h4>
                                <div class="product-price">RM 49.90</div>
                                <button class="add-to-cart" onclick="addToCart('Silk Scarf', 49.90, 'women')">Add to Cart</button>
                        </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Vintage earrings.jpeg" width="736" height="920" alt="Earrings"/>
                            <div class="product-info">
                              <h4>Pearl Earrings</h4>
                                <div class="product-price">RM 59.90</div>
                                <button class="add-to-cart" onclick="addToCart('Pearl Earrings', 59.90, 'women')">Add to Cart</button>
                        </div>
                      </div>
                    </div>
                </div>
				<!-- Women Clothing -->
                <div class="sub-category">
                    <h3>Clothing</h3>
                    <div class="product-grid">
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Princess dress, cottagecore aesthetic.jpeg" width="736" height="1308" alt="Summer Dress"/>
                            <div class="product-info">
                              <h4>Summer Floral Dress</h4>
                                <div class="product-price">RM 89.90</div>
                                <button class="add-to-cart" onclick="addToCart('Summer Floral Dress', 89.90, 'women')">Add to Cart</button>
                          </div>
                      </div>
                      <div class="product-card">
                        <img src="../../../xampp/htdocs/OnlineClothingStore/Les Wrinkle-Free Shirt [White].jpeg" width="736" height="981" alt="Classic shirt"/>
                            <div class="product-info">
                              <h4>Classic White Shirt</h4>
                                <div class="product-price">RM 59.90</div>
                                <button class="add-to-cart" onclick="addToCart('Classic White Shirt', 59.90, 'women')">Add to Cart</button>
                        </div>
                      </div>
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/𝔢𝔩𝔢𝔤𝔞𝔫𝔠𝔢 🌹🕊️.jpeg" width="474" height="842" alt="Skinny jeans"/>
                            <div class="product-info">
                              <h4>Skinny Jeans</h4>
                                <div class="product-price">RM 79.90</div>
                                <button class="add-to-cart" onclick="addToCart('Skinny Jeans', 79.90, 'women')">Add to Cart</button>
                          </div>
                      </div>
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/download (10).jpeg" width="736" height="1308" alt="Denim jacket"/>
                            <div class="product-info">
                              <h4>Denim Jacket</h4>
                                <div class="product-price">RM 99.90</div>
                                <button class="add-to-cart" onclick="addToCart('Denim Jacket', 99.90, 'women')">Add to Cart</button>
                          </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
		<!-- Men Page -->
        <div id="men" class="page">
            <div class="categories">
                <h2>Men's Collection</h2>
                
                <!-- Men Accessories -->
                <div class="sub-category">
                    <h3>Accessories</h3>
                    <div class="product-grid">
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Click.jpeg" width="735" height="1082" alt="Watch"/>
                            <div class="product-info">
                              <h4>Leather Watch</h4>
                                <div class="product-price">RM 199.90</div>
                                <button class="add-to-cart" onclick="addToCart('Leather Watch', 199.90, 'men')">Add to Cart</button>
                          </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Wonder Card Wallet.jpeg" width="736" height="981" alt="Wallet"/>
                            <div class="product-info">
                              <h4>Genuine Leather Wallet</h4>
                                <div class="product-price">RM 89.90</div>
                                <button class="add-to-cart" onclick="addToCart('Genuine Leather Wallet', 89.90, 'men')">Add to Cart</button>
                        </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Dark Brown Leather Dress Belt - 95.jpeg" width="736" height="1308" alt="Belt"/>
                            <div class="product-info">
                              <h4>Classic Belt</h4>
                                <div class="product-price">RM 49.90</div>
                                <button class="add-to-cart" onclick="addToCart('Classic Belt', 49.90, 'men')">Add to Cart</button>
                        </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Vintage Y2k 90s 2000s Unique Slim Style Gold Trim Sunglasses _ Color_ Black_Gold _ Size_ Os.jpeg" width="736" height="920" alt="Sunglasses"/>
                            <div class="product-info">
                              <h4>Aviator Sunglasses</h4>
                                <div class="product-price">RM 79.90</div>
                                <button class="add-to-cart" onclick="addToCart('Aviator Sunglasses', 79.90, 'men')">Add to Cart</button>
                        </div>
                      </div>
                    </div>
                </div>
				<!-- Men Clothing -->
                <div class="sub-category">
                    <h3>Clothing</h3>
                    <div class="product-grid">
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/download (11).jpeg" width="736" height="980" alt="Business shirt"/>
                            <div class="product-info">
                              <h4>Business Shirt</h4>
                                <div class="product-price">RM 69.90</div>
                                <button class="add-to-cart" onclick="addToCart('Business Shirt', 69.90, 'men')">Add to Cart</button>
                          </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/download (12).jpeg" width="736" height="924" alt="Classic Jeans"/>
                            <div class="product-info">
                              <h4>Classic Jeans</h4>
                                <div class="product-price">RM 89.90</div>
                                <button class="add-to-cart" onclick="addToCart('Classic Jeans', 89.90, 'men')">Add to Cart</button>
                        </div>
                      </div>
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Charcoal T-Shirt — Mock Up _ Clothing mockup, Clothes design, Shirt design inspira___.jpeg" width="736" height="1025" alt="T-shirt"/>
                            <div class="product-info">
                              <h4>Premium T-Shirt</h4>
                                <div class="product-price">RM 39.90</div>
                                <button class="add-to-cart" onclick="addToCart('Premium T-Shirt', 39.90, 'men')">Add to Cart</button>
                          </div>
                      </div>
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/download (13).jpeg" width="736" height="736" alt="Jacket"/>
                            <div class="product-info">
                              <h4>Winter Jacket</h4>
                                <div class="product-price">RM 149.90</div>
                                <button class="add-to-cart" onclick="addToCart('Winter Jacket', 149.90, 'men')">Add to Cart</button>
                          </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kids Page -->
        <div id="kids" class="page">
            <div class="categories">
                <h2>Kids Collection</h2>
                
                <!-- Girls Section -->
                <div class="sub-category">
                    <h3>Girls</h3>
                    <div class="product-grid">
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/download (14).jpeg" width="709" height="945" alt="Girls Dress"/>
                            <div class="product-info">
                              <h4>Princess Dress</h4>
                                <div class="product-price">RM 49.90</div>
                                <button class="add-to-cart" onclick="addToCart('Princess Dress', 49.90, 'kids')">Add to Cart</button>
                          </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/download (15).jpeg" width="736" height="920" alt="Girls set"/>
                            <div class="product-info">
                              <h4>Girls T-Shirt Set</h4>
                                <div class="product-price">RM 39.90</div>
                                <button class="add-to-cart" onclick="addToCart('Girls T-Shirt Set', 39.90, 'kids')">Add to Cart</button>
                        </div>
                      </div>
                    </div>
                </div>
				<!-- Boys Section -->
                <div class="sub-category">
                    <h3>Boys</h3>
                    <div class="product-grid">
                        <div class="product-card">
                          <img src="../../../xampp/htdocs/OnlineClothingStore/download (16).jpeg" width="736" height="736" alt="boys set"/>
                            <div class="product-info">
                              <h4>Boys T-Shirt & Shorts</h4>
                                <div class="product-price">RM 44.90</div>
                                <button class="add-to-cart" onclick="addToCart('Boys T-Shirt & Shorts', 44.90, 'kids')">Add to Cart</button>
                          </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/download (17).jpeg" width="736" height="981" alt="Jeans"/>
                            <div class="product-info">
                              <h4>Boys Denim Jeans</h4>
                                <div class="product-price">RM 59.90</div>
                                <button class="add-to-cart" onclick="addToCart('Boys Denim Jeans', 59.90, 'kids')">Add to Cart</button>
                        </div>
                      </div>
                    </div>
                </div>

                <!-- Baby Section -->
                <div class="sub-category">
                    <h3>Baby</h3>
                    <div class="product-grid">
                        <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Newborn Baby Boy Cute Summer Knit Patchwork Striped Bear Pattern Hooded Romper.jpeg" width="736" height="980" alt="baby set"/>
                            <div class="product-info">
                              <h4>Baby Romper Set</h4>
                                <div class="product-price">RM 34.90</div>
                                <button class="add-to-cart" onclick="addToCart('Baby Romper Set', 34.90, 'kids')">Add to Cart</button>
                          </div>
                      </div>
                      <div class="product-card">
                            <img src="../../../xampp/htdocs/OnlineClothingStore/Unisex baby onesie Baby first outfit -coming home outfit - newborn outfit - knitted baby clothes - newborn baby clothes - christening.jpeg" width="736" height="981" alt="baby onesie"/>
                            <div class="product-info">
                              <h4>Baby Onesie</h4>
                                <div class="product-price">RM 29.90</div>
                                <button class="add-to-cart" onclick="addToCart('Baby Onesie', 29.90, 'kids')">Add to Cart</button>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
		<!-- Sale Page -->
        <div id="sale" class="page">
            <div class="categories">
                <h2>Sale - Up to 50% Off!</h2>
                <div class="product-grid">
                    <div class="product-card">
                        <img src="../../../xampp/htdocs/OnlineClothingStore/Niulatu A line Long Sleeves White Lace Date Night Dress Prom Dresses Birthday Outfits SD688 - L.jpeg" width="736" height="981" alt="Sale Dress"/>
                        <div class="product-info">
                          <h4>Evening Gown</h4>
                            <div class="product-price"><s>RM 199.90</s> RM 99.90</div>
                            <button class="add-to-cart" onclick="addToCart('Evening Gown', 99.90, 'sale')">Add to Cart</button>
                      </div>
                  </div>
                    <div class="product-card">
                        <img src="../../../xampp/htdocs/OnlineClothingStore/🕸️.jpeg" width="736" height="1308" alt=" Sale coat"/>
                        <div class="product-info">
                          <h4>Winter Coat</h4>
                            <div class="product-price"><s>RM 299.90</s> RM 149.90</div>
                            <button class="add-to-cart" onclick="addToCart('Winter Coat', 149.90, 'sale')">Add to Cart</button>
                      </div>
                  </div>
                    <div class="product-card">
                        <img src="../../../xampp/htdocs/OnlineClothingStore/Women’s Scarves at M&S.jpeg" width="735" height="956" alt="Sale Scarf"/>
                        <div class="product-info">
                          <h4>Designer Scarf</h4>
                            <div class="product-price"><s>RM 79.90</s> RM 39.90</div>
                            <button class="add-to-cart" onclick="addToCart('Designer Scarf', 39.90, 'sale')">Add to Cart</button>
                      </div>
                  </div>
                    <div class="product-card">
                       <img src="../../../xampp/htdocs/OnlineClothingStore/download (18).jpeg" width="736" height="981" alt="sale watc"/>
                        <div class="product-info">
                          <h4>Sports Watch</h4>
                            <div class="product-price"><s>RM 159.90</s> RM 79.90</div>
                            <button class="add-to-cart" onclick="addToCart('Sports Watch', 79.90, 'sale')">Add to Cart</button>
                      </div>
                  </div>
                </div>
            </div>
        </div>
		<!-- About Us Page -->
        <div id="about" class="page">
            <div class="about-content">
                <div class="about-section">
                    <h2>About FashionStore</h2>
                    <p>Welcome to FashionStore, your premier destination for the latest fashion trends and styles. Founded in 2020, we have been committed to providing high-quality clothing and accessories for men, women, and children at affordable prices.</p>
                    <p>Our mission is to make fashion accessible to everyone while maintaining the highest standards of quality and customer service. We believe that everyone deserves to look and feel their best, regardless of their budget.</p>
                    <p>At FashionStore, we carefully curate our collections to ensure that we offer the latest trends while maintaining timeless classics. Our team of fashion experts works tirelessly to bring you the best products from around the world.</p>
                </div>
                
                <div class="about-section">
                    <h2>Our Values</h2>
                    <p><strong>Quality:</strong> We never compromise on the quality of our products. Every item in our store undergoes rigorous quality checks.</p>
                    <p><strong>Customer Satisfaction:</strong> Your happiness is our priority. We offer easy returns, fast shipping, and excellent customer support.</p>
                    <p><strong>Sustainability:</strong> We are committed to sustainable fashion practices and work with ethical manufacturers.</p>
                    <p><strong>Innovation:</strong> We continuously innovate to bring you the latest fashion trends and shopping experiences.</p>
                </div>
            </div>
        </div>

        <!-- Contact Us Page -->
        <div id="contact" class="page">
            <div class="contact-content">
                <div class="contact-form">
                    <h2 style="text-align: center; margin-bottom: 30px; color: #2c3e50;">Contact Us</h2>
                    <form>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" placeholder="Enter your phone number">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <select id="subject" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="order">Order Issue</option>
                                <option value="return">Return & Exchange</option>
                                <option value="feedback">Feedback</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" placeholder="Enter your message" required></textarea>
                        </div>
                        <button type="button" class="checkout-btn" onclick="submitContactForm()">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
		<!-- My Account Page -->
        <div id="account" class="page">
            <div class="account-content">
                <div class="account-tabs">
                    <button class="account-tab active" onclick="showAccountTab('login')">Login</button>
                    <button class="account-tab" onclick="showAccountTab('register')">Register</button>
                    <button class="account-tab" onclick="showAccountTab('orders')">Order History</button>
                    <button class="account-tab" onclick="showAccountTab('profile')">Profile</button>
                </div>
                
                <div id="account-login" class="account-section active">
                    <h2 style="text-align: center; margin-bottom: 30px;">Login to Your Account</h2>
                    <form>
                        <div class="form-group">
                            <label for="login-email">Email Address</label>
                            <input type="email" id="login-email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="login-password">Password</label>
                            <input type="password" id="login-password" placeholder="Enter your password" required>
                        </div>
                        <button type="button" class="checkout-btn" onclick="login()">Login</button>
                    </form>
                </div>
                
                <div id="account-register" class="account-section">
                    <h2 style="text-align: center; margin-bottom: 30px;">Create New Account</h2>
                    <form>
                        <div class="form-group">
                            <label for="register-name">Full Name</label>
                            <input type="text" id="register-name" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="register-email">Email Address</label>
                            <input type="email" id="register-email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="register-password">Password</label>
                            <input type="password" id="register-password" placeholder="Create a password" required>
                        </div>
                        <div class="form-group">
                            <label for="register-confirm">Confirm Password</label>
                            <input type="password" id="register-confirm" placeholder="Confirm your password" required>
                        </div>
                        <button type="button" class="checkout-btn" onclick="register()">Create Account</button>
                    </form>
                </div>
                
                <div id="account-orders" class="account-section">
                    <h2 style="text-align: center; margin-bottom: 30px;">Order History</h2>
                    <p style="text-align: center; color: #7f8c8d;">No orders found. Start shopping to see your order history here.</p>
                </div>
                
                <div id="account-profile" class="account-section">
                    <h2 style="text-align: center; margin-bottom: 30px;">My Profile</h2>
                    <form>
                        <div class="form-group">
                            <label for="profile-name">Full Name</label>
                            <input type="text" id="profile-name" placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label for="profile-email">Email Address</label>
                            <input type="email" id="profile-email" placeholder="Enter your email">
                        </div>
                        <div class="form-group">
							<label for="profile-phone">Phone Number</label>
                            <input type="tel" id="profile-phone" placeholder="Enter your phone number">
                        </div>
                        <div class="form-group">
                            <label for="profile-address">Address</label>
                            <textarea id="profile-address" placeholder="Enter your address" rows="3"></textarea>
                        </div>
                        <button type="button" class="checkout-btn">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cart Page -->
        <div id="cart" class="page">
            <div class="cart-container">
                <h2>Shopping Cart</h2>
                <div id="cart-items">
                    <!-- Cart items will be loaded here -->
                </div>
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>RM<span id="subtotal">0.00</span></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span>RM 5.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax:</span>
                        <span>RM<span id="tax">0.00</span></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>RM<span id="total">5.00</span></span>
                    </div>
                    <button class="checkout-btn" onclick="checkout()">Proceed to Checkout</button>
                </div>
            </div>
        </div>

    </div>  

<!-- Admin Page -->
<div id="admin" class="page">
    <div class="categories">
        <h2>🛠️ Admin Panel</h2>
        
        <div style="background: #34495e; margin: 20px 0; padding: 15px; border-radius: 10px; text-align: center;">
            <button onclick="showAdminTab('dashboard')" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin: 0 10px; cursor: pointer;">📊 Dashboard</button>
            <button onclick="showAdminTab('products')" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin: 0 10px; cursor: pointer;">👕 Products</button>
            <button onclick="showAdminTab('orders')" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin: 0 10px; cursor: pointer;">📦 Orders</button>
        </div>

        <!-- Admin Dashboard -->
        <div id="admin-dashboard" class="admin-section">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;">
                <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 36px; font-weight: bold; color: #3498db;">25</div>
                    <h3>Total Products</h3>
                </div>
                <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 36px; font-weight: bold; color: #3498db;">8</div>
                    <h3>Pending Orders</h3>
                </div>
                <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 36px; font-weight: bold; color: #3498db;">156</div>
                    <h3>Total Users</h3>
                </div>
            </div>
        </div>

        <!-- Admin Products -->
        <div id="admin-products" class="admin-section" style="display: none;">
            <h3>Manage Products</h3>
            <button style="background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">➕ Add New Product</button>
            
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #34495e; color: white;">
                            <th style="padding: 15px; text-align: left;">Product Name</th>
                            <th style="padding: 15px; text-align: left;">Price</th>
                            <th style="padding: 15px; text-align: left;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">Summer Floral Dress</td>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">RM 89.90</td>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">
                                <button style="background: #3498db; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-right: 5px;">Edit</button>
                                <button style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">Classic White Shirt</td>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">RM 59.90</td>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">
                                <button style="background: #3498db; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-right: 5px;">Edit</button>
                                <button style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Orders -->
        <div id="admin-orders" class="admin-section" style="display: none;">
            <h3>Manage Orders</h3>
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #34495e; color: white;">
                            <th style="padding: 15px; text-align: left;">Order ID</th>
                            <th style="padding: 15px; text-align: left;">Customer</th>
                            <th style="padding: 15px; text-align: left;">Status</th>
                            <th style="padding: 15px; text-align: left;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">ORD-001</td>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">Ali Ahmad</td>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">Pending</td>
                            <td style="padding: 15px; border-bottom: 1px solid #ecf0f1;">
                                <button style="background: #3498db; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">View</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h4>Shop</h4>
                <a onclick="showPage('women')">Women</a>
                <a onclick="showPage('men')">Men</a>
                <a onclick="showPage('kids')">Kids</a>
                <a onclick="showPage('sale')">Sale</a>
            </div>
            <div class="footer-column">
                <h4>Help</h4>
                <a>Shipping Information</a>
                <a>Returns & Exchanges</a>
                <a>Size Guide</a>
                <a onclick="showPage('contact')">Contact Us</a>
            </div>
            <div class="footer-column">
                <h4>Company</h4>
                <a onclick="showPage('about')">About Us</a>
                <a>Careers</a>
                <a>Privacy Policy</a>
                <a>Terms of Service</a>
            </div>
            <div class="footer-column">
                <h4>Contact Info</h4>
                    <a>📧 info@fashionstore.com</a>
            <a> +603-1234 5678</a>
                <a> Kuala Lumpur, Malaysia</a>
                <a> Mon-Sun: 9AM-6PM</a>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 FashionStore. All rights reserved. | SWC2703 Web Application Development Project
        </div>
    </footer>

    <script>
        // Global variables
        let cart = [];
        let cartCount = 0;
        let subtotal = 0;

        // Page navigation
        function showPage(pageId) {
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active-page');
            });
            document.getElementById(pageId).classList.add('active-page');
        }
		// Account tab navigation
        function showAccountTab(tabId) {
            document.querySelectorAll('.account-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.account-section').forEach(section => {
                section.classList.remove('active');
            });
            
            event.target.classList.add('active');
            document.getElementById('account-' + tabId).classList.add('active');
        }

        // Cart functionality
        function addToCart(name, price, category) {
            const existingItem = cart.find(item => item.name === name);
            
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({
                    id: Date.now(),
                    name: name,
                    price: price,
                    category: category,
                    quantity: 1
                });
            }
            
            cartCount++;
            subtotal += price;
            
            updateCartDisplay();
            showNotification(' ' + name + ' added to cart!');
        }

        function updateCartDisplay() {
            // Update cart count
            document.getElementById('cart-count').textContent = cartCount;
            
            // Update cart items
            const cartItems = document.getElementById('cart-items');
            cartItems.innerHTML = '';
            
            if (cart.length === 0) {
                cartItems.innerHTML = `
                    <div style="text-align: center; padding: 60px 20px; color: #7f8c8d;">
                        <h3>Your cart is empty</h3>
                        <p>Start shopping to add items to your cart</p>
                        <button class="cta-button" onclick="showPage('women')" style="margin-top: 20px;">Start Shopping</button>
                    </div>
                `;
            } else {
                cart.forEach((item, index) => {
                    const cartItem = document.createElement('div');
                    cartItem.className = 'cart-item';
                    cartItem.innerHTML = `
                        <div class="item-details">
                            <div class="item-image">${item.name.charAt(0)}</div>
                            <div class="item-info">
                                <h4>${item.name}</h4>
                                <p>Category: ${item.category}</p>
                            </div>
                        </div>
                        <div class="quantity-controls">
                            <button onclick="updateQuantity(${index}, -1)">-</button>
                            <span>${item.quantity}</span>
                            <button onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <div class="item-price">RM ${(item.price * item.quantity).toFixed(2)}</div>
                        <button class="remove-item" onclick="removeFromCart(${index})">Remove</button>
                    `;
                    cartItems.appendChild(cartItem);
                });
            }
            
            // Update totals
            const tax = subtotal * 0.06;
            const total = subtotal + tax + 5;
            
            document.getElementById('subtotal').textContent = subtotal.toFixed(2);
            document.getElementById('tax').textContent = tax.toFixed(2);
            document.getElementById('total').textContent = total.toFixed(2);
        }

        function updateQuantity(index, change) {

            const item = cart[index];
            if (change > 0) {
                item.quantity++;
                subtotal += item.price;
                cartCount++;
            } else if (change < 0 && item.quantity > 1) {
                item.quantity--;
                subtotal -= item.price;
                cartCount--;
            }
            updateCartDisplay();
        }
		function removeFromCart(index) {
            const item = cart[index];
            subtotal -= item.price * item.quantity;
            cartCount -= item.quantity;
            cart.splice(index, 1);
            updateCartDisplay();
            showNotification(' Item removed from cart');
        }

        function checkout() {
            if (cart.length === 0) {
                showNotification(' Your cart is empty!');
                return;
            }
            
            if (confirm('Proceed to checkout?')) {
                showNotification(' Checkout completed! Thank you for your purchase.');
                cart = [];
                cartCount = 0;
                subtotal = 0;
                updateCartDisplay();
                showPage('home');
            }
        }

        // Filter functionality
        function filterProducts() {
            showNotification(' Products filtered!');
        }

        // Login function
        function login() {
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            
            if (email && password) {
                showNotification('Login successful!');
                showPage('home');
            } else {
                showNotification(' Please fill in all fields');
            }
        }

        // Register function
        function register() {
            const name = document.getElementById('register-name').value;
            const email = document.getElementById('register-email').value;
            const password = document.getElementById('register-password').value;
            const confirm = document.getElementById('register-confirm').value;
            
            if (name && email && password && confirm) {
                if (password === confirm) {
                    showNotification(' Account created successfully!');
                    showAccountTab('login');
                } else {
                    showNotification(' Passwords do not match');
                }
            } else {
                showNotification(' Please fill in all fields');
            }
        }

        // Contact form submission
        function submitContactForm() {
            showNotification(' Message sent! We will get back to you soon.');
            showPage('home');
        }

        // Notification system
        function showNotification(message) {
            // Remove existing notification
            const existingNotification = document.querySelector('.notification');
            if (existingNotification) {
                existingNotification.remove();
            }
            
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                background: #2c3e50;
                color: white;
                padding: 15px 25px;
                border-radius: 8px;
                z-index: 1001;
                box-shadow: 0 5px 20px rgba(0,0,0,0.2);
                font-size: 14px;
                animation: slideIn 0.3s ease-out;
            `;
            
            // Add keyframes for animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
            
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentNode) {
                    document.body.removeChild(notification);
                }
            }, 3000);
        }
		// ========= ADMIN FUNCTIONS =========
// Admin tab navigation
function showAdminTab(tabId) {
    // Hide all admin sections
    document.querySelectorAll('.admin-section').forEach(section => {
        section.style.display = 'none';
    });
    
    // Show selected section
    document.getElementById('admin-' + tabId).style.display = 'block';
}

// Initialize admin panel
function initAdmin() {
    showAdminTab('dashboard');
}

// Update showPage function to initialize admin
const originalShowPage = showPage;
showPage = function(pageId) {
    originalShowPage(pageId);
    
    // Initialize admin if admin page is shown
    if(pageId === 'admin') {
        initAdmin();
    }
};
// ======= END ADMIN FUNCTIONS ============

// Initialize
showPage('home');
updateCartDisplay();
		
		// Initialize
        showPage('home');
        updateCartDisplay();
    </script>
</body>
</html>