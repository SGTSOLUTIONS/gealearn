<?php
// CRS Topic 12: Assign CRS vs. Reproject CRS
$crs_12 = <<<'HTML'
<p>
    Assigning a CRS labels which coordinate system existing numbers already use without changing coordinate values. Reprojecting mathematically converts coordinate values from one CRS to another while keeping the Earth location. Use Assign CRS for missing or wrong CRS tags, and Reproject CRS to convert data for analysis.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Distinguish Assign CRS from Reproject CRS</li>
    <li>Choose the right operation</li>
</ul>

<h3>Visual Guide: Assign CRS vs. Reproject CRS</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Missing / Wrong Tag</div>
        <div style="padding: 6px; background: #fff; flex: 1;">No .prj or wrong CRS label</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Assign CRS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sets label only; numbers unchanged</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Valid Source CRS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">e.g. EPSG:4326 (13.08&deg;, 80.27&deg;)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Reproject CRS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Converts values to e.g. EPSG:32644</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Never reproject an undefined layer &rarr; Reproject keeps Earth spot, changes coordinates &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Assign = Metadata Label Only</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Reproject = Math Coordinate Shift</div>
</div>

<h3>When to use each operation</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Operation</th>
            <th style="padding:10px; text-align:left;">What Happens to the Layer</th>
            <th style="padding:10px; text-align:left;">When to Use</th>
        </tr>
        <tr><td style="padding:10px;">Assign CRS</td><td style="padding:10px;">Only defines/relabels the CRS metadata; does not convert the coordinate numbers</td><td style="padding:10px;">The layer has no prj file or was tagged with the wrong CRS label</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Reproject CRS</td><td style="padding:10px;">Mathematically converts the coordinate values into the new CRS (e.g., degrees to metres)</td><td style="padding:10px;">The layer's current CRS is accurate, and you need a new file in a different CRS</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Wrong label? Use Assign CRS. Right label, but you need a different CRS for analysis? Use Reproject CRS.</p>
</div>
HTML;

echo $crs_12;
?>