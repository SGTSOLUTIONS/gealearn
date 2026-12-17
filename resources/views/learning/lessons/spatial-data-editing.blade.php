<?php
// Topic 10.18: Spatial Data Editing
$topic_10_18 = <<<'HTML'
<p>Spatial editing lets users draw new features or change existing ones directly on the web map, and send those changes back to the server.</p>

<h3>Learning goals</h3>
<ul>
    <li>Draw and edit features</li>
    <li>Save edits to the server</li>
    <li>Keep edits safe</li>
</ul>



<h3>An edit cycle</h3>
<p>An edit has three parts: the user draws or changes a feature, the page turns it into GeoJSON, and the server stores the result.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Draw</div>
        <div class="gx-body">
            <p>The user changes the feature.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">ToGeoJSON</div>
        <div class="gx-body">
            <p>Turn it into data.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Save</div>
        <div class="gx-body">
            <p>Send it to the server.</p>
        </div>
    </div>
</div>
<h3>Drawing with Leaflet.draw</h3>
<p>The Leaflet.draw plugin adds a toolbar of drawing tools to the map, and fires an event with the new feature when the user finishes drawing.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">edit.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>const drawn = new L.FeatureGroup();
map.addLayer(drawn);
new L.Control.Draw({ edit: { featureGroup: drawn } }).addTo(map);
map.on(L.Draw.Event.CREATED, e =&gt; {
  const layer = e.layer;
  drawn.addLayer(layer);
  save(layer.toGeoJSON());
});</code></pre>
</div>
<h3>Safety and validation</h3>
<ul>
    <li>Never trust the browser: validate the geometry and properties on the server before storing them.</li>
    <li>Require login for editing and record who made each change.</li>
    <li>Keep an original copy so that a bad edit can be undone.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Test with the wrong shapes too: a line with one point, or a polygon that crosses itself.</p>
</div>
HTML;
echo $topic_10_18;
?>