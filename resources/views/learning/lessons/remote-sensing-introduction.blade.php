<?php
// Topic 6.1: Remote Sensing Introduction
$topic_6_1 = <<<'HTML'
<p>
    Remote sensing collects information about the Earth's surface from a distance, using sensors on satellites, aircraft or drones, without touching the ground.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Define remote sensing</li>
    <li>Tell passive from active sensors</li>
    <li>Name the main platforms</li>
    <li>Link satellite images to GIS</li>
</ul>

<h3>Visual Guide: How Remote Sensing Works</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 18%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Sunlight</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Energy from the sun reaches the surface</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Reflectance</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Surface reflects energy differently by material</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Sensor</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Satellite or drone records reflected energy</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Data</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sent to ground station as pixel values</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 GIS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Raster combined with vector layers</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Energy source &rarr; Surface interaction &rarr; Detection &rarr; Processing &rarr; Analysis &rarr;
</div>

<div style="display: flex; justify-content: space-around; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Passive sensor (optical)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Active sensor (radar, LiDAR)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Satellite</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Aircraft</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Drone (UAV)</div>
</div>

<h3>Passive and active sensors</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Sensor</th>
            <th style="padding:10px; text-align:left;">How it works</th>
            <th style="padding:10px; text-align:left;">Examples</th>
        </tr>
        <tr><td style="padding:10px;">Passive</td><td style="padding:10px;">Records natural energy such as sunlight</td><td style="padding:10px;">Optical imagery</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Active</td><td style="padding:10px;">Sends its own signal</td><td style="padding:10px;">Radar, LiDAR</td></tr>
    </table>
</div>

<h3>Platforms and links to GIS</h3>
<ul>
    <li>Platforms &ndash; satellites, aircraft and drones (UAVs); ground instruments are used for field checks.</li>
    <li>What a sensor records &ndash; energy reflected or emitted by surfaces, stored as numbers in the pixels of an image.</li>
    <li>Why it is useful &ndash; it covers large areas, repeats over time and reaches places that are hard to visit.</li>
    <li>GIS link &ndash; images are rasters, so they can be classified, measured and combined with vector layers.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always ask what energy the sensor measures and at what resolution; that decides what you can map.</p>
</div>
HTML;

echo $topic_6_1;
?>