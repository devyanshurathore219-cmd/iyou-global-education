<?php include('admin/config/database.php');
?>


<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>iYou Global Education</title>
  <meta
    name="description"
    content="Expert guidance for students looking to study abroad. Counselling, admissions, visa, and accommodation support." />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Poppins:wght@500;600;700;800&display=swap"
    rel="stylesheet" />

  <!-- Icons -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <!-- AOS Animation CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

  <!-- Swiper CSS -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              50: "#fff7ed",
              100: "#ffedd5",
              500: "#f0873b",
              600: "#ea580c",
              700: "#c2410c",
              900: "#7c2d12",
            },
            primary: {
              50: "#fff7ed",
              100: "#ffedd5",
              200: "#fed7aa",
              500: "#f0873b",
              600: "#ea580c",
              700: "#c2410c",
              800: "#9a3412",
              900: "#7c2d12",
            },
            slate: {
              50: "#f7f6f9",
              100: "#efebf3",
              200: "#dcd6e4",
              300: "#c4bace",
              400: "#9f8fb0",
              500: "#7e6d94",
              600: "#5d4d7e",
              700: "#4a3b69",
              800: "#392a54",
              900: "#392a54",
            },
            black: {
              50: "#000000",
            },
          },
          fontFamily: {
            sans: ["Inter", "sans-serif"],
            serif: ["Playfair Display", "serif"],
            heading: ["Poppins", "sans-serif"],
          },
          animation: {
            "fade-in-up": "fadeInUp 0.8s ease-out",
            blob: "blob 7s infinite",
            "infinite-scroll": "infinite-scroll 40s linear infinite",
            "vertical-scroll": "vertical-scroll 20s linear infinite",
          },
          keyframes: {
            fadeInUp: {
              "0%": {
                opacity: "0",
                transform: "translateY(20px)"
              },
              "100%": {
                opacity: "1",
                transform: "translateY(0)"
              },
            },
            blob: {
              "0%": {
                transform: "translate(0px, 0px) scale(1)"
              },
              "33%": {
                transform: "translate(30px, -50px) scale(1.1)"
              },
              "66%": {
                transform: "translate(-20px, 20px) scale(0.9)"
              },
              "100%": {
                transform: "translate(0px, 0px) scale(1)"
              },
            },
            "infinite-scroll": {
              from: {
                transform: "translateX(0)"
              },
              to: {
                transform: "translateX(-100%)"
              },
            },
            "vertical-scroll": {
              from: {
                transform: "translateY(0)"
              },
              to: {
                transform: "translateY(-100%)"
              },
            },
          },
        },
      },
    };
  </script>

  <style>
    html, body {
        overflow-x: hidden;
        width: 100%;
        margin: 0;
        padding: 0;
      }
        
    body {
      background: linear-gradient(135deg,
          #fff7ed 0%,
          #ffffff 50%,
          #fff7ed 100%);
      min-height: 100vh;
      color: #392a54;
    }

    .glass-nav {
      background: rgba(255, 255, 255, 0.95);
      -webkit-backdrop-filter: blur(10px);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(240, 135, 59, 0.15);
      transition: all 0.3s ease;
    }

    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }

    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    /* Hover pause for scrolling animations */
    .pause:hover {
      animation-play-state: paused;
    }

    /* Custom scrollbar for news section */
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #f0873b;
      border-radius: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: #ea580c;
    }

    .modal {
      transition: opacity 0.3s ease, visibility 0.3s ease;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
    }

    .modal.active {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
    }

    .modal-content {
      transform: scale(0.95);
      transition: transform 0.3s ease;
    }

    .modal.active .modal-content {
      transform: scale(1);
    }

    /* Custom scrollbar for course tags inside modal */
    .course-tags::-webkit-scrollbar {
      height: 4px;
    }

    .course-tags::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    .course-tags::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    /* Dropdown specific styles */
    .dropdown:hover .dropdown-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    /* Swiper Navigation Customization */
    .swiper-button-next,
    .swiper-button-prev {
      color: #ea580c;
      /* primary-600 */
      background: white;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .swiper-button-next:after,
    .swiper-button-prev:after {
      font-size: 18px;
      font-weight: bold;
    }

    .swiper-button-next:hover,
    .swiper-button-prev:hover {
      background: #fff7ed;
      /* brand-50 */
    }

    /* Ensure arrows are visible on mobile and positioned correctly */
    @media (max-width: 640px) {

      .swiper-button-next,
      .swiper-button-prev {
        width: 32px;
        height: 32px;
      }

      .swiper-button-next:after,
      .swiper-button-prev:after {
        font-size: 14px;
      }
    }
  </style>
</head>

<body class="font-sans text-slate-800 antialiased overflow-x-hidden">
  <!-- HEADER -->
  <header
    id="main-header"
    class="fixed w-full top-0 z-50 transition-all duration-300 bg-white/80 shadow-sm backdrop-blur-sm">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-20">
        <!-- Logo -->
        <a
          href="index.php"
          class="flex-shrink-0 flex items-center gap-2 cursor-pointer">
          <div
            class="flex-shrink-0 flex items-center gap-2 cursor-pointer"
            onclick="window.scrollTo(0,0)">
            <img
              src="logo\iYou Transparent logo with Canva_1500px_08.png"
              alt="iYou Global Education"
              class="h-12 w-auto object-contain" />
          </div>
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex space-x-6 items-center">
            <!-- About Us (Fixed ID) -->
            <div class="relative group dropdown">
              <a href="#About Us" class="flex items-center text-slate-600 hover:text-primary-600 font-medium transition cursor-pointer">
                About Us
              </a>
            </div>

            <!-- Services Dropdown -->
            <div class="relative group dropdown">
              <a href="#services" class="flex items-center text-slate-600 hover:text-primary-600 font-medium transition cursor-pointer">
                Services <i class="fa-solid fa-chevron-down text-xs ml-1 transition-transform"></i>
              </a>
              <div class="dropdown-menu absolute left-1/2 -translate-x-1/2 mt-0 w-60 bg-white rounded-lg shadow-xl border border-orange-100 opacity-0 invisible transition-all duration-200 transform translate-y-0.5 pointer-events-none group-hover:pointer-events-auto z-50">
                <div class="p-1">
                  <a href="#services" class="block px-4 py-2 text-sm text-slate-700 hover:bg-orange-50 hover:text-primary-600 rounded-md transition">Education</a>
                  <a href="#medical-partner" class="block px-4 py-2 text-sm text-slate-700 hover:bg-orange-50 hover:text-primary-600 rounded-md transition">Medical Tourism</a>
                </div>
              </div>
            </div>

            <!-- Countries Dropdown -->
            <div class="relative group dropdown">
              <a href="#destinations" class="flex items-center text-slate-600 hover:text-primary-600 font-medium transition cursor-pointer">
                Countries <i class="fa-solid fa-chevron-down text-xs ml-1 transition-transform"></i>
              </a>
              <div class="dropdown-menu absolute left-1/2 -translate-x-1/2 mt-0 w-60 bg-white rounded-lg shadow-xl border border-orange-100 opacity-0 invisible transition-all duration-200 transform translate-y-0.5 pointer-events-none group-hover:pointer-events-auto z-50">
                <div class="p-1">
                  <a href="#destinations" class="block px-4 py-2 text-sm text-slate-700 hover:bg-orange-50 hover:text-primary-600 rounded-md transition">Top Destinations</a>
                  <a href="FDpage.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-orange-50 hover:text-primary-600 rounded-md transition">View All Destinations</a>
                </div>
              </div>
            </div>

            <a href="#testimonials" class="text-slate-600 hover:text-primary-600 font-medium transition">Stories</a>
            <a href="#blog" class="text-slate-600 hover:text-primary-600 font-medium transition">News & Updates</a>
            <a href="#blog" class="text-slate-600 hover:text-primary-600 font-medium transition">Blog</a>
          </nav>

        <!-- CTA & Mobile Toggle -->
        <div class="flex items-center gap-4">
          <button
            onclick="openAssessmentModal()"
            class="hidden md:block bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 text-white px-6 py-2.5 rounded-full font-semibold shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 text-sm">
            Free Assessment
          </button>

          <!-- Mobile Menu Button -->
          <button
            id="mobile-menu-btn"
            type="button"
            title="Open mobile menu"
            class="md:hidden text-slate-700 focus:outline-none p-2 hover:text-primary-600 transition">
            <i class="fa-solid fa-bars text-2xl"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Menu (UPDATED) -->
    <div
      id="mobile-menu"
      class="hidden md:hidden bg-white border-t border-orange-100 absolute w-full shadow-lg left-0 z-40">
      <div class="px-4 pt-2 pb-6 space-y-1">

        <!-- About Us Dropdown -->
        <div class="relative group dropdown">
              <a href="#About Us" class="flex justify-between items-center w-full text-left px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50">
                About Us
              </a>
            </div>

        <!-- Services Dropdown -->
        <div>
          <button onclick="toggleMobileSubmenu('mobile-services')" class="flex justify-between items-center w-full text-left px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50">
            Services
            <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" id="icon-mobile-services"></i>
          </button>
          <div id="mobile-services" class="hidden pl-6 space-y-1">
            <a href="#services" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-600 hover:text-primary-600 hover:bg-orange-50">Education</a>
            <a href="#medical-partner" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-600 hover:text-primary-600 hover:bg-orange-50">Medical Tourism</a>
          </div>
        </div>

        <!-- Countries Dropdown -->
        <div>
          <button onclick="toggleMobileSubmenu('mobile-countries')" class="flex justify-between items-center w-full text-left px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50">
            Countries
            <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" id="icon-mobile-countries"></i>
          </button>
          <div id="mobile-countries" class="hidden pl-6 space-y-1">
            <a href="#destinations" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-600 hover:text-primary-600 hover:bg-orange-50">View All Destinations</a>
            <a href="FDpage.html" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-600 hover:text-primary-600 hover:bg-orange-50">Why Study Abroad? (Page)</a>
          </div>
        </div>

        <!-- Direct Links -->
        <a
          href="#testimonials"
          class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50">Stories</a>
        <a
          href="#events-section"
          class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50">News & Updates</a>
        <a
          href="#blog"
          class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50">Blog</a>

        <button
          onclick="openAssessmentModal()"
          class="w-full mt-4 bg-primary-600 text-white px-4 py-3 rounded-lg font-semibold shadow-md hover:bg-primary-700 transition">
          Start Free Assessment
        </button>
      </div>
    </div>
  </header>

  <main class="pt-20">
    <!-- HERO SECTION -->
    <section id="#" class="relative overflow-hidden">
      <div
        class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-orange-100 opacity-60 blur-3xl animate-blob"></div>
      <div
        class="absolute bottom-0 left-0 -ml-20 -mb-20 w-72 h-72 rounded-full bg-yellow-100 opacity-60 blur-3xl animate-blob animation-delay-2000"></div>

      <div
        class="container mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 lg:pt-24 lg:pb-32 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <!-- Content -->
          <div data-aos="fade-up" data-aos-duration="1000">
            <span
              class="inline-block py-1 px-3 rounded-full bg-orange-100 text-primary-700 text-sm font-semibold mb-6 border border-orange-200">
              <span class="font-bold">i</span><span class="text-black-50">-gniting</span> <span class="font-bold">Y</span><span class="text-black-50">-our</span> <span class="font-bold">O</span><span class="text-black-50">-pportunities</span> <span class="font-bold">U</span><span class="text-black-50">-niversally</span>
            </span>
            <h1
              class="text-4xl lg:text-6xl font-bold font-serif text-slate-900 leading-tight mb-6">
              Your Journey to <br />
              <span
                class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-yellow-500">Global Education</span>
              Starts Here
            </h1>
            <p class="text-lg text-slate-600 mb-8 max-w-lg leading-relaxed">
              Providing comprehensive guidance from university selection to arrival.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
              <button
                onclick="openAssessmentModal()"
                class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3.5 rounded-full font-semibold shadow-lg hover:shadow-orange-500/30 transition transform hover:-translate-y-1 text-center">
                Start Free Assessment
              </button>
              <a
                href="#destinations"
                class="group flex items-center justify-center gap-2 bg-white border border-orange-200 hover:border-primary-600 text-slate-700 hover:text-primary-600 px-8 py-3.5 rounded-full font-semibold transition shadow-sm">
                Explore Countries
                <i
                  class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
              </a>
            </div>
          </div>

          <!-- Visual / Lottie -->
          <div
            class="relative flex justify-center lg:justify-end"
            data-aos="fade-left"
            data-aos-delay="200">
            <div class="w-full max-w-lg relative">
              <div
                class="absolute inset-0 bg-gradient-to-r from-orange-200 to-yellow-100 rounded-full blur-2xl opacity-40 transform scale-90"></div>

              <!-- Lottie Player -->
              <lottie-player
                src="https://assets2.lottiefiles.com/packages/lf20_jcikwtux.json"
                background="transparent"
                speed="1"
                style="width: 100%; height: auto"
                loop
                autoplay>
              </lottie-player>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TRUST BAR / STATS -->
    <section
      id="trust-bar"
      class="bg-white/60 backdrop-blur-sm border-b border-orange-100 py-10">
      <div class="container mx-auto px-4">
        <div
          class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-orange-100">
          <div class="p-2" data-aos="zoom-in" data-aos-delay="0">
            <div
              class="text-3xl lg:text-4xl font-bold text-primary-600 mb-1"
              data-target="100000">
              0
            </div>
            <p
              class="text-sm font-medium text-slate-500 uppercase tracking-wide">
              Course Options
            </p>
          </div>
          <div class="p-2" data-aos="zoom-in" data-aos-delay="100">
            <div
              class="text-3xl lg:text-4xl font-bold text-primary-600 mb-1"
              data-target="10000">
              0
            </div>
            <p
              class="text-sm font-medium text-slate-500 uppercase tracking-wide">
              Students Assisted
            </p>
          </div>
          <div class="p-2" data-aos="zoom-in" data-aos-delay="200">
            <div
              class="text-3xl lg:text-4xl font-bold text-primary-600 mb-1"
              data-target="1000">
              0
            </div>
            <p
              class="text-sm font-medium text-slate-500 uppercase tracking-wide">
              University Network
            </p>
          </div>
          <div class="p-2" data-aos="zoom-in" data-aos-delay="300">
            <div
              class="text-3xl lg:text-4xl font-bold text-primary-600 mb-1"
              data-target="48">
              0
            </div>
            <p
              class="text-sm font-medium text-slate-500 uppercase tracking-wide">
              Country Representing
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- About Us Summary -->
    <section id="About Us" class="py-20">
      <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-center gap-12">
          <!-- Content -->
          <div class="lg:w-1/2" data-aos="fade-right">
            <h4
              class="text-primary-600 font-bold uppercase tracking-widest mb-2 text-sm">
              About Us
            </h4>
            <h2
              class="font-heading text-3xl lg:text-4xl font-bold text-slate-900 mb-6">
              Who We Are
            </h2>
            <p class="text-gray-600 mb-6 leading-relaxed">
              Operating successfully since 2019, iYou Global Education is on a
              mission to simplify the study abroad journey for students
              globally. We believe in transparency and personalized guidance.
            </p>

            <ul class="space-y-4 mb-8">
              <li class="flex items-start">
                <i class="fas fa-check-circle text-primary-500 mt-1 mr-3"></i>
                <div>
                  <strong class="text-gray-800">Core Values:</strong>
                  <span class="text-gray-600 block">Integrity, Transparency, Student-Centric approach.
                  </span>
                </div>
              </li>
              <li class="flex items-start">
                <i class="fas fa-eye text-primary-500 mt-1 mr-3"></i>
                <div>
                  <strong class="text-gray-800">Our Vision:</strong>
                  <span class="text-gray-600 block">
                    To build a premier platform for Career Evolution that germinates
                    from Empowerment through Education Across Borders..
                  </span>
                </div>
              </li>
              <li class="flex items-start">
                <i class="fas fa-bullseye text-primary-500 mt-1 mr-3"></i>
                <div>
                  <strong class="text-gray-800">Our Mission:</strong>
                  <span class="text-gray-600 block">
                    • To provide futuristic career guidance that paves the path to success.<br>
                    • To remain a trusted brand and a lifelong mentor.<br>
                    • To build a platform that enables Education Empowering Transitions..
                  </span>
                </div>
              </li>
            </ul>

            <a
              href="AboutPage.html"
              class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-8 py-3.5 rounded-full font-bold shadow-lg shadow-orange-200 transition transform hover:-translate-y-1">
              Explore More 
            </a>
          </div>

          <!-- Image -->
          <div class="lg:w-1/2" data-aos="fade-left">
            <div
              class="relative rounded-2xl overflow-hidden shadow-2xl shadow-orange-100">
              <img
                src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                alt="iYou Global Education Team"
                class="w-full h-auto transform hover:scale-105 transition-transform duration-700" />
              <div
                class="absolute bottom-0 left-0 bg-white p-6 rounded-tr-2xl border-t border-r border-orange-50">
                <p class="font-heading font-bold text-primary-600 text-lg">
                  Your Success,
                </p>
                <p class="text-gray-500 text-sm">Our Priority</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section
      class="py-20 bg-gradient-to-r from-orange-500 to-orange-600 text-white relative overflow-hidden">
      <div
        class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-white opacity-20 rounded-full blur-2xl"></div>
      <div
        class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 bg-yellow-300 opacity-20 rounded-full blur-2xl"></div>
      <div
        class="absolute top-1/2 left-1/4 w-32 h-32 bg-white opacity-10 rounded-full blur-xl"></div>

      <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
          <h2 class="font-heading text-3xl lg:text-4xl font-bold text-white">
            Why iYou Global Education?
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="text-center" data-aos="fade-up" data-aos-delay="0">
            <div
              class="w-16 h-16 mx-auto bg-white text-orange-600 rounded-full flex items-center justify-center text-2xl mb-4 shadow-lg">
              <i class="fas fa-user-tie"></i>
            </div>
            <h4 class="font-bold text-lg mb-2">Experienced Counsellors</h4>
            <p class="text-orange-50 text-sm">
              Years of expertise in guiding students.
            </p>
          </div>
          <div class="text-center" data-aos="fade-up" data-aos-delay="100">
            <div
              class="w-16 h-16 mx-auto bg-white text-orange-600 rounded-full flex items-center justify-center text-2xl mb-4 shadow-lg">
              <i class="fas fa-building-columns"></i>
            </div>
            <h4 class="font-bold text-lg mb-2">University Partnerships</h4>
            <p class="text-orange-50 text-sm">
              Direct ties with global institutions.
            </p>
          </div>
          <div class="text-center" data-aos="fade-up" data-aos-delay="200">
            <div
              class="w-16 h-16 mx-auto bg-white text-orange-600 rounded-full flex items-center justify-center text-2xl mb-4 shadow-lg">
              <i class="fas fa-check-double"></i>
            </div>
            <h4 class="font-bold text-lg mb-2">High Visa Success</h4>
            <p class="text-orange-50 text-sm">
              Proven track record of approvals.
            </p>
          </div>
          <div class="text-center" data-aos="fade-up" data-aos-delay="300">
            <div
              class="w-16 h-16 mx-auto bg-white text-orange-600 rounded-full flex items-center justify-center text-2xl mb-4 shadow-lg">
              <i class="fas fa-heart"></i>
            </div>
            <h4 class="font-bold text-lg mb-2">Personalized Guidance</h4>
            <p class="text-orange-50 text-sm">
              Tailored solutions for every student.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- SERVICES SUMMARY -->
    <section id="services" class="py-20 bg-orange-50/50">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
          <h2
            class="text-primary-600 font-semibold tracking-wide uppercase text-sm mb-2">
            Our Expertise
          </h2>
          <h2
            class="text-3xl md:text-4xl font-serif font-bold text-slate-900 mb-4">
            We cover the entire journey for both Study-in-India and Study
            Abroad
          </h2>
          <p class="text-slate-600">
            At iYou Global Education, we are strategically positioned as the
            essential bridge between India and the rest of the world. Our team
            of highly skilled professionals brings over 30+ years of
            collective experience to offer a holistic environment for all your
            academic and professional needs.
          </p>
        </div>
<script>
  const servicesData = <?= json_encode($servicesDataFromDB) ?>;
</script>

       <?php
$services = mysqli_query($conn,"
 SELECT * FROM services 
WHERE status='active'
ORDER BY order_no ASC, id DESC

");
?>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

<?php while($s = mysqli_fetch_assoc($services)): ?>
  <div  class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl hover:shadow-orange-100 transition duration-300 group border border-orange-50"
              data-aos="fade-up"
              data-aos-delay="400">
    <div class="w-14 h-14 bg-orange-50 text-primary-600 rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:bg-primary-600 group-hover:text-white transition">
      <i class="<?= $s['icon'] ?>"></i>
    </div>

    <h3 class="text-xl font-bold"><?= $s['title'] ?></h3><br>
    
    <p class="text-slate-600 text-sm"><?= $s['short_desc'] ?></p>

    <button
      onclick="openServiceModal(<?= $s['id'] ?>)"
      class="text-primary-600 font-semibold text-sm mt-4">
      Learn more →
    </button>
  </div>
<?php endwhile; ?>

</div>

      </div>
    </section>

    <!-- PARTNERS (Marquee) -->
    <section id="partners" class="py-12 bg-white border-y border-orange-100">
      <div class="container mx-auto px-4 mb-8">
        <h2
          class="text-center text-xl font-bold text-slate-800 uppercase tracking-widest">
          Our Top Partner Universities
        </h2>
      </div>

      <!-- Infinite Scroll Container -->
      <div
        class="w-full inline-flex flex-nowrap overflow-hidden [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]">
        <ul
          class="flex items-center justify-center md:justify-start [&_li]:mx-8 [&_img]:max-w-none animate-infinite-scroll">
          <li>
            <img
              src="https://fundit.fr/sites/default/files/actors/2708-universite-nationale-singapour-nus.png"
              alt="Harvard University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Harvard'" />
          </li>
          <li>
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQSTZ2KVwz_36-B2bMxByvuMRO-nMSikqzFUw&s"
              alt="MIT"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=MIT'" />
          </li>
          <li>
            <img
              src="https://www.graduatesfirst.com/wp-content/uploads/2023/12/UNSW-2623494.jpg"
              alt="Stanford University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Stanford'" />
          </li>
          <li>
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTcIu8mdfbJ4BGr5hc_xN3ZVHT2XKJ1x2PNug&s"
              alt="University of Oxford"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Oxford'" />
          </li>
          <li>
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROZYiGXr6_wEXOvrfKDZMmGCoGcn8ogKdygw&s"
              alt="University of Cambridge"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Cambridge'" />
          </li>
          <li>
            <img
              src="https://ruizbaier.github.io/monash-transp.png"
              alt="Yale University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Yale'" />
          </li>
          <li>
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQAxxHOHF9ck8YjPsl7bDJIb8J7tqoQE25_-Q&s"
              alt="Columbia University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Columbia'" />
          </li>
          <li>
            <img
              src="https://wp.logos-download.com/wp-content/uploads/2016/12/University_of_Bristol_logo.png?dl"
              alt="Princeton University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Princeton'" />
          </li>
        </ul>
        <ul
          class="flex items-center justify-center md:justify-start [&_li]:mx-8 [&_img]:max-w-none animate-infinite-scroll"
          aria-hidden="true">
          <li>
            <img
              src="https://fundit.fr/sites/default/files/actors/2708-universite-nationale-singapour-nus.png"
              alt="Harvard University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Harvard'" />
          </li>
          <li>
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQSTZ2KVwz_36-B2bMxByvuMRO-nMSikqzFUw&s"
              alt="MIT"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=MIT'" />
          </li>
          <li>
            <img
              src="https://www.graduatesfirst.com/wp-content/uploads/2023/12/UNSW-2623494.jpg"
              alt="Stanford University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Stanford'" />
          </li>
          <li>
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTcIu8mdfbJ4BGr5hc_xN3ZVHT2XKJ1x2PNug&s"
              alt="University of Oxford"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Oxford'" />
          </li>
          <li>
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROZYiGXr6_wEXOvrfKDZMmGCoGcn8ogKdygw&s"
              alt="University of Cambridge"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Cambridge'" />
          </li>
          <li>
            <img
              src="https://ruizbaier.github.io/monash-transp.png"
              alt="Yale University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Yale'" />
          </li>
          <li>
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQAxxHOHF9ck8YjPsl7bDJIb8J7tqoQE25_-Q&s"
              alt="Columbia University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Columbia'" />
          </li>
          <li>
            <img
              src="https://wp.logos-download.com/wp-content/uploads/2016/12/University_of_Bristol_logo.png?dl"
              alt="Princeton University"
              class="h-16 w-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
              onerror="this.src='https://placehold.co/150x60?text=Princeton'" />
          </li>
        </ul>
      </div>
    </section>

    <!-- FEATURED DESTINATIONS SECTION -->
    <section id="destinations" class="py-20 relative">
      <div
        class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03]"></div>
      <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div
          class="flex flex-col md:flex-row justify-between items-end mb-12">
          <div class="max-w-xl">
            <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4">
              Featured Destinations
            </h2>
            <p class="text-slate-600">
              Explore top ranked universities in the world's most popular
              study destinations.
            </p>
          </div>
          <a
            href="FDpage.php"
            class="hidden md:inline-block text-primary-600 font-bold hover:underline">View All Countries</a>
        </div>
        <?php
        $countries = mysqli_query(
          $conn,
          "SELECT * FROM countries 
   WHERE status='active' 
   ORDER BY created_at DESC 
   LIMIT 6"
        );
        ?>

        <!-- Grid Container for JS Injection -->
        <div
          id="countries-grid"
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

          <?php while ($c = mysqli_fetch_assoc($countries)): ?>

            <?php
            $countInstitutes = mysqli_num_rows(
              mysqli_query($conn, "SELECT id FROM institutes WHERE country_id=" . $c['id'])
            );
            ?>

            <div
              class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden border border-orange-100 group">
              <div class="h-48 overflow-hidden relative border-b border-orange-50 bg-gray-100 flex items-center justify-center">
                <img
                  src="admin/assets/uploads/countries/<?= $c['image'] ?>"
                  alt="<?= htmlspecialchars($c['name']) ?> image"
                  class="w-full h-full object-cover group-hover:scale-105 transition" />
              </div>


              <div class="p-6">
                <h3 class="text-xl font-bold text-slate-900 mb-1">
                  <?= htmlspecialchars($c['name']) ?>
                </h3>

                <p class="text-sm text-slate-500 mb-4 line-clamp-2">
                  <?= htmlspecialchars($c['description']) ?>
                </p>

                <ul class="text-sm text-slate-600 space-y-2 mb-6">
                  <li class="flex items-center gap-2">
                    <i class="fa-solid fa-check text-green-500"></i>
                    <?= $countInstitutes ?> Partner Institutes
                  </li>
                  <li class="flex items-center gap-2">
                    <!-- <i class="fa-solid fa-check text-green-500"></i>
          Post-Study Work
        </li> -->
                </ul>

                <button
                  onclick="openCountryModal(<?= $c['id'] ?>)"
                  class="w-full bg-orange-50 text-primary-600 font-semibold py-2 rounded hover:bg-orange-100 transition">
                  View Institutes
                </button>
              </div>
            </div>

          <?php endwhile; ?>

        </div>
        <script>
          function openCountryModal(countryId) {
            fetch("api/get-institutes.php?country_id=" + countryId)
              .then(res => res.text())
              .then(html => {
                document.getElementById("modal-partners-list").innerHTML = html;
                openModal("country-modal");
              });
          }
        </script>


        <div class="mt-8 text-center md:hidden">
          <a
            href="FDpage.html"
            class="block w-full bg-white border border-orange-200 text-primary-600 font-bold py-3 rounded-lg hover:bg-orange-50 transition">
            View All Countries
          </a>
        </div>
      </div>
    </section>

    <!-- NEW HEALTHTRAVO / MEDICAL TOURISM SECTION -->
    <section
      id="medical-partner"
      class="py-24 bg-gradient-to-br from-white to-orange-50/30 border-t border-orange-100 overflow-hidden">
      <div class="container mx-auto px-6 lg:px-12 relative">
        <!-- Decorative Elements -->
        <div
          class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 rounded-full bg-orange-100 opacity-30 blur-3xl"></div>
        <div
          class="absolute bottom-0 left-0 -ml-10 -mb-10 w-40 h-40 rounded-full bg-primary-100 opacity-20 blur-2xl"></div>

        <div
          class="flex flex-col lg:flex-row items-center gap-16 relative z-10">
          <!-- Content Column -->
          <div class="lg:w-1/2" data-aos="fade-right">
            <span
              class="inline-block py-1 px-3 rounded-full bg-orange-100 text-primary-700 text-xs font-bold uppercase tracking-widest mb-4">
              Strategic Healthcare Partner
            </span>
            <h2
              class="font-serif text-3xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight">
              Introducing <span class="text-primary-600">HealthTravo</span>
              <span
                class="block text-2xl lg:text-3xl text-slate-500 font-sans mt-2 font-medium">An Ethical Medical Tourism Partner</span>
            </h2>

            <p class="text-slate-600 text-lg leading-relaxed mb-8">
              <strong>HealthTravo</strong>, a one-stop medical assistance
              platform serving international patients. Bridging the gap
              between patients and world-class healthcare, HealthTravo brings
              transparency, affordability, and care to the medical tourism
              sector.
            </p>

            <!-- Key Features Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
              <div
                class="flex items-start gap-4 p-4 bg-white rounded-xl shadow-sm border border-orange-50 hover:shadow-md transition">
                <div
                  class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-primary-600 shrink-0">
                  <i class="fa-solid fa-hands-holding-child"></i>
                </div>
                <div>
                  <h4 class="font-bold text-slate-800">24/7 Personal Care</h4>
                  <p class="text-xs text-slate-500 mt-1">
                    Dedicated patient care ensures a homely feeling in a
                    foreign land.
                  </p>
                </div>
              </div>

              <div
                class="flex items-start gap-4 p-4 bg-white rounded-xl shadow-sm border border-orange-50 hover:shadow-md transition">
                <div
                  class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-primary-600 shrink-0">
                  <i class="fa-solid fa-passport"></i>
                </div>
                <div>
                  <h4 class="font-bold text-slate-800">Visa Assistance</h4>
                  <p class="text-xs text-slate-500 mt-1">
                    Seamless documentation support for medical travel.
                  </p>
                </div>
              </div>

              <div
                class="flex items-start gap-4 p-4 bg-white rounded-xl shadow-sm border border-orange-50 hover:shadow-md transition">
                <div
                  class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-primary-600 shrink-0">
                  <i class="fa-solid fa-language"></i>
                </div>
                <div>
                  <h4 class="font-bold text-slate-800">Language Support</h4>
                  <p class="text-xs text-slate-500 mt-1">
                    Overcoming barriers with interpreters in 14+ languages.
                  </p>
                </div>
              </div>

              <div
                class="flex items-start gap-4 p-4 bg-white rounded-xl shadow-sm border border-orange-50 hover:shadow-md transition">
                <div
                  class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-primary-600 shrink-0">
                  <i class="fa-solid fa-house-medical"></i>
                </div>
                <div>
                  <h4 class="font-bold text-slate-800">Quality Treatment</h4>
                  <p class="text-xs text-slate-500 mt-1">
                    Affordable packages at world-class hospitals.
                  </p>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-4">
              <a
                href="https://healthtravo.com"
                target="_blank"
                class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-8 py-3.5 rounded-full font-bold shadow-lg shadow-orange-200 transition transform hover:-translate-y-1">
                Visit HealthTravo
                <i class="fa-solid fa-external-link-alt text-sm"></i>
              </a>
              <a
                href="D:\DEVYANHU\iyou global\healthtravo pdf\HealthTravo Profile - International_20251128_182724_0000.pdf"
                target="_blank"
                class="inline-flex items-center justify-center gap-2 bg-white text-slate-700 border-2 border-orange-200 hover:border-primary-600 hover:text-primary-600 px-8 py-3.5 rounded-full font-bold transition">
                <i class="fa-regular fa-file-pdf text-xl"></i> View Profile
                PDF
              </a>
            </div>
          </div>

          <!-- Visual Column (Simulated Card/Dashboard based on PDF feel) -->
          <div class="lg:w-1/2" data-aos="fade-left">
            <div class="relative group">
              <!-- Main Image Card -->
              <div
                class="relative bg-white p-2 rounded-2xl shadow-2xl rotate-1 group-hover:rotate-0 transition duration-500 border border-slate-100">
                <div
                  class="bg-slate-100 rounded-xl overflow-hidden h-96 flex items-center justify-center relative">
                  <!-- Use a high-quality medical concept image that fits the site tone -->
                  <img
                    src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                    alt="Medical Tourism Support"
                    class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition duration-700" />

                  <!-- Overlay Content -->
                  <div
                    class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent flex flex-col justify-end p-8">
                    <h3 class="text-white text-2xl font-bold mb-1">
                      Your Health, Our Priority
                    </h3>
                    <p class="text-orange-100 text-sm">
                      Serving patients from 10+ Countries
                    </p>
                  </div>
                </div>
              </div>

              <!-- Floating Badge 1 -->
              <div
                class="absolute -top-6 -right-6 bg-white p-4 rounded-xl shadow-xl border-l-4 border-primary-600 animate-bounce"
                style="animation-duration: 3s">
                <div class="flex items-center gap-3">
                  <div class="bg-green-100 p-2 rounded-lg text-green-600">
                    <i class="fa-solid fa-user-doctor text-xl"></i>
                  </div>
                  <div>
                    <p class="text-xs text-slate-500 font-bold uppercase">
                      Expert Network
                    </p>
                    <p class="font-bold text-slate-800">Top Specialists</p>
                  </div>
                </div>
              </div>

              <!-- Floating Badge 2 -->
              <div
                class="absolute -bottom-8 -left-6 bg-white p-4 rounded-xl shadow-xl border-l-4 border-blue-500">
                <div class="flex items-center gap-3">
                  <div class="bg-blue-100 p-2 rounded-lg text-blue-600">
                    <i class="fa-solid fa-hospital text-xl"></i>
                  </div>
                  <div>
                    <p class="text-xs text-slate-500 font-bold uppercase">
                      Global Reach
                    </p>
                    <p class="font-bold text-slate-800">Best Hospitals</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- POP-UP MODAL (Country/Institutes) -->
    <div
      id="country-modal"
      class="modal fixed inset-0 z-[60] flex items-center justify-center p-4">
      <!-- Backdrop -->
      <div
        class="absolute inset-0 bg-black/60 backdrop-blur-sm"
        onclick="closeModal('country-modal')"></div>

      <!-- Content -->
      <div
        class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-2xl relative z-10 overflow-hidden max-h-[85vh] flex flex-col">
        <div
          class="bg-gradient-to-r from-brand-600 to-orange-700 p-6 text-white flex justify-between items-center shrink-0">
          <div class="flex items-center gap-3">
            <span id="modal-flag" class="text-3xl shadow-sm rounded-md">🇺🇸</span>
            <div>
              <h3 id="modal-country-name" class="text-xl font-bold">
                United States
              </h3>
              <p class="text-xs text-orange-100">
                Partner Universities & Courses
              </p>
            </div>
          </div>
          <button
            onclick="closeModal('country-modal')"
            class="hover:bg-white/20 rounded-full p-2 transition">
            <i class="fa-solid fa-xmark text-xl"></i>
          </button>
        </div>

        <div class="p-6 overflow-y-auto" id="modal-partners-list">
          <!-- Content injected via JS -->
        </div>

        <div
          class="p-4 border-t border-orange-100 bg-orange-50/50 shrink-0 text-center">
          <button
            onclick="closeModal('country-modal'); openAssessmentModal();"
            class="text-primary-600 font-bold hover:underline">
            Don't see your university? Contact us for full list.
          </button>
        </div>
      </div>
    </div>

    <!-- NEW SERVICE DETAILS MODAL -->
    <div
      id="service-modal"
      class="modal fixed inset-0 z-[60] flex items-center justify-center p-4">
      <!-- Backdrop -->
      <div
        class="absolute inset-0 bg-black/60 backdrop-blur-sm"
        onclick="closeModal('service-modal')"></div>

      <!-- Content -->
      <div
        class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-2xl relative z-10 overflow-hidden max-h-[85vh] flex flex-col">
        <div
          class="bg-gradient-to-r from-brand-600 to-orange-700 p-6 text-white flex justify-between items-center shrink-0">
          <div class="flex items-center gap-3">
            <div
              id="modal-service-icon"
              class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-xl">
              <i class="fa-solid fa-compass"></i>
            </div>
            <div>
              <h3 id="modal-service-title" class="text-xl font-bold">
                Service Title
              </h3>
              <p class="text-xs text-orange-100">
                Comprehensive Support Service
              </p>
            </div>
          </div>
          <button
            onclick="closeModal('service-modal')"
            class="hover:bg-white/20 rounded-full p-2 transition">
            <i class="fa-solid fa-xmark text-xl"></i>
          </button>
        </div>

        <div class="p-8 overflow-y-auto">
          <p
            id="modal-service-desc"
            class="text-slate-600 leading-relaxed text-lg mb-6">
            Service description goes here...
          </p>
          <div class="bg-orange-50 rounded-xl p-6 border border-orange-100">
            <h4 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
              <i class="fa-solid fa-check-circle text-primary-600"></i> Key
              Benefits
            </h4>
            <ul
              id="modal-service-benefits"
              class="space-y-3 text-slate-700 text-sm">
              <!-- Injected via JS -->
            </ul>
          </div>
        </div>

        <div
          class="p-4 border-t border-orange-100 bg-orange-50/50 shrink-0 flex justify-end gap-3">
          <button
            onclick="closeModal('service-modal')"
            class="text-slate-500 font-medium hover:text-slate-700 px-4 py-2">
            Close
          </button>
          <button
            onclick="closeModal('service-modal'); openAssessmentModal()"
            class="bg-primary-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-primary-700 transition shadow-sm">
            Get Started
          </button>
        </div>
      </div>
    </div>

    <!-- NEW TESTIMONIAL MODAL -->
    <div
      id="testimonial-modal"
      class="modal fixed inset-0 z-[60] flex items-center justify-center p-4">
      <!-- Backdrop -->
      <div
        class="absolute inset-0 bg-black/60 backdrop-blur-sm"
        onclick="closeModal('testimonial-modal')"></div>

      <!-- Content -->
      <div
        class="modal-content bg-white rounded-2xl shadow-2xl w-full max-w-lg relative z-10 overflow-hidden flex flex-col max-h-[90vh]">
        <div
          class="bg-primary-600 p-6 text-white flex justify-between items-start shrink-0">
          <div class="flex items-center gap-4">
            <img
              id="tm-img"
              src=""
              class="w-16 h-16 rounded-full border-2 border-white object-cover" />
            <div>
              <h3 id="tm-name" class="text-xl font-bold"></h3>
              <p id="tm-role" class="text-orange-100 text-sm"></p>
            </div>
          </div>
          <button
            onclick="closeModal('testimonial-modal')"
            class="hover:bg-white/20 rounded-full p-2 transition">
            <i class="fa-solid fa-xmark text-xl"></i>
          </button>
        </div>

        <div class="p-8 overflow-y-auto">
          <div class="text-yellow-400 text-lg mb-4">★★★★★</div>
          <p
            id="tm-text"
            class="text-slate-600 leading-relaxed text-lg italic"></p>
        </div>

        <div class="p-4 border-t border-gray-100 bg-gray-50 text-right">
          <button
            onclick="closeModal('testimonial-modal')"
            class="text-slate-500 font-bold hover:text-primary-600 text-sm">
            Close
          </button>
        </div>
      </div>
    </div>

    <!-- TESTIMONIALS (Swiper) -->
    <section id="testimonials" class="py-20">
      <div class="container mx-auto px-4">
        <div class="text-center mb-8">
          <h2
            class="text-3xl md:text-4xl font-serif font-bold text-slate-900">
            Success Stories
          </h2>
          <p class="text-slate-600 mt-2">Hear from our community.</p>
        </div>

        <!-- Tabs (Restored) -->
        <div class="flex flex-wrap justify-center gap-4 mb-10">
          <button
            onclick="loadTestimonials('student')"
            id="btn-student"
            class="tab-btn px-6 py-2 rounded-full font-bold transition bg-primary-600 text-white shadow-md shadow-orange-200">
            Student Feedback
          </button>
          <button
            onclick="loadTestimonials('University')"
            id="btn-University"
            class="tab-btn px-6 py-2 rounded-full font-bold transition bg-white text-slate-600 hover:bg-orange-50 border border-transparent hover:border-orange-100">
            University Feedback
          </button>
        </div>

        <!-- Swiper -->
        <div class="swiper mySwiper pb-12">
          <div class="swiper-wrapper" id="testimonials-wrapper">
            <!-- Content injected via JS -->
          </div>
          <!-- Navigation Arrows -->
          <div class="swiper-button-next"></div>
          <div class="swiper-button-prev"></div>
        </div>
      </div>
    </section>

    <!-- BLOG & EVENTS -->
    <section id="blog" class="py-20 bg-orange-50/30">
      <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-12">
          <!-- Blog Column -->
          <div class="md:w-2/3">
            <h2 class="text-3xl font-serif font-bold text-slate-900 mb-8">
              Latest Insights
            </h2>
          <?php
$latestBlogs = mysqli_query(
  $conn,
  "SELECT blogs.*, categories.name AS category_name
   FROM blogs
   LEFT JOIN categories ON categories.id = blogs.category_id
   WHERE blogs.status = 'published'
   AND blogs.show_home = 1
   ORDER BY blogs.created_at DESC
   LIMIT 2"
);
?>


            <div class="space-y-8">

              <?php while ($b = mysqli_fetch_assoc($latestBlogs)): ?>
                <a
                  href="blogdetail.php?slug=<?= urlencode($b['slug']) ?>"
                  class="flex flex-col sm:flex-row gap-6 items-start group cursor-pointer bg-white p-4 rounded-xl border border-transparent hover:border-orange-100 hover:shadow-lg transition block">

                  <!-- IMAGE -->
                  <div
                    class="w-full sm:w-48 h-32 rounded-lg overflow-hidden bg-gray-200 shrink-0 relative">
                    <div
                      class="absolute inset-0 bg-primary-600/10 group-hover:bg-transparent transition"></div>

                    <img
                      src="admin/assets/uploads/blogs/<?= htmlspecialchars($b['image']) ?>"
                      alt="<?= htmlspecialchars($b['title']) ?>"
                      class="w-full h-full object-cover group-hover:scale-105 transition" />
                  </div>

                  <!-- CONTENT -->
                  <div>
                    <div class="text-xs text-primary-600 font-bold mb-1 uppercase">
                      <?= htmlspecialchars($b['category_name']) ?>
                      • <?= date("M d, Y", strtotime($b['created_at'])) ?>
                    </div>

                    <h3
                      class="text-xl font-bold text-slate-900 mb-2 group-hover:text-primary-600 transition">
                      <?= htmlspecialchars($b['title']) ?>
                    </h3>

                    <p class="text-slate-600 text-sm line-clamp-2">
                      <?= htmlspecialchars(substr(strip_tags($b['content']), 0, 140)) ?>…
                    </p>
                  </div>

                </a>
              <?php endwhile; ?>

            </div>


            <!-- View All Button -->
            <div class="mt-8">
              <a
                href="blogPage.php"
                class="inline-flex items-center justify-center gap-2 border-2 border-primary-600 text-primary-600 font-bold px-8 py-3 rounded-full hover:bg-primary-600 hover:text-white transition duration-300">
                View All Insights <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <!-- Events Column (UPDATED WITH VERTICAL SCROLL) -->
          <div class="md:w-1/3">
            <div
              class="bg-white p-6 rounded-2xl border border-orange-100 shadow-sm h-full flex flex-col">
              <h3
                class="text-xl font-bold text-slate-900 mb-4 flex items-center gap-2 shrink-0">
                <i class="fa-regular fa-calendar text-primary-600"></i>
                News & Updates
              </h3>
              <?php

              $events = mysqli_query(
                $conn,
                "SELECT * FROM events 
   WHERE status='active' 
   ORDER BY event_datetime ASC"
              );
              ?>

              <!-- Scrolling Container Wrapper -->
              <section id="events-section" class="w-full">
                <div class="h-[400px] overflow-y-auto custom-scrollbar pr-2">
                  <div class="space-y-6 pb-2">

                    <?php if (mysqli_num_rows($events) > 0): ?>
                      <?php while ($event = mysqli_fetch_assoc($events)): ?>

                        <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">

                          <!-- Date -->
                          <div class="text-primary-600 font-bold text-sm">
                            <?= date("M d • h:i A", strtotime($event['event_datetime'])) ?>
                          </div>

                          <!-- Title -->
                          <h4 class="font-bold text-slate-800">
                            <?= htmlspecialchars($event['title']) ?>
                          </h4>

                          <!-- Description -->
                          <p class="text-sm text-slate-500 mb-3">
                            <?= htmlspecialchars($event['description']) ?>
                          </p>

                          <!-- Button -->
                          <?php if (!empty($event['button_url'])): ?>
                            <a href="<?= htmlspecialchars($event['button_url']) ?>"
                              <?= str_contains($event['button_url'], '#modal')
                                ? 'data-modal="true"' : '' ?>
                              class="text-xs px-3 py-1 rounded transition inline-block
                 <?= $event['button_type'] == 'danger'
                              ? 'bg-red-50 text-red-700 border border-red-100 hover:bg-red-100'
                              : 'bg-orange-50 text-primary-700 border border-orange-100 hover:bg-orange-100'
                  ?>">
                              <?= htmlspecialchars($event['button_text']) ?>
                            </a>
                          <?php endif; ?>

                        </div>

                      <?php endwhile; ?>
                    <?php else: ?>
                      <p class="text-sm text-slate-400">No upcoming events</p>
                    <?php endif; ?>

                  </div>
                </div>
              </section>



              <div class="mt-4 pt-4 border-t border-gray-100 shrink-0">
                <p class="text-xs text-slate-500">Want to get notified?</p>
                <div class="flex mt-2 gap-2">
                  <input
                    type="email"
                    placeholder="Your email"
                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded focus:outline-none focus:border-primary-500" />
                  <button
                    class="bg-primary-600 text-white px-3 py-2 rounded text-sm hover:bg-primary-700">
                    Sub
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA SECTION (Updated with QR Code) -->
    <section
      id="cta-contact"
      class="py-20 bg-gradient-to-r from-brand-500 to-brand-600 text-white relative overflow-hidden">
      <div
        class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>

      <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
          <!-- Left Side: Text Content -->
          <div class="text-center lg:text-left lg:w-2/3">
            <h2 class="text-3xl md:text-5xl font-serif font-bold mb-6">
              Ready to start your journey?
            </h2>
            <p class="text-orange-100 text-lg mb-10 max-w-2xl mx-auto lg:mx-0">
              Book a free assessment or ask us anything. We’ll analyze your
              profile and get back to you with a tailored roadmap within 24 hours.
            </p>
            <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
              <button
                onclick="openAssessmentModal()"
                class="bg-white text-primary-600 px-8 py-4 rounded-full font-bold shadow-lg hover:bg-orange-50 transition transform hover:scale-105 animate-pulse">
                Start Your Free Assessment
              </button>
              <a
                href="https://mail.google.com/mail/u/0/#search/info%40iyouglobal.com?compose=new"
                class="bg-transparent border-2 border-orange-200 px-8 py-4 rounded-full font-bold hover:bg-white hover:text-primary-600 transition">
                Contact Us
              </a>
            </div>
          </div>

          <!-- Right Side: QR Code (Clickable) -->
          <div class="lg:w-1/3 flex justify-center lg:justify-end">
            <div class="bg-white p-4 rounded-xl shadow-2xl transform rotate-2 hover:rotate-0 transition duration-500 max-w-xs group cursor-pointer">
              <!-- Wrap in Anchor Tag -->
              <a href="https://docs.google.com/forms/d/e/1FAIpQLSf5FbXhwUIEE9Grz8bnr765sbgUARp5r3adL7E81RU9OsmwiA/viewform" target="_blank" class="block">
                <div class="relative overflow-hidden rounded-lg border border-gray-100">
                  <!-- Fallback handled for local development or missing file -->
                  <!-- Update fallback to point to the new form URL in case image fails -->
                  <img
                    src="image_696d83.png"
                    alt="Scan to Connect"
                    class="w-full h-auto object-contain"
                    onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=https://docs.google.com/forms/d/e/1FAIpQLSf5FbXhwUIEE9Grz8bnr765sbgUARp5r3adL7E81RU9OsmwiA/viewform'" />
                </div>
                <div class="mt-4 text-center">
                  <p class="text-slate-900 font-bold text-sm uppercase tracking-wide group-hover:text-primary-600 transition-colors">Scan or Click to Connect</p>
                  <p class="text-slate-500 text-xs">Quick access to our team</p>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER (Dark theme) -->
  <footer
    class="bg-gray-900 text-gray-400 pt-16 pb-8 text-sm border-t border-orange-900/30">
    <div class="container mx-auto px-4">
      <!-- Adjusted grid layout -->
      <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
        <!-- Brand (Col 1 & 2 on desktop) -->
        <div class="lg:col-span-1">
          <div class="flex items-center gap-2 mb-4 text-white">
            <i
              class="fa-solid fa-graduation-cap text-2xl text-primary-500"></i>
            <span class="font-serif text-2xl font-bold">iYou Global Education</span>
          </div>
          <p class="mb-6 leading-relaxed">
            Helping students achieve their study abroad dreams with integrity,
            transparency, and expertise.
          </p>
          <div class="flex gap-4">
            <a
              href="https://www.facebook.com/profile.php?id=61585360184790"
              class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-600 hover:text-white transition"><i class="fa-brands fa-facebook-f"></i></a>
            <a
              href="https://www.instagram.com/iyou_global/"
              class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-600 hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
            <a
              href="https://www.linkedin.com/company/iyou-global-education/?viewAsMember=true"
              class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-600 hover:text-white transition"><i class="fa-brands fa-linkedin-in"></i></a>
            <a
              href="https://www.youtube.com/@iYouGlobal"
              class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-600 hover:text-white transition"><i class="fa-brands fa-youtube"></i></a>
          </div>
        </div>

        <!-- Links 1 (Company) (Col 3 on desktop) -->
        <div>
          <h4
            class="text-white font-bold mb-4 uppercase tracking-wider text-xs">
            Company
          </h4>
          <ul class="space-y-2">
            <li>
              <a href="AboutPage.html" class="hover:text-primary-500 transition">About Us</a>
            </li>
            <li>
              <a href="#testimonials" class="hover:text-primary-500 transition">Success Stories</a>
            </li>
            <li>
              <a href="FDpage.php" class="hover:text-primary-500 transition">Careers</a>
            </li>
            <li>
              <a href="#services" class="hover:text-primary-500 transition">services</a>
            </li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div>
          <h4
            class="text-white font-bold mb-4 uppercase tracking-wider text-xs">
            Contact
          </h4>
          <ul class="space-y-3">
            <li class="flex items-start gap-3">
              <i class="fa-solid fa-location-dot mt-1 text-primary-600"></i>
              AFOF-87, 4th Floor,Gaur World Smart Street Mall (GWSM),Techzone
              4, Greater Noida West 201301, Noida Extension, Noida, U.P.,
              India
            </li>
            <li class="flex items-center gap-3">
              <i class="fa-solid fa-phone text-primary-600"></i>
              +91-7620223379
            </li>
            <li class="flex items-center gap-3">
              <i class="fa-solid fa-envelope text-primary-600"></i>
              info@iyouglobal.com
            </li>
          </ul>
        </div>

        <!-- Map (Now Col 4 on desktop) -->
        <div>
          <h4
            class="text-white font-bold mb-4 uppercase tracking-wider text-xs">
            Our Location
          </h4>
          <div
            class="w-full h-36 rounded-xl overflow-hidden shadow-lg border border-gray-800">
            <!-- Placeholder for Map Iframe (Replace with actual embed code) -->
            <iframe
              src="https://maps.google.com/maps?q=iYou%20Global%20Education%20AFOF-87%20Gaur%20World%20Smart%20Street%20Mall&t=&z=15&ie=UTF8&iwloc=&output=embed"
              width="100%"
              height="100%"
              style="border: 0"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="Office Location Map">
            </iframe>
          </div>
        </div>
      </div>

      <div
        class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <p>
          &copy; 2025 iYou Global Consulting & Services Pvt. Ltd.
          All rights reserved.
        </p>
        <div class="flex gap-6">
          <a
            href="file:///D:/Downloads/iYou%20Global%20Website%20Privacy%20Policy.pdf"
            class="hover:text-primary-500 transition">Privacy Policy</a>
          <a href="terms.html" class="hover:text-primary-500 transition">Terms & Conditions</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- ASSESSMENT MODAL -->
  <div
    id="assessment-modal"
    class="fixed inset-0 z-[60] hidden overflow-y-auto"
    aria-labelledby="modal-title"
    role="dialog"
    aria-modal="true">
    <!-- Backdrop -->
    <div
      class="fixed inset-0 bg-slate-900/75 transition-opacity backdrop-blur-sm"
      onclick="closeAssessmentModal()"></div>

    <div
      class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
      <div
        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border-t-4 border-primary-600">
        <!-- Close Button -->
        <button
          type="button"
          title="Close assessment modal"
          onclick="closeAssessmentModal()"
          class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full p-1 transition">
          <i class="fa-solid fa-xmark text-xl"></i>
        </button>

        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
          <div class="text-center sm:text-left">
            <div
              class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 sm:mx-0 sm:h-10 sm:w-10 mb-4">
              <i class="fa-regular fa-paper-plane text-primary-600"></i>
            </div>
            <h3
              class="text-xl font-bold leading-6 text-slate-900"
              id="modal-title">
              Get Your Free Assessment
            </h3>
            <div class="mt-2">
              <p class="text-sm text-slate-500">
                Fill in your details and our expert counselors will get in
                touch with you within 24 hours.
              </p>
            </div>

            <!-- Form -->
            <form
              id="assessment-form"
              action="https://formspree.io/f/xbjvqloz"
              method="POST"
              class="mt-6 space-y-4">
              <div>
                <label
                  for="name"
                  class="block text-sm font-medium text-slate-700">Full Name</label>
                <input
                  type="text"
                  name="name"
                  id="name"
                  required
                  class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm"
                  placeholder="John Doe" />
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label
                    for="phone"
                    class="block text-sm font-medium text-slate-700">Phone</label>
                  <input
                    type="tel"
                    name="phone"
                    id="phone"
                    required
                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm"
                    placeholder="+91..." />
                </div>
                <div>
                  <label
                    for="email"
                    class="block text-sm font-medium text-slate-700">Email</label>
                  <input
                    type="email"
                    name="email"
                    id="email"
                    required
                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm"
                    placeholder="you@example.com" />
                </div>
              </div>

              <div>
                <label
                  for="country"
                  class="block text-sm font-medium text-slate-700">Preferred Destination</label>
                <select
                  id="country"
                  name="country"
                  class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm bg-white">
                  <option>USA</option>
                  <option>UK</option>
                  <option>Canada</option>
                  <option>Australia</option>
                  <option>Germany</option>
                  <option>Ireland</option>
                  <option>Afghanistan</option>
                  <option>Albania</option>
                  <option>Algeria</option>
                  <option>Andorra</option>
                  <option>Angola</option>
                  <option>Antigua and Barbuda</option>
                  <option>Argentina</option>
                  <option>Armenia</option>
                  <option>Austria</option>
                  <option>Azerbaijan</option>
                  <option>Bahamas</option>
                  <option>Bahrain</option>
                  <option>Bangladesh</option>
                  <option>Barbados</option>
                  <option>Belarus</option>
                  <option>Belgium</option>
                  <option>Belize</option>
                  <option>Benin</option>
                  <option>Bhutan</option>
                  <option>Bolivia</option>
                  <option>Bosnia and Herzegovina</option>
                  <option>Botswana</option>
                  <option>Brazil</option>
                  <option>Brunei</option>
                  <option>Bulgaria</option>
                  <option>Burkina Faso</option>
                  <option>Burundi</option>
                  <option>Cabo Verde</option>
                  <option>Cambodia</option>
                  <option>Cameroon</option>
                  <option>Central African Republic</option>
                  <option>Chad</option>
                  <option>Chile</option>
                  <option>China</option>
                  <option>Colombia</option>
                  <option>Comoros</option>
                  <option>Congo (Congo-Brazzaville)</option>
                  <option>Costa Rica</option>
                  <option>Croatia</option>
                  <option>Cuba</option>
                  <option>Cyprus</option>
                  <option>Czechia (Czech Republic)</option>
                  <option>Democratic Republic of the Congo</option>
                  <option>Denmark</option>
                  <option>Djibouti</option>
                  <option>Dominica</option>
                  <option>Dominican Republic</option>
                  <option>Ecuador</option>
                  <option>Egypt</option>
                  <option>El Salvador</option>
                  <option>Equatorial Guinea</option>
                  <option>Eritrea</option>
                  <option>Estonia</option>
                  <option>Eswatini</option>
                  <option>Ethiopia</option>
                  <option>Fiji</option>
                  <option>Finland</option>
                  <option>France</option>
                  <option>Gabon</option>
                  <option>Gambia</option>
                  <option>Georgia</option>
                  <option>Ghana</option>
                  <option>Greece</option>
                  <option>Grenada</option>
                  <option>Guatemala</option>
                  <option>Guinea</option>
                  <option>Guinea-Bissau</option>
                  <option>Guyana</option>
                  <option>Haiti</option>
                  <option>Holy See</option>
                  <option>Honduras</option>
                  <option>Hungary</option>
                  <option>Iceland</option>
                  <option>India</option>
                  <option>Indonesia</option>
                  <option>Iran</option>
                  <option>Iraq</option>
                  <option>Israel</option>
                  <option>Italy</option>
                  <option>Ivory Coast</option>
                  <option>Jamaica</option>
                  <option>Japan</option>
                  <option>Jordan</option>
                  <option>Kazakhstan</option>
                  <option>Kenya</option>
                  <option>Kiribati</option>
                  <option>Kuwait</option>
                  <option>Kyrgyzstan</option>
                  <option>Laos</option>
                  <option>Latvia</option>
                  <option>Lebanon</option>
                  <option>Lesotho</option>
                  <option>Liberia</option>
                  <option>Libya</option>
                  <option>Liechtenstein</option>
                  <option>Lithuania</option>
                  <option>Luxembourg</option>
                  <option>Madagascar</option>
                  <option>Malawi</option>
                  <option>Malaysia</option>
                  <option>Maldives</option>
                  <option>Mali</option>
                  <option>Malta</option>
                  <option>Marshall Islands</option>
                  <option>Mauritania</option>
                  <option>Mauritius</option>
                  <option>Mexico</option>
                  <option>Micronesia</option>
                  <option>Moldova</option>
                  <option>Monaco</option>
                  <option>Mongolia</option>
                  <option>Montenegro</option>
                  <option>Morocco</option>
                  <option>Mozambique</option>
                  <option>Myanmar (formerly Burma)</option>
                  <option>Namibia</option>
                  <option>Nauru</option>
                  <option>Nepal</option>
                  <option>Netherlands</option>
                  <option>New Zealand</option>
                  <option>Nicaragua</option>
                  <option>Niger</option>
                  <option>Nigeria</option>
                  <option>North Korea</option>
                  <option>North Macedonia</option>
                  <option>Norway</option>
                  <option>Oman</option>
                  <option>Pakistan</option>
                  <option>Palau</option>
                  <option>Palestine State</option>
                  <option>Panama</option>
                  <option>Papua New Guinea</option>
                  <option>Paraguay</option>
                  <option>Peru</option>
                  <option>Philippines</option>
                  <option>Poland</option>
                  <option>Portugal</option>
                  <option>Qatar</option>
                  <option>Romania</option>
                  <option>Russia</option>
                  <option>Rwanda</option>
                  <option>Saint Kitts and Nevis</option>
                  <option>Saint Lucia</option>
                  <option>Saint Vincent and the Grenadines</option>
                  <option>Samoa</option>
                  <option>San Marino</option>
                  <option>Sao Tome and Principe</option>
                  <option>Saudi Arabia</option>
                  <option>Senegal</option>
                  <option>Serbia</option>
                  <option>Seychelles</option>
                  <option>Sierra Leone</option>
                  <option>Singapore</option>
                  <option>Slovakia</option>
                  <option>Slovenia</option>
                  <option>Solomon Islands</option>
                  <option>Somalia</option>
                  <option>South Africa</option>
                  <option>South Korea</option>
                  <option>South Sudan</option>
                  <option>Spain</option>
                  <option>Sri Lanka</option>
                  <option>Sudan</option>
                  <option>Suriname</option>
                  <option>Sweden</option>
                  <option>Switzerland</option>
                  <option>Syria</option>
                  <option>Tajikistan</option>
                  <option>Tanzania</option>
                  <option>Thailand</option>
                  <option>Timor-Leste</option>
                  <option>Togo</option>
                  <option>Tonga</option>
                  <option>Trinidad and Tobago</option>
                  <option>Tunisia</option>
                  <option>Turkey</option>
                  <option>Turkmenistan</option>
                  <option>Tuvalu</option>
                  <option>Uganda</option>
                  <option>Ukraine</option>
                  <option>United Arab Emirates</option>
                  <option>United Kingdom</option>
                  <option>United States of America</option>
                  <option>Uruguay</option>
                  <option>Uzbekistan</option>
                  <option>Vanuatu</option>
                  <option>Venezuela</option>
                  <option>Vietnam</option>
                  <option>Yemen</option>
                  <option>Zambia</option>
                  <option>Zimbabwe</option>
                </select>
              </div>

              <div>
                <label
                  for="message"
                  class="block text-sm font-medium text-slate-700">Any specific questions?</label>
                <textarea
                  name="message"
                  id="message"
                  rows="2"
                  class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm"></textarea>
              </div>

              <div class="mt-6">
                <button
                  type="submit"
                  class="inline-flex w-full justify-center rounded-md bg-primary-600 px-3 py-3 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 transition sm:w-auto sm:min-w-full">
                  Request Call Back
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SCRIPTS -->
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

  <!-- Main JS Logic -->
  <script>
    // 1. DATA SOURCE

    // Course Pool for random assignment (to simulate real data)
    const coursePool = [
      "Computer Science",
      "Business Admin",
      "Medicine",
      "Civil Engineering",
      "Data Science",
      "Psychology",
      "Law",
      "Fine Arts",
      "Economics",
      "Marketing",
      "Mechanical Engineering",
      "Biotech",
      "Nursing",
      "Architecture",
      "Cybersecurity",
      "Accounting",
      "Hospitality Management",
    ];

    let countriesData = [{
        code: "US",
        name: "United States",
        flag: "🇺🇸",
        featured: true,
        summary: "Top destination for STEM & Business.",
        partners: [{
            name: "New York University",
            city: "New York",
            type: "University",
          },
          {
            name: "Arizona State University",
            city: "Phoenix",
            type: "University",
          },
          {
            name: "Northeastern University",
            city: "Boston",
            type: "University",
          },
        ],
      },
      {
        code: "GB",
        name: "United Kingdom",
        flag: "🇬🇧",
        featured: true,
        summary: "Home to the world's oldest universities.",
        partners: [{
            name: "University of Manchester",
            city: "Manchester",
            type: "University",
          },
          {
            name: "King's College London",
            city: "London",
            type: "University",
          },
          {
            name: "University of Bristol",
            city: "Bristol",
            type: "University",
          },
        ],
      },
      {
        code: "CA",
        name: "Canada",
        flag: "🇨🇦",
        featured: true,
        summary: "High quality of life & post-study work options.",
        partners: [{
            name: "University of Toronto",
            city: "Toronto",
            type: "University",
          },
          {
            name: "Humber College",
            city: "Toronto",
            type: "College"
          },
          {
            name: "UBC",
            city: "Vancouver",
            type: "University"
          },
        ],
      },
      {
        code: "AU",
        name: "Australia",
        flag: "🇦🇺",
        featured: true,
        summary: "Great weather and world-class research.",
        partners: [{
            name: "University of Melbourne",
            city: "Melbourne",
            type: "University",
          },
          {
            name: "UNSW",
            city: "Sydney",
            type: "University"
          },
          {
            name: "Monash University",
            city: "Melbourne",
            type: "University",
          },
        ],
      },
      {
        code: "DE",
        name: "Germany",
        flag: "🇩🇪",
        featured: true,
        summary: "Low tuition fees and engineering excellence.",
        partners: [{
            name: "TU Munich",
            city: "Munich",
            type: "University"
          },
          {
            name: "RWTH Aachen",
            city: "Aachen",
            type: "University"
          },
        ],
      },
      {
        code: "IE",
        name: "Ireland",
        flag: "🇮🇪",
        featured: true,
        summary: "The Silicon Valley of Europe.",
        partners: [{
            name: "Trinity College Dublin",
            city: "Dublin",
            type: "University",
          },
          {
            name: "UCD",
            city: "Dublin",
            type: "University"
          },
        ],
      },
    ];

    // HELPER: FILL MISSING COURSES DATA AUTOMATICALLY FOR DEMO
    countriesData.forEach((country) => {
      country.partners.forEach((uni) => {
        if (!uni.courses) {
          // Assign random 3-6 courses to universities that don't have them defined above
          const shuffled = coursePool.sort(() => 0.5 - Math.random());
          uni.courses = shuffled.slice(0, Math.floor(Math.random() * 4) + 3);
        }
      });
    });

    // // 2. SERVICE DATA
    // const servicesData = {
    //   "career-counselling": {
    //     title: "Career Counselling",
    //     icon: "fa-compass",
    //     desc: "Confused about which course to choose? Our expert counsellors evaluate your academic background, interests, and future goals to recommend the perfect course and university. We use advanced psychometric testing and one-on-one sessions to map your career path.",
    //     benefits: [
    //       "Personalized Profile Evaluation",
    //       "Course & University Shortlisting",
    //       "Future Career Prospect Analysis",
    //       "Budget & ROI Planning",
    //     ],
    //   },
    //   "admission-guidance": {
    //     title: "Admissions & Visa",
    //     icon: "fa-file-signature",
    //     desc: "We simplify the complex application process. From filling out forms to editing your Statement of Purpose (SOP) and Letters of Recommendation (LOR), we ensure your application stands out. We also provide complete guidance on visa applications, ensuring a high success rate.",
    //     benefits: [
    //       "SOP & LOR Writing Assistance",
    //       "Application Filling & Tracking",
    //       "Error-free Documentation",
    //       "Direct University Coordination",
    //     ],
    //   },
    //   "test-prep": {
    //     title: "Financial Support",
    //     icon: "fa-language",
    //     desc: "Navigating the financial aspects of studying abroad can be daunting. We provide comprehensive assistance with study loan applications, helping you understand interest rates, repayment terms, and eligibility. We also guide you through the process of securing financial proof for visa purposes.",
    //     benefits: [
    //       "Study Loan Assistance",
    //       "Financial Document Review",
    //       "Scholarship Identification",
    //       "Budget Planning",
    //     ],
    //   },
    //   "visa-assistance": {
    //     title: "Pre- & Post-Arrival Support",
    //     icon: "fa-passport",
    //     desc: "Our support doesn't end with an acceptance letter. We ensure a smooth transition with pre-departure orientations covering culture, travel, and essentials. Upon arrival, we assist with accommodation, local registration, and even placement assistance to help you settle in and launch your career.",
    //     benefits: [
    //       "Pre-Departure Orientation",
    //       "Accommodation Assistance",
    //       "Airport Pickup Coordination",
    //       "Placement & Career Support",
    //     ],
    //   },
    //   scholarships: {
    //     title: "Specialized Training & Coaching",
    //     icon: "fa-graduation-cap",
    //     desc: "Prepare for global success with our specialized training programs. Beyond standard test prep, we offer courses in language proficiency, soft skills, and interview techniques to ensure you are ready for the global academic and professional environment.",
    //     benefits: [
    //       "Language Proficiency Training",
    //       "Soft Skills Workshops",
    //       "Interview Preparation",
    //       "Global Etiquette Coaching",
    //     ],
    //   },
    //   "pre-departure": {
    //     title: "Educational Tours",
    //     icon: "fa-plane-departure",
    //     desc: "Experience global education firsthand with our immersive educational tours. These tours provide students with valuable exposure to international universities, industries, and cultures, helping them make informed decisions about their future study destinations.",
    //     benefits: [
    //       "University Campus Visits",
    //       "Industry Exposure",
    //       "Cultural Immersion",
    //       "Faculty Interactions",
    //     ],
    //   },
    // };

    /* ============================
   MODAL UTILITIES (KEEP)
============================ */

    function openModal(id) {
      const modal = document.getElementById(id);
      if (modal) {
        modal.classList.add("active");
        document.body.style.overflow = "hidden";
      }
    }

    function closeModal(id) {
      const modal = document.getElementById(id);
      if (modal) {
        modal.classList.remove("active");
        document.body.style.overflow = "";
      }
    }

    /* ============================
       COUNTRY MODAL (EVENTS-STYLE)
       Fetch institutes from PHP
    ============================ */

    function openCountryModal(countryId) {
      if (!countryId) return;

      const listContainer = document.getElementById("modal-partners-list");
      listContainer.innerHTML =
        '<p class="text-center text-slate-500 py-4">Loading institutes...</p>';

      fetch("api/get-institutes.php?country_id=" + countryId)
        .then(res => res.text())
        .then(html => {
          listContainer.innerHTML = html;
          openModal("country-modal");
        })
        .catch(() => {
          listContainer.innerHTML =
            '<p class="text-center text-red-500 py-4">Failed to load institutes.</p>';
        });
    }

    // --- NEW SERVICE MODAL LOGIC ---
  function openServiceModal(id) {
  const modal = document.getElementById("service-modal");

  fetch("api/get-service.php?id=" + id)
    .then(res => res.json())
    .then(data => {
      document.getElementById("modal-service-title").textContent = data.title;
      document.getElementById("modal-service-desc").textContent = data.desc;
      document.getElementById("modal-service-icon").innerHTML =
        `<i class="${data.icon}"></i>`;

      const list = document.getElementById("modal-service-benefits");
      list.innerHTML = "";

      data.benefits.forEach(b => {
        list.innerHTML += `
          <li class="flex items-start gap-2">
            <i class="fa-solid fa-check text-green-500 mt-1"></i>
            <span>${b}</span>
          </li>`;
      });

      modal.classList.add("active");
      document.body.style.overflow = "hidden";
    });
}

function closeModal(id) {
  document.getElementById(id).classList.remove("active");
  document.body.style.overflow = "";
}

    // --- EXISTING WEBSITE LOGIC ---

    // Initialize AOS
    AOS.init({
      once: true,
      offset: 100,
      duration: 800,
      easing: "ease-out-cubic",
    });

    // TESTIMONIALS DATA & LOGIC
    // RESTORED: Original content and local paths. Added onError to handle broken local links in preview.
    const testimonials = {
      student: [{
          name: "Ms. Anushka Bhagat,",
          role: "B.Sc - Nursing",
          img: "images\\Untitled design.png",
          text: "This nursing program in India offers excellent hands-on hospital training and global career opportunities, making it a perfect choice for personal and professional growth.",
        },
        {
          name: "Mr. Austin Phiri",
          role: "B.Sc- Medical Radio-Imaging Technology",
          img: "images\\Untitled design 1.png",
          text: "This college combines modern, tech-driven learning and hands-on training with a vibrant, supportive campus life. It is the perfect environment for academic excellence and personal growth.",
        },
        {
          name: "Mr. John Michael Ginni",
          role: "B.Sc - Cardiovascular Technology",
          img: "images\\Untitled design 2.png",
          text: "I am grateful to my career guide and faculty for the support and confidence to pursue my dreams. Their guidance has been instrumental in helping me make the right decisions and gain valuable experience.",
        },
        {
          name: "Mr. Moses Makuei",
          role: "B.Tech- Computer Science and Design",
          img: "images\\Untitled design 3.png",
          text: "Expert guidance helped me overcome career anxiety and find a supportive, professional university in India. It’s a rewarding experience that I highly recommend to any international student.",
        },
        {
          name: "Ms. Induni Nayodhara Weerarathna,",
          role: "B.Sc- Biomedical Sciences",
          img: "images\\Untitled design 4.png",
          text: "As a student I came through a scholarship program and my university experience was truly life-changing during my Bachelor degree in India and now I am living my dream of becoming a scientist, studying Masters in Newcastle University, UK.",
        },
      ],
      University: [{
          name: "Dr. Emily Carter",
          role: "Lincoln American University, Guyana, Latin America",
          img: "image",
          text: "iYou Global Education consistently helps us find dedicated and talented students. Their screening process and pre-departure preparation are outstanding, ensuring students settle in quickly.",
        },
        {
          name: "Prof. James Wilson",
          role: "BAU International University, Batumi, Georgia",
          img: "image",
          text: "We value our partnership with iYou Global. Their professionalism and commitment to student success align perfectly with our university's values. Highly recommended for their transparency.",
        },
        {
          name: "Ms. Sarah Thompson",
          role: "Head of International Recruitment, University of Toronto",
          img: "image",
          text: "The quality of applications we receive through iYou Global is exceptional. They ensure students are well-informed and matched with the right programs, making the admission process smooth.",
        },
      ],
    };

    let testimonialSwiper;

    function initSwiper() {
      testimonialSwiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
          delay: 5000,
          disableOnInteraction: false
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        breakpoints: {
          640: {
            slidesPerView: 1
          },
          768: {
            slidesPerView: 2
          },
          1024: {
            slidesPerView: 3
          },
        },
      });
    }

    function loadTestimonials(type) {
      const wrapper = document.getElementById("testimonials-wrapper");
      const data = testimonials[type];

      document.querySelectorAll(".tab-btn").forEach((btn) => {
        btn.classList.remove(
          "bg-primary-600",
          "text-white",
          "shadow-md",
          "shadow-orange-200"
        );
        btn.classList.add("bg-white", "text-slate-600", "hover:bg-orange-50");
      });
      const activeBtn = document.getElementById(`btn-${type}`);
      if (activeBtn) {
        activeBtn.classList.remove(
          "bg-white",
          "text-slate-600",
          "hover:bg-orange-50"
        );
        activeBtn.classList.add(
          "bg-primary-600",
          "text-white",
          "shadow-md",
          "shadow-orange-200"
        );
      }

      if (testimonialSwiper) testimonialSwiper.destroy(true, true);

      wrapper.innerHTML = "";

      data.forEach((item, index) => {
        const slide = document.createElement("div");
        slide.className = "swiper-slide h-auto";
        slide.innerHTML = `
                    <div class="bg-white p-8 rounded-2xl h-full border border-orange-100 shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="flex items-center gap-4 mb-4">
                            <!-- Added onError fallback to show placeholder if local file is missing -->
                            <img src="${item.img}" 
                                 onerror="this.src='https://placehold.co/200x200?text=User'" 
                                 alt="${item.name}" 
                                 class="w-14 h-14 rounded-full object-cover ring-2 ring-primary-100">
                            <div>
                                <h4 class="font-bold text-slate-900">${item.name}</h4>
                                <p class="text-xs text-slate-500">${item.role}</p>
                            </div>
                        </div>
                        <div class="text-yellow-400 text-sm mb-3">★★★★★</div>
                        <div class="flex-grow">
                             <p class="text-slate-600 italic text-sm line-clamp-4">"${item.text}"</p>
                        </div>
                    </div>
                `;
        wrapper.appendChild(slide);
      });

      initSwiper();
    }

    document.addEventListener("DOMContentLoaded", () => {
      loadTestimonials("student");
    });

    const btn = document.getElementById("mobile-menu-btn");
    const menu = document.getElementById("mobile-menu");

    btn.addEventListener("click", () => {
        menu.classList.toggle("hidden");
        // FIX: When closing the main menu, also close all sub-menus to reset state
        if (menu.classList.contains('hidden')) {
             const openSubmenus = menu.querySelectorAll('[id^="mobile-"]:not(.hidden)');
             openSubmenus.forEach(sm => {
                 sm.classList.add('hidden');
                 const toggleBtn = sm.previousElementSibling;
                 const icon = toggleBtn ? toggleBtn.querySelector(".fa-chevron-down") : null;
                 if(icon) icon.classList.remove("rotate-180");
             });
        }
      });

      menu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
          menu.classList.add('hidden');
        });
      });

    

    // --- MOBILE MENU ACCORDION FUNCTION ---
    function toggleMobileSubmenu(menuId) {
      const submenu = document.getElementById(menuId);
      const icon = document.getElementById('icon-' + menuId);

      if (submenu.classList.contains('hidden')) {
        submenu.classList.remove('hidden');
        icon.classList.add('rotate-180');
      } else {
        submenu.classList.add('hidden');
        icon.classList.remove('rotate-180');
      }
    }

    const header = document.getElementById("main-header");
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        header.classList.add("glass-nav", "shadow-md");
        header.classList.remove("bg-white", "shadow-sm");
      } else {
        header.classList.remove("glass-nav", "shadow-md");
        header.classList.add("bg-white", "shadow-sm");
      }
    });

    const assessmentModal = document.getElementById("assessment-modal");

    function openAssessmentModal() {
      assessmentModal.classList.remove("hidden");
      menu.classList.add("hidden");
    }

    function closeAssessmentModal() {
      assessmentModal.classList.add("hidden");
    }

    function animateValue(obj, start, end, duration) {
      let startTimestamp = null;
      const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);

        // Calculate current value
        const current = Math.floor(progress * (end - start) + start);

        // Format with commas during animation
        obj.innerHTML = current.toLocaleString();

        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          // Final state with plus sign
          obj.innerHTML = end.toLocaleString() + "+";
        }
      };
      window.requestAnimationFrame(step);
    }

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const counters = entry.target.querySelectorAll("[data-target]");
            counters.forEach((counter) => {
              const target = +counter.getAttribute("data-target");
              animateValue(counter, 0, target, 2000);
            });
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.5
      }
    );

    const trustBar = document.getElementById("trust-bar");
    if (trustBar) observer.observe(trustBar);

    document
      .getElementById("assessment-form")
      .addEventListener("submit", function(e) {
        e.preventDefault();
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerText;

        btn.innerText = "Sending...";
        btn.disabled = true;

        setTimeout(() => {
          // Console log instead of alert for better UX in this demo
          console.log("Assessment request submitted successfully.");

          btn.innerText = "Sent Successfully!";
          btn.classList.add("bg-green-600", "hover:bg-green-600");

          setTimeout(() => {
            closeAssessmentModal();
            this.reset();
            btn.innerText = originalText;
            btn.disabled = false;
            btn.classList.remove("bg-green-600", "hover:bg-green-600");
          }, 2000);
        }, 1500);
      });
  </script>
</body>

</html>