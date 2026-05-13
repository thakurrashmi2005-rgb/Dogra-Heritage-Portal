<!DOCTYPE html>
<html>
<head>
<title>Ramban Heritage Sites</title>

<link rel="stylesheet" href="../css/style.css">

<style>
.container{
width:85%;
margin:auto;
}

h1{
text-align:center;
color:#8B0000;
margin-top:20px;
}

/* Back Button */
.back{
margin:20px;
}

.back a{
text-decoration:none;
background:#8B0000;
color:white;
padding:10px 20px;
border-radius:5px;
font-weight:bold;
}

.back a:hover{
background:#a52a2a;
}

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
margin-top:30px;
}

.card{
background:white;
border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
overflow:hidden;
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

.card img{
width:100%;
height:180px;
object-fit:cover;
}

.card h3{
padding:10px;
color:#8B0000;
}

.card p{
padding:0 10px 15px;
font-size:14px;
color:#333;
}
</style>

</head>

<body>

<!-- Back Button -->
<div class="back">
<a href="../districts.php">⬅ Back to Districts</a>
</div>

<h1>Ramban District Heritage Sites</h1>

<div class="container">
<div class="grid">

<!-- Shiv Khori -->
<div class="card">
<img src="../images/shiv-khori.jpg">
<h3>Shiv Khori Cave</h3>
<p>Famous cave shrine dedicated to Lord Shiva, visited by thousands of pilgrims.</p>
</div>

<!-- Sanasar -->
<div class="card">
<img src="../images/sanasar.jpg">
<h3>Sanasar</h3>
<p>Beautiful hill station known for scenic views and adventure activities.</p>
</div>

<!-- Patnitop -->
<div class="card">
<img src="../images/patnitop.jpg">
<h3>Patnitop</h3>
<p>Popular tourist destination with lush green meadows and cool climate.</p>
</div>

<!-- Chenab River View -->
<div class="card">
<img src="../images/chenab.jpg">
<h3>Chenab River</h3>
<p>Majestic river flowing through Ramban adding natural beauty to the region.</p>
</div>

</div>
</div>

</body>
</html>