<!DOCTYPE html>
<html>
<head>
<title>Kishtwar Heritage Sites</title>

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

<h1>Kishtwar District Heritage Sites</h1>

<div class="container">
<div class="grid">

<!-- Machail Mata -->
<div class="card">
<img src="../images/machail-mata.jpg">
<h3>Machail Mata Temple</h3>
<p>Famous pilgrimage site dedicated to Goddess Durga, visited during Machail Yatra.</p>
</div>

<!-- Kishtwar National Park -->
<div class="card">
<img src="../images/kishtwar-park.jpg">
<h3>Kishtwar National Park</h3>
<p>Rich natural heritage site known for wildlife and scenic beauty.</p>
</div>

<!-- Sarthal Valley -->
<div class="card">
<img src="../images/sarthal-valley.jpg">
<h3>Sarthal Valley</h3>
<p>Beautiful valley surrounded by mountains and greenery.</p>
</div>

<!-- Chingam -->
<div class="card">
<img src="../images/chingam.jpg">
<h3>Chingam</h3>
<p>Popular tourist spot known for its lush green landscapes.</p>
</div>

<!-- Sinthan Top -->
<div class="card">
<img src="../images/sinthan-top.jpg">
<h3>Sinthan Top</h3>
<p>High altitude mountain pass offering breathtaking views.</p>
</div>

</div>
</div>

</body>
</html>