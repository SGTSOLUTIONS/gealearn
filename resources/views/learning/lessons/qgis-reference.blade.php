<?php
// Topic 15.1: QGIS Reference
$topic_15_1 = <<<'HTML'
<p>
    QGIS is a free, open-source desktop GIS used to view, edit, analyse and print maps.
    It provides a wide range of tools through its Processing Toolbox and supports integration with PostGIS and web services.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Find the main QGIS panels</li>
    <li>Use common shortcuts</li>
    <li>Know the file types QGIS saves</li>
</ul>

<h3>Visual Guide: Making a First Map</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Open Data Source Manager &amp; add layer</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Open attribute table to check data</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Style layer in Layer Styling panel</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Run tool from Processing Toolbox</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Data &rarr; Table &rarr; Style &rarr; Tool &rarr; Print
</div>

<h3>Everyday shortcuts</h3>
<ul>
    <li><code>Ctrl+L</code> opens the Data Source Manager to add files, databases and web services.</li>
    <li><code>F6</code> opens the attribute table to view and edit feature details.</li>
    <li><code>Ctrl+Alt+T</code> opens the Processing Toolbox to search hundreds of tools.</li>
    <li><code>Ctrl+P</code> opens a new print layout to design a map for printing.</li>
</ul>

<h3>Project files & Releases</h3>
<ul>
    <li><strong>Project files:</strong> A <code>.qgz</code> file stores the whole project, and a <code>.qml</code> file stores a layer style. The Python Console (<code>Ctrl+Alt+P</code>) lets you automate QGIS using PyQGIS.</li>
    <li><strong>Releases and Plugins:</strong> LTR (Long Term Release) is the stable version for regular work. Extra tools are added from Plugins > Manage and Install Plugins.</li>
    <li><strong>DB Manager and Browser panel:</strong> They connect QGIS to GeoPackage, PostGIS and web services. Use them to load data without leaving the project.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Press Ctrl+K to open the locator bar and search any menu command or tool by name.</p>
</div>
HTML;

echo $topic_15_1;
?>