<?php

require_once "database.php";

function getProjects($conn, $category)
{
    $stmt = $conn->prepare(
        "SELECT * FROM projects
         WHERE category = ?
         ORDER BY id DESC"
    );

    $stmt->bind_param("s", $category);
    $stmt->execute();

    return $stmt->get_result();
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Fabify 3D</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<!-- ================= HEADER ================= -->

<header class="hero">

<nav>

<div class="logo">
FABIFY<span>3D</span>
</div>

<a href="admin/login.php"
class="admin-btn">
Admin
</a>

</nav>

<div class="hero-content">

<span>
CREATIVE • PROFESSIONAL • 3D PRINTING
</span>

<h1>
Our 3D Projects
<br>
& Products
</h1>

<p>
Discover our previous projects,
graduation projects and
customized 3D printed products.
</p>

</div>

</header>


<!-- ================= PROJECT SECTIONS ================= -->

<main>

<?php

$sections = [

"previous" => [
"Previous Projects",
"Explore some of our professional previous projects."
],

"graduation" => [
"Graduation Projects",
"Professional graduation projects and innovative ideas."
],

"printed" => [
"Our 3D Printed Products",
"Customized products created using modern 3D printing."
]

];

foreach ($sections as $category => $section):

?>

<section class="projects-section">

<div class="section-title">

<span>OUR WORK</span>

<h2>
<?= htmlspecialchars($section[0]) ?>
</h2>

<p>
<?= htmlspecialchars($section[1]) ?>
</p>

</div>


<div class="projects-grid">

<?php

$result = getProjects($conn, $category);

while ($project = $result->fetch_assoc()):

?>

<div class="project-card"

onclick='openProject(
<?= json_encode(
$project,
JSON_HEX_TAG |
JSON_HEX_APOS |
JSON_HEX_QUOT |
JSON_HEX_AMP
) ?>
)'>

<div class="project-image">

<img
src="uploads/<?= htmlspecialchars($project["image"]) ?>"
alt="<?= htmlspecialchars($project["title"]) ?>"
>

<div class="view-project">
VIEW
</div>

</div>


<div class="project-content">

<h3>
<?= htmlspecialchars($project["title"]) ?>
</h3>

<p>
View Details →
</p>

</div>

</div>

<?php endwhile; ?>

</div>

</section>

<?php endforeach; ?>

</main>


<!-- ================= PROJECT MODAL ================= -->

<div id="projectModal"
class="modal">

<div class="modal-content">

<button
class="close"
onclick="closeProject()">
×
</button>


<div class="modal-image">

<img id="modalImage">

</div>


<div class="modal-details">

<span>
PROJECT DETAILS
</span>

<h2 id="modalTitle"></h2>

<p id="modalDescription"></p>

<div class="modal-price">

$<span id="modalPrice"></span>

</div>

<button
class="book-btn"
onclick="openBooking()">

Book Now

</button>

</div>

</div>

</div>


<!-- ================= BOOKING MODAL ================= -->

<div id="bookingModal"
class="modal">

<div class="booking-box">

<button
class="close"
onclick="closeBooking()">
×
</button>

<h2>
Book This Project
</h2>

<p>
Please enter your information.
</p>


<form
action="booking.php"
method="POST">

<input
type="hidden"
name="project_id"
id="bookingProject">


<input
type="text"
name="customer_name"
placeholder="Your Name"
required>


<input
type="text"
name="phone"
placeholder="Phone Number"
required>


<input
type="email"
name="email"
placeholder="Email Address">


<textarea
name="message"
placeholder="Your Message">
</textarea>


<button
type="submit"
class="book-btn">

Send Booking

</button>

</form>

</div>

</div>


</body>

</html>