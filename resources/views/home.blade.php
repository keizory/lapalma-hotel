@extends('layouts.app')

@section('content')

{{-- Hero Section --}}
<section id="home" class="relative h-[90vh] bg-cover bg-center" 
         style="background-image: url('{{ asset('images/la-palma.jpg') }}');"
         data-aos="fade-in">
  <!-- Overlay gradient -->
  <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/20"></div>

<!-- Konten -->
<div class="relative z-10 flex flex-col items-center justify-center h-full text-center text-white pt-20"
     style="font-family: 'Times New Roman', serif;" data-aos="zoom-in">
  <h2 class="text-sm tracking-[4px] mb-1 uppercase">Welcome to La Palma Hotel</h2>
  <h1 class="text-3xl md:text-5xl leading-tight">
    Experience Luxury in Paradise,<br>
    Where Every Stay Feels Like Home
  </h1>
</div>
</section>



{{-- Booking Form --}}
<section class="container mx-auto px-6 -mt-10 relative z-20" data-aos="fade-up">
  <form action="{{ route('rooms.index') }}" method="GET"
        class="bg-white shadow-2xl rounded-2xl flex items-center gap-6 p-6 backdrop-blur-lg"
        onsubmit="return validateForm()">
    
    <!-- Check In -->
    <div class="flex items-center gap-3 border-r pr-6" data-aos="fade-right">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#C7A07F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M8 7V3m8 4V3m-9 8h10m-11 8h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
      </svg>
      <div class="flex flex-col">
        <label class="text-xs text-gray-500">Check In</label>
        <input type="date" name="check_in" id="check_in"
               class="outline-none text-gray-700 w-40 font-medium" required>
      </div>
    </div>

    <!-- Check Out -->
    <div class="flex items-center gap-3 border-r pr-6" data-aos="fade-right" data-aos-delay="100">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#C7A07F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M8 7V3m8 4V3m-9 8h10m-11 8h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
      </svg>
      <div class="flex flex-col">
        <label class="text-xs text-gray-500">Check Out</label>
        <input type="date" name="check_out" id="check_out"
               class="outline-none text-gray-700 w-40 font-medium" required>
      </div>
    </div>

    <!-- Room -->
    <div class="flex items-center gap-3 border-r pr-6" data-aos="fade-right" data-aos-delay="200">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#C7A07F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M4 6h16M4 10h16M4 14h16M4 18h16" />
      </svg>
      <select name="room_type" id="room_type" 
              class="outline-none text-gray-700 bg-transparent font-medium" required>
        <option value="">-- Pilih Tipe Kamar --</option>
        <option value="deluxe">Deluxe Room</option>
        <option value="suite">Suite Room</option>
        <option value="presidential">Presidential Suite</option>
      </select>
    </div>

    <!-- Search Button -->
    <div class="ml-auto" data-aos="fade-left">
      <button type="submit"
              class="flex items-center gap-2 bg-yellow-600 text-white px-6 py-3 rounded-md 
                     hover:bg-yellow-700 transition font-semibold shadow-lg tracking-wide">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" 
             viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <span>Search Rooms</span>
      </button>
    </div>
  </form>
</section>

