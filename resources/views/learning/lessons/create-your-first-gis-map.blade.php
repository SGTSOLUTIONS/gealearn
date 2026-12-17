<?php
// Topic 16.1: Create Your First GIS Map
$topic_16_1 = <<<'HTML'
<p>Build a simple map in QGIS: add a base map and one data layer, style it, and save the project. This introduces the basic workflow of layering, styling, and saving a complete GIS project.</p>

<h3>Learning goals</h3>
<ul>
    <li>Start a new QGIS project</li>
    <li>Add a base map and a data layer</li>
    <li>Style and save the map</li>
</ul>

<h3>Visual Guide: A first map in QGIS</h3>
<div style="background:#eef5fc; border:1px solid #cfe2f3; border-radius:6px; padding:16px; text-align:center; margin:15px 0;">
    <div style="font-weight:bold; font-size:12px; color:#282A35; margin-bottom:10px;">A first map in QGIS</div>
    <div style="background:#fff; border:2px solid #1b4f5c; border-radius:6px; max-width:460px; margin:0 auto; overflow:hidden; text-align:left;">
        <div style="background:#1b4f5c; color:#fff; padding:6px 10px; font-size:11px; text-align:center; font-weight:bold;">QGIS - first_map.qgz</div>
        <div style="background:#f4f7f9; padding:4px 10px; font-size:10px; color:#333; border-bottom:1px solid #ddd;">Project &nbsp; Layer &nbsp; Vector &nbsp; Raster &nbsp; Processing</div>
        <div style="display:flex; font-size:10px;">
            <div style="width:32%; background:#e8f1f5; padding:8px; border-right:1px solid #ccc;">
                <div style="font-weight:bold; color:#1b4f5c; margin-bottom:6px;">Layers</div>
                <div style="margin-bottom:5px;"><span style="color:#04AA6D;">&#9745;</span> <span style="display:inline-block; width:8px; height:8px; background:#f4a582; border:1px solid #333;"></span> Wards</div>
                <div style="margin-bottom:5px;"><span style="color:#04AA6D;">&#9745;</span> Roads</div>
                <div><span style="color:#04AA6D;">&#9745;</span> OSM basemap</div>
            </div>
            <div style="width:68%; padding:8px; background:#f9f9f9; position:relative;">
                <div style="display:flex; gap:4px; height:90px;">
                    <div style="flex:1; background:#e6efe9; border:1px solid #ccc; position:relative;">
                        <div style="position:absolute; top:10px; left:10px; width:60%; height:55%; background:#f4a582; border:2px solid #d95f02;"></div>
                    </div>
                    <div style="flex:1; background:#e6efe9; border:1px solid #ccc;">
                        <div style="margin:12px; height:55%; background:#d9d2e9; border:2px solid #674ea7;"></div>
                    </div>
                </div>
                <div style="display:flex; gap:4px; height:55px; margin-top:4px;">
                    <div style="flex:1; background:#e6efe9; border:1px solid #ccc;">
                        <div style="margin:8px; height:60%; background:#b6d7a8; border:2px solid #38761d;"></div>
                    </div>
                    <div style="flex:1; background:#e6efe9; border:1px solid #ccc; position:relative;">
                        <div style="position:absolute; bottom:6px; right:6px; font-size:9px; background:#fff; padding:1px 4px; border:1px solid #333;">0 &nbsp; 1 km</div>
                    </div>
                </div>
            </div>
        </div>
        <div style="background:#d9e2e8; padding:4px 10px; font-size:9px; display:flex; justify-content:space-between; color:#333;">
            <span>Scale 1:50000</span>
            <span>EPSG:4326</span>
        </div>
    </div>
    <div style="font-size:11px; color:#d9534f; margin-top:10px;">base map + data layer + saved project</div>
</div>

<h3>Building the map</h3>
<ol>
    <li>Open QGIS and start a new project with Project &gt; New (Ctrl+N).</li>
    <li>Add a base map: in the Browser panel expand XYZ Tiles and double-click OpenStreetMap.</li>
    <li>Add your data with Layer &gt; Add Layer &gt; Add Vector Layer, for example a ward shapefile.</li>
    <li>Open Layer Styling (F7) and choose a fill colour, transparency and outline.</li>
    <li>Check the project CRS in the bottom-right corner (EPSG:4326 or a local projected CRS).</li>
    <li>Save with Project &gt; Save (Ctrl+S) in a clean project folder.</li>
</ol>

<h3>Parts of a first map</h3>
<p>A first map is built from just a few ordinary pieces.</p>
<ul>
    <li>Base map: OpenStreetMap tiles under your data.</li>
    <li>Data layer: Your own wards, roads or parcels.</li>
    <li>Style: Colour, transparency and outline.</li>
    <li>Project file: A .qgz file that saves the whole map.</li>
</ul>

<h3>Settings to check before saving</h3>
<p>Two small checks make a project easier to reopen and share.</p>
<ul>
    <li>The project CRS is shown in the bottom-right corner, for example EPSG:4326 or a local projected CRS.</li>
    <li>Use a short, clear layer name such as Wards or Roads so the legend is easy to read.</li>
</ul>

<h3>Base maps, scale and layers</h3>
<ul>
    <li><strong>XYZ Tiles:</strong> These are online background maps such as OpenStreetMap. They need an internet connection and show attribution.</li>
    <li><strong>Scale and scale bar:</strong> The scale in the status bar tells you how much of the ground the map shows. A scale bar helps readers judge distances.</li>
    <li><strong>Layer order:</strong> Layers higher in the list are drawn on top. Keep the base map at the bottom so your data stays visible.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Save the project in the same folder as your data so the links keep working.</p>
</div>
HTML;
echo $topic_16_1;
?>