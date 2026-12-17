<?php
// Topic 13.7: GPS and GNSS Surveying
$topic_13_7 = <<<'HTML'
<p>GPS and GNSS surveying uses satellite constellations to determine precise ground positions. Survey-grade methods like RTK achieve centimetre-level accuracy by applying real-time corrections to satellite signals.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name GNSS systems</li>
    <li>Explain RTK</li>
    <li>Judge solution quality</li>
</ul>



<h3>Parts of an RTK survey</h3>
<p>RTK uses corrections so that a moving receiver can be positioned accurately in real time.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Satellites</div>
        <div class="gx-body">
            <p>GPS, GLONASS, Galileo and others.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Base or CORS</div>
        <div class="gx-body">
            <p>Sends corrections.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Rover</div>
        <div class="gx-body">
            <p>Measures the points.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Accuracy</div>
        <div class="gx-body">
            <p>About 1 to 3 cm in good conditions.</p>
        </div>
    </div>
</div>
<h3>Taking a boundary point</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Connect the rover to corrections
2. Wait for a FIXED solution
3. Check that HDOP is low
4. Hold the pole level on the mark
5. Save the point with its name</code></pre>
</div>
<h3>Terms to know</h3>
<p>These values tell you how far a position can be trusted.</p>
<ul>
    <li>CORS is a network of permanent reference stations.</li>
    <li>HDOP describes satellite geometry, and lower is better.</li>
    <li>Phones are accurate to a few metres and are not for boundaries.</li>
</ul>

<h3>GNSS positioning methods</h3>
<ul>
    <li><strong>Static surveying</strong> – long observations processed later to set up control points. A receiver stays on each point for a long period to achieve high accuracy.</li>
    <li><strong>PPP</strong> – precise point positioning, which uses accurate orbit and clock data. It works without a nearby base station but usually needs time to settle on a solution.</li>
    <li><strong>SBAS</strong> – satellite-based corrections, such as GAGAN in India. It improves ordinary GNSS positioning but is not a substitute for RTK on boundaries.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Accept only FIXED solutions with good HDOP for boundary points.</p>
</div>
HTML;
echo $topic_13_7;
?>