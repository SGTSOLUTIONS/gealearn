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
<div style="background:#eef5fc; border:1px solid #cfe2f3; border-radius:6px; padding:18px 16px; text-align:center; margin:15px 0;">
    <div style="font-weight:bold; font-size:12px; color:#1b4f5c; margin-bottom:14px;">Three layers, one map</div>
    <div style="display:flex; justify-content:center; align-items:center; gap:18px; flex-wrap:wrap;">
        <!-- Left: 3 stacked layers -->
        <div style="display:flex; flex-direction:column; align-items:center; gap:6px;">
            <div style="width:150px; height:34px; background:#ffe599; border:2px solid #1b4f5c; transform:skewX(-28deg); display:flex; align-items:center; justify-content:center; font-size:10px; color:#1b4f5c;">
                <span style="transform:skewX(28deg);">Vector: selected parcel</span>
            </div>
            <div style="width:150px; height:34px; background:#d9ead3; border:2px solid #1b4f5c; transform:skewX(-28deg); display:flex; align-items:center; justify-content:center; font-size:10px; color:#1b4f5c;">
                <span style="transform:skewX(28deg);">WMS parcels (GeoServer)</span>
            </div>
            <div style="width:150px; height:34px; background:#e8e8e8; border:2px solid #1b4f5c; transform:skewX(-28deg); display:flex; align-items:center; justify-content:center; font-size:10px; color:#1b4f5c;">
                <span style="transform:skewX(28deg);">OSM tiles (base)</span>
            </div>
        </div>

        <!-- Arrow -->
        <div style="text-align:center; color:#d95f02; font-weight:bold; font-size:10px; line-height:1.2;">
            <div>draw</div>
            <div style="font-size:16px;">&rarr;</div>
        </div>

        <!-- Right: Browser Map -->
        <div style="text-align:center;">
            <div style="background:#fff; border:2px solid #1b4f5c; border-radius:4px; padding:6px; display:inline-block;">
                <div style="display:grid; grid-template-columns:repeat(3, 40px); grid-template-rows:repeat(2, 42px); gap:5px; background:#eef5fc; padding:4px;">
                    <div style="background:#d9d2e9; border:1.5px solid #1b4f5c;"></div>
                    <div style="background:#d9ead3; border:1.5px solid #1b4f5c;"></div>
                    <div style="background:#d9d2e9; border:1.5px solid #1b4f5c;"></div>
                    <div style="background:#d9ead3; border:1.5px solid #1b4f5c;"></div>
                    <div style="background:#ffe599; border:2px solid #d95f02; position:relative;">
                        <div style="position:absolute; top:-6px; right:-8px; background:#fff; border:1.5px solid #1b4f5c; border-radius:3px; padding:2px 4px; font-size:9px; font-weight:bold; color:#1b4f5c; white-space:nowrap;">
                            P101
                        </div>
                    </div>
                    <div style="background:#d9d2e9; border:1.5px solid #1b4f5c;"></div>
                </div>
            </div>
            <div style="font-size:10px; color:#555; margin-top:6px;">one map in the browser</div>
        </div>
    </div>
    <div style="font-size:10px; color:#d95f02; font-weight:bold; margin-top:14px;">tiles &middot; WMS &middot; vector</div>
</div>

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