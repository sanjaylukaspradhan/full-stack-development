    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Learning Resource Platform</title>
        <link rel="stylesheet" href="style.css">
    </head>
   $courses = [
$courses = [
    ["title" => "HTML Basics", "lessons" => 5, "rating" => 5, "type" => "HTML"],
    ["title" => "CSS Styling", "lessons" => 6, "rating" => 6, "type" => "CSS"],
    ["title" => "JavaScript Fundamentals", "lessons" => 7, "rating" => 7, "type" => "JavaScript"],
    ["title" => "HTML Forms", "lessons" => 5, "rating" => 5, "type" => "HTML"],
    ["title" => "CSS Layouts", "lessons" => 6, "rating" => 6, "type" => "CSS"],
    ["title" => "JavaScript Events", "lessons" => 7, "rating" => 7, "type" => "JavaScript"]
];
<?php



    <body>

    <header id="top">

        <div align="right">
            <img src="https://heraldcollege.edu.np/images/footer/footer-logo-dark.svg"
                 alt="Herald College Logo"
                 width="150"
                 height="150">
        </div>

        <center style="margin-top:-150px;">
            <h1 style="font-size:50px;">Welcome to My Website</h1>
            <h2 style="font-size:30px;">This is a HTML Page</h2>
        </center>   

        <nav>
            <ul>
                <li><a href="#top">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>

    </header>

    <hr>

    <main>

        <section id="courses">

            <h2>Courses</h2>

            <table border="1" cellpadding="15">

                <tr>
    <?php foreach ($courses as $course): ?>
                    <td>
                        
                        <h3><?= $course["title"] ?></h3>

                        <p><?= $course["description"] ?></p>

                        <p><strong>Duration:</strong> <?= $course["duration"] ?></p>

                        <p><strong>Rating:</strong> <?= $course["rating"] ?></p>

                        <p><strong>Type:</strong> <?= $course["type"] ?></p>
                       
                    </td>
     <?php endforeach; ?>
                </tr>

            </table>

        </section>

        <br><br>

        <section id="resources">

            <h2>Resources</h2>

            <ul>
                <li>Lecture Notes</li>
                <li>Practice Questions</li>
                <li>Online Platforms</li>
            </ul>

            <table>

                <tr>

                    <td>

                        <figure>
                            <img src="study.jpg"
                                 alt="Students Using Learning Resources"
                                 width="500">

                            <figcaption>
                                Students using learning resources.
                            </figcaption>
                        </figure>

                    </td>

                    <td>

                        <h3>Video Tutorial</h3>

                        <video width="400" controls>
                            <source src="video.mp4" type="video/mp4">
                        </video>

                    </td>

                </tr>

            </table>

        </section>

    </main>

    <footer id="contact">

        <h2>Contact</h2>

        <p>Email: info@heraldcollege.edu.np</p>

        <p>Phone: +977 01-5970120</p>

    </footer>

    </body>
    </html>
   