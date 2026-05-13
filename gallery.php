<div class="gallery-grid">
    <?php
    $images = ["krimchi.jpg", "ramnagar_fort.jpg", "amar_mahal.jpg"];
    foreach($images as $img) {
        echo "<div class='tour-box' onclick='load360(\"assets/360/$img\")'>
                <p>View 360° Tour</p>
              </div>";
    }
    ?>
</div>
<div id="panorama-viewer" style="height: 500px;"></div>

<script>
function load360(imagePath) {
    pannellum.viewer('panorama-viewer', {
        "type": "equirectangular",
        "panorama": imagePath,
        "autoLoad": true
    });
}
</script>