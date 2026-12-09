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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Open Python Console</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Get the active layer</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Loop over features &amp; values</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Run Processing tool &amp; add result</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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