<?php
require_once __DIR__ . '/admin/config/database.php';

if (!isset($_GET['slug'])) {
    header("Location: BlogPage.php");
    exit;
}

$slug = mysqli_real_escape_string($conn, $_GET['slug']);

/* MAIN BLOG */
$blog = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT b.*, c.name AS category_name
         FROM blogs b
         LEFT JOIN categories c ON b.category_id = c.id
         WHERE b.slug='$slug' AND b.status='published'"
    )
);

if (!$blog) {
    header("Location: BlogPage.php");
    exit;
}

/* RELATED BLOGS */
$related = mysqli_query($conn,
    "SELECT b.*, c.name AS category_name
     FROM blogs b
     LEFT JOIN categories c ON b.category_id = c.id
     WHERE b.status='published'
     AND b.category_id='{$blog['category_id']}'
     AND b.id != {$blog['id']}
     ORDER BY b.created_at DESC
     LIMIT 2"
);
?>


<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   
 
<title><?= $blog['seo_title'] ?: $blog['title'] ?></title>

<meta name="description" content="<?= $blog['meta_description'] ?>">
<meta name="keywords" content="<?= $blog['meta_keywords'] ?>">

<link rel="canonical" href="https://iyouglobal.com/blog/<?= $blog['slug'] ?>">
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
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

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

      /* --- MENU STYLES FROM MAIN SITE --- */
      .glass-nav {
        background: rgba(255, 255, 255, 0.95);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(240, 135, 59, 0.15);
        transition: all 0.3s ease;
      }

      /* Dropdown specific styles */
      .dropdown:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
      }
      /* -------------------------------- */

      /* Typography specific to blog */
      .article-content p {
        margin-bottom: 1.5rem;
        line-height: 1.8;
        font-size: 1.125rem;
        color: #4a5568;
      }
      .article-content h2 {
        font-family: "Poppins", sans-serif;
        font-size: 1.875rem;
        font-weight: 700;
        color: #392a54;
        margin-top: 2.5rem;
        margin-bottom: 1rem;
      }
      .article-content h3 {
        font-family: "Poppins", sans-serif;
        font-size: 1.5rem;
        font-weight: 600;
        color: #f0873b;
        margin-top: 2rem;
        margin-bottom: 0.75rem;
      }
      .article-content ul {
        list-style: none;
        margin-bottom: 1.5rem;
      }
      .article-content li {
        position: relative;
        padding-left: 1.5rem;
        margin-bottom: 0.75rem;
        color: #4a5568;
      }
      .article-content li::before {
        content: "\f00c";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        color: #f0873b;
      }
      blockquote {
        border-left: 4px solid #f0873b;
        padding-left: 1.5rem;
        font-style: italic;
        color: #5d4d7e;
        background: #fff7ed;
        padding: 1.5rem;
        border-radius: 0 0.5rem 0.5rem 0;
        margin: 2rem 0;
      }
    </style>
  </head>
  <body class="font-sans text-slate-800 antialiased overflow-x-hidden">
    <!-- HEADER (Identical to Main Site) -->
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
            <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer">
              <img
                src="logo\\iYou Transparent logo with Canva_1500px_08.png"
                alt="iYou Global Education"
                class="h-12 w-auto object-contain"
                
              />
            </div>
          </a>

          <!-- Desktop Nav -->
          <nav class="hidden md:flex space-x-8 items-center">
            <!-- ABOUT US DROPDOWN -->
            <div class="relative group dropdown">
              <a
                href="index.php#About"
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
                href="index.php#destinations"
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

      <!-- Mobile Menu (Corrected logic and structure) -->
      <div
        id="mobile-menu"
        class="hidden md:hidden bg-white border-t border-orange-100 absolute w-full top-20 shadow-lg max-h-[80vh] overflow-y-auto z-40"
      >
        <div class="px-4 pt-2 pb-6 space-y-2">
          <!-- Mobile: About Us Dropdown -->
          <div>
            <a
                href="index.php#About"
                class="flex items-center text-slate-600 hover:text-primary-600 font-medium transition cursor-pointer"
              >
                About Us
              </a>
          </div>

          <!-- Mobile: Services Dropdown -->
          <div>
            <button
              onclick="toggleMobileSubmenu('mobile-submenu-services')"
              class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50 transition-colors"
            >
              Services
              <i
                class="fa-solid fa-chevron-down text-xs transition-transform duration-200"
              ></i>
            </button>
            <div
              id="mobile-submenu-services"
              class="hidden pl-6 mt-1 space-y-1 bg-orange-50/30 rounded-md"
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
              class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-primary-600 hover:bg-orange-50 transition-colors"
            >
              Countries
              <i
                class="fa-solid fa-chevron-down text-xs transition-transform duration-200"
              ></i>
            </button>
            <div
              id="mobile-submenu-countries"
              class="hidden pl-6 mt-1 space-y-1 bg-orange-50/30 rounded-md"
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
      <!-- BLOG HERO SECTION -->
      <section class="relative h-[60vh] flex items-center justify-center overflow-hidden">
  <div class="absolute inset-0 z-0">
    <img
      src="admin/assets/uploads/blogs/<?= htmlspecialchars($blog['image']) ?>"
      alt="<?= htmlspecialchars($blog['title']) ?>"
      class="w-full h-full object-cover"
    />
    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/50 to-slate-900/30"></div>
  </div>

  <div class="container mx-auto px-4 z-10 text-center">
    <div class="inline-block px-3 py-1 bg-primary-600 text-white text-xs font-bold rounded-full mb-4 uppercase tracking-wider">
      <?= htmlspecialchars($blog['category']) ?>
    </div>

    <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-white mb-6 leading-tight">
      <?= htmlspecialchars($blog['title']) ?>
    </h1>

    <div class="flex items-center justify-center gap-4 text-white/80 text-sm">
      <span><i class="fa-regular fa-calendar"></i>
        <?= date("F d, Y", strtotime($blog['created_at'])) ?>
      </span>
      <span>•</span>
      <span><i class="fa-regular fa-clock"></i>
        <?= (int)$blog['read_time'] ?> Min Read
      </span>
    </div>
  </div>
