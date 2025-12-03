<?php
include 'config.php';
?>
<!doctype html>
<html lang="en">


<head>
    <!-- =========================
Head links
===========================-->
    <meta charset="UTF-8" />

    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($page_keywords) ?>">
    <meta name="author" content="<?= htmlspecialchars($page_author) ?>">

    <link rel="icon" type="image/png" href="images/shared/favicon.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="images/shared/favicon.png" />
    <link rel="shortcut icon" href="images/shared/favicon.png" />
    <link rel="apple-touch-icon" sizes="180x180" href="images/shared/favicon.png" />
    <link rel="manifest" href="site.webmanifest" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Set base href so relative asset paths work from pretty URLs (adjust if your folder name differs) -->
    <base href="/MTech/" />
    <link rel="preconnect" href="https://fonts.googleapis.com/" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&amp;display=swap"
        rel="stylesheet" />



    <link rel="stylesheet" href="assets/main.css">
</head>

<body class="bg-background-2 dark:bg-background-5">
    <!-- =========================
Header v1
===========================-->
    <header>
        <div class="header-one opacity-0 rounded-full lp:!max-w-[1290px] xl:max-w-[1140px] lg:max-w-[960px] md:max-w-[720px] sm:max-w-[540px] min-[500px]:max-w-[450px] min-[425px]:max-w-[375px] max-w-[320px] mx-auto w-full fixed left-1/2 -translate-x-1/2 z-50 top-5 flex items-center justify-between px-2.5 xl:py-0 py-2.5 border border-stroke-2 dark:border-stroke-6 bg-accent dark:bg-background-9"
            data-ns-animate data-direction="up" data-offset="100">
            <div>
                <a href="/">
                    <span class="sr-only">Home</span>
                    <figure class="lg:max-w-[198px] lg:block hidden">
                        <img src="images/shared/dark-logo.png" alt="NextSaaS" class="dark:invert" />
                    </figure>
                    <figure class="max-w-[44px] lg:hidden block">
                        <img src="images/shared/favicon-l.png" alt="NextSaaS" class="w-full dark:hidden block" />
                        <img src="images/shared/favicon.png" alt="NextSaaS" class="w-full dark:block hidden" />
                    </figure>
                </a>
            </div>
            <nav class="hidden xl:flex items-center">
                <ul class="flex items-center">

                    <li class="py-2.5">
                        <a href="/"
                            class="flex items-center gap-1 px-4 py-2 border border-transparent hover:border-stroke-2 dark:hover:border-stroke-7 rounded-full text-tagline-1 font-normal text-secondary/60 hover:text-secondary transition-all duration-200 dark:text-accent/60 dark:hover:text-accent {=$nav-item-class}">
                            Home
                        </a>
                    </li>
                    <li class="py-2.5">
                        <a href="about-us"
                            class="flex items-center gap-1 px-4 py-2 border border-transparent hover:border-stroke-2 dark:hover:border-stroke-7 rounded-full text-tagline-1 font-normal text-secondary/60 hover:text-secondary transition-all duration-200 dark:text-accent/60 dark:hover:text-accent {=$nav-item-class}">
                            About Us
                        </a>
                    </li>
                    <li class="relative nav-item cursor-pointer py-2.5" data-menu="services-menu">
                        <a href="#" class="nav-item-link">
                            <span>Services</span>
                            <span class="nav-arrow block origin-center transition-all duration-300 translate-y-px">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </span>
                        </a>

                        <!-- Dropdown (Categories Only) -->
                        <div id="services-menu"
                            class="mega-menu fixed mt-2 left-1/2 -translate-x-1/2 top-full pointer-events-none transition-all duration-300 opacity-0 bg-white rounded-[20px] z-50 max-w-[300px] w-full overflow-hidden dark:bg-background-6 shadow-1 border dark:border-background-5 border-stroke-4">
                            <div class="p-6">
                                <ul class="space-y-2">
                                    <li>
                                        <a href="services/it-software-solutions"
                                            class="block px-4 py-2 rounded-md text-secondary/70 hover:text-secondary hover:bg-gray-100 dark:text-accent/70 dark:hover:text-accent dark:hover:bg-background-8 transition-all duration-200">
                                            IT & Software Solutions
                                        </a>
                                    </li>
                                    <li>
                                        <a href="services/web-design-services"
                                            class="block px-4 py-2 rounded-md text-secondary/70 hover:text-secondary hover:bg-gray-100 dark:text-accent/70 dark:hover:text-accent dark:hover:bg-background-8 transition-all duration-200">
                                            Web & Design Services
                                        </a>
                                    </li>
                                    <li>
                                        <a href="services/digital-marketing"
                                            class="block px-4 py-2 rounded-md text-secondary/70 hover:text-secondary hover:bg-gray-100 dark:text-accent/70 dark:hover:text-accent dark:hover:bg-background-8 transition-all duration-200">
                                            Digital Marketing Services
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>

                    <!--
                    <li class="py-2.5">
                        <a href="portfolio.php"
                            class="flex items-center gap-1 px-4 py-2 border border-transparent hover:border-stroke-2 dark:hover:border-stroke-7 rounded-full text-tagline-1 font-normal text-secondary/60 hover:text-secondary transition-all duration-200 dark:text-accent/60 dark:hover:text-accent {=$nav-item-class}">
                            Portfolio
                        </a>
                    </li>