{{-- About Us --}}
<section id="about" class="py-24 bg-white" data-aos="fade-up">
  <div class="container mx-auto grid md:grid-cols-2 gap-16 items-center px-6">
    
    <!-- Left Image -->
    <div class="relative group" data-aos="zoom-in">
      <img src="{{ asset('images/about.jpg') }}" 
           alt="La Palma Hotel Bali" 
           class="shadow-2xl w-full h-[500px] object-cover transform transition duration-500 group-hover:scale-105">
      <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent rounded-2xl"></div>
    </div>

    <!-- Right Content -->
    <div class="flex flex-col justify-center" data-aos="fade-left">
      <h2 class="text-3xl md:text-3xl font-bold mb-6 text-gray-900"
        style="font-family: 'Times New Roman', serif;">
        ABOUT <span class="text-[#C7A07F]">LA PALMA</span>
      </h2>
      <p class="text-lg tracking-widest mb-6 text-[#C7A07F] uppercase font-medium"
         style="font-family: 'Montserrat', sans-serif;">
        Stay in Paradise, Feel the Warmth
      </p>
      <div class="w-20 h-1 bg-[#C7A07F] mb-6"></div>
      <p class="text-gray-700 leading-relaxed text-lg mb-6"
         style="font-family: 'Montserrat', sans-serif;">
        La Palma Hotel Bali menghadirkan pengalaman menginap penuh kemewahan dengan sentuhan tropis khas Bali. 
        Dibalut desain elegan berpadu fasilitas modern, setiap kamar diciptakan untuk memberikan kenyamanan dan privasi maksimal. 
        Dari sajian kuliner kelas dunia hingga pelayanan hangat dan personal, kami hadir untuk menjadikan setiap momen Anda tak terlupakan.
      </p>
      <blockquote class="italic text-xl text-gray-600 border-l-4 border-[#C7A07F] pl-4"
                  style="font-family: 'Playfair Display', serif;">
        “Where elegance meets comfort, and every stay feels like home.”
      </blockquote>
    </div>
  </div>
</section>

{{-- Facilities & Highlights --}}
<section id="facilities" class="py-24 bg-[#FDFBF9]" data-aos="fade-up">
  <div class="container mx-auto px-6 text-center">
    <h2 class="text-3xl md:text-3xl font-bold mb-6 text-gray-900"
        style="font-family: 'Times New Roman', serif;">
     LA PALMA HOTEL – <span class="text-[#C7A07F]">AN OASIS IN BALI</span>
    </h2>
    <div class="w-20 h-1 bg-[#C7A07F] mx-auto mb-10"></div>
    <p class="2xl mx-auto text-gray-600 mb-16 text-lg"
       style="font-family: 'Montserrat', sans-serif;">
      Temukan kenyamanan dan kemewahan di <span class="font-semibold text-[#C7A07F]">La Palma Hotel Bali</span>.  
      Nikmati fasilitas eksklusif dan pengalaman tak terlupakan di setiap sudut.
    </p>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-y-14 gap-x-10">
      @foreach ([ 
        ['star.svg','4-Star Resort','Nikmati standar kenyamanan premium dengan sentuhan khas Bali.'],
        ['location.svg','Strategic Location','Berada di kawasan eksotis Bali yang tenang dan eksklusif.'],
        ['cliff.svg','Cliffside View','Pemandangan menakjubkan dari tepi tebing dengan panorama laut.'],
        ['inclusive.svg','All-Inclusive','Paket lengkap kuliner & hiburan untuk kenyamanan Anda.'],
        ['exclusive.svg','Exclusive Area','Area private yang dirancang untuk pengalaman lebih personal.'],
        ['spa.svg','Luxury Spa','Relaksasi dengan perawatan spa khas Bali (biaya tambahan berlaku).'],
        ['fitness.svg','Fitness Center','Program kebugaran modern dengan fasilitas lengkap.'],
        ['kids.svg','Kids Zone','Area bermain dan aktivitas seru untuk anak-anak.'],
        ['sports.svg','Sports Area','Fasilitas olahraga lengkap untuk menjaga kebugaran Anda.'],
        ['shopping.svg','Shopping Area','Nikmati belanja eksklusif tanpa harus meninggalkan hotel.'],
      ] as $f)
        <div class="flex flex-col items-center text-center" data-aos="fade-up">
          <img src="{{ asset('images/' . $f[0]) }}" alt="{{ $f[1] }}"
               class="w-16 h-16 mb-4">
          <h3 class="text-base font-semibold mb-1"
              style="color:#1A1A1A; font-family: 'Montserrat', sans-serif;">
            {{ $f[1] }}
          </h3>
          <p class="text-gray-600 text-sm max-w-[220px]"
             style="font-family: 'Montserrat', sans-serif;">
            {{ $f[2] }}
          </p>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Events & Occasions --}}
