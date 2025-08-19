<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rice Bowl Landing Page</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- Navbar -->
  <header>
    <div class="logo">Hieu<span>Bowl</span></div>
    <nav>
      <ul>
        <li><a href="#">Pho Noodle Soup</a></li>
        <li><a href="#">Rice Bowls</a></li>
        <li><a href="#">Salad Bowls</a></li>
        <li><a href="#">Sides</a></li>
        <li><a href="#">Beverages</a></li>
        <li><a href="#">Kids</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1><span>Rice</span> Bowl</h1>
      <p>Lorem ipsum is simply dummy text of the printing and typesetting industry...</p>
      <a href="#" class="btn-primary">Order Now</a>
    </div>
    <div class="hero-image">
      <img src="{{ asset('images/ricebowl.png') }}" alt="Rice Bowl">
    </div>

    <!-- Dekorasi -->
    <img src="{{ asset('images/leaf.png') }}" class="decor decor1" alt="Leaf">
    <img src="{{ asset('images/leaf.png') }}" class="decor decor2" alt="Leaf">
  </section>

  <!-- About Section -->
  <section class="about">
    <div class="about-img">
      <img src="{{ asset('images/ricebowl.png') }}" alt="Salad Bowl">
    </div>
    <div class="about-text">
      <h2>About <span>Hieu Bowl</span></h2>
      <p>Lorem ipsum is simply dummy text of the printing and typesetting industry...</p>
      <a href="#" class="btn-primary">View Our Menu</a>
    </div>
  </section>

  <!-- Menu Section -->
  <section class="menu">
    <h2>Our Menu</h2>
    <div class="menu-list">
      <div class="menu-item">
        <img src="{{ asset('images/ricebowl.png') }}" alt="Soup">
        <h3>Your Heading Here</h3>
        <p>Only $24.00</p>
        <a href="#" class="btn-secondary">Buy Now</a>
      </div>
      <div class="menu-item">
        <img src="{{ asset('images/ricebowl.png') }}" alt="Rice Bowl">
        <h3>Your Heading Here</h3>
        <p>Only $24.00</p>
        <a href="#" class="btn-secondary">Buy Now</a>
      </div>
      <div class="menu-item">
        <img src="{{ asset('images/ricebowl.png') }}" alt="Salad Bowl">
        <h3>Your Heading Here</h3>
        <p>Only $24.00</p>
        <a href="#" class="btn-secondary">Buy Now</a>
      </div>
    </div>
  </section>

  <!-- Testimonial -->
  <section class="testimonial">
    <div class="testimonial-box">
      <p>"Lorem ipsum dummy text of the printing and typesetting industry..."</p>
      <h4>Malte Kramar</h4>
      <span>@LuxuryPresence</span>
    </div>
  </section>

  <!-- Newsletter Section -->
  <section class="newsletter">
    <h2>Ready to get started?</h2>
    <form>
      <input type="email" placeholder="Enter your email address">
      <button type="submit">Get Started</button>
    </form>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-top">
      <div>
        <h4>About Us</h4>
        <p>Lorem ipsum dummy text of the printing and typesetting industry...</p>
      </div>
      <div>
        <h4>Contact</h4>
        <p>Jl. Example No. 123<br>Jakarta, Indonesia</p>
        <p>Email: support@example.com</p>
      </div>
      <div>
        <h4>Follow Us</h4>
        <p><a href="#">Instagram</a></p>
        <p><a href="#">Facebook</a></p>
        <p><a href="#">Twitter</a></p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2019 All rights reserved.</p>
    </div>
  </footer>

</body>
</html>
