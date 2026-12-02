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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Explore Data</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Inspect values &amp; spread of samples</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Nugget</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Variance at tiny distance (noise)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Range &amp; Sill</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Range = reach; Sill = plateau</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Fit &amp; Krige</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Fit curve &amp; predict unsampled spots</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Check Errors</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Cross-validation error check</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Sample differences grow with distance &rarr; Plateau at sill &rarr; Model weights kriging &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Spherical / Exponential / Gaussian</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Enough Well-Spread Samples</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Rainfall, Soil &amp; Pollution</div>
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