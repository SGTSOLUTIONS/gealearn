<?php
// Topic 19.6: Geoprocessing Tools Reference
$topic_19_6 = <<<'HTML'
<p>
    The geoprocessing tools used most often, grouped by what they do.
    Name the question first (what is inside, near, or common to both?), then choose the tool.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Group tools by what they do</li>
    <li>Tell the four overlay tools apart</li>
    <li>Pick a tool by naming the question first</li>
</ul>

<h3>Visual Guide: Choosing a Geoprocessing Tool</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Write question in one line</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Pick group: extract, overlay, prox.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check same CRS &amp; valid geom</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Run tool to new output layer</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Question &rarr; Group &rarr; Check &rarr; Run &rarr; Verify
</div>

<h3>Tool groups</h3>
<ul>
    <li><strong>Extract:</strong> Clip, Select by Location, Extract by Attribute.</li>
    <li><strong>Overlay:</strong> Intersection, Union, Difference, Symmetrical Difference.</li>
    <li><strong>Proximity:</strong> Buffer, Nearest Neighbour, Distance Matrix, Service Area.</li>
    <li><strong>Generalise:</strong> Dissolve, Merge, Simplify, Aggregate.</li>
</ul>

<h3>Overlay operations in plain words</h3>
<ul>
    <li><strong>Intersection:</strong> Keeps A and B.</li>
    <li><strong>Union:</strong> Keeps A or B.</li>
    <li><strong>Difference:</strong> Keeps A but not B.</li>
    <li><strong>Symmetrical Difference:</strong> Keeps A or B, but not both.</li>
</ul>

<h3>Management and raster tools</h3>
<ul>
    <li><strong>Management:</strong> Reproject, Fix Geometries, Join Attributes by Location and Add Field.</li>
    <li><strong>Raster:</strong> Raster Calculator, Reclassify, Zonal Statistics, Slope and Aspect.</li>
    <li><strong>Order of work:</strong> Fix geometries and reproject first, then analyse.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Name the question first (what is inside, near, or common to both?), then choose the tool.</p>
</div>
HTML;

echo $topic_19_6;
?>