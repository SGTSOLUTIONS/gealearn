<?php
// Topic 10.15: Displaying GeoJSON
$topic_10_15 = <<<'HTML'
<p>GeoJSON is the usual way to get your own data onto a web map, and libraries such as Leaflet can draw it with a few lines of code.</p>

<h3>Learning goals</h3>
<ul>
    <li>Load a GeoJSON file</li>
    <li>Draw it as a layer</li>
    <li>Bind popups to features</li>
</ul>



<h3>What the layer does</h3>
<p>L.geoJSON turns each feature into a shape on the map and gives you a hook to style or attach information to every feature.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">fetch</div>
        <div class="gx-body">
            <p>Downloads the file.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">L.geoJSON</div>
        <div class="gx-body">
            <p>Draws the features.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">onEachFeature</div>
        <div class="gx-body">
            <p>Adds popups and styles.</p>
        </div>
    </div>
</div>
<h3>Drawing GeoJSON</h3>
<p>This example fetches a GeoJSON file and adds it to the map as a vector layer, with a popup bound to the name property of each feature.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">geojson.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>fetch('data.geojson')
  .then(r =&gt; r.json())
  .then(data =&gt; {
    L.geoJSON(data, {
      onEachFeature: (f, layer) =&gt;
        layer.bindPopup(f.properties.name)
    }).addTo(map);
  });</code></pre>
</div>
<h3>Loading options</h3>
<ul>
    <li>Load from a URL with fetch, or embed the GeoJSON directly in the JavaScript file.</li>
    <li>Use onEachFeature to bind popups or events to individual features.</li>
    <li>Use the style option or a function to set the colour and weight of shapes.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Keep large GeoJSON files on the server and load them with fetch; avoid pasting them into the page.</p>
</div>
HTML;
echo $topic_10_15;
?>