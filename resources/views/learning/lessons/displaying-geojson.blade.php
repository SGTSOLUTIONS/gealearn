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

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">fetch</div>
        <div style="padding:15px; text-align:center;">
            <p>Downloads the file.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">L.geoJSON</div>
        <div style="padding:15px; text-align:center;">
            <p>Draws the features.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">onEachFeature</div>
        <div style="padding:15px; text-align:center;">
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