</section>


      <!-- ARTICLE CONTENT -->
      <section class="py-20 bg-white relative">
        <div class="container mx-auto px-4">
          <div class="flex flex-col lg:flex-row gap-12">
            <!-- Main Content Column -->
            <div class="lg:w-2/3">
              <!-- Breadcrumbs -->
              <nav class="flex text-sm text-slate-500 mb-8">
                <a
                  href="index.html"
                  class="hover:text-primary-600"
                  >Home</a
                >
                <span class="mx-2">/</span>
                <a
                  href="BlogPage.html"
                  class="hover:text-primary-600"
                  >Insights</a
                >
                <span class="mx-2">/</span>
                <span class="text-slate-800 font-semibold"
                  >Abroad Benefits</span
                >
              </nav>

             <div class="article-content">
  <?= $blog['content'] ?>
</div>

            </div>

            <!-- Sidebar -->
            <div class="lg:w-1/3">
              <div class="sticky top-24 space-y-8">
                <!-- Related Posts -->
                <div
                  class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"
                >
                  <h4
                    class="font-bold text-slate-900 mb-4 border-b border-slate-100 pb-2"
                  >
                    Related Posts
                  </h4>
                  <?php
// First try: same category
$catId  = (int)$blog['category_id'];
$blogId = (int)$blog['id'];

$related = mysqli_query(
  $conn,
  "SELECT b.*, c.name AS category_name
   FROM blogs b
   LEFT JOIN categories c ON b.category_id = c.id
   WHERE b.status = 'published'
   AND b.category_id = $catId
   AND b.id != $blogId
   ORDER BY b.created_at DESC
   LIMIT 2"
);

if (mysqli_num_rows($related) == 0) {
  $related = mysqli_query(
    $conn,
    "SELECT b.*, c.name AS category_name
     FROM blogs b
     LEFT JOIN categories c ON b.category_id = c.id
     WHERE b.status = 'published'
     AND b.id != $blogId
     ORDER BY b.created_at DESC
     LIMIT 2"
  );
}

