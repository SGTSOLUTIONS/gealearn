<?php
// Topic 16.6: Perform Buffer Analysis
$topic_16_6 = <<<'HTML'
<p>A buffer draws a zone of a set distance around features, used to ask what lies nearby.</p>

<h3>Learning goals</h3>
<ul>
    <li>Make a buffer zone</li>
    <li>Select features inside it</li>
    <li>Count or export the result</li>
</ul>

<h3>Visual Guide: A 50 m buffer around a road</h3>
<img src="/images/Gemini_Generated_Image_c1753e39792cee18.png" alt="50 m buffer around a road" style="width:100%;">

<h3>Finding buildings near a road</h3>
<ol>
    <li>Use a layer in a projected CRS so the distance is in metres.</li>
    <li>Open Vector &gt; Geoprocessing Tools &gt; Buffer.</li>
    <li>Choose the input layer (for example roads) and a distance of 50 metres.</li>
    <li>Tick Dissolve result to get one clean zone, then run the tool.</li>
    <li>Use Select by Location (buildings that intersect the buffer) to find what lies inside.</li>
    <li>Count or export the selection (View &gt; Statistical Summary, or Export &gt; Save Selected Features As).</li>
</ol>

<h3>Buffer settings</h3>
<p>A few settings decide how the zone looks and how it is used.</p>
<ul>
    <li><strong>Input layer:</strong> The roads, schools or pipes you buffer.</li>
    <li><strong>Distance:</strong> The width of the zone, such as 50 metres.</li>
    <li><strong>Dissolve:</strong> Merges overlapping buffers into one zone.</li>
    <li><strong>Select by Location:</strong> Picks features that intersect the zone.</li>
</ul>

<h3>Why the CRS matters</h3>
<p>A buffer is only as good as the units behind it.</p>
<ul>
    <li>The distance is read in the units of the layer CRS, so metres need a projected CRS.</li>
    <li>Check a known distance with the Measure tool to confirm the zone is the right size.</li>
</ul>

<h3>Using buffers in practice</h3>
<ul>
    <li><strong>Typical uses:</strong> Buffers show properties near a road, homes near a hospital or land close to a river. They answer the question of what lies within a distance.</li>
    <li><strong>Fixed and variable distances:</strong> A fixed distance gives one width for all features. A field can supply a different distance to each feature.</li>
    <li><strong>Dissolve option:</strong> Without dissolve, overlapping buffers stay separate. This can cause repeated counts in a join, so choose it on purpose.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> A buffer in a geographic CRS uses degrees, not metres: reproject first.</p>
</div>
HTML;
echo $topic_16_6;
?>
