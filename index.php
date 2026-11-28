<?php 
require_once __DIR__ . '/includes/scripts/database.php';

$connection = getConnection();
session_start();

$errors = $_SESSION['errors'] ?? [];
$submittedInputs = $_SESSION['form_input'] ?? [];
$submittedName = $submittedInputs['name'] ?? '';
$submittedEmail = $submittedInputs['email'] ?? '';
$submittedMessage = $submittedInputs['message'] ?? '';

$_SESSION['form_input'] = [];
$_SESSION['form_errors'] = [];

$queryResult = mysqli_query($connection, 'SELECT * FROM projects');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jake Clarke Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
     <link href="css/grid.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>
<body>
    <div class="flair"> <img src="images/flair3.png" alt="cursor follower"></div>
    <header>
        <div class="grid-con center-grid-con">
        <nav id="main-nav" class="col-start-1 col-end-4 m-col-start-2 m-col-end-11 l-col-start-2 l-col-end-8">
            <button id="nav-button"></button>
            <div id="burger-con">
            <ul id="nav-list">
                <li><a href="#home">Home</a></li>
                <li><a href="#case-studies">Case Studies</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            </div>
        </nav>
        <div class="col-start-5 col-end-5 m-col-start-12 m-col-end-13 l-col-start-12 l-col-end-13">
            <img src="images/clarke_jake_logo.svg" alt="logo" id="brand_logo">
        </div>
        </div>
    </header>

    <section id="hero-section" class="hero-box grid-con center-grid-con">
        <div class="col-span-full m-col-start-2 m-col-end-6 l-col-start-2 l-col-end-5" id="home">
            <h1 id="fullname">Jake Clarke</h1>
        </div>
      <div class="col-start-1 col-end-5 m-col-start-2 m-col-end-8 l-col-start-2 l-col-end-7">
        <h2 id="profession">Graphic, Web and Motion Designer</h2>
      </div>
        <div class="col-start-1 col-end-5 m-col-start-2 m-col-end-8 l-col-start-2 l-col-end-7">
        <h3 id="slogan">Let's Build Something Great Together</h3>
      </div>
        <div class="col-start-4 col-end-5 m-col-start-10 m-col-end-12 l-col-start-10 l-col-end-12" id="contact-logos">
            <a href="https://profile.indeed.com/?hl=en_CA&co=CA&from=gnav-homepage"><img src="images/white-indeed.png" alt="indeed logo" class="logosvg indeed-link"></a>
            <a href="https://github.com/Jclarke-1'"><img src="images/white-github.png" alt="github logo" class="logosvg git-link"></a>
        </div>
    </section>

  <div class="grid-con center-grid-con">
    <div class="contact-button col-start-2 col-end-4 m-col-start-5 m-col-end-8 l-col-start-5 l-col-end-8">
     <a href="#">Contact Me</a>
    </div>
  </div>

  <div class="grid-con center-grid-con">
    <div class="player-con col-span-full m-col-start-2 m-col-end-12 l-col-start-2 l-col-end-12">
        <video controls preload="metadata">
            <source src="video/clarke_jake_demo-reel.mp4" type="video/mp4">
             <source src="video/clarke_jake_demo-reel.ogv" type="video/ogv">
              <source src="video/clarke_jake_demo-reel.webm" type="video/webm">
            <p>Uh Oh! Seems like your Browser does not support the HTML5 Video Tag! Please change browsers to view the video or update your Browser to a newer version.</p>
        </video>
    </div>
  </div>

  <section class="grid-con center-grid-con">
    <div class="case-studies col-span-3 m-col-span-5 l-col-span-5" id="case-studies">
        <h2>Case Studies</h2>
    </div>
      <div class="col-start-2 col-end-4 m-col-start-5 m-col-end-10 l-col-start-5 l-col-end-10 project-showcase">
        <h3>Fanshawe Industry Night Site</h3>
    </div>
    <div class="casestudy col-start-2 col-end-4 m-col-start-3 m-col-end-10 l-col-start-3 l-col-end-10"><img src="images/industry-night.png" alt="fanshawe industry night"></div>
    
    <div class="col-start-2 col-end-4 m-col-start-5 m-col-end-10 l-col-start-5 l-col-end-10 project-showcase">
        <h3>Bluetooth Speaker</h3>
     </div>
    <div class="casestudy col-start-2 col-end-4 m-col-start-3 m-col-end-10 l-col-start-3 l-col-end-10"><img src="images/bluetooth-speaker.png" alt="bluetooth speaker"></div>
    
    <div class="col-start-2 col-end-4 m-col-start-5 m-col-end-10 l-col-start-5 l-col-end-10 project-showcase">
        <h3>Quatro Brand Refresh</h3>
    </div>
    <div class="casestudy col-start-2 col-end-4 m-col-start-3 m-col-end-10 l-col-start-3 l-col-end-10"><img src="images/quatro-refresh.png" alt="quatro brand refresh"></div>
  </section>

  <section class="grid-con center-grid-con" id="welcome-section">
    <h2 class="visually-hidden">Welcome</h2>
    <div class="col-span-full m-col-span-full l-col-span-full">
        <details>
            <summary> Welcome</summary>
            <p>Welcome and thank you for visiting my portfolio site! Here is a little about me</p>
            <p>I am based in London, Ontario. I enjoy puzzling out designs out and making them come to life through my work.</p>
            <p>I have some experience working in 3D and 2D animation, and I am always eager to learn new techniques involving code and animation.</p>
        </details>
    </div>
  </section>

   <section class="grid-con center-grid-con">

    <div class="featured-projects col-span-3 m-col-span-5 l-col-span-5" id="projects">
        <h2>Featured Projects</h2>
    </div>

    <?php while ($projects = mysqli_fetch_array($queryResult)): ?>
    <div class="col-start-2 col-end-4 m-col-start-5 m-col-end-8 l-col-start-5 l-col-end-8 project-showcase">
        <h3><?php echo $projects['project_title']; ?></h3>
    </div>

     <?php if ($projects['project_img']):?>
    <div class="project col-start-2 col-end-4 m-col-start-3 m-col-end-10 l-col-start-3 l-col-end-10">
        <img src="<?php echo $projects['project_img'];?>" alt="<?php echo $projects['project_title']?> image">
    </div>
     <?php endif; ?>

    <div class="col-start-2 col-end-5 m-col-start-5 m-col-end-8 l-col-start-5 l-col-end-8 project-type">
            <p>
                <?php echo $projects['project_type'];?>
            </p>
        </div>

        <div class="project-desc col-start-2 col-end-5 m-col-start-3 m-col-end-10 l-col-start-3 l-col-end-10">
            <p>
                <?php echo $projects['project_description'];?>
            </p>
        </div>

    <div class="explore-bttn col-span-full m-col-start-3 m-col-end-6 l-col-start-3 l-col-end-6">
        <div class="explore"><a href="<?php echo $projects['project_link'];?>">Explore</a></div>
    </div>
    </div>

 <?php endwhile; ?>


