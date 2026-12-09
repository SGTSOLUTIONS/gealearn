<?php
// Topic 10.9: JSON and GeoJSON
$topic_10_9 = <<<'HTML'
<p>JSON is a simple text format for data; GeoJSON is JSON with a standard way to describe geometry.</p>

<h3>Learning goals</h3>
<ul>
    <li>Read a GeoJSON feature</li>
    <li>Remember the coordinate order</li>
    <li>Load GeoJSON in JavaScript</li>
</ul>



<h3>Parts of GeoJSON</h3>
<p>GeoJSON files nest a few standard objects, and the coordinate order inside them is always x first: longitude, then latitude.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">FeatureCollection</div>
        <div style="padding:15px; text-align:center;">
            <p>A list of features.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Feature</div>
        <div style="padding:15px; text-align:center;">
            <p>Geometry + properties.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">geometry</div>
        <div style="padding:15px; text-align:center;">
            <p>Point, LineString, Polygon.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">coordinates</div>
        <div style="padding:15px; text-align:center;">
            <p>[longitude, latitude].</p>
        </div>
    </div>
</div>
<h3>A GeoJSON feature</h3>
<p>A GeoJSON feature pairs a geometry (the shape of the place) with properties (its attributes); this example stores one school as a single point.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">school.geojson</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>{
  "type": "Feature",
  "geometry": {
    "type": "Point",
    "coordinates": [80.27, 13.08]
  },
  "properties": { "name": "School A" }
}</code></pre>
</div>

<h3>Using GeoJSON</h3>
<p>GeoJSON is the usual format for sending features to a web map, and JavaScript can read it with a single call once it has been downloaded.</p>
<ul>
    <li>The current standard uses WGS 84 (EPSG:4326).</li>
    <li>Read it with JSON.parse(text), or response.json() after fetch.</li>
    <li>Get GeoJSON from QGIS, ogr2ogr, GeoPandas or ST_AsGeoJSON in PostGIS.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Leaflet uses [lat, lng] but GeoJSON uses [lon, lat]: watch the order.</p>
</div>
HTML;
echo $topic_10_9;
?>