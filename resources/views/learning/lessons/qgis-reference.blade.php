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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Open Data Source Manager &amp; add layer</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Open attribute table to check data</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Style layer in Layer Styling panel</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Run tool from Processing Toolbox</div>
    </div>
</div>
<div class="gx-caption">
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