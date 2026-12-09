<?php
// Topic 7.15: Time-Series GIS
$topic_7_15 = <<<'HTML'
<p>
    Time-series GIS tracks how geographic features and measurements change across ordered timestamps, intervals, or periods.
    Proper date/time fields, time zones, and consistent time steps enable clean filtering, animation, and trend comparisons.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain a time-series dataset</li>
    <li>Store time in GIS data</li>
    <li>Use the Temporal Controller</li>
    <li>Keep dates comparable</li>
</ul>

<h3>Visual Guide: Time Storage &amp; QGIS Temporal Controller</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Per-Date Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Separate layer or raster per date</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">or</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Date Field</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Dates stored in attribute column</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Controller</div>
        <div style="padding: 6px; background: #fff; flex: 1;">View &rarr; Panels &rarr; Temporal Controller</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Stay Consistent</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Same CRS, extent &amp; resolution</div>
    </div>
</div>
<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px;">
    Store Time (Date Field or Per-Date Layer) &rarr; Match CRS/Extent/Resolution &rarr; Temporal Controller &rarr; Analyze Trends &amp; Cycles
</div>

<h3>Ways to Hold Time</h3>
<p>
    Store temporal data either as one layer or raster per date or inside a date/time attribute field.
    Enable layer temporal properties and step through time using View &rarr; Panels &rarr; Temporal Controller.
</p>

<h3>Keeping Dates Comparable</h3>
<p>
    Time-series datasets work well for monthly rainfall, yearly land cover, and daily satellite imagery.
    Keep CRS, extent, and resolution consistent across all dates so changes and seasonal cycles stay comparable.
</p>



<h3>Using time in QGIS</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Tool</td><td style="padding:10px;">Temporal Controller: View &rarr; Panels &rarr; Temporal Controller</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Set-up</td><td style="padding:10px;">Set temporal properties on each layer</td></tr>
        <tr><td style="padding:10px;">Examples</td><td style="padding:10px;">Monthly rainfall, yearly land cover, daily satellite images</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Must stay consistent</td><td style="padding:10px;">CRS, extent, and resolution across all dates</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep a consistent CRS, extent, and resolution so dates can be compared fairly.</p>
</div>
HTML;

echo $topic_7_15;
?>