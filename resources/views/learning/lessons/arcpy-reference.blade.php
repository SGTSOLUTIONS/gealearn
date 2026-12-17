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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Open Python window in Pro</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Import arcpy &amp; set workspace</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Allow output overwrite if needed</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Run tool such as Buffer</div>
    </div>
</div>
<div class="gx-caption">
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