<section id="events" class="bg-[#FDFBF9] py-24">
  <div class="container mx-auto px-6 text-center">
    <!-- Title -->
    <h2 class="text-3xl md:text-3xl font-bold mb-6 text-gray-900"
        style="font-family: 'Times New Roman', serif;" data-aos="fade-up">
        EVENTS – <span class="text-[#C7A07F]">& OCCASIONS</span>
    </h2>
    <div class="w-20 h-1 bg-[#C7A07F] mx-auto mb-10" data-aos="fade-up" data-aos-delay="100"></div>

    <p class="max-w-2xl mx-auto text-gray-600 mb-16 text-lg"
       style="font-family: 'Montserrat', sans-serif;"
       data-aos="fade-up" data-aos-delay="200">
      Dari momen pribadi hingga acara besar, 
      <span class="text-[#C7A07F] font-semibold">La Palma Hotel</span> 
      adalah destinasi sempurna untuk setiap perayaan berkesan.
    </p>

    <div class="grid md:grid-cols-3 gap-10">
      @foreach ([ 
        ['event-wedding.jpg','Romantic Bali Wedding','Rayakan hari bahagiamu dengan nuansa romantis Bali. Ballroom megah dan dekorasi elegan siap menemani momen spesial.'],
        ['event-corporate.jpg','Business Excellence','Ruang meeting modern dengan fasilitas lengkap. Cocok untuk konferensi, seminar, dan gathering perusahaan.'],
        ['event-private.jpg','Exclusive Celebration','Nikmati pesta eksklusif bersama orang terdekat. Suasana hangat dan pelayanan istimewa siap menemani malam Anda.'],
      ] as $i => $e)
      <div class="bg-white overflow-hidden shadow-md hover:shadow-xl transition transform hover:-translate-y-2 hover:scale-105 duration-500 flex flex-col"
           data-aos="fade-up" data-aos-delay="{{ $i * 200 }}">
        
        <!-- Gambar -->
        <img src="{{ asset('images/'.$e[0]) }}" alt="{{ $e[1] }}" class="w-full h-56 object-cover">

        <!-- Konten -->
        <div class="p-6 flex flex-col flex-grow justify-between">
          <div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3"
                style="font-family: 'Playfair Display', serif;">
              {{ $e[1] }}
            </h3>
            <p class="text-gray-600 text-sm leading-relaxed"
               style="font-family: 'Montserrat', sans-serif;">
              {{ $e[2] }}
            </p>
          </div>

          <div class="mt-6 text-left">
            <a href="#contact" 
               class="inline-block px-5 py-2 bg-[#C7A07F] text-white font-semibold rounded-md shadow hover:bg-[#a98263] transition duration-300 ease-in-out"
               style="font-family: 'Montserrat', sans-serif;">
              More Info
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- gallery --}}
<section id="gallery" class="bg-[#FDFBF9] py-24">
  <div class="container mx-auto px-6 text-center">
    <!-- Title -->
    <h2 class="text-3xl md:text-3xl font-bold mb-4 text-gray-900"
        style="font-family: 'Times New Roman', serif;" data-aos="fade-up">
      EXPLORE OUR – <span class="text-[#C7A07F]">GALLERY</span>
    </h2>
    <p class="text-gray-600 max-w-2xl mx-auto mb-10 text-lg"
       style="font-family: 'Times New Roman', serif;" data-aos="fade-up" data-aos-delay="100">
      Koleksi momen indah dari La Palma Hotel – dari kamar mewah, kolam renang spektakuler,
      hingga fasilitas olahraga terbaik untuk pengalaman tak terlupakan.
    </p>
    <div class="w-20 h-1 bg-[#C7A07F] mx-auto mb-12" data-aos="fade-up" data-aos-delay="200"></div>

    <!-- Grid Gallery -->
    <div class="space-y-4">

      <!-- Baris 1: 3 Gambar -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="overflow-hidden shadow-md">
          <img src="{{ asset('images/room.jpg') }}" alt="Room" class="w-full h-full object-cover">
        </div>
        <div class="overflow-hidden shadow-md">
          <img src="{{ asset('images/pool.jpg') }}" alt="Main Pool" class="w-full h-full object-cover">
        </div>
        <div class="overflow-hidden shadow-md">
          <img src="{{ asset('images/aerial-view.jpg') }}" alt="Aerial View" class="w-full h-full object-cover">
        </div>
      </div>

      <!-- Baris 2: 2 Gambar -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="overflow-hidden shadow-md">
          <img src="{{ asset('images/gym.jpg') }}" alt="Gym" class="w-full h-full object-cover">
        </div>
        <div class="overflow-hidden shadow-md">
          <img src="{{ asset('images/pool.jpg') }}" alt="Volleyball Pool" class="w-full h-full object-cover">
        </div>
      </div>

    </div>
  </div>
