<?php
// Topic 7.4: Interpolation Methods
$topic_7_4 = <<<'HTML'
<p>
    Interpolation turns scattered sample points into a continuous surface by estimating values at unsampled places.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain interpolation</li>
    <li>Describe IDW, kriging, TIN, spline and nearest neighbour</li>
    <li>Choose a method for a purpose</li>
    <li>Find the tools in QGIS</li>
</ul>

<h3>Visual Guide: Sample Points to Continuous Surface</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 IDW</div>
        <div class="gx-body">Nearer points have more influence</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Kriging</div>
        <div class="gx-body">Variogram weights + error estimate</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 TIN</div>
        <div class="gx-body">Triangles join points; linear inside</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Spline</div>
        <div class="gx-body">Smooth curve for gentle surfaces</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Nearest</div>
        <div class="gx-body">Closest sample value per cell</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Scattered sample points &rarr; Spatial estimation rule &rarr; Continuous surface output &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">QGIS Processing &rarr; Interpolation</div>
    <div class="gx-chip">IDW &amp; TIN Built-In</div>
    <div class="gx-chip">Kriging via Extra Providers/Plugins</div>
</div>

<h3>Choosing a method</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Need</th>
            <th style="padding:10px; text-align:left;">Method</th>
        </tr>
        <tr><td style="padding:10px;">A quick result</td><td style="padding:10px;">IDW</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Accuracy and an error estimate</td><td style="padding:10px;">Kriging</td></tr>
        <tr><td style="padding:10px;">Elevation surfaces</td><td style="padding:10px;">TIN or spline</td></tr>
    </table>
</div>

<h3>Interpolation methods and tools</h3>
<ul>
    <li>IDW (Inverse Distance Weighting) &ndash; nearer points have more influence; spline fits a smooth curve (good for gently varying surfaces like elevation); nearest neighbour assigns the closest sample value.</li>
    <li>Kriging &ndash; weights from a variogram and estimates prediction error; TIN joins points into triangles with linear change inside each triangle.</li>
    <li>Tools &ndash; Processing Toolbox &rarr; Interpolation (IDW, TIN); kriging needs extra providers or plugins.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Pick the method by data and purpose: IDW for quick results, kriging for accuracy, TIN for elevation.</p>
</div>
HTML;

echo $topic_7_4;
?>