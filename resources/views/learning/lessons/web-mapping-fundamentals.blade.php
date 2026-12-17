<?php
// Topic 10.3: Web Mapping Fundamentals
$topic_10_3 = <<<'HTML'
<p>Web maps are built from small square image tiles or from vector data that the browser draws.</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain map tiles</li>
    <li>Read z, x and y</li>
    <li>Know the web CRS</li>
</ul>



<h3>Building blocks of a web map</h3>
<p>Most web maps combine a tile base map with a vector overlay of your own data, all shown in the Web Mercator projection.</p>

<!-- 2x2 Grid matching your 4-color image -->
<div class="gx-flow">
    
    <!-- Blue Card -->
    <div class="gx-card gx-c1">
        <div class="gx-head">Tiles</div>
        <div class="gx-body">
            <p style="margin:0;">Small images, cached for speed.</p>
        </div>
    </div>

    <!-- Green Card -->
    <div class="gx-card gx-c2">
        <div class="gx-head">Zoom levels</div>
        <div class="gx-body">
            <p style="margin:0;">0 (world) to about 20.</p>
        </div>
    </div>

    <!-- Purple Card -->
    <div class="gx-card gx-c3">
        <div class="gx-head">Web Mercator</div>
        <div class="gx-body">
            <p style="margin:0;">EPSG:3857, the web standard.</p>
        </div>
    </div>

    <!-- Orange Card -->
    <div class="gx-card gx-c4">
        <div class="gx-head">Raster / vector</div>
        <div class="gx-body">
            <p style="margin:0;">Images or drawn shapes.</p>
        </div>
    </div>

</div>
<h3>How tiles are addressed</h3>
<p>A tile is one small square image of the map, and a URL template with z, x and y tells the browser which tile to download.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">tiles.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>// z = zoom, x = column, y = row
/{z}/{x}/{y}.png

// zoom 0: one tile for the world
// each zoom level: 4x more tiles
// Web Mercator = EPSG:3857</code></pre>
</div>

<h3>Tiles, base maps and credit</h3>
<ul>
    <li>A base map is the background map that lies under your own layers, and every tile provider asks you to show its attribution text on the map.</li>
    <li>A tile is often 256 px; data usually arrives in EPSG:4326 and is shown in EPSG:3857.</li>
    <li>Raster tiles are images; vector tiles carry shapes that the browser styles.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Follow each tile provider's usage policy; heavy use of free servers can get you blocked.</p>
</div>
HTML;
echo $topic_10_3;
?>