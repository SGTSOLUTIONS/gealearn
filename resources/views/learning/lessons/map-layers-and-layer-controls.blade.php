<?php
// Topic 10.14: Map Layers and Layer Controls
$topic_10_14 = <<<'HTML'
<p>Web maps are built from layers: a base layer supplies the background map, and overlay layers add your own data on top of it.</p>

<h3>Learning goals</h3>
<ul>
    <li>Tell base layers from overlays</li>
    <li>Add and switch layers</li>
    <li>Show a layer control</li>
</ul>



<h3>Base and overlay layers</h3>
<p>A base layer sets the background of the whole map, while an overlay layer adds features that the user can turn on or off.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Base layer</div>
        <div class="gx-body">
            <p>Background tiles.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Overlay</div>
        <div class="gx-body">
            <p>Your own features.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Control</div>
        <div class="gx-body">
            <p>Lets users switch layers.</p>
        </div>
    </div>
</div>
<h3>Adding layers</h3>
<p>Each layer has its own source and is drawn in order, so the layers added last sit on top of the ones added before.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">layers.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>const base = L.tileLayer(url);
const markers = L.layerGroup();

L.control.layers(
  { 'Streets': base },
  { 'Schools': markers }
).addTo(map);</code></pre>
</div>
<h3>Order and control</h3>
<ul>
    <li>The drawing order follows the order of the layer list; use bringToFront() or z-index to change it.</li>
    <li>L.control.layers builds a standard box for switching layers on and off.</li>
    <li>Keep the number of layers small; too many layers slow the page and confuse the user.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Group related layers; do not add every dataset to the same map.</p>
</div>
HTML;
echo $topic_10_14;
?>