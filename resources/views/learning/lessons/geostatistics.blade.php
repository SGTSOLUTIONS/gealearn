<?php
// Topic 7.3: Geostatistics
$topic_7_3 = <<<'HTML'
<p>
    Geostatistics describes how values of a continuous phenomenon (rainfall, soil, pollution) change with distance, using the semivariogram.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe a semivariogram</li>
    <li>Define nugget, sill and range</li>
    <li>Follow the geostatistics workflow</li>
    <li>Know how many samples are needed</li>
</ul>

<h3>Visual Guide: Semivariogram &amp; Kriging Workflow</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Explore Data</div>
        <div class="gx-body">Inspect values &amp; spread of samples</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Nugget</div>
        <div class="gx-body">Variance at tiny distance (noise)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Range &amp; Sill</div>
        <div class="gx-body">Range = reach; Sill = plateau</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Fit &amp; Krige</div>
        <div class="gx-body">Fit curve &amp; predict unsampled spots</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Check Errors</div>
        <div class="gx-body">Cross-validation error check</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Sample differences grow with distance &rarr; Plateau at sill &rarr; Model weights kriging &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Spherical / Exponential / Gaussian</div>
    <div class="gx-chip">Enough Well-Spread Samples</div>
    <div class="gx-chip">Rainfall, Soil &amp; Pollution</div>
</div>

<h3>Parts of a semivariogram</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Part</th>
            <th style="padding:10px; text-align:left;">Meaning</th>
        </tr>
        <tr><td style="padding:10px;">Nugget</td><td style="padding:10px;">Variance at tiny distance (noise).</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Sill</td><td style="padding:10px;">Plateau where values are unrelated.</td></tr>
        <tr><td style="padding:10px;">Range</td><td style="padding:10px;">Distance where the plateau is reached.</td></tr>
    </table>
</div>

<h3>Geostatistics workflow</h3>
<ul>
    <li>1 Explore the data &ndash; look at values and spread.</li>
    <li>2 Fit a variogram &ndash; choose a model curve (spherical, exponential or Gaussian) to supply kriging weights.</li>
    <li>3 Krige (predict) &ndash; estimate unsampled places.</li>
    <li>4 Check the errors &ndash; cross-validation using enough well-spread sample points.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Plot the variogram before kriging: it shows whether the data have spatial structure at all.</p>
</div>
HTML;

echo $topic_7_3;
?>