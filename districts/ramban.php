<!DOCTYPE html>
<html>
<head>
<title>Rajouri Heritage Sites</title>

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

<h1>Rajouri District Heritage Sites</h1>

<div class="container">
<div class="grid">

<!-- Rajouri Fort -->
<div class="card">
<img src="../images/rajouri-fort.jpg">
<h3>Rajouri Fort</h3>
<p>Historic fort reflecting the region’s rich past and architecture.</p>
</div>

<!-- Dehra Ki Gali -->
<div class="card">
<img src="../images/dehra-ki-gali.jpg">
<h3>Dehra Ki Gali</h3>
<p>Scenic mountain pass known for its natural beauty.</p>
</div>

<!-- Thanamandi -->
<div class="card">
<img src="../images/thanamandi.jpg">
<h3>Thanamandi</h3>
<p>Historic town connected with Mughal Road and cultural heritage.</p>
</div>

<!-- Manma Mata Temple -->
<div class="card">
<img src="../images/manma-mata.jpg">
<h3>Manma Mata Temple</h3>
<p>Famous temple located on a hilltop attracting many devotees.</p>
</div>

</div>
</div>

</body>
</html>