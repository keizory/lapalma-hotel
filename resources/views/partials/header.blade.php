<header class="w-full fixed top-0 z-50 shadow-md">
  <!-- Top Bar -->
  <div class="bg-white relative flex items-center justify-center px-4 py-2">
    <!-- Logo di Tengah -->
    <a href="/" class="flex flex-col items-center">
      <img src="{{ asset('images/logo.png') }}" alt="La Palma Hotel" class="h-18">
      <p class="text-xs font-light tracking-wider" style="font-family: 'Times New Roman', serif; color: #C7B47E;">
        Bali's Essence of Luxury
      </p>
    </a>

   <!-- Tombol Register/Sign In -->
<div class="absolute right-6 top-1/2 -translate-y-1/2">
  <a href="{{ route('login') }}" 
    class="flex items-center gap-2 bg-yellow-600 text-white px-6 py-3 rounded-md 
             hover:bg-yellow-700 transition font-semibold shadow-lg tracking-wide">
    Register / Sign In
  </a>
</div>

  </div>

  <!-- Navigation Bar -->
  <div class="bg-[#433937]">
    <div class="container mx-auto flex items-center justify-between px-6 py-4">
      <div class="w-full">
        <nav id="navbar" class="flex justify-center space-x-8 text-white text-base font-regular" style="font-family: 'Montserrat', sans-serif;">
           <!-- scroll ke section -->
          <a href="{{ route('home') }}#home" class="nav-link hover:text-yellow-500">Home</a>
          <a href="{{ route('home') }}#" class="nav-link hover:text-yellow-500">Esencia La Palma</a>
          <a href="{{ route('home') }}#events" class="nav-link hover:text-yellow-500">Events and Occasions</a>
           <a href="{{ route('home') }}#testimonials" class="nav-link hover:text-yellow-500">Testimonials</a>

          <!-- pindah ke halaman lain -->
          <a href="{{ route('rooms.index') }}" class="nav-link hover:text-yellow-500">Rooms</a>
        
        </nav>
      </div>

      <!-- Hamburger button (mobile) -->
      <button id="menu-btn" class="md:hidden text-white focus:outline-none">☰</button>
    </div>

 
  </div>
</header>



<!-- Script -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");

    menuBtn.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });

    // Highlight active link on scroll
    const sections = document.querySelectorAll("section");
    const navLinks = document.querySelectorAll(".nav-link");

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            navLinks.forEach(link => {
              link.classList.remove("text-yellow-500", "font-semibold");
              if (link.getAttribute("href").substring(1) === entry.target.id) {
                link.classList.add("text-yellow-500", "font-semibold");
              }
            });
          }
        });
      },
      { threshold: 0.6 } // 60% dari section masuk viewport baru dianggap aktif
    );

    sections.forEach(section => observer.observe(section));
  });
</script>

<style>
  html {
    scroll-behavior: smooth;
  }
</style>
