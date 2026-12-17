<?php
// Topic 15.7: PyQGIS Reference
$topic_15_7 = <<<'HTML'
<p>
    PyQGIS is the Python interface to QGIS, used in the Python Console, scripts and plugins to automate map work.
    PyQGIS is ordinary Python with the QGIS libraries. Skills from GeoPandas and Shapely carry over.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Open the Python Console</li>
    <li>Read layers and features</li>
    <li>Run a tool from code</li>
</ul>

<h3>Visual Guide: Automating a Task in QGIS</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Open Python Console</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Get the active layer</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Loop over features &amp; values</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Run Processing tool &amp; add result</div>
    </div>
</div>
<div class="gx-caption">
    Console &rarr; Layer &rarr; Features &rarr; Tool
</div>

<h3>Key PyQGIS items</h3>
<ul>
    <li><code>iface</code> represents the QGIS window (active layer, map canvas and messages).</li>
    <li><code>QgsProject</code> manages the current project and its layers.</li>
    <li><code>QgsVectorLayer</code> opens a vector file as a layer.</li>
    <li><code>processing.run</code> runs any Processing tool from code.</li>
</ul>

<h3>Scripts & Plugins</h3>
<ul>
    <li><strong>Algorithm help:</strong> Tool names and settings can be found with the algorithm help function, and any tool run in the Processing History can be copied directly as a Python command.</li>
    <li><strong>Saving scripts:</strong> Longer code should be saved as a script and run from the Processing Toolbox. This keeps it reusable.</li>
    <li><strong>Building plugins:</strong> A plugin adds your own button or panel to QGIS. It is useful when many people need the same tool.</li>
    <li><strong>Using the same Python:</strong> PyQGIS is ordinary Python with the QGIS libraries. Skills from GeoPandas and Shapely carry over.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Run a tool once from the Toolbox, then copy its Python command from the Processing History.</p>
</div>
HTML;

echo $topic_15_7;
?>