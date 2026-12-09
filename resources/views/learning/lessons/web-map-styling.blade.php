<?php
// Topic 10.16: Web Map Styling
$topic_10_16 = <<<'HTML'
<p>Styling decides how features look: it sets colours, line weights and fills so that the map tells its story clearly.</p>

<h3>Learning goals</h3>
<ul>
    <li>Style points, lines and polygons</li>
    <li>Use properties to colour features</li>
    <li>Keep a readable legend</li>
</ul>



<h3>What you can style</h3>
<p>Most style options fall into three groups: the outline of a shape, the fill inside it, and the markers used for points.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Lines</div>
        <div style="padding:15px; text-align:center;">
            <p>color, weight, opacity.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Fills</div>
        <div style="padding:15px; text-align:center;">
            <p>fillColor, fillOpacity.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Points</div>
        <div style="padding:15px; text-align:center;">
            <p>Marker icons or circle markers.</p>
        </div>
    </div>
</div>
<h3>A styling function</h3>
<p>The style function receives each feature and returns a set of drawing options, so different features can look different based on their properties.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">style.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>function style(f) {
  return {
    color: '#1f6feb',
    weight: 2,
    fillColor: '#1f6feb',
    fillOpacity: 0.4
  };
}
L.geoJSON(data, { style: style });</code></pre>
</div>

<h3>Rules for clear styling</h3>
<ul>
    <li>Choose a small, consistent palette; do not use too many bright colours.</li>
    <li>Use a property such as a class or type to select the colour of a feature.</li>
    <li>Match the legend to the map, so that a colour has only one meaning.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Test the map at full zoom and at city scale; a style that works at one scale may fail at another.</p>
</div>
HTML;
echo $topic_10_16;
?>