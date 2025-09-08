<section class="section">
  <div data-animation="default" data-collapse="medium" data-duration="400" data-easing="ease" data-easing2="ease" role="banner" class="navbar w-nav">
    <div class="w-container">
      <a href="{{ url('/') }}" class="w-nav-brand">
        <img src="{{ asset('images/Educure.png') }}" class="image-4" alt="Educure Logo">
      </a>
      <nav role="navigation" class="w-nav-menu">
        <a href="{{ url('/') }}" class="w-nav-link">Home</a>
        <a href="{{ url('/itemlist') }}" class="w-nav-link">Item</a>
        <a href="{{ route('login') }}" class="w-nav-link">Log in</a>
        <a href="{{ url('/register') }}" class="w-nav-link">Sign up</a>
      </nav>
      <div class="w-nav-button">
        <div class="icon-2 w-icon-nav-menu"></div>
      </div>
    </div>
  </div>
</section>
