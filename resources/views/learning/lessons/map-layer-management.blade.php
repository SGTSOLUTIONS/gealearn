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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Top Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Hospitals (points drawn on top)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Line Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Roads (network overlay)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Polygon Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Wards (administrative boundaries)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Base Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Satellite imagery (70% opacity)</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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