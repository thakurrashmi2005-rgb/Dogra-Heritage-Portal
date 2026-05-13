<!DOCTYPE html>
<html>
<head>
<title>Kathua Heritage Sites</title>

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

.back-button {
    display: block;
    width:200px;
    margin:40px auto 60px;
    padding:12px 0;
    text-align:center;
    background-color:#8B0000;
    color:white;
    text-decoration:none;
    font-weight:bold;
    border-radius:8px;
    transition:0.3s;
}

.back-button:hover{
    background-color:#5a0000;
}
</style>

</head>

<body>

<h1>Kathua District Heritage Sites</h1>

<div class="container">
<div class="grid">

<!-- Mansa Devi Temple -->
<div class="card">
<img src="../images/mansa-devi.jpg" alt="Mansa Devi Temple">
<h3>Mansa Devi Temple</h3>
<p>An ancient and renowned temple located near Kathua town. It holds significant religious and cultural importance.</p>
</div>

<!-- Ramgarh Fort -->
<div class="card">
<img src="../images/ramgarh-fort.jpg" alt="Ramgarh Fort">
<h3>Ramgarh Fort</h3>
<p>A historic fort known for its architecture and valor. It is one of the prominent heritage sites of Kathua district.</p>
</div>

<!-- Baba Dhansar Temple -->
<div class="card">
<img src="../images/baba-dhansar.jpg" alt="Baba Dhansar Temple">
<h3>Baba Dhansar Temple</h3>
<p>A famous temple situated in Lakhanpur, dedicated to Baba Dhansar. It is a popular pilgrimage site for devotees.</p>
</div>

<!-- Shivkhori Cave -->
<div class="card">
<img src="../images/shivkhori.jpg" alt="Shivkhori Cave">
<h3>Shivkhori Cave</h3>
<p>A natural cave shrine dedicated to Lord Shiva. It is an important religious site in Kathua district.</p>
</div>

<!-- Amara Devi Temple -->
<div class="card">
<img src="../images/amara-devi.jpg" alt="Amara Devi Temple">
<h3>Amara Devi Temple</h3>
<p>An ancient temple located in Amara village. It is an essential part of the local cultural heritage.</p>
</div>

<!-- Raghunath Temple -->
<div class="card">
<img src="../images/raghunath-temple.jpg" alt="Raghunath Temple">
<h3>Raghunath Temple</h3>
<p>A historic temple located in Kathua town, known for its architectural significance and religious value.</p>
</div>

</div>
</div>

<a href="districts.html" class="back-button">⬅️ Back to Districts</a>

</body>
</html>