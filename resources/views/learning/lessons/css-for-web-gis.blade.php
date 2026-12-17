<?php
// Topic 10.5: CSS for Web GIS
$topic_10_5 = <<<'HTML'
<p>CSS controls how the page looks: sizes, colours and the position of the map, legend and panels.</p>

<h3>Learning goals</h3>
<ul>
    <li>Give the map a size</li>
    <li>Position a legend</li>
    <li>Know z-index and media queries</li>
</ul>



<h3>CSS jobs in a Web GIS</h3>
<p>CSS handles layout rather than data: it sizes the map, places panels, sets colours and adapts the page to small screens.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Map size</div>
        <div class="gx-body">
            <p>A map needs a height.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Position</div>
        <div class="gx-body">
            <p>Legends and panels on top.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Colours</div>
        <div class="gx-body">
            <p>A clear, readable palette.</p>
        </div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Media queries</div>
        <div class="gx-body">
            <p>Adapt to small screens.</p>
        </div>
    </div>
</div>
<h3>A full-screen map</h3>
<p>A map needs a height, or it stays invisible on the page. These rules make the map fill the screen and float a legend panel above it.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">map.css</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>html, body { height: 100%; margin: 0; }
#map { height: 100vh; width: 100%; }
#legend {
  position: absolute;
  background: white;
  padding: 6px 8px;
}</code></pre>
</div>
<h3>Common questions</h3>
<p>A few simple rules explain most CSS problems in web maps: the height of the map, how elements are positioned, and the order in which they are drawn.</p>
<ul>
    <li>A blank map usually means the map div has no height; use height: 100vh with margin 0 on the body.</li>
    <li>position: absolute with top, right or bottom places a legend; z-index decides which element is on top.</li>
    <li>A class is a reusable style name written .legend; media queries apply only on certain screen sizes (see 10.22).</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> If a map does not show, check the div height first.</p>
</div>
HTML;
echo $topic_10_5;
?>