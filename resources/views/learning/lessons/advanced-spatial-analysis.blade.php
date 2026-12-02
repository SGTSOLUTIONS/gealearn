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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 13px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Clean Data</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Valid geometry &amp; right CRS first</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Stats &amp; Surfaces</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Test patterns &amp; interpolate values</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Water &amp; Choices</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Model runoff, floods &amp; site ranking</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 3D &amp; Time</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Height (z), time series &amp; space-time</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Delivery</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Automate tasks, maps &amp; web GIS</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; What is here? &rarr; Why &amp; how much? &rarr; What next? &rarr; Test small area &amp; log settings &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">QGIS Native / GDAL / GRASS</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Plugins &amp; Python Libraries</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Record Every Parameter</div>
</div>

<h3>Method groups in this module</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Group</th>
            <th style="padding:10px; text-align:left;">Topics</th>
            <th style="padding:10px; text-align:left;">Focus</th>
        </tr>
        <tr><td style="padding:10px;">Statistics</td><td style="padding:10px;">7.2&ndash;7.3</td><td style="padding:10px;">Pattern tests &amp; semivariograms</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Interpolation</td><td style="padding:10px;">7.4&ndash;7.5</td><td style="padding:10px;">Continuous surfaces, IDW &amp; kriging</td></tr>
        <tr><td style="padding:10px;">Raster and hydrology</td><td style="padding:10px;">7.6&ndash;7.9</td><td style="padding:10px;">Raster chain, flow, watersheds &amp; flood risk</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Decision making</td><td style="padding:10px;">7.10&ndash;7.11</td><td style="padding:10px;">Suitability &amp; MCDA weights</td></tr>
        <tr><td style="padding:10px;">3D and time</td><td style="padding:10px;">7.12&ndash;7.16</td><td style="padding:10px;">2.5D/3D scenes, time series &amp; trajectories</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Delivery</td><td style="padding:10px;">7.17&ndash;7.22</td><td style="padding:10px;">Automation, cartography, web &amp; speed</td></tr>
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