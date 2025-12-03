<?php
include 'config.php';


function esc($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


$slug = $_GET['slug'] ?? '';


if (isset($conn) && $conn instanceof mysqli) {
    // use existing $conn
} elseif (function_exists('getDBConnection')) {
    $conn = getDBConnection();
} else {
   
    if (defined('DB_HOST') && defined('DB_USER') && defined('DB_PASS') && defined('DB_NAME')) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    } else {
        $conn = new mysqli('localhost', 'root', '', 'demo_mohphret');
    }
}

if ($conn->connect_error) {
    echo '<div class="main-container"><p class="text-red-600">Database connection failed: ' . esc($conn->connect_error) . '</p></div>';
    include 'footer.php';
    exit;
}


$slug = '';
if (!empty($_GET['slug'])) {
    $slug = trim($_GET['slug']);
} elseif (!empty($_GET['id'])) {
    $slug = null;
    $service_id = intval($_GET['id']);
} else {
    echo '<main class="main-container"><div class="py-12"><h2 class="text-xl font-bold">No service specified</h2><p>Please open the service with a valid slug in the URL.</p></div></main>';
    include 'footer.php';
    exit;
}


$service = null;
if ($slug !== null) {
    $stmt = $conn->prepare("SELECT * FROM services WHERE slug = ? LIMIT 1");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $service = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} else {
    $stmt = $conn->prepare("SELECT * FROM services WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $service = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (!$service) {
    http_response_code(404);
    echo '<main class="main-container py-16"><h1 class="text-3xl font-bold">Service not found</h1><p>The service you requested could not be found.</p></main>';
    include 'footer.php';
    exit;
}


$page_title = esc(($service['service_name'] ?? 'Service') . " | Mohphret Technologies");
$page_description = "Discover expert " . esc($service['service_name'] ?? 'services') . " at Mohphret Technologies. Elevate your business with our innovative solutions.";
$page_keywords = "Intelligent Automation, AI, Workflow, Mohphret Technologies";

include 'header.php';

// ---------- Fetch features (max 6) ----------
$features = [];
$stmt = $conn->prepare("SELECT id, title, description, icon FROM service_features WHERE service_id = ? ORDER BY id ASC LIMIT 6");
$stmt->bind_param("i", $service['id']);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $features[] = $row;
}
$stmt->close();


while (count($features) < 6) {
    $features[] = [
        'title' => 'Feature coming soon',
        'description' => 'We will update this feature shortly.',
        'icon' => null
    ];
}

// ---------- Fetch process steps (max 6) ----------
$process = [];

$stmt = $conn->prepare("SELECT id, step_no, title, description FROM service_process WHERE service_id = ? ORDER BY step_no ASC LIMIT 6");
$stmt->bind_param("i", $service['id']);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $process[] = $row;
}
$stmt->close();


if (count($process) > 0) {
    $nextStep = intval(end($process)['step_no']) + 1;
} else {
    $nextStep = 1;
}
while (count($process) < 6) {
    $process[] = [
        'step_no' => count($process) + 1,
        'title' => 'Step coming soon',
        'description' => 'We will add more details here.'
    ];
}


$defaultFeatureIcons = [
    
    '<svg class="w-7 h-7 sm:w-8 sm:h-8 lg:w-9 lg:h-9" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15.5a3.5 3.5 0 100-7 3.5 3.5 0 000 7z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.4 15a7.6 7.6 0 00.1-6l1.6-1.2-1.8-3.1-2 .3a7.6 7.6 0 00-4.2-2.5L12 2 10.9 1l-1 .5a7.6 7.6 0 00-4.2 2.5l-2-.3L2 6.4 3.6 7.6a7.6 7.6 0 000 6l-1.6 1.2 1.8 3.1 2-.3a7.6 7.6 0 004.2 2.5l1 .4L12 22l1.1-.5 1 .4a7.6 7.6 0 004.2-2.5l2 .3 1.8-3.1L19.4 15z"/></svg>',
    
    '<svg class="w-7 h-7 sm:w-8 sm:h-8 lg:w-9 lg:h-9" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 2l7 3v5c0 5-3.5 9.8-7 11-3.5-1.2-7-6-7-11V5l7-3z"/></svg>',
  
    '<svg class="w-7 h-7 sm:w-8 sm:h-8 lg:w-9 lg:h-9" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12a9 9 0 1018 0 9 9 0 00-18 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 13l3-3 6 6"/></svg>',
    
    '<svg class="w-7 h-7 sm:w-8 sm:h-8 lg:w-9 lg:h-9" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3v18M5 12v6M17 7v11"/></svg>',
  
    '<svg class="w-7 h-7 sm:w-8 sm:h-8 lg:w-9 lg:h-9" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3h6v6H6zM3 12h6v6H3zM15 12h6v6h-6zM15 3h6v6h-6z"/></svg>',
    
    '<svg class="w-7 h-7 sm:w-8 sm:h-8 lg:w-9 lg:h-9" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 15a4 4 0 014-4h1"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 11a5 5 0 1110 0 4 4 0 010 8H7"/></svg>',
];


