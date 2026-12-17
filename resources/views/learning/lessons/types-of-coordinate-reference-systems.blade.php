<?php
// CRS Topic 3: Types of Coordinate Reference Systems
$crs_3 = <<<'HTML'
<p>
    GIS uses two primary CRS types: Geographic (GCS) and Projected (PCS). A GCS locates points on the curved Earth using latitude and longitude in degrees. A PCS projects the Earth onto a flat grid using Easting and Northing in metres.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe a GCS and a PCS</li>
    <li>Give a real-world example of each</li>
</ul>

<h3>Visual Guide: GCS vs. PCS</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 GCS Latitude</div>
        <div class="gx-body">North/south of Equator (13.0827&deg;)</div>
    </div>
    <div class="gx-arrow">+</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 GCS Longitude</div>
        <div class="gx-body">East/west of Prime Meridian (80.2707&deg;)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 PCS Easting (X)</div>
        <div class="gx-body">Flat east distance in m (620000 m)</div>
    </div>
    <div class="gx-arrow">+</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 PCS Northing (Y)</div>
        <div class="gx-body">Flat north distance in m (1445000 m)</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Angular degrees on Earth &rarr; Project to flat 2D plane &rarr; Linear metres for local parcels &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">WGS 84 &ndash; EPSG:4326</div>
    <div class="gx-chip">Chennai: 13.0827&deg;, 80.2707&deg;</div>
    <div class="gx-chip">WGS 84 / UTM Zone 44N &ndash; EPSG:32644</div>
</div>

<h3>Examples &amp; details</h3>
<ul>
    <li><strong>GCS example:</strong> Latitude 13.0827&deg; and Longitude 80.2707&deg; locate a spot in Chennai, India under WGS 84 (EPSG:4326).</li>
    <li><strong>PCS example:</strong> A land parcel with Easting 620000 m and Northing 1445000 m in a projected system such as WGS 84 / UTM Zone 44N (EPSG:32644).</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Match the coordinate system type to whether you are locating points globally in degrees or measuring flat features in metres.</p>
</div>
HTML;

echo $crs_3;
?>