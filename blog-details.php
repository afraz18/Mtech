<?php
// load DB connection early so we can handle form POST before any output (PRG pattern)
include 'config.php';

// Handle immediate comment submission BEFORE any output so we can redirect (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
  $slug_post = $_GET['slug'] ?? '';
  $blog_id_post = 0;
  if ($slug_post) {
    $q = $conn->prepare("SELECT id FROM blogs_and_articles WHERE slug = ? LIMIT 1");
    if ($q) {
      $q->bind_param('s', $slug_post);
      $q->execute();
      $resq = $q->get_result();
      $rowq = $resq->fetch_assoc();
      $blog_id_post = isset($rowq['id']) ? (int)$rowq['id'] : 0;
      $q->close();
    }
  }

  $name = trim($_POST['fullName'] ?? '');
  $email = trim($_POST['emailAddress'] ?? '');
  $message = trim($_POST['messages'] ?? '');

  if ($blog_id_post > 0 && $name !== '' && $email !== '' && $message !== '') {
    $ins = $conn->prepare("INSERT INTO blog_comments (blog_id, name, email, message, status, created_at) VALUES (?, ?, ?, ?, 'approved', NOW())");
    if ($ins) {
      $ins->bind_param('isss', $blog_id_post, $name, $email, $message);
      $ins->execute();
      $ins->close();
    }
  }

  // Redirect back to GET to avoid resubmission and show the newly added comment
  $loc = $_SERVER['REQUEST_URI'];
  header("Location: $loc");
  exit;
}
$page_title = "Blogs & Articles - Mohphret Technologies LLP";
$page_description = "Explore the latest blogs and articles from Mohphret Technologies LLP on technology, innovation, digital transformation, and more.";
$page_keywords = "Blogs, Articles, Technology, Innovation, Digital Transformation, Mohphret Technologies LLP";
include 'header.php';

$slug = $_GET['slug'];
$sql = "SELECT * FROM `blogs_and_articles` WHERE slug = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$blogs = $result->fetch_assoc();
?>
<main>
  <!-- ======================  
 Page Hero 
====================== -->

  <section class="xl:pt-[150px] md:pt-32 sm:pt-26 pt-22 pt-14 md:pt-16 lg:pt-44 xl:pt-[200px]" aria-label="Page hero section">
    <div class="main-container">
      <!-- Hero content -->
      <div class="text-center space-y-2 pb-14 lg:pb-[72px]">
        <span data-ns-animate data-delay="0.2" class="badge badge-yellow-v2">Blogs & Articles</span>

        <h2 data-ns-animate data-delay="0.1" class="max-w-[884px] text-center mx-auto font-normal lg:text-heading-2" style="padding-top: 40px;">
          <?php echo $blogs['title']; ?>
        </h2>
      </div>
    </div>
  </section>

  <!-- =========================
