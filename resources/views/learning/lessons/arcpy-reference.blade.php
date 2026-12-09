<?php
// Topic 15.8: ArcPy Reference
$topic_15_8 = <<<'HTML'
<p>
    ArcPy is the Python package of ArcGIS Pro. It runs geoprocessing tools, reads and edits data and automates maps.
    ArcPy needs ArcGIS Pro and a valid licence, and does not run on its own.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Know what ArcPy needs</li>
    <li>Set a workspace</li>
    <li>Run tools and read rows</li>
</ul>

<h3>Visual Guide: Running a Tool with ArcPy</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Open Python window in Pro</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Import arcpy &amp; set workspace</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Allow output overwrite if needed</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Run tool such as Buffer</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Open &rarr; Import &rarr; Overwrite &rarr; Run &rarr; Read
</div>

<h3>ArcPy building blocks</h3>
<ul>
    <li><code>arcpy.env</code> sets the workspace and overwrite settings.</li>
    <li><code>arcpy.analysis</code> provides Buffer, Clip and Intersect.</li>
    <li><code>arcpy.management</code> offers Project, Merge, GetCount and field tools.</li>
    <li><code>arcpy.da</code> cursors search, update and insert rows quickly.</li>
</ul>

<h3>Licensing & Mapping</h3>
<ul>
    <li><strong>Licensing:</strong> ArcPy needs ArcGIS Pro and a valid licence, and does not run on its own. Detailed messages from a failed tool can be read with the <code>GetMessages</code> function.</li>
    <li><strong>Mapping:</strong> <code>arcpy.mp</code> automates maps and layouts, such as producing the same map for every ward. It saves repeated manual work.</li>
    <li><strong>Where scripts run:</strong> Scripts can run in the Python window, in a notebook or as a script tool. A script tool gives other users a normal tool window.</li>
    <li><strong>Listing data:</strong> Functions such as <code>ListFeatureClasses</code> show what a workspace holds. They are useful for batch jobs over many datasets.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Run a tool from the Geoprocessing pane first, then copy it as a Python snippet from History.</p>
</div>
HTML;

echo $topic_15_8;
?>