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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 3D Canvas</div>
        <div class="gx-body">CesiumJS globe</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Side Panel</div>
        <div class="gx-body">Layer toggles &amp; filters</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Charts</div>
        <div class="gx-body">Bar / pie stats overlay</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Interaction</div>
        <div class="gx-body">Click map &rarr; update chart</div>
    </div>
</div>
<div class="gx-caption">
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