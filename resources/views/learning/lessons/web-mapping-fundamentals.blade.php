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
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:15px; margin:20px 0;">
    
    <!-- Blue Card -->
    <div style="border:1px solid #245b83; border-radius:4px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:8px 12px; font-weight:bold; text-align:center; font-size:14px;">Tiles</div>
        <div style="padding:12px; text-align:left; font-size:14px; color:#333;">
            <p style="margin:0;">Small images, cached for speed.</p>
        </div>
    </div>

    <!-- Green Card -->
    <div style="border:1px solid #198754; border-radius:4px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:8px 12px; font-weight:bold; text-align:center; font-size:14px;">Zoom levels</div>
        <div style="padding:12px; text-align:left; font-size:14px; color:#333;">
            <p style="margin:0;">0 (world) to about 20.</p>
        </div>
    </div>

    <!-- Purple Card -->
    <div style="border:1px solid #7c3aed; border-radius:4px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:8px 12px; font-weight:bold; text-align:center; font-size:14px;">Web Mercator</div>
        <div style="padding:12px; text-align:left; font-size:14px; color:#333;">
            <p style="margin:0;">EPSG:3857, the web standard.</p>
        </div>
    </div>

    <!-- Orange Card -->
    <div style="border:1px solid #ea580c; border-radius:4px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#ea580c; color:white; padding:8px 12px; font-weight:bold; text-align:center; font-size:14px;">Raster / vector</div>
        <div style="padding:12px; text-align:left; font-size:14px; color:#333;">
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