<?php
// Topic 13.1: Land Surveying Fundamentals
$topic_13_1 = <<<'HTML'
<p>Land surveying is the process of measuring land to determine its boundaries, distances, directions, coordinates and elevations. In GIS, surveying data is used to create accurate maps, measure land areas and analyse geographic features.</p>

<h3>Learning goals</h3>
<ul>
    <li>Say what surveying measures</li>
    <li>Explain control points</li>
    <li>Understand closure error</li>
</ul>



<h3>What a survey needs</h3>
<p>Every reliable survey depends on a known starting point, careful measurement and a stated reference system.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Control points</div>
        <div style="padding:15px; text-align:center;">
            <p>Known positions to tie into.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Traverse</div>
        <div style="padding:15px; text-align:center;">
            <p>Connected lines and angles.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Closure error</div>
        <div style="padding:15px; text-align:center;">
            <p>Gap left at the start point.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Datum</div>
        <div style="padding:15px; text-align:center;">
            <p>Reference for position and height.</p>
        </div>
    </div>
</div>
<h3>A simple survey</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Start from a known point
2. Measure each distance and angle
3. Return to the starting point
4. Check the closure error
5. Record the datum and units</code></pre>
</div>

<h3>Terms to know</h3>
<p>These terms appear in most survey records and drawings.</p>
<ul>
    <li>A benchmark is a fixed point of known height.</li>
    <li>Tools include total stations, GNSS receivers, levels, tapes and drones.</li>
</ul>

<h3>Levels, directions and control networks</h3>
<ul>
    <li><strong>Levelling</strong> – finding height differences between points with a level and staff. It is used to set floor levels, plan drainage slopes and draw ground profiles.</li>
    <li><strong>Bearings and azimuths</strong> – ways of stating the direction of a line from north. A bearing is usually measured within a quadrant; an azimuth runs from 0 to 360 degrees.</li>
    <li><strong>Triangulation and trilateration</strong> – fixing points from angles or from distances. Both methods build a network of triangles that extends control over a large area.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Always record the datum and the units with every survey.</p>
</div>
HTML;
echo $topic_13_1;
?>