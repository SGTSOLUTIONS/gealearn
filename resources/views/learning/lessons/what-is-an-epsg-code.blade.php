<?php
// CRS Topic 11: What is an EPSG Code?
$crs_11 = <<<'HTML'
<p>
    An EPSG code is a unique numeric identifier that specifies a complete coordinate reference system. Examples include EPSG:4326 (WGS 84), EPSG:32644 (UTM 44N), EPSG:32645 (UTM 45N), and EPSG:3857 (Web Mercator). GIS software stores full definitions behind the scenes in formats such as WKT (.prj/GeoPackage) and PROJ strings.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand EPSG identifiers</li>
    <li>Recognise WKT and PROJ text definitions</li>
</ul>

<h3>Visual Guide: EPSG Codes &amp; Behind-the-Scenes Definitions</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 EPSG:4326</div>
        <div class="gx-body">WGS 84 Geographic (degrees)</div>
    </div>
    <div class="gx-arrow">&harr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 EPSG:32644</div>
        <div class="gx-body">UTM 44N (m, 78&deg;E&ndash;84&deg;E)</div>
    </div>
    <div class="gx-arrow">&harr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 EPSG:32645</div>
        <div class="gx-body">UTM 45N (m, 84&deg;E&ndash;90&deg;E)</div>
    </div>
    <div class="gx-arrow">&harr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 EPSG:3857</div>
        <div class="gx-body">Web Mercator (m, web display)</div>
    </div>
</div>

<div class="gx-caption">
    &larr; One code replaces manual datum/projection setup &rarr; Stored as WKT (.prj / GeoPackage) or PROJ string &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">WKT in .prj / GeoPackage</div>
    <div class="gx-chip">+proj=utm +zone=44 +datum=WGS84 +units=m</div>
</div>

<h3>Common EPSG codes</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">CRS Name</th>
            <th style="padding:10px; text-align:left;">EPSG Code</th>
            <th style="padding:10px; text-align:left;">Coordinate System &amp; Units</th>
        </tr>
        <tr><td style="padding:10px;">WGS 84</td><td style="padding:10px;">EPSG:4326</td><td style="padding:10px;">Geographic (Latitude / Longitude in degrees)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">WGS 84 / UTM Zone 44N</td><td style="padding:10px;">EPSG:32644</td><td style="padding:10px;">Projected (Easting / Northing in metres, 78&deg;E&ndash;84&deg;E)</td></tr>
        <tr><td style="padding:10px;">WGS 84 / UTM Zone 45N</td><td style="padding:10px;">EPSG:32645</td><td style="padding:10px;">Projected (Easting / Northing in metres, 84&deg;E&ndash;90&deg;E)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">WGS 84 / Pseudo-Mercator</td><td style="padding:10px;">EPSG:3857</td><td style="padding:10px;">Projected Web Mercator (metres, web display only)</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use standard EPSG codes so every team member and GIS tool shares the exact CRS definition.</p>
</div>
HTML;

echo $crs_11;
?>