</section>

{{-- Featured Services --}}
{{-- Featured Services --}}
<section id="featured-services" class="py-24 bg-white">
  <div class="container mx-auto px-6 text-center">
    <h2 class="text-4xl font-bold mb-6 text-gray-900" style="font-family: 'Playfair Display', serif;">
      Featured Services at La Palma Hotel
    </h2>
    <p class="text-gray-600 mb-12 text-lg" style="font-family: 'Montserrat', sans-serif;">
      Explore our exclusive services designed to make your stay unforgettable. From relaxing day passes to special promotions, there’s something for everyone.
    </p>

    {{-- Carousel --}}
    <div class="relative overflow-hidden">
      <div id="service-slides" class="flex transition-transform duration-700 ease-in-out">
        @php
          $services = [
            ['img'=>'service1.jpg','name'=>'Gym Area'],
            ['img'=>'service2.jpg','name'=>'Swimming Pool'],
            ['img'=>'service3.jpg','name'=>'Spa & Wellness'],
            ['img'=>'service4.jpg','name'=>'Private Dining'],
            ['img'=>'service5.jpg','name'=>'Adventure Tours'],
            ['img'=>'service6.jpg','name'=>'Yoga Classes'],
            ['img'=>'service7.jpg','name'=>'Beach Activities'],
            ['img'=>'service8.jpg','name'=>'Local Experiences'],
            ['img'=>'service9.jpg','name'=>'Lounge & Bar'],
          ];
        @endphp

        @foreach($services as $s)
        <div class="w-1/3 flex-shrink-0 p-2 relative group">
          <img src="{{ asset('images/'.$s['img']) }}" 
               alt="{{ $s['name'] }}" 
               class="w-full h-56 object-cover rounded-2xl shadow-md">
          {{-- Tooltip --}}
          <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-black text-white text-sm px-3 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
            {{ $s['name'] }}
          </div>
        </div>
        @endforeach
      </div>

      {{-- Bullets --}}
      <div class="flex justify-center mt-6 space-x-3">
        <button class="w-4 h-4 rounded-full bg-gray-400" data-slide="0"></button>
        <button class="w-4 h-4 rounded-full bg-gray-400" data-slide="1"></button>
        <button class="w-4 h-4 rounded-full bg-gray-400" data-slide="2"></button>
      </div>

      {{-- Prev / Next Buttons --}}
      <button id="prev-slide" class="absolute left-0 top-1/2 -translate-y-1/2 bg-[#C7A07F]/80 text-white px-4 py-2 rounded-r-md hover:bg-[#a98263]/80 transition">‹</button>
      <button id="next-slide" class="absolute right-0 top-1/2 -translate-y-1/2 bg-[#C7A07F]/80 text-white px-4 py-2 rounded-l-md hover:bg-[#a98263]/80 transition">›</button>
    </div>
  </div>
</section>

@push('scripts')
<script>
  const slides = document.getElementById('service-slides');
  const bullets = document.querySelectorAll('#featured-services button[data-slide]');
  const prevBtn = document.getElementById('prev-slide');
  const nextBtn = document.getElementById('next-slide');
  const totalSlides = bullets.length; // 3 bullets
  let currentIndex = 0;

  function goToSlide(index) {
    slides.style.transform = `translateX(-${index * 100}%)`;
    bullets.forEach(b => b.classList.remove('bg-gray-800'));
    bullets[index].classList.add('bg-gray-800');
    currentIndex = index;
  }

  bullets.forEach((btn, idx) => btn.addEventListener('click', () => goToSlide(idx)));
  prevBtn.addEventListener('click', () => goToSlide((currentIndex - 1 + totalSlides) % totalSlides));
  nextBtn.addEventListener('click', () => goToSlide((currentIndex + 1) % totalSlides));

  // Set default active bullet
  goToSlide(0);
