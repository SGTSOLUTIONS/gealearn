<?php
// Topic 7.1: Advanced Spatial Analysis
$topic_7_1 = <<<'HTML'
<p>
    Advanced analysis goes beyond selecting and measuring: it tests patterns, predicts values, models processes and supports decisions.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain what advanced analysis adds</li>
    <li>Name the method groups of this module</li>
    <li>Prepare data for advanced analysis</li>
    <li>Check results properly</li>
</ul>

<h3>Visual Guide: From Description to Decision</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Clean Data</div>
        <div class="gx-body">Valid geometry &amp; right CRS first</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Stats &amp; Surfaces</div>
        <div class="gx-body">Test patterns &amp; interpolate values</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Water &amp; Choices</div>
        <div class="gx-body">Model runoff, floods &amp; site ranking</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 3D &amp; Time</div>
        <div class="gx-body">Height (z), time series &amp; space-time</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Delivery</div>
        <div class="gx-body">Automate tasks, maps &amp; web GIS</div>
    </div>
</div>

<div class="gx-caption">
    &larr; What is here? &rarr; Why &amp; how much? &rarr; What next? &rarr; Test small area &amp; log settings &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">QGIS Native / GDAL / GRASS</div>
    <div class="gx-chip">Plugins &amp; Python Libraries</div>
    <div class="gx-chip">Record Every Parameter</div>
</div>

<h3>Method groups in this module</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Group</th>
            <th style="padding:10px; text-align:left;">Topics</th>
            <th style="padding:10px; text-align:left;">Focus</th>
        </tr>
        <tr><td style="padding:10px;">Statistics</td><td style="padding:10px;">8.2&ndash;8.3</td><td style="padding:10px;">Pattern tests &amp; semivariograms</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Interpolation</td><td style="padding:10px;">8.4&ndash;8.5</td><td style="padding:10px;">Continuous surfaces, IDW &amp; kriging</td></tr>
        <tr><td style="padding:10px;">Raster and hydrology</td><td style="padding:10px;">8.6&ndash;8.9</td><td style="padding:10px;">Raster chain, flow, watersheds &amp; flood risk</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Decision making</td><td style="padding:10px;">8.10&ndash;8.11</td><td style="padding:10px;">Suitability &amp; MCDA weights</td></tr>
        <tr><td style="padding:10px;">3D and time</td><td style="padding:10px;">8.12&ndash;8.16</td><td style="padding:10px;">2.5D/3D scenes, time series &amp; trajectories</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Delivery</td><td style="padding:10px;">8.17&ndash;8.22</td><td style="padding:10px;">Automation, cartography, web &amp; speed</td></tr>
    </table>
</div>

<h3>Working carefully</h3>
<ul>
    <li>Data &ndash; clean, valid and in a correct CRS (Module 4); results are only as good as the input.</li>
    <li>Tools &ndash; QGIS Processing providers (native, GDAL, GRASS), plugins and Python libraries.</li>
    <li>Checking &ndash; test on a small area first, compare with known facts and record every parameter used.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Choose the method by the question you need answered, not by the tool you already know.</p>
</div>
HTML;

echo $topic_7_1;
?>