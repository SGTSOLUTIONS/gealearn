<?php
// Topic 10.11: Leaflet Introduction
$topic_10_11 = <<<'HTML'
<p>Leaflet is a small, easy JavaScript library for interactive web maps.</p>

<h3>Learning goals</h3>
<ul>
    <li>Create a Leaflet map</li>
    <li>Add a base map, marker and popup</li>
    <li>Extend it with plugins</li>
</ul>



<h3>Why teams choose Leaflet</h3>
<p>Leaflet is lightweight and quick to learn, with the most common map features built in and a large collection of plugins for everything else.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Small and simple</div>
        <div style="padding:15px; text-align:center;">
            <p>Quick to learn.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Built in</div>
        <div style="padding:15px; text-align:center;">
            <p>Markers, popups, GeoJSON.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Plugins</div>
        <div style="padding:15px; text-align:center;">
            <p>Draw, cluster, heat maps.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Coordinates</div>
        <div style="padding:15px; text-align:center;">
            <p>[lat, lng] order.</p>
        </div>
    </div>
</div>
<h3>A basic Leaflet map</h3>
<p>Leaflet needs only a map object, a view and a tile layer to show a first map, and the attribution text credits the provider of the tiles.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">leaflet_map.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>const map = L.map('map').setView([13.08, 80.27], 11);
const base = 'https://tile.openstreetmap.org';
L.tileLayer(base + '/{z}/{x}/{y}.png', {
  attribution: '© OpenStreetMap contributors'
}).addTo(map);</code></pre>
</div>
<h3>Everyday Leaflet calls</h3>
<p>These calls cover most first maps: adding a marker to the map, showing a popup when the marker is clicked, and extending Leaflet with plugins.</p>

<div style="border-radius:8px; overflow:hidden; margin:15px 0; border:1px solid #ddd;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#4a4a4a; color:white;">
            <th style="padding:12px 15px; text-align:left; width:35%;">Task</th>
            <th style="padding:12px 15px; text-align:left;">Code</th>
        </tr>
        <tr style="border-bottom:1px solid #ddd;"><td style="padding:12px 15px; background:#f5f7f9; font-weight:bold;">Add a marker</td><td style="padding:12px 15px; background:#f5f7f9;"><code>L.marker([lat, lng]).addTo(map)</code></td></tr>
        <tr><td style="padding:12px 15px; background:#ffffff; font-weight:bold;">Show a popup</td><td style="padding:12px 15px; background:#ffffff;"><code>marker.bindPopup('text')</code></td></tr>
        <tr style="border-top:1px solid #ddd;"><td style="padding:12px 15px; background:#f5f7f9; font-weight:bold;">Extend</td><td style="padding:12px 15px; background:#f5f7f9;">Plugins such as Leaflet.draw, markercluster</td></tr>
    </table>
</div>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Leaflet takes [lat, lng]; every GeoJSON file uses [lon, lat].</p>
</div>
HTML;
echo $topic_10_11;
?>