</script>
@endpush


@push('scripts')
<script>
  const slides = document.getElementById('service-slides');
  const bullets = document.querySelectorAll('#featured-services button[data-slide]');
  const prevBtn = document.getElementById('prev-slide');
  const nextBtn = document.getElementById('next-slide');
  const totalSlides = bullets.length; // 3 bullets
  let currentIndex = 0;

  function goToSlide(index) {
    slides.style.transform = `translateX(-${index * 100}%)`;
    bullets.forEach(b => b.classList.remove('bg-gray-800'));
    bullets[index].classList.add('bg-gray-800');
    currentIndex = index;
  }

  bullets.forEach((btn, idx) => {
    btn.addEventListener('click', () => goToSlide(idx));
  });

  prevBtn.addEventListener('click', () => {
    const nextIndex = (currentIndex - 1 + totalSlides) % totalSlides;
    goToSlide(nextIndex);
  });

  nextBtn.addEventListener('click', () => {
    const nextIndex = (currentIndex + 1) % totalSlides;
    goToSlide(nextIndex);
  });

  // Set default active bullet
  goToSlide(0);
</script>
@endpush



{{-- Testimonials --}}
<section id="testimonials" class="py-20 bg-gray-50" data-aos="fade-up">
  <div class="container mx-auto px-6 text-center">
     <!-- Title -->
   <h2 class="text-3xl md:text-3xl font-bold mb-6 text-gray-900"
    style="font-family: 'Times New Roman', serif;" data-aos="fade-up">
    WHAT OUR GUESTS – <span class="text-[#C7A07F]">SAY</span>
</h2>

<p class="max-w-2xl mx-auto text-gray-600 mb-12 text-lg"
   style="font-family: 'Times New Roman', serif;" 
   data-aos="fade-up" data-aos-delay="100">
   Suara para tamu adalah cerminan pengalaman terbaik kami. 
   Dari pelayanan hangat hingga kenyamanan fasilitas, 
   inilah cerita nyata dari mereka yang pernah menginap di 
   <span class="text-[#C7A07F] font-semibold">La Palma Hotel</span>.
</p>

 
    @php
      $testimonials = [
        ['guest1.jpg','Staying at La Palma was an unforgettable experience. The staff were incredibly kind and the views were breathtaking.','Emily R.'],
        ['guest2.jpg','The best resort I’ve ever been to! Clean, luxurious, and the food was absolutely delicious.','Michael T.'],
        ['guest3.jpg','Perfect getaway spot. Highly recommended for anyone looking for relaxation and adventure.','Sophia L.'],
      ];
    @endphp

    <div class="grid md:grid-cols-3 gap-10">
      @foreach ($testimonials as $t)
        <div class="bg-white  shadow-lg p-8 hover:shadow-2xl transition transform hover:-translate-y-2"
             data-aos="flip-left">
          <img src="{{ asset('images/' . $t[0]) }}" alt="Guest {{ $t[2] }}"
               class="w-20 h-20 rounded-full mx-auto mb-4 object-cover border-4 border-indigo-100">
          <p class="italic text-gray-700 mb-4">“{{ $t[1] }}”</p>
          <h4 class="font-semibold text-gray-800">{{ $t[2] }}</h4>
        </div>
      @endforeach
    </div>
  </div>
</section>

@endsection

@push('scripts')
<!-- AOS Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ 
    duration: 1000, 
    once: false, // biar bisa muncul setiap kali di-scroll
    mirror: true // animasi juga muncul pas scroll balik ke atas
  });

  // Validasi Booking Form
  const checkIn = document.getElementById("check_in");
  const checkOut = document.getElementById("check_out");

  if (checkIn && checkOut) {
    checkIn.addEventListener("change", function () {
      checkOut.min = checkIn.value;
    });
  }

  function validateForm() {
    let checkInDate = new Date(checkIn.value);
    let checkOutDate = new Date(checkOut.value);
    if (checkOutDate <= checkInDate) {
      alert("Tanggal check-out harus setelah tanggal check-in!");
      return false;
    }
    return true;
  }
</script>
@endpush