Details Body
===========================-->
  <section class="pt-14 md:pt-16 lg:pt-[88px] xl:pt-[100px] pb-24 md:pb-36 lg:pb-44 xl:pb-[200px]">
    <div class="main-container">
      <div class="flex items-start lg:gap-[72px]">
        <div class="lg:max-w-[767px] max-w-full w-full">
          <div class="services-details-content mb-[72px]">

            <?php
            // At the top of this file we already fetched $service via prepared statement.
            // If not found, output a simple not-found message and stop.
            if (empty($blogs) || !is_array($blogs)) {
              echo '<div class="container py-20"><h1>Blog not found</h1><p>Please provide a valid blog.</p></div>';
              exit;
            }

            // resolve image path once (uploads/blogs or fallbacks)
            $img_folder = 'uploads/blogs-&-articles/';
            $img_file = isset($blogs['image']) ? trim($blogs['image']) : '';
            $img_src = '';
            if ($img_file !== '' && file_exists(__DIR__ . '/' . $img_folder . $img_file)) {
              $img_src = $img_folder . $img_file;
            } else {
              if (file_exists(__DIR__ . '/images/services/service-details-1.png')) {
                $img_src = 'images/services/service-details-1.png';
              } else {
                $img_src = 'images/avatar/avatar-5.png';
              }
            }
            ?>
            <figure data-ns-animate data-delay="0.6" data-instant class="rounded-xl overflow-hidden max-w-[767px]" style="padding-top:0px;">
              <img src="<?php echo htmlspecialchars($img_src); ?>" alt="<?php echo htmlspecialchars($blogs['title']); ?>" class="w-full h-auto object-cover rounded-lg" />
            </figure>
            <div data-ns-animate data-delay="0.4">
              <?php echo $blogs['description']; ?>
            </div>

          </div>
        </div>
        <!-- Table of Contents -->

        <div class="lg:max-w-[449px] w-full lg:block lg:sticky lg:top-20 hidden" data-ns-animate
          data-delay="0.3">
          <div class="col-span-12 lg:col-span-6 rounded-[20px] bg-white dark:bg-background-8" style="margin-bottom:30px;padding-bottom:20px;">
            <div style="padding: 30px;">

              <figure class="lg:max-w-[198px] lg:block hidden">
                <img src="images/shared/dark-logo.png" alt="NextSaaS" class="dark:invert" />
              </figure>
              <figure class="max-w-[44px] lg:hidden block">
                <img src="images/shared/favicon-l.png" alt="NextSaaS" class="w-full dark:hidden block" />
                <img src="images/shared/favicon.png" alt="NextSaaS" class="w-full dark:block hidden" />
              </figure>
              <h2 class="text-lg font-semibold" style="padding-top: 20px;">Mohphret Technologies LLP</h2>
              <div class="space-y-2 text-sm text-secondary dark:text-accent/70 mb-6">
                <p style="padding-top: 10px;">Do you have any Idea related to IT Solutions?</p>
                <p class="text-sm text-muted" style="padding-bottom: 10px;">We are here to help you. Contact us for more information about our services.</p>
                <ul class="flex flex-col md:flex-row gap-4 mb-7 md:mb-5 max-md:w-full" style="padding-top:20px;">

                  <li data-ns-animate data-delay="0.5" data-direction="left" data-offset="50">
                    <a href="https://goo.gl/maps/YourBusinessLocation" target="_blank" rel="noopener" class="btn btn-white max-md:btn-md w-full md:w-auto max-md:mx-auto btn-xl hover:btn-secondary dark:btn-transparent dark:hover:btn-accent" aria-label="Get directions">
                      <span>Get directions</span>
                    </a>
                  </li>
                  <li data-ns-animate data-delay="0.3" data-direction="left" data-offset="50">
                    <a href="tel:+918511911658" class="btn btn-xl btn-primary md:w-auto w-[90%] h-[52px] hover:btn-secondary dark:hover:btn-accent dark:hover:btn-transparent" aria-label="Call us">
                      <span>+91 85119 11658</span>
                    </a>
                  </li>
                </ul>
                <div data-ns-animate data-delay="0.2" class="space-y-4 max-w-[950px] mx-auto ">
                  <h5 class="text-heading-6">Share this post</h5>
                  <ul class="flex items-center gap-2.5">
                    <li
                      class="group/social-link border border-secondary/10 dark:border-stroke-7 inline-flex items-center justify-center p-2.5 rounded-full transition-all duration-300 ease-in-out hover:scale-110 hover:shadow-lg hover:bg-primary-500 hover:border-primary-500">
                      <a href="#">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none">
                          <path
                            d="M18.75 10.0535C18.75 5.19145 14.8325 1.25 10 1.25C5.16751 1.25 1.25 5.19145 1.25 10.0535C1.25 14.4475 4.44973 18.0896 8.63281 18.75V12.5982H6.41113V10.0535H8.63281V8.11396C8.63281 5.90759 9.93916 4.68886 11.9378 4.68886C12.8948 4.68886 13.8965 4.8608 13.8965 4.8608V7.02728H12.7932C11.7063 7.02728 11.3672 7.70594 11.3672 8.40282V10.0535H13.7939L13.406 12.5982H11.3672V18.75C15.5503 18.0896 18.75 14.4475 18.75 10.0535Z"
                            class="fill-secondary dark:fill-accent group-hover/social-link:fill-accent transition-all duration-300 ease-in-out" />
                        </svg>
                      </a>
                    </li>
                    <li
                      class="group/social-link border border-secondary/10 dark:border-stroke-7 inline-flex items-center justify-center p-2.5 rounded-full transition-all duration-300 ease-in-out hover:scale-110 hover:shadow-lg hover:bg-primary-500 hover:border-primary-500">
                      <a href="#">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none">
                          <path
                            fill-rule="evenodd"
                            clip-rule="evenodd"
                            d="M10 1.25C5.16947 1.25 1.25 5.16947 1.25 10C1.25 14.8305 5.16947 18.75 10 18.75C14.821 18.75 18.75 14.8305 18.75 10C18.75 5.16947 14.821 1.25 10 1.25ZM15.7795 5.28335C16.8235 6.55504 17.4499 8.17787 17.4688 9.93355C17.2221 9.88614 14.7546 9.38313 12.2682 9.69632C12.2112 9.57295 12.1638 9.44005 12.1068 9.30722C11.955 8.94661 11.7842 8.57648 11.6133 8.22534C14.3655 7.1055 15.6182 5.49214 15.7795 5.28335ZM10 2.54067C11.898 2.54067 13.6347 3.25244 14.9539 4.41974C14.821 4.60955 13.6917 6.11849 11.0344 7.11496C9.81018 4.86578 8.45311 3.02468 8.24431 2.73997C8.8042 2.6071 9.39264 2.54067 10 2.54067ZM6.8208 3.24295C7.02008 3.50868 8.34871 5.35927 9.59192 7.56099C6.09951 8.49106 3.01519 8.47209 2.68303 8.47209C3.16703 6.15645 4.73292 4.22993 6.8208 3.24295ZM2.52169 10.0095C2.52169 9.93355 2.52169 9.85765 2.52169 9.78174C2.84436 9.7912 6.46963 9.83867 10.1993 8.71884C10.4176 9.13637 10.6169 9.56343 10.8067 9.99048C10.7118 10.019 10.6074 10.0475 10.5125 10.0759C6.65944 11.3191 4.60955 14.7166 4.43872 15.0013C3.25244 13.6822 2.52169 11.9265 2.52169 10.0095ZM10 17.4783C8.27275 17.4783 6.67842 16.8899 5.41621 15.9029C5.54908 15.6277 7.06749 12.7047 11.2812 11.2338C11.3001 11.2242 11.3097 11.2242 11.3286 11.2148C12.382 13.9384 12.8091 16.2256 12.923 16.8804C12.0214 17.2695 11.0344 17.4783 10 17.4783ZM14.1662 16.1971C14.0903 15.7416 13.6917 13.5588 12.7142 10.8731C15.0583 10.503 17.1082 11.1104 17.3644 11.1958C17.0418 13.2741 15.846 15.0678 14.1662 16.1971Z"
                            class="fill-secondary dark:fill-accent group-hover/social-link:fill-accent transition-all duration-300 ease-in-out" />
                        </svg>
                      </a>
                    </li>
                    <li
                      class="group/social-link border border-secondary/10 dark:border-stroke-7 inline-flex items-center justify-center p-2.5 rounded-full transition-all duration-300 ease-in-out hover:scale-110 hover:shadow-lg hover:bg-primary-500 hover:border-primary-500">
                      <?php
                      $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                      $url = urlencode($scheme . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
                      $text = urlencode($blogs['title'] . ' - ' . strip_tags($blogs['description']) . ' ' . $url);
                      ?>
                      <a href="https://api.whatsapp.com/send?text=<?php echo $text; ?>" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 448 512" fill="none">
                          <path
                            d="M380.9 97.1C339 55.2 283.5 32 223.9 32 106.1 32 12 126.1 12 243.9c0 43 11.2 84.3 32.5 121.2L0 480l117.7-30.9c35.4 19.4 75.9 29.6 116.2 29.6 117.8 0 211.9-94.1 211.9-211.9 0-59.6-23.2-115.1-65.9-157zM223.9 420.6c-34.7 0-68.6-9.3-98.5-26.9l-7-4.2-69.9 18.4 18.7-68.1-4.6-7c-18-27.3-27.6-59-27.6-92.9 0-100.7 81.8-182.5 182.5-182.5 48.8 0 94.6 19 129 53.4 34.4 34.4 53.4 80.2 53.4 129 0 100.7-81.8 182.5-182.5 182.5zM302.7 296.7c-4.8-2.4-28.4-14-32.8-15.6-4.4-1.6-7.6-2.4-10.8 2.4-3.1 4.8-12 15.6-14.7 18.8-2.7 3.1-5.5 3.5-10.2 1.2-27.7-13.8-45.9-24.9-64.2-56.4-4.9-8.4 4.9-7.8 14.2-25.9 1.6-3.1.8-5.8-.4-8.2-1.2-2.4-10.8-26-14.8-35.6-3.9-9.3-7.9-8-10.8-8.2-2.7-.2-5.8-.2-8.9-.2-3.1 0-8.2 1.2-12.5 5.8-4.4 4.6-17.1 16.7-17.1 40.7s17.5 47.2 19.9 50.4c2.4 3.1 34.4 53.1 83.6 74.5 49.2 21.4 49.2 14.3 58 13.5 8.9-.8 28.4-11.6 32.5-22.9 4.1-11.3 4.1-21 2.9-22.9-1.2-1.9-4.4-2.9-9.1-5.3z"
                            class="fill-secondary dark:fill-accent group-hover/social-link:fill-accent transition-all duration-300 ease-in-out" />
                        </svg>
                      </a>
                    </li>
                    <li
                      class="group/social-link border border-secondary/10 dark:border-stroke-7 inline-flex items-center justify-center p-2.5 rounded-full transition-all duration-300 ease-in-out hover:scale-110 hover:shadow-lg hover:bg-primary-500 hover:border-primary-500">
                      <a href="#">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none">
                          <path
                            d="M10 1.25C5.16562 1.25 1.25 5.16562 1.25 10C1.25 13.8719 3.75469 17.1422 7.23281 18.3016C7.67031 18.3781 7.83437 18.1156 7.83437 17.8859C7.83437 17.6781 7.82344 16.9891 7.82344 16.2563C5.625 16.6609 5.05625 15.7203 4.88125 15.2281C4.78281 14.9766 4.35625 14.2 3.98438 13.9922C3.67812 13.8281 3.24063 13.4234 3.97344 13.4125C4.6625 13.4016 5.15469 14.0469 5.31875 14.3094C6.10625 15.6328 7.36406 15.2609 7.86719 15.0312C7.94375 14.4625 8.17344 14.0797 8.425 13.8609C6.47813 13.6422 4.44375 12.8875 4.44375 9.54062C4.44375 8.58906 4.78281 7.80156 5.34062 7.18906C5.25313 6.97031 4.94687 6.07344 5.42812 4.87031C5.42812 4.87031 6.16094 4.64063 7.83437 5.76719C8.53438 5.57031 9.27813 5.47187 10.0219 5.47187C10.7656 5.47187 11.5094 5.57031 12.2094 5.76719C13.8828 4.62969 14.6156 4.87031 14.6156 4.87031C15.0969 6.07344 14.7906 6.97031 14.7031 7.18906C15.2609 7.80156 15.6 8.57812 15.6 9.54062C15.6 12.8984 13.5547 13.6422 11.6078 13.8609C11.925 14.1344 12.1984 14.6594 12.1984 15.4797C12.1984 16.65 12.1875 17.5906 12.1875 17.8859C12.1875 18.1156 12.3516 18.3891 12.7891 18.3016C14.5261 17.7152 16.0355 16.5988 17.1048 15.1096C18.1741 13.6204 18.7495 11.8333 18.75 10C18.75 5.16562 14.8344 1.25 10 1.25Z"
                            class="fill-secondary dark:fill-accent group-hover/social-link:fill-accent transition-all duration-300 ease-in-out" />
                        </svg>
                      </a>
                    </li>
                    <li
                      class="group/social-link border border-secondary/10 dark:border-stroke-7 inline-flex items-center justify-center p-2.5 rounded-full transition-all duration-300 ease-in-out hover:scale-110 hover:shadow-lg hover:bg-primary-500 hover:border-primary-500">
                      <a href="#">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none">
                          <path
                            d="M10.0007 1C6.35854 1 3.07729 3.19375 1.6851 6.55469C0.292911 9.91562 1.06166 13.7875 3.6351 16.3609C6.20854 18.9344 10.0804 19.7031 13.4413 18.3109C16.807 16.9234 19.0007 13.6422 19.0007 10C19.0007 5.03125 14.9695 1 10.0007 1ZM7.3851 14.7391H5.42104V8.41094H7.3851V14.7391ZM6.40072 7.54844C5.93666 7.54844 5.51947 7.27187 5.34135 6.84531C5.16322 6.41875 5.25697 5.92656 5.5851 5.59844C5.90854 5.27031 6.40072 5.17188 6.82729 5.34531C7.25385 5.51875 7.5351 5.93594 7.53979 6.39531C7.53979 7.03281 7.03354 7.54375 6.40072 7.54844ZM14.7398 14.7391H12.7757V11.6594C12.7757 10.9234 12.7617 9.98594 11.7538 9.98594C10.746 9.98594 10.5679 10.7828 10.5679 11.6078V14.7391H8.61322V8.41094H10.4976V9.27344H10.5257C10.7882 8.77656 11.4257 8.25156 12.382 8.25156C14.3695 8.25156 14.7351 9.55937 14.7351 11.2609V14.7391H14.7398Z"
                            class="fill-secondary dark:fill-accent group-hover/social-link:fill-accent transition-all duration-300 ease-in-out" />
                        </svg>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <div class="col-span-12 lg:col-span-6">
            <div class="space-y-4 mb-[70px]">
              <h5 class="text-heading-4">Comments</h5>

              <?php
              // Fetch approved comments for this blog (mysqli)
              $blog_id = isset($blogs['id']) ? (int)$blogs['id'] : 0;
              $comments = $conn->query("SELECT * FROM blog_comments WHERE blog_id = $blog_id AND status='approved' ORDER BY created_at DESC");

              if ($comments && $comments->num_rows > 0) {
                while ($comment = $comments->fetch_assoc()) { ?>
                  <div class="flex items-start gap-3 mb-6">
                    <figure class="size-12 rounded-full overflow-hidden bg-gray-100">
                      <img src="images/avatar/user-avatar.png" alt="User Avatar" width="48" height="48" />
                    </figure>
                    <div>
                      <h3 class="text-tagline-1 font-medium"><?php echo htmlspecialchars($comment['name']); ?></h3>
                      <time class="text-tagline-2 text-secondary/60"><?php echo date('d M Y', strtotime($comment['created_at'])); ?></time>
                      <p class="mt-2"><?php echo nl2br(htmlspecialchars($comment['message'])); ?></p>
                    </div>
                  </div>
                <?php }
              } else { ?>
                <p class="text-secondary/60">No comments yet. Be the first to comment!</p>
              <?php } ?>
            </div>

            <!-- Comment Form -->
            <div class="px-4 py-6 md:p-6 lg:p-[42px] bg-white dark:bg-background-8 rounded-[20px] max-w-[850px] md:w-full">
              <form action="" method="post">
                <fieldset class="w-full flex flex-col gap-2 mb-6">
                  <label for="fullName" class="text-tagline-1 font-medium">Full Name</label>
                  <input type="text" name="fullName" id="fullName" required placeholder="Enter your name"
                    class="rounded-full border w-full px-[18px] py-3 focus-visible:outline focus-visible:outline-primary-500" />
                </fieldset>

                <fieldset class="w-full flex flex-col gap-2 mb-6">
                  <label for="emailAddress" class="text-tagline-1 font-medium">Email address</label>
                  <input type="email" name="emailAddress" id="emailAddress" required placeholder="Enter your email"
                    class="rounded-full border w-full px-[18px] py-3 focus-visible:outline focus-visible:outline-primary-500" />
                </fieldset>

                <fieldset class="w-full flex flex-col gap-2 mb-6">
                  <label for="messages" class="text-tagline-1 font-medium">Comment</label>
                  <textarea name="messages" id="messages" required placeholder="Enter your comment"
                    class="rounded-xl border w-full px-[18px] py-3 min-h-[120px] resize-none focus-visible:outline focus-visible:outline-primary-500"></textarea>
                </fieldset>

                <fieldset class="flex items-center gap-2 mb-4">
                  <input id="agree-terms" type="checkbox" required class="peer size-4 border rounded-full" />
                  <label for="agree-terms" class="text-tagline-3 text-secondary/60">
                    I agree with the <a href="#" class="text-primary-500 underline">terms and conditions</a>
                  </label>
                </fieldset>

                <button type="submit" name="submit_comment"
                  class="btn btn-secondary dark:btn-accent btn-md w-full hover:btn-primary">
                  Submit
                </button>
              </form>
            </div>
          </div>

          <!-- comment handling moved to top of file to allow redirect and immediate approval -->

        </div>
      </div>
    </div>
  </section>



  <?php
  include 'subscribe.php';
  echo '</main>';
  include 'footer.php';
  ?>