-->
                    <li class="py-2.5">
                        <a href="blogs-and-articles"
                            class="flex items-center gap-1 px-4 py-2 border border-transparent hover:border-stroke-2 dark:hover:border-stroke-7 rounded-full text-tagline-1 font-normal text-secondary/60 hover:text-secondary transition-all duration-200 dark:text-accent/60 dark:hover:text-accent {=$nav-item-class}">
                            Blogs
                        </a>
                    </li>
                    <li class="py-2.5">
                        <a href="contact-us"
                            class="flex items-center gap-1 px-4 py-2 border border-transparent hover:border-stroke-2 dark:hover:border-stroke-7 rounded-full text-tagline-1 font-normal text-secondary/60 hover:text-secondary transition-all duration-200 dark:text-accent/60 dark:hover:text-accent {=$nav-item-class}">
                            Contact Us
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="xl:flex hidden items-center justify-center">
                <a href="get-quote" class="btn btn-md btn-primary hover:btn-white-dark dark:hover:btn-white">
                    <span>Get Quote</span>
                </a>
            </div>
            <div class="xl:hidden block">
                <button
                    class="nav-hamburger flex flex-col gap-[5px] size-12 bg-background-4 dark:bg-background-6 rounded-full items-center justify-center cursor-pointer">
                    <span class="sr-only">Menu</span>
                    <span class="block w-6 h-0.5 bg-stroke-9 dark:bg-stroke-1"></span>
                    <span class="block w-6 h-0.5 bg-stroke-9 dark:bg-stroke-1"></span>
                    <span class="block w-6 h-0.5 bg-stroke-9 dark:bg-stroke-1"></span>
                </button>
            </div>
        </div>
        <!-- =========================