$defaultProcessIcons = [
    
    '<svg class="w-6 h-6 sm:w-7 sm:h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 2h6v2H9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M7 6h10l1 14H6L7 6z"/></svg>',
    
    '<svg class="w-6 h-6 sm:w-7 sm:h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M21 21l-4.35-4.35"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M11 4a7 7 0 100 14 7 7 0 000-14z"/></svg>',
  
    '<svg class="w-6 h-6 sm:w-7 sm:h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 21l6-2 11-11a2.828 2.828 0 10-4-4L5 15l-2 6z"/></svg>',
    
    '<svg class="w-6 h-6 sm:w-7 sm:h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16 18l6-6-6-6"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8 6L2 12l6 6"/></svg>',
    
    '<svg class="w-6 h-6 sm:w-7 sm:h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M5 13l4 4L19 7"/></svg>',

    '<svg class="w-6 h-6 sm:w-7 sm:h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 2s4 1 6 3 3 6 3 6-3 1-6 1-6-1-6-1 1-4 3-6 6-3 6-3z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M7 21s1-3 5-3 5 3 5 3-2 1-5 1-5-1-5-1z"/></svg>',
];


foreach ($features as $i => &$f_item) {
    if (empty($f_item['icon'])) {
        $f_item['icon_svg'] = $defaultFeatureIcons[$i % count($defaultFeatureIcons)];
    } else {
     
        $f_item['icon_class'] = $f_item['icon'];
    }
}
unset($f_item);


foreach ($process as $i => &$p_item) {
    $p_item['icon_svg'] = $defaultProcessIcons[$i % count($defaultProcessIcons)];
}
unset($p_item);

$uploadPath = "uploads/services/";
if (!empty($service['featured_image'])) {
    $featureImage = $uploadPath . $service['featured_image'];
} elseif (!empty($service['image'])) {
    $featureImage = $uploadPath . $service['image'];
} else {
    $featureImage = "uploads/default/default-placeholder.jpg";
}
?>

<main class="bg-gray-50 dark:bg-[#0b1020]">
  
  <!-- Hero Section -->
