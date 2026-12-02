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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Clustered</div>
        <div style="padding: 6px; background: #fff; flex: 1;">NN ratio below 1: points group together</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&harr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Random</div>
        <div style="padding: 6px; background: #fff; flex: 1;">NN ratio about 1: no spatial pattern</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&harr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Dispersed</div>
        <div style="padding: 6px; background: #fff; flex: 1;">NN ratio above 1: evenly spaced</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Moran's I</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Similar values cluster (+), 0 random, (&minus;) dispersed</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Hot Spot Gi*</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Significant high/low value clusters</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Observed / expected distance &rarr; Spatial autocorrelation &rarr; Statistical significance &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Heat Map = Concentration Only</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">QGIS: Nearest Neighbour &amp; Heatmap</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Plugins / Python (PySAL) / ArcGIS Pro</div>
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