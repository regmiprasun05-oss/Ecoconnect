<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
  
</head>
<body>
 
<div class="navbar">
    <img src="logo.png" class="logo">
  <a href="#">logout</a>
  <div class="dropdown">
    <button class="dropbtn">Get Involved
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">
      <a href="signup.php">Volunteer</a>
      <a href="organization.php">Organization</a>
    
    </div>
  </div>
  <a href="#">Events</a>

   <a href="#">Home</a>
  
</div>



<div class="slideshow-container">

<div class="mySlides fade">
  <div class="numbertext">1 / 3</div>
  <img src="2.2.jpg" style="width:100%">
  <div class="text">Connecting dots for sustainable future</div>
</div>

<div class="mySlides fade">
  <div class="numbertext">2 / 3</div>
  <img src="photo1.jpg" style="width:100%">
  <div class="text">Plant for a greener tomorrow.</div>
</div>

<div class="mySlides fade">
  <div class="numbertext">3 / 3</div>
  <img src="photo2.jpg" style="width:100%">
  <div class="text">A Cleaner Earth, A Brighter Future.</div>
</div>



<a class="prev" onclick="plusSlides(-1)">❮</a>
<a class="next" onclick="plusSlides(1)">❯</a>

</div>
<br>

<div style="text-align:center">
  <span class="dot" onclick="currentSlide(1)"></span> 
  <span class="dot" onclick="currentSlide(2)"></span> 
  <span class="dot" onclick="currentSlide(3)"></span> 
</div>

<div class="intro-container">
        <h3 style="color:green;">Namaste! Welcome to EcoConnect.</h3>
    
    <!-- Short description -->
    <p id="short-description">At EcoConnect, we're on a mission to unite passionate individuals with environmental organizations, creating a dynamic hub for positive change. Whether you're an eager volunteer or a dedicated environmental organization, our platform is your gateway to action and collaboration.</br>

       <b>Join Us Today: Be Part of the Change</b></br>
Membership is open to all who share our commitment to environmental protection. Sign up now as a volunteer or register your organization to start making a difference.
    





</p>

    <!-- Extended description (initially hidden) -->
    <p id="extended-description">
 <b>For Volunteers: Join the Green Movement</b></br>
    If you're driven by a desire to make a difference, you're in the right place. Our platform offers a variety of opportunities meaningful environmental initiatives. Plant trees to combat deforestation, participate in clean-up campaigns to preserve natural beauty, embrace sustainable living practices, and connect with like-minded individuals who share your passion for conservation. Together, we can create a more sustainable future for our planet.Explore our upcoming events and seize the opportunity to make a meaningful difference.</br>

<b>For Organizations: Find Your Green Team</b></br>

Environmental organizations, we're here to support your mission. Access a network of dedicated volunteers ready to amplify your initiatives. Collaborate with a motivated community to expand your impact. Our user-friendly platform streamlines the process, making it easy for you to connect with passionate individuals who are eager to support your cause.
Our website is your gateway to a greener future. Together, we can create a more sustainable and eco-friendly world. "
    </p>
<button id="learn-more-button" onclick="toggleDescription()">Learn More</button>
    <!-- "Learn More" button to toggle extended description -->
    
</div>

<div>
    <?php include('issues.php');?>
</div>
       </div>
<div>
    <?php include('article.php');?>
</div>
   
    <div>
        <?php include('rating.php');?>
</div>

</div>
<footer>
       <p> &copy; 2023 EcoConnect. All rights reserved.</p>
    </footer>
</div>
</body>
 
  <script type="text/javascript" src="main.js"></script>
</html> 


<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {
  font-family: Arial, Helvetica, sans-serif;
}

.navbar {
  overflow: hidden;
  background-color: green;
/*    margin:auto;*/
    
    
    
}
.logo{
    height: 40px;
}
.navbar a {
  float: right;
  font-size: 16px;
  color: white;
  text-align: center;
  padding: 10px 16px;
  text-decoration: none;
}

.dropdown {
  float: right;
  overflow: hidden;
}

.dropdown .dropbtn {
  font-size: 16px;  
  border: none;
  outline: none;
  color: white;
  padding: 15px 16px;
  background-color: inherit;
  font-family: inherit;
  margin: 0;
  position:relative;
  
}

.navbar a:hover, .dropdown:hover .dropbtn {
  background-color: black;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  float: none;
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
  text-align: left;
}

.dropdown-content a:hover {
  background-color: #ddd;
}

.dropdown:hover .dropdown-content {
  display: block;
}
</style>





 