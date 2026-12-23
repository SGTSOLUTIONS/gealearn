<?php
// Topic 16.13: Build a 3D Building Viewer
$topic_16_13 = <<<'HTML'
<p>A 3D viewer extrudes building footprints by their height to show a city in three dimensions.</p>

<h3>Learning goals</h3>
<ul>
    <li>Prepare a height field</li>
    <li>Export footprints as GeoJSON</li>
    <li>Extrude them in CesiumJS</li>
</ul>

<h3>Visual Guide: Extruding footprints into buildings</h3>
<img src="/images/3dview.png" alt="gowsi" style="width:100%; height:auto; display:block;">


<h3>Extruding buildings in 3D</h3>
<ol>
    <li>Prepare a footprint layer with a numeric height field (metres, or floors x 3).</li>
    <li>Check that geometries are valid and the CRS is EPSG:4326 for web use.</li>
    <li>Export the layer as GeoJSON.</li>
    <li>In CesiumJS, create a Viewer and load the GeoJSON as a data source.</li>
    <li>Set each polygon's extruded height from the height field and colour by use or height.</li>
    <li>Fly the camera to the data and tilt the view to check the result.</li>
</ol>

<h3>What a 3D viewer needs</h3>
<p>Flat shapes become buildings once they have a height.</p>
<ul>
    <li>Footprints: Building outlines as polygons.</li>
    <li>Height field: A number in metres for each building.</li>
    <li>GeoJSON: The format the viewer reads.</li>
    <li>Viewer: The CesiumJS globe that draws the buildings.</li>
</ul>

<h3>Fixing flat or missing buildings</h3>
<p>Most 3D problems trace back to the height data.</p>
<ul>
    <li>Colour the buildings by use or height to make the model easier to read.</li>
    <li>If floors are known but heights are not, about 3 metres per floor is a reasonable start.</li>
</ul>

<h3>Heights, tokens and performance</h3>
<ul>
    <li>Sources of height: Height can come from floor counts, drone surveys or LiDAR. Note which source you used.</li>
    <li>Order of work: Clean the footprint geometry and the height field first. Keep the token out of shared scripts.</li>
    <li>Performance: Thousands of buildings can slow the browser. Stream them as 3D Tiles for a large city.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Missing or zero heights give flat buildings: check the height field first.</p>
</div>
HTML;
echo $topic_16_13;
?>