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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 IDW</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Nearer points have more influence</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Kriging</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Variogram weights + error estimate</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 TIN</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Triangles join points; linear inside</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Spline</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Smooth curve for gentle surfaces</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Nearest</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Closest sample value per cell</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Scattered sample points &rarr; Spatial estimation rule &rarr; Continuous surface output &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">QGIS Processing &rarr; Interpolation</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">IDW &amp; TIN Built-In</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Kriging via Extra Providers/Plugins</div>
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