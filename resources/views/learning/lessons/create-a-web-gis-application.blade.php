<?php
// Topic 16.10: Create a Web GIS Application
$topic_16_10 = <<<'HTML'
<p>A web GIS application serves map layers and data from a server to a browser using HTML, CSS and JavaScript.</p>

<h3>Learning goals</h3>
<ul>
    <li>Set up the project folders</li>
    <li>Load a map and a data layer</li>
    <li>Connect the map to a server API</li>
</ul>

<h3>Visual Guide: A simple web map page</h3>
<img src="/images/Screenshot 2026-12-23 104633.png" alt="A simple web map page">

<h3>Building the application</h3>
<ol>
    <li>Create a project folder with <code>index.html</code>, <code>style.css</code> and <code>app.js</code>.</li>
    <li>Load Leaflet or OpenLayers CSS and JS in <code>index.html</code> and add <code>&lt;div id="map"&gt;</code>.</li>
    <li>Initialise the map, set the view and add a tile base layer.</li>
    <li>Create a server endpoint (for example <code>wards.php</code>) that returns GeoJSON from PostGIS.</li>
    <li>Use <code>fetch()</code> in JavaScript to load the GeoJSON and add it to the map.</li>
    <li>Add popups, a legend and basic controls, then test in the browser.</li>
</ol>

<h3>Front-end and back-end</h3>
<p>Keep the browser focused on display and the server focused on data.</p>
<ul>
    <li><strong>Front end:</strong> HTML structure, CSS layout and JavaScript map code.</li>
    <li><strong>Back end:</strong> PHP or Node endpoint that queries the spatial database and returns JSON.</li>
    <li><strong>API:</strong> Simple URLs such as <code>/api/wards</code> that the browser can call with fetch.</li>
</ul>

<h3>Testing and safety</h3>
<ul>
    <li><strong>Check the network tab:</strong> Confirm the request returns 200 and valid GeoJSON.</li>
    <li><strong>Server secrets:</strong> Keep database passwords on the server, never in browser code.</li>
    <li><strong>Input safety:</strong> Use prepared statements when the API takes user parameters.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Start with one endpoint and one layer, then add filters and popups.</p>
</div>
HTML;
echo $topic_16_10;
?>
