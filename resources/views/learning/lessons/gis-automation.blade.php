<?php
// Topic: GIS Automation
$topic_automation = <<<'HTML'
<p>
    GIS automation turns repetitive manual geoprocessing steps into repeatable, documented, and error-free workflows. Automating tasks like batch reprojection, clipping, and table updates saves time and ensures identical logic across datasets. Clear naming, input checks, and output logs keep automated runs easy to maintain and debug.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Identify repetitive GIS tasks suited for automation</li>
    <li>Design deterministic, reproducible processing workflows</li>
    <li>Handle inputs, outputs, errors, and logs safely</li>
</ul>

<h3>Visual Guide: Automating a GIS Workflow</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Manual Steps</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Test once &amp; record exact logic</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Parameterize</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Expose inputs, CRS &amp; thresholds</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Batch / Guard</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check CRS, nulls &amp; overwrite rules</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Verify Log</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Inspect outputs &amp; keep run history</div>
    </div>
</div>

<h3>Automation best practices</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Practice</th>
            <th style="padding:10px; text-align:left;">Why It Matters</th>
            <th style="padding:10px; text-align:left;">Example</th>
        </tr>
        <tr><td style="padding:10px;">Keep Raw Data Untouched</td><td style="padding:10px;">Prevents accidental overwrite or corruption of source files</td><td style="padding:10px;">Write results to a separate processed folder/database</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Use Explicit Parameters</td><td style="padding:10px;">Avoids hard-coded paths that break on other machines/dates</td><td style="padding:10px;">Pass target EPSG code and buffer distance as inputs</td></tr>
        <tr><td style="padding:10px;">Validate Early</td><td style="padding:10px;">Fails fast on empty layers, bad CRSs, or invalid geometry</td><td style="padding:10px;">Check feature count and CRS before running heavy overlays</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Test your automated workflow on a small sample subset first before running it across dozens or hundreds of files.</p>
</div>
HTML;

echo $topic_automation;
?>