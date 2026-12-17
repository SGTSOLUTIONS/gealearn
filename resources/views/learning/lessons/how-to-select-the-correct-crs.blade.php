<?php
// CRS Topic 10: How to Select the Correct CRS
$crs_10 = <<<'HTML'
<p>
    Selecting the right CRS starts with identifying your project area, required coordinate type, and units. Use projected systems like local UTM for local distance/area work and equal-area systems for broad area comparisons. Keep geographic WGS 84 for exchange/GPS and reserve Web Mercator (EPSG:3857) for web tile display.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Follow the five-step CRS selection process</li>
    <li>Match common CRSs to project goals</li>
</ul>

<h3>Visual Guide: Five-Step CRS Selection</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Area Scope</div>
        <div class="gx-body">City, state, country, or global</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 GCS vs PCS</div>
        <div class="gx-body">Lat/lon degrees or projected grid</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Local CRS</div>
        <div class="gx-body">Local UTM zone or national grid</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Check Units</div>
        <div class="gx-body">Metres or feet for length/area</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Match Task</div>
        <div class="gx-body">Web display, buffers, or area</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Identify extent &amp; coordinate type &rarr; Pick region-fit CRS &rarr; Match units to analysis goal &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Surveys &amp; Roads &rarr; Local UTM</div>
    <div class="gx-chip">Wide Area &rarr; Albers Equal-Area</div>
    <div class="gx-chip">Web Basemaps &rarr; EPSG:3857 Only</div>
</div>

<h3>Recommended CRS by task</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Project Task</th>
            <th style="padding:10px; text-align:left;">Recommended CRS Choice</th>
            <th style="padding:10px; text-align:left;">Reason</th>
        </tr>
        <tr><td style="padding:10px;">GPS Collection &amp; Data Exchange</td><td style="padding:10px;">WGS 84 (EPSG:4326)</td><td style="padding:10px;">Universal global standard supported by all GIS software and GPS receivers</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Local Distance &amp; Engineering</td><td style="padding:10px;">Local UTM Zone (e.g., EPSG:32644)</td><td style="padding:10px;">Minimal scale distortion within a 6&deg; strip; coordinates in metres</td></tr>
        <tr><td style="padding:10px;">Regional Area Comparison</td><td style="padding:10px;">Albers Equal-Area Conic</td><td style="padding:10px;">Preserves true land area across wide regions</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Web Map Tiles (Display Only)</td><td style="padding:10px;">Web Mercator (EPSG:3857)</td><td style="padding:10px;">Standard tile pyramid for web basemaps; do not use for area or distance measurement</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> For local land surveys, road mapping, and property mapping, prefer a suitable projected CRS such as the local UTM zone when calculating distances and areas.</p>
</div>
HTML;

echo $crs_10;
?>