<section class="pt-20 sm:pt-24 md:pt-28 pb-8 sm:pb-12 md:pb-16">
  <div class="main-container">
    <div class="text-center mb-8 sm:mb-10 md:mb-12 px-4">
      <span class="badge badge-primary text-sm sm:text-base">Our Service</span>
      <h1 class="mt-3 sm:mt-4 text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-slate-900 dark:text-white leading-tight px-2">
        <?php echo esc($service['service_name']); ?>
      </h1>
      <p class="mt-3 sm:mt-4 max-w-3xl mx-auto text-base sm:text-lg lg:text-xl text-slate-600 dark:text-slate-300 px-4">
        <?php echo esc(trim($service['short_description'] ?: strip_tags($service['description']) ?: 'We deliver practical, scalable intelligent automation solutions.')); ?>
      </p>
    </div>

    <!-- Service Featured Image -->
    <div class="max-w-4xl mx-auto mb-8 sm:mb-10 md:mb-12 px-4">
      <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl sm:shadow-2xl">
        <img 
          src="<?php echo esc($featureImage); ?>" 
          alt="<?php echo esc($service['service_name']); ?>"
          class="w-full h-[250px] sm:h-[300px] md:h-[350px] lg:h-[400px] object-cover"
        >
      </div>
    </div>

    <!-- Service Overview -->
    <div class="max-w-4xl mx-auto px-4">
      <div class="bg-white dark:bg-background-6 rounded-xl sm:rounded-2xl md:rounded-[20px] p-6 sm:p-8 md:p-10 lg:p-12 border border-stroke-1 dark:border-stroke-5 shadow-md">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 dark:text-white mb-4 sm:mb-5 md:mb-6">
          Service Overview
        </h2>
        <div class="space-y-4 sm:space-y-5">
          <p class="text-base sm:text-lg lg:text-xl text-slate-700 dark:text-slate-300 leading-relaxed">
            <?php 
              $full_description = $service['description'] ?? 'Our comprehensive service solutions are designed to meet your business needs with precision and excellence.';
              echo $full_description;
            ?>
          </p>
          <p class="text-base sm:text-lg lg:text-xl text-slate-700 dark:text-slate-300 leading-relaxed">
            With years of experience and a proven track record, we provide end-to-end solutions that transform your business operations, enhance efficiency, and maximize ROI. Our team of experts works closely with you to understand your unique challenges and deliver tailored solutions that exceed expectations.
          </p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-3 gap-3 sm:gap-4 md:gap-6 mt-6 sm:mt-8 md:mt-10 pt-6 sm:pt-8 md:pt-10 border-t border-stroke-1 dark:border-stroke-5">
          <div class="text-center">
            <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary dark:text-accent mb-1 sm:mb-2"><?php echo esc($service['projects_count'] ?: '500+'); ?></div>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">Projects Completed</p>
          </div>
          <div class="text-center">
            <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary dark:text-accent mb-1 sm:mb-2"><?php echo esc($service['satisfaction_rate'] ? $service['satisfaction_rate'].'%' : '98%'); ?></div>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">Client Satisfaction</p>
          </div>
          <div class="text-center">
            <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary dark:text-accent mb-1 sm:mb-2"><?php echo esc($service['support_availability'] ?: '24/7'); ?></div>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">Expert Support</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!--============================= KEY FEATURES ===============================-->
<!--============================= KEY FEATURES ===============================-->
<section class="py-12 sm:py-16 lg:py-20">
  <div class="main-container px-4">
    
    <!-- Section Title -->
    <div class="text-center mb-8 sm:mb-10 md:mb-12 lg:mb-16">
      <span class="badge badge-primary text-sm sm:text-base">Why Choose Us</span>
      <h2 class="mt-3 sm:mt-4 text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white">
        Key Features
      </h2>
      <p class="mt-2 sm:mt-3 max-w-3xl mx-auto text-base sm:text-lg text-slate-600 dark:text-slate-300 px-4">
        Discover what makes our services stand out. We combine innovation, expertise, and dedication to deliver exceptional results for your business.
      </p>
    </div>

    <!-- Features Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 md:gap-6 lg:gap-8">

      <?php
      // PREMIUM STATIC ICONS (6 ICONS ONLY) - stroke=currentColor so they follow text color
      $premiumIcons = [

        // 1 — Performance
        '<svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
           <circle cx="12" cy="12" r="9"></circle>
           <path d="M12 12l5-3"></path>
           <path d="M12 3v3"></path>
           <path d="M21 12h-3"></path>
           <path d="M12 21v-3"></path>
           <path d="M3 12h3"></path>
         </svg>',

        // 2 — Security
        '<svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
           <path d="M12 3l7 4v6c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"></path>
         </svg>',

        // 3 — Scalability
        '<svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
           <path d="M3 17h4v4H3zM10 10h4v11h-4zM17 6h4v15h-4z"></path>
         </svg>',

        // 4 — Innovation
        '<svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
           <path d="M9 18h6M10 22h4M12 2a7 7 0 017 7c0 2.5-1.5 4.5-3 6H8c-1.5-1.5-3-3.5-3-6a7 7 0 017-7z"></path>
         </svg>',

        // 5 — UI/UX Design
        '<svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
           <rect x="3" y="3" width="8" height="8" rx="2"></rect>
           <rect x="13" y="3" width="8" height="5" rx="2"></rect>
           <rect x="13" y="10" width="8" height="11" rx="2"></rect>
           <rect x="3" y="13" width="8" height="8" rx="2"></rect>
         </svg>',

        // 6 — Support
        '<svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
           <path d="M7 18a5 5 0 010-10 7 7 0 0114 1 4 4 0 010 8H7z"></path>
         </svg>',
      ];
      ?>

      <?php foreach ($features as $f_index => $f): ?>

      <div class="group bg-white dark:bg-background-6 rounded-xl sm:rounded-2xl md:rounded-[20px] 
                  p-5 sm:p-6 lg:p-8 border border-stroke-1 dark:border-stroke-5 
                  hover:border-secondary dark:hover:border-accent 
                  transition-all duration-300 hover:shadow-lg">

        <!-- Icon Wrapper -->
        <div class="w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 
                    bg-secondary/20 dark:bg-accent/20 rounded-lg sm:rounded-xl 
                    flex items-center justify-center mb-4 sm:mb-5 
                    group-hover:bg-secondary/30 dark:group-hover:bg-accent/30 
                    transition-all
                    text-secondary dark:text-accent">

          <?php
            // Choose icon based on index (0–5), repeat if more than 6 features
            $iconIndex = $f_index % 6;
            echo $premiumIcons[$iconIndex];
          ?>

        </div>

        <!-- Title -->
        <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-2 sm:mb-3">
          <?= esc($f['title']); ?>
        </h3>

        <!-- Description -->
        <p class="text-slate-600 dark:text-slate-300 text-sm sm:text-base leading-relaxed">
          <?= esc($f['description']); ?>
        </p>

      </div>

      <?php endforeach; ?>

    </div>
  </div>
