
<?php

// Load reusable functions
require_once __DIR__ . '/Functions.php';


// TASK 2: Store repeated course content in an array
$featuredCourses = [

    [
        "title" => "HTML Fundamentals",
        "description" => "Learn the basics of HTML and create your first website.",
        "image" => "images/html.png",
        "alt" => "Website design displayed on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],

    [
        "title" => "CSS Web Design",
        "description" => "Learn how to style websites using colours, layouts and responsive design.",
        "image" => "images/css.png",
        "alt" => "Computer displaying web development code",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ]
    ],

    [
        "title" => "PHP Programming",
        "description" => "Understand server-side programming and build dynamic websites with PHP.",
        "image" => "images/php.png",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ]

];


// TASK 3: Use built-in array functions through reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnHub - Online Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <div class="header-content">

            <h1 class="logo">LearnHub</h1>

            <nav>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#about">About</a></li>
                </ul>
            </nav>

        </div>

    </header>


    <!-- MAIN CONTAINER -->
    <div class="container">

        <main>

            <!-- HERO SECTION -->
            <section class="hero" id="home">

                <div class="hero-content">

                    <h2>Learn New Skills with LearnHub</h2>

                    <p>
                        Explore programming, web development and digital
                        skills with our beginner-friendly learning resources.
                    </p>

                    <a href="#courses" class="btn">Explore Courses</a>

                </div>

            </section>


            <!-- FEATURED COURSES -->
            <section class="section" id="courses">

                <h2 class="section-title">Featured Courses</h2>

                <p class="section-description">
                    Explore our most popular courses and start learning today.
                </p>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?php echo htmlspecialchars($course['image']); ?>"
                                alt="<?php echo htmlspecialchars($course['alt']); ?>"
                            >

                            <div class="course-content">

                                <h3>
                                    <?php echo htmlspecialchars($course["title"]); ?>
                                </h3>

                                <p>
                                    <?php echo htmlspecialchars($course["description"]); ?>
                                </p>

                                <p class="course-level">
                                    Level:
                                    <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                                </p>

                                <p class="course-duration">
                                    Duration:
                                    <?php echo formatDuration((int)$course["category"]["Length"]); ?>
                                </p>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- BEGINNER COURSES -->
            <section class="section">

                <h2 class="section-title">Beginner Courses</h2>

                <p class="section-description">
                    These courses are suitable for students who are new to web development.
                </p>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card beginner-card">

                            <img
                                src="<?php echo htmlspecialchars($course['image']); ?>"
                                alt="<?php echo htmlspecialchars($course['alt']); ?>"
                            >

                            <div class="course-content">

                                <h3>
                                    <?php echo htmlspecialchars($course["title"]); ?>
                                </h3>

                                <p>
                                    <?php echo htmlspecialchars($course["description"]); ?>
                                </p>

                                <p class="course-level">
                                    Level: Beginner
                                </p>

                                <p class="course-duration">
                                    Duration:
                                    <?php echo formatDuration((int)$course["category"]["Length"]); ?>
                                </p>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- COURSE SUMMARIES -->
            <section class="section summary-section">

                <h2 class="section-title">Course Summaries</h2>

                <p>Here is a summary of all available courses:</p>

                <ul class="summary-list">

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?php echo htmlspecialchars($summary); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <!-- TOTAL STUDY TIME -->
            <section class="section study-time">

                <h2>Total Study Time</h2>

                <p>
                    The total duration of all featured courses is
                    <strong><?php echo $totalWeeks; ?> weeks.</strong>
                </p>

            </section>


            <!-- LEARNING RESOURCES -->
            <section class="section" id="resources">

                <h2 class="section-title">Learning Resources</h2>

                <p class="section-description">
                    Use these resources to improve your programming knowledge.
                </p>

                <ul class="resource-list">

                    <li>
                        <a href="https://www.w3schools.com/html/" target="_blank" rel="noopener">
                            HTML Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/css/" target="_blank" rel="noopener">
                            CSS Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/php/" target="_blank" rel="noopener">
                            PHP Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.php.net/manual/en/" target="_blank" rel="noopener">
                            PHP Official Documentation
                        </a>
                    </li>

                </ul>

            </section>


            <!-- FEATURED LEARNING ENVIRONMENT -->
            <section class="section featured">

                <h2 class="section-title">Our Learning Environment</h2>

                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1000"
                        alt="Students studying together in a learning environment"
                    >

                    <figcaption>
                        Learn, practise and develop your skills with LearnHub.
                    </figcaption>

                </figure>

            </section>


            <!-- MULTIMEDIA -->
            <section class="section multimedia">

                <h2 class="section-title">Multimedia Learning</h2>

                <div class="media-box">

                    <h3>Educational Video</h3>

                    <video controls width="100%">
                        <source
                            src="https://www.w3schools.com/html/mov_bbb.mp4"
                            type="video/mp4"
                        >
                        Your browser does not support the video element.
                    </video>

                </div>

                <div class="media-box">

                    <h3>Audio Learning</h3>

                    <audio controls>
                        <source
                            src="https://www.w3schools.com/html/horse.mp3"
                            type="audio/mpeg"
                        >
                        Your browser does not support the audio element.
                    </audio>

                </div>

            </section>

        </main>


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <section>

                <h2>Study Tips</h2>

                <ul>
                    <li>Practise coding every day.</li>
                    <li>Take short breaks while studying.</li>
                    <li>Build small projects.</li>
                    <li>Review what you have learned.</li>
                </ul>

            </section>


            <section>

                <h2>Announcements</h2>

                <p>
                    New programming courses are available.
                    Check the featured courses section to explore them.
                </p>

            </section>


            <section>

                <h2>Useful Links</h2>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com/" target="_blank" rel="noopener">
                            W3Schools
                        </a>
                    </li>

                    <li>
                        <a href="https://www.php.net/" target="_blank" rel="noopener">
                            PHP
                        </a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">
                            MDN Web Docs
                        </a>
                    </li>
                </ul>

            </section>

        </aside>

    </div>


    <!-- FOOTER -->
    <footer id="about">

        <p>&copy; <?php echo date("Y"); ?> LearnHub. All rights reserved.</p>

        <p>Designed for learning and skill development.</p>

    </footer>

</body>
</html>
