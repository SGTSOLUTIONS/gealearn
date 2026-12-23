<?php
// Topic 16.12: Display GIS Layers Using OpenLayers
$topic_16_12 = <<<'HTML'
<p>OpenLayers can draw tile layers, GeoServer map services and vector features together in one map.</p>

<h3>Learning goals</h3>
<ul>
    <li>Stack three kinds of layer</li>
    <li>Load a WMS from GeoServer</li>
    <li>Show attributes on click</li>
</ul>

<h3>Visual Guide: Three layers, one map</h3>
<img src="/images/openlayer.jpeg" alt="gowsi" style="width:100%; height:auto; display:block;">


<h3>Stacking layers in OpenLayers</h3>
<ol>
    <li>Create the page with a map container and load the OpenLayers library.</li>
    <li>Add an OSM tile layer as the base map.</li>
    <li>Add the GeoServer layer as a WMS image layer using workspace.layer.</li>
    <li>Add a vector layer from the WFS or GeoJSON address for clicking and selecting.</li>
    <li>Set the view centre and zoom. OpenLayers uses EPSG:3857 by default.</li>
    <li>Add click handling to show the attributes of the selected feature.</li>
</ol>

<h3>Three layers, one map</h3>
<p>Each layer type has its own job in the map.</p>
<ul>
    <li>OSM tiles: The base map at the bottom.</li>
    <li>WMS layer: Parcels drawn as images by GeoServer.</li>
    <li>Vector layer: Features you can click and select.</li>
    <li>View: The centre, zoom and projection.</li>
</ul>

<h3>When a layer does not appear</h3>
<p>A short checklist solves most blank-map problems.</p>
<ul>
    <li>The layer name must be written as workspace.layer, exactly as in GeoServer.</li>
    <li>Remember coordinates are [longitude, latitude] and the default projection is EPSG:3857.</li>
</ul>

<h3>Choosing the right layer type</h3>
<ul>
    <li><strong>Image or features:</strong> A WMS layer is a picture, which is fast for many features. A vector layer lets users click each one.</li>
    <li><strong>Selecting features:</strong> Click handling can highlight a parcel and show its attributes. It needs vector data from WFS or GeoJSON.</li>
    <li><strong>Layer order:</strong> The vector layer sits on top of the WMS layer and the base map. Put clickable layers last in the stack.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> If the WMS layer does not appear, check the layer name, the CRS and the browser console.</p>
</div>
HTML;
echo $topic_16_12;
?>