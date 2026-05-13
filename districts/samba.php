<!DOCTYPE html>
<html>
<head>
<title>Samba Heritage Sites</title>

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

<h1>Samba District Heritage Sites</h1>

<div class="container">
<div class="grid">

<!-- Purmandal -->
<div class="card">
<img src="../images/purmandal.jpg">
<h3>Purmandal Temple</h3>
<p>Known as “Chhota Kashi”, an important religious site on the banks of Devika River.</p>
</div>

<!-- Utterbehni -->
<div class="card">
<img src="../images/utterbehni.jpg">
<h3>Utterbehni Temple</h3>
<p>Famous sacred place where three rivers meet, attracting devotees.</p>
</div>

<!-- Mansar Lake -->
<div class="card">
<img src="../images/mansar-lake.jpg">
<h3>Mansar Lake</h3>
<p>Beautiful lake with mythological importance and scenic surroundings.</p>
</div>

<!-- Surinsar Lake -->
<div class="card">
<img src="../images/surinsar-lake.jpg">
<h3>Surinsar Lake</h3>
<p>Historic lake associated with Mahabharata legends.</p>
</div>

</div>
</div>

</body>
</html>