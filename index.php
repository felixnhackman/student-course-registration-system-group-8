<?php
session_start();

/* NAVIGATION LOGIC */
if (!isset($_SESSION['loggedin'])) {

    echo '<a href="login.php" style="color: var(--kstu-gold); text-decoration:none;font-weight:bold;">Login</a>';

} else {

    echo '<a href="dashboard.php" style="color: var(--kstu-gold); text-decoration:none;font-weight:bold;">Dashboard</a>';

}


/* MAIN CONTENT LOGIC */

if (!isset($_SESSION['loggedin'])) {

echo '

<section class="hero-section">

<div class="hero-content">

<h1>Welcome to KSTU</h1>
<h2>Student Course Registration Portal</h2>

<p>Kumasi Technical University</p>

<p>
Manage your courses, upload your passport photo,
and view your profile all in one place.
</p>

<a href="login.php" class="btn-hero">Student Login</a>

<div class="hero-features">

<div class="hero-feature">
<p>Course Registration</p>
</div>

<div class="hero-feature">
<p>Passport Upload</p>
</div>

<div class="hero-feature">
<p>View Profile</p>
</div>

</div>

</div>

</section>

';

} else {

$image = isset($_SESSION['image']) ? $_SESSION['image'] : "";
$name = htmlspecialchars($_SESSION['name']);
$email = htmlspecialchars($_SESSION['email']);

echo '

<section class="profile-hero-section">

<div class="profile-welcome-card">

<h2>Welcome Back!</h2>
<p>You are logged in to KSTU Student Portal</p>

<div class="profile-card" style="max-width:400px;margin:30px auto">

<div class="profile-header">
<h2>My Profile</h2>
</div>

<div class="profile-body">

<div class="profile-image-container">';

if(!empty($image)){
    echo '<img src="uploads/'.$image.'" alt="Profile Photo">';
}else{
    echo '<p style="font-size:40px;color:var(--kstu-navy)">Student</p>';
}

echo '

</div>

<div class="profile-row">
<span class="profile-label">Name:</span>
<span class="profile-value">'.$name.'</span>
</div>

<div class="profile-row">
<span class="profile-label">Email:</span>
<span class="profile-value">'.$email.'</span>
</div>

<div style="text-align:center;margin-top:20px">
<a href="dashboard.php" class="btn-submit" style="width:auto;padding:14px 40px;display:inline-block">
Go to Dashboard
</a>
</div>

</div>
</div>

</div>

</section>

';

}
?>