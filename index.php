<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Courses</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>

  <header>
    <h2>Online Course</h2>
    <nav>
      <a href="#courses">Courses</a>
      <a href="#media">Lessons</a>
      <a href="#about">About</a>
      <a href="login.html" class="btn">Login</a>
    </nav>
  </header>

  <main>
    <section class="hero">
      <h1>Learn Coding Online</h1>
      <p>Simple lessons to build your skills step by step.</p>
      <a href="#courses" class="btn">Start Learning</a>
    </section>

    <section id="courses" class="section">
      <h2>Courses</h2>
      <div class="cards">
        
        <?php
        // Define course data in an array with at least four detailed keys
        $courses = [
            [
                "image" => "HTML&CSS.png",
                "alt" => "Screenshot of an HTML and CSS code layout",
                "title" => "HTML &amp; CSS",
                "description" => "Build and style web pages from scratch.",
                "category" => "Web Development"
            ],
            [
                "image" => "Java.png",
                "alt" => "Java logo and code editor interface",
                "title" => "Java",
                "description" => "Learn object-oriented programming basics.",
                "category" => "Programming"
            ],
            [
                "image" => "Python.png",
                "alt" => "Python script running in a terminal",
                "title" => "Python",
                "description" => "Learn python programming basics.",
                "category" => "Data & Automation"
            ]
        ];
        foreach ($courses as $course) {
            echo '
            <article class="card">
              <figure>
                <img src="' . $course["image"] . '" alt="' . $course["alt"] . '">
                <figcaption class="card-content">
                  <span class="category">' . $course["category"] . '</span>
                  <h3>' . $course["title"] . '</h3>
                  <p>' . $course["description"] . '</p>
                  <a href="#">View Course</a>
                </figcaption>
              </figure>
            </article>';
        }
        ?>

      </div>
    </section>

    <section id="media" class="section light">
      <h2>Free Sample Lessons</h2>
      <div class="media-box">
        <article class="media-item">
          <figure>
            <video controls>
              <source src="video.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <figcaption>
              <h3>Video Tutorial: Intro to Coding</h3>
            </figcaption>
          </figure>
        </article>

        <article class="media-item">
          <figure>
            <audio controls>
              <source src="keyboard.mp3.mpeg" type="audio/mpeg">
              Your browser does not support the audio tag.
            </audio>
            <figcaption>
              <h3>Audio Lesson: Study Tips</h3>
            </figcaption>
          </figure>
        </article>
      </div>
    </section>

    <section id="about" class="section">
      <h2>About Us</h2>
      <p>We offer beginner-friendly video lessons and practice exercises.</p>
      
      <aside class="promo-aside">
        <h3>Study Tip</h3>
        <p>Consistent daily practice is the fastest way to master programming concepts!</p>
      </aside>
    </section>
  </main>

  <footer>
    <p>&copy; 2026 Online Course</p>
  </footer>
</body>
</html>