</section>

<!--============================= PROCESS ===============================-->
<section class="py-12 sm:py-16 lg:py-20 bg-background-3 dark:bg-background-7">
  <div class="main-container px-4">
    <div class="text-center mb-8 sm:mb-10 md:mb-12 lg:mb-16">
      <span class="badge badge-primary text-sm sm:text-base">Our Workflow</span>
      <h2 class="mt-3 sm:mt-4 text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white">
        Our Process
      </h2>
      <p class="mt-2 sm:mt-3 max-w-3xl mx-auto text-base sm:text-lg text-slate-600 dark:text-slate-300 px-4">
        We follow a systematic approach to ensure quality delivery and client satisfaction at every step.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 md:gap-6 lg:gap-8">
      <?php foreach ($process as $p): ?>
      <div class="group bg-white dark:bg-background-6 rounded-xl sm:rounded-2xl md:rounded-[20px] p-5 sm:p-6 lg:p-8 border border-stroke-1 dark:border-stroke-5 hover:border-primary dark:hover:border-accent transition-all duration-300 hover:shadow-lg">
        <div class="flex items-start gap-3 sm:gap-4">
          <div class="w-12 h-12 sm:w-14 sm:h-14 bg-primary/20 dark:bg-accent/20 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0 text-lg sm:text-xl font-bold text-primary dark:text-accent">
            <div class="flex items-center gap-2">
              <span class="inline-block" aria-hidden="false"><?php echo $p['icon_svg'] ?? ''; ?></span>
              <span class="hidden sm:inline"><?php echo esc($p['step_no'] ?: ''); ?></span>
            </div>
          </div>
          <div>
            <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-slate-900 dark:text-white mb-1 sm:mb-2"><?php echo esc($p['title']); ?></h3>
            <p class="text-slate-600 dark:text-slate-300 text-sm sm:text-base leading-relaxed"><?php echo esc($p['description']); ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<style>
.card-slide-in {
  opacity: 0;
  transform: translateX(-70px);
  transition: opacity 0.6s cubic-bezier(.53,.21,.29,.92), transform 0.7s cubic-bezier(.53,.21,.29,.92);
}
.card-visible {
  opacity: 1 !important;
  transform: none !important;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const cards = document.querySelectorAll('.group.bg-white, .group.bg-background-6, .group.bg-white.dark\\:bg-background-6');
  cards.forEach(card => card.classList.add('card-slide-in'));
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if(entry.isIntersecting){
        entry.target.classList.add('card-visible');
        observer.unobserve(entry.target);
      }
    })
  }, { threshold: 0.15 });
  cards.forEach(card => observer.observe(card));
});
</script>

<?php include 'subscribe.php'; ?>
</main>

<?php include 'footer.php'; ?>
