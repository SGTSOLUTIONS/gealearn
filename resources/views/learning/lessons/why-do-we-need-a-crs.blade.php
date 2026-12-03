<?php
// CRS Topic 2: Why Do We Need a CRS?
$crs_2 = <<<'HTML'
<p>
    A CRS bridges the curved Earth and flat maps so spatial data displays in its true position. It keeps multi-source layers aligned and supports accurate distance, area, and overlay analysis. Without compatible CRSs, roads, buildings, and boundaries can shift or fail to match.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain why maps need a CRS</li>
    <li>List the six uses of a CRS</li>
    <li>Describe how layers line up</li>
</ul>

<h3>Visual Guide: Why Every Map Needs a CRS</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 True Position</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Find exact feature locations on Earth</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Layer Overlay</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Roads, buildings &amp; wards align</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Measure Space</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Compute distances &amp; parcel areas</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Analysis &amp; Mix</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reliable spatial tools &amp; varied sources</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Curved globe to flat map &rarr; Compatible CRSs line up layers &rarr; Accurate distance, area &amp; analysis &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Road Network</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Building Locations</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Ward Boundaries</div>
</div>

<h3>Six reasons we need a CRS</h3>
<ul>
    <li>Identify the correct location of geographical features.</li>
    <li>Display different GIS layers in the correct position.</li>
    <li>Calculate distances between locations.</li>
    <li>Calculate the area of land parcels.</li>
    <li>Perform accurate spatial analysis.</li>
    <li>Combine data collected from different sources.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Compatible coordinate systems are what allow roads, buildings, and ward boundaries to sit on top of each other accurately.</p>
</div>
HTML;

echo $crs_2;
?>