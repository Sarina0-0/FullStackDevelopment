<?php

require_once 'functions.php';

// Store all course information in one PHP array.
$featuredCourses = [

    [
        "title" => "Graphic Design",
        "description" => "Learn how to create attractive visual designs.",
        "image" => "images/graphic-design.jpg",
        "alt" => "Graphic design artwork",
        "topics" => [
            "Colour Theory",
            "Typography",
            "Layout and Composition"
        ],
        "link" => "#graphic-design",
        "category" => ["Level" => "Beginner", "Length" => 4]
    ],

    [
        "title" => "UI/UX Design",
        "description" => "Understand how to design useful and easy-to-use websites.",
        "image" => "images/ui-ux.jpg",
        "alt" => "UI and UX design interface",
        "topics" => [
            "User Interface",
            "User Experience",
            "Wireframes"
        ],
        "link" => "#ui-ux",
        "category" => ["Level" => "Beginner", "Length" => 6]
    ],

    [
        "title" => "Artificial Intelligence",
        "description" => "Discover how artificial intelligence works in everyday life.",
        "image" => "images/ai.jpg",
        "alt" => "Artificial intelligence technology",
        "topics" => [
            "Introduction to AI",
            "Machine Learning",
            "Responsible AI"
        ],
        "link" => "#ai",
        "category" => ["Level" => "Beginner", "Length" => 5]
    ],

    [
        "title" => "Cloud Computing",
        "description" => "Learn how information and applications are stored online.",
        "image" => "images/cloud-computing.jpg",
        "alt" => "Cloud computing technology",
        "topics" => [
            "Cloud Storage",
            "Cloud Services",
            "Cloud Applications"
        ],
        "link" => "#cloud",
        "category" => ["Level" => "Beginner", "Length" => 3]
    ],

    [
        "title" => "Study and Research Skills",
        "description" => "Develop better study habits and research skills.",
        "image" => "images/study-skills.jpg",
        "alt" => "Student studying and taking notes",
        "topics" => [
            "Note-Taking",
            "Time Management",
            "Research Methods"
        ],
        "link" => "#study-skills",
        "category" => ["Level" => "Beginner", "Length" => 2]
    ]

];

// Task 3.1: Keep only Beginner courses.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Task 3.2: Create a list of course titles and durations.
$courseSummaries = getCourseSummaries($featuredCourses);

// Task 3.3: Calculate the total study time.
$totalWeeks = getTotalWeeks($featuredCourses);

