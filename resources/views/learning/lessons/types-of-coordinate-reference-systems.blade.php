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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 GCS Latitude</div>
        <div style="padding: 6px; background: #fff; flex: 1;">North/south of Equator (13.0827&deg;)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 GCS Longitude</div>
        <div style="padding: 6px; background: #fff; flex: 1;">East/west of Prime Meridian (80.2707&deg;)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 PCS Easting (X)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Flat east distance in m (620000 m)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 PCS Northing (Y)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Flat north distance in m (1445000 m)</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Angular degrees on Earth &rarr; Project to flat 2D plane &rarr; Linear metres for local parcels &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">WGS 84 &ndash; EPSG:4326</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Chennai: 13.0827&deg;, 80.2707&deg;</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">WGS 84 / UTM Zone 44N &ndash; EPSG:32644</div>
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