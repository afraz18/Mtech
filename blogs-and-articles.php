<?php
$page_title = "Blogs & Articles - Mohphret Technologies LLP";
$page_description = "Explore the latest blogs and articles from Mohphret Technologies LLP on technology, innovation, digital transformation, and more.";
$page_keywords = "Blogs, Articles, Technology, Innovation, Digital Transformation, Mohphret Technologies LLP";
include 'header.php';
?>
<main>
    <!-- Page Hero -->
    <section class="xl:pt-[180px] md:pt-42 sm:pt-36 pt-32 {=$class}" aria-label="Page hero section">
        <div class="main-container">
            <div class="text-center space-y-2 pb-14 lg:pb-[72px]">
                <span data-ns-animate data-delay="0.2" class="badge badge-yellow-v2">Blogs & Articles</span>
                <h2 data-ns-animate data-delay="0.2" class="max-w-[700px] text-center mx-auto">
                    Insights and Innovations by Mohphret Technologies
                </h2>
            </div>
        </div>
    </section>

    <!-- ===============================
     Article Blog (Swiper Section)
================================== -->
    <section class="pt-7 sm:pt-16 md:pt-20 lg:pt-24 xl:pt-12 pb-14 md:pb-16 lg:pb-[48px] xl:pb-[50px]">
        <div class="main-container">
            <div class="space-y-10 md:space-y-[70px]">
                <div class="relative" data-ns-animate data-delay="0.3">
                    <div class="swiper blog-article-swiper">
                        <div class="swiper-wrapper">
                            <?php
                            $sql1 = "SELECT *
                                     FROM blogs_and_articles 
                                     ORDER BY created_at DESC LIMIT 5";
                            $result1 = mysqli_query($conn, $sql1);

                            if ($result1 && mysqli_num_rows($result1) > 0) {
                                while ($row = mysqli_fetch_assoc($result1)) {
                                    // determine image src with fallback
                                    $img_folder = 'uploads/blogs-&-articles/';
                                    $img_file = isset($row['image']) ? trim($row['image']) : '';
                                    if ($img_file !== '' && file_exists(__DIR__ . '/' . $img_folder . $img_file)) {
                                        $img_src = $img_folder . $img_file;
                                    } else {
                                        // fallback image
                                        $img_src = $img_folder . 'blog-1.png';
                                    }
                            ?>
                                    <div class="swiper-slide">
                                        <article class="scale-100 hover:scale-[99%] transition-transform duration-500">
                                            <figure class="w-full max-h-[550px] rounded-t-[20px] overflow-hidden">
                                                <img src="<?php echo $img_src; ?>"
                                                    alt="<?php echo htmlspecialchars($row['title']); ?>"
                                                    class="w-full h-full object-cover" style="width:100%;" />
                                            </figure>
                                            <div
                                                class="px-4 py-8 md:p-8 space-y-6 bg-background-1 dark:bg-background-6 rounded-b-[20px]">
                                                <div class="flex items-center gap-2">
                                                    <span
                                                        class="badge badge-green mr-1"><?php echo $row['categories']; ?></span>
                                                    <span rel="author"
                                                        class="text-tagline-3 font-normal text-secondary/60 dark:text-accent/60">
                                                        <?php echo $row['Author']; ?>
                                                    </span>
                                                    <span class="w-[5px] h-[6px] bg-[#ECE8FF] rounded-full"></span>
                                                    <time datetime="<?php echo $row['created_at']; ?>"
                                                        class="text-tagline-3 font-normal text-secondary/60 dark:text-accent/60">
                                                        <?php echo date("F d, Y", strtotime($row['created_at'])); ?>
                                                    </time>
                                                </div>
                                                <div>
                                                    <h3 class="font-normal sm:text-heading-5 text-tagline-1 mb-2">
                                                        <a href="blog/<?php echo $row['slug']; ?>">
                                                            <?php echo htmlspecialchars($row['title']); ?>
                                                        </a>
                                                    </h3>
                                                    <p
                                                        class="sm:text-tagline-1 text-tagline-2 font-normal text-secondary/60 dark:text-accent/60">
                                                        <?php echo htmlspecialchars(substr($row['short_description'], 0, 120)); ?>...
                                                    </p>
                                                </div>
                                                <div>
                                                    <a href="blog/<?php echo $row['slug']; ?>"
                                                        class="btn btn-md btn-white hover:btn-primary dark:btn-transparent inline-block">
                                                        <span>Read more</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                            <?php
                                }
                            } else {
                                echo "<p class='text-center text-gray-500'>No blog posts available yet.</p>";
                            }
                            ?>
                        </div>
                        <div class="mt-5 md:mt-14 pagination-bullets"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===============================
     Our Blog Section (Grid Layout)