// Demonstration: require_once can safely be called again.
require_once 'functions.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PlutoWorld - Student Learning Platform</title>

    <meta name="description"
          content="PlutoWorld is a student learning resource platform.">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Website Header -->
    <header>

        <h1>🪐 PlutoWorld</h1>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#learning">Learning</a>
            <a href="#media">Video & Audio</a>
            <a href="#about">About</a>
        </nav>

    </header>

    <main>

        <!-- Home Section -->
        <section id="home" class="hero">

            <div class="hero-content">

                <h2>Welcome to PlutoWorld</h2>

                <h3>Explore the Universe of Knowledge!</h3>

                <p>
                    PlutoWorld is a student learning platform where
                    beginners can explore different subjects,
                    understand new topics and improve their skills.
                </p>

                <a href="#courses" class="btn">Explore Courses</a>

            </div>

            <figure class="hero-image">

                <img src="images/pluto-hero.jpg"
                     alt="A colourful planet floating in space">

                <figcaption>
                    Discover a universe of learning.
                </figcaption>

            </figure>

        </section>


        <!-- Featured Courses Section -->
        <section id="courses" class="section">

            <h2>Explore Our Courses</h2>

            <p class="section-intro">
                Choose a beginner-friendly course and start learning.
            </p>

            <div class="course-container">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= htmlspecialchars($course["image"]) ?>"
                            alt="<?= htmlspecialchars($course["alt"]) ?>"
                        >

                        <h3>
                            <?= htmlspecialchars($course["title"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course["description"]) ?>
                        </p>

                        <span>
                            <?= htmlspecialchars($course["category"]["Level"]) ?>
                            Level
                        </span>

                        <ul>
                            <?php foreach ($course["topics"] as $topic): ?>
                                <li>
                                    <?= htmlspecialchars($topic) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <p>
                            Duration:
                            <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?>
                        </p>

                        <a href="<?= htmlspecialchars($course["link"]) ?>">
                            Learn More
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Beginner Courses Section: array_filter -->
        <section id="beginner-courses" class="section">

            <h2>Beginner Courses</h2>

            <p class="section-intro">
                Explore courses suitable for beginners.
            </p>

            <div class="course-container">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= htmlspecialchars($course["image"]) ?>"
                            alt="<?= htmlspecialchars($course["alt"]) ?>"
                        >

                        <h3>
                            <?= htmlspecialchars($course["title"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course["description"]) ?>
                        </p>

                        <span>Beginner Level</span>

                        <p>
                            Duration:
                            <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?>
                        </p>

                        <a href="<?= htmlspecialchars($course["link"]) ?>">
                            Learn More
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Course at a Glance: array_map -->
        <section class="section duration-overview">

            <h2>📚 Course at a Glance</h2>

            <p class="section-intro">
                Explore the duration of each learning journey.
            </p>

            <div class="duration-list">

                <?php foreach ($courseSummaries as $summary): ?>

                    <div class="duration-item">

                        <span>✨</span>

                        <p>
                            <?= htmlspecialchars($summary) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Total Study Time: array_reduce -->
        <section class="section total-time-section">

            <h2>⏳ Your Learning Journey</h2>

            <p class="section-intro">
                Your total time across all featured courses.
            </p>

            <div class="total-time-card">

                <span class="total-time-icon">🚀</span>

                <h3>
                    <?= htmlspecialchars((string) $totalWeeks) ?> Weeks
                </h3>

                <p>Total study time</p>

            </div>

        </section>


        <!-- Learning Topics -->
        <section id="learning" class="section">

            <h2>Learning Area</h2>

            <p class="section-intro">
                Read simple explanations of the topics covered in our courses.
            </p>

            <div class="learning-container">

                <article id="graphic-design" class="lesson-card">

                    <h3>Graphic Design: Colour Theory</h3>

                    <p>
                        Colour theory explains how colours work together.
                        Designers use colour combinations to make their
                        designs attractive and easy to understand.
                    </p>

                    <p>
                        <strong>Example:</strong> A poster may use contrasting
                        colours to make its heading stand out.
                    </p>

                </article>


                <article id="ui-ux" class="lesson-card">

                    <h3>UI/UX: User Interface and User Experience</h3>

                    <p>
                        UI means the visual parts of a website, such as
                        buttons, menus and colours. UX describes how easy
                        and comfortable a website is to use.
                    </p>

                    <p>
                        <strong>Example:</strong> A clear navigation menu
                        improves the user's experience.
                    </p>

                </article>


                <article id="ai" class="lesson-card">

                    <h3>Artificial Intelligence: Introduction to AI</h3>

                    <p>
                        Artificial Intelligence allows computers to perform
                        tasks that normally require human intelligence,
                        such as recognising images and understanding language.
                    </p>

                    <p>
                        <strong>Example:</strong> Voice assistants use AI
                        to understand spoken questions.
                    </p>

                </article>


                <article id="cloud" class="lesson-card">

                    <h3>Cloud Computing: Cloud Storage</h3>

                    <p>
                        Cloud storage allows people to save files online
                        and access them using an internet connection.
                    </p>

                    <p>
                        <strong>Example:</strong> Google Drive is a cloud
                        storage service.
                    </p>

                </article>


                <article id="study-skills" class="lesson-card">

                    <h3>Study Skills: Effective Note-Taking</h3>

                    <p>
                        Note-taking means writing down important information
                        while studying. Good notes help students remember
                        and revise topics.
                    </p>

                    <p>
                        <strong>Example:</strong> Use headings and bullet
                        points to organise your notes.
                    </p>

                </article>

            </div>


            <!-- Study Tip -->
            <aside class="study-tip">

                <h3>Study Tip</h3>

                <p>
                    Study one topic at a time, take short breaks
                    and revise your notes regularly.
                </p>

            </aside>

        </section>


        <!-- Featured Learning Image -->
        <section class="section">

            <h2>Featured Learning</h2>

            <figure class="featured-image">

                <img src="images/about-pluto.jpg"
                     alt="A planet representing exploration and learning">

                <figcaption>
                    Keep exploring and discovering new knowledge with PlutoWorld.
                </figcaption>

            </figure>

        </section>


        <!-- Video and Audio Section -->
        <section id="media" class="section">

            <h2>Video and Audio Learning</h2>

            <p class="section-intro">
                Learn through educational video and audio materials.
            </p>

            <div class="media-container">

                <article class="media-card">

                    <h3>Educational Video</h3>

                    <p>
                        Watch this educational video to learn more
                        about the subject.
                    </p>

                    <video controls preload="metadata" width="100%">

                        <source src="learning.mp4" type="video/mp4">

                        Your browser does not support the video element.

                    </video>

                </article>


                <article class="media-card">

                    <h3>Educational Audio</h3>

                    <p>
                        Listen to the audio learning material.
                    </p>

                    <audio controls preload="metadata" style="width: 100%;">

                        <source src="learning.mp3" type="audio/mpeg">

                        Your browser does not support the audio element.

                    </audio>

                </article>

            </div>

        </section>

        <!-- About Section -->
        <section id="about" class="section about">

            <h2>About PlutoWorld</h2>

            <p>
                PlutoWorld is a student learning resource platform
                created to make learning simple and accessible.
                It provides beginner-friendly courses, explanations
                and educational materials to help students develop
                their knowledge and skills.
            </p>

        </section>

    </main>


    <!-- Footer -->
    <footer>

        <p>&copy; 2026 PlutoWorld. All rights reserved.</p>

        <p>Explore. Learn. Grow.</p>

    </footer>

</body>
</html>