</section>

  <section class="form grid-con center-grid-con" id="contact">
    <div class="get-in-touch col-span-3 m-col-span-5 l-col-span-5">
        <h2>Get in Touch</h2>
    </div>
    <div id="form" class="col-start-2 col-end-4 m-col-start-3 m-col-end-10 l-col-start-3 l-col-end-10">
        <form action="includes/scripts/process_form.php" method="POST">

        <?php 
        if(array_key_exists('name', $errors)) {
            echo '<p style="color:red">' . $errors['name'] . '</p>';
        }
        ?>
           <label for="name"> Name</label> 
           <input type="text" name="name" id="name" value="Your Name">
           <?php if (count($errors) > 0 && $submittedName) {
                    echo 'value="'. $submittedName . '"'; }?>

         <?php
             if(array_key_exists('email', $errors)) {
                echo '<p style="color:red">' . $errors['email'] . '</p>';
            }
            ?>
           <label for="email">Email</label>
           <input type="text" name="email" id="email" value="Email Address">
             <?php if (count($errors) > 0 && $submittedEmail) {
                    echo 'value="'. $submittedEmail . '"'; }?>

           <?php 
           if(array_key_exists('message', $errors)) {
            echo '<p style="color:red">' . $errors['message'] . '</p>';
           }
           ?>
           <label for="message">Message</label>
          <textarea name="message" id="message">Message...</textarea>
          <?php 
          if(count($errors) > 0 && $submittedMessage) {
            echo 'value="' . $submittedMessage . '"';
          }
          ?>


          <p>*Fill out all required Sections above</p>


          <input type="submit" value="Send Your Message">
        </form>
    </div>
  </section>

  <footer>
    <section class="grid-con center-grid-con">
        <h2 class="visually-hidden">Footer Nav</h2>
        <div class="col-start-1 col-end-4 m-col-end-10 l-col-start-2 l-col-end-8">
             <nav id="footer-nav">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#case-studies">Case Studies</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
        </div>
        <div class="col-start-4 col-end-5 m-col-start-10 m-col-end-12 l-col-start-10 l-col-end-12">
            <a href="https://profile.indeed.com/?hl=en_CA&co=CA&from=gnav-homepage"><img src="images/indeed-logo.svg" alt="indeed logo" class="logosvg indeed-link"></a>
            <a href="https://github.com/Jclarke-1'"><img src="images/github-logo.svg" alt="github logo" class="logosvg git-link"></a>
        </div>
        <div class="col-span-full">
            <p>&#169;Jake Clarke 2026</p>
        </div>
    </section>
  </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <!-- ScrollTrigger plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <!-- ScrollTo plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js"></script>
    <!-- JS plugin -->
    <script src="js/main.js"></script>
</body>
</html>