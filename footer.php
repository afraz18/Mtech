<!--=========================F ooter v3===========================-->
<footer class="footer footer-three bg-white dark:bg-background-8 rounded-t-[20px] relative overflow-hidden">
  <div class="main-container">
    <!-- footer bg-img -->
    <figure data-ns-animate data-delay="0.7" data-offset="100" data-direction="right"
      class="footer-gradient-visible absolute overflow-hidden hidden show-gradient !block size-[600px] md:size-[1220px] rotate-[-38deg] right-[-321px]  md:right-[-693px] top-[-237px] md:top-[-485px] select-none pointer-events-none">
      <img src="images/gradient/gradient-36.png" alt="gradient-img" class="w-full h-full object-cover" />
    </figure>
    <div class="grid grid-cols-12 lg:gap-x-8 xl:gap-x-0 gap-x-0 gap-y-16 xl:pt-[100px] pt-16 pb-16 justify-between">
      <div class="lg:col-span-12 col-span-12">
        <div data-ns-animate data-delay="0.3" class="flex flex-col xl:flex-row items-start xl:items-center gap-6 xl:gap-10 xl:max-w-[100%]">
          <!-- Logo -->
          <figure class="flex-shrink-0">
            <img src="images/shared/dark-logo.png" class="dark:hidden  md:w-[300px]" alt="Mohphret Technologies LLP" />
            <img src="images/shared/light-logo.png" class="hidden dark:block md:w-[300px]" alt="Mohphret Technologies LLP" />
          </figure>
          <!-- Text + Social Links -->
          <div class="flex flex-col">
            <p class="mt-2 mb-5 text-secondary dark:text-accent max-w-[800px]">
              Mohphret Technologies is a leading digital solutions provider, dedicated to shaping the future of digital transformation. We empower businesses to innovate, automate, and grow through intelligent web and mobile development, custom software, IT consulting, cloud services, and digital transformation solutions.
            </p>

          </div>
        </div>
      </div>
      <div class="lg:col-span-12 col-span-12">
        <div class="flex flex-col md:flex-row gap-8">
          <!-- Quick Links -->
          <div data-ns-animate data-delay="0.4" class="space-y-6 w-full md:w-auto flex-shrink-0">
            <p class="sm:text-heading-6 text-tagline-1 font-normal text-secondary dark:text-accent">Quick Links</p>
            <ul class="space-y-4">
              <li><a href="about-us" class="footer-link-v2">About Us</a></li>
              <li><a href="careers" class="footer-link-v2">Career</a></li>
              <li><a href="why-choose-us" class="footer-link-v2">Why Choose Us</a></li>
              <li><a href="frequently-asked-questions" class="footer-link-v2">Frequently Asked Questions</a></li>
            </ul>
          </div>

          <!-- Services -->
          <div data-ns-animate data-delay="0.5" class="space-y-6 w-full md:w-auto flex-shrink-0">
            <p class="sm:text-heading-6 text-tagline-1 font-normal text-secondary dark:text-accent">Services</p>
            <ul class="space-y-4">
              <?php
              $sql = "SELECT * FROM services ORDER BY rand() ASC LIMIT 4";
              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo '<li><a href="service/' . $row['slug'] . '" class="footer-link-v2">' . $row['service_name'] . '</a></li>';
                }
              } else {
                echo '<li>No services found</li>';
              }

              $conn->close();
              ?>
            </ul>
          </div>

          <!-- Legal Policies -->
          <div data-ns-animate data-delay="0.6" class="space-y-6 w-full md:w-auto flex-shrink-0">
            <p class="sm:text-heading-6 text-tagline-1 font-normal text-secondary dark:text-accent">Legal Policies</p>
            <ul class="space-y-4">
              <li><a href="terms-&-conditions" class="footer-link-v2">Terms & Conditions</a></li>
              <li><a href="privacy-policy" class="footer-link-v2">Privacy Policy</a></li>
              <li><a href="refund-policy" class="footer-link-v2">Refund Policy</a></li>
              <li><a href="cancellation-policy" class="footer-link-v2">Cancellation Policy</a></li>
            </ul>
          </div>

          <!-- Our Presence -->
          <div data-ns-animate data-delay="0.7" class="space-y-6 w-full md:w-auto flex-shrink-0">
            <p class="sm:text-heading-6 text-tagline-1 font-normal text-secondary dark:text-accent">Our Presence</p>
            <p class="text-secondary dark:text-accent max-w-[320px]">Vapi | Valsad</p>
            <p class="text-secondary dark:text-accent">Daman | Silvassa</p>
            <p class="text-secondary dark:text-accent">Surat | Ahmedabad</p>
            <p class="text-secondary dark:text-accent">Mumbai | Pune</p>
          </div>

          <!-- Connect With Us -->
          <div data-ns-animate data-delay="0.4" class="space-y-6 w-full md:max-w-[400px] md:flex-shrink-0 px-4 md:px-0">
            <p class="sm:text-heading-6 text-tagline-1 font-normal text-secondary dark:text-accent">Connect with us</p>
            <ul class="space-y-4">
              <li><a href="mailto:info@mohphrettechnologies.com" class="footer-link-v2"><b>Email :</b> info@mohphrettechnologies.com</a></li>
              <li><a href="tel:+919714584578" class="footer-link-v2"><b>Phone :</b> +91-9714584578</a> &nbsp;<a href="tel:+918511911658" class="footer-link-v2"><b class="inline sm:hidden">Phone :</b> +91-8511911658</a></li>
              <li><b>HO Address :</b> 129, Unity Park, Custom Road, near St. Francis School, Chala, Vapi, Gujarat 396191</li>
              <li><b>Branch Address :</b> Kalyani Nagar, Pune, Maharashtra </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="pt-6 pb-[60px] text-center relative overflow-hidden">
      <div class="footer-divider absolute top-0 left-0 right-0 w-0 origin-center mx-auto h-px bg-stroke-2 dark:bg-accent/5">
      </div>
      <p data-ns-animate data-delay="0.7" data-offset="10" data-start="top 105%"
        class="text-secondary dark:text-accent/60">
        Copyright &copy; 2025 Mohphret Technologies LLP. All Rights Reserved.
      </p>
    </div>
  </div>
  <!--=========================T heme Toggle Button===========================-->
  <button id="theme-toggle" aria-label="Theme toggle button" class="size-12 bg-background-8 !z-[9999] dark:bg-white rounded-l-2xl cursor-pointer flex items-center justify-center fixed right-0 sm:bottom-5 bottom-3">
    <span id="dark-theme-icon">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
        stroke-width="1.5" stroke="currentColor" class="size-6 stroke-black">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
      </svg>
    </span>
    <span id="light-theme-icon">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
        stroke-width="1.5" class="size-6 stroke-white">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
      </svg>
    </span>
  </button>
  <script src="vendor/swiper.min.js"></script>
  <script src="vendor/leaflet.min.js"></script>
  <script src="vendor/vanilla-infinite-marquee.min.js"></script>
  <script src="vendor/split-text.min.js"></script>
  <script src="vendor/gsap.min.js"></script>
  <script src="vendor/scroll-trigger.min.js"></script>
  <script src="vendor/draw-svg.min.js"></script>
  <script src="vendor/scroll-trigger.min.js"></script>
  <script src="vendor/motionpathplugin.min.js"></script>
  <script src="vendor/lenis.min.js"></script>
  <script src="vendor/springer.min.js"></script>
  <script src="vendor/number-counter.js"></script>
  <script src="vendor/stack-card.min.js"></script>
  <script src="assets/main.js"></script>
</footer>
</body>

</html>