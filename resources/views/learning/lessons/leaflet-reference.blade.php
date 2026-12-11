<?php
// Topic 15.13: Leaflet Reference
$topic_15_13 = <<<'HTML'
<p>
    Leaflet is a lightweight, open-source JavaScript library for mobile-friendly interactive maps.
    It is simple to learn and perfect for 2D web maps that need to load quickly and run smoothly on any device.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Initialise a Leaflet map and set a view</li>
    <li>Add tile layers and markers</li>
    <li>Handle basic map events</li>
</ul>

<h3>Visual Guide: Building a Leaflet Map</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Include CSS &amp; JS files</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Create a div with an ID</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Initialise map &amp; setView</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Add tile layer &amp; markers</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Import &rarr; Container &rarr; Init &rarr; Layers
</div>

<h3>Core concepts</h3>
<ul>
    <li><strong>Map Object:</strong> The central API object created with <code>L.map('mapId')</code>. It manages layers, events, and controls.</li>
    <li><strong>TileLayer:</strong> Used to load and display tile layers on the map (e.g., OpenStreetMap, Mapbox). Added using <code>L.tileLayer(url).addTo(map)</code>.</li>
    <li><strong>Markers and Popups:</strong> <code>L.marker([lat, lng])</code> adds points, and <code>.bindPopup("text")</code> attaches an info window.</li>
    <li><strong>GeoJSON Layer:</strong> Leaflet can consume standard GeoJSON and render it instantly with styling options.</li>
</ul>

<h3>Events and Interactions</h3>
<ul>
    <li><strong>Event Listeners:</strong> Attach events like <code>map.on('click', function(e) {...})</code> to capture user interactions and coordinates.</li>
    <li><strong>Controls:</strong> Built-in controls for zoom (<code>L.control.zoom</code>) and scale (<code>L.control.scale</code>) can be added easily.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep your Leaflet map lightweight by clustering markers (using Leaflet.markercluster) when displaying thousands of points.</p>
</div>
HTML;

echo $topic_15_13;
?>