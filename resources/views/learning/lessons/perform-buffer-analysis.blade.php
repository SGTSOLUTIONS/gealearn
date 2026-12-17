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
<div style="background:#eef5fc; border:1px solid #cfe2f3; border-radius:6px; padding:16px; text-align:center; margin:15px 0;">
    <div style="font-weight:bold; font-size:12px; color:#1b4f5c; margin-bottom:10px;">A 50 m buffer around a road</div>
    <div style="max-width:460px; margin:0 auto; background:#f9f9f9; border:1px solid #a2c4c9; padding:10px; position:relative;">
        <svg viewBox="0 0 420 150" width="100%">
            <path d="M20,120 Q160,75 390,25 L395,50 Q165,100 25,140 Z" fill="#f4d8c8" opacity="0.8" />
            <path d="M22,128 Q160,85 392,35" fill="none" stroke="#1b4f5c" stroke-width="5" />
            <path d="M22,128 Q160,85 392,35" fill="none" stroke="#fff" stroke-width="1.5" stroke-dasharray="6,4" />
            <line x1="195" y1="72" x2="220" y2="92" stroke="#d95f02" stroke-width="2" />
            <circle cx="195" cy="72" r="3" fill="#d95f02" />
            <text x="150" y="70" font-size="10" fill="#d95f02" font-weight="bold">50 m</text>
            <text x="80" y="20" font-size="10" fill="#555" font-style="italic">highlighted = inside the buffer</text>
            <!-- Outside boxes -->
            <rect x="55" y="45" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <rect x="95" y="25" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <rect x="145" y="18" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <rect x="235" y="15" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <rect x="45" y="100" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <rect x="150" y="115" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <rect x="210" y="110" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <rect x="270" y="105" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <rect x="330" y="95" width="14" height="14" fill="#fff" stroke="#1b4f5c" stroke-width="1.5" />
            <!-- Inside boxes (highlighted) -->
            <rect x="70" y="90" width="14" height="14" fill="#ffe599" stroke="#d95f02" stroke-width="2" />
            <rect x="165" y="72" width="14" height="14" fill="#ffe599" stroke="#d95f02" stroke-width="2" />
            <rect x="265" y="42" width="14" height="14" fill="#ffe599" stroke="#d95f02" stroke-width="2" />
            <rect x="295" y="30" width="14" height="14" fill="#ffe599" stroke="#d95f02" stroke-width="2" />
            <rect x="345" y="50" width="14" height="14" fill="#ffe599" stroke="#d95f02" stroke-width="2" />
        </svg>
    </div>
    <div style="font-size:11px; color:#d9534f; margin-top:10px;">what lies inside the zone?</div>
</div>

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