<?php
// Topic 13.8: Total Station Data Integration
$topic_13_8 = <<<'HTML'
<p>A total station measures precise angles and distances to calculate exact point coordinates. Integrating this data into GIS involves setting up over known stations and exporting the calculated points for mapping.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the measurements</li>
    <li>Compute coordinates</li>
    <li>Import points to QGIS</li>
</ul>

<h3>Setting up the instrument</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Set up over a known station
2. Enter instrument and target heights
3. Sight the backsight point
4. Measure each target
5. Export the points to GIS</code></pre>
</div>

<h3>Field setup</h3>
<p>Four items must be right before the measurements can be trusted.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Known station</div>
        <div style="padding:15px; text-align:center;">
            <p>Where the instrument stands.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Backsight</div>
        <div style="padding:15px; text-align:center;">
            <p>Point that sets direction.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Heights</div>
        <div style="padding:15px; text-align:center;">
            <p>Instrument and target heights.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Export</div>
        <div style="padding:15px; text-align:center;">
            <p>CSV or DXF files.</p>
        </div>
    </div>
</div>

<h3>Where it helps</h3>
<p>A total station complements GNSS when the sky view is poor.</p>
<ul>
    <li>It works well under trees and near buildings.</li>
    <li>Slope distance and vertical angle give horizontal distance and height difference.</li>
</ul>

<h3>Advanced total station techniques</h3>
<ul>
    <li><strong>Resection</strong> – finding the station position by observing known points. It is useful when the instrument cannot be set up directly over a control point.</li>
    <li><strong>Robotic total stations</strong> – instruments that track the prism for one-person surveying. The operator carries the prism and controls the instrument from a handheld device.</li>
    <li><strong>Reflectorless measurement</strong> – measuring distances to surfaces without a prism. It helps with unsafe or hard to reach points, such as walls across a busy road.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Record the station and backsight points so the data can be checked.</p>
</div>
HTML;
echo $topic_13_8;
?>