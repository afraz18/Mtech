<?php
// sanitize incoming slug
$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';

// map of known slugs to metadata
$categories = [
    'it-software-solutions' => [
        'page_title' => "IT Software Solutions - Mohphret Technologies LLP",
        'page_description' => "IT Software Solutions offered by Mohphret Technologies LLP.",
        'page_keywords' => "IT Software Solutions, Mohphret Technologies LLP",
        'category_name' => "IT & Software Solutions",
    ],
    'web-design-services' => [
        'page_title' => "Web Design Services - Mohphret Technologies LLP",
        'page_description' => "Web Design Services offered by Mohphret Technologies LLP.",
        'page_keywords' => "Web Design Services, Mohphret Technologies LLP",
        'category_name' => "Web & Design Services",
    ],
    'digital-marketing' => [
        'page_title' => "Digital Marketing Services - Mohphret Technologies LLP",
        'page_description' => "Digital Marketing Services offered by Mohphret Technologies LLP.",
        'page_keywords' => "Digital Marketing Services, Mohphret Technologies LLP",
        'category_name' => "Digital Marketing Services",
    ],
];

// default metadata
$default_meta = [
    'page_title' => "Services Category - Mohphret Technologies LLP",
    'page_description' => "Explore our range of services at Mohphret Technologies LLP.",
    'page_keywords' => "Services, Mohphret Technologies LLP",
    'category_name' => "",
];

// pick metadata from map or default
$meta = $default_meta;
if ($slug !== '' && array_key_exists($slug, $categories)) {
    $meta = $categories[$slug];
}

$page_title = $meta['page_title'];
$page_description = $meta['page_description'];
$page_keywords = $meta['page_keywords'];
$category_name = $meta['category_name'];

$page_author = isset($page_author) ? $page_author : "Mohphret Technologies LLP";

include 'header.php';

// prepare SQL: if a category_name is present, filter by it, otherwise fetch all services
if (!empty($category_name)) {
    $sql_services = "SELECT * FROM services WHERE category = ? ORDER BY created_at DESC";
    $stmt_services = $conn->prepare($sql_services);
    $stmt_services->bind_param("s", $category_name);
    $stmt_services->execute();
    $result_services = $stmt_services->get_result();
} else {
    $sql_services = "SELECT * FROM services ORDER BY created_at DESC";
    $result_services = $conn->query($sql_services);
}

$services = [];
if ($result_services) {
    $services = $result_services->fetch_all(MYSQLI_ASSOC);
}

?>
<main>
    <!-- ======================  
 Page Hero 
====================== -->

    <section class="xl:pt-[180px] md:pt-42 sm:pt-36 pt-32" aria-label="Page hero section">
        <div class="main-container">
            <!-- Hero content -->
            <div class="text-center space-y-2 pb-14 lg:pb-[72px]">
                <span data-ns-animate data-delay="0.2" class="badge badge-yellow-v2">Services</span>

                <h1 data-ns-animate data-delay="0.2" class="font-normal lg:text-heading-2">
                    <?php echo htmlspecialchars($category_name); ?>
                </h1>
            </div>
        </div>
    </section>

    <!-- =========================
    Services list
    ===========================-->
    <section class="pb-[100px] pt-[50px] overflow-hidden">
        <div class="main-container">
            <div class="grid grid-cols-12 max-md:gap-y-8 md:gap-8">
                <?php if (!empty($services)): ?>
                    <?php foreach ($services as $service):
                        $img = !empty($service['image']) ? 'uploads/services/' . htmlspecialchars($service['image']) : 'images/placeholder.png';
                        $name = htmlspecialchars($service['service_name']);
                        $desc = htmlspecialchars($service['short_description']);
                        $excerpt = mb_strlen($desc) > 160 ? mb_substr($desc, 0, 157) . '…' : $desc;
                        $status = htmlspecialchars($service['status'] ?? '');
                        $slug_out = htmlspecialchars($service['slug'] ?? '');
                    ?>
                        <div
                            data-ns-animate
                            data-delay="0.1"
                            class="col-span-12 md:col-span-6 lg:col-span-4 bg-background-2 dark:bg-background-5 space-y-6 p-6 rounded-[20px]">
                            <figure class="w-full mb-4">
                                <img src="<?php echo $img; ?>" alt="<?php echo $name; ?>" class="w-full h-48 object-cover rounded-2xl" style="max-height: 180px;" />
                            </figure>
                            <div class="space-y-2">
                                <h3 class="text-heading-5"><?php echo $name; ?></h3>
                                <p class="text-sm text-muted"><?php echo $excerpt; ?></p>
                                <div class="flex items-center justify-between mt-4">
                                    <a
                                        href="service/<?php echo urlencode($slug_out); ?>"
                                        class="btn hover:btn-primary btn-white dark:btn-transparent btn-md"><span>Read more</span></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-12 text-center">
                        <p>No services found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>


    <?php
    include 'subscribe.php';
    echo '</main>';
    include 'footer.php';
    ?>