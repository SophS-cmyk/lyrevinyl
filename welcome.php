<link rel="stylesheet" href="styles.css">
<h1>lyrevinyl.com</h1>
<ul>
    <li><a href="index.html">Home</a></li>
    <li><a href="aboutme.html">About Us</a></li>
     <li><a href="formpage.html">Contact Us</a></li> <br>

Thank you <?php echo $_POST["firstname"] ." ". $_POST["lastname"]; ?><br>
Your email address: <?php echo $_POST["email"]; ?><br>
Your message: <?php echo $_POST["message"]; ?>