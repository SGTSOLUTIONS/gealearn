<?php
// Topic 10.4: HTML for Web GIS
$topic_10_4 = <<<'HTML'
<p>HTML is the page structure: it holds the map container, the controls and the links to your scripts.</p>

<h3>Learning goals</h3>
<ul>
    <li>Say what HTML does</li>
    <li>Place the map container</li>
    <li>Load scripts and styles</li>
</ul>



<h3>Key tags</h3>
<p>A tag is an instruction that tells the browser what an element is, such as a container, a script or a control; HTML gives the structure and CSS gives the style.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">&lt;div id="map"&gt;</div>
        <div class="gx-body">
            <p>The map container.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">&lt;script&gt;</div>
        <div class="gx-body">
            <p>Loads JavaScript.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">&lt;link&gt;</div>
        <div class="gx-body">
            <p>Loads CSS.</p>
        </div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">&lt;input&gt; / &lt;select&gt;</div>
        <div class="gx-body">
            <p>Search and filter controls.</p>
        </div>
    </div>
</div>
<h3>A minimal map page</h3>
<p>This page has the three parts every web map needs: a link to the CSS, an empty div for the map and a script that fills it.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">index.html</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>&lt;!DOCTYPE html&gt;
&lt;html&gt;&lt;head&gt;
&lt;meta charset="utf-8"&gt;
&lt;link rel="stylesheet" href="map.css"&gt;
&lt;/head&gt;&lt;body&gt;
&lt;div id="map"&gt;&lt;/div&gt;
&lt;script src="map.js"&gt;&lt;/script&gt;
&lt;/body&gt;&lt;/html&gt;</code></pre>
</div>

<h3>Loading order</h3>
<ul>
    <li>The browser reads the page from top to bottom, so the map div must already exist on the page before the script that fills it with a map is run.</li>
    <li>Put scripts at the end of the body, or use defer; load library CSS before your own CSS.</li>
    <li>An id is a unique name for one element, used to find it from CSS or JavaScript.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Give the map div an id and load the library CSS before your own CSS.</p>
</div>
HTML;
echo $topic_10_4;
?>