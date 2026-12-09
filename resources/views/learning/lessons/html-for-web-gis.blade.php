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

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">&lt;div id="map"&gt;</div>
        <div style="padding:15px; text-align:center;">
            <p>The map container.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">&lt;script&gt;</div>
        <div style="padding:15px; text-align:center;">
            <p>Loads JavaScript.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">&lt;link&gt;</div>
        <div style="padding:15px; text-align:center;">
            <p>Loads CSS.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">&lt;input&gt; / &lt;select&gt;</div>
        <div style="padding:15px; text-align:center;">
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