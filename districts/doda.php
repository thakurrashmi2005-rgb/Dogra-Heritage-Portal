<!DOCTYPE html>
<html>
<head>
<title>Doda Heritage Sites</title>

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

<h1>Doda District Heritage Sites</h1>

<div class="container">
<div class="grid">

<!-- Bhaderwah Valley -->
<div class="card">
<img src="../images/bhaderwah.jpg">
<h3>Bhaderwah Valley</h3>
<p>Known as Mini Kashmir, famous for its natural beauty and landscapes.</p>
</div>

<!-- Gupt Ganga -->
<div class="card">
<img src="../images/gupt-ganga.jpg">
<h3>Gupt Ganga Temple</h3>
<p>Sacred temple dedicated to Lord Shiva in Doda region.</p>
</div>

<!-- Padri Pass -->
<div class="card">
<img src="../images/padri-pass.jpg">
<h3>Padri Pass</h3>
<p>Beautiful high altitude pass with scenic views.</p>
</div>

<!-- Kailash Kund -->
<div class="card">
<img src="../images/kailash-kund.jpg">
<h3>Kailash Kund</h3>
<p>Holy lake visited by pilgrims during annual yatra.</p>
</div>

</div>
</div>

</body>
</html>