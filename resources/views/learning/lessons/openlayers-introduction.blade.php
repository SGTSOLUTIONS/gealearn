<?php
// Topic 10.10: OpenLayers Introduction
$topic_10_10 = <<<'HTML'
<p>OpenLayers is a full-featured JavaScript map library with strong support for projections and map services.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name Map, View, Layer and Source</li>
    <li>Set the map centre</li>
    <li>Choose OpenLayers or Leaflet</li>
</ul>

<h3>A basic OpenLayers map</h3>
<p>This code creates a map with an OpenStreetMap tile layer and a view centred on a longitude and latitude converted to the map projection.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">ol_map.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>const map = new ol.Map({
  target: 'map',
  layers: [new ol.layer.Tile({
    source: new ol.source.OSM() }),
  view: new ol.View({
    center: ol.proj.fromLonLat([80.27, 13.08]),
    zoom: 11 })
});</code></pre>
</div>

<h3>Four OpenLayers ideas</h3>
<p>Every OpenLayers map is built from the same four objects, and a layer always needs a source that supplies the data that the layer draws on the map.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Map</div>
        <div style="padding:15px; text-align:center;">
            <p>The container object.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">View</div>
        <div style="padding:15px; text-align:center;">
            <p>Centre, zoom, projection.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Layer</div>
        <div style="padding:15px; text-align:center;">
            <p>Tile, Vector, Image.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Source</div>
        <div style="padding:15px; text-align:center;">
            <p>OSM, GeoJSON, WMS, WMTS.</p>
        </div>
    </div>
</div>

<h3>Strengths and choice</h3>
<p>OpenLayers is the more powerful library, while Leaflet is simpler to learn, so the right choice depends on the size and needs of your project.</p>
<ul>
    <li>It is strong at projections, WMS / WFS / WMTS services and editing tools.</li>
    <li>Add GeoJSON with a Vector layer and a VectorSource that uses the GeoJSON format; convert coordinates with ol.proj.fromLonLat.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> OpenLayers works in lon/lat order and in the view's projection: convert with fromLonLat.</p>
</div>
HTML;
echo $topic_10_10;
?>