?>

                 <div class="space-y-4">

  <?php while ($r = mysqli_fetch_assoc($related)): ?>
    <a href="blog.php?slug=<?= urlencode($r['slug']) ?>" class="flex gap-3 group">

      <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden shrink-0">
        <img
          src="admin/assets/uploads/blogs/<?= htmlspecialchars($r['image']) ?>"
          alt="<?= htmlspecialchars($r['title']) ?>"
          class="w-full h-full object-cover"
        />
      </div>

      <div>
        <h5
          class="font-bold text-slate-800 text-sm leading-snug group-hover:text-primary-600 transition"
        >
          <?= htmlspecialchars($r['title']) ?>
        </h5>

        <span class="text-xs text-slate-500 mt-1 block">
          <?= date("F d, Y", strtotime($r['created_at'])) ?>
        </span>
      </div>

    </a>
  <?php endwhile; ?>

</div>

                </div>

                

                <!-- Subscribe Widget -->
                <div
                  class="bg-gradient-to-br from-primary-600 to-primary-800 p-6 rounded-2xl text-white shadow-lg"
                >
                  <h4 class="font-bold text-lg mb-2">
                    Subscribe to our Newsletter
                  </h4>
                  <p class="text-white/80 text-sm mb-4">
                    Get weekly scholarship updates and study abroad tips.
                  </p>
                  <form class="space-y-2">
                    <input
                      type="email"
                      placeholder="Your email address"
                      class="w-full px-4 py-2 rounded-lg text-slate-800 text-sm focus:outline-none"
                    />
                    <button
                      onclick="handleSubscribe(event)"
                      class="w-full bg-white text-primary-700 font-bold py-2 rounded-lg hover:bg-orange-50 transition text-sm"
                    >
                      Subscribe
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- FOOTER (Updated to match Index.html with Map) -->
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

    <!-- ASSESSMENT MODAL (Required for header button functionality) -->
    <div
      id="assessment-modal"
      class="fixed inset-0 z-[60] hidden overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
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
          <button
            type="button"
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

              <form
                id="assessment-form"
                onsubmit="handleFormSubmit(event)"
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

      // Mobile Menu Logic (Copied from Main Site)
      const btn = document.getElementById("mobile-menu-btn");
      const menu = document.getElementById("mobile-menu");

      if (btn && menu) {
        btn.addEventListener("click", () => {
          menu.classList.toggle("hidden");
        });
      }

      // Add missing function to toggle mobile submenus
      function toggleMobileSubmenu(submenuId) {
        const submenu = document.getElementById(submenuId);
        const btn = submenu.previousElementSibling; // The button that was clicked
        const icon = btn.querySelector("i.fa-chevron-down");

        // Toggle visibility
        if (submenu.classList.contains("hidden")) {
            submenu.classList.remove("hidden");
            // Rotate icon
            if(icon) icon.style.transform = "rotate(180deg)";
        } else {
            submenu.classList.add("hidden");
            // Reset icon
            if(icon) icon.style.transform = "rotate(0deg)";
        }
      }

      // Sticky Header Logic (Copied from Main Site)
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

      function handleFormSubmit(e) {
        e.preventDefault();
        const formBtn = e.target.querySelector('button[type="submit"]');
        const formContainer = e.target;

        formBtn.innerText = "Sending...";
        formBtn.disabled = true;

        setTimeout(() => {
          formContainer.innerHTML = `
                    <div class="text-center py-4 space-y-3">
                        <i class="fa-solid fa-circle-check text-5xl text-green-500 mb-3 animate-fade-in-up"></i>
                        <h3 class="text-xl font-bold text-slate-900">Thank You!</h3>
                        <p class="text-base font-semibold text-slate-800">Request Sent Successfully!</p>
                        <p class="text-sm text-slate-500">We've received your profile details and an expert counselor will contact you shortly.</p>
                    </div>
                `;
          setTimeout(() => {
            closeAssessmentModal();
          }, 3000);
        }, 1500);
      }

      function handleSubscribe(e) {
        e.preventDefault();
        const formContainer = e.target.closest("form");
        formContainer.innerHTML = `
                <div class="text-center w-full py-2 bg-white/10 rounded-full border border-white/20">
                    <i class="fa-solid fa-check text-xl text-orange-200 mr-2"></i>
                    <span class="font-semibold text-sm">Subscribed successfully!</span>
                </div>
            `;
      }
    </script>
  </body>
</html>