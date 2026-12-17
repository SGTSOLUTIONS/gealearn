<?php
// Topic 7.5: Kriging and IDW
$topic_7_5 = <<<'HTML'
<p>
    IDW and kriging are the two most used interpolation methods. Both are weighted averages of nearby samples, but the weights differ.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Calculate an IDW estimate</li>
    <li>Explain the power setting</li>
    <li>Compare kriging with IDW</li>
    <li>Know the weaknesses of IDW</li>
</ul>

<h3>Visual Guide: IDW Weighting vs. Kriging</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Sample d=1</div>
        <div class="gx-body">Val 10 &rarr; w = 0.73 (strongest pull)</div>
    </div>
    <div class="gx-arrow">+</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Sample d=2</div>
        <div class="gx-body">Val 20 &rarr; w = 0.18 (power p = 2)</div>
    </div>
    <div class="gx-arrow">+</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Sample d=3</div>
        <div class="gx-body">Val 30 &rarr; w = 0.08 (1 / d&sup2;)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 IDW Est.</div>
        <div class="gx-body">0.73&times;10 + 0.18&times;20 + 0.08&times;30 = 13.5</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Kriging</div>
        <div class="gx-body">Variogram weights + error map</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Weight = (1/d&sup2;) / &Sigma;(1/d&sup2;) &rarr; Higher power = more local &rarr; Kriging adds variance map &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">IDW Bull's-Eye Risk</div>
    <div class="gx-chip">Bounded Within Min/Max</div>
    <div class="gx-chip">Kriging Handles Clustering</div>
</div>

<h3>IDW or kriging?</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Feature</th>
            <th style="padding:10px; text-align:left;">IDW</th>
            <th style="padding:10px; text-align:left;">Kriging</th>
        </tr>
        <tr><td style="padding:10px;">Weights from</td><td style="padding:10px;">Distance only</td><td style="padding:10px;">Distance + variogram</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Error map</td><td style="padding:10px;">No</td><td style="padding:10px;">Yes</td></tr>
        <tr><td style="padding:10px;">Extra step</td><td style="padding:10px;">None</td><td style="padding:10px;">Fit a variogram</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Best for</td><td style="padding:10px;">Quick results</td><td style="padding:10px;">Accuracy, clustered data</td></tr>
    </table>
</div>

<h3>Settings and weaknesses</h3>
<ul>
    <li>Power &ndash; a higher power gives nearby points more influence and a more local surface (2 is common).</li>
    <li>IDW weaknesses &ndash; bull's-eye patterns around points; it can never predict beyond the sample minimum and maximum.</li>
    <li>Kriging &ndash; weights come from a fitted variogram, so spatial structure is considered; it also gives a prediction-error (variance) map.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always inspect the surface: check it against sample values and look for bull's-eyes.</p>
</div>
HTML;

echo $topic_7_5;
?>