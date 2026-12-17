<?php
// Topic 15.2: ArcGIS Reference
$topic_15_2 = <<<'HTML'
<p>
    ArcGIS Pro is Esri's commercial desktop GIS, and its tasks match those of QGIS closely.
    It uses a ribbon interface and is deeply integrated with Esri's cloud platform, ArcGIS Online.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Compare QGIS and ArcGIS Pro tasks</li>
    <li>Know the ArcGIS file types</li>
    <li>Tell ArcGIS Online from Enterprise</li>
</ul>

<h3>Visual Guide: Moving a Task from QGIS to ArcGIS Pro</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Find the same tool by searching ribbon</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Add data from .gdb or shapefile</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Run tool from Analysis tab</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Build layout: Insert &gt; New Layout</div>
    </div>
</div>
<div class="gx-caption">
    Tool &rarr; Data &rarr; Analysis &rarr; Layout &rarr; Share
</div>

<h3>QGIS and ArcGIS Pro side by side</h3>
<ul>
    <li>Many everyday tasks use the same idea in both programs, and only the menu names differ: Buffer sits in the Vector menu in QGIS and the Analysis tab in ArcGIS Pro.</li>
    <li>Project files use <code>.qgz</code> versus <code>.aprx</code>; scripting uses PyQGIS versus ArcPy; and QGIS is free and open source while ArcGIS Pro is paid with an Esri account.</li>
</ul>

<h3>Geodatabases and ArcGIS platforms</h3>
<ul>
    <li><strong>File Geodatabase:</strong> A file geodatabase (<code>.gdb</code>) is the main way ArcGIS Pro stores data. ArcGIS Online hosts and shares maps in the cloud, while ArcGIS Enterprise runs on your own servers.</li>
    <li><strong>ModelBuilder:</strong> A visual way to chain geoprocessing tools into a repeatable workflow. It needs no programming.</li>
    <li><strong>Web layers and packages:</strong> Finished layers can be shared from the Share tab as web layers or as packages. Choose the form that your users can open.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Learn the concepts in QGIS once; they carry over to ArcGIS Pro almost one-to-one.</p>
</div>
HTML;

echo $topic_15_2;
?>