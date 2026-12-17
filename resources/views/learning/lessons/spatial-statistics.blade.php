<?php
// Topic 7.2: Spatial Statistics
$topic_7_2 = <<<'HTML'
<p>
    Spatial statistics test whether a pattern in your data is real or could have happened by chance.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Read the nearest neighbour ratio</li>
    <li>Explain spatial autocorrelation and Moran's I</li>
    <li>Tell hot spot analysis from a heat map</li>
    <li>Name tools for spatial statistics</li>
</ul>

<h3>Visual Guide: Point Patterns &amp; Cluster Tests</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Clustered</div>
        <div class="gx-body">NN ratio below 1: points group together</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Random</div>
        <div class="gx-body">NN ratio about 1: no spatial pattern</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Dispersed</div>
        <div class="gx-body">NN ratio above 1: evenly spaced</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Moran's I</div>
        <div class="gx-body">Similar values cluster (+), 0 random, (&minus;) dispersed</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Hot Spot Gi*</div>
        <div class="gx-body">Significant high/low value clusters</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Observed / expected distance &rarr; Spatial autocorrelation &rarr; Statistical significance &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Heat Map = Concentration Only</div>
    <div class="gx-chip">QGIS: Nearest Neighbour &amp; Heatmap</div>
    <div class="gx-chip">Plugins / Python (PySAL) / ArcGIS Pro</div>
</div>

<h3>Three common tests</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Test</th>
            <th style="padding:10px; text-align:left;">Question it answers</th>
        </tr>
        <tr><td style="padding:10px;">Nearest neighbour</td><td style="padding:10px;">What is the pattern of the points?</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Moran's I</td><td style="padding:10px;">Do similar values cluster? Positive = cluster, near 0 = random, negative = dispersed</td></tr>
        <tr><td style="padding:10px;">Hot spot (Gi*)</td><td style="padding:10px;">Where are significant clusters of high (hot) or low (cold) values?</td></tr>
    </table>
</div>

<h3>Ratios, heat maps and tools</h3>
<ul>
    <li>The NN ratio is the observed mean distance divided by the expected distance.</li>
    <li>A heat map only shows concentration; hot spot analysis also tests significance.</li>
    <li>QGIS: Nearest Neighbour Analysis and Heatmap; Moran's I and Gi* through plugins or Python (PySAL).</li>
    <li>ArcGIS Pro has a Spatial Statistics toolbox.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> A pretty cluster on a map is not proof &mdash; test it with a statistic.</p>
</div>
HTML;

echo $topic_7_2;
?>