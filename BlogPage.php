
<?php include('admin/config/database.php');
 ?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>All Insights | iYou Global Education Education</title>
    <meta
      name="description"
      content="Browse our complete collection of articles on study abroad trends, global economics, and student life."
    />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Poppins:wght@500;600;700;800&display=swap"
      rel="stylesheet"
    />

    <!-- Icons -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />

    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              // THEME PALETTE (Copied from main file for consistency)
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
            },
            fontFamily: {
              sans: ["Inter", "sans-serif"],
              serif: ["Playfair Display", "serif"],
              heading: ["Poppins", "sans-serif"],
            },
            animation: {
              "fade-in-up": "fadeInUp 0.8s ease-out",
            },
            keyframes: {
              fadeInUp: {
                "0%": { opacity: "0", transform: "translateY(20px)" },
                "100%": { opacity: "1", transform: "translateY(0)" },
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
        background: linear-gradient(
          135deg,
          #fff7ed 0%,
          #ffffff 50%,
          #fff7ed 100%
        );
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

      .blog-card:hover .blog-img {
        transform: scale(1.05);
      }
      .blog-card:hover h3 {
        color: #ea580c; /* primary-600 */
      }

      /* Modal classes copied from main file for consistency */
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

      /* FIX: Dropdown specific styles copied from main file to enable hover functionality */
      .dropdown:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
      }
    </style>
  </head>
  <body class="font-sans text-slate-800 antialiased overflow-x-hidden">
    <!-- HEADER (Matched to Educational website 7) -->
    <header
      id="main-header"
      class="fixed w-full top-0 z-50 transition-all duration-300 bg-white/80 shadow-sm backdrop-blur-sm"
    >
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
          <!-- Logo -->
          <a
            href="index.php"
            class="flex-shrink-0 flex items-center gap-2 cursor-pointer"
          >
            <img
              src="logo\\iYou Transparent logo with Canva_1500px_08.png"
              alt="iYou Global Education"
              class="h-12 w-auto object-contain"
            />
          </a>

          <!-- Desktop Nav -->
          <nav class="hidden md:flex space-x-8 items-center">
            <!-- ABOUT US DROPDOWN -->
            <div class="relative group dropdown">
              <a
                href="index.php#About Us"
                class="flex items-center text-slate-600 hover:text-primary-600 font-medium transition cursor-pointer"
              >
                About Us
              </a>
            </div>

            <!-- SERVICES DROPDOWN -->
            <div class="relative group dropdown">
              <a
                href="index.php#services"
                class="flex items-center text-slate-600 hover:text-primary-600 font-medium transition cursor-pointer"
              >
                Services
                <i
                  class="fa-solid fa-chevron-down text-xs ml-1 transition-transform"
                ></i>
              </a>
              <div
                class="dropdown-menu absolute left-1/2 -translate-x-1/2 mt-0 w-60 bg-white rounded-lg shadow-xl border border-orange-100 opacity-0 invisible transition-all duration-200 transform translate-y-0.5 pointer-events-none group-hover:pointer-events-auto z-50"
              >
                <div class="p-1">
                  <a
                    href="index.php#services"
                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-orange-50 hover:text-primary-600 rounded-md transition"
                  >
                    Education
                  </a>
                  <a
                    href="index.php#medical-partner"
                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-orange-50 hover:text-primary-600 rounded-md transition"
                  >
                    Medical Tourism
                  </a>
                </div>
              </div>
            </div>

            <!-- COUNTRIES DROPDOWN -->
            <div class="relative group dropdown">
              <a
                href="index.html#destinations"
                class="flex items-center text-slate-600 hover:text-primary-600 font-medium transition cursor-pointer"
              >
                Countries
                <i
                  class="fa-solid fa-chevron-down text-xs ml-1 transition-transform"
                ></i>
              </a>
              <div
                class="dropdown-menu absolute left-1/2 -translate-x-1/2 mt-0 w-60 bg-white rounded-lg shadow-xl border border-orange-100 opacity-0 invisible transition-all duration-200 transform translate-y-0.5 pointer-events-none group-hover:pointer-events-auto z-50"
              >
                <div class="p-1">
                  <a
                    href="index.php#destinations"
                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-orange-50 hover:text-primary-600 rounded-md transition"
                  >
                    Top Destinations
                  </a>
                  <a
                    href="FDpage.php"
                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-orange-50 hover:text-primary-600 rounded-md transition"
                  >
                    View All Destinations
                  </a>
                </div>
              </div>
            </div>

            <a
              href="index.php#testimonials"
              class="text-slate-600 hover:text-primary-600 font-medium transition"
              >Stories</a
            >
            <a
              href="index.php#events-section"
              class="text-slate-600 hover:text-primary-600 font-medium transition"
              >News & Updates</a
            >
            <a
              href="BlogPage.php"
              class="text-slate-600 hover:text-primary-600 font-medium transition"
              >Blog</a
            >
          </nav>

          <!-- CTA & Mobile Toggle -->
          <div class="flex items-center gap-4">
            <button
              onclick="openAssessmentModal()"
              class="hidden md:block bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 text-white px-6 py-2.5 rounded-full font-semibold shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 text-sm"
            >
              Free Assessment
            </button>

            <!-- Mobile Menu Button -->
            <button
              id="mobile-menu-btn"
              type="button"
              title="Open mobile menu"
              class="md:hidden text-slate-700 focus:outline-none p-2 hover:text-primary-600 transition"
            >
              <i class="fa-solid fa-bars text-2xl"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div
        id="mobile-menu"
        class="hidden md:hidden bg-white border-t border-orange-100 absolute w-full shadow-lg max-h-[80vh] overflow-y-auto"
      >
        <div class="px-4 pt-2 pb-6 space-y-2">
          <!-- Mobile: About Us Dropdown -->
          <div>
             <a
                href="index.php#About Us"
                class="flex items-center text-slate-600 hover:text-primary-600 font-medium transition cursor-pointer"
              >
                About Us
              </a>
          </div>

          <!-- Mobile: Services Dropdown -->
          <div>
            <button
              onclick="toggleMobileSubmenu('mobile-submenu-services')"
              class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50"
            >
              Services
              <i
                class="fa-solid fa-chevron-down text-xs transition-transform"
              ></i>
            </button>
            <div
              id="mobile-submenu-services"
              class="hidden pl-6 mt-1 space-y-1 bg-orange-50/50 rounded-md"
            >
              <a
                href="index.php#services"
                class="block px-3 py-2 text-sm font-medium text-slate-600 hover:text-primary-600"
                >Education</a
              >
              <a
                href="index.php#medical-partner"
                class="block px-3 py-2 text-sm font-medium text-slate-600 hover:text-primary-600"
                >Medical Tourism</a
              >
            </div>
          </div>

          <!-- Mobile: Countries Dropdown -->
          <div>
            <button
              onclick="toggleMobileSubmenu('mobile-submenu-countries')"
              class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50"
            >
              Countries
              <i
                class="fa-solid fa-chevron-down text-xs transition-transform"
              ></i>
            </button>
            <div
              id="mobile-submenu-countries"
              class="hidden pl-6 mt-1 space-y-1 bg-orange-50/50 rounded-md"
            >
              <a
                href="index.php#destinations"
                class="block px-3 py-2 text-sm font-medium text-slate-600 hover:text-primary-600"
                >Top Destinations</a
              >
              <a
                href="FDpage.php"
                class="block px-3 py-2 text-sm font-medium text-slate-600 hover:text-primary-600"
                >View All Destinations</a
              >
            </div>
          </div>

          <!-- Standard Links -->
          <a
            href="index.php#testimonials"
            class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50"
            >Stories</a
          >
          <a
            href="index.php#events-section"
            class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50"
            >News & Updates</a
          >
          <a
            href="BlogPage.php"
            class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50"
            >Blog</a
          >

          <button
            onclick="openAssessmentModal()"
            class="w-full mt-4 bg-primary-600 text-white px-4 py-3 rounded-lg font-semibold shadow-md"
          >
            Start Free Assessment
          </button>
        </div>
      </div>
    </header>

    <main class="pt-20">
      <!-- HERO SECTION -->
      <section
        class="relative h-[50vh] flex items-center justify-center overflow-hidden bg-slate-900"
      >
        <!-- Background Pattern -->
        <div class="absolute inset-0 z-0">
          <img
            src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
            alt="Insights Background"
            class="w-full h-full object-cover opacity-30"
          />
          <div
            class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/50 to-transparent"
          ></div>
        </div>

        <div class="container mx-auto px-4 z-10 text-center" data-aos="fade-up">
          <span
            class="inline-block py-1 px-4 rounded-full bg-white/10 text-orange-200 border border-orange-500/30 text-sm font-semibold mb-6 backdrop-blur-sm"
          >
            iYou Global Education Insights
          </span>
          <h1
            class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-white mb-6 leading-tight"
          >
           Latest Trends & Expert Advice <br />
            
          </h1>
          <p class="text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
            Stay updated with the latest trends in global education, economy,
            and student life. Your go-to resource for making informed study
            abroad decisions.
          </p>
        </div>
      </section>

      <!-- FILTERS & GRID -->
      <section class="py-16 md:py-24 relative">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
          <!-- UNIVERSAL SEARCH BAR -->
          <div class="max-w-xl mx-auto mb-12 relative" data-aos="fade-up">
            <input
              type="text"
              id="searchInput"
              placeholder="Search insights, topics, or trends..."
              class="w-full pl-12 pr-4 py-4 rounded-full border border-slate-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition text-slate-700 bg-white placeholder:text-slate-400"
            />
            <i
              class="fa-solid fa-search absolute left-5 top-1/2 -translate-y-1/2 text-primary-500 text-lg"
            ></i>
          </div>
<?php
$blogs = mysqli_query(
  $conn,
  "SELECT blogs.*, categories.name AS category_name
   FROM blogs
   LEFT JOIN categories ON categories.id = blogs.category_id
   WHERE blogs.status = 'published'
   ORDER BY blogs.created_at DESC"
);
?>

          <!-- Blog Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" id="blog-grid">

  <?php if(mysqli_num_rows($blogs) > 0): ?>
    <?php $delay = 0; ?>
    <?php while($blog = mysqli_fetch_assoc($blogs)): ?>

      <article
        class="blog-card bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 flex flex-col h-full group"
        data-aos="fade-up"
        data-aos-delay="<?= $delay ?>"
      >
        <a
          href="blogdetail.php?slug=<?= urlencode($blog['slug']) ?>"
          class="block h-56 overflow-hidden relative"
        >

        
          <!-- CATEGORY -->
          <span
            class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary-600 z-10 shadow-sm tag-label"
          >
            <?= htmlspecialchars($blog['category_name']) ?>
          </span>

          <!-- IMAGE -->
          <img
            src="admin/assets/uploads/blogs/<?= htmlspecialchars($blog['image']) ?>"
            alt="<?= htmlspecialchars($blog['title']) ?>"
            class="blog-img w-full h-full object-cover transition-transform duration-500"
          />
        </a>

        <div class="p-6 flex flex-col flex-grow">

          <!-- META -->
          <div
            class="flex items-center gap-2 text-xs text-slate-400 mb-3 font-medium uppercase tracking-wide"
          >
            <span>
              <i class="fa-regular fa-calendar mr-1"></i>
              <?= date("M d, Y", strtotime($blog['created_at'])) ?>
            </span>
            <span>•</span>
            <span><?= (int)$blog['read_time'] ?> Min Read</span>
          </div>

          <!-- TITLE -->
          <h3
            class="text-xl font-bold text-slate-900 mb-3 leading-snug transition-colors"
          >
            <a href="blogdetail.php?slug=<?= urlencode($blog['slug']) ?>">
              <?= htmlspecialchars($blog['title']) ?>
            </a>
          </h3>

          <!-- EXCERPT -->
          <p class="text-slate-600 text-sm line-clamp-3 mb-6 flex-grow">
            <?= htmlspecialchars(substr(strip_tags($blog['content']), 0, 160)) ?>…
          </p>

          <!-- READ MORE -->
          <a
            href="blogdetail.php?slug=<?= urlencode($blog['slug']) ?>"
            class="inline-flex items-center text-primary-600 font-bold text-sm hover:text-primary-700 transition"
          >
            Read Article
            <i
              class="fa-solid fa-arrow-right ml-2 text-xs transition-transform group-hover:translate-x-1"
            ></i>
          </a>
        </div>
      </article>

      <?php $delay += 100; ?>
    <?php endwhile; ?>

  <?php else: ?>
    <!-- NO RESULTS -->
    <div id="no-results" class="col-span-full text-center py-12">
      <div class="text-slate-300 text-6xl mb-4">
        <i class="fa-solid fa-magnifying-glass-chart"></i>
      </div>
      <h3 class="text-xl font-bold text-slate-800">
        No articles found
      </h3>
      <p class="text-slate-500">
        Please check back later.
      </p>
    </div>
  <?php endif; ?>

</div>


          <!-- Newsletter Box -->
          <div
            class="mt-20 bg-gradient-to-br from-primary-600 to-primary-800 rounded-3xl p-8 md:p-12 text-center text-white relative overflow-hidden shadow-2xl"
            data-aos="fade-up"
          >
            <div
              class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"
            ></div>
            <div class="relative z-10 max-w-2xl mx-auto">
              <i
                class="fa-regular fa-envelope-open text-4xl mb-4 text-orange-200"
              ></i>
              <h2 class="text-2xl md:text-3xl font-bold font-serif mb-4">
                Subscribe to our Weekly Insights
              </h2>
              <p class="text-orange-100 mb-8">
                Get the latest scholarship updates, study abroad tips, and
                economic trends delivered straight to your inbox.
              </p>

              <form class="flex flex-col sm:flex-row gap-3">
                <input
                  type="email"
                  placeholder="Enter your email address"
                  class="w-full px-5 py-3 rounded-full text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-300"
                />
                <!-- Updated button click handler to avoid original alert() -->
                <button
                  type="button"
                  onclick="handleNewsletterSubscription(event)"
                  class="bg-white text-primary-700 font-bold px-8 py-3 rounded-full hover:bg-orange-50 transition shadow-lg"
                >
                  Subscribe
                </button>
              </form>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- FOOTER (Updated to match index.html) -->
    <footer
      class="bg-gray-900 text-gray-400 pt-16 pb-8 text-sm border-t border-orange-900/30"
    >
      <div class="container mx-auto px-4">
        <!-- Adjusted grid layout -->
        <div
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12"
        >
          <!-- Brand (Col 1 & 2 on desktop) -->
          <div class="lg:col-span-1">
            <div class="flex items-center gap-2 mb-4 text-white">
              <i
                class="fa-solid fa-graduation-cap text-2xl text-primary-500"
              ></i>
              <span class="font-serif text-2xl font-bold"
                >iYou Global Education</span
              >
            </div>
            <p class="mb-6 leading-relaxed">
              Helping students achieve their study abroad dreams with integrity,
              transparency, and expertise.
            </p>
            <div class="flex gap-4">
              <a
                href="https://www.facebook.com/profile.php?id=61585360184790"
                class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-600 hover:text-white transition"
                ><i class="fa-brands fa-facebook-f"></i
              ></a>
              <a
                href="https://www.instagram.com/iyou_global/"
                class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-600 hover:text-white transition"
                ><i class="fa-brands fa-instagram"></i
              ></a>
              <a
                href="https://www.linkedin.com/company/iyou-global-education/?viewAsMember=true"
                class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-600 hover:text-white transition"
                ><i class="fa-brands fa-linkedin-in"></i
              ></a>
              <a
                href="https://www.youtube.com/@iYouGlobal"
                class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-600 hover:text-white transition"
                ><i class="fa-brands fa-youtube"></i
              ></a>
            </div>
          </div>

          <!-- Links 1 (Company) (Col 3 on desktop) -->
          <div>
            <h4
              class="text-white font-bold mb-4 uppercase tracking-wider text-xs"
            >
              Company
            </h4>
            <ul class="space-y-2">
              <li>
                <a href="AboutPage.html" class="hover:text-primary-500 transition"
                  >About Us</a
                >
              </li>
              <li>
                <a href="index.php#testimonials" class="hover:text-primary-500 transition"
                  >Success Stories</a
                >
              </li>
              <li>
                <a href="FDpage.php" class="hover:text-primary-500 transition"
                  >Careers</a
                >
              </li>
              <li>
                <a href="index.php#services" class="hover:text-primary-500 transition"
                  >Services</a
                >
              </li>
            </ul>
          </div>

          <!-- Contact Info -->
          <div>
            <h4
              class="text-white font-bold mb-4 uppercase tracking-wider text-xs"
            >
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
              class="text-white font-bold mb-4 uppercase tracking-wider text-xs"
            >
              Our Location
            </h4>
            <div
              class="w-full h-36 rounded-xl overflow-hidden shadow-lg border border-gray-800"
            >
              <!-- Placeholder for Map Iframe (Replace with actual embed code) -->
              <iframe
                src="https://maps.google.com/maps?q=iYou%20Global%20Education%20AFOF-87%20Gaur%20World%20Smart%20Street%20Mall&t=&z=15&ie=UTF8&iwloc=&output=embed"
                width="100%"
                height="100%"
                style="border: 0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Office Location Map"
              >
              </iframe>
            </div>
          </div>
        </div>

        <div
          class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4"
        >
          <p>
            &copy; 2025 iYou Global Consulting & Services Pvt. Ltd.
          All rights reserved.
          </p>
          <div class="flex gap-6">
            <a
              href="file:///D:/Downloads/iYou%20Global%20Website%20Privacy%20Policy.pdf"
              class="hover:text-primary-500 transition"
              >Privacy Policy</a
            >
            <a href="terms.html" class="hover:text-primary-500 transition"
              >Terms & Conditions</a
            >
          </div>
        </div>
      </div>
    </footer>

    <!-- ASSESSMENT MODAL (Copied from index.html) -->
    <div
      id="assessment-modal"
      class="fixed inset-0 z-[60] hidden overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
      <!-- Backdrop -->
      <div
        class="fixed inset-0 bg-slate-900/75 transition-opacity backdrop-blur-sm"
        onclick="closeAssessmentModal()"
      ></div>

      <div
        class="flex min-h-full items-center justify-center p-4 text-center sm:p-0"
      >
        <div
          class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border-t-4 border-primary-600"
        >
          <!-- Close Button -->
          <button
            type="button"
            title="Close assessment modal"
            onclick="closeAssessmentModal()"
            class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full p-1 transition"
          >
            <i class="fa-solid fa-xmark text-xl"></i>
          </button>

          <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
            <div class="text-center sm:text-left">
              <div
                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 sm:mx-0 sm:h-10 sm:w-10 mb-4"
              >
                <i class="fa-regular fa-paper-plane text-primary-600"></i>
              </div>
              <h3
                class="text-xl font-bold leading-6 text-slate-900"
                id="modal-title"
              >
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
                class="mt-6 space-y-4"
              >
                <div>
                  <label
                    for="name"
                    class="block text-sm font-medium text-slate-700"
                    >Full Name</label
                  >
                  <input
                    type="text"
                    name="name"
                    id="name"
                    required
                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm"
                    placeholder="John Doe"
                  />
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label
                      for="phone"
                      class="block text-sm font-medium text-slate-700"
                      >Phone</label
                    >
                    <input
                      type="tel"
                      name="phone"
                      id="phone"
                      required
                      class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm"
                      placeholder="+91..."
                    />
                  </div>
                  <div>
                    <label
                      for="email"
                      class="block text-sm font-medium text-slate-700"
                      >Email</label
                    >
                    <input
                      type="email"
                      name="email"
                      id="email"
                      required
                      class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm"
                      placeholder="you@example.com"
                    />
                  </div>
                </div>

                <div>
                  <label
                    for="country"
                    class="block text-sm font-medium text-slate-700"
                    >Preferred Destination</label
                  >
                  <select
                    id="country"
                    name="country"
                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm bg-white"
                  >
                    <option>USA</option>
                    <option>UK</option>
                    <option>Canada</option>
                    <option>Australia</option>
                    <option>Germany</option>
                    <option>Ireland</option>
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
                    class="block text-sm font-medium text-slate-700"
                    >Any specific questions?</label
                  >
                  <textarea
                    name="message"
                    id="message"
                    rows="2"
                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 border p-2 text-sm"
                  ></textarea>
                </div>

                <div class="mt-6">
                  <button
                    type="submit"
                    class="inline-flex w-full justify-center rounded-md bg-primary-600 px-3 py-3 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 transition sm:w-auto sm:min-w-full"
                  >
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
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init({
        once: true,
        duration: 800,
        easing: "ease-out-cubic",
      });

      // Mobile Menu Toggle
      const btn = document.getElementById("mobile-menu-btn");
      const menu = document.getElementById("mobile-menu");
      if (btn && menu) {
        btn.addEventListener("click", () => {
          menu.classList.toggle("hidden");
        });
      }

      // NEW FUNCTION: Mobile Submenu Toggle
      function toggleMobileSubmenu(submenuId) {
        const submenu = document.getElementById(submenuId);
        // Find the chevron icon in the button that triggered this
        // The structure is button > text + i.fa-chevron-down
        // We can find the button by looking at the previous sibling of the submenu
        const button = submenu.previousElementSibling;
        const icon = button.querySelector("i.fa-chevron-down");

        if (submenu.classList.contains("hidden")) {
          submenu.classList.remove("hidden");
          // Rotate icon 180deg
          if (icon) {
            icon.style.transform = "rotate(180deg)";
            icon.style.transition = "transform 0.3s ease";
          }
        } else {
          submenu.classList.add("hidden");
          // Rotate icon back
          if (icon) {
            icon.style.transform = "rotate(0deg)";
          }
        }
      }

      // Sticky Header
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

      // Modal Logic
      const assessmentModal = document.getElementById("assessment-modal");
      function openAssessmentModal() {
        assessmentModal.classList.remove("hidden");
        if (menu) menu.classList.add("hidden");
      }
      function closeAssessmentModal() {
        assessmentModal.classList.add("hidden");
      }

      // --- Assessment Form Submission Logic (from main file) ---
      // We use a custom submission handler to simulate success and avoid alert()
      document
        .getElementById("assessment-form")
        .addEventListener("submit", function (e) {
          e.preventDefault();

          // In a real application, you would perform the form submission (e.g., fetch to Formspree).
          // Since this is static HTML, we simulate the success feedback.

          const form = this;
          const btn = form.querySelector('button[type="submit"]');
          const originalText = btn.innerText;
          const modalTitle = document.getElementById("modal-title");

          btn.innerText = "Sending...";
          btn.disabled = true;

          setTimeout(() => {
            console.log("Assessment request submitted successfully.");

            // Show success state
            modalTitle.innerText = "Request Sent!";
            form.innerHTML = `
                    <div class="text-center py-6">
                        <i class="fa-solid fa-circle-check text-5xl text-green-500 mb-3"></i>
                        <p class="text-lg font-semibold text-slate-800">Your request has been received!</p>
                        <p class="text-sm text-slate-500 mt-2">Our team will contact you within 24 hours.</p>
                        <button type="button" onclick="closeAssessmentModal()" class="mt-4 bg-primary-600 text-white px-6 py-2 rounded-full font-bold hover:bg-primary-700 transition">
                            Close
                        </button>
                    </div>
                `;

            // Reset after 3 seconds for the next time the modal is opened
            setTimeout(() => {
              closeAssessmentModal();
              location.reload(); // Reload to reset the form structure for subsequent opens
            }, 3000);
          }, 1500);
        });

      // --- Newsletter Submission Logic (Updated from original to match style and avoid alert) ---
      function handleNewsletterSubscription(e) {
        e.preventDefault();
        const formContainer = e.target.closest("form");
        formContainer.innerHTML = `
                <div class="text-center w-full py-4 bg-white/10 rounded-full border border-white/20">
                    <i class="fa-solid fa-check text-xl text-orange-200 mr-2"></i>
                    <span class="font-semibold text-sm">Subscribed successfully!</span>
                </div>
            `;
      }

      // --- SEARCH FUNCTIONALITY ---
      const searchInput = document.getElementById("searchInput");
      const blogCards = document.querySelectorAll(".blog-card");
      const noResults = document.getElementById("no-results");

      searchInput.addEventListener("input", (e) => {
        const term = e.target.value.toLowerCase().trim();
        let hasResults = false;

        blogCards.forEach((card) => {
          const title = card.querySelector("h3").textContent.toLowerCase();
          const desc = card.querySelector("p").textContent.toLowerCase();
          const tag = card
            .querySelector(".tag-label")
            .textContent.toLowerCase();

          if (
            title.includes(term) ||
            desc.includes(term) ||
            tag.includes(term)
          ) {
            card.style.display = "flex"; // Restore display flex
            hasResults = true;
          } else {
            card.style.display = "none";
          }
        });

        // Show "No Results" message if no cards match
        if (noResults) {
          if (!hasResults && term !== "") {
            noResults.classList.remove("hidden");
          } else {
            noResults.classList.add("hidden");
          }
        }
      });
    </script>
  </body>
</html>