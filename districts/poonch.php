<!DOCTYPE html>
<html>
<head>
<title>Poonch Heritage Sites</title>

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

<h1>Poonch District Heritage Sites</h1>

<div class="container">
<div class="grid">

<!-- Poonch Fort -->
<div class="card">
<img src="../images/poonch-fort.jpg">
<h3>Poonch Fort</h3>
<p>Historic Mughal-era fort known for its grand architecture.</p>
</div>

<!-- Mughal Road -->
<div class="card">
<img src="../images/mughal-road.jpg">
<h3>Mughal Road</h3>
<p>Ancient route used by Mughal emperors connecting Kashmir with plains.</p>
</div>

<!-- Noori Chamb -->
<div class="card">
<img src="../images/noori-chamb.jpg">
<h3>Noori Chamb</h3>
<p>Beautiful waterfall associated with Mughal history.</p>
</div>

<!-- Loran Valley -->
<div class="card">
<img src="../images/loran-valley.jpg">
<h3>Loran Valley</h3>
<p>Scenic valley rich in natural beauty and heritage.</p>
</div>

</div>
</div>

</body>
</html>