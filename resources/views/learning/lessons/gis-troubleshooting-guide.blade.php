<?php
// Topic 19.12: GIS Troubleshooting Guide
$topic_19_12 = <<<'HTML'
<p>
    A fixed order of checks that finds most GIS problems quickly.
    A calm, systematic method resolves issues faster than guessing: stop at the first check that fixes the problem.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Follow the six checks in order</li>
    <li>Stop at the first check that fixes the problem</li>
    <li>Read error messages properly</li>
</ul>

<h3>Visual Guide: The Six Checks in Order</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Data</div>
        <div class="gx-body">Opens? Count &amp; fields right?</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 CRS</div>
        <div class="gx-body">Layers &amp; project match CRS?</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Geometry</div>
        <div class="gx-body">Valid, non-empty, right type?</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Settings</div>
        <div class="gx-body">Inputs, selection, units, path</div>
    </div>
</div>
<div class="gx-caption">
    Data &rarr; CRS &rarr; Geometry &rarr; Settings &rarr; Env &rarr; Messages
</div>

<h3>What each check covers</h3>
<ul>
    <li><strong>Data and CRS:</strong> Does the file open cleanly and do all layers align?</li>
    <li><strong>Geometry:</strong> Are features valid, non-empty and of the expected type?</li>
    <li><strong>Tool settings:</strong> Verify inputs, selected-only flags, units and output location.</li>
    <li><strong>Environment and messages:</strong> Inspect software version, memory, file permissions and full error logs.</li>
</ul>

<h3>Working through a problem</h3>
<p>
    Change one thing at a time while testing after each change.
</p>

<h3>Getting help</h3>
<ul>
    <li><strong>Exact message:</strong> Search the full error text, since small words often point to the cause.</li>
    <li><strong>Small example:</strong> Try the same step on a tiny dataset to see whether the data or the tool is at fault.</li>
    <li><strong>Version:</strong> Note your QGIS or library version when you ask others for help.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Change one thing at a time, and test after each change.</p>
</div>
HTML;

echo $topic_19_12;
?>