Mobile Menu
===========================-->

        <aside
            class="sidebar fixed top-0 right-0 w-full sm:w-1/2 translate-x-full transition-all duration-300 h-screen bg-white dark:bg-background-7 xl:hidden z-[999] scroll-bar">
            <div class="lg:p-9 sm:p-8 p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <a href="/">
                        <span class="sr-only">Home</span>
                        <figure class="max-w-[44px]">
                            <img src="images/shared/favicon-l.png" alt="NextSaaS" class="w-full dark:hidden block" />
                            <img src="images/shared/favicon.png" alt="NextSaaS" class="w-full dark:block hidden" />
                        </figure>
                    </a>
                    <button
                        class="nav-hamburger-close flex flex-col gap-1.5 size-10 bg-background-4 dark:bg-background-9 rounded-full items-center justify-center cursor-pointer relative">
                        <span class="sr-only">Close Menu</span>
                        <span class="block w-4 h-0.5 bg-stroke-9/60 dark:bg-stroke-1 rotate-45 absolute"></span>
                        <span class="block w-4 h-0.5 bg-stroke-9/60 dark:bg-stroke-1 -rotate-45 absolute"></span>
                    </button>
                </div>
                <div class="h-[85vh] w-full overflow-y-auto overflow-x-hidden pb-10 scroll-bar">
                    <ul>
                        <!-- home-->
                        <li class="relative space-y-0">
                            <button
                                class="sub-menu text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-3 border-b border-stroke-4 dark:border-stroke-6 w-full text-left flex items-center justify-between cursor-pointer"
                                onclick="window.location.href='/';">
                                <span>Home</span>
                            </button>
                        </li>


                        <!-- about us -->
                        <li class="relative space-y-0">
                            <button
                                class="sub-menu text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-3 border-b border-stroke-4 dark:border-stroke-6 w-full text-left flex items-center justify-between cursor-pointer"
                                onclick="window.location.href='about-us.php';">
                                <span>About Us</span>
                            </button>
                        </li>


                        <!-- services menu  -->
                        <li class="relative space-y-0">
                            <button
                                class="sub-menu text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-3 border-b border-stroke-4 dark:border-stroke-6 w-full text-left flex items-center justify-between cursor-pointer">
                                <span>Services</span>
                                <span class="sub-menu-arrow transition-all duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                                        fill="none">
                                        <path d="M8 12L12 8L8 4" class="stroke-secondary dark:stroke-accent"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </button>
                            <div
                                class="hidden ml-3.5 transition-all duration-300 w-full bg-white dark:bg-background-7 max-h-[500px] overflow-y-auto scroll-bar">
                                <ul>
                                    <li class="px-3 py-2 border-b border-stroke-4 dark:border-stroke-6">
                                        <ul>
                                            <li>
                                                <a href="services/it-software-solutions"
                                                    class="text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-2 block">
                                                    IT & Software Solutions
                                                </a>
                                            </li>
                                            <li>
                                                <a href="services/web-design-services"
                                                    class="text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-2 block">
                                                    Web & Design Services
                                                </a>
                                            </li>
                                            <li>
                                                <a href="services/digital-marketing"
                                                    class="text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-2 block">
                                                    Digital Marketing Services
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- projects
                        <li class="relative space-y-0">
                            <button
                                class="sub-menu text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-3 border-b border-stroke-4 dark:border-stroke-6 w-full text-left flex items-center justify-between cursor-pointer"
                                onclick="window.location.href='projects';">
                                <span>Projects</span>
                            </button>
                        </li> -->

                        <li class="relative space-y-0">
                            <button
                                class="sub-menu text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-3 border-b border-stroke-4 dark:border-stroke-6 w-full text-left flex items-center justify-between cursor-pointer"
                                onclick="window.location.href='why-choose-us';">
                                <span>Why Choose Us</span>
                            </button>
                        </li>

                        <li class="relative space-y-0">
                            <button
                                class="sub-menu text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-3 border-b border-stroke-4 dark:border-stroke-6 w-full text-left flex items-center justify-between cursor-pointer"
                                onclick="window.location.href='blogs-and-articles';">
                                <span>Blogs & Articles</span>
                            </button>
                        </li>

                        <li class="relative space-y-0">
                            <button
                                class="sub-menu text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-3 border-b border-stroke-4 dark:border-stroke-6 w-full text-left flex items-center justify-between cursor-pointer"
                                onclick="window.location.href='frequently-asked-questions';">
                                <span>Frequent Asked Questions</span>
                            </button>
                        </li>

                        <!-- contact us-->
                        <li class="relative space-y-0">
                            <button
                                class="sub-menu text-tagline-1 font-normal text-secondary/60 dark:text-accent/60 transition-all duration-200 py-3 border-b border-stroke-4 dark:border-stroke-6 w-full text-left flex items-center justify-between cursor-pointer"
                                onclick="window.location.href='contact-us';">
                                <span>Contact Us</span>
                            </button>
                        </li>

                    </ul>
                </div>
            </div>
        </aside>

    </header>