================================== -->
    <section class="py-14 md:py-16 lg:py-[88px] xl:py-[100px]">
        <div class="main-container">
            <div class="text-center space-y-3 mb-10 md:mb-[70px]">
                <h2 data-ns-animate data-delay="0.1">
                    Our recent
                    <span class="text-primary-500 inline-block">news & insights</span>
                </h2>
                <p data-ns-animate data-delay="0.2" class="max-w-[738px] mx-auto">
                    Explore our latest blogs, updates, and innovations that reflect our passion for technology and
                    excellence.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7 md:gap-10">
                <?php
                $limit = 6;
                $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                $start = ($page - 1) * $limit;

                $sql2 = "SELECT *
                         FROM blogs_and_articles 
                         ORDER BY created_at DESC 
                         LIMIT $start, $limit";
                $result2 = mysqli_query($conn, $sql2);

                if ($result2 && mysqli_num_rows($result2) > 0) {
                    while ($row = mysqli_fetch_assoc($result2)) {
                        // determine image src with fallback for grid items
                        $img_folder = 'uploads/blogs-&-articles/';
                        $img_file = isset($row['image']) ? trim($row['image']) : '';
                        if ($img_file !== '' && file_exists(__DIR__ . '/' . $img_folder . $img_file)) {
                            $img_src = $img_folder . $img_file;
                        } else {
                            $img_src = $img_folder . 'blog-1.png';
                        }
                ?>
                        <article data-ns-animate data-delay="0.3" class="group">
                            <div
                                class="bg-background-1 dark:bg-background-6 rounded-[20px] overflow-hidden relative md:min-h-[552px] min-h-[480px] scale-100 hover:scale-[102%] transition-transform duration-500">
                                <figure class="md:min-h-[260px] md:max-h-[260px] max-w-full xl:max-w-[409px] overflow-hidden">
                                    <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>"
                                        loading="lazy" class="w-full h-full object-cover" />
                                </figure>
                                <div class="px-4 py-6 md:p-6 space-y-6">
                                    <div class="flex items-center gap-2">
                                        <span class="badge badge-green"><?php echo $row['categories']; ?></span>
                                        <span rel="author"
                                            class="text-tagline-3 font-normal text-secondary/60 dark:text-accent/60 text-nowrap">
                                            <?php echo $row['Author']; ?>
                                        </span>
                                        <span class="w-[5px] h-[6px] bg-[#ECE8FF] rounded-full"></span>
                                        <time datetime="<?php echo $row['created_at']; ?>"
                                            class="text-tagline-3 font-normal text-secondary/60 dark:text-accent/60 text-nowrap">
                                            <?php echo date("F d, Y", strtotime($row['created_at'])); ?>
                                        </time>
                                    </div>
                                    <div>
                                        <h3 class="font-normal sm:text-heading-5 text-tagline-1 mb-2">
                                            <a
                                                href="blog/<?php echo $row['slug']; ?>"><?php echo htmlspecialchars($row['title']); ?></a>
                                        </h3>
                                        <p
                                            class="sm:text-tagline-1 text-tagline-2 font-normal text-secondary/60 dark:text-accent/60 line-clamp-2">
                                            <?php echo htmlspecialchars(substr($row['short_description'], 0, 120)); ?>...
                                        </p>
                                    </div><br>
                                    <div>
                                        <a href="blog/<?php echo $row['slug']; ?>"
                                            class="btn btn-md btn-white hover:btn-primary dark:btn-transparent inline-block absolute bottom-6">
                                            <span>Read more</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                <?php
                    }
                } else {
                    echo "<p class='text-center text-gray-500'>No posts available right now.</p>";
                }
                ?>
            </div>

            <!-- Pagination -->
            <ul data-ns-animate data-delay="0.6" class="flex items-center justify-center mt-14 gap-2">
                <?php
                $resultCount = mysqli_query($conn, "SELECT COUNT(id) AS total FROM blogs_and_articles");
                $rowCount = mysqli_fetch_assoc($resultCount);
                $total = $rowCount['total'];
                $pages = ceil($total / $limit);

                for ($i = 1; $i <= $pages; $i++) {
                    $active = ($i == $page) ? 'bg-primary-500 text-white' : '';
                    echo "<li><a href='?page=$i' class='flex w-10 h-10 items-center justify-center rounded-full hover:bg-primary-500 hover:text-white duration-300 $active'>$i</a></li>";
                }
                ?>
            </ul>
        </div>
    </section>

    <?php
    include 'subscribe.php';
    echo '</main>';
    include 'footer.php';
    ?>