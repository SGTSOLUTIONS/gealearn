<?php
// Topic 13.15: Utility Mapping
$topic_13_15 = <<<'HTML'
<p>Utility mapping records the precise location of underground and above-ground infrastructure like water pipes, electricity lines, and fiber optics. Accurate utility GIS prevents damage during construction and helps manage repairs.</p>

<h3>Learning goals</h3>
<ul>
    <li>Map lines and points</li>
    <li>Store utility attributes</li>
    <li>Prevent accidental damage</li>
</ul>



<h3>Utility feature types</h3>
<p>Utilities are modeled using different geometry types depending on what they represent.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Lines</div>
        <div class="gx-body">
            <p>Pipes, cables, and wires.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Points</div>
        <div class="gx-body">
            <p>Valves, hydrants, and poles.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Attributes</div>
        <div class="gx-body">
            <p>Size, material, and depth.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Elevation</div>
        <div class="gx-body">
            <p>Z-values for gravity flow.</p>
        </div>
    </div>
</div>
<h3>Mapping a water line</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Set the correct CRS for the area
2. Draw the pipeline as a line feature
3. Place valve points along the line
4. Add attributes like diameter and depth
5. Publish the layer for field teams</code></pre>
</div>
<h3>Data for field safety</h3>
<p>Utility maps are critical for preventing accidents during excavation.</p>
<ul>
    <li>Record the depth of buried lines so construction crews know where to dig safely.</li>
    <li>Mark the exact location of shut-off valves and electrical boxes for emergencies.</li>
    <li>Keep the utility map updated whenever new infrastructure is installed.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Utility maps must be highly accurate; even a one-meter error can cause a dangerous gas or water line strike.</p>
</div>
HTML;
echo $topic_13_15;
?>