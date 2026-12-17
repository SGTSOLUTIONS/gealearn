<?php
// Topic 14.12: Map Layer Management
$topic_14_12 = <<<'HTML'
<p>
    Layer management lets administrators and users control which layers exist, how they look and who may see them.
    Maintain a central catalogue recording the name, source, type, CRS, style and owner for every layer.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Maintain a central layer register with metadata and styles</li>
    <li>Organise layer draw order, visibility and scale ranges</li>
    <li>Control layer visibility by user role and opacity</li>
</ul>

<h3>Visual Guide: Layer Panel and Draw Order</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Top Layer</div>
        <div class="gx-body">Hospitals (points drawn on top)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Line Layer</div>
        <div class="gx-body">Roads (network overlay)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Polygon Layer</div>
        <div class="gx-body">Wards (administrative boundaries)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Base Layer</div>
        <div class="gx-body">Satellite imagery (70% opacity)</div>
    </div>
</div>
<div class="gx-caption">
    Top &rarr; Line &rarr; Polygon &rarr; Base
</div>

<h3>Order & Styling</h3>
<ul>
    <li><strong>Order and groups:</strong> Organise layers logically—base data at the bottom, polygons and lines in the middle, and points on top—allowing users to drag rows to reorder.</li>
    <li><strong>Visibility and styling:</strong> Configure default on/off states and scale ranges, and apply saved styles (SLD or QML) reused across layers.</li>
    <li><strong>Permissions and opacity:</strong> Control which user roles see which layers, and provide opacity sliders and legends to help users read stacked layers.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep layer names and styles consistent so users learn the map once.</p>
</div>
HTML;

echo $topic_14_12;
?>