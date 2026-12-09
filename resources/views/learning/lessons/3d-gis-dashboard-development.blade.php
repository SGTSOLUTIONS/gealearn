<?php
// Topic 12.15: 3D GIS Dashboard Development
$topic_12_15 = <<<'HTML'
<p>
    A 3D GIS dashboard combines a CesiumJS globe with 2D charts, metrics, and controls to monitor real-time or static spatial data.
    The dashboard layout usually features a large 3D map view with side panels displaying statistics, layer lists, or live feeds.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Structure a web page with a 3D map and UI panels</li>
    <li>Sync 2D charts with 3D map selections</li>
    <li>Handle real-time data updates in the dashboard</li>
</ul>

<h3>Visual Guide: Dashboard Layout</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 3D Canvas</div>
        <div style="padding: 6px; background: #fff; flex: 1;">CesiumJS globe</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Side Panel</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Layer toggles &amp; filters</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Charts</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Bar / pie stats overlay</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Interaction</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Click map &rarr; update chart</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Canvas &rarr; Panel &rarr; Charts &rarr; Interaction
</div>

<h3>Dashboard Components</h3>
<ul>
    <li><strong>Layout:</strong> Use CSS Flexbox or Grid to hold the Cesium container and the UI panels. Ensure the Cesium container has a defined width/height and listen for window resize events.</li>
    <li><strong>Charts:</strong> Libraries like Chart.js or ECharts render 2D graphs. When a user clicks a building in Cesium, trigger a JS event to update the chart with that building's data.</li>
    <li><strong>Real-time Data:</strong> Use WebSockets to push live data (e.g., vehicle positions) to the frontend and update Cesium's Entity positions dynamically.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use <code>viewer.resize()</code> whenever the side panel collapses or expands, otherwise the globe will look squished.</p>
</div>
HTML;

echo $